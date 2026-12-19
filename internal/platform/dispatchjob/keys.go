package dispatchjob

import (
	"context"
	"crypto/sha256"
	"fmt"
	"log/slog"
	"strings"
	"time"

	"github.com/jackc/pgx/v5"

	"github.com/logres-io/logres/internal/platform/shared/payloadstore"
)

// Idempotency keys of SDK-created jobs (msg_dispatch_job_keys, migration 099).
//
// A job created through POST /api/dispatch-jobs(/batch) may carry an
// idempotencyKey. The first job to name a key under its scope wins it, in the
// transaction that creates the job; a later request naming the same key under
// the same scope answers that job's id and creates nothing. The scope is the
// job's application (the first segment of its code, the application facet
// used for a job everywhere else) and its client ("" when it has none), so two
// tenants of one application using the same key never answer each other's
// jobs. msg_dispatch_jobs cannot hold this constraint itself: it is
// partitioned by created_at, and a unique index there would have to include
// created_at.
//
// The SQL is hand-rolled, as the Lifecycle's is: a batch claims all its keys
// in one statement and reads the holders back in a second, so a 1000-item
// keyed batch costs two round trips, not two thousand.

// JobKeysRetention is how long an idempotency key keeps answering the job it
// made. A caller's retry comes within minutes or hours, not weeks.
const JobKeysRetention = 7 * 24 * time.Hour

// MaxIdempotencyKeyLen is the longest idempotency key a job may carry: the
// width of msg_dispatch_jobs.idempotency_key and msg_dispatch_job_keys'.
const MaxIdempotencyKeyLen = 100

// keyPruneChunk bounds one retention DELETE.
const keyPruneChunk = 10000

// KeyScope is the scope a job's idempotency key is unique in: the job's
// application (the first segment of its code) and its client ("" for none).
func KeyScope(j *DispatchJob) (application, client string) {
	application, _, _ = strings.Cut(j.Code, ":")
	if j.ClientID != nil {
		client = *j.ClientID
	}
	return application, client
}

func idemKey(j *DispatchJob) string {
	if j.IdempotencyKey == nil {
		return ""
	}
	return *j.IdempotencyKey
}

// keyHolder is a claimed key read back: the item's position among the keyed
// items, and the job that holds its key.
type keyHolder struct {
	n   int32
	job string
}

// InsertBatchKeyed creates jobs as PENDING, as InsertBatch does, honouring
// each job's IdempotencyKey. It returns, in the order of jobs, the id each one
// resolved to: its own when it was created or already existed (a job sent
// again, with created_at from its id: StampCreatedAt), or the id of the job
// that already holds its key (an earlier request's, or an earlier item's of
// this batch), in which case it was not created. A batch without keys is a
// plain InsertBatch.
//
// Keys and jobs are written in one transaction: if creating the jobs fails no
// key is kept, so a retry is never told about a job that was never made. Keys
// are claimed in scope order in one statement, so two batches sharing keys
// wait on each other rather than deadlock; of two items of one batch with the
// same key, the earlier one wins. Only an item whose key this call claimed is
// created: an item naming a key an earlier request holds creates nothing,
// even when it carries that holder's id (the same job sent again, which on
// the arrival-time fallback would otherwise be a second row).
func (r *Repository) InsertBatchKeyed(ctx context.Context, jobs []DispatchJob) ([]string, error) {
	out := make([]string, len(jobs))
	var keyed []int
	for i := range jobs {
		out[i] = jobs[i].ID
		if idemKey(&jobs[i]) != "" {
			keyed = append(keyed, i)
		}
	}
	if len(keyed) == 0 {
		made, err := r.CreateBatch(ctx, jobs)
		if err != nil {
			return nil, err
		}
		return out, r.createCollided(ctx, jobs, made)
	}
	n := len(keyed)
	apps, clients, keys, jobIDs, ords := make([]string, n), make([]string, n), make([]string, n), make([]string, n), make([]int32, n)
	for p, i := range keyed {
		apps[p], clients[p] = KeyScope(&jobs[i])
		keys[p], jobIDs[p], ords[p] = idemKey(&jobs[i]), jobs[i].ID, int32(p)
	}
	var create []DispatchJob
	var made []JobRow
	err := pgx.BeginFunc(ctx, r.pool, func(tx pgx.Tx) error {
		// ORDER BY the key (then the item's position) so the rows are
		// inserted, and their locks taken, in one global order, and the
		// earlier of two items sharing a key is the one that lands. RETURNING
		// names the keys this statement claimed: a key an earlier request
		// holds is not among them.
		rows, err := tx.Query(ctx, `
			INSERT INTO msg_dispatch_job_keys (application_code, client_id, idempotency_key, job_id)
			SELECT t.a, t.c, t.k, t.j
			  FROM unnest($1::text[], $2::text[], $3::text[], $4::text[], $5::int[]) AS t(a, c, k, j, n)
			 ORDER BY t.a, t.c, t.k, t.n
			ON CONFLICT (application_code, client_id, idempotency_key) DO NOTHING
			RETURNING application_code, client_id, idempotency_key`,
			apps, clients, keys, jobIDs, ords)
		if err != nil {
			return fmt.Errorf("claim idempotency keys: %w", err)
		}
		claimed := map[[3]string]bool{}
		var a, c, k string
		if _, err := pgx.ForEachRow(rows, []any{&a, &c, &k}, func() error {
			claimed[[3]string{a, c, k}] = true
			return nil
		}); err != nil {
			return fmt.Errorf("claim idempotency keys: %w", err)
		}
		rows, err = tx.Query(ctx, `
			SELECT t.n, k.job_id
			  FROM unnest($1::text[], $2::text[], $3::text[], $4::int[]) AS t(a, c, k, n)
			  JOIN msg_dispatch_job_keys k
			    ON k.application_code = t.a AND k.client_id = t.c AND k.idempotency_key = t.k`,
			apps, clients, keys, ords)
		if err != nil {
			return fmt.Errorf("find idempotency keys: %w", err)
		}
		holders, err := pgx.CollectRows(rows, func(row pgx.CollectableRow) (keyHolder, error) {
			var h keyHolder
			err := row.Scan(&h.n, &h.job)
			return h, err
		})
		if err != nil {
			return fmt.Errorf("find idempotency keys: %w", err)
		}
		if len(holders) != n {
			return fmt.Errorf("find idempotency keys: %d holders for %d keys", len(holders), n)
		}
		for _, h := range holders {
			out[keyed[h.n]] = h.job
		}
		create = make([]DispatchJob, 0, len(jobs))
		won := map[[3]string]bool{}
		for i := range jobs {
			if key := idemKey(&jobs[i]); key != "" {
				app, client := KeyScope(&jobs[i])
				sk := [3]string{app, client, key}
				if !claimed[sk] || won[sk] || out[i] != jobs[i].ID {
					continue
				}
				won[sk] = true
			}
			create = append(create, jobs[i])
		}
		if r.store != nil {
			made, err = r.store.CreateBatch(ctx, create)
			return err
		}
		made, err = r.lc.In(tx).CreateBatch(ctx, create)
		return err
	})
	if err != nil {
		return nil, err
	}
	if err := r.createCollided(ctx, create, made); err != nil {
		return nil, err
	}
	return out, nil
}

