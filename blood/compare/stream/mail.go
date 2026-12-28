package main

import (
	"bufio"
	"bytes"
	"context"
	"encoding/json"
	"errors"
	"fmt"
	"log/slog"
	"slices"
	"strings"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/logres/internal/platform/client"
	"github.com/logres-io/logres/internal/platform/mail"
	"github.com/logres-io/logres/internal/platform/mail/provider"
	"github.com/logres-io/logres/internal/platform/shared/platformsink"
	"github.com/logres-io/logres/internal/platform/usage"
)

// noCatchAll leaves out the address that gets what the sandbox does not let out, so that it is dropped.
var noCatchAll bool

// mailSettings are the settings of both, by the names that Go reads. No value is a default. A pass comes too seldom for
// the Blood one to be done in time, unless it hears of the mail that comes in.
func mailSettings() map[string]string {
	s := map[string]string{
		"FC_MAIL_ENVIRONMENT": "non-production", "FC_MAIL_SANDBOX_ALLOW": "@OK.test, zoe@special.test",
		"FC_MAIL_SANDBOX_CATCHALL": "Catch@all.test", "FC_MAIL_PLATFORM_DOMAIN": "mail.ok.test", "FC_MAIL_SEND_BATCH": "60",
		"FC_MAIL_SEND_CONCURRENCY": "7", "FC_MAIL_SURGE_MIN": "5", "FC_MAIL_SURGE_FACTOR": "3", "FC_MAIL_BODY_RETENTION_DAYS": "5",
	}
	if noCatchAll {
		delete(s, "FC_MAIL_SANDBOX_CATCHALL")
	}
	return s
}

func bloodMailSettings() []string {
	out := []string{"LOGRES_MAIL_PROVIDERS=log", "LOGRES_MAIL_SEND_INTERVAL=" + bloodInterval.String()}
	for name, value := range mailSettings() {
		out = append(out, "LOGRES_"+strings.TrimPrefix(name, "FC_")+"="+value)
	}
	return out
}

// bloodInterval is longer than a run may take after the mail came in.
const (
	bloodInterval = 40 * time.Second
	heardWithin   = 15 * time.Second
)

// What the log providers wrote. They are read when both have ended.
var goLetters, bloodLetters bytes.Buffer

type clientCodes struct{ repo *client.Repository }

func (c clientCodes) ClientCode(ctx context.Context, tx pgx.Tx, id string) (string, error) {
	found, err := c.repo.FindByIDTx(ctx, tx, id)
	if err != nil || found == nil {
		return "", err
	}
	return found.Identifier, nil
}

// goMailSender is what mailSenderFor and mailSender in internal/server make, without the checks of domains.
func goMailSender(ctx context.Context, pool *pgxpool.Pool, sink *platformsink.Sink) *mail.Sender {
	settings := mailSettings()
	wake := make(chan struct{}, 1)
	go mail.ListenIngested(ctx, pool, wake)
	return &mail.Sender{
		Pool: pool, Providers: []provider.Provider{provider.NewLog(slog.New(slog.NewJSONHandler(&goLetters, nil)))},
		Ledger: usage.NewLedger(pool, usageConfig.GraceDays), Events: sink, Clients: clientCodes{client.NewRepository(pool)},
		Config: mail.LoadConfig(func(name string) string { return settings[name] }), Wake: wake,
		PlatformApplicationID: func(context.Context, pgx.Tx) (string, error) { return "app_platform", nil },
	}
}

