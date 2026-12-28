package main

import (
	"bufio"
	"crypto/ecdsa"
	"crypto/elliptic"
	"crypto/rand"
	"crypto/tls"
	"crypto/x509"
	"crypto/x509/pkix"
	"encoding/base64"
	"encoding/pem"
	"io"
	"math/big"
	"net"
	"os"
	"strings"
	"time"
)

const (
	smtpUser     = "mailer"
	smtpPassword = "pass word=\\ü" //nolint:gosec // of the stand-in
)

// certificates are an authority that both programs trust, a certificate for this machine and two that are no good.
type certificates struct {
	file                     string
	pool                     *x509.CertPool
	good, otherName, unknown tls.Certificate
}

func makeCertificates(dir string) (*certificates, error) {
	c := &certificates{pool: x509.NewCertPool()}
	authority := func(name string) (*x509.Certificate, *ecdsa.PrivateKey, error) {
		key, err := ecdsa.GenerateKey(elliptic.P256(), rand.Reader)
		if err != nil {
			return nil, nil, err
		}
		t := &x509.Certificate{
			SerialNumber: big.NewInt(1), Subject: pkix.Name{CommonName: name}, NotBefore: time.Now().Add(-time.Hour), NotAfter: time.Now().Add(24 * time.Hour),
			IsCA: true, BasicConstraintsValid: true, KeyUsage: x509.KeyUsageCertSign,
		}
		der, err := x509.CreateCertificate(rand.Reader, t, t, key.Public(), key)
		if err != nil {
			return nil, nil, err
		}
		made, err := x509.ParseCertificate(der)
		return made, key, err
	}
	leaf := func(ca *x509.Certificate, caKey *ecdsa.PrivateKey, names []string, ips []net.IP) (tls.Certificate, error) {
		key, err := ecdsa.GenerateKey(elliptic.P256(), rand.Reader)
		if err != nil {
			return tls.Certificate{}, err
		}
		t := &x509.Certificate{
			SerialNumber: big.NewInt(2), Subject: pkix.Name{CommonName: "mail"}, NotBefore: time.Now().Add(-time.Hour), NotAfter: time.Now().Add(24 * time.Hour),
			KeyUsage: x509.KeyUsageDigitalSignature, ExtKeyUsage: []x509.ExtKeyUsage{x509.ExtKeyUsageServerAuth}, DNSNames: names, IPAddresses: ips,
		}
		der, err := x509.CreateCertificate(rand.Reader, t, ca, key.Public(), caKey)
		return tls.Certificate{Certificate: [][]byte{der}, PrivateKey: key}, err
	}
	ca, key, err := authority("trusted")
	if err != nil {
		return nil, err
	}
	other, otherKey, err := authority("unknown")
	if err != nil {
		return nil, err
	}
	here := []net.IP{net.IPv4(127, 0, 0, 1)}
	if c.good, err = leaf(ca, key, []string{"localhost"}, here); err != nil {
		return nil, err
	}
	if c.otherName, err = leaf(ca, key, []string{"other.test"}, nil); err != nil {
		return nil, err
	}
	if c.unknown, err = leaf(other, otherKey, []string{"localhost"}, here); err != nil {
		return nil, err
	}
	c.pool.AddCert(ca)
	c.file = dir + "/ca.pem"
	return c, os.WriteFile(c.file, pem.EncodeToMemory(&pem.Block{Type: "CERTIFICATE", Bytes: ca.Raw}), 0o600)
}

// lineCases are what a mail server can do before it hears of a mail. Each list is one server: its first conversation goes wrong in
// the first way, and so on.
var lineCases = [][]string{
	{"greet-stall"},
	{"tls-stall"},
	{"dial"},
	{
		"greet-554", "greet-421", "greet-cut", "greet-garbage", "greet-long", "ehlo-502", "ehlo-helo-502", "ehlo-cut", "ehlo-plain",
		"starttls-454", "starttls-501", "tls-cut", "tls-garbage", "tls-other-name", "tls-unknown", "tls-injected", "ehlo2-550", "ehlo2-421", "ehlo2-cut",
		"auth-none", "auth-535", "auth-454", "auth-504", "auth-334", "auth-cut", "mail-550", "mail-451", "mail-251", "mail-cut",
	},
	{"implicit-cut", "implicit-garbage", "implicit-unknown", "implicit-greet-554", "implicit-greet-cut", "implicit-ehlo-550", "implicit-auth-535"},
}

func (s *standIns) startSMTP(certs *certificates, implicit bool, does []string) error {
	l, err := net.Listen("tcp", "127.0.0.1:0") //nolint:noctx // it lives as long as the program
	if err != nil {
		return err
	}
	s.smtp, s.certs, s.implicit = l, certs, implicit
	if len(does) > 0 && does[0] == "dial" {
		return l.Close()
	}
	go func() {
		for i := 0; ; i++ {
			c, err := l.Accept()
			if err != nil {
				return
			}
			what := ""
			if i < len(does) {
				what = does[i]
			} else if len(does) > 0 {
				s.fault("conversation %d was not expected", i+1)
			}
			go s.serveSMTP(c, what)
		}
	}()
	return nil
}

func (s *standIns) smtpPort() int { return s.smtp.Addr().(*net.TCPAddr).Port }

