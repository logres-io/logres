package main

import (
	"context"
	"fmt"

	"github.com/jackc/pgx/v5/pgxpool"
)

// waves is how many parts the rows arrive in, and how often jobs change, while the processors run.
const waves = 12

// seedSQL makes subscriptions of every kind that the fan-out treats differently, and the rows that arrive later in
// tables of their own (cmp_events, cmp_jobs).
var seedSQL = []string{
	`INSERT INTO msg_connections (id, code, name, service_account_id, status) VALUES
	   ('con_a', 'a', 'a', 'sac_1', 'ACTIVE'), ('con_p', 'p', 'p', 'sac_1', 'PAUSED'), ('con_d', 'd', 'd', 'sac_1', 'DISABLED')`,
	`INSERT INTO msg_subscriptions (id, code, name, target, connection_id, status, client_id, application_code, mode, queue,
	                                data_only, dispatch_pool_id, service_account_id, max_retries, timeout_seconds, sequence,
	                                delay_seconds, max_age_seconds) VALUES
	   ('sub_all',      'a', 'a', 'http://x/a', NULL,    'ACTIVE', NULL,    NULL,       'IMMEDIATE',      NULL,            true,  NULL,    NULL,    3, 30, 99,  0,     0),
	   ('sub_shop',     'b', 'b', 'http://x/b', 'con_a', 'ACTIVE', NULL,    'shop',     'BLOCK_ON_ERROR', 'high_priority', false, 'dpl_a', 'sac_1', 0, 5,  1,   30,    3600),
	   ('sub_client',   'c', 'c', 'http://x/"c" {é},\', 'con_p', 'ACTIVE', 'clt_a', 'shop', 'NEXT_ON_ERROR', '',        true,  'dpl_b', NULL,    9, 60, -5,  0,     86400),
	   ('sub_paused',   'd', 'd', 'http://x/d', 'con_a', 'PAUSED', NULL,    'stock',    'BLOCK_ON_ERROR', NULL,            true,  NULL,    'sac_2', 3, 30, 99,  86400, 1),
	   ('sub_off',      'e', 'e', 'http://x/e', 'con_d', 'ACTIVE', NULL,    'shop',     'IMMEDIATE',      NULL,            true,  NULL,    NULL,    3, 30, 99,  0,     0),
	   ('sub_platform', 'f', 'f', 'http://x/f', 'con_a', 'ACTIVE', NULL,    'platform', 'IMMEDIATE',      'other',         true,  NULL,    NULL,    3, 30, 99,  0,     0),
	   ('sub_none',     'g', 'g', 'http://x/g', 'con_a', 'ACTIVE', NULL,    'shop',     'IMMEDIATE',      NULL,            true,  NULL,    NULL,    3, 30, 99,  0,     0)`,
	`INSERT INTO msg_subscription_event_types (subscription_id, event_type_code) VALUES
	   ('sub_all', '*:*:*:*'), ('sub_all', 'shop:order:order:*'), ('sub_shop', 'shop:*:*:*'), ('sub_shop', 'platform:*:*:*'),
	   ('sub_client', 'shop:order:order:paid'), ('sub_client', 'stock:*:item:moved'), ('sub_paused', 'stock:bin:item:moved'),
	   ('sub_off', '*:*:*:*'), ('sub_platform', '*:*:*:*')`,
	`INSERT INTO msg_searchable_keys (application_code, key, created_at) VALUES ('shop', 'order', now()), ('shop', 'who', now()), ('stock', 'bin', now())`,
	// The times are the same in every database.
	`CREATE TABLE cmp_replays AS
	 SELECT id, subscription_id, client_id, now() - from_days * interval '1 day' AS from_at,
	        now() - to_days * interval '1 day' - interval '1 minute' AS to_at, now() + place * interval '1 microsecond' AS created_at
	   FROM (VALUES (1, 'srp_lost', 'sub_all', NULL, 50.0, 0.0), (2, 'srp_none_lost', 'sub_shop', NULL, 50, 0),
	                (3, 'srp_new', 'new_all', NULL, 50, 0), (4, 'srp_client', 'new_client', 'clt_a', 39.5, 37),
	                (5, 'srp_old', 'new_old', NULL, 50, 0), (6, 'srp_off', 'sub_off', NULL, 50, 0),
	                (7, 'srp_gone', 'gone', NULL, 50, 0), (8, 'srp_exact', 'new_exact', NULL, 38, 0),
	                (9, 'srp_empty', 'new_empty', NULL, 50, 0)) v(place, id, subscription_id, client_id, from_days, to_days)`,
	`SELECT setseed(0.42)`,
}

