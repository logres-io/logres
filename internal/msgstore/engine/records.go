// Package engine implements the pure-Go deterministic storage engine for
// FlowCatalyst's messaging subsystem (docs/message-store-design.md).
//
// All mutations flow through a single-writer group-commit loop that validates
// state-machine guards, encodes compact binary WAL frames, commits one batch
// to WALBackend.AppendBatch, and applies the committed delta to memory.
package engine

import (
	"encoding/json"
	"fmt"
	"time"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/platform/shared/payloadstore"
)

// transitionOp identifies which DispatchStore mutation a FrameJobTransition
// record encodes so WAL replay is 100% deterministic (never calls time.Now()).
type transitionOp uint8

const (
	opMarkQueued transitionOp = iota + 1
	opClaimForDelivery
	opReclaimStale
	opComplete
	opFail
	opFailUndelivered
	opExpire
	opAwaitNotBefore
	opRetry
	opDefer
	opHold
	opRecoverStaleQueued
	opRecoverStaleProcessing
	opSettleAcked
	opSweepStranded
	opRequeue
	opRequeueInFlight
	opRedrive
	opOperatorCancel
	opOperatorComplete
)

// transitionRecord is the deterministic binary body of FrameJobTransition.
type transitionRecord struct {
	Op             transitionOp
	At             time.Time
	IDs            []string
	ScheduledFor   *time.Time
	LastError      *string
	DurationMillis int64
	Attempt        *dispatchjob.Attempt
	Intent         *msgstore.OperatorAuditIntent
	// RehydrateJob is populated only when opRedrive re-hydrates a previously
	// evicted COMPLETED job back into the live state machine.
	RehydrateJob *dispatchjob.DispatchJob
}

// editPayloadRecord is the deterministic binary body of FrameJobEdit.
type editPayloadRecord struct {
	ID     string
	At     time.Time
	Edit   msgstore.PayloadEdit
	Intent *msgstore.OperatorAuditIntent
}

func normTime(t time.Time) time.Time {
	if t.IsZero() {
		return time.Time{}
	}
	return t.UTC().Truncate(time.Microsecond)
}

func normTimePtr(p *time.Time) *time.Time {
	if p == nil || p.IsZero() {
		return nil
	}
	t := p.UTC().Truncate(time.Microsecond)
	return &t
}

// ── Event encoding ───────────────────────────────────────────────────────

func encodeEvent(w *msgstore.BinWriter, e *event.Event) {
	w.String(e.ID)
	w.String(e.SpecVersion)
	w.String(e.Type)
	w.String(e.Source)
	w.String(e.Subject)
	w.Time(e.Time)
	w.Bytes([]byte(e.Data))
	w.Uint32(uint32(len(e.Context)))
	for _, c := range e.Context {
		w.String(c.Key)
		w.String(c.Value)
	}
	w.String(e.DeduplicationID)
	w.StringPtr(e.ClientID)
	w.StringPtr(e.MessageGroup)
	w.StringPtr(e.CorrelationID)
	w.StringPtr(e.CausationID)
	w.Time(e.CreatedAt)
	encodeStoredPayload(w, e.StoredData)
	w.Int32(int32(e.DataSize))
	w.Bool(e.DataOffloaded)
	var aud *string
	if e.Audience != nil && *e.Audience != "" {
		aud = e.Audience
	}
	w.StringPtr(aud)
}

func decodeEvent(r *msgstore.BinReader) (event.Event, error) {
	return decodeEventVersioned(r, true)
}

func decodeEventV1(r *msgstore.BinReader) (event.Event, error) {
	return decodeEventVersioned(r, false)
}

func decodeEventVersioned(r *msgstore.BinReader, hasAudience bool) (event.Event, error) {
	var e event.Event
	e.ID = r.String()
	e.SpecVersion = r.String()
	e.Type = r.String()
	e.Source = r.String()
	e.Subject = r.String()
	e.Time = r.Time()
	if b := r.Bytes(); len(b) > 0 {
		e.Data = json.RawMessage(b)
	}
	ctxN := r.Uint32()
	e.Context = make([]event.ContextEntry, ctxN)
	for i := range ctxN {
		e.Context[i] = event.ContextEntry{Key: r.String(), Value: r.String()}
	}
	e.DeduplicationID = r.String()
	e.ClientID = r.StringPtr()
	e.MessageGroup = r.StringPtr()
	e.CorrelationID = r.StringPtr()
	e.CausationID = r.StringPtr()
	e.CreatedAt = r.Time()
	e.StoredData = decodeStoredPayload(r)
	e.DataSize = int(r.Int32())
	e.DataOffloaded = r.Bool()
	if hasAudience {
		if aud := r.StringPtr(); aud != nil && *aud != "" {
			e.Audience = aud
		}
	}
	return e, r.Err()
}