// mailSQL makes mail for every rule. Each goes on its own type and client, so that one rule does not hide another, and
// is due at another time, so that all is decided in one order.
var mailSQL = []string{
	`INSERT INTO app_applications (id, code, name, type) VALUES ('app_platform', 'platform', 'Platform', 'APPLICATION') ON CONFLICT DO NOTHING`,
	`INSERT INTO tnt_clients (id, name, identifier) SELECT 'clt_m_' || k, k, 'mail-' || k
	   FROM unnest(ARRAY['one', 'two', 'paused', 'drop', 'hold', 'day', 'month', 'own', 'every', 'both', 'surge', 'busy', 'bulk', 'sender']) k`,
	`CREATE FUNCTION cmp_type(k text, sub text, declared int DEFAULT 0, operators int DEFAULT NULL, essential boolean DEFAULT false) RETURNS void LANGUAGE sql AS $$
	   INSERT INTO usage_meters (id, code, application_id, application_code, subdomain, aggregate, meter_name, name, unit, retired)
	   VALUES ('mtr_m_' || k, 'platform:mail:sent:' || k, 'app_platform', 'platform', 'mail', 'sent', k, k, 'count', false);
	   INSERT INTO mail_types (id, code, application_id, application_code, subdomain, aggregate, message_name, name, declared_repeat_window_seconds,
	                           repeat_window_seconds, essential, meter_id)
	   VALUES ('mty_' || k, 'shop:' || sub || ':mail:' || k, 'app_shop', 'shop', sub, 'mail', k, 'Mail "é" ' || k, declared, operators, essential, 'mtr_m_' || k) $$`,
	`SELECT cmp_type(k, 'sub_' || k) FROM unnest(ARRAY['plain', 'old', 'paused', 'cap', 'limit1', 'limit2', 'limit3', 'limit4', 'limit5', 'limit6', 'surge', 'busy', 'sandbox', 'sender', 'sender2']) k`,
	`SELECT cmp_type('repeat', 'r', 3600), cmp_type('again', 'r', 3600, 0), cmp_type('longer', 'r', 0, 7200), cmp_type('must', 'm', 0, NULL, true)`,
	`CREATE SEQUENCE cmp_place`,
	// One message with a copy for each address. What is not said in o has a usual value; the times are in seconds from now.
	`CREATE FUNCTION cmp_mail(k text, client text, addresses text[] DEFAULT NULL, o jsonb DEFAULT '{}', app text DEFAULT 'shop') RETURNS void LANGUAGE plpgsql AS $$
	 DECLARE n bigint; made timestamptz; ends timestamptz; address text; role int := 0;
	 BEGIN
	   n := nextval('cmp_place');
	   made := now() - COALESCE((o ->> 'age')::int, 7200) * interval '1 second' + n * interval '1 millisecond';
	   ends := now() + COALESCE((o ->> 'expires')::int, 86400) * interval '1 second';
	   INSERT INTO mail_messages (id, created_at, application_id, application_code, client_id, type_id, type_code, sender_code, reply_to, subject, text_body, html_body,
	                              headers, reference, correlation_id, expires_at, received_by)
	   SELECT 'message-' || n, made, 'app_' || app, app, 'clt_m_' || client, t.id, t.code, o ->> 'sender', NULL, 'Subject "é" \ ' || n,
	          CASE WHEN o ? 'empty' OR n % 3 = 1 THEN NULL ELSE 'Text é ' || n || E'\n.' END, CASE WHEN o ? 'empty' OR n % 3 = 2 THEN NULL ELSE '<p>é ' || n END,
	          '{"to": [{"address": "a@ok.test"}]}', CASE WHEN n % 4 > 0 THEN 'ref "' || n END, 'cor-' || n, ends, 'prn_' || n % 2
	     FROM mail_types t WHERE t.id = 'mty_' || k;
	   FOREACH address IN ARRAY COALESCE(addresses, ARRAY['To' || n || '@Ok.test']) LOOP
	     role := role + 1;
	     INSERT INTO mail_deliveries (id, created_at, message_id, application_id, client_id, type_id, subdomain, recipient, recipient_lower, role, fingerprint, status,
	                                  next_attempt_at, attempts, lease_until, expires_at, counted_at, updated_at)
	     SELECT 'mdl_' || n || '_' || role, made, 'message-' || n, 'app_' || app, 'clt_m_' || client, t.id, t.subdomain, address, lower(address),
	            (ARRAY['TO', 'CC', 'BCC'])[role], decode(md5(COALESCE(o ->> 'print', n || '/' || role)), 'hex'), COALESCE(o ->> 'status', 'PENDING'),
	            CASE WHEN COALESCE(o ->> 'status', 'PENDING') IN ('PENDING', 'HELD') THEN now() - interval '1 hour' + (n * 10 + role) * interval '1 millisecond' + COALESCE((o ->> 'due')::int, 0) * interval '1 second' END,
	            5, now() + (o ->> 'lease')::int * interval '1 second', ends, now() - (o ->> 'counted')::int * interval '1 second', made
	       FROM mail_types t WHERE t.id = 'mty_' || k;
	   END LOOP;
	 END $$`,
	`CREATE FUNCTION cmp_used(client text, k text, hour int, day int, month int) RETURNS void LANGUAGE sql AS $$
	   INSERT INTO usage_counters (client_id, meter_id, window_kind, window_start, application_id, quantity, entries, late_quantity, late_entries)
	   SELECT 'clt_m_' || client, 'mtr_m_' || k, w.kind, date_trunc(lower(w.kind), now() AT TIME ZONE 'UTC') AT TIME ZONE 'UTC', 'app_platform', w.n, w.n, 0, 0
	     FROM (VALUES ('HOUR', hour), ('DAY', day), ('MONTH', month)) w(kind, n) $$`,
	`CREATE FUNCTION cmp_limit(level text, client text, k text, hour int, day int, month int, action text) RETURNS void LANGUAGE sql AS $$
	   INSERT INTO mail_limits (id, level, client_id, application_id, subdomain, type_id, per_hour, per_day, per_month, action, created_at, updated_at)
	   SELECT 'mlm_' || nextval('cmp_place'), level, 'clt_m_' || client, CASE WHEN level <> 'CLIENT' THEN 'app_shop' END, CASE WHEN level = 'SUBDOMAIN' THEN k END,
	          CASE WHEN level = 'TYPE' THEN 'mty_' || k END, hour, day, month, action, now(), now() $$`,
	// Senders: of the application, of a client, and on domains that only another provider knows. Domains that are not verified
	// are in compare/mail, where both check them.
	`INSERT INTO mail_domains (id, domain, client_id, ownership_token, status, provider_status, created_at, updated_at) VALUES
	   ('mdm_ours', 'mail.ok.test', NULL, 't', 'VERIFIED', '{"log": "VERIFIED", "ses": "PENDING"}', now(), now()),
	   ('mdm_client', 'client.test', 'clt_m_sender', 't', 'VERIFIED', '{"log": "VERIFIED"}', now(), now()),
	   ('mdm_waits', 'waits.test', NULL, 't', 'VERIFIED', '{"log": "PENDING"}', now(), now()),
	   ('mdm_other', 'other.test', NULL, 't', 'VERIFIED', '{"ses": "VERIFIED", "log": "PENDING"}', now(), now())`,
	`INSERT INTO mail_senders (id, application_id, client_id, code, local_part, domain_id, created_at, updated_at) VALUES
	   ('msn_1', 'app_shop', NULL, 'news', 'news', 'mdm_ours', now(), now()), ('msn_2', 'app_shop', 'clt_m_sender', 'news', 'news', 'mdm_client', now(), now()),
	   ('msn_3', 'app_shop', NULL, 'waits', 'waits', 'mdm_waits', now(), now()), ('msn_4', 'app_shop', NULL, 'other', 'other', 'mdm_other', now(), now()),
	   ('msn_5', 'app_shop', NULL, 'half', 'half', 'mdm_ours', now(), now()), ('msn_6', 'app_shop', 'clt_m_sender', 'half', 'half', 'mdm_waits', now(), now()),
	   ('msn_7', 'app_shop', 'clt_m_sender', 'default', 'x', 'mdm_other', now(), now())`,
	`INSERT INTO mail_app_settings (application_id, recipient_per_hour, recipient_per_day, updated_at) VALUES ('app_cap', 2, 4, now())`,
	`INSERT INTO mail_pauses (id, application_id, client_id, type_id, reason, created_at) VALUES ('mps_app', 'app_stock', NULL, NULL, 'OPERATOR', now()),
	   ('mps_client', 'app_shop', 'clt_m_paused', NULL, 'OPERATOR', now()), ('mps_type', 'app_shop', NULL, 'mty_paused', 'OPERATOR', now())`,
	`INSERT INTO mail_suppressions (id, client_key, address_lower, reason, created_at) VALUES ('msp_1', 'clt_m_one', 'bounced@ok.test', 'BOUNCE', now()),
	   ('msp_2', '', 'gone@ok.test', 'COMPLAINT', now())`,
	`SELECT cmp_mail('plain', 'one', ARRAY['A@ok.test', 'b@ok.test', 'c@Ok.Test']), cmp_mail('plain', NULL), cmp_mail('plain', 'gone'),
	        cmp_mail('plain', 'two', NULL, '{"status": "HELD"}'), cmp_mail('plain', 'two', NULL, '{"due": 90000}'), cmp_mail('plain', 'two', NULL, '{"empty": 1}'),
	        cmp_mail('plain', 'two', NULL, '{"expires": -5}'), cmp_mail('plain', NULL, NULL, '{"expires": -5, "status": "HELD"}'),
	        cmp_mail('plain', 'two', NULL, '{"expires": -5, "counted": 4000}'),
	        cmp_mail('plain', 'two', NULL, '{"status": "SENDING", "lease": -5, "counted": 400}'), cmp_mail('plain', 'two', NULL, '{"status": "SENDING", "lease": 90000, "counted": 400}')`,
	`SELECT cmp_mail('plain', 'one', NULL, '{}', 'stock'), cmp_mail('plain', NULL, NULL, '{"expires": 1200}', 'stock'), cmp_mail('plain', 'paused'), cmp_mail('paused', 'one'),
	        cmp_mail('paused', NULL), cmp_mail('paused', 'one', NULL, '{"expires": -5}'), cmp_mail('paused', 'one', NULL, '{"counted": 500}')`,
	`SELECT cmp_mail(k, client, NULL, jsonb_build_object('print', k || client)) FROM unnest(ARRAY['repeat', 'again', 'longer', 'repeat', 'again', 'longer']) k, unnest(ARRAY['one', 'two']) client`,
	`SELECT cmp_mail('repeat', 'one', NULL, '{"print": "long ago", "status": "SENT", "counted": 3700}'), cmp_mail('repeat', 'one', NULL, '{"print": "long ago"}'),
	        cmp_mail('longer', 'one', NULL, '{"print": "less long", "status": "SENT", "counted": 3700}'), cmp_mail('longer', 'one', NULL, '{"print": "less long"}'),
	        cmp_mail('repeat', 'one', NULL, '{"print": "long ago", "counted": 100}')`,
	`SELECT cmp_mail('plain', c, ARRAY[a]) FROM (VALUES ('one', 'Bounced@ok.test'), ('two', 'bounced@ok.test'), (NULL, 'gone@ok.test'), ('two', 'gone@ok.test'), (NULL, 'bounced@ok.test')) v(c, a)`,
	// The cap of an address: by the settings of the application, over a day, by default, and not for what is essential.
	`SELECT cmp_mail('cap', NULL, ARRAY['cap@ok.test'], '{}', 'cap') FROM generate_series(1, 3)`,
	`SELECT cmp_mail('cap', 'one', ARRAY['day@ok.test'], '{"status": "SENT", "counted": 18000}', 'cap') FROM generate_series(1, 4)`,
	`SELECT cmp_mail('cap', 'one', ARRAY['day@ok.test'], '{}', 'cap'), cmp_mail('cap', 'two', ARRAY['day@ok.test'], '{}', 'cap'), cmp_mail('must', 'one', ARRAY['day@ok.test'], '{}', 'cap')`,
	`SELECT cmp_mail('old', 'one', ARRAY['usual@ok.test'], '{"status": "SENT", "counted": 1800}') FROM generate_series(1, 19)`,
	`SELECT cmp_mail('cap', 'one', ARRAY['Usual@ok.test']) FROM generate_series(1, 2)`,
	// Limits.
	`SELECT cmp_limit('CLIENT', 'drop', NULL, 3, NULL, NULL, 'DROP'), cmp_used('drop', 'old', 2, 2, 2),
	        cmp_limit('TYPE', 'hold', 'limit1', 1, 50, NULL, 'HOLD'),
	        cmp_limit('APPLICATION', 'day', NULL, 1, 11, NULL, 'HOLD'), cmp_used('day', 'limit2', 0, 10, 10), cmp_used('day', 'must', 0, 0, 10),
	        cmp_limit('SUBDOMAIN', 'month', 'sub_limit3', NULL, NULL, 8, 'DROP'), cmp_used('month', 'limit3', 0, 0, 7), cmp_used('month', 'limit4', 90, 90, 90),
	        cmp_limit('TYPE', NULL, 'limit5', NULL, 0, NULL, 'DROP'), cmp_limit('TYPE', 'own', 'limit5', 100, NULL, NULL, 'DROP'),
	        cmp_limit('CLIENT', 'both', NULL, 0, NULL, 0, 'HOLD'), cmp_limit('TYPE', 'both', 'limit6', NULL, NULL, 0, 'DROP')`,
	`SELECT cmp_mail('limit1', 'drop'), cmp_mail('limit2', 'drop'), cmp_mail('must', 'drop'), cmp_mail('limit1', 'drop', NULL, '{"status": "SENDING", "lease": -5, "counted": 400}')`,
	`SELECT cmp_mail(k, c) FROM (VALUES ('limit1', 'hold'), ('limit1', 'hold'), ('limit2', 'hold'), ('limit2', 'day'), ('limit2', 'day'), ('limit3', 'month'), ('limit3', 'month'),
	                                    ('limit4', 'month'), ('limit5', 'own'), ('limit5', 'every'), ('limit5', NULL), ('limit6', 'both'), ('limit5', 'both')) v(k, c)`,
	// Surges: from nothing, and on a type of which much is usual, so that a few more go out before it is one.
	`SELECT cmp_mail('surge', 'surge') FROM generate_series(1, 9)`,
	`SELECT cmp_mail('surge', 'two'), cmp_mail('surge', NULL)`,
	`SELECT cmp_mail('busy', 'busy', NULL, jsonb_build_object('status', 'SENT', 'counted', 9000 + n)) FROM generate_series(1, 700) n`,
	`SELECT cmp_mail('busy', 'busy') FROM generate_series(1, 9)`,
	`SELECT cmp_mail('sandbox', c, ARRAY['x@elsewhere.test', 'ZOE@special.test', 'y@special.test']) FROM unnest(ARRAY['one', NULL]) c`,
	`SELECT cmp_mail(k, c, NULL, jsonb_build_object('sender', s)) FROM (VALUES ('sender', 'sender'), ('sender2', 'two')) v(k, c), unnest(ARRAY['default', 'news', 'waits', 'other', 'half']) s`,
	`SELECT cmp_mail('sender', 'one', NULL, '{"sender": "nobody"}'), cmp_mail('sender', NULL, NULL, '{"sender": "news"}'), cmp_mail('sender2', 'sender', NULL, '{"sender": "waits"}', 'cap')`,
	`SELECT cmp_mail('must', 'bulk') FROM generate_series(1, 150)`,
	// For the upkeep: old bodies, some still needed, and what items are known by.
	`SELECT cmp_mail('old', NULL, NULL, jsonb_build_object('status', s, 'age', 86400 * days, 'due', 90000, 'lease', CASE WHEN s = 'SENDING' THEN 90000 END))
	   FROM unnest(ARRAY['SENT', 'DROPPED', 'PENDING', 'HELD', 'SENDING']) s, unnest(ARRAY[4, 6]) days`,
	`INSERT INTO mail_ingest_keys (application_id, kind, client_key, key, message_id, created_at)
	 SELECT 'app_shop', 'KEY', '', 'key-' || n, 'message', now() - CASE WHEN n <= 5300 THEN 8 ELSE 6 END * interval '1 day' FROM generate_series(1, 5310) n`,
}

