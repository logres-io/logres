package engine

import (
	"encoding/json"
	"slices"
	"strings"
	"time"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/shared/payloadstore"
)

// jobState owns the in-memory dispatch-job state machine. Every mutation is
// deterministic given the WAL record's timestamp so replay produces identical
// state.
type jobState struct {
	maxLiveJobs int

	// jobs holds all active, holding, and recently-settled jobs keyed by ID.
	jobs map[string]*dispatchjob.DispatchJob
	// lsnByID tracks the latest WAL LSN that created or mutated each job so
	// terminal jobs are evicted only after downstream retention floors pass them.
	lsnByID map[string]uint64
	// attempts holds recorded delivery attempts per job ID (oldest first).
	attempts map[string][]dispatchjob.Attempt
	// groups holds per-message_group ordered indices for non-nil groups.
	groups map[string]*groupIndex
	// pendingOrdered keeps all currently PENDING jobs in exact claim order
	// (message_group NULLS LAST, sequence, created_at, id).
	pendingOrdered []*dispatchjob.DispatchJob
	// queued and processing track live in-flight jobs for O(in-flight) stale sweeps.
	queued     map[string]*dispatchjob.DispatchJob
	processing map[string]*dispatchjob.DispatchJob
	// failedGroups tracks message groups that currently have >=1 FAILED/ERROR member.
	failedGroups map[string]int
}

func newJobState(maxLiveJobs int) *jobState {
	if maxLiveJobs <= 0 {
		maxLiveJobs = msgstore.DefaultMaxLiveJobs
	}
	return &jobState{
		maxLiveJobs:  maxLiveJobs,
		jobs:         make(map[string]*dispatchjob.DispatchJob),
		lsnByID:      make(map[string]uint64),
		attempts:     make(map[string][]dispatchjob.Attempt),
		groups:       make(map[string]*groupIndex),
		queued:       make(map[string]*dispatchjob.DispatchJob),
		processing:   make(map[string]*dispatchjob.DispatchJob),
		failedGroups: make(map[string]int),
	}
}

func cloneStrPtr(p *string) *string {
	if p == nil {
		return nil
	}
	s := *p
	return &s
}

func cloneTimePtr(p *time.Time) *time.Time {
	if p == nil {
		return nil
	}
	t := *p
	return &t
}

func cloneJob(j *dispatchjob.DispatchJob) dispatchjob.DispatchJob {
	cp := *j
	cp.ExternalID = cloneStrPtr(j.ExternalID)
	cp.Source = cloneStrPtr(j.Source)
	cp.Subject = cloneStrPtr(j.Subject)
	cp.Payload = cloneStrPtr(j.Payload)
	cp.EventID = cloneStrPtr(j.EventID)
	cp.CorrelationID = cloneStrPtr(j.CorrelationID)
	cp.ClientID = cloneStrPtr(j.ClientID)
	cp.SubscriptionID = cloneStrPtr(j.SubscriptionID)
	cp.ServiceAccountID = cloneStrPtr(j.ServiceAccountID)
	cp.DispatchPoolID = cloneStrPtr(j.DispatchPoolID)
	cp.MessageGroup = cloneStrPtr(j.MessageGroup)
	cp.SchemaID = cloneStrPtr(j.SchemaID)
	cp.LastError = cloneStrPtr(j.LastError)
	cp.IdempotencyKey = cloneStrPtr(j.IdempotencyKey)
	cp.Queue = cloneStrPtr(j.Queue)
	cp.Descriptor = cloneStrPtr(j.Descriptor)
	cp.ConnectionID = cloneStrPtr(j.ConnectionID)
	cp.ScheduledFor = cloneTimePtr(j.ScheduledFor)
	cp.ExpiresAt = cloneTimePtr(j.ExpiresAt)
	cp.NotBefore = cloneTimePtr(j.NotBefore)
	cp.LastAttemptAt = cloneTimePtr(j.LastAttemptAt)
	cp.CompletedAt = cloneTimePtr(j.CompletedAt)
	if j.DurationMillis != nil {
		d := *j.DurationMillis
		cp.DurationMillis = &d
	}
	if j.Metadata != nil {
		cp.Metadata = append([]dispatchjob.Metadata(nil), j.Metadata...)
	}
	if j.StoredPayload != nil {
		st := *j.StoredPayload
		st.Data = cloneStrPtr(st.Data)
		st.Ref = cloneStrPtr(st.Ref)
		cp.StoredPayload = &st
	}
	return cp
}

