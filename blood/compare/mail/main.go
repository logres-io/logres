// Command mail lets the Go and the Blood mail sender work on the same mail, each with stand-ins for SendGrid, Amazon SES and
// a name server or an SMTP server, and compares what the stand-ins were asked and what is in the database at the end.
//
//	go run ./blood/compare/mail -url postgres://postgres:pw@127.0.0.1:5432/postgres -blood blood/build/stream
//
// With -mode smtp or implicit the mail goes to the SMTP server, and with -mode line that server does something else wrong in
// each conversation, before it hears of the mail.
//
// It drops and makes databases named cmp_mail_* on the server it is given.
package main

import (
	"bytes"
	"context"
	"crypto/sha256"
	"crypto/tls"
	"encoding/hex"
	"errors"
	"flag"
	"fmt"
	"io"
	"log"
	"net"
	"net/http"
	"net/url"
	"os"
	"os/exec"
	"slices"
	"strconv"
	"strings"
	"syscall"
	"time"

	"github.com/aws/aws-sdk-go-v2/aws"
	"github.com/aws/aws-sdk-go-v2/credentials"
	"github.com/aws/aws-sdk-go-v2/service/sesv2"
	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"
	"golang.org/x/sync/errgroup"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/go-sdk/usecasepgx"
	"github.com/logres-io/logres/internal/migrate"
	"github.com/logres-io/logres/internal/platform/client"
	"github.com/logres-io/logres/internal/platform/mail"
	mailops "github.com/logres-io/logres/internal/platform/mail/operations"
	"github.com/logres-io/logres/internal/platform/mail/provider"
	"github.com/logres-io/logres/internal/platform/shared/platformsink"
	"github.com/logres-io/logres/internal/platform/usage"
)

func main() {
	server := flag.String("url", "", "a PostgreSQL server to make the databases on")
	binary := flag.String("blood", "blood/build/stream", "the Blood stream processor")
	mode := flag.String("mode", "http", "http (SendGrid and SES), smtp, implicit or line")
	flag.Parse()
	if *server == "" {
		flag.Usage()
		return
	}
	ctx, cancel := context.WithTimeout(context.Background(), 90*time.Second)
	defer cancel()
	if err := run(ctx, *server, *binary, *mode); err != nil {
		cancel()
		log.Fatal(err) //nolint:gocritic // cancel was called
	}
}

func sha256Hex(b []byte) string {
	sum := sha256.Sum256(b)
	return hex.EncodeToString(sum[:])
}

type side struct {
	name, dsn string
	mode      string
	standIns  *standIns
	metrics   []string
}

// pair is Go and Blood at the same work. does is what the SMTP server does wrong, one thing in each conversation.
type pair struct {
	does  []string
	sides []*side
}

