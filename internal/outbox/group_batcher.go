package outbox

import (
	"context"
	"log/slog"
	"sync"
	"time"

	"github.com/logres-io/logres/internal/common"
)

// groupBatcher dispatches grouped outbox items in cross-group head-of-line
// waves while preserving strict per-group FIFO ordering and block-on-error
// semantics:
//
//   - At most one run per message_group is in flight at any instant. A run is
//     the group's head-of-line row, or, for a type whose ingest keeps the order
//     of a request's items all the way through (runsKeepOrder: PUSH), up to
//     runMax consecutive rows of the group, in written order, in one request.
//     A group's next run is never sent until every row of its run succeeded
//     (or was refused with BlockOnError=false).
//   - The runs of distinct ready groups of the same ItemType are packed into a
//     single HTTP batch request (cut by BatchSize and MaxRequestBytes between
//     runs, never inside one, and bisected on 413 / whole-request 400 / 403),
//     turning N single-item requests across N distinct groups into 1 batch
//     request and 1 bulk MarkSuccess.
//   - A group whose run has a row that fails retryably, is rate-limited, loses
//     leadership, or is terminally refused with BlockOnError=true aborts and
//     releases all of its remaining queued items back to PENDING untouched,
//     without affecting peer groups in the same wave.
type groupBatcher struct {
	mu       sync.Mutex
	queues   map[string][]Item // per-group FIFO of claimed items waiting for dispatch
	inFlight map[string]bool   // groups currently having their head run dispatched
	order    []string          // ready groups (have queued items and not inFlight)
	queued   map[string]bool   // groups currently listed in order

	sem chan struct{} // bounds concurrently-executing waves; nil = unbounded

	// runMax and runBytes bound a run of a runsKeepOrder type: at most runMax
	// rows and about runBytes bytes of payload (the head row always goes).
	runMax   int
	runBytes int
}

// maxPushBatchItems is the push gateway's per-request limit
// (pushgw.MaxBatchItems, POST /api/push/batch answers a larger request 400).
const maxPushBatchItems = 1000

// runsKeepOrder reports whether a group's consecutive rows of type t may go in
// one request: the type's ingest writes a request's items in their order, all
// the way to where they are read, so a run arrives as written. Only the push
// gateway documents that (POST /api/push/batch writes a request's pushes in
// one transaction, in item order, into the module's outbox, whose relay moves
// them to the log in that order; pushgw ingest_order_pg_test.go). Its per-item
// results are SUCCESS or a terminal refusal (BAD_REQUEST, FORBIDDEN); every
// retryable answer (5xx, 429) is for the whole request, which writes nothing.
//
// The one difference from a row sent alone: when the gateway refuses row k of
// a run (an invalid type or client, data over the limit), the rows after it
// in the same request are written all the same. They are recorded as
// delivered (they were), and the group blocks at row k (BlockOnError). A row
// the processor itself refuses (a payload that is not JSON) is never sent
// past: the later rows of its run are put back unsent.
func runsKeepOrder(t common.OutboxItemType) bool { return t == common.OutboxItemPush }

// runMaxRows is the longest run: a request's BatchSize rows, at most the push
// gateway's per-request limit.
func runMaxRows(batchSize int) int { return max(1, min(batchSize, maxPushBatchItems)) }

func newGroupBatcher(maxConcurrent, runMax, runBytes int) *groupBatcher {
	b := &groupBatcher{
		queues:   make(map[string][]Item),
		inFlight: make(map[string]bool),
		queued:   make(map[string]bool),
		runMax:   max(1, runMax),
		runBytes: runBytes,
	}
	if maxConcurrent > 0 {
		b.sem = make(chan struct{}, maxConcurrent)
	}
	return b
}