func cloneAttempt(a dispatchjob.Attempt) dispatchjob.Attempt {
	cp := a
	cp.CompletedAt = cloneTimePtr(a.CompletedAt)
	if a.DurationMillis != nil {
		d := *a.DurationMillis
		cp.DurationMillis = &d
	}
	if a.ResponseCode != nil {
		c := *a.ResponseCode
		cp.ResponseCode = &c
	}
	cp.ResponseBody = cloneStrPtr(a.ResponseBody)
	cp.ErrorMessage = cloneStrPtr(a.ErrorMessage)
	if a.ErrorType != nil {
		et := *a.ErrorType
		cp.ErrorType = &et
	}
	if a.Request != nil {
		req := *a.Request
		if req.Headers != nil {
			req.Headers = append([]string(nil), req.Headers...)
		}
		cp.Request = &req
	}
	return cp
}

func toJobRow(j *dispatchjob.DispatchJob) dispatchjob.JobRow {
	return dispatchjob.JobRow{
		ID:             j.ID,
		CreatedAt:      j.CreatedAt,
		MessageGroup:   cloneStrPtr(j.MessageGroup),
		Sequence:       j.Sequence,
		ScheduledFor:   cloneTimePtr(j.ScheduledFor),
		SubscriptionID: cloneStrPtr(j.SubscriptionID),
		DispatchPoolID: cloneStrPtr(j.DispatchPoolID),
		ClientID:       cloneStrPtr(j.ClientID),
		Mode:           string(j.Mode),
		Queue:          cloneStrPtr(j.Queue),
		UpdatedAt:      j.UpdatedAt,
		Status:         string(j.Status),
	}
}

func isLiveStatus(st common.DispatchStatus) bool {
	switch st {
	case common.DispatchPending, common.DispatchQueued, common.DispatchProcessing, "IN_PROGRESS":
		return true
	case common.DispatchCompleted, common.DispatchFailed, common.DispatchCancelled, common.DispatchExpired:
		return false
	default:
		return false
	}
}

func isRequeueableStatus(st common.DispatchStatus) bool {
	return slices.Contains(dispatchjob.RequeueableStatuses, st)
}

func isInFlightStatus(st common.DispatchStatus) bool {
	return slices.Contains(dispatchjob.InFlightStatuses, st)
}

func isCancellableStatus(st common.DispatchStatus) bool {
	return slices.Contains(dispatchjob.CancellableStatuses, st)
}

func isEditableStatus(st common.DispatchStatus) bool {
	return slices.Contains(dispatchjob.EditableStatuses, st)
}

func isTrackedInGroup(j *dispatchjob.DispatchJob) bool {
	if j.MessageGroup == nil || *j.MessageGroup == "" {
		return false
	}
	return isLiveStatus(j.Status) || isTerminalFailureHoldingStatus(j.Status)
}

func (s *jobState) liveCount() int {
	return len(s.pendingOrdered) + len(s.queued) + len(s.processing)
}

func (s *jobState) bumpTimestamp(prev, now time.Time) time.Time {
	now = normTime(now)
	if !now.After(prev) {
		return prev.Add(time.Microsecond)
	}
	return now
}