func run(ctx context.Context, server, binary, mode string) error {
	dir, err := os.MkdirTemp("", "cmp_mail")
	if err != nil {
		return err
	}
	defer func() { _ = os.RemoveAll(dir) }()
	certs, err := makeCertificates(dir)
	if err != nil {
		return err
	}
	does := [][]string{nil}
	if mode == "line" {
		does = lineCases
	}
	prefix := "cmp_mail_" + mode + "_"
	admin, err := pgx.Connect(ctx, server)
	if err != nil {
		return err
	}
	defer func() { _ = admin.Close(context.WithoutCancel(ctx)) }()
	seed, err := makeDatabase(ctx, admin, server, prefix+"seed", "template1")
	if err != nil {
		return err
	}
	if err := prepare(ctx, seed, mode == "line"); err != nil {
		return err
	}
	var pairs []*pair
	for i, d := range does {
		p := &pair{does: d, sides: []*side{{name: "go", mode: mode}, {name: "blood", mode: mode}}}
		for _, s := range p.sides {
			if s.dsn, err = makeDatabase(ctx, admin, server, fmt.Sprintf("%s%s_%d", prefix, s.name, i), prefix+"seed"); err != nil {
				return err
			}
			if s.standIns, err = startStandIns(); err != nil {
				return err
			}
			defer s.standIns.close()
			if mode != "http" {
				if err := s.standIns.startSMTP(certs, mode == "implicit" || len(d) > 0 && strings.HasPrefix(d[0], "implicit-"), d); err != nil {
					return err
				}
				if err := addMails(ctx, s.dsn, len(d)); err != nil {
					return err
				}
			}
		}
		pairs = append(pairs, p)
	}
	var work errgroup.Group
	for _, p := range pairs {
		for _, s := range p.sides {
			work.Go(func() error {
				var err error
				if s.name == "go" {
					err = s.runGo(ctx)
				} else {
					err = s.runBlood(ctx, binary)
				}
				if err != nil {
					return fmt.Errorf("%v: %w", p.does, err)
				}
				return nil
			})
		}
	}
	if err := work.Wait(); err != nil {
		return err
	}
	var bad error
	for _, p := range pairs {
		if len(p.does) > 0 {
			fmt.Printf("== %s\n", strings.Join(p.does, " "))
		}
		bad = errors.Join(bad, compare(ctx, p.sides[0], p.sides[1]))
	}
	return bad
}

func makeDatabase(ctx context.Context, admin *pgx.Conn, server, name, template string) (string, error) {
	for _, sql := range []string{"DROP DATABASE IF EXISTS " + name + " WITH (FORCE)", "CREATE DATABASE " + name + " TEMPLATE " + template} {
		if _, err := admin.Exec(ctx, sql); err != nil {
			return "", err
		}
	}
	u, err := url.Parse(server)
	if err != nil {
		return "", err
	}
	u.Path = "/" + name
	return u.String(), nil
}

// The address says what the stand-ins answer: SendGrid looks at its first word, and SES and the SMTP server at its last.
var addresses = []string{
	"zoe@ok.test", "noid@ok.test", "to400@ok.test", "reply400.fine@ok.test", "s401.fine@ok.test", "s413.fine@ok.test", "s429.fine@ok.test", "s500.fine@ok.test", "cut.fine@ok.test",
	"s500.reject@ok.test", "s500.from@ok.test", "s500.denied@ok.test", "s500.badrequest@ok.test", "s500.paused@ok.test", "s500.throttled@ok.test", "s500.busy@ok.test",
	"s500.five@ok.test", "s500.odd@ok.test", "s500.cut@ok.test",
	"x.rcpt550@ok.test", "x.rcpt451@ok.test", "x.rcpt535@ok.test", "x.rcpt251@ok.test", "x.rcptcut@ok.test", "x.data554@ok.test", "x.data451@ok.test", "x.data250@ok.test",
	"x.end554@ok.test", "x.end451@ok.test", "x.end530@ok.test", "x.endcut@ok.test", "x.quitcut@ok.test", "ünï@ok.test",
}

// seedMails is how many of the statements come before the mails.
const seedMails = 9

