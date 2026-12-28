package main

import (
	"bytes"
	"context"
	"encoding/base64"
	"encoding/json"
	"errors"
	"fmt"
	"io"
	"net"
	"net/http"
	"net/http/httptest"
	"net/url"
	"regexp"
	"slices"
	"strings"
	"sync"
	"time"

	"github.com/aws/aws-sdk-go-v2/aws"
	v4 "github.com/aws/aws-sdk-go-v2/aws/signer/v4"
	"golang.org/x/net/dns/dnsmessage"
)

const (
	region    = "eu-west-1"
	awsID     = "AKIDEXAMPLE"
	awsSecret = "wJalrXUtnFEMI/K7MDENG+bPxRfiCYEXAMPLEKEY" //nolint:gosec // the example of the AWS documentation
	awsToken  = "tok/en+="
	sgKey     = "SG.key"
)

// standIns are SendGrid, SES and a name server for one of the programs. What they answer depends on the address or the
// domain they are asked about, and they keep what they are asked.
type standIns struct {
	sendgrid, ses *httptest.Server
	dns           net.PacketConn
	smtp          net.Listener
	certs         *certificates
	implicit      bool

	mu    sync.Mutex
	asked map[string]int
	tries map[string]int
	bad   []string
}

func startStandIns() (*standIns, error) {
	s := &standIns{asked: map[string]int{}, tries: map[string]int{}}
	s.sendgrid = httptest.NewServer(http.HandlerFunc(s.serveSendGrid))
	s.ses = httptest.NewServer(http.HandlerFunc(s.serveSES))
	var err error
	s.dns, err = new(net.ListenConfig).ListenPacket(context.Background(), "udp", "127.0.0.1:0")
	if err != nil {
		return nil, err
	}
	go s.serveDNS()
	return s, nil
}

func (s *standIns) close() {
	s.sendgrid.Close()
	s.ses.Close()
	_ = s.dns.Close()
	if s.smtp != nil {
		_ = s.smtp.Close()
	}
}

func (s *standIns) note(format string, a ...any) {
	s.mu.Lock()
	defer s.mu.Unlock()
	s.asked[fmt.Sprintf(format, a...)]++
}

func (s *standIns) fault(format string, a ...any) {
	s.mu.Lock()
	defer s.mu.Unlock()
	s.bad = append(s.bad, fmt.Sprintf(format, a...))
}

// requests are what was asked, each once: the AWS SDK asks again when a connection breaks, and Blood does not.
func (s *standIns) requests() []string {
	s.mu.Lock()
	defer s.mu.Unlock()
	var out []string
	for r := range s.asked {
		out = append(out, r)
	}
	slices.Sort(out)
	return out
}

// hangUp closes the connection without an answer.
func hangUp(w http.ResponseWriter) {
	if c, _, err := w.(http.Hijacker).Hijack(); err == nil {
		_ = c.Close()
	}
}

// same is a JSON text with its members in one order.
func same(raw []byte) string {
	var v any
	if err := json.Unmarshal(raw, &v); err != nil {
		return "not JSON: " + string(raw)
	}
	out, _ := json.Marshal(v)
	return string(out)
}

func (s *standIns) serveSendGrid(w http.ResponseWriter, r *http.Request) {
	raw, _ := io.ReadAll(r.Body)
	body := ""
	if len(raw) > 0 {
		body = same(raw)
	}
	s.note("sendgrid %s %s %s|%s|%s %s", r.Method, r.URL, r.Header.Get("Authorization"), r.Header.Get("Accept"), r.Header.Get("Content-Type"), body)
	if name, ok := strings.CutPrefix(r.URL.Path, "/v3/whitelabel/domains"); ok {
		s.sendGridDomain(w, r, name)
		return
	}
	var m struct {
		Personalizations []struct {
			To []struct {
				Email string `json:"email"`
			} `json:"to"`
			CustomArgs map[string]string `json:"custom_args"`
		} `json:"personalizations"`
	}
	if err := json.Unmarshal(raw, &m); err != nil || len(m.Personalizations) != 1 || len(m.Personalizations[0].To) != 1 {
		s.fault("SendGrid was sent %s", raw)
		return
	}
	p := m.Personalizations[0]
	failing := func(status int, field string) {
		w.WriteHeader(status)
		_, _ = fmt.Fprintf(w, `{"errors":[{"message":"about %s","field":%q,"help":null}]}`, p.To[0].Email, field)
	}
	local, _, _ := strings.Cut(p.To[0].Email, "@")
	switch how, _, _ := strings.Cut(local, "."); how {
	case "to400":
		failing(400, "personalizations.0.to.0.email")
	case "reply400":
		failing(400, "reply_to.email")
	case "s401":
		failing(401, "")
	case "s413":
		failing(413, "")
	case "s429":
		failing(429, "")
	case "s500":
		w.WriteHeader(500)
	case "cut":
		hangUp(w)
	case "noid":
		w.WriteHeader(202)
	default:
		w.Header().Set("X-Message-Id", "sg-"+p.CustomArgs["fc_delivery_id"])
		w.WriteHeader(202)
	}
}

