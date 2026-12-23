// Command fcdev is the FlowCatalyst developer monolith — a single
// binary that runs every subsystem against an embedded Postgres so
// engineers can iterate without Docker. Subcommand surface:
//
//	fcdev start  — run the dev monolith (default; matches `fcdev` no-arg).
//	fcdev stop   — stop a running dev monolith (graceful; via its PID file).
//	fcdev init   — bootstrap admin user + default tenant + .env file.
//	fcdev fresh  — truncate every FlowCatalyst table (preserves schema).
//	fcdev mcp     — run the FlowCatalyst MCP server.
//	fcdev outbox  — standalone outbox poller for external apps.
//	fcdev install postgis — add PostGIS to the embedded Postgres.
//	fcdev upgrade — self-update to the latest GitHub release.
package main

import (
	"errors"
	"fmt"
	"io"
	"log/slog"
	"os"
	"strings"

	"github.com/spf13/cobra"
	"golang.org/x/term"

	"github.com/logres-io/logres/internal/logging"
	routerapi "github.com/logres-io/logres/internal/router/api"
	"github.com/logres-io/logres/internal/server"
)

func main() {
	logging.Init()
	if v := version(); v != "" {
		server.Version = v
		routerapi.Version = v
	}

	root := &cobra.Command{
		Use:   "logres",
		Short: "Logres Development Monolith — all components in one binary",
		Long: `logres runs every Logres platform subsystem in one process against an
embedded Postgres database. Designed for local development: no Docker,
no docker-compose, no separate migration step.

Invoking ` + "`logres`" + ` with no subcommand is identical to ` + "`logres start`" + `.`,
		// No-arg invocation runs start.
		RunE: runStart,
		// Runtime failures (port in use, DB unreachable) shouldn't trigger
		// cobra's usage dump — that noise hides the real error. We report it
		// (reportFailure) and exit ourselves in main.
		SilenceUsage:  true,
		SilenceErrors: true,
		// `logres --version` prints the same string as `logres version` (users
		// reach for the flag reflexively). The subcommand stays for parity with
		// earlier releases.
		Version: version() + vcsSuffix(),
	}
	root.SetVersionTemplate("logres {{.Version}}\n")
	// Mirror start's flag set onto the root command so `fcdev` and
	// `fcdev start` accept the same options.
	addStartFlags(root)

	root.AddCommand(newStartCmd())
	root.AddCommand(newStopCmd())
	root.AddCommand(newInitCmd())
	root.AddCommand(newFreshCmd())
	root.AddCommand(newMCPCmd())
	root.AddCommand(newFnCmd())
	root.AddCommand(newUpdatesCmd())
	root.AddCommand(newSyntheticUserCmd())
	root.AddCommand(newFileSignCmd())
	root.AddCommand(newIngestCmd())
	root.AddCommand(newIngestorCmd())
	root.AddCommand(newProfileCmd())
	root.AddCommand(newLoginCmd())
	root.AddCommand(newLogoutCmd())
	root.AddCommand(newWhoamiCmd())
	root.AddCommand(newOutboxCmd())
	root.AddCommand(newDBCmd())
	root.AddCommand(newInstallCmd())
	root.AddCommand(newUpgradeCmd())
	root.AddCommand(newVersionCmd())

	if err := root.Execute(); err != nil {
		code := 1
		if ee, ok := errors.AsType[*exitError](err); ok {
			code = ee.Code
			if ee.Err == nil {
				os.Exit(code)
			}
		}
		reportFailure(os.Stderr, term.IsTerminal(int(os.Stderr.Fd())), err)
		os.Exit(code)
	}
}

// reportFailure says why the command failed: as plain text to a person at a
// terminal, and as a structured log line otherwise, where a log collector may
// be reading a long-running command such as the outbox poller.
func reportFailure(w io.Writer, terminal bool, err error) {
	if terminal {
		fmt.Fprintf(w, "Error: %s\n", strings.TrimSpace(err.Error()))
		return
	}
	slog.Error("logres exited with error", "err", err)
}