var seedSQL = []string{
	`INSERT INTO app_applications (id, code, name, type) VALUES ('app_platform', 'platform', 'Platform', 'APPLICATION'), ('app_shop', 'shop', 'Shop', 'APPLICATION'), ('app_bare', 'bare', 'Bare', 'APPLICATION') ON CONFLICT DO NOTHING`,
	`INSERT INTO tnt_clients (id, name, identifier) VALUES ('clt_one', 'One', 'one')`,
	`INSERT INTO usage_meters (id, code, application_id, application_code, subdomain, aggregate, meter_name, name, unit, retired)
	 VALUES ('mtr_m', 'platform:mail:sent:t', 'app_platform', 'platform', 'mail', 'sent', 't', 't', 'count', false)`,
	`INSERT INTO mail_types (id, code, application_id, application_code, subdomain, aggregate, message_name, name, declared_repeat_window_seconds, essential, meter_id)
	 VALUES ('mty_t', 'shop:orders:mail:t', 'app_shop', 'shop', 'orders', 'mail', 't', 'T', 0, false, 'mtr_m')`,
	`INSERT INTO mail_domains (id, domain, client_id, ownership_token, status, provider_status, created_at, updated_at) VALUES
	   ('mdm_both', 'both.test', NULL, 't', 'VERIFIED', '{"sendgrid": "VERIFIED", "ses": "VERIFIED", "smtp": "VERIFIED"}', now(), now()),
	   ('mdm_ses', 'ses.test', NULL, 't', 'VERIFIED', '{"sendgrid": "PENDING", "ses": "VERIFIED", "smtp": "VERIFIED"}', now(), now()),
	   ('mdm_none', 'none.test', NULL, 't', 'VERIFIED', '{"smtp": "VERIFIED"}', now(), now()),
	   ('mdm_ours', 'ours.test', NULL, 't', 'VERIFIED', '{"sendgrid": "VERIFIED", "smtp": "VERIFIED"}', now(), now())`,
	// Domains to check. The name says what the stand-ins answer.
	`INSERT INTO mail_domains (id, domain, client_id, ownership_token, status, provider_status, ownership_verified_at, created_at, updated_at)
	 SELECT 'mdm_' || n, d, CASE WHEN n % 2 = 0 THEN 'clt_one' END, 'token-' || d, 'PENDING', s::jsonb, CASE WHEN owned THEN '2026-01-02'::timestamptz END, now() + n * interval '1 second', now()
	   FROM (VALUES (1, 'right.sg-valid.test', '{}', false), (2, 'right.ses-valid.test', '{"smtp": "FAILED"}', false), (3, 'norecord.sg-valid.test', '{}', false),
	                (4, 'wrong.ses-valid.test', '{}', false), (5, 'parts.sg-waits.ses-valid.test', '{}', false), (6, 'parts.sg-waits.ses-failed.test', '{}', false),
	                (7, 'sg-lost.ses-lost.test', '{"sendgrid": "VERIFIED"}', false), (8, 'norecord.ses-valid.sg-valid.test', '{"ses": "PENDING"}', true),
	                (9, 'dnsfails.sg-valid.test', '{}', false), (10, 'right.nobody.test', '{"smtp": "VERIFIED"}', false)) v(n, d, s, owned)`,
	`INSERT INTO mail_senders (id, application_id, client_id, code, local_part, display_name, domain_id, created_at, updated_at) VALUES
	   ('msn_1', 'app_shop', NULL, 'default', 'news', 'Zoë, "Shop"', 'mdm_both', now(), now()), ('msn_2', 'app_shop', NULL, 'ses', 'a..b', NULL, 'mdm_ses', now(), now()),
	   ('msn_3', 'app_shop', NULL, 'none', 'x', NULL, 'mdm_none', now(), now()), ('msn_4', 'app_shop', NULL, 'checked', 'x', 'Plain Name', 'mdm_1', now(), now()),
	   ('msn_5', 'app_shop', 'clt_one', 'ses', 'one', NULL, 'mdm_2', now(), now()), ('msn_6', 'app_shop', NULL, 'waits', 'x', NULL, 'mdm_3', now(), now()),
	   ('msn_7', 'app_shop', NULL, 'half', 'half', NULL, 'mdm_both', now(), now()), ('msn_8', 'app_shop', 'clt_one', 'half', 'x', NULL, 'mdm_4', now(), now())`,
	`CREATE SEQUENCE cmp_place`,
	`CREATE FUNCTION cmp_mail(address text, sender text, client text, subject text, text_body text, html_body text, headers jsonb, reply_to text, app text DEFAULT 'shop') RETURNS void LANGUAGE plpgsql AS $$
	 DECLARE n bigint; made timestamptz;
	 BEGIN
	   n := nextval('cmp_place');
	   made := now() - interval '1 hour' + n * interval '1 millisecond';
	   INSERT INTO mail_messages (id, created_at, application_id, application_code, client_id, type_id, type_code, sender_code, reply_to, subject, text_body, html_body,
	                              headers, reference, correlation_id, expires_at, received_by)
	   VALUES ('message-' || n, made, 'app_' || app, app, client, 'mty_t', 'shop:orders:mail:t', sender, reply_to, subject, text_body, html_body, headers, 'r-' || n, 'cor-' || n, now() + interval '1 day', 'prn_1');
	   INSERT INTO mail_deliveries (id, created_at, message_id, application_id, client_id, type_id, subdomain, recipient, recipient_lower, role, fingerprint, status,
	                                next_attempt_at, attempts, expires_at, updated_at)
	   VALUES ('mdl_' || n || '.x', made, 'message-' || n, 'app_' || app, client, 'mty_t', 'orders', address, lower(address), 'TO', decode(md5(n::text), 'hex'), 'PENDING',
	           now() - interval '1 hour' + n * interval '1 millisecond', 2, now() + interval '1 day', made);
	 END $$`,
	// Mails of every shape, and then every shape of body and lists.
	`SELECT cmp_mail(a, NULL, c, 'Hello ' || a, 'Text for ' || a, '<p>' || a, jsonb_build_object('to', jsonb_build_array(jsonb_build_object('address', a, 'name', 'N. ' || a))), NULL)
	   FROM unnest($1::text[]) a, unnest(ARRAY[NULL, 'clt_one']) c`,
	`SELECT cmp_mail('Shape' || row_number() OVER () || '@ok.test', s, NULL, subject, b.t, b.h, l::jsonb, r)
	   FROM unnest(ARRAY['default', 'ses']) s,
	        (VALUES ('Plain'), (''), ('Grüße an alle? = _ und noch viel mehr Wörter, bis die Zeile ganz sicher zu lang ist für eine'), (repeat('w', 90) || ' x_y'),
	                ('An order with  two spaces and a very long subject that has to be folded somewhere   near here' || E'\t' || 'tab')) x(subject),
	        (VALUES ('Text = é ' || E'\n.\r\nend \n' || repeat('long line ', 20) || E' \t', NULL), (NULL, '<b>' || repeat('é', 60) || E'\n\n'), ('a', '<a href="https://x.test/?a=b&c=d">'), (E'\n', 'h')) b(t, h),
	        (VALUES ('{"to": [{"address": "shape1@ok.test", "name": "Shape \"1\" \\ (x)"}, {"address": "b@ok.test"}], "cc": [{"address": "c@ok.test", "name": "Bø Åse"}, {"address": "d@ok.test", "name": "Dø (d)"}]}', 'help@shop.test'),
	                ('{}', NULL), (NULL, NULL), ('{"to": [], "cc": [{"address": "only@ok.test", "name": "' || repeat('Üb', 60) || '"}]}', '"odd one"@shop.test')) y(l, r)`,
	`SELECT cmp_mail('late@ok.test', 'checked', NULL, 'after the check', 'x', NULL, NULL, NULL), cmp_mail('waits@ok.test', 'waits', NULL, 's', 'x', NULL, NULL, NULL),
	        cmp_mail('half@ok.test', 'half', 'clt_one', 's', 'x', NULL, NULL, NULL), cmp_mail('none@ok.test', 'none', NULL, 's', 'x', NULL, NULL, NULL),
	        cmp_mail('own@ok.test', 'ses', 'clt_one', 's', 'x', NULL, NULL, NULL), cmp_mail('bare@ok.test', NULL, NULL, 's', 'x', NULL, NULL, NULL, 'bare'),
	        cmp_mail('header@ok.test', 'ses', NULL, E'bad\r\nBcc: z@ok.test', 'x', NULL, NULL, NULL), cmp_mail('header2@ok.test', 'ses', NULL, 's', 'x', NULL, '{"to": [{"address": ""}]}', NULL)`,
}