// surgesMade is how many of the types are paused for a surge.
const surgesMade = 2

// arriveMail is mail that comes in while they run, as the API takes it.
func arriveMail(ctx context.Context, pool *pgxpool.Pool) error {
	return pgx.BeginFunc(ctx, pool, func(tx pgx.Tx) error {
		for _, sql := range []string{
			`SELECT cmp_mail('must', 'bulk') FROM generate_series(1, 20)`,
			`SELECT cmp_mail('plain', NULL), cmp_mail('surge', 'surge')`,
			`SELECT pg_notify('fc_mail_ingested', '')`,
		} {
			if _, err := tx.Exec(ctx, sql); err != nil {
				return err
			}
		}
		return nil
	})
}

const mailLeft = `SELECT (SELECT count(*) FROM mail_deliveries WHERE status IN ('PENDING', 'HELD') AND next_attempt_at <= now() OR status = 'SENDING' AND lease_until < now() + interval '1 hour')
	+ (SELECT count(*) FROM mail_ingest_keys WHERE created_at < now() - interval '7 days')
	+ (SELECT count(*) FROM mail_messages m WHERE bodies_removed_at IS NULL AND created_at < now() - interval '5 days'
	      AND NOT EXISTS (SELECT 1 FROM mail_deliveries d WHERE d.message_id = m.id AND d.status IN ('PENDING', 'HELD', 'SENDING')))`