func encodeEventBatch(events []event.Event) []byte {
	var w msgstore.BinWriter
	w.Uint32(uint32(len(events)))
	for i := range events {
		encodeEvent(&w, &events[i])
	}
	return w.Buf
}

func decodeEventBatchWithFlags(b []byte, flags uint16) ([]event.Event, error) {
	hasAudience := flags&msgstore.FlagEventBatchV2 != 0
	r := msgstore.NewBinReader(b)
	n := r.Uint32()
	if r.Err() != nil {
		return nil, r.Err()
	}
	out := make([]event.Event, n)
	for i := range n {
		ev, err := decodeEventVersioned(r, hasAudience)
		if err != nil {
			return nil, err
		}
		out[i] = ev
	}
	return out, r.Err()
}

// ── Stored payload encoding ──────────────────────────────────────────────

func encodeStoredPayload(w *msgstore.BinWriter, st *payloadstore.Stored) {
	if st == nil {
		w.Bool(false)
		return
	}
	w.Bool(true)
	w.String(st.ID)
	w.StringPtr(st.Data)
	w.StringPtr(st.Ref)
	w.Int32(int32(st.Size))
}

func decodeStoredPayload(r *msgstore.BinReader) *payloadstore.Stored {
	if !r.Bool() {
		return nil
	}
	return &payloadstore.Stored{
		ID:   r.String(),
		Data: r.StringPtr(),
		Ref:  r.StringPtr(),
		Size: int(r.Int32()),
	}
}

// ── Job encoding ─────────────────────────────────────────────────────────

func encodeJob(w *msgstore.BinWriter, j *dispatchjob.DispatchJob) {
	w.String(j.ID)
	w.StringPtr(j.ExternalID)
	w.String(string(j.Kind))
	w.String(j.Code)
	w.StringPtr(j.Source)
	w.StringPtr(j.Subject)
	w.String(j.TargetURL)
	w.String(string(j.Protocol))
	w.StringPtr(j.Payload)
	w.String(j.PayloadContentType)
	w.Bool(j.DataOnly)
	w.StringPtr(j.EventID)
	w.StringPtr(j.CorrelationID)
	w.StringPtr(j.ClientID)
	w.StringPtr(j.SubscriptionID)
	w.StringPtr(j.ServiceAccountID)
	w.StringPtr(j.DispatchPoolID)
	w.StringPtr(j.MessageGroup)
	w.String(string(j.Mode))
	w.Int32(j.Sequence)
	w.Uint32(j.TimeoutSeconds)
	w.StringPtr(j.SchemaID)
	w.Uint32(j.MaxRetries)
	w.String(string(j.RetryStrategy))
	w.String(string(j.Status))
	w.Int32(j.AttemptCount)
	w.StringPtr(j.LastError)
	w.Uint32(uint32(len(j.Metadata)))
	for _, m := range j.Metadata {
		w.String(m.Key)
		w.String(m.Value)
	}
	w.StringPtr(j.IdempotencyKey)
	w.StringPtr(j.Queue)
	w.StringPtr(j.Descriptor)
	w.StringPtr(j.ConnectionID)
	w.Time(j.CreatedAt)
	w.Time(j.UpdatedAt)
	w.TimePtr(j.ScheduledFor)
	w.TimePtr(j.ExpiresAt)
	w.TimePtr(j.NotBefore)
	w.TimePtr(j.LastAttemptAt)
	w.TimePtr(j.CompletedAt)
	w.Int64Ptr(j.DurationMillis)
	encodeStoredPayload(w, j.StoredPayload)
}