// addMails adds n plain mails, each to someone else: few may go to one address.
func addMails(ctx context.Context, dsn string, n int) error {
	conn, err := pgx.Connect(ctx, dsn)
	if err != nil {
		return err
	}
	defer func() { _ = conn.Close(ctx) }()
	_, err = conn.Exec(ctx, `SELECT cmp_mail('zoe' || n || '@ok.test', NULL, NULL, 's', 'x', NULL, NULL, NULL) FROM generate_series(1, $1::int) n`, n)
	return err
}

func prepare(ctx context.Context, dsn string, noMails bool) error {
	pool, err := pgxpool.New(ctx, dsn)
	if err != nil {
		return err
	}
	defer pool.Close()
	if err := migrate.Run(ctx, pool); err != nil {
		return err
	}
	statements := seedSQL
	if noMails {
		statements = seedSQL[:seedMails]
	}
	for _, sql := range statements {
		var args []any
		if strings.Contains(sql, "$1::text[]") {
			args = append(args, addresses)
		}
		if _, err := pool.Exec(ctx, sql, args...); err != nil {
			return fmt.Errorf("%w\nin %s", err, sql)
		}
	}
	return nil
}

// left is what is still to be done. A mail that failed waits for more than half a minute, so it is not tried twice.
const left = `SELECT (SELECT count(*) FROM mail_deliveries WHERE status = 'SENDING' OR status IN ('PENDING', 'HELD') AND next_attempt_at <= now())
	+ (SELECT count(*) FROM mail_domains WHERE status = 'PENDING' AND checked_at IS NULL)`