// waitForMail waits until no mail is due, then lets more come in and waits again.
func waitForMail(ctx context.Context, name string, pool *pgxpool.Pool, ended <-chan error) error {
	if err := waitForNone(ctx, pool, ended, mailLeft); err != nil {
		return err
	}
	if err := arriveMail(ctx, pool); err != nil {
		return err
	}
	began := time.Now()
	if err := waitForNone(ctx, pool, ended, mailLeft); err != nil {
		return err
	}
	if took := time.Since(began); name == "blood" && took > heardWithin {
		return fmt.Errorf("it did not hear of the mail that came in: it was sent after %s", took)
	}
	return nil
}

func waitForNone(ctx context.Context, pool *pgxpool.Pool, ended <-chan error, sql string) error {
	for {
		var left int
		if err := pool.QueryRow(ctx, sql).Scan(&left); err != nil {
			return err
		}
		if left == 0 {
			return nil
		}
		select {
		case err := <-ended:
			return fmt.Errorf("it ended by itself with %d left: %w", left, err)
		case <-time.After(50 * time.Millisecond):
		}
	}
}

// waitForHour waits when the hour is almost over: limits are for an hour, and the mail that is held waits for the next.
func waitForHour(ctx context.Context) error {
	next := time.Now().Truncate(time.Hour).Add(time.Hour)
	if left := time.Until(next); left < time.Minute {
		fmt.Printf("waiting %s for the next hour\n", left.Round(time.Second))
		select {
		case <-ctx.Done():
			return ctx.Err()
		case <-time.After(left + time.Second):
		}
	}
	return nil
}

