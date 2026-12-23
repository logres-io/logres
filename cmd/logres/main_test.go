package main

import (
	"bytes"
	"encoding/json"
	"errors"
	"log/slog"
	"testing"
)

func TestReportFailure(t *testing.T) {
	err := errors.New("unknown command \"upgrades\" for \"logres\"\n\nDid you mean this?\n\tupgrade\n")

	var logged bytes.Buffer
	old := slog.Default()
	slog.SetDefault(slog.New(slog.NewJSONHandler(&logged, nil)))
	t.Cleanup(func() { slog.SetDefault(old) })

	var out bytes.Buffer
	reportFailure(&out, true, err)
	want := "Error: unknown command \"upgrades\" for \"logres\"\n\nDid you mean this?\n\tupgrade\n"
	if out.String() != want {
		t.Errorf("at a terminal: got %q, want %q", out.String(), want)
	}
	if logged.Len() != 0 {
		t.Errorf("at a terminal the error was also logged: %s", logged.String())
	}

	out.Reset()
	reportFailure(&out, false, err)
	if out.Len() != 0 {
		t.Errorf("without a terminal: plain text written: %q", out.String())
	}
	var line struct{ Level, Err string }
	if e := json.Unmarshal(logged.Bytes(), &line); e != nil {
		t.Fatalf("without a terminal: not one JSON line: %v: %s", e, logged.String())
	}
	if line.Level != "ERROR" || line.Err != err.Error() {
		t.Errorf("without a terminal: got %+v", line)
	}
}