func waitForAll(ctx context.Context, dsn string, ended <-chan error) error {
	conn, err := pgx.Connect(ctx, dsn)
	if err != nil {
		return err
	}
	defer func() { _ = conn.Close(context.WithoutCancel(ctx)) }()
	for {
		var n int
		if err := conn.QueryRow(ctx, left).Scan(&n); err != nil {
			return err
		}
		if n == 0 {
			return nil
		}
		select {
		case err := <-ended:
			return fmt.Errorf("it ended by itself with %d left: %w", n, err)
		case <-time.After(50 * time.Millisecond):
		}
	}
}

type clientCodes struct{ repo *client.Repository }

func (c clientCodes) ClientCode(ctx context.Context, tx pgx.Tx, id string) (string, error) {
	found, err := c.repo.FindByIDTx(ctx, tx, id)
	if err != nil || found == nil {
		return "", err
	}
	return found.Identifier, nil
}

// smtpHost is a name in one mode and an address in the others.
func (s *side) smtpHost() string {
	if s.mode == "smtp" {
		return "localhost"
	}
	return "127.0.0.1"
}

// smtpAccount is empty when nobody signs in.
func (s *side) smtpAccount() (string, string) {
	if s.mode == "implicit" {
		return "", ""
	}
	return smtpUser, smtpPassword
}

// atOnce is how many mails are sent at the same time. One by one, the conversations go wrong in the same order.
func (s *side) atOnce() string {
	if s.mode == "line" {
		return "1"
	}
	return "16"
}