// endLeases gives back at once what a killed program was sending. It waits five minutes otherwise.
func endLeases(ctx context.Context, dsn string) error {
	conn, err := pgx.Connect(ctx, dsn)
	if err != nil {
		return err
	}
	defer func() { _ = conn.Close(context.WithoutCancel(ctx)) }()
	_, err = conn.Exec(ctx, `UPDATE mail_deliveries SET lease_until = now() - interval '1 second' WHERE status = 'SENDING' AND lease_until < now() + interval '1 hour'`)
	return err
}

// letters are what a log provider wrote: the mail as a provider gets it.
func letters(log *bytes.Buffer) ([]string, error) {
	var out []string
	lines := bufio.NewScanner(log)
	lines.Buffer(nil, 1<<20)
	for lines.Scan() {
		var l struct {
			Msg    string
			Fields map[string]any
		}
		var flat map[string]any
		if err := errors.Join(json.Unmarshal(lines.Bytes(), &l), json.Unmarshal(lines.Bytes(), &flat)); err != nil {
			return nil, err
		}
		if l.Fields == nil {
			l.Fields = flat
		}
		if l.Fields["delivery_id"] == nil {
			continue
		}
		var parts []string
		for _, name := range []string{"delivery_id", "message_id", "recipient", "subject", "text", "html_bytes"} {
			parts = append(parts, fmt.Sprintf("%v", l.Fields[name]))
		}
		out = append(out, strings.Join(parts, "|"))
	}
	slices.Sort(out)
	return out, lines.Err()
}

