package main

import (
	"context"
	"fmt"
	"time"

	"github.com/jackc/pgx/v5/pgxpool"
)

// refusedClient is a client whose statement the database refuses until allowRefused: the others are written, the month
// stays incomplete, and a later pass writes it.
const refusedClient = "clt_refused"

// usageSQL makes months of usage: open ones, one that was closed with its statements, and one whose statements were left.
var usageSQL = []string{
	`INSERT INTO tnt_clients (id, name, identifier) VALUES ('clt_a', 'A', 'a-client'), ('clt_b', 'B "é"', 'b-client'), ('clt_refused', 'R', 'r-client')`,
	`INSERT INTO usage_meters (id, code, application_id, application_code, subdomain, aggregate, meter_name, name, unit, retired)
	 SELECT 'mtr_' || n, 'shop:order:order:m' || n, 'app_1', 'shop', 'order', 'order', 'm' || n, 'Meter "é" ' || n, 'count', n = 3 FROM generate_series(1, 5) n`,
	// The pass over the partitions makes the months before these.
	`DO $$
	 DECLARE m date;
	 BEGIN
	   FOR i IN -4..-2 LOOP
	     m := (date_trunc('month', now() AT TIME ZONE 'UTC') + make_interval(months => i))::date;
	     EXECUTE format('CREATE TABLE IF NOT EXISTS %I PARTITION OF usage_counters FOR VALUES FROM (%L) TO (%L)',
	                    'usage_counters_' || to_char(m, 'YYYY_MM'), m::text, (m + interval '1 month')::date::text);
	   END LOOP;
	 END $$`,
	// Of each month: one client with every meter, one with a meter that nobody knows, one that has no row of its own, and
	// one that is refused. The counters of hours and days are not for statements.
	`INSERT INTO usage_counters (client_id, meter_id, window_kind, window_start, application_id, quantity, entries, late_quantity, late_entries)
	 SELECT c.client_id, c.meter_id, k.kind, m.start, 'app_1', c.quantity * (i + 6), 10 + i, c.quantity / 7, 2
	   FROM generate_series(-4, 0) i
	   CROSS JOIN LATERAL (SELECT date_trunc('month', now() AT TIME ZONE 'UTC') + make_interval(months => i)) t(at)
	   CROSS JOIN LATERAL (SELECT t.at AT TIME ZONE 'UTC') m(start)
	   CROSS JOIN (VALUES ('clt_a', 'mtr_1', 1000000000000), ('clt_a', 'mtr_2', 5), ('clt_a', 'mtr_3', 70), ('clt_lost', 'mtr_1', 9),
	                      ('clt_strange', 'mtr_none', 8), ('clt_refused', 'mtr_2', 14)) c(client_id, meter_id, quantity)
	   CROSS JOIN (VALUES ('MONTH'), ('DAY'), ('HOUR')) k(kind)`,
	`INSERT INTO usage_counters (client_id, meter_id, window_kind, window_start, application_id, quantity, entries, late_quantity, late_entries)
	 SELECT 'clt_hours', 'mtr_1', 'HOUR', window_start, 'app_1', 1, 1, 0, 0 FROM usage_counters WHERE window_kind = 'MONTH' AND client_id = 'clt_lost'`,
	// clt_b has only adjustments, and in the oldest month the only work is an adjustment.
	`INSERT INTO usage_adjustments (id, client_id, meter_id, application_id, quantity, reason, period, created_at, created_by)
	 SELECT 'uad_' || a.n || '_' || -i, a.client_id, a.meter_id, 'app_1', a.quantity, 'because', m.start, now(), 'prn_1'
	   FROM generate_series(-5, 0) i
	   CROSS JOIN LATERAL (SELECT (date_trunc('month', now() AT TIME ZONE 'UTC') + make_interval(months => i)) AT TIME ZONE 'UTC') m(start)
	   CROSS JOIN (VALUES (1, 'clt_b', 'mtr_4', -30), (2, 'clt_b', 'mtr_4', 12), (3, 'clt_a', 'mtr_5', 3), (4, 'clt_a', 'mtr_1', -1)) a(n, client_id, meter_id, quantity)`,
	// Closed long ago, with a statement left to write; and closed with nothing left, so what is there is not looked at.
	`INSERT INTO usage_periods (period, closed_at, complete) VALUES ('2019-06-01T00:00:00Z', '2019-07-04T00:00:00Z', false)`,
	`INSERT INTO usage_adjustments (id, client_id, meter_id, application_id, quantity, reason, period, created_at, created_by)
	 VALUES ('uad_old', 'clt_a', 'mtr_1', 'app_1', 77, 'old', '2019-06-01T00:00:00Z', '2019-06-05T00:00:00Z', 'prn_1')`,
	`INSERT INTO usage_periods (period, closed_at, complete)
	 SELECT (date_trunc('month', now() AT TIME ZONE 'UTC') - interval '4 months') AT TIME ZONE 'UTC', '2026-01-04T00:00:00Z', true`,
	`CREATE FUNCTION cmp_refuse() RETURNS trigger LANGUAGE plpgsql AS $$ BEGIN RAISE EXCEPTION 'refused'; END $$`,
	`CREATE TRIGGER cmp_refuse BEFORE INSERT ON usage_statements FOR EACH ROW WHEN (NEW.client_id = 'clt_refused') EXECUTE FUNCTION cmp_refuse()`,
}