// runGo makes what internal/server/mail.go makes, with the stand-ins.
func (s *side) runGo(ctx context.Context) error {
	pool, err := pgxpool.New(ctx, s.dsn)
	if err != nil {
		return err
	}
	defer pool.Close()
	sg, err := provider.NewSendGrid(provider.SendGridConfig{APIKey: sgKey, BaseURL: s.standIns.sendgrid.URL + "/"})
	if err != nil {
		return err
	}
	ses, err := provider.NewSES(ctx, provider.SESConfig{ConfigurationSet: "set-1", Client: sesv2.New(sesv2.Options{
		Region: region, BaseEndpoint: aws.String(s.standIns.ses.URL), Credentials: credentials.NewStaticCredentialsProvider(awsID, awsSecret, awsToken),
	})})
	if err != nil {
		return err
	}
	providers := []provider.Provider{sg, ses}
	if s.mode != "http" {
		c := provider.SMTPConfig{Host: s.smtpHost(), Port: s.standIns.smtpPort(), TLSConfig: &tls.Config{RootCAs: s.standIns.certs.pool, MinVersion: tls.VersionTLS12}}
		c.Username, c.Password = s.smtpAccount()
		if s.standIns.implicit {
			c.TLS = provider.SMTPImplicit
		}
		relay, err := provider.NewSMTP(c)
		if err != nil {
			return err
		}
		providers = []provider.Provider{relay}
	}
	sink := platformsink.New()
	repo := mail.NewRepository(pool)
	uow := usecasepgx.New(pool, sink)
	checker := mailops.DomainChecker{Providers: providers, LookupTXT: s.standIns.resolver().LookupTXT}
	sender := &mail.Sender{
		Pool: pool, Providers: providers, Ledger: usage.NewLedger(pool, 5), Events: sink, Clients: clientCodes{client.NewRepository(pool)},
		Config: mail.LoadConfig(func(name string) string {
			return map[string]string{"FC_MAIL_PLATFORM_DOMAIN": "ours.test", "FC_MAIL_SEND_CONCURRENCY": s.atOnce()}[name]
		}),
		PlatformApplicationID: func(context.Context, pgx.Tx) (string, error) { return "app_platform", nil },
		CheckDomains: func(ctx context.Context) {
			ids, err := repo.Queries().MailDomainsUnverified(ctx)
			if err != nil {
				s.standIns.fault("domains: %v", err)
			}
			for _, id := range ids {
				if _, err := usecaseop.Run(ctx, uow, mailops.CheckDomain(repo, checker), mailops.CheckDomainCommand{DomainID: id}, usecase.NewExecutionContext("")); err != nil {
					s.standIns.fault("domain %s: %v", id, err)
				}
			}
		},
	}
	work, stop := context.WithCancel(ctx)
	ended := make(chan error, 1)
	go func() {
		sender.Run(work)
		ended <- nil
	}()
	err = waitForAll(ctx, s.dsn, ended)
	stop()
	if err != nil {
		return fmt.Errorf("go: %w", err)
	}
	if err := <-ended; err != nil {
		return err
	}
	families, err := mail.MetricsRegistry.Gather()
	if err != nil {
		return err
	}
	for _, f := range families {
		for _, m := range f.GetMetric() {
			var labels []string
			for _, l := range m.GetLabel() {
				labels = append(labels, fmt.Sprintf("%s=%q", l.GetName(), l.GetValue()))
			}
			switch f.GetName() {
			case "fc_mail_provider_sends_total", "fc_mail_deliveries_total":
				s.metrics = append(s.metrics, fmt.Sprintf("%s{%s} %.0f", f.GetName(), strings.Join(labels, ","), m.GetCounter().GetValue()))
			case "fc_mail_provider_send_seconds":
				s.metrics = append(s.metrics, fmt.Sprintf("%s_count{%s} %d", f.GetName(), strings.Join(labels, ","), m.GetHistogram().GetSampleCount()))
			}
		}
	}
	return nil
}