// serveSMTP has one conversation, and keeps all of it as one request.
func (s *standIns) serveSMTP(raw net.Conn, which string) {
	c := raw
	defer func() { _ = raw.Close() }()
	_ = c.SetDeadline(time.Now().Add(40 * time.Second))
	var said strings.Builder
	defer func() { s.note("%s", said.String()) }()
	if which != "" {
		said.WriteString("== " + which + "\n")
	}
	does := strings.TrimPrefix(which, "implicit-")
	in := bufio.NewReader(c)
	reply := func(text string) { _, _ = io.WriteString(c, text+"\r\n") }
	encrypt := func() bool {
		cert := s.certs.good
		switch does {
		case "tls-cut", "cut":
			return false
		case "tls-garbage", "garbage":
			reply("500 what is this")
			return false
		case "tls-stall":
			_, _ = io.Copy(io.Discard, c)
			return false
		case "tls-other-name":
			cert = s.certs.otherName
		case "tls-unknown", "unknown":
			cert = s.certs.unknown
		}
		t := tls.Server(c, &tls.Config{Certificates: []tls.Certificate{cert}, MinVersion: tls.VersionTLS13})
		if err := t.Handshake(); err != nil { //nolint:noctx // it has a deadline
			said.WriteString("(no TLS)\n")
			return false
		}
		said.WriteString("(TLS)\n")
		c, in = t, bufio.NewReader(t)
		return true
	}
	safe := false
	if s.implicit {
		if safe = encrypt(); !safe {
			return
		}
	}
	// step answers with what this case is about, and says whether the conversation goes on.
	step := func(name, otherwise string) bool {
		what, ok := strings.CutPrefix(does, name+"-")
		if !ok {
			reply(otherwise)
			return true
		}
		switch what {
		case "cut":
			return false
		case "garbage":
			reply("hello there")
		case "long":
			_, _ = io.WriteString(c, "220-")
			_, _ = io.WriteString(c, strings.Repeat("x", 100)+"\r\n220-y\r\n220 z\r\n")
		case "stall":
			_, _ = io.Copy(io.Discard, c)
			return false
		default:
			if len(what) == 3 {
				reply(what + " it is so")
			} else {
				reply(otherwise)
			}
		}
		return true
	}
	if !step("greet", "220 stand-in ESMTP") {
		return
	}
	hello := "ehlo"
	if s.implicit {
		hello = "ehlo2"
		does = strings.Replace(does, "ehlo-", "ehlo2-", 1)
	}
	how := ""
	for {
		line, err := in.ReadString('\n')
		if err != nil {
			said.WriteString("(gone)\n")
			return
		}
		line = strings.TrimRight(line, "\r\n")
		said.WriteString(line + "\n")
		verb, _, _ := strings.Cut(line, " ")
		switch verb {
		case "EHLO":
			offered := "250-stand-in\r\n250-SIZE 1000\r\n"
			switch {
			case does == "ehlo-plain":
			case !safe:
				offered += "250-STARTTLS\r\n"
			case does != "auth-none":
				offered += "250-AUTH LOGIN PLAIN\r\n"
			}
			if which == "" && !s.implicit {
				offered += "250-8BITMIME\r\n250-SMTPUTF8\r\n"
			}
			switch {
			case hello == "ehlo" && does == "ehlo-helo-502":
				reply("502 no")
			case does == "ehlo-plain":
				reply(offered + "250 HELP")
			case !step(hello, offered+"250 HELP"):
				return
			}
		case "HELO":
			if does == "ehlo-helo-502" {
				reply("502 no")
			} else {
				reply("250 stand-in")
			}
		case "STARTTLS":
			if does == "tls-injected" {
				reply("220 go\r\n250-evil\r\n250 AUTH PLAIN")
			} else if !step("starttls", "220 go") {
				return
			}
			if strings.HasPrefix(does, "starttls-") {
				continue
			}
			if safe = encrypt(); !safe {
				return
			}
			hello = "ehlo2"
		case "AUTH":
			if line != "AUTH PLAIN "+base64.StdEncoding.EncodeToString([]byte("\x00"+smtpUser+"\x00"+smtpPassword)) || !safe {
				s.fault("signed in with %q, TLS %t", line, safe)
			}
			if does == "auth-334" {
				reply("334 bW9yZQ==")
			}
			if does != "auth-334" && !step("auth", "235 welcome") {
				return
			}
			if strings.HasPrefix(does, "auth-") {
				// Go calls it off and says goodbye, and Blood just goes. Both have given up.
				for {
					if _, err := in.ReadString('\n'); err != nil {
						return
					}
					reply("501 off")
				}
			}
		case "MAIL":
			if !step("mail", "250 ok") {
				return
			}
		case "RCPT":
			local, _, _ := strings.Cut(strings.TrimPrefix(line, "RCPT TO:<"), "@")
			how = local[strings.LastIndex(local, ".")+1:]
			switch how {
			case "rcpt550", "rcpt451", "rcpt535", "rcpt251":
				reply(how[4:] + " it is so")
			case "rcptcut":
				return
			default:
				reply("250 ok")
			}
		case "DATA":
			switch how {
			case "data554", "data451", "data250":
				reply(how[4:] + " it is so")
				continue
			}
			reply("354 go ahead")
			var mail strings.Builder
			for {
				line, err := in.ReadString('\n')
				if err != nil {
					said.WriteString("(gone in the mail)\n")
					return
				}
				mail.WriteString(line)
				if line == ".\r\n" {
					break
				}
			}
			said.WriteString(plainMail(mail.String()))
			switch how {
			case "end554", "end451", "end530":
				reply(how[3:] + "-it is\r\nso\r\n" + how[3:] + " indeed")
			case "endcut":
				return
			default:
				reply("250 2.0.0 queued as ABC")
			}
		case "QUIT":
			if how != "quitcut" {
				reply("221 bye")
			}
			return
		default:
			s.fault("an SMTP server was told %q", line)
			return
		}
	}
}