// createCollided makes sure no job of a create was lost to an id collision.
// made is what the create returned; each attempted job that made no row met an
// existing row under its (id, created_at). That is the same job sent again
// when the existing row has the same code, client and payload, and nothing
// more is done. Anything else is a collision (two producers minted the same
// TSID in the same millisecond, or one batch carried two different jobs under
// one id): the job is created again at its arrival time, the fallback that a
// resend is not deduplicated on, so it is never lost and keeps its id. A
// collision is logged as an error and counted in
// fc_dispatch_job_id_collision_total.
//
// It only runs when a create made fewer rows than it tried, so a create
// without repeats costs nothing. An error (the existing rows or their
// payloads could not be read, or the new copies not written) is returned: the
// caller answers it as a failure and the producer sends again, which the jobs
// already made answer as themselves. Skipped with a write store (the rows are
// not in PostgreSQL).
func (r *Repository) createCollided(ctx context.Context, attempted []DispatchJob, made []JobRow) error {
	if len(made) >= len(attempted) || r.store != nil || r.pool == nil {
		return nil
	}
	madeAt := make(map[string]time.Time, len(made))
	for _, m := range made {
		madeAt[m.ID] = m.CreatedAt
	}
	// The candidates: every attempted job but the one that made each row. Of
	// several items with one id, the earliest made it (the create runs them
	// in order). A job without a created_at was stamped by the create with its
	// own time, which is the made row's.
	type candidate struct {
		job *DispatchJob
		at  time.Time
	}
	var cands []candidate
	maker := map[string]bool{}
	for i := range attempted {
		j := &attempted[i]
		mat, wasMade := madeAt[j.ID]
		if wasMade && !maker[j.ID] && (j.CreatedAt.IsZero() || j.CreatedAt.Equal(mat)) {
			maker[j.ID] = true
			continue
		}
		at := j.CreatedAt
		if at.IsZero() {
			if !wasMade {
				continue // cannot happen: a stamped job only meets its own batch
			}
			at = mat
		}
		cands = append(cands, candidate{job: j, at: at})
	}
	if len(cands) == 0 {
		return nil
	}
	ids, ats := make([]string, len(cands)), make([]time.Time, len(cands))
	for k, c := range cands {
		ids[k], ats[k] = c.job.ID, c.at
	}
	rows, err := r.pool.Query(ctx, `
		SELECT j.id, j.created_at, j.code, j.client_id, j.payload, j.payload_id, p.data, p.ref, p.size
		  FROM unnest($1::text[], $2::timestamptz[]) AS t(id, ca)
		  JOIN msg_dispatch_jobs j ON j.id = t.id AND j.created_at = t.ca
		  LEFT JOIN msg_payloads p ON p.id = j.payload_id AND p.created_at = j.created_at`, ids, ats)
	if err != nil {
		return fmt.Errorf("read the jobs a create met: %w", err)
	}
	type existing struct {
		code            string
		client, payload *string
		payloadID       *string
		data, ref       *string
		size            *int32
	}
	found := map[jobKey]existing{}
	var (
		id string
		at time.Time
		e  existing
	)
	if _, err := pgx.ForEachRow(rows, []any{&id, &at, &e.code, &e.client, &e.payload, &e.payloadID, &e.data, &e.ref, &e.size}, func() error {
		found[jobKey{id: id, createdAt: at.UTC()}] = e
		return nil
	}); err != nil {
		return fmt.Errorf("read the jobs a create met: %w", err)
	}
	var again []DispatchJob
	for _, c := range cands {
		ex, ok := found[jobKey{id: c.job.ID, createdAt: c.at.UTC()}]
		same := ok && ex.code == c.job.Code && deref(ex.client) == deref(c.job.ClientID)
		if same {
			stored, err := r.existingPayload(ctx, c.job.ID, ex.payload, ex.payloadID, ex.data, ex.ref, ex.size)
			if err != nil {
				return err
			}
			same = samePayload(stored, c.job.Payload)
		}
		if same {
			continue
		}
		idCollisions.Inc()
		slog.Error("dispatch job id already names another job; this one is created at its arrival time instead",
			"id", c.job.ID, "created_at", c.at, "code", c.job.Code)
		j := *c.job
		j.CreatedAt = time.Time{}
		again = append(again, j)
	}
	if len(again) == 0 {
		return nil
	}
	now := time.Now().UTC()
	for i := range again {
		again[i].CreatedAt = now
	}
	if _, err := r.CreateBatch(ctx, again); err != nil {
		return fmt.Errorf("create the jobs an id collision displaced: %w", err)
	}
	return nil
}