// partitionsSQL leaves work for the pass over the partitions: old partitions with rows, others that must stay, a table
// that is not cut, and things seen that are long gone.
var partitionsSQL = []string{
	`DROP TABLE pm_seen_events`,
	`CREATE TABLE pm_seen_events (id text, created_at timestamptz)`,
	`DO $$
	 DECLARE t text; later text := to_char(date_trunc('month', now() AT TIME ZONE 'UTC') + interval '5 months', 'YYYY_MM');
	 BEGIN
	   FOR t IN SELECT relname FROM pg_class WHERE relkind = 'p' AND relnamespace = current_schema()::regnamespace
	              AND relname ~ '^(msg|usage|mail|pm|fng|ing)_' LOOP
	     EXECUTE format('CREATE TABLE %I PARTITION OF %I FOR VALUES FROM (''2020-01-01'') TO (''2020-02-01'')', t || '_2020_01', t);
	     EXECUTE format('CREATE TABLE %I PARTITION OF %I FOR VALUES FROM (''2019-12-01'') TO (''2020-01-01'')', t || '_2019_12', t);
	   END LOOP;
	   -- Names that say no month, one that says it in another way, and a table that is in the way.
	   CREATE TABLE msg_payloads_old PARTITION OF msg_payloads FOR VALUES FROM ('2018-01-01') TO ('2018-02-01');
	   CREATE TABLE msg_payloads_2018_13 PARTITION OF msg_payloads FOR VALUES FROM ('2018-02-01') TO ('2018-03-01');
	   CREATE TABLE msg_payloads_2018_3 PARTITION OF msg_payloads FOR VALUES FROM ('2018-03-01') TO ('2018-04-01');
	   EXECUTE format('CREATE TABLE %I (id text)', 'mail_messages_' || later);
	 END $$`,
	`INSERT INTO msg_payloads (id, created_at, data, size) VALUES ('0OLD000000001', '2020-01-15', '{}', 2), ('0OLD000000002', '2018-01-15', '{}', 2)`,
	`INSERT INTO msg_event_types_seen (type, client_id, last_seen_on) VALUES ('long:gone', '', '2020-01-20'), ('still:here', '', current_date)`,
	`INSERT INTO msg_dispatch_job_values_seen (code, kind, last_seen_on) VALUES ('long:gone', 'EVENT', '2020-01-20'), ('still:here', 'EVENT', current_date)`,
}

// eventsSQL: a few events have the same time, some have no group or a very long one, and some keep their data elsewhere.
const eventsSQL = `
CREATE TABLE cmp_events AS
SELECT n AS place, 'E' || lpad(n::text, 12, '0') AS id,
       (ARRAY['shop:order:order:paid', 'shop:order:order:made', 'stock:bin:item:moved', 'platform:iam:user:created', 'odd', 'shop:order::x'])[1 + (r1 * 5.05)::int] AS type,
       'test://' || n %% 3 AS source,
       CASE WHEN r2 < 0.5 THEN 'subject "' || n || '"' WHEN r2 < 0.6 THEN '' END AS subject,
       now() AS time,
       CASE WHEN r3 < 0.9 THEN jsonb_build_object('n', n, 'text', 'é "x" \ {}, NULL') WHEN r3 < 0.95 THEN 'null'::jsonb END AS data,
       CASE WHEN r3 > 0.8 THEN 'P' || lpad(n::text, 12, '0') END AS payload_id,
       CASE WHEN r2 > 0.7 THEN 'cor-' || n %% 50 END AS correlation_id,
       'dedup-' || n AS deduplication_id,
       CASE WHEN r4 < 0.1 THEN NULL WHEN r4 < 0.12 THEN '' WHEN r4 < 0.15 THEN repeat('é', 95) || n %% 9 ELSE 'orders:"' || g || '",\' END AS message_group,
       (ARRAY['clt_a', 'clt_b', NULL])[1 + g %% 3] AS client_id,
       CASE WHEN r5 < 0.3 THEN jsonb_build_array(jsonb_build_object('key', 'order', 'value', 'o' || g), jsonb_build_object('key', 'order', 'value', 'o' || g),
                                                jsonb_build_object('key', 'who', 'value', repeat('w', (r1 * 250)::int)), jsonb_build_object('key', 'bin', 'value', 'b'), '"odd"'::jsonb)
            WHEN r5 < 0.35 THEN '{"key": "order"}'::jsonb WHEN r5 < 0.4 THEN 'null'::jsonb END AS context_data,
       CASE WHEN r6 < 0.1 THEN 'shop' WHEN r6 < 0.15 THEN 'stock' WHEN r6 < 0.17 THEN 'platform' WHEN r6 < 0.18 THEN 'nobody' END AS audience_application_code,
       now() - interval '40 days' + (n / 3) * interval '100.000001 second' AS created_at
  FROM (SELECT n, floor(random() * 400)::int AS g, random() r1, random() r2, random() r3, random() r4, random() r5, random() r6
          FROM generate_series(1, %d) n) s`