func (s *side) runBlood(ctx context.Context, binary string) error {
	l, err := new(net.ListenConfig).Listen(ctx, "tcp", "127.0.0.1:0")
	if err != nil {
		return err
	}
	page := l.Addr().String()
	_ = l.Close()
	var logs bytes.Buffer
	cmd := exec.CommandContext(context.WithoutCancel(ctx), binary) //nolint:gosec // the program to compare, given by who runs this
	cmd.Env = []string{
		"LOGRES_DATABASE_URL=" + s.dsn, "LOGRES_METRICS_PORT=" + page[strings.LastIndex(page, ":")+1:],
		"LOGRES_MAIL_PROVIDERS=sendgrid, SES", "LOGRES_MAIL_PLATFORM_DOMAIN=ours.test", "LOGRES_MAIL_SENDGRID_API_KEY=" + sgKey,
		"LOGRES_MAIL_SENDGRID_BASE_URL=" + s.standIns.sendgrid.URL + "/", "LOGRES_MAIL_SES_REGION=" + region, "LOGRES_MAIL_SES_CONFIGURATION_SET=set-1",
		"LOGRES_MAIL_NAME_SERVER=" + s.standIns.dns.LocalAddr().String(), "AWS_ENDPOINT_URL_SESV2=http://" + hostOf(s.standIns.ses.URL),
		"AWS_ACCESS_KEY_ID=" + awsID, "AWS_SECRET_ACCESS_KEY=" + awsSecret, "AWS_SESSION_TOKEN=" + awsToken,
		// Only mail is done, and nothing looks at the events.
		"LOGRES_STREAM_FAN_OUT_ENABLED=false", "LOGRES_STREAM_EVENTS_ENABLED=false", "LOGRES_STREAM_DISPATCH_JOBS_ENABLED=false", "LOGRES_STREAM_PARTITION_MANAGER_ENABLED=false",
	}
	if s.mode != "http" {
		user, password := s.smtpAccount()
		kind := "StartTLS"
		if s.standIns.implicit {
			kind = "implicit"
		}
		cmd.Env = append(cmd.Env, "LOGRES_MAIL_PROVIDERS=smtp", "LOGRES_MAIL_SMTP_HOST="+s.smtpHost(), "LOGRES_MAIL_SMTP_PORT="+strconv.Itoa(s.standIns.smtpPort()),
			"LOGRES_MAIL_SMTP_USERNAME="+user, "LOGRES_MAIL_SMTP_PASSWORD="+password, "LOGRES_MAIL_SMTP_TLS="+kind, "LOGRES_MAIL_SMTP_CA_FILE="+s.standIns.certs.file, "LOGRES_MAIL_SEND_CONCURRENCY="+s.atOnce())
	}
	cmd.Stderr = &logs
	if err := cmd.Start(); err != nil {
		return err
	}
	ended := make(chan error, 1)
	go func() { ended <- cmd.Wait() }()
	if err := waitForAll(ctx, s.dsn, ended); err != nil {
		_ = cmd.Process.Kill()
		return fmt.Errorf("blood: %w\n%s", err, logs.String())
	}
	req, err := http.NewRequestWithContext(ctx, http.MethodGet, "http://"+page+"/metrics", nil)
	if err != nil {
		return err
	}
	res, err := http.DefaultClient.Do(req)
	if err != nil {
		return err
	}
	text, err := io.ReadAll(res.Body)
	_ = res.Body.Close()
	if err != nil {
		return err
	}
	for line := range strings.Lines(string(text)) {
		line = strings.TrimSpace(line)
		if strings.HasPrefix(line, "fc_mail_provider_sends_total") || strings.HasPrefix(line, "fc_mail_deliveries_total") ||
			strings.HasPrefix(line, "fc_mail_provider_send_seconds_count") && !strings.HasSuffix(line, " 0") {
			s.metrics = append(s.metrics, line)
		}
	}
	_ = cmd.Process.Signal(syscall.SIGTERM)
	select {
	case err = <-ended:
	case <-time.After(10 * time.Second):
		_ = cmd.Process.Kill()
		err = errors.New("it did not stop")
	}
	if err != nil {
		return fmt.Errorf("blood: %w\n%s", err, logs.String())
	}
	// Neither a key nor what is about a recipient is for the log.
	for _, secret := range []string{awsSecret, awsToken, sgKey, smtpPassword, "@ok.test"} {
		if strings.Contains(logs.String(), secret) {
			return fmt.Errorf("blood: %q is in the log\n%s", secret, logs.String())
		}
	}
	if strings.Contains(logs.String(), "could not be") && strings.Count(logs.String(), "could not be") != strings.Count(logs.String(), "the record of a domain could not be looked up") {
		return fmt.Errorf("blood: it did not go well\n%s", logs.String())
	}
	return nil
}

