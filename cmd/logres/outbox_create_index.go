package main

import (
	"context"
	"errors"
	"fmt"
	"io"

	"github.com/spf13/cobra"

	"github.com/logres-io/logres/internal/outbox"
	outboxmongo "github.com/logres-io/logres/internal/outbox/mongo"
	outboxmysql "github.com/logres-io/logres/internal/outbox/mysql"
	outboxpg "github.com/logres-io/logres/internal/outbox/postgres"
	outboxsqlite "github.com/logres-io/logres/internal/outbox/sqlite"
	"github.com/logres-io/logres/internal/platform/shared/database"
)

// newOutboxCreateIndexCmd adds the index the oldest-first claim needs to an existing
// outbox_messages. create-table builds it with a new table; a table created before it (or by an
// SDK migration without it) gets it here.
func newOutboxCreateIndexCmd() *cobra.Command {
	cmd := &cobra.Command{
		Use:   "create-index",
		Short: "Add the oldest-first claim index to an existing outbox_messages table",
		Long: `Add the index the outbox poller needs to claim the oldest pending rows first to an existing
outbox_messages table. Under a backlog the poller then serves every message group's oldest row
first, whatever the group's name; without the index it claims message groups in name order (on
Postgres, where the index is looked for when the poller starts and every 5 minutes after).

  postgres  CREATE INDEX CONCURRENTLY IF NOT EXISTS idx_outbox_messages_pending_age
                ON outbox_messages (created_at, id) WHERE status = 0
            Writes go on while it builds. It waits for the transactions writing to the table
            when it starts. If an earlier build failed or was cancelled it left an INVALID index;
            the command reports it and stops: drop it (DROP INDEX CONCURRENTLY ...) and run the
            command again. Nothing is done when an equivalent index is there, whatever its name.
  mysql     nothing to do on the SDK table: idx_outbox_messages_stuck (status, created_at)
            serves the claim, as InnoDB appends the primary key id. A table without such an
            index gets idx_outbox_messages_stuck (status, created_at), online (LOCK=NONE).
  sqlite    CREATE INDEX IF NOT EXISTS idx_outbox_messages_pending_age (development store).
  mongodb   creates the idx_pending_age index (status, created_at, id) if missing.

Safe to re-run.

Examples:
  logres outbox create-index --db-type pg --db-url postgres://user:pass@localhost:5432/app
  logres outbox create-index --db-type mysql --db-url 'user:pass@tcp(localhost:3306)/app'`,
		Args:         cobra.NoArgs,
		SilenceUsage: true,
		RunE:         runOutboxCreateIndex,
	}
	cmd.Flags().String("db-type", envFirst("postgres", "FC_OUTBOX_BACKEND", "FC_OUTBOX_DB_TYPE"),
		"target store: postgres | mysql | sqlite | mongodb")
	cmd.Flags().String("db-url", envFirst("", "FC_OUTBOX_SOURCE_DB_URL", "FC_OUTBOX_DB_URL", "FC_OUTBOX_SQLITE_PATH", "FC_OUTBOX_MONGO_URI"),
		"connection string/URL (postgres + mongo URLs, SQLite path, or a Go MySQL DSN) (required)")
	cmd.Flags().String("db-name", envStrDefault("FC_OUTBOX_MONGO_DB", "flowcatalyst"),
		"MongoDB database name (mongodb only)")
	return cmd
}

func runOutboxCreateIndex(cmd *cobra.Command, _ []string) error {
	// As create-table: re-resolve from env after the parent loaded ./.env; explicit flags win.
	dbType, _ := cmd.Flags().GetString("db-type")
	if !cmd.Flags().Changed("db-type") {
		dbType = envFirst(dbType, "FC_OUTBOX_BACKEND", "FC_OUTBOX_DB_TYPE")
	}
	dbURL, _ := cmd.Flags().GetString("db-url")
	if !cmd.Flags().Changed("db-url") {
		dbURL = envFirst(dbURL, "FC_OUTBOX_SOURCE_DB_URL", "FC_OUTBOX_DB_URL", "FC_OUTBOX_SQLITE_PATH", "FC_OUTBOX_MONGO_URI")
	}
	dbName, _ := cmd.Flags().GetString("db-name")
	if !cmd.Flags().Changed("db-name") {
		dbName = envStrDefault("FC_OUTBOX_MONGO_DB", dbName)
	}
	if dbURL == "" {
		return errors.New("--db-url (or FC_OUTBOX_SOURCE_DB_URL / FC_OUTBOX_DB_URL / FC_OUTBOX_SQLITE_PATH / FC_OUTBOX_MONGO_URI) is required")
	}

	ctx := cmd.Context()
	out := cmd.OutOrStdout()
	switch normalizeOutboxDBType(dbType) {
	case "postgres":
		return createAgeIndexPostgres(ctx, out, dbURL)
	case "mysql":
		return createAgeIndexMySQL(ctx, out, dbURL)
	case "sqlite":
		repo, err := outboxsqlite.Open(ctx, dbURL)
		if err != nil {
			return fmt.Errorf("open sqlite: %w", err)
		}
		defer func() { _ = repo.Close() }()
		if err := repo.CreatePendingAgeIndex(ctx); err != nil {
			return fmt.Errorf("create index: %w", err)
		}
		fmt.Fprintf(out, "%s is in place (sqlite).\n", outbox.PendingAgeIndex)
		return nil
	case "mongodb":
		repo, err := outboxmongo.Connect(ctx, dbURL, dbName)
		if err != nil {
			return fmt.Errorf("connect mongodb: %w", err)
		}
		defer func() { _ = repo.Close(ctx) }()
		if err := repo.CreatePendingAgeIndex(ctx); err != nil {
			return err
		}
		fmt.Fprintf(out, "idx_pending_age is in place (mongodb, db %q).\n", dbName)
		return nil
	default:
		return fmt.Errorf("unknown --db-type %q: want postgres, mysql, sqlite, or mongodb", dbType)
	}
}

func createAgeIndexPostgres(ctx context.Context, out io.Writer, dbURL string) error {
	pool, err := database.NewPool(ctx, database.Config{URL: dbURL})
	if err != nil {
		return fmt.Errorf("connect postgres: %w", err)
	}
	defer pool.Close()
	fmt.Fprintf(out, "Building %s CONCURRENTLY if missing (writes go on; a large table takes a while)...\n", outbox.PendingAgeIndex)
	res, err := outboxpg.New(pool).CreatePendingAgeIndex(ctx)
	if err != nil {
		return err
	}
	if res.Created {
		fmt.Fprintf(out, "Created %s (postgres). A running poller switches to the oldest-first claim within 5 minutes.\n", res.Index)
	} else {
		fmt.Fprintf(out, "Nothing to do (postgres): %s already serves the oldest-first claim.\n", res.Index)
	}
	return nil
}

func createAgeIndexMySQL(ctx context.Context, out io.Writer, dbURL string) error {
	repo, err := outboxmysql.Open(ctx, dbURL)
	if err != nil {
		return fmt.Errorf("connect mysql: %w", err)
	}
	defer func() { _ = repo.Close() }()
	name, created, err := repo.CreateAgeIndex(ctx)
	if err != nil {
		return err
	}
	if created {
		fmt.Fprintf(out, "Created %s (status, created_at) online (mysql); it serves the oldest-first claim.\n", name)
	} else {
		fmt.Fprintf(out, "Nothing to do (mysql): %s serves the oldest-first claim (InnoDB appends the primary key id).\n", name)
	}
	return nil
}
