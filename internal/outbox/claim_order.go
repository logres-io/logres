package outbox

// ClaimOrder names the order in which a claim takes PENDING rows.
//
// Both orders keep each message group's own order: a claim takes a prefix of the pending rows in
// its order, after leaving out whole groups (held, paused, blocked, or with a row IN_PROGRESS) and
// single held rows, and a prefix of either order restricted to one group is a prefix of that
// group's (created_at, id) order.
type ClaimOrder string

const (
	// ClaimOrderAge takes the oldest pending rows first, (created_at, id), whatever their message
	// group: under a backlog every group's head row is served by its age, and ungrouped rows take
	// their turn among them. On Postgres it needs [PendingAgeIndex]; without it the claim would sort
	// every pending row.
	ClaimOrderAge ClaimOrder = "age"
	// ClaimOrderGroup takes rows in (message_group, created_at, id) order: under a backlog the
	// groups whose names sort first are served first, and ungrouped rows wait behind every grouped
	// row (Postgres sorts NULL last). The Postgres claim falls back to it while the table has no
	// age index.
	ClaimOrderGroup ClaimOrder = "group"
)

// ClaimOrderer is implemented by a repository that reports the order its claims use now.
type ClaimOrderer interface {
	// ClaimOrder returns the order of the next claim, or "" if it has not been decided yet.
	ClaimOrder() ClaimOrder
}

// PendingAgeIndex is the name of the index the oldest-first claim needs on Postgres (and SQLite):
// the pending rows (status = 0) by (created_at, id). The Postgres repository looks for it by
// definition, not by name, so an operator's own equivalent index serves too.
const PendingAgeIndex = "idx_outbox_messages_pending_age"

// CreatePendingAgeIndexPostgres builds [PendingAgeIndex] on Postgres without blocking writes. It
// cannot run inside a transaction block (a migration tool must run it on its own, outside one).
// An interrupted build leaves an INVALID index of that name, which IF NOT EXISTS then passes over:
// drop it (DROP INDEX CONCURRENTLY idx_outbox_messages_pending_age) and run this again.
const CreatePendingAgeIndexPostgres = `CREATE INDEX CONCURRENTLY IF NOT EXISTS idx_outbox_messages_pending_age
    ON outbox_messages (created_at, id) WHERE status = 0`

// CreateIndexCommand is the command that adds [PendingAgeIndex] to an existing table.
const CreateIndexCommand = "logres outbox create-index"