// existingPayload is the stored payload of an existing job: its payload column
// (the legacy shape) or its msg_payloads row, resolved through the payload
// store when offloaded. Nil when the job has none.
func (r *Repository) existingPayload(ctx context.Context, jobID string, inline, payloadID, data, ref *string, size *int32) (*string, error) {
	if inline != nil || payloadID == nil {
		return inline, nil
	}
	st := payloadstore.Stored{ID: *payloadID, Data: data, Ref: ref}
	if size != nil {
		st.Size = int(*size)
	}
	b, err := payloadstore.ResolveWith(ctx, r.payloads, st)
	if err != nil {
		return nil, fmt.Errorf("dispatch job %s: read the payload of the job a create met: %w", jobID, err)
	}
	s := string(b)
	return &s, nil
}

// samePayload compares two payloads by digest; nil and nil are the same.
func samePayload(a, b *string) bool {
	if a == nil || b == nil {
		return a == nil && b == nil
	}
	return sha256.Sum256([]byte(*a)) == sha256.Sum256([]byte(*b))
}

func deref(s *string) string {
	if s == nil {
		return ""
	}
	return *s
}

// PruneJobKeys deletes up to one chunk of idempotency keys created before
// cutoff, returning how many went.
func (r *Repository) PruneJobKeys(ctx context.Context, cutoff time.Time) (int64, error) {
	tag, err := r.pool.Exec(ctx, `
		DELETE FROM msg_dispatch_job_keys WHERE ctid = ANY(ARRAY(
			SELECT ctid FROM msg_dispatch_job_keys WHERE created_at < $1 LIMIT $2))`,
		cutoff.UTC(), keyPruneChunk)
	if err != nil {
		return 0, err
	}
	return tag.RowsAffected(), nil
}

// RunJobKeyRetention prunes idempotency keys older than JobKeysRetention on a
// ticker until ctx is cancelled, draining a backlog chunk by chunk. Not
// leader-gated: bounded, idempotent deletes, as the reaper (RunReaper).
func RunJobKeyRetention(ctx context.Context, repo *Repository, interval time.Duration) {
	tick := time.NewTicker(interval)
	defer tick.Stop()
	for {
		select {
		case <-ctx.Done():
			return
		case <-tick.C:
			cutoff := time.Now().UTC().Add(-JobKeysRetention)
			var total int64
			for range 100 { // at most 100 chunks per tick
				n, err := repo.PruneJobKeys(ctx, cutoff)
				if err != nil {
					slog.Warn("dispatch-job idempotency key prune failed", "err", err)
					break
				}
				total += n
				if n < keyPruneChunk {
					break
				}
			}
			if total > 0 {
				slog.Debug("dispatch-job idempotency keys pruned", "removed", total)
			}
		}
	}
}
