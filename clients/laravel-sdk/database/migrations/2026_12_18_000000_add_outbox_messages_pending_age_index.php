<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The index the outbox poller needs to claim the oldest pending rows first. Without it the
 * poller serves message groups in name order under a backlog, and ungrouped rows wait behind
 * every grouped row.
 *
 * PostgreSQL only. It is built CONCURRENTLY, so the application keeps writing while it builds;
 * CREATE INDEX CONCURRENTLY cannot run inside a transaction block, hence $withinTransaction.
 * A failed or cancelled build leaves an INVALID index, which IF NOT EXISTS then passes over:
 * drop it (DROP INDEX CONCURRENTLY idx_outbox_messages_pending_age) and migrate again.
 *
 * MySQL / MariaDB need nothing: idx_outbox_messages_stuck (status, created_at) serves the
 * claim, as InnoDB appends the primary key id to it. SQLite is a development store: nothing.
 */
return new class extends Migration
{
    /**
     * CREATE INDEX CONCURRENTLY cannot run inside a transaction block.
     *
     * @var bool
     */
    public $withinTransaction = false;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $db = DB::connection($this->getConnection());
        if ($db->getDriverName() !== 'pgsql') {
            return;
        }
        $db->statement(
            'CREATE INDEX CONCURRENTLY IF NOT EXISTS idx_outbox_messages_pending_age'
            . ' ON ' . $db->getTablePrefix() . 'outbox_messages (created_at, id) WHERE status = 0'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $db = DB::connection($this->getConnection());
        if ($db->getDriverName() !== 'pgsql') {
            return;
        }
        $db->statement('DROP INDEX CONCURRENTLY IF EXISTS idx_outbox_messages_pending_age');
    }
};