func (s *jobState) indexAdd(j *dispatchjob.DispatchJob) {
	switch j.Status {
	case common.DispatchPending:
		idx, found := slices.BinarySearchFunc(s.pendingOrdered, j, compareClaimOrder)
		if found {
			s.pendingOrdered[idx] = j
		} else {
			s.pendingOrdered = slices.Insert(s.pendingOrdered, idx, j)
		}
	case common.DispatchQueued:
		s.queued[j.ID] = j
	case common.DispatchProcessing, "IN_PROGRESS":
		s.processing[j.ID] = j
	case common.DispatchFailed, "ERROR":
		if j.MessageGroup != nil && *j.MessageGroup != "" {
			s.failedGroups[*j.MessageGroup]++
		}
	case common.DispatchCompleted, common.DispatchCancelled, common.DispatchExpired:
		// Settled non-holding jobs do not sit in live scheduling indices.
	}
	if isTrackedInGroup(j) {
		grp := *j.MessageGroup
		gi, ok := s.groups[grp]
		if !ok {
			gi = &groupIndex{}
			s.groups[grp] = gi
		}
		gi.upsert(j)
	}
}

func (s *jobState) indexRemove(j *dispatchjob.DispatchJob) {
	switch j.Status {
	case common.DispatchPending:
		if idx, found := slices.BinarySearchFunc(s.pendingOrdered, j, compareClaimOrder); found {
			s.pendingOrdered = slices.Delete(s.pendingOrdered, idx, idx+1)
		}
	case common.DispatchQueued:
		delete(s.queued, j.ID)
	case common.DispatchProcessing, "IN_PROGRESS":
		delete(s.processing, j.ID)
	case common.DispatchFailed, "ERROR":
		if j.MessageGroup != nil && *j.MessageGroup != "" {
			if n := s.failedGroups[*j.MessageGroup] - 1; n <= 0 {
				delete(s.failedGroups, *j.MessageGroup)
			} else {
				s.failedGroups[*j.MessageGroup] = n
			}
		}
	case common.DispatchCompleted, common.DispatchCancelled, common.DispatchExpired:
		// Not in live scheduling indices.
	}
	if j.MessageGroup != nil && *j.MessageGroup != "" {
		if gi, ok := s.groups[*j.MessageGroup]; ok {
			gi.remove(j)
			if len(gi.members) == 0 {
				delete(s.groups, *j.MessageGroup)
			}
		}
	}
}

func (s *jobState) updateMetrics() {
	msgstore.LiveJobsGauge.WithLabelValues(string(common.DispatchPending)).Set(float64(len(s.pendingOrdered)))
	msgstore.LiveJobsGauge.WithLabelValues(string(common.DispatchQueued)).Set(float64(len(s.queued)))
	msgstore.LiveJobsGauge.WithLabelValues(string(common.DispatchProcessing)).Set(float64(len(s.processing)))
	msgstore.HeldGroupsGauge.Set(float64(len(s.failedGroups)))
}

// ── Creation ─────────────────────────────────────────────────────────────

func (s *jobState) normalizeCreateBatch(jobs []dispatchjob.DispatchJob, now time.Time) ([]dispatchjob.DispatchJob, error) {
	if s.liveCount()+len(jobs) > s.maxLiveJobs {
		return nil, msgstore.ErrCapacityExceeded
	}
	now = normTime(now)
	seen := make(map[string]struct{}, len(jobs))
	out := make([]dispatchjob.DispatchJob, 0, len(jobs))
	for i := range jobs {
		j := cloneJob(&jobs[i])
		if j.CreatedAt.IsZero() {
			j.CreatedAt = now
		} else {
			j.CreatedAt = normTime(j.CreatedAt)
		}
		j.UpdatedAt = now
		j.Status = common.DispatchPending
		if j.Kind == "" {
			j.Kind = dispatchjob.KindEvent
		}
		if j.Protocol == "" {
			j.Protocol = dispatchjob.ProtocolHTTPWebhook
		}
		if j.RetryStrategy == "" {
			j.RetryStrategy = dispatchjob.RetryExponentialBackoff
		}
		if j.PayloadContentType == "" {
			j.PayloadContentType = "application/json"
		}
		j.ScheduledFor = normTimePtr(j.ScheduledFor)
		j.ExpiresAt = normTimePtr(j.ExpiresAt)
		j.NotBefore = normTimePtr(j.NotBefore)
		j.LastAttemptAt = normTimePtr(j.LastAttemptAt)
		j.CompletedAt = normTimePtr(j.CompletedAt)

		if j.NewPayload != nil {
			row := *j.NewPayload
			row.CreatedAt = j.CreatedAt
			j.StoredPayload = rowToStored(row)
			if j.StoredPayload.Data != nil {
				j.Payload = cloneStrPtr(j.StoredPayload.Data)
			} else {
				j.Payload = nil
			}
			j.NewPayload = nil
		}

		// Duplicate check on (id, created_at) matches ON CONFLICT (id, created_at) DO NOTHING.
		if _, dup := seen[j.ID]; dup {
			continue
		}
		if existing, exists := s.jobs[j.ID]; exists && existing.CreatedAt.Equal(j.CreatedAt) {
			continue
		}
		seen[j.ID] = struct{}{}
		out = append(out, j)
	}
	return out, nil
}