// jobsSQL makes jobs that no event raised.
const jobsSQL = `
CREATE TABLE cmp_jobs AS
SELECT n AS place, 'J' || lpad(n::text, 12, '0') AS id,
       (ARRAY['shop:order:order:send', 'stock:bin', 'mail'])[1 + n %% 3] AS code, 'http://x' AS target_url,
       (ARRAY['clt_a', NULL])[1 + n %% 2] AS client_id, (ARRAY['con_a', NULL, NULL])[1 + n %% 3] AS connection_id,
       CASE n %% 4 WHEN 0 THEN '[]'::jsonb WHEN 1 THEN '{}'::jsonb
                  ELSE jsonb_build_array(jsonb_build_object('key', 'order', 'value', n::text), jsonb_build_object('key', 'who', 'value', '')) END AS metadata,
       now() - interval '20 days' + n * interval '100 second' AS created_at
  FROM generate_series(1, %d) n`

// arrive adds the rows of one wave, and changes jobs that arrived before, as deliveries do.
func arrive(ctx context.Context, pool *pgxpool.Pool, wave int) error {
	for _, sql := range []string{
		`INSERT INTO msg_events (id, type, source, subject, time, data, payload_id, correlation_id, deduplication_id, message_group,
		                         client_id, context_data, audience_application_code, created_at)
		 SELECT id, type, source, subject, time, data, payload_id, correlation_id, deduplication_id, message_group,
		        client_id, context_data, audience_application_code, created_at
		   FROM cmp_events WHERE place * $1 / (SELECT max(place) + 1 FROM cmp_events) = $2`,
		`INSERT INTO msg_dispatch_jobs (id, code, target_url, client_id, connection_id, metadata, created_at, updated_at)
		 SELECT id, code, target_url, client_id, connection_id, metadata, created_at, created_at
		   FROM cmp_jobs WHERE place * $1 / (SELECT max(place) + 1 FROM cmp_jobs) = $2`,
		`UPDATE msg_dispatch_jobs j
		    SET status = (ARRAY['QUEUED', 'PROCESSING', 'COMPLETED', 'FAILED', 'EXPIRED'])[1 + (c.place + $2) % 5], attempt_count = $2,
		        last_error = 'wave ' || $2, updated_at = j.created_at + $2 * interval '1 second'
		   FROM cmp_jobs c
		  WHERE c.id = j.id AND j.created_at = c.created_at AND (c.place + $2) % 3 = 0 AND $1 > 0`,
	} {
		if _, err := pool.Exec(ctx, sql, waves, wave); err != nil {
			return fmt.Errorf("wave %d: %w", wave, err)
		}
	}
	return nil
}

// requestReplays loses some of the jobs, adds subscriptions that missed everything, and requests replays, as operators do.
func requestReplays(ctx context.Context, pool *pgxpool.Pool) error {
	tx, err := pool.Begin(ctx)
	if err != nil {
		return err
	}
	defer func() { _ = tx.Rollback(context.WithoutCancel(ctx)) }()
	for _, sql := range []string{
		`DELETE FROM msg_dispatch_jobs WHERE subscription_id = 'sub_all' AND event_id LIKE 'E%' AND right(event_id, 1) IN ('1', '4', '5')`,
		`DELETE FROM msg_dispatch_jobs_read WHERE subscription_id = 'sub_all' AND event_id LIKE 'E%' AND right(event_id, 1) IN ('1', '4', '5')`,
		`INSERT INTO msg_subscriptions (id, code, name, target, connection_id, status, client_id, application_code, mode, delay_seconds, max_age_seconds) VALUES
		   ('new_all',    'n1', 'n1', 'http://x/1', NULL,    'ACTIVE', NULL,    'shop', 'IMMEDIATE',      0,  0),
		   ('new_client', 'n2', 'n2', 'http://x/2', 'con_p', 'ACTIVE', 'clt_a', NULL,   'BLOCK_ON_ERROR', 60, 8640000),
		   ('new_old',    'n3', 'n3', 'http://x/3', NULL,    'ACTIVE', NULL,    NULL,   'IMMEDIATE',      0,  1),
		   ('new_exact',  'n4', 'n4', 'http://x/4', NULL,    'PAUSED', NULL,    'stock', 'NEXT_ON_ERROR', 0,  0),
		   ('new_empty',  'n5', 'n5', 'http://x/5', NULL,    'ACTIVE', NULL,    NULL,   'IMMEDIATE',      0,  0)`,
		`INSERT INTO msg_subscription_event_types (subscription_id, event_type_code) VALUES
		   ('new_all', '*:*:*:*'), ('new_all', 'shop:order:order:paid'), ('new_client', 'shop:*:*:*'), ('new_client', 'odd'), ('new_old', '*:*:*:*'),
		   ('new_exact', 'stock:bin:item:moved'), ('new_exact', 'a:never:was:seen'), ('new_exact', 'z:never:was:seen')`,
		`INSERT INTO msg_subscription_replays (id, subscription_id, client_id, from_at, to_at, created_at) SELECT * FROM cmp_replays`,
	} {
		if _, err := tx.Exec(ctx, sql); err != nil {
			return fmt.Errorf("%w\nin %s", err, sql)
		}
	}
	return tx.Commit(ctx)
}