var comparisons = []struct{ name, sql string }{
	{"mail", `SELECT concat_ws('|', id, recipient, status, reason, last_error, provider, provider_message_id, bounce_permanent, attempts, counted_at IS NULL, sent_at IS NULL, bounced_at IS NULL, lease_until IS NULL,
		round(extract(epoch FROM next_attempt_at - updated_at))) FROM mail_deliveries ORDER BY id`},
	{"suppressions", `SELECT concat_ws('|', left(id, 4) || length(id), client_key, address_lower, reason, provider, d.delivery_id) FROM mail_suppressions d ORDER BY address_lower, client_key`},
	{"domains", `SELECT (to_jsonb(d) - ARRAY['created_at', 'updated_at', 'checked_at', 'verified_at', 'ownership_verified_at'])::text || concat_ws('|', '', checked_at > created_at - interval '1 minute', verified_at = checked_at,
		ownership_verified_at = checked_at, ownership_verified_at IS NULL, updated_at = checked_at) FROM mail_domains d ORDER BY id`},
	{"events", `SELECT concat_ws('|', (to_jsonb(e) - ARRAY['id', 'time', 'data', 'correlation_id', 'deduplication_id', 'created_at'])::text, replace(deduplication_id, id, '<id>'), length(id),
		CASE WHEN type LIKE '%:domain:%' THEN length(correlation_id)::text ELSE correlation_id END, data::jsonb) FROM msg_events e ORDER BY subject, type`},
	{"audit", `SELECT concat_ws('|', left(id, 4) || length(id), (to_jsonb(a) - ARRAY['id', 'performed_at'])::text) FROM aud_logs a ORDER BY entity_id, operation`},
	{"meters", `SELECT (to_jsonb(u) - ARRAY['occurred_at', 'counted_at', 'recorded_at'])::text FROM usage_entries u ORDER BY id`},
}

func compare(ctx context.Context, want, got *side) error {
	bad := 0
	for _, s := range []*side{want, got} {
		for _, f := range s.standIns.bad {
			bad++
			fmt.Printf("FAULT %s: %s\n", s.name, f)
		}
		slices.Sort(s.metrics)
	}
	tell := func(name string, a, b []string) {
		if (len(a) > 0 || want.mode == "line") && slices.Equal(a, b) {
			fmt.Printf("same  %-26s %d rows\n", name, len(a))
			return
		}
		bad++
		fmt.Printf("DIFF  %-26s go %d rows, blood %d rows\n", name, len(a), len(b))
		shown := 0
		for _, x := range a {
			if !slices.Contains(b, x) && shown < 3 {
				shown++
				fmt.Printf("      only go    %q\n", x)
			}
		}
		shown = 0
		for _, x := range b {
			if !slices.Contains(a, x) && shown < 3 {
				shown++
				fmt.Printf("      only blood %q\n", x)
			}
		}
	}
	tell("requests", want.standIns.requests(), got.standIns.requests())
	if want.mode != "line" { // Go has one set of numbers for all of them
		tell("metrics", want.metrics, got.metrics)
	}
	for _, c := range comparisons {
		var rows [2][]string
		for i, s := range []*side{want, got} {
			conn, err := pgx.Connect(ctx, s.dsn)
			if err != nil {
				return err
			}
			found, err := conn.Query(ctx, c.sql)
			if err != nil {
				return fmt.Errorf("%s: %w", c.name, err)
			}
			rows[i], err = pgx.CollectRows(found, pgx.RowTo[string])
			_ = conn.Close(ctx)
			if err != nil {
				return fmt.Errorf("%s: %w", c.name, err)
			}
		}
		tell(c.name, rows[0], rows[1])
	}
	if bad > 0 {
		return errors.New("the mail senders did not do the same")
	}
	return nil
}