func (s *jobState) normalizeFanOut(jobs []dispatchjob.FanOutJob, now time.Time) ([]dispatchjob.DispatchJob, error) {
	converted := make([]dispatchjob.DispatchJob, len(jobs))
	for i, f := range jobs {
		ca := normTime(f.CreatedAt)
		if ca.IsZero() {
			ca = normTime(now)
		}
		var meta []dispatchjob.Metadata
		if len(f.Metadata) > 0 {
			_ = json.Unmarshal(f.Metadata, &meta)
		}
		src := f.Source
		evID := f.EventID
		subID := f.SubscriptionID
		ik := f.IdempotencyKey
		var payload *string
		var stored *payloadstore.Stored
		if f.PayloadID != nil {
			stored = &payloadstore.Stored{ID: *f.PayloadID}
		} else {
			p := f.Payload
			payload = &p
		}
		converted[i] = dispatchjob.DispatchJob{
			ID:                 f.ID,
			Kind:               dispatchjob.KindEvent,
			Code:               f.Code,
			Source:             &src,
			Subject:            cloneStrPtr(f.Subject),
			EventID:            &evID,
			CorrelationID:      cloneStrPtr(f.CorrelationID),
			TargetURL:          f.TargetURL,
			Protocol:           dispatchjob.ProtocolHTTPWebhook,
			Payload:            payload,
			PayloadContentType: "application/json",
			DataOnly:           f.DataOnly,
			ServiceAccountID:   cloneStrPtr(f.ServiceAcctID),
			ClientID:           cloneStrPtr(f.ClientID),
			SubscriptionID:     &subID,
			Mode:               common.DispatchMode(f.Mode),
			DispatchPoolID:     cloneStrPtr(f.DispatchPoolID),
			MessageGroup:       cloneStrPtr(f.MessageGroup),
			Sequence:           f.Sequence,
			TimeoutSeconds:     uint32(max(f.TimeoutSeconds, 0)),
			MaxRetries:         uint32(max(f.MaxRetries, 0)),
			RetryStrategy:      dispatchjob.RetryExponentialBackoff,
			Status:             common.DispatchPending,
			IdempotencyKey:     &ik,
			Queue:              cloneStrPtr(f.Queue),
			Descriptor:         cloneStrPtr(f.Descriptor),
			Metadata:           meta,
			NotBefore:          normTimePtr(f.NotBefore),
			ExpiresAt:          normTimePtr(f.ExpiresAt),
			CreatedAt:          ca,
			UpdatedAt:          ca,
			StoredPayload:      stored,
		}
	}
	return s.normalizeCreateBatch(converted, now)
}

func (s *jobState) applyCreateBatch(jobs []dispatchjob.DispatchJob, lsn uint64) []dispatchjob.JobRow {
	rows := make([]dispatchjob.JobRow, 0, len(jobs))
	for i := range jobs {
		j := cloneJob(&jobs[i])
		if existing, exists := s.jobs[j.ID]; exists && existing.CreatedAt.Equal(j.CreatedAt) {
			continue
		}
		ptr := &j
		s.jobs[ptr.ID] = ptr
		s.lsnByID[ptr.ID] = lsn
		s.indexAdd(ptr)
		rows = append(rows, toJobRow(ptr))
	}
	s.updateMetrics()
	return rows
}