type comparison struct {
	name, sql string
	// surged says that rows of surgedClients may differ in a program that is killed.
	surged bool
}

// comparisons are statements whose text rows must be the same in every database. The ids of new jobs differ, and
// so do those of the events of statements and of mail, which usageComparisons and mailComparisons look at.
var comparisons = []comparison{
	{"jobs, every column", `SELECT (to_jsonb(j) - 'projected_at' - CASE WHEN event_id IS NULL THEN '' ELSE 'id' END)::text FROM msg_dispatch_jobs j WHERE code !~ '^platform:(usage|mail):'
	    ORDER BY COALESCE(idempotency_key, id) COLLATE "C"`, false},
	{"order within each group", `SELECT message_group || ': ' || string_agg(event_id, ' ' ORDER BY sequence, created_at, id COLLATE "C") FROM msg_dispatch_jobs
	    WHERE message_group IS NOT NULL AND code !~ '^platform:(usage|mail):' GROUP BY message_group ORDER BY message_group COLLATE "C"`, false},
	{"the list of jobs", `SELECT (to_jsonb(j) - 'projected_at' - CASE WHEN event_id IS NULL THEN '' ELSE 'id' END)::text FROM msg_dispatch_jobs_read j WHERE code !~ '^platform:(usage|mail):'
	    ORDER BY COALESCE(idempotency_key, id) COLLATE "C"`, false},
	{"replays", `SELECT (to_jsonb(r) - 'expired_before' - 'started_at' - 'finished_at' - 'updated_at')::text || (expired_before IS NULL) || (started_at IS NULL) || (finished_at IS NULL)
	    FROM msg_subscription_replays r ORDER BY id COLLATE "C"`, false},
	{"the list of events", `SELECT (to_jsonb(e) - 'projected_at')::text FROM msg_events_read e WHERE type !~ '^platform:(usage|mail):' ORDER BY id COLLATE "C"`, false},
	{"event types seen", `SELECT concat_ws('|', type, client_id, last_seen_on) FROM msg_event_types_seen ORDER BY 1`, true},
	{"job values seen", `SELECT concat_ws('|', code, client_id, subscription_id, dispatch_pool_id, kind, last_seen_on) FROM msg_dispatch_job_values_seen ORDER BY 1`, true},
	{"partitions", `SELECT concat_ws(' ', i.inhparent::regclass, c.relname, pg_get_expr(c.relpartbound, c.oid))
	    FROM pg_inherits i JOIN pg_class c ON c.oid = i.inhrelid WHERE c.relkind = 'r' ORDER BY 1`, false},
	{"old payloads", `SELECT id FROM msg_payloads WHERE created_at < '2021-01-01'`, false},
	{"keys of events", `SELECT concat_ws('|', client_id, key, value, created_at, event_id) FROM msg_event_search_keys ORDER BY 1`, false},
	{"keys of jobs", `SELECT concat_ws('|', client_id, key, value, created_at, job_id) FROM msg_dispatch_job_search_keys ORDER BY 1`, false},
}

// passes tells how each pass went. A program that is killed records another pass than the one that did the work.
const passes = `SELECT (to_jsonb(p) - 'ended_at')::text FROM app_partition_passes p ORDER BY table_name COLLATE "C"`

type fault struct{ name, sql string }

// faults are statements that must find nothing in any database.
var faults = []fault{
	{"an event has two jobs for one subscription", `SELECT idempotency_key FROM msg_dispatch_jobs WHERE event_id IS NOT NULL GROUP BY 1 HAVING count(*) > 1`},
	{"a job is not in the list as it is", `SELECT j.id FROM msg_dispatch_jobs j LEFT JOIN msg_dispatch_jobs_read r ON r.id = j.id AND r.created_at = j.created_at
	    WHERE r.id IS NULL OR r.status <> j.status OR r.updated_at <> j.updated_at OR r.attempt_count <> j.attempt_count`},
}