func (s *standIns) sendGridDomain(w http.ResponseWriter, r *http.Request, path string) {
	if path == "" {
		name := r.URL.Query().Get("domain")
		switch {
		case strings.HasPrefix(name, "sg-lost"):
			w.WriteHeader(500)
		case strings.Contains(name, "sg-valid"), strings.Contains(name, "sg-waits"):
			id := 7
			if strings.Contains(name, "sg-waits") {
				id = 8
			}
			_, _ = fmt.Fprintf(w, `[{"id": 5, "domain": "other.test", "valid": true}, {"id": %d, "domain": %q, "valid": false, "dns": {}}]`, id, strings.ToUpper(name)) //nolint:gosec // JSON for the program that is compared
		default:
			_, _ = io.WriteString(w, "[]")
		}
		return
	}
	_, _ = fmt.Fprintf(w, `{"id": 1, "valid": %t, "validation_results": {}}`, path == "/7/validate") //nolint:gosec // JSON for the program that is compared
}

func (s *standIns) serveSES(w http.ResponseWriter, r *http.Request) {
	raw, _ := io.ReadAll(r.Body)
	s.checkSignature(r, raw)
	failing := func(status int, code, message string) {
		w.Header().Set("X-Amzn-ErrorType", code)
		w.WriteHeader(status)
		_, _ = fmt.Fprintf(w, `{"message": %q}`, message)
	}
	if name, ok := strings.CutPrefix(r.URL.Path, "/v2/email/identities/"); ok {
		s.note("ses %s %s", r.Method, r.URL)
		switch {
		case strings.Contains(name, "ses-valid"):
			_, _ = io.WriteString(w, `{"VerifiedForSendingStatus": true, "DkimAttributes": {"Status": "SUCCESS"}}`)
		case strings.Contains(name, "ses-failed"):
			_, _ = io.WriteString(w, `{"VerifiedForSendingStatus": false, "DkimAttributes": {"Status": "FAILED"}}`)
		case strings.Contains(name, "ses-lost"):
			failing(403, "AccessDeniedException", "no")
		default:
			failing(404, "NotFoundException:http://internal.amazon.com/coral/", "Email identity does not exist")
		}
		return
	}
	var m struct {
		Content          struct{ Raw struct{ Data []byte } }
		Destination      struct{ ToAddresses []string }
		FromEmailAddress string
		EmailTags        []struct{ Name, Value string }
	}
	if err := json.Unmarshal(raw, &m); err != nil || len(m.Destination.ToAddresses) != 1 || len(m.EmailTags) != 2 {
		s.fault("SES was sent %s", raw)
		return
	}
	rest := bytes.Replace(raw, []byte(base64.StdEncoding.EncodeToString(m.Content.Raw.Data)), nil, 1)
	s.note("ses %s %s %s %s\n%s", r.Method, r.URL, r.Header.Get("Content-Type"), same(rest), plainMail(string(m.Content.Raw.Data)))
	to := m.Destination.ToAddresses[0]
	s.mu.Lock()
	s.tries[to]++
	try := s.tries[to]
	s.mu.Unlock()
	how := strings.Split(strings.SplitN(to, "@", 2)[0], ".")
	switch how[len(how)-1] {
	case "reject":
		failing(400, "MessageRejected", "Address is on the suppression list")
	case "from":
		failing(400, "MessageRejected", "Email address is not verified: "+strings.ToUpper(m.FromEmailAddress))
	case "denied":
		failing(403, "AccessDeniedException", "not authorized")
	case "badrequest":
		failing(400, "BadRequestException", "bad")
	case "paused":
		failing(400, "SendingPausedException", "paused")
	case "throttled":
		failing(429, "TooManyRequestsException", "slow down")
	case "busy":
		if try < 3 {
			failing(429, "TooManyRequestsException", "slow down")
			return
		}
		_, _ = io.WriteString(w, `{"MessageId": "ses-after-3"}`)
	case "five":
		failing(500, "InternalServiceErrorException", "oh")
	case "odd":
		failing(400, "SomethingNewException", "what")
	case "cut":
		hangUp(w)
	default:
		_, _ = fmt.Fprintf(w, `{"MessageId": "ses-%s"}`, m.EmailTags[0].Value)
	}
}