// ── Deterministic WAL application (shared by live path and Replay) ───────

func resetJobForRetry(j *dispatchjob.DispatchJob) {
	j.ScheduledFor = nil
	j.AttemptCount = 0
	j.CompletedAt = nil
	j.DurationMillis = nil
	j.LastError = nil
	j.ExpiresAt = nil
}

func (s *jobState) applyTransition(rec *transitionRecord, lsn uint64) []string {
	var moved []string
	at := normTime(rec.At)

	for _, id := range rec.IDs {
		j, ok := s.jobs[id]
		if !ok && rec.Op == opRedrive && rec.RehydrateJob != nil && rec.RehydrateJob.ID == id {
			cp := cloneJob(rec.RehydrateJob)
			j = &cp
			s.jobs[id] = j
			s.indexAdd(j)
			ok = true
		}
		if !ok {
			continue
		}

		// Apply status transition cleanly by removing from old indices first.
		s.indexRemove(j)
		nextAt := s.bumpTimestamp(j.UpdatedAt, at)

		switch rec.Op {
		case opMarkQueued:
			j.Status = common.DispatchQueued
			j.UpdatedAt = nextAt
		case opClaimForDelivery:
			j.Status = common.DispatchProcessing
			t := nextAt
			j.LastAttemptAt = &t
			j.UpdatedAt = nextAt
		case opReclaimStale:
			j.Status = common.DispatchProcessing
			t := nextAt
			j.LastAttemptAt = &t
			j.UpdatedAt = nextAt
		case opComplete:
			j.Status = common.DispatchCompleted
			t := nextAt
			j.CompletedAt = &t
			d := rec.DurationMillis
			j.DurationMillis = &d
			j.AttemptCount++
			j.UpdatedAt = nextAt
		case opFail:
			j.Status = common.DispatchFailed
			t := nextAt
			j.CompletedAt = &t
			d := rec.DurationMillis
			j.DurationMillis = &d
			j.LastError = cloneStrPtr(rec.LastError)
			j.AttemptCount++
			j.UpdatedAt = nextAt
		case opFailUndelivered:
			j.Status = common.DispatchFailed
			t := nextAt
			j.CompletedAt = &t
			j.LastError = cloneStrPtr(rec.LastError)
			j.UpdatedAt = nextAt
		case opExpire:
			j.Status = common.DispatchExpired
			t := nextAt
			j.CompletedAt = &t
			j.LastError = cloneStrPtr(rec.LastError)
			j.UpdatedAt = nextAt
		case opAwaitNotBefore:
			j.UpdatedAt = nextAt
		case opRetry:
			j.Status = common.DispatchPending
			j.AttemptCount++
			j.ScheduledFor = normTimePtr(rec.ScheduledFor)
			j.LastError = cloneStrPtr(rec.LastError)
			t := nextAt
			j.LastAttemptAt = &t
			j.UpdatedAt = nextAt
		case opDefer, opHold:
			j.Status = common.DispatchPending
			j.ScheduledFor = normTimePtr(rec.ScheduledFor)
			j.UpdatedAt = nextAt
		case opRecoverStaleQueued:
			j.Status = common.DispatchPending
			j.UpdatedAt = nextAt
		case opRecoverStaleProcessing:
			j.Status = common.DispatchPending
			j.LastError = cloneStrPtr(rec.LastError)
			j.UpdatedAt = nextAt
		case opSettleAcked, opSweepStranded:
			j.Status = common.DispatchPending
			j.ScheduledFor = nil
			j.LastError = cloneStrPtr(rec.LastError)
			j.UpdatedAt = nextAt
		case opRequeue, opRequeueInFlight, opRedrive:
			j.Status = common.DispatchPending
			resetJobForRetry(j)
			j.UpdatedAt = nextAt
		case opOperatorCancel:
			j.Status = common.DispatchCancelled
			t := nextAt
			j.CompletedAt = &t
			j.UpdatedAt = nextAt
		case opOperatorComplete:
			j.Status = common.DispatchCompleted
			t := nextAt
			j.CompletedAt = &t
			j.UpdatedAt = nextAt
		}

		s.indexAdd(j)
		s.lsnByID[id] = lsn
		if rec.Attempt != nil {
			s.attempts[id] = append(s.attempts[id], cloneAttempt(*rec.Attempt))
		}
		moved = append(moved, id)
	}
	s.updateMetrics()
	return moved
}