// closeUsage lets the refused statements through once the others are written, and waits until no month is left.
func closeUsage(ctx context.Context, pool *pgxpool.Pool, ended <-chan error) error {
	for _, step := range []struct{ left, then string }{
		{
			`SELECT count(*) FROM (SELECT client_id, window_start FROM usage_counters c JOIN usage_periods p ON p.period = c.window_start AND NOT p.complete
		    WHERE window_kind = 'MONTH' AND client_id <> 'clt_refused' EXCEPT SELECT client_id, period FROM usage_statements) x`,
			`DROP TRIGGER cmp_refuse ON usage_statements`,
		},
		{`SELECT count(*) FROM usage_periods WHERE NOT complete`, `SELECT 1`},
	} {
		for {
			var left int
			if err := pool.QueryRow(ctx, step.left).Scan(&left); err != nil {
				return err
			}
			if left == 0 {
				break
			}
			select {
			case err := <-ended:
				return fmt.Errorf("it ended by itself with usage to close: %w", err)
			case <-time.After(50 * time.Millisecond):
			}
		}
		if _, err := pool.Exec(ctx, step.then); err != nil {
			return err
		}
	}
	return nil
}

// usageComparisons leave out new ids and the time, which differ.
var usageComparisons = []comparison{
	{"closed months", `SELECT concat_ws('|', period, complete, CASE WHEN closed_at < now() - interval '1 day' THEN closed_at END) FROM usage_periods ORDER BY period`, false},
	{"statements", `SELECT concat_ws('|', client_id, period) FROM usage_statements ORDER BY 1`, false},
	{"lines of statements", `SELECT (to_jsonb(l) - 'statement_id')::text || s.client_id || s.period FROM usage_statement_lines l JOIN usage_statements s ON s.id = l.statement_id
	    ORDER BY s.client_id, s.period, meter_id`, false},
	{"events of statements", `SELECT concat_ws('|', (to_jsonb(e) - ARRAY['id', 'subject', 'time', 'data', 'payload_id', 'correlation_id', 'deduplication_id', 'created_at', 'projected_at', 'fanned_out_at'])::text,
	           replace(e.subject, s.id, '<id>'), replace(e.deduplication_id, e.id, '<id>'), length(e.correlation_id), length(e.id), length(e.payload_id), e.data IS NULL, p.ref IS NULL, p.size = octet_length(p.data),
	           replace(regexp_replace(COALESCE(p.data, e.data::text), '"closedAt": ?"[^"]+Z"', '"closedAt":""'), s.id, '<id>'))
	      FROM msg_events e LEFT JOIN msg_payloads p ON p.id = e.payload_id AND p.created_at = e.created_at
	      JOIN usage_statements s ON s.id = split_part(e.subject, '.', 4)
	     WHERE e.type = 'platform:usage:statement:closed' ORDER BY s.client_id, s.period`, false},
	{"jobs of statements", `SELECT concat_ws('|', subscription_id, client_id, replace(message_group, subscription_id, ''), status, count(*)) FROM msg_dispatch_jobs
	    WHERE code = 'platform:usage:statement:closed' GROUP BY subscription_id, client_id, message_group, status ORDER BY 1`, false},
	// Go writes the month in the time zone of its machine.
	{"the record of it", `SELECT concat_ws('|', (to_jsonb(a) - ARRAY['id', 'entity_id', 'performed_at', 'operation_json'])::text, length(id), left(id, 4),
	           operation_json - 'period', (operation_json ->> 'period')::timestamptz) FROM aud_logs a ORDER BY 1`, false},
}

var usageFaults = []fault{
	{"a statement has not one event", `SELECT s.id FROM usage_statements s LEFT JOIN msg_events e ON e.subject = 'platform.usage.statement.' || s.id
	    GROUP BY s.id HAVING count(e.id) <> 1`},
	{"an event tells of no statement", `SELECT e.id FROM msg_events e LEFT JOIN usage_statements s ON e.subject = 'platform.usage.statement.' || s.id
	    WHERE e.type = 'platform:usage:statement:closed' AND s.id IS NULL`},
	{"an event has another time than its statement", `SELECT s.id FROM usage_statements s JOIN msg_events e ON e.subject = 'platform.usage.statement.' || s.id
	    LEFT JOIN msg_payloads p ON p.id = e.payload_id AND p.created_at = e.created_at
	    WHERE abs(extract(epoch FROM (COALESCE(p.data::jsonb, e.data) ->> 'closedAt')::timestamptz - s.closed_at)) > 0.000002`},
	{"a statement has not one record", `SELECT s.id FROM usage_statements s LEFT JOIN aud_logs a ON a.entity_id = s.id GROUP BY s.id HAVING count(a.id) <> 1`},
	{"there are not as many records as statements", `SELECT 'x' WHERE (SELECT count(*) FROM aud_logs) <> (SELECT count(*) FROM usage_statements)`},
}