// enqueue appends claimed grouped items (already sorted in written order) to
// their per-group queues and returns all newly-ready head-of-line waves
// partitioned by ItemType. Each returned wave holds one run per message_group,
// a run's rows adjacent and in written order.
func (b *groupBatcher) enqueue(items []Item) [][]Item {
	b.mu.Lock()
	defer b.mu.Unlock()
	for _, it := range items {
		g := *it.MessageGroup
		b.queues[g] = append(b.queues[g], it)
		if !b.inFlight[g] && !b.queued[g] {
			b.order = append(b.order, g)
			b.queued[g] = true
		}
	}
	return b.popWavesLocked()
}

// runLength is how many of q's leading rows go in the group's next run: one,
// or for a runsKeepOrder type the consecutive rows of the head's type, at most
// runMax and runBytes bytes of payload (a JSON payload is sent compacted, so
// its stored length bounds what it adds to the request).
func (b *groupBatcher) runLength(q []Item) int {
	head := q[0]
	if !runsKeepOrder(head.ItemType) {
		return 1
	}
	n, size := 1, len(head.Payload)
	for n < len(q) && n < b.runMax && q[n].ItemType == head.ItemType {
		grow := len(q[n].Payload) + 1 // the comma
		if b.runBytes > 0 && emptyRequestBytes+size+grow > b.runBytes {
			break
		}
		size += grow
		n++
	}
	return n
}

// popWavesLocked pops the head run of every currently-ready group, marks
// those groups in-flight, and partitions the runs by ItemType. The caller
// holds b.mu.
func (b *groupBatcher) popWavesLocked() [][]Item {
	if len(b.order) == 0 {
		return nil
	}
	var typeOrder []common.OutboxItemType
	byType := make(map[common.OutboxItemType][]Item)
	for _, g := range b.order {
		delete(b.queued, g)
		q := b.queues[g]
		if len(q) == 0 {
			delete(b.queues, g)
			continue
		}
		n := b.runLength(q)
		run := q[:n:n]
		if n == len(q) {
			delete(b.queues, g)
		} else {
			b.queues[g] = q[n:]
		}
		b.inFlight[g] = true
		t := run[0].ItemType
		if _, ok := byType[t]; !ok {
			typeOrder = append(typeOrder, t)
		}
		byType[t] = append(byType[t], run...)
	}
	b.order = b.order[:0]
	waves := make([][]Item, len(typeOrder))
	for i, t := range typeOrder {
		waves[i] = byType[t]
	}
	return waves
}

// finishGroup completes the in-flight head run for group. When advance is
// true and more items are queued for group, it becomes ready for the next
// wave. When advance is false, all remaining queued items for group are
// removed and returned to be released back to PENDING.
func (b *groupBatcher) finishGroup(group string, advance bool) (aborted []Item, newlyReady bool) {
	b.mu.Lock()
	defer b.mu.Unlock()
	return b.finishGroupLocked(group, advance)
}

func (b *groupBatcher) finishGroupLocked(group string, advance bool) (aborted []Item, newlyReady bool) {
	delete(b.inFlight, group)
	q := b.queues[group]
	if !advance {
		delete(b.queues, group)
		return q, false
	}
	if len(q) == 0 {
		delete(b.queues, group)
		return nil, false
	}
	if !b.queued[group] {
		b.order = append(b.order, group)
		b.queued[group] = true
	}
	return nil, true
}

// finishWave finalizes every group of a completed wave under one lock,
// returning all aborted trailing items and any next-round waves now ready.
func (b *groupBatcher) finishWave(groups []string, advance []bool) (aborted []Item, nextWaves [][]Item) {
	b.mu.Lock()
	defer b.mu.Unlock()
	anyReady := false
	for i, g := range groups {
		ab, ready := b.finishGroupLocked(g, advance[i])
		aborted = append(aborted, ab...)
		if ready {
			anyReady = true
		}
	}
	if anyReady {
		nextWaves = b.popWavesLocked()
	}
	return aborted, nextWaves
}

// runsOf splits a wave into its runs: the adjacent rows of one message group.
func runsOf(wave []Item) [][]Item {
	var runs [][]Item
	for i := 0; i < len(wave); {
		j := i + 1
		for j < len(wave) && sameGroup(wave[i], wave[j]) {
			j++
		}
		runs = append(runs, wave[i:j:j])
		i = j
	}
	return runs
}