func compareLetters() (bool, error) {
	want, err := letters(&goLetters)
	if err != nil {
		return false, err
	}
	got, err := letters(&bloodLetters)
	if err != nil {
		return false, err
	}
	return tellDifference("blood", "mail given to a provider", want, got), nil
}

var mailComparisons = []comparison{
	{"mail", `SELECT concat_ws('|', id, type_id, client_id, recipient, status, reason, 'error:' || last_error, provider, provider_message_id, counted_at IS NULL, next_attempt_at IS NULL, lease_until IS NULL,
	       sent_at IS NULL, dropped_at IS NULL, CASE WHEN last_error = 'LIMITED' OR next_attempt_at = expires_at THEN next_attempt_at END) FROM mail_deliveries ORDER BY id`, true},
	{"pauses", `SELECT concat_ws('|', CASE WHEN reason = 'SURGE' THEN left(id, 4) || length(id) ELSE id END, application_id, client_id, type_id, reason, created_by) FROM mail_pauses ORDER BY 1`, false},
	{"mail on the meters", `SELECT (to_jsonb(u) - ARRAY['occurred_at', 'counted_at', 'recorded_at'])::text || (occurred_at = counted_at) || (counted_at = recorded_at) FROM usage_entries u ORDER BY id`, false},
	{"counters of mail", `SELECT to_jsonb(c)::text FROM usage_counters c WHERE meter_id LIKE 'mtr\_m\_%' ORDER BY client_id, meter_id, window_kind, window_start`, false},
	{"bodies", `SELECT concat_ws('|', id, text_body, html_body, headers, bodies_removed_at IS NULL) FROM mail_messages ORDER BY id`, false},
	{"what items are known by", `SELECT key FROM mail_ingest_keys ORDER BY key`, false},
	{"events of mail", `SELECT concat_ws('|', (to_jsonb(e) - ARRAY['id', 'subject', 'time', 'data', 'payload_id', 'deduplication_id', 'created_at', 'projected_at', 'fanned_out_at'])::text,
	           CASE WHEN e.type LIKE '%:paused' THEN regexp_replace(e.subject, 'mps_\w+$', 'mps') ELSE e.subject END, replace(e.deduplication_id, e.id, '<id>'), length(e.id), length(e.payload_id),
	           e.data IS NULL, p.ref IS NULL, p.size = octet_length(p.data), COALESCE(p.data, e.data::text)::jsonb)
	      FROM msg_events e LEFT JOIN msg_payloads p ON p.id = e.payload_id AND p.created_at = e.created_at WHERE e.type LIKE 'platform:mail:%' ORDER BY e.type, 1`, true},
	{"events of mail in the list", `SELECT concat_ws('|', type, client_id, message_group, correlation_id, count(*)) FROM msg_events_read WHERE type LIKE 'platform:mail:%' GROUP BY type, client_id, message_group, correlation_id ORDER BY 1`, true},
	{"jobs of mail", `SELECT concat_ws('|', code, subscription_id, client_id, replace(message_group, subscription_id, ''), status, count(*)) FROM msg_dispatch_jobs
	    WHERE code LIKE 'platform:mail:%' GROUP BY code, subscription_id, client_id, message_group, status ORDER BY 1`, true},
}

