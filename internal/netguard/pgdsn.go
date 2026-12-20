package netguard

import (
	"errors"
	"fmt"
	"net/url"
	"strings"
)

// forbiddenLibpqParams lists query parameters that instruct libpq / pgconn to
// read local files from the host filesystem or consult local service files
// during config parsing or connection setup (SEC-07).
var forbiddenLibpqParams = map[string]struct{}{
	"host":        {},
	"hostaddr":    {},
	"passfile":    {},
	"service":     {},
	"servicefile": {},
	"sslcert":     {},
	"sslkey":      {},
	"sslrootcert": {},
	"sslpassword": {},
	"sslcrl":      {},
	"sslcrldir":   {},
	"sslinline":   {},
}

// allowedSSLParams lists the non-file-reading SSL query parameters permitted in
// a function database DSN. Any other "ssl*" parameter (including inline/file
// variants such as "ssl inline" or future file parameters) is rejected.
var allowedSSLParams = map[string]struct{}{
	"sslmode":        {},
	"sslsni":         {},
	"sslnegotiation": {},
}

// ValidatePostgresDSN validates a PostgreSQL connection URI supplied as a
// function SettingDB value before it is stored or passed to pgxpool.ParseConfig
// (SEC-07). Only postgres:// and postgresql:// URIs with an explicit TCP
// hostname are accepted; keyword/value strings, Unix domain socket paths, and
// file-reading libpq parameters are rejected.
func ValidatePostgresDSN(raw string) error {
	s := strings.TrimSpace(raw)
	if s == "" {
		return errors.New("database DSN is empty")
	}
	lower := strings.ToLower(s)
	if !strings.HasPrefix(lower, "postgres://") && !strings.HasPrefix(lower, "postgresql://") {
		return errors.New("database DSN must use postgres:// or postgresql:// scheme")
	}
	u, err := url.Parse(s)
	if err != nil {
		return errors.New("database DSN is not a valid URI")
	}
	scheme := strings.ToLower(u.Scheme)
	if scheme != "postgres" && scheme != "postgresql" {
		return errors.New("database DSN must use postgres:// or postgresql:// scheme")
	}
	host := u.Hostname()
	if host == "" {
		return errors.New("database DSN must include a TCP hostname")
	}
	if strings.HasPrefix(host, "/") || strings.ContainsAny(host, ",/\\") {
		return errors.New("database DSN must not specify a Unix socket path or multi-host authority")
	}
	if u.RawQuery != "" {
		vals, qerr := url.ParseQuery(u.RawQuery)
		if qerr != nil {
			return errors.New("database DSN has a malformed query string")
		}
		for rawKey := range vals {
			key := strings.ToLower(strings.TrimSpace(rawKey))
			compact := strings.ReplaceAll(strings.ReplaceAll(key, " ", ""), "_", "")
			if _, bad := forbiddenLibpqParams[key]; bad {
				return fmt.Errorf("database DSN parameter %q is not allowed", rawKey)
			}
			if _, bad := forbiddenLibpqParams[compact]; bad {
				return fmt.Errorf("database DSN parameter %q is not allowed", rawKey)
			}
			if strings.HasPrefix(compact, "ssl") {
				if _, ok := allowedSSLParams[compact]; !ok {
					return fmt.Errorf("database DSN SSL parameter %q is not allowed", rawKey)
				}
			}
		}
	}
	return nil
}