var (
	boundary = regexp.MustCompile(`[0-9a-f]{60}`)
	dateLine = regexp.MustCompile(`\r\nDate: (.*)\r\n`)
)

// plainMail is the mail without what is new each time.
func plainMail(raw string) string {
	raw = boundary.ReplaceAllString(raw, "BOUNDARY")
	return dateLine.ReplaceAllStringFunc(raw, func(line string) string {
		at, err := time.Parse(time.RFC1123Z, dateLine.FindStringSubmatch(line)[1])
		if err != nil || time.Since(at).Abs() > 5*time.Minute {
			return line
		}
		return "\r\nDate: now\r\n"
	})
}

var signedHeaders = regexp.MustCompile(`SignedHeaders=([^,]+),`)

// checkSignature signs the request again as the AWS SDK does.
func (s *standIns) checkSignature(r *http.Request, body []byte) {
	got := r.Header.Get("Authorization")
	names := signedHeaders.FindStringSubmatch(got)
	at, err := time.Parse("20060102T150405Z", r.Header.Get("X-Amz-Date"))
	if names == nil || err != nil {
		s.fault("SES request is not signed: %s", got)
		return
	}
	again, err := http.NewRequestWithContext(context.Background(), r.Method, "http://"+r.Host+r.URL.RequestURI(), bytes.NewReader(body)) //nolint:gosec // it is only signed, never sent
	if err != nil {
		s.fault("%v", err)
		return
	}
	hasLength := false
	for name := range strings.SplitSeq(names[1], ";") {
		switch name {
		case "host", "x-amz-date", "x-amz-security-token":
		case "content-length":
			hasLength = true
		default:
			again.Header.Set(name, r.Header.Get(name))
		}
	}
	if !hasLength {
		again.ContentLength = -1
	}
	sum := sha256Hex(body)
	if err := v4.NewSigner().SignHTTP(context.Background(), aws.Credentials{AccessKeyID: awsID, SecretAccessKey: awsSecret, SessionToken: awsToken}, again, sum, "ses", region, at); err != nil {
		s.fault("%v", err)
		return
	}
	if want := again.Header.Get("Authorization"); want != got {
		s.fault("the signature is wrong:\n got  %s\n want %s", got, want)
	}
}

// texts are the TXT records of a name; an error is what the name server answers with.
func texts(name string) ([][]string, dnsmessage.RCode) {
	domain := strings.TrimPrefix(name, "_flowcatalyst.")
	right := "flowcatalyst-mail-verification=token-" + domain
	switch {
	case !strings.HasPrefix(name, "_flowcatalyst.") || strings.HasPrefix(domain, "norecord"):
		return nil, dnsmessage.RCodeNameError
	case strings.HasPrefix(domain, "wrong"):
		return [][]string{{"flowcatalyst-mail-verification=other"}}, 0
	case strings.HasPrefix(domain, "parts"):
		return [][]string{{"v=spf1 -all"}, {" " + right[:20], right[20:] + " "}}, 0
	case strings.HasPrefix(domain, "dnsfails"):
		return nil, dnsmessage.RCodeServerFailure
	}
	return [][]string{{right}}, 0
}

func (s *standIns) serveDNS() {
	buf := make([]byte, 1500)
	for {
		n, from, err := s.dns.ReadFrom(buf)
		if errors.Is(err, net.ErrClosed) {
			return
		}
		var m dnsmessage.Message
		if err != nil || m.Unpack(buf[:n]) != nil || len(m.Questions) != 1 {
			continue
		}
		q := m.Questions[0]
		if q.Type != dnsmessage.TypeTXT {
			continue
		}
		m.Response, m.RecursionAvailable, m.Additionals = true, true, nil
		found, code := texts(strings.TrimSuffix(q.Name.String(), "."))
		m.RCode = code
		for _, t := range found {
			m.Answers = append(m.Answers, dnsmessage.Resource{
				Header: dnsmessage.ResourceHeader{Name: q.Name, Type: dnsmessage.TypeTXT, Class: dnsmessage.ClassINET, TTL: 60}, Body: &dnsmessage.TXTResource{TXT: t},
			})
		}
		if out, err := m.Pack(); err == nil {
			_, _ = s.dns.WriteTo(out, from)
		}
	}
}

// resolver asks this name server and no other.
func (s *standIns) resolver() *net.Resolver {
	return &net.Resolver{PreferGo: true, Dial: func(ctx context.Context, network, _ string) (net.Conn, error) {
		return new(net.Dialer).DialContext(ctx, network, s.dns.LocalAddr().String())
	}}
}

func hostOf(raw string) string {
	u, err := url.Parse(raw)
	if err != nil {
		return ""
	}
	return u.Host
}