// mailTimes differ in a program that is killed: it tries some mail more often. What waits for a time that is set is among the mail.
var mailTimes = comparison{"when mail is tried again", `SELECT concat_ws('|', id, attempts, CASE WHEN next_attempt_at < expires_at AND last_error <> 'LIMITED' THEN round(extract(epoch FROM next_attempt_at - updated_at)) END) FROM mail_deliveries
    WHERE last_error IS NOT NULL OR status IN ('SENT', 'DROPPED', 'SENDING') ORDER BY id`, false}

// surgedClients are paused while they run. Mail that was being sent when the program was killed is then held, and
// not sent, if the pause came first: how much of it depends on the moment.
var surgedClients = []string{"clt_m_surge", "clt_m_busy"}

func withoutSurged(rows []string) []string {
	return slices.DeleteFunc(slices.Clone(rows), func(row string) bool {
		return slices.ContainsFunc(surgedClients, func(c string) bool { return strings.Contains(row, c) })
	})
}

var mailFaults = []fault{
	{"mail that is done with has not one event", `SELECT d.id FROM mail_deliveries d LEFT JOIN msg_events e ON e.subject = 'platform.mail.delivery.' || d.id
	    WHERE d.status IN ('SENT', 'DROPPED') AND d.updated_at > d.created_at GROUP BY d.id HAVING count(e.id) <> 1`},
	{"mail that is not done with has an event", `SELECT d.id FROM mail_deliveries d JOIN msg_events e ON e.subject = 'platform.mail.delivery.' || d.id WHERE d.status NOT IN ('SENT', 'DROPPED')`},
}
