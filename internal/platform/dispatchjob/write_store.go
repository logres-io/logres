package dispatchjob

import (
	"context"
	"time"

	"github.com/logres-io/logres/internal/platform/shared/payloadstore"
)

// OperatorAuditMeta carries the audit-log recovery intent attached to an
// operator-initiated dispatch-job transition when FC_MSG_STORE != postgres.
type OperatorAuditMeta struct {
	AuditID     string
	EntityID    string
	Operation   string
	PrincipalID string
	ClientID    *string
	OccurredAt  time.Time
}

// WriteStore is the optional pluggable write-side backend (FC_MSG_STORE !=
// postgres) wired at startup via Repository.UseWriteStore. When nil, Repository
// delegates every write directly to Lifecycle / PostgreSQL.
type WriteStore interface {
	CreateBatch(ctx context.Context, jobs []DispatchJob) ([]JobRow, error)
	FindByID(ctx context.Context, id string) (*DispatchJob, error)
	FindByIDs(ctx context.Context, ids []string) ([]DispatchJob, error)
	AttemptsByJob(ctx context.Context, jobID string) ([]Attempt, error)
	GroupHeldBefore(ctx context.Context, group string, sequence int32, createdAt time.Time, id string) (bool, error)

	ClaimForDelivery(ctx context.Context, id string, createdAt time.Time) (bool, error)
	ReclaimStaleDelivery(ctx context.Context, id string, createdAt, claimedBefore time.Time) (bool, error)
	Complete(ctx context.Context, id string, createdAt time.Time, durationMillis int64, attempt *Attempt) (bool, error)
	Fail(ctx context.Context, id string, createdAt time.Time, lastError *string, durationMillis int64, attempt *Attempt) (bool, error)
	FailUndelivered(ctx context.Context, id string, createdAt time.Time, reason string) (bool, error)
	Expire(ctx context.Context, id string, createdAt time.Time, reason string) (bool, error)
	AwaitNotBefore(ctx context.Context, id string, createdAt time.Time) (bool, error)
	Retry(ctx context.Context, id string, createdAt time.Time, scheduledFor time.Time, lastError *string, attempt *Attempt) (bool, error)
	Defer(ctx context.Context, id string, createdAt time.Time, scheduledFor time.Time, attempt *Attempt) (bool, error)
	Hold(ctx context.Context, id string, createdAt time.Time, scheduledFor time.Time) (bool, error)
	SettleAcked(ctx context.Context, ids []string, reason string) ([]string, error)
	SweepStranded(ctx context.Context, liveBefore time.Time, reason string) ([]string, error)

	Requeue(ctx context.Context, id string, createdAt time.Time, audit *OperatorAuditMeta) (bool, error)
	RequeueInFlight(ctx context.Context, id string, createdAt time.Time, audit *OperatorAuditMeta) (bool, error)
	Redrive(ctx context.Context, job *DispatchJob, audit *OperatorAuditMeta) (bool, error)
	OperatorCancel(ctx context.Context, id string, createdAt time.Time, audit *OperatorAuditMeta) (bool, error)
	OperatorComplete(ctx context.Context, id string, createdAt time.Time, audit *OperatorAuditMeta) (bool, error)
	EditPayload(ctx context.Context, id string, createdAt time.Time, inline string, row *payloadstore.Row, contentType *string, audit *OperatorAuditMeta) (bool, error)
}
