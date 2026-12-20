package engine

import (
	"slices"
	"strings"
	"time"

	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/platform/event"
)

// dedupEntry tracks the newest stored event for a deduplication_id inside the
// rolling dedup window.
type dedupEntry struct {
	eventID   string
	createdAt time.Time
}

// eventState owns the engine's write-side events and rolling deduplication
// index. Accessed exclusively under the engine's single-writer / rwlock
// discipline.
type eventState struct {
	dedupWindow time.Duration
	byID        map[string]*event.Event
	lsnByID     map[string]uint64
	// byDedup holds the newest event of each checked deduplication id in its
	// scope, by event.DeduplicationKey.String().
	byDedup map[string]dedupEntry
	// ordered keeps events sorted ascending by (created_at, id) so ScanRange
	// can binary-search directly to [From, To] in O(log N + K).
	ordered []*event.Event
}

func newEventState(dedupWindow time.Duration) *eventState {
	if dedupWindow <= 0 {
		dedupWindow = msgstore.DefaultDedupWindow
	}
	return &eventState{
		dedupWindow: dedupWindow,
		byID:        make(map[string]*event.Event),
		lsnByID:     make(map[string]uint64),
		byDedup:     make(map[string]dedupEntry),
	}
}

func compareEvents(a, b *event.Event) int {
	if !a.CreatedAt.Equal(b.CreatedAt) {
		if a.CreatedAt.Before(b.CreatedAt) {
			return -1
		}
		return 1
	}
	return strings.Compare(a.ID, b.ID)
}

func cloneEvent(e *event.Event) event.Event {
	cp := *e
	if len(e.Data) > 0 {
		cp.Data = append([]byte(nil), e.Data...)
	}
	if e.Context != nil {
		cp.Context = append([]event.ContextEntry(nil), e.Context...)
	} else {
		cp.Context = []event.ContextEntry{}
	}
	if e.ClientID != nil {
		s := *e.ClientID
		cp.ClientID = &s
	}
	if e.MessageGroup != nil {
		s := *e.MessageGroup
		cp.MessageGroup = &s
	}
	if e.CorrelationID != nil {
		s := *e.CorrelationID
		cp.CorrelationID = &s
	}
	if e.CausationID != nil {
		s := *e.CausationID
		cp.CausationID = &s
	}
	if e.StoredData != nil {
		st := *e.StoredData
		if st.Data != nil {
			s := *st.Data
			st.Data = &s
		}
		if st.Ref != nil {
			s := *st.Ref
			st.Ref = &s
		}
		cp.StoredData = &st
	}
	return cp
}

// filterNew deduplicates incoming events against the rolling dedup window and
// within the batch itself (first occurrence wins), and drops an event whose
// (id, created_at) is already held (the same event sent again, with created_at
// from its TSID id: event.Repository.StampCreatedAt). Only a deduplication id
// that does not restate the event id is checked
// (event.Event.ValueDeduplicationID), in its scope (event.DeduplicationKey:
// the client and application), as event.Repository.Ingest does. Returns
// the normalized events to persist.
func (s *eventState) filterNew(events []event.Event, now time.Time) []event.Event {
	cutoff := now.Add(-s.dedupWindow)
	batchSeen := make(map[string]struct{}, len(events))
	kept := make([]event.Event, 0, len(events))

	for i := range events {
		e := cloneEvent(&events[i])
		if e.CreatedAt.IsZero() {
			e.CreatedAt = now
		} else {
			e.CreatedAt = normTime(e.CreatedAt)
		}
		if e.Time.IsZero() {
			e.Time = e.CreatedAt
		} else {
			e.Time = normTime(e.Time)
		}
		if e.SpecVersion == "" {
			e.SpecVersion = "1.0"
		}
		if len(e.Data) == 0 && e.StoredData == nil {
			e.Data = []byte("{}")
		}
		if e.DataSize == 0 && len(e.Data) > 0 {
			e.DataSize = len(e.Data)
		}
		if dk, checked := e.DeduplicationKey(); checked {
			key := dk.String()
			if _, dup := batchSeen[key]; dup {
				continue
			}
			if prev, exists := s.byDedup[key]; exists && !prev.createdAt.Before(cutoff) {
				continue
			}
			batchSeen[key] = struct{}{}
		}
		if existing, exists := s.byID[e.ID]; exists && existing.CreatedAt.Equal(e.CreatedAt) {
			continue
		}
		kept = append(kept, e)
	}
	return kept
}

// applyBatch inserts pre-validated events into the in-memory index (used both
// after WAL commit and during deterministic WAL replay).
func (s *eventState) applyBatch(events []event.Event, lsn uint64) {
	for i := range events {
		ev := cloneEvent(&events[i])
		if existing, exists := s.byID[ev.ID]; exists && existing.CreatedAt.Equal(ev.CreatedAt) {
			continue
		}
		ptr := &ev
		s.byID[ev.ID] = ptr
		s.lsnByID[ev.ID] = lsn
		if dk, checked := ev.DeduplicationKey(); checked {
			key := dk.String()
			prev, ok := s.byDedup[key]
			if !ok || !ev.CreatedAt.Before(prev.createdAt) {
				s.byDedup[key] = dedupEntry{eventID: ev.ID, createdAt: ev.CreatedAt}
			}
		}
		// Fast path: append when strictly >= last element (normal monotonic ingest).
		if n := len(s.ordered); n == 0 || compareEvents(s.ordered[n-1], ptr) <= 0 {
			s.ordered = append(s.ordered, ptr)
		} else {
			idx, _ := slices.BinarySearchFunc(s.ordered, ptr, compareEvents)
			s.ordered = slices.Insert(s.ordered, idx, ptr)
		}
	}
	msgstore.DedupEntriesGauge.Set(float64(len(s.byDedup)))
}