func decodeJob(r *msgstore.BinReader) (dispatchjob.DispatchJob, error) {
	var j dispatchjob.DispatchJob
	j.ID = r.String()
	j.ExternalID = r.StringPtr()
	j.Kind = dispatchjob.Kind(r.String())
	j.Code = r.String()
	j.Source = r.StringPtr()
	j.Subject = r.StringPtr()
	j.TargetURL = r.String()
	j.Protocol = dispatchjob.Protocol(r.String())
	j.Payload = r.StringPtr()
	j.PayloadContentType = r.String()
	j.DataOnly = r.Bool()
	j.EventID = r.StringPtr()
	j.CorrelationID = r.StringPtr()
	j.ClientID = r.StringPtr()
	j.SubscriptionID = r.StringPtr()
	j.ServiceAccountID = r.StringPtr()
	j.DispatchPoolID = r.StringPtr()
	j.MessageGroup = r.StringPtr()
	j.Mode = common.DispatchMode(r.String())
	j.Sequence = r.Int32()
	j.TimeoutSeconds = r.Uint32()
	j.SchemaID = r.StringPtr()
	j.MaxRetries = r.Uint32()
	j.RetryStrategy = dispatchjob.RetryStrategy(r.String())
	j.Status = common.DispatchStatus(r.String())
	j.AttemptCount = r.Int32()
	j.LastError = r.StringPtr()
	metaN := r.Uint32()
	if metaN > 0 {
		j.Metadata = make([]dispatchjob.Metadata, metaN)
		for i := range metaN {
			j.Metadata[i] = dispatchjob.Metadata{Key: r.String(), Value: r.String()}
		}
	}
	j.IdempotencyKey = r.StringPtr()
	j.Queue = r.StringPtr()
	j.Descriptor = r.StringPtr()
	j.ConnectionID = r.StringPtr()
	j.CreatedAt = r.Time()
	j.UpdatedAt = r.Time()
	j.ScheduledFor = r.TimePtr()
	j.ExpiresAt = r.TimePtr()
	j.NotBefore = r.TimePtr()
	j.LastAttemptAt = r.TimePtr()
	j.CompletedAt = r.TimePtr()
	j.DurationMillis = r.Int64Ptr()
	j.StoredPayload = decodeStoredPayload(r)
	return j, r.Err()
}

func encodeJobCreateBatch(jobs []dispatchjob.DispatchJob) []byte {
	var w msgstore.BinWriter
	w.Uint32(uint32(len(jobs)))
	for i := range jobs {
		encodeJob(&w, &jobs[i])
	}
	return w.Buf
}

func decodeJobCreateBatch(b []byte) ([]dispatchjob.DispatchJob, error) {
	r := msgstore.NewBinReader(b)
	n := r.Uint32()
	if r.Err() != nil {
		return nil, r.Err()
	}
	out := make([]dispatchjob.DispatchJob, n)
	for i := range n {
		j, err := decodeJob(r)
		if err != nil {
			return nil, err
		}
		out[i] = j
	}
	return out, r.Err()
}

// ── Attempt & AuditIntent encoding ───────────────────────────────────────

func encodeAttempt(w *msgstore.BinWriter, a *dispatchjob.Attempt) {
	if a == nil {
		w.Bool(false)
		return
	}
	w.Bool(true)
	w.Int32(a.AttemptNumber)
	w.Time(a.AttemptedAt)
	w.TimePtr(a.CompletedAt)
	w.Int64Ptr(a.DurationMillis)
	w.IntPtr(a.ResponseCode)
	w.StringPtr(a.ResponseBody)
	w.Bool(a.Success)
	w.StringPtr(a.ErrorMessage)
	if a.ErrorType == nil {
		w.Bool(false)
	} else {
		w.Bool(true)
		w.String(string(*a.ErrorType))
	}
	if a.Request == nil {
		w.Bool(false)
	} else {
		w.Bool(true)
		raw, _ := json.Marshal(a.Request)
		w.Bytes(raw)
	}
}

func decodeAttempt(r *msgstore.BinReader) *dispatchjob.Attempt {
	if !r.Bool() {
		return nil
	}
	a := &dispatchjob.Attempt{
		AttemptNumber:  r.Int32(),
		AttemptedAt:    r.Time(),
		CompletedAt:    r.TimePtr(),
		DurationMillis: r.Int64Ptr(),
		ResponseCode:   r.IntPtr(),
		ResponseBody:   r.StringPtr(),
		Success:        r.Bool(),
		ErrorMessage:   r.StringPtr(),
	}
	if r.Bool() {
		et := dispatchjob.ErrorType(r.String())
		a.ErrorType = &et
	}
	if r.Bool() {
		if raw := r.Bytes(); len(raw) > 0 {
			var req dispatchjob.RequestSummary
			if err := json.Unmarshal(raw, &req); err == nil {
				a.Request = &req
			}
		}
	}
	return a
}

func encodeAuditIntent(w *msgstore.BinWriter, in *msgstore.OperatorAuditIntent) {
	if in == nil {
		w.Bool(false)
		return
	}
	w.Bool(true)
	w.String(in.AuditID)
	w.String(in.EntityID)
	w.String(in.JobID)
	w.String(in.EventID)
	w.String(in.EventType)
	w.String(in.Operation)
	w.String(in.PrincipalID)
	w.StringPtr(in.ClientID)
	w.String(in.ExecutionID)
	w.String(in.CorrelationID)
	w.String(in.CausationID)
	w.Bytes(in.PayloadJSON)
	w.Time(in.OccurredAt)
}