func rowToStored(row payloadstore.Row) *payloadstore.Stored {
	st := &payloadstore.Stored{
		ID:   row.ID,
		Size: row.Size,
	}
	if row.Ref != nil {
		s := row.Ref.String()
		st.Ref = &s
	} else {
		s := string(row.Data)
		st.Data = &s
	}
	return st
}

func (s *jobState) applyEditPayload(rec *editPayloadRecord, lsn uint64) bool {
	j, ok := s.jobs[rec.ID]
	if !ok {
		return false
	}
	if rec.Edit.Row != nil {
		st := rowToStored(*rec.Edit.Row)
		j.StoredPayload = st
		if st.Data != nil {
			j.Payload = cloneStrPtr(st.Data)
		} else {
			j.Payload = nil
		}
	} else {
		p := rec.Edit.Inline
		j.Payload = &p
		j.StoredPayload = nil
	}
	if rec.Edit.ContentType != nil {
		j.PayloadContentType = *rec.Edit.ContentType
	}
	j.UpdatedAt = s.bumpTimestamp(j.UpdatedAt, rec.At)
	s.lsnByID[rec.ID] = lsn
	return true
}

func isEvictableTerminalStatus(st common.DispatchStatus) bool {
	switch st {
	case common.DispatchCompleted, common.DispatchCancelled, common.DispatchExpired:
		return true
	case common.DispatchPending, common.DispatchQueued, common.DispatchProcessing, common.DispatchFailed:
		return false
	default:
		return false
	}
}

// evictTerminal removes non-holding terminal jobs (COMPLETED, CANCELLED,
// EXPIRED — never FAILED/ERROR which hold BLOCK_ON_ERROR groups) and their
// attempts once their last mutation LSN is <= maxEvictLSN.
func (s *jobState) evictTerminal(maxEvictLSN uint64) int {
	if maxEvictLSN == 0 {
		return 0
	}
	evicted := 0
	for id, j := range s.jobs {
		if !isEvictableTerminalStatus(j.Status) {
			continue
		}
		if s.lsnByID[id] > maxEvictLSN {
			continue
		}
		s.indexRemove(j)
		delete(s.jobs, id)
		delete(s.attempts, id)
		delete(s.lsnByID, id)
		evicted++
	}
	if evicted > 0 {
		s.updateMetrics()
	}
	return evicted
}

// liveAndHoldingJobs snapshots all live (PENDING due + future, QUEUED,
// PROCESSING, IN_PROGRESS) and group-holding (FAILED, ERROR) jobs ordered by
// (created_at, id) ascending for clean cutover export back to PostgreSQL.
func (s *jobState) liveAndHoldingJobs() []dispatchjob.DispatchJob {
	out := make([]dispatchjob.DispatchJob, 0, len(s.jobs))
	for _, j := range s.jobs {
		if isLiveStatus(j.Status) || isTerminalFailureHoldingStatus(j.Status) {
			out = append(out, cloneJob(j))
		}
	}
	slices.SortFunc(out, func(a, b dispatchjob.DispatchJob) int {
		if !a.CreatedAt.Equal(b.CreatedAt) {
			if a.CreatedAt.Before(b.CreatedAt) {
				return -1
			}
			return 1
		}
		return strings.Compare(a.ID, b.ID)
	})
	return out
}

// ── Guard evaluation (returns the exact matching IDs to persist to WAL) ──

func (s *jobState) matchKey(id string, createdAt time.Time) *dispatchjob.DispatchJob {
	j, ok := s.jobs[id]
	if !ok {
		return nil
	}
	if !createdAt.IsZero() && !j.CreatedAt.Equal(normTime(createdAt)) {
		return nil
	}
	return j
}