// groupsOf returns the message group of each run.
func groupsOf(runs [][]Item) []string {
	gs := make([]string, len(runs))
	for i, r := range runs {
		gs[i] = *r[0].MessageGroup
	}
	return gs
}

// dispatchGroupedWaves launches one goroutine per wave.
func (p *Processor) dispatchGroupedWaves(ctx context.Context, waves [][]Item) {
	for _, wave := range waves {
		p.work.Go(func() { p.runGroupedWave(ctx, wave) })
	}
}

// runGroupedWave dispatches one wave of head-of-line runs from distinct
// message groups (all of the same ItemType), settles each group independently,
// and launches any follow-up waves for groups that advanced.
func (p *Processor) runGroupedWave(ctx context.Context, wave []Item) {
	if ctx.Err() != nil { // stopping: send nothing, put the rows back
		p.abortGroupedWave(ctx, wave)
		return
	}
	if p.groupBatcher.sem != nil {
		select {
		case p.groupBatcher.sem <- struct{}{}: // a wave slot is free
		case <-ctx.Done(): // shutdown
			p.abortGroupedWave(ctx, wave)
			return
		}
	}
	releaseSem := func() {
		if p.groupBatcher.sem != nil {
			<-p.groupBatcher.sem
		}
	}

	// Filter out groups that became held, paused/blocked, or lost leadership
	// while waiting in the queue: never send a row ahead of an earlier failure.
	var runs [][]Item
	var send []Item
	var preRelease []string
	for _, run := range runsOf(wave) {
		head := run[0]
		if !p.leading() || p.held(head) || !p.groups.IsActive(*head.MessageGroup) {
			ab, _ := p.groupBatcher.finishGroup(*head.MessageGroup, false)
			for _, it := range run {
				preRelease = append(preRelease, it.ID)
			}
			for _, a := range ab {
				preRelease = append(preRelease, a.ID)
			}
			continue
		}
		runs = append(runs, run)
		send = append(send, run...)
	}
	if len(preRelease) > 0 {
		p.releaseIDs(ctx, preRelease)
		p.settle(len(preRelease))
	}
	if len(send) == 0 {
		releaseSem()
		return
	}

	maxItems := p.cfg.BatchSize
	if runsKeepOrder(send[0].ItemType) {
		maxItems = runMaxRows(maxItems)
	}
	outcomes, _ := p.dispatcher.sendCutGrouped(ctx, send, maxItems, p.maxRequestBytes())

	// Each row's outcome is recorded as it is. A run advances its group only
	// when every row was delivered (or refused with BlockOnError off).
	advance := make([]bool, len(runs))
	delivered := make([]bool, len(runs)) // the run has a delivered row
	var succeededIDs []string
	var release []string
	var limited []Item
	var limitedFor time.Duration
	var retry []Item
	var retryOut []DispatchOutcome
	type refusal struct {
		run  int
		item Item
		out  DispatchOutcome
	}
	var refused []refusal
	for r, run := range runs {
		ok, blocked, backedOff := true, false, false
		undelivered := "" // the first row of the run still to be delivered
		for _, item := range run {
			out, found := outcomes[item.ID]
			if !found {
				out = DispatchOutcome{Status: common.OutboxInternalError, Message: "no per-item result"}
			}
			if out.Status == common.OutboxSuccess && !out.NotSent && out.RetryAfter == 0 && undelivered != "" {
				// The push gateway never does this (its retryable answers are for the whole
				// request, which writes nothing): say so loudly should an ingest ever change.
				slog.Error("outbox delivered a row of a run past an earlier row still to be delivered; the group's order is broken",
					"group", *item.MessageGroup, "id", item.ID, "behind", undelivered, "type", string(item.ItemType))
				undelivered = ""
			}
			if undelivered == "" && (out.NotSent || out.RetryAfter > 0 || out.Status.IsRetryable()) {
				undelivered = item.ID
			}
			switch {
			case out.NotSent:
				release = append(release, item.ID)
				ok = false
			case out.RetryAfter > 0:
				limited = append(limited, item)
				limitedFor = max(limitedFor, out.RetryAfter)
				release = append(release, item.ID)
				ok = false
			case out.Status == common.OutboxSuccess:
				succeededIDs = append(succeededIDs, item.ID)
				delivered[r] = true
			case out.Status.IsRetryable():
				// Hold the group (once for the run) before its rows are requeued to PENDING
				// below, so no poll claims them ahead of the hold.
				if !backedOff {
					p.backoff(holdKey(item), item, out)
					backedOff = true
				}
				retry, retryOut = append(retry, item), append(retryOut, out)
				ok = false
			case undelivered != "":
				// Refused behind a row of its group still to be delivered. Recorded now it would
				// block the group with that row still pending, and nothing would ever send it. It
				// goes back untouched and is refused in its turn.
				release = append(release, item.ID)
				ok = false
			default:
				// Non-retryable refusal: keep failed status and block the group
				// (at its first refused row) when BlockOnError is enabled;
				// otherwise allow the group to advance past the refused row.
				refused = append(refused, refusal{r, item, out})
				if p.cfg.BlockOnError {
					if !blocked {
						p.groups.Block(*item.MessageGroup, item.ID, out.Message)
						slog.Warn("outbox message group blocked", "group", *item.MessageGroup, "id", item.ID, "error", out.Message)
						blocked = true
					}
					ok = false
				}
			}
		}
		advance[r] = ok
	}
	p.requeueAll(ctx, retry, retryOut)
	// The 429'd groups are held before their rows go back to PENDING (below).
	p.rateLimit(limited, limitedFor)

	recorded := true // the delivered rows are deleted
	if len(succeededIDs) > 0 {
		mctx, cancel := p.recordCtx(ctx)
		err := p.repo.MarkSuccess(mctx, succeededIDs)
		cancel()
		if err != nil {
			recorded = false
			// delivered, but left in progress: crash recovery returns the rows, and their
			// groups do not go on meanwhile
			slog.Warn("outbox mark success failed (grouped wave)", "count", len(succeededIDs), "err", err)
			for r := range runs {
				if delivered[r] {
					advance[r] = false
				}
			}
		} else {
			p.totalSucceed.Add(uint64(len(succeededIDs)))
			for r, run := range runs {
				if delivered[r] {
					p.recovered(holdKey(run[0]))
				}
			}
		}
	}

	// Refusals are stored last, once the delivered rows of their run are deleted. The other way
	// round, a crash in between would leave a delivered row to go back to PENDING behind the block.
	for _, f := range refused {
		if delivered[f.run] && !recorded {
			continue // left in progress with the delivered rows, and refused again after them
		}
		p.refuse(ctx, f.item, f.out)
	}

	aborted, nextWaves := p.groupBatcher.finishWave(groupsOf(runs), advance)
	for _, a := range aborted {
		release = append(release, a.ID)
	}
	if len(release) > 0 {
		p.releaseIDs(ctx, release)
	}
	p.settle(len(send) + len(aborted))

	// Release our semaphore slot before launching follow-up waves so nextWaves
	// never contend on the slot we are leaving.
	releaseSem()
	p.dispatchGroupedWaves(ctx, nextWaves)
}

// abortGroupedWave releases every item in wave and any trailing queued items
// of their groups when ctx ends before the wave could start.
func (p *Processor) abortGroupedWave(ctx context.Context, wave []Item) {
	runs := runsOf(wave)
	aborted, _ := p.groupBatcher.finishWave(groupsOf(runs), make([]bool, len(runs)))
	ids := make([]string, 0, len(wave)+len(aborted))
	for _, it := range wave {
		ids = append(ids, it.ID)
	}
	for _, a := range aborted {
		ids = append(ids, a.ID)
	}
	p.releaseIDs(ctx, ids)
	p.settle(len(ids))
}