func decodeAuditIntent(r *msgstore.BinReader) *msgstore.OperatorAuditIntent {
	if !r.Bool() {
		return nil
	}
	return &msgstore.OperatorAuditIntent{
		AuditID:       r.String(),
		EntityID:      r.String(),
		JobID:         r.String(),
		EventID:       r.String(),
		EventType:     r.String(),
		Operation:     r.String(),
		PrincipalID:   r.String(),
		ClientID:      r.StringPtr(),
		ExecutionID:   r.String(),
		CorrelationID: r.String(),
		CausationID:   r.String(),
		PayloadJSON:   r.Bytes(),
		OccurredAt:    r.Time(),
	}
}

func encodeTransitionRecord(rec *transitionRecord) []byte {
	var w msgstore.BinWriter
	w.Uint8(uint8(rec.Op))
	w.Time(rec.At)
	w.Uint32(uint32(len(rec.IDs)))
	for _, id := range rec.IDs {
		w.String(id)
	}
	w.TimePtr(rec.ScheduledFor)
	w.StringPtr(rec.LastError)
	w.Int64(rec.DurationMillis)
	encodeAttempt(&w, rec.Attempt)
	encodeAuditIntent(&w, rec.Intent)
	if rec.RehydrateJob == nil {
		w.Bool(false)
	} else {
		w.Bool(true)
		encodeJob(&w, rec.RehydrateJob)
	}
	return w.Buf
}

func decodeTransitionRecord(b []byte) (transitionRecord, error) {
	r := msgstore.NewBinReader(b)
	rec := transitionRecord{
		Op: transitionOp(r.Uint8()),
		At: r.Time(),
	}
	n := r.Uint32()
	rec.IDs = make([]string, n)
	for i := range n {
		rec.IDs[i] = r.String()
	}
	rec.ScheduledFor = r.TimePtr()
	rec.LastError = r.StringPtr()
	rec.DurationMillis = r.Int64()
	rec.Attempt = decodeAttempt(r)
	rec.Intent = decodeAuditIntent(r)
	if r.Bool() {
		j, err := decodeJob(r)
		if err != nil {
			return rec, err
		}
		rec.RehydrateJob = &j
	}
	if err := r.Err(); err != nil {
		return rec, fmt.Errorf("engine: decode transition: %w", err)
	}
	return rec, nil
}

func encodeEditPayloadRecord(rec *editPayloadRecord) []byte {
	var w msgstore.BinWriter
	w.String(rec.ID)
	w.Time(rec.At)
	if rec.Edit.Row == nil {
		w.Bool(false)
		w.String(rec.Edit.Inline)
	} else {
		w.Bool(true)
		w.String(rec.Edit.Row.ID)
		w.Time(rec.Edit.Row.CreatedAt)
		w.Bytes(rec.Edit.Row.Data)
		if rec.Edit.Row.Ref != nil {
			s := rec.Edit.Row.Ref.String()
			w.StringPtr(&s)
		} else {
			w.StringPtr(nil)
		}
		w.Int32(int32(rec.Edit.Row.Size))
	}
	w.StringPtr(rec.Edit.ContentType)
	encodeAuditIntent(&w, rec.Intent)
	return w.Buf
}

func decodeEditPayloadRecord(b []byte) (editPayloadRecord, error) {
	r := msgstore.NewBinReader(b)
	rec := editPayloadRecord{
		ID: r.String(),
		At: r.Time(),
	}
	if r.Bool() {
		row := &payloadstore.Row{
			ID:        r.String(),
			CreatedAt: r.Time(),
			Data:      r.Bytes(),
		}
		if refStr := r.StringPtr(); refStr != nil {
			ref, err := payloadstore.ParseRef(*refStr)
			if err != nil {
				return rec, fmt.Errorf("engine: decode edit payload ref: %w", err)
			}
			row.Ref = &ref
		}
		row.Size = int(r.Int32())
		rec.Edit.Row = row
	} else {
		rec.Edit.Inline = r.String()
	}
	rec.Edit.ContentType = r.StringPtr()
	rec.Intent = decodeAuditIntent(r)
	if err := r.Err(); err != nil {
		return rec, fmt.Errorf("engine: decode edit payload: %w", err)
	}
	return rec, nil
}