func (s *jobState) filterMarkQueued(claims []msgstore.ClaimVersion) []string {
	var matched []string
	for _, c := range claims {
		j := s.matchKey(c.ID, c.CreatedAt)
		if j == nil || j.Status != common.DispatchPending {
			continue
		}
		if !j.UpdatedAt.Equal(normTime(c.UpdatedAt)) {
			continue
		}
		matched = append(matched, j.ID)
	}
	return matched
}

func (s *jobState) matchSingleGuard(op transitionOp, id string, createdAt time.Time, claimedBefore time.Time) bool {
	j := s.matchKey(id, createdAt)
	if j == nil {
		return false
	}
	switch op {
	case opClaimForDelivery:
		return j.Status == common.DispatchPending || j.Status == common.DispatchQueued
	case opReclaimStale:
		if j.Status != common.DispatchProcessing {
			return false
		}
		claimTime := j.UpdatedAt
		if j.LastAttemptAt != nil {
			claimTime = *j.LastAttemptAt
		}
		return claimTime.Before(normTime(claimedBefore))
	case opComplete, opFail, opFailUndelivered, opExpire, opRetry, opDefer, opHold:
		return isLiveStatus(j.Status)
	case opAwaitNotBefore:
		return j.Status == common.DispatchQueued
	case opRequeue:
		return isRequeueableStatus(j.Status)
	case opRequeueInFlight:
		return isInFlightStatus(j.Status)
	case opRedrive:
		return j.Status == common.DispatchCompleted
	case opOperatorCancel:
		return isCancellableStatus(j.Status)
	case opOperatorComplete:
		return j.Status == common.DispatchFailed
	case opMarkQueued, opRecoverStaleQueued, opRecoverStaleProcessing, opSettleAcked, opSweepStranded:
		return false
	}
	return false
}

func (s *jobState) filterStaleQueued(cutoff time.Time) []string {
	cutoff = normTime(cutoff)
	var ids []string
	for id, j := range s.queued {
		if j.UpdatedAt.Before(cutoff) {
			ids = append(ids, id)
		}
	}
	slices.Sort(ids)
	return ids
}

func (s *jobState) filterStaleProcessing(cutoff time.Time) []string {
	cutoff = normTime(cutoff)
	var ids []string
	for id, j := range s.processing {
		if j.UpdatedAt.Before(cutoff) {
			ids = append(ids, id)
		}
	}
	slices.Sort(ids)
	return ids
}

func (s *jobState) filterSettleAcked(ids []string) []string {
	var matched []string
	for _, id := range ids {
		j, ok := s.jobs[id]
		if !ok {
			continue
		}
		if j.Status == common.DispatchQueued || j.Status == common.DispatchProcessing {
			matched = append(matched, id)
		}
	}
	return matched
}

func (s *jobState) filterStranded(liveBefore time.Time) []string {
	liveBefore = normTime(liveBefore)
	var matched []string
	for grp := range s.failedGroups {
		gi, ok := s.groups[grp]
		if !ok {
			continue
		}
		head := gi.earliestFailed()
		if head == nil {
			continue
		}
		headPos := jobPos(head)
		for _, m := range gi.members {
			if m.Mode != common.DispatchBlockOnError {
				continue
			}
			if !headPos.Before(jobPos(m)) {
				continue
			}
			if m.Status == common.DispatchQueued || (m.Status == common.DispatchProcessing && m.UpdatedAt.Before(liveBefore)) {
				matched = append(matched, m.ID)
			}
		}
	}
	slices.Sort(matched)
	return matched
}

// ── Read queries ─────────────────────────────────────────────────────────

func toSet(items []string) map[string]struct{} {
	if len(items) == 0 {
		return nil
	}
	m := make(map[string]struct{}, len(items))
	for _, s := range items {
		m[s] = struct{}{}
	}
	return m
}