func (s *eventState) findByIDScoped(id string, accessibleClientIDs *[]string) *event.Event {
	ev, ok := s.byID[id]
	if !ok {
		return nil
	}
	if !eventVisibleToScope(ev, accessibleClientIDs) {
		return nil
	}
	cp := cloneEvent(ev)
	return &cp
}

// eventVisibleToScope matches rawScopeClause in internal/platform/event/repository.go:
// visible if client_id is in accessibleClientIDs OR (client_id IS NULL AND app != "platform").
func eventVisibleToScope(ev *event.Event, accessibleClientIDs *[]string) bool {
	if accessibleClientIDs == nil {
		return true
	}
	if ev.ClientID != nil {
		return slices.Contains(*accessibleClientIDs, *ev.ClientID)
	}
	app, _, _ := strings.Cut(ev.Type, ":")
	return app != "platform"
}

func (s *eventState) findByDedup(key event.DeduplicationKey, now time.Time) *event.Event {
	if key.ID == "" {
		return nil
	}
	entry, ok := s.byDedup[key.String()]
	if !ok {
		return nil
	}
	// Match event/repository.go: the deduplication window + 1h lookup slack.
	if entry.createdAt.Before(now.Add(-s.dedupWindow - time.Hour)) {
		return nil
	}
	ev, ok := s.byID[entry.eventID]
	if !ok {
		return nil
	}
	cp := cloneEvent(ev)
	return &cp
}

func (s *eventState) idsByDedup(keys []event.DeduplicationKey, now time.Time) map[event.DeduplicationKey]string {
	out := make(map[event.DeduplicationKey]string, len(keys))
	cutoff := now.Add(-s.dedupWindow - time.Hour)
	for _, k := range keys {
		if k.ID == "" {
			continue
		}
		if entry, ok := s.byDedup[k.String()]; ok && !entry.createdAt.Before(cutoff) {
			out[k] = entry.eventID
		}
	}
	return out
}

// scanRangeSnapshot collects matching cloned events in (created_at, id) order
// while the caller holds the read lock, so the user callback fn runs unlocked.
func (s *eventState) scanRangeSnapshot(filter msgstore.ScanFilter) []event.Event {
	start := 0
	if !filter.From.IsZero() {
		from := normTime(filter.From)
		start, _ = slices.BinarySearchFunc(s.ordered, from, func(e *event.Event, target time.Time) int {
			if e.CreatedAt.Before(target) {
				return -1
			}
			return 1
		})
	}
	var typeSet map[string]struct{}
	if len(filter.EventTypes) > 0 {
		typeSet = make(map[string]struct{}, len(filter.EventTypes))
		for _, t := range filter.EventTypes {
			typeSet[t] = struct{}{}
		}
	}
	to := normTime(filter.To)
	var out []event.Event
	for i := start; i < len(s.ordered); i++ {
		e := s.ordered[i]
		if !to.IsZero() && e.CreatedAt.After(to) {
			break
		}
		if filter.ClientID != nil {
			if e.ClientID == nil || *e.ClientID != *filter.ClientID {
				continue
			}
		}
		if typeSet != nil {
			if _, ok := typeSet[e.Type]; !ok {
				continue
			}
		}
		out = append(out, cloneEvent(e))
	}
	return out
}

// pruneExpiredDedup removes dedup entries older than dedupWindow + lookup slack.
func (s *eventState) pruneExpiredDedup(now time.Time) {
	cutoff := now.Add(-s.dedupWindow - time.Hour)
	for k, v := range s.byDedup {
		if v.createdAt.Before(cutoff) {
			delete(s.byDedup, k)
		}
	}
	msgstore.DedupEntriesGauge.Set(float64(len(s.byDedup)))
}

// evictExpired removes events strictly older than retentionDays whose committed
// LSN is <= maxEvictLSN (meaning all registered downstream cursors such as
// Projector and FanOut have already processed them).
func (s *eventState) evictExpired(now time.Time, retentionDays int, maxEvictLSN uint64) int {
	if retentionDays <= 0 || maxEvictLSN == 0 || len(s.ordered) == 0 {
		return 0
	}
	cutoff := normTime(now).Add(-time.Duration(retentionDays) * 24 * time.Hour)
	if !s.ordered[0].CreatedAt.Before(cutoff) {
		return 0
	}
	kept := s.ordered[:0]
	evicted := 0
	for _, ev := range s.ordered {
		if ev.CreatedAt.Before(cutoff) && s.lsnByID[ev.ID] <= maxEvictLSN {
			delete(s.byID, ev.ID)
			delete(s.lsnByID, ev.ID)
			if dk, checked := ev.DeduplicationKey(); checked {
				key := dk.String()
				if cur, ok := s.byDedup[key]; ok && cur.eventID == ev.ID {
					delete(s.byDedup, key)
				}
			}
			evicted++
			continue
		}
		kept = append(kept, ev)
	}
	clear(s.ordered[len(kept):])
	s.ordered = kept
	msgstore.DedupEntriesGauge.Set(float64(len(s.byDedup)))
	return evicted
}
