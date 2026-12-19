package dispatchjob

import (
	"context"
	"log/slog"
	"time"

	"github.com/prometheus/client_golang/prometheus"

	"github.com/logres-io/logres/internal/platform/shared/idtime"
)

// A dispatch job's id names it (owner ruling 2026-12-19): creating a job with
// an id that already exists is the same job, never a second row.
//
// msg_dispatch_jobs is partitioned by created_at and its primary key is (id,
// created_at), so an id alone cannot be unique there. A job id is a TSID,
// though, and a TSID carries the millisecond it was minted. When created_at is
// that millisecond rather than the arrival time, a job sent again (an
// application's outbox resends a batch whose answer it never saw) has the
// same (id, created_at) as the job it already made, and the create's ON
// CONFLICT (id, created_at) DO NOTHING (Lifecycle.insertPending) makes
// nothing: no job row, no payload row, no idempotency key row.
//
// StampCreatedAt is the step that sets created_at from the id. It falls back
// to the arrival time, as before, for an id that is not a TSID (an older SDK's
// own ids) and for a TSID whose time no partition holds (older than the oldest
// kept partition, or past the newest premade one; inserting there would fail
// the whole batch). Only a job created on that fallback is not deduplicated
// by its id when it is sent again.

// createdAtTables are the partitioned tables a job's created_at must have a
// partition in: the job row itself, its payload row (written by the same
// statement under the job's created_at), and the read projection and search
// keys the projector later copies it into (internal/stream/dispatch_jobs.go),
// which would otherwise stop on the row.
var createdAtTables = []string{"msg_dispatch_jobs", "msg_payloads", "msg_dispatch_jobs_read", "msg_dispatch_job_search_keys"}

// Reasons a job's created_at fell back to its arrival time, the label of
// fc_dispatch_job_id_time_fallback_total (idtime's).
const (
	FallbackNotTSID           = idtime.FallbackNotTSID
	FallbackOutsidePartitions = idtime.FallbackOutsidePartitions
	FallbackPartitionsUnknown = idtime.FallbackPartitionsUnknown
)

// idTimeFallback counts jobs whose created_at is their arrival time although
// they could have had their id's: a sent-again copy of one of them is a second
// job. A steady not_tsid rate is a producer that does not send TSID ids.
var idTimeFallback = func() *prometheus.CounterVec {
	v := prometheus.NewCounterVec(prometheus.CounterOpts{
		Name: "fc_dispatch_job_id_time_fallback_total",
		Help: "Dispatch jobs created with created_at = arrival time instead of their id's TSID time (so a resend is not deduplicated by id), by reason.",
	}, []string{"reason"})
	for _, r := range idtime.Reasons {
		v.WithLabelValues(r)
	}
	MetricsRegistry.MustRegister(v)
	return v
}()

// idCollisions counts creates that met an existing job under their (id,
// created_at) that is not the same job (another code, client or payload): two
// producers minted the same TSID in the same millisecond, or one batch carried
// two jobs under one id. The item is created at its arrival time instead
// (Repository.createCollided), so it is never lost.
var idCollisions = func() prometheus.Counter {
	c := prometheus.NewCounter(prometheus.CounterOpts{
		Name: "fc_dispatch_job_id_collision_total",
		Help: "Dispatch job creates whose (id, created_at) was held by another job (code, client or payload differ); the item was created at its arrival time instead.",
	})
	MetricsRegistry.MustRegister(c)
	return c
}()

// IDTime is the time a TSID job id was minted (idtime.Of): the top 42 bits
// of the TSID are Unix-epoch milliseconds. ok is false for an id that is not a
// TSID.
func IDTime(id string) (time.Time, bool) { return idtime.Of(id) }

// StampCreatedAt sets the created_at of each job that has none to the time of
// its id (IDTime), when the partitions of createdAtTables hold that time. Any
// other job is left without one, so it is created at its arrival time as
// before: counted in fc_dispatch_job_id_time_fallback_total and logged once a
// call. Call it before PreparePayloads, which stores a payload under the
// job's created_at, and before any transaction opens: it may read the
// catalog.
func (r *Repository) StampCreatedAt(ctx context.Context, jobs []DispatchJob) {
	if r == nil {
		return
	}
	var fellBack map[string][]string // reason → ids
	fallBack := func(reason, id string) {
		if fellBack == nil {
			fellBack = map[string][]string{}
		}
		fellBack[reason] = append(fellBack[reason], id)
	}
	for i := range jobs {
		j := &jobs[i]
		if !j.CreatedAt.IsZero() {
			continue
		}
		at, ok := IDTime(j.ID)
		if !ok {
			fallBack(FallbackNotTSID, j.ID)
			continue
		}
		in, err := r.window.Covers(ctx, r.pool, at)
		switch {
		case err != nil:
			fallBack(FallbackPartitionsUnknown, j.ID)
		case !in:
			fallBack(FallbackOutsidePartitions, j.ID)
		default:
			j.CreatedAt = at
		}
	}
	for reason, ids := range fellBack {
		idTimeFallback.WithLabelValues(reason).Add(float64(len(ids)))
		sample := ids[:min(len(ids), 5)]
		slog.Warn("dispatch job created at its arrival time, not its id's time: a resend of it is not deduplicated by id",
			"reason", reason, "jobs", len(ids), "ids", sample)
	}
}