func (s *jobState) claimPending(req msgstore.ClaimRequest, now time.Time) []dispatchjob.ClaimedJob {
	if req.Limit <= 0 {
		return nil
	}
	heldSubs := toSet(req.HeldSubs)
	heldGroups := toSet(req.HeldGroups)
	inFlight := toSet(req.InFlight)
	heldConns := toSet(req.HeldConns)
	heldPools := toSet(req.HeldPools)

	out := make([]dispatchjob.ClaimedJob, 0, min(req.Limit, len(s.pendingOrdered)))
	for _, j := range s.pendingOrdered {
		if j.ScheduledFor != nil && j.ScheduledFor.After(now) {
			continue
		}
		if heldSubs != nil && j.SubscriptionID != nil {
			if _, held := heldSubs[*j.SubscriptionID]; held {
				continue
			}
		}
		if heldGroups != nil && j.MessageGroup != nil {
			if _, held := heldGroups[*j.MessageGroup]; held {
				continue
			}
		}
		if inFlight != nil {
			if _, skip := inFlight[j.ID]; skip {
				continue
			}
		}
		if heldConns != nil && j.ConnectionID != nil {
			if _, held := heldConns[*j.ConnectionID]; held {
				continue
			}
		}
		if heldPools != nil && j.DispatchPoolID != nil {
			if _, held := heldPools[*j.DispatchPoolID]; held {
				continue
			}
		}
		out = append(out, dispatchjob.ClaimedJob{
			ID:             j.ID,
			CreatedAt:      j.CreatedAt,
			MessageGroup:   cloneStrPtr(j.MessageGroup),
			Sequence:       j.Sequence,
			ScheduledFor:   cloneTimePtr(j.ScheduledFor),
			SubscriptionID: cloneStrPtr(j.SubscriptionID),
			DispatchPoolID: cloneStrPtr(j.DispatchPoolID),
			ClientID:       cloneStrPtr(j.ClientID),
			Mode:           string(j.Mode),
			Queue:          cloneStrPtr(j.Queue),
			UpdatedAt:      j.UpdatedAt,
		})
		if len(out) >= req.Limit {
			break
		}
	}
	return out
}

func (s *jobState) groupHolders(lastByGroup map[string]msgstore.JobPosition, now time.Time) map[string]msgstore.JobPosition {
	holders := make(map[string]msgstore.JobPosition)
	for grp, lastPos := range lastByGroup {
		if grp == "" {
			continue
		}
		gi, ok := s.groups[grp]
		if !ok {
			continue
		}
		if pos, found := gi.earliestHolderFor(now, lastPos); found {
			holders[grp] = pos
		}
	}
	return holders
}

func (s *jobState) groupHeldBefore(group string, pos msgstore.JobPosition, now time.Time) bool {
	if group == "" {
		return false
	}
	gi, ok := s.groups[group]
	if !ok {
		return false
	}
	return gi.heldBefore(now, pos)
}

func (s *jobState) pendingBacklog(now time.Time) (int64, time.Duration) {
	count := min(int64(len(s.pendingOrdered)), int64(dispatchjob.PendingBacklogCap+1))
	for _, j := range s.pendingOrdered {
		if j.ScheduledFor == nil || !j.ScheduledFor.After(now) {
			age := max(now.Sub(j.CreatedAt), 0)
			return count, age
		}
	}
	return count, 0
}

func (s *jobState) findByID(id string) *dispatchjob.DispatchJob {
	j, ok := s.jobs[id]
	if !ok {
		return nil
	}
	cp := cloneJob(j)
	return &cp
}

func (s *jobState) findByIDs(ids []string) []dispatchjob.DispatchJob {
	out := make([]dispatchjob.DispatchJob, 0, len(ids))
	for _, id := range ids {
		if j, ok := s.jobs[id]; ok {
			out = append(out, cloneJob(j))
		}
	}
	slices.SortFunc(out, func(a, b dispatchjob.DispatchJob) int {
		return strings.Compare(a.ID, b.ID)
	})
	return out
}

func (s *jobState) attemptsByJob(jobID string) []dispatchjob.Attempt {
	list := s.attempts[jobID]
	if len(list) == 0 {
		return []dispatchjob.Attempt{}
	}
	out := make([]dispatchjob.Attempt, len(list))
	for i := range list {
		out[i] = cloneAttempt(list[i])
	}
	return out
}
