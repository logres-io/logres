package netguard

import "testing"

func TestValidatePostgresDSN(t *testing.T) {
	valid := []string{
		"postgres://user:pass@db.example.com:5432/mydb",
		"postgresql://user:pass@db.example.com:5432/mydb?sslmode=require&connect_timeout=5",
		"postgres://127.0.0.1:5432/test?sslmode=disable&sslsni=1&sslnegotiation=postgres",
	}
	for _, dsn := range valid {
		if err := ValidatePostgresDSN(dsn); err != nil {
			t.Errorf("ValidatePostgresDSN(%q) rejected valid DSN: %v", dsn, err)
		}
	}

	invalid := []string{
		"",
		"host=db.example.com dbname=mydb",
		"http://db.example.com:5432/mydb",
		"postgres:///mydb",
		"postgres:///mydb?host=/var/run/postgresql",
		"postgres://db1.example.com,db2.example.com:5432/mydb",
		"postgres://user@db.example.com:5432/mydb?passfile=/etc/passwd",
		"postgres://user@db.example.com:5432/mydb?service=prod",
		"postgres://user@db.example.com:5432/mydb?servicefile=/etc/pg_service.conf",
		"postgres://user@db.example.com:5432/mydb?sslcert=/tmp/c.pem",
		"postgres://user@db.example.com:5432/mydb?sslkey=/etc/shadow",
		"postgres://user@db.example.com:5432/mydb?sslrootcert=/etc/hosts",
		"postgres://user@db.example.com:5432/mydb?sslpassword=secret",
		"postgres://user@db.example.com:5432/mydb?sslcrl=/tmp/crl",
		"postgres://user@db.example.com:5432/mydb?sslinline=1",
		"postgres://user@db.example.com:5432/mydb?host=127.0.0.1",
		"postgres://user@db.example.com:5432/mydb?hostaddr=169.254.169.254",
	}
	for _, dsn := range invalid {
		if err := ValidatePostgresDSN(dsn); err == nil {
			t.Errorf("ValidatePostgresDSN(%q) accepted forbidden DSN", dsn)
		}
	}
}
