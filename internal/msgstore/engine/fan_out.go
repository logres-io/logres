package engine

import (
	"context"
	"crypto/sha256"
	"encoding/binary"
	"encoding/json"
	"errors"
	"fmt"
	"log/slog"
	"sync"
	"sync/atomic"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/platform/platformevents"
	"github.com/logres-io/logres/internal/tsid"
)

const (
	defaultFanOutCursorName      = "fanout"
	defaultFanOutSubscriptionTTL = 5 * time.Second
	fanOutMaxBufferedEvents      = 16384
	tsidEpochMillis              = 1577836800000 // 2020-01-01T00:00:00Z
)

// CombineObservers returns a single CommitObserver that invokes each non-nil
// observer in order.
func CombineObservers(obs ...CommitObserver) CommitObserver {
	active := make([]CommitObserver, 0, len(obs))
	for _, o := range obs {
		if o != nil {
			active = append(active, o)
		}
	}
	if len(active) == 0 {
		return nil
	}
	if len(active) == 1 {
		return active[0]
	}
	return func(batch msgstore.ProjectionBatch) {
		for _, o := range active {
			o(batch)
		}
	}
}

// FanOutConfig tunes the in-process engine event fan-out loop.
type FanOutConfig struct {
	SubscriptionTTL time.Duration
	CursorName      string
}

type fanOutBatch struct {
	lsn    uint64
	events []event.Event
}

// FanOut matches events committed to an Engine against active/paused
// subscriptions in PostgreSQL and inserts the resulting dispatch jobs directly
// into the Engine's DispatchStore (zero Postgres msg_events polling).
//
// Crash safety: FanOut tracks its high-water WAL LSN in msg_store_cursors
// (name='fanout'), replays any unfanned WAL frames on startup, and derives a
// deterministic 13-char TSID per (event_id, subscription_id) so replaying a
// batch after a crash between CreateFanOut and cursor commit is idempotent.
type FanOut struct {
	eng             *Engine
	pool            *pgxpool.Pool
	subscriptionTTL time.Duration
	cursorName      string
	// Signalled non-blockingly by Observer; never closed.
	wakeCh       chan struct{}
	committedLSN atomic.Uint64
	fannedLSN    atomic.Uint64
	caughtUp     atomic.Bool

	mu            sync.Mutex
	pending       []fanOutBatch
	pendingEvents int
	overflowed    bool
	lastEventLSN  uint64
	tailCleanLSN  uint64

	cacheMu       sync.Mutex
	subs          []fanOutSub
	lastCacheLoad time.Time
}

type fanOutSub struct {
	ID                string
	ClientID          *string
	ApplicationCode   *string
	Target            string
	Mode              common.DispatchMode
	DataOnly          bool
	DispatchPoolID    *string
	ServiceAccountID  *string
	MaxRetries        int32
	TimeoutSeconds    int32
	Sequence          int32
	Queue             *string
	DelaySeconds      int32
	MaxAgeSeconds     int32
	EventTypePatterns []string
}

// NewFanOut constructs an in-process FanOut loop for eng backed by pool's
// msg_subscriptions / msg_store_cursors tables.
func NewFanOut(eng *Engine, pool *pgxpool.Pool, cfg FanOutConfig) *FanOut {
	ttl := cfg.SubscriptionTTL
	if ttl <= 0 {
		ttl = defaultFanOutSubscriptionTTL
	}
	cursor := cfg.CursorName
	if cursor == "" {
		cursor = defaultFanOutCursorName
	}
	f := &FanOut{
		eng:             eng,
		pool:            pool,
		subscriptionTTL: ttl,
		cursorName:      cursor,
		wakeCh:          make(chan struct{}, 1),
	}
	if eng != nil {
		eng.RegisterRetentionFloor(f.FannedLSN)
	}
	return f
}

// Observer returns a non-blocking CommitObserver that records newly committed
// event batches and signals FanOut.Run without ever blocking Engine.runLoop.
func (f *FanOut) Observer() CommitObserver {
	return func(batch msgstore.ProjectionBatch) {
		advanceAtomicMax(&f.committedLSN, batch.LSN)

		f.mu.Lock()
		if len(batch.Events) == 0 {
			if batch.LSN > f.tailCleanLSN {
				f.tailCleanLSN = batch.LSN
			}
			if f.caughtUp.Load() && len(f.pending) == 0 && !f.overflowed {
				advanceAtomicMax(&f.fannedLSN, batch.LSN)
			}
			f.mu.Unlock()
			return
		}
		if batch.LSN > f.lastEventLSN {
			f.lastEventLSN = batch.LSN
		}
		if f.overflowed || f.pendingEvents+len(batch.Events) > fanOutMaxBufferedEvents {
			f.overflowed = true
			f.pending = nil
			f.pendingEvents = 0
		} else {
			cp := make([]event.Event, len(batch.Events))
			copy(cp, batch.Events)
			f.pending = append(f.pending, fanOutBatch{lsn: batch.LSN, events: cp})
			f.pendingEvents += len(cp)
		}
		f.mu.Unlock()

		f.signalWake()
	}
}

func (f *FanOut) signalWake() {
	select {
	case f.wakeCh <- struct{}{}:
	default:
	}
}

// FannedLSN returns the latest WAL LSN acknowledged by FanOut.
func (f *FanOut) FannedLSN() uint64 {
	return f.fannedLSN.Load()
}

// CatchUp replays any WAL FrameEventBatch records strictly after the saved
// fanout cursor before live tailing begins.
func (f *FanOut) CatchUp(ctx context.Context) error {
	lastLSN, err := f.loadCursor(ctx)
	if err != nil {
		return err
	}
	advanceAtomicMax(&f.fannedLSN, lastLSN)
	if err := f.replayFrom(ctx, f.fannedLSN.Load()); err != nil {
		return err
	}
	f.caughtUp.Store(true)
	return nil
}

func (f *FanOut) replayFrom(ctx context.Context, afterLSN uint64) error {
	var (
		pending    []event.Event
		maxEvLSN   uint64
		visitedLSN = afterLSN
	)
	flush := func() error {
		if len(pending) == 0 {
			return nil
		}
		if err := f.processBatch(ctx, maxEvLSN, pending); err != nil {
			return err
		}
		pending = pending[:0]
		return nil
	}

	err := f.eng.wal.Replay(ctx, afterLSN, func(lsn uint64, frame msgstore.Frame) error {
		if lsn > visitedLSN {
			visitedLSN = lsn
		}
		if frame.Type != msgstore.FrameEventBatch {
			return nil
		}
		evts, derr := decodeEventBatchWithFlags(frame.Body, frame.Flags)
		if derr != nil {
			return derr
		}
		if lsn > maxEvLSN {
			maxEvLSN = lsn
		}
		pending = append(pending, evts...)
		if len(pending) >= 500 {
			return flush()
		}
		return nil
	})
	if err != nil {
		return err
	}
	if err := flush(); err != nil {
		return err
	}
	advanceAtomicMax(&f.fannedLSN, visitedLSN)

	f.mu.Lock()
	fanned := f.fannedLSN.Load()
	if len(f.pending) > 0 {
		kept := f.pending[:0]
		keptEvents := 0
		for _, b := range f.pending {
			if b.lsn > fanned {
				kept = append(kept, b)
				keptEvents += len(b.events)
			}
		}
		clear(f.pending[len(kept):])
		f.pending = kept
		f.pendingEvents = keptEvents
	}
	needMore := false
	if f.overflowed {
		if f.committedLSN.Load() <= fanned {
			f.overflowed = false
		} else {
			needMore = true
		}
	}
	if len(f.pending) > 0 {
		needMore = true
	}
	f.mu.Unlock()

	if needMore {
		f.signalWake()
	}
	return nil
}

// Run catches up from the WAL and then fans out live committed event batches
// until ctx is cancelled.
func (f *FanOut) Run(ctx context.Context) {
	backoff := 250 * time.Millisecond
	for ctx.Err() == nil {
		if err := f.CatchUp(ctx); err != nil {
			if ctx.Err() != nil {
				return
			}
			slog.Warn("msgstore fanout catch-up failed; retrying", "err", err, "backoff", backoff)
			timer := time.NewTimer(backoff)
			select {
			case <-ctx.Done(): // shutdown
				timer.Stop()
				return
			case <-timer.C: // retry backoff elapsed
			}
			backoff = min(backoff*2, 5*time.Second)
			continue
		}
		break
	}

	for {
		select {
		case <-ctx.Done(): // shutdown
			return
		case <-f.wakeCh: // new committed events or overflow replay pending
			f.drainLive(ctx)
		}
	}
}

func (f *FanOut) drainLive(ctx context.Context) {
	for ctx.Err() == nil {
		f.mu.Lock()
		if f.overflowed {
			f.mu.Unlock()
			if err := f.replayFrom(ctx, f.fannedLSN.Load()); err != nil {
				if ctx.Err() != nil {
					return
				}
				slog.Warn("msgstore fanout overflow replay failed; retrying", "err", err)
				timer := time.NewTimer(500 * time.Millisecond)
				select {
				case <-ctx.Done(): // shutdown
					timer.Stop()
					return
				case <-timer.C: // retry backoff elapsed
				}
			}
			continue
		}
		if len(f.pending) == 0 {
			f.mu.Unlock()
			return
		}
		var (
			maxLSN  uint64
			merged  []event.Event
			taken   int
			evTaken int
		)
		for taken < len(f.pending) && (len(merged) == 0 || len(merged)+len(f.pending[taken].events) <= 1000) {
			b := f.pending[taken]
			if b.lsn > maxLSN {
				maxLSN = b.lsn
			}
			merged = append(merged, b.events...)
			evTaken += len(b.events)
			taken++
		}
		rem := copy(f.pending, f.pending[taken:])
		clear(f.pending[rem:])
		f.pending = f.pending[:rem]
		f.pendingEvents = max(f.pendingEvents-evTaken, 0)
		f.mu.Unlock()

		if maxLSN <= f.fannedLSN.Load() {
			continue
		}
		for ctx.Err() == nil {
			if err := f.processBatch(ctx, maxLSN, merged); err != nil {
				if ctx.Err() != nil {
					return
				}
				slog.Warn("msgstore fanout batch failed; retrying", "lsn", maxLSN, "events", len(merged), "err", err)
				timer := time.NewTimer(500 * time.Millisecond)
				select {
				case <-ctx.Done(): // shutdown
					timer.Stop()
					return
				case <-timer.C: // retry backoff elapsed
				}
				continue
			}
			f.mu.Lock()
			if len(f.pending) == 0 && !f.overflowed && f.lastEventLSN <= maxLSN && f.tailCleanLSN > maxLSN {
				advanceAtomicMax(&f.fannedLSN, f.tailCleanLSN)
			}
			f.mu.Unlock()
			break
		}
	}
}

func (f *FanOut) processBatch(ctx context.Context, lsn uint64, events []event.Event) error {
	subs, err := f.subscriptions(ctx)
	if err != nil {
		return fmt.Errorf("msgstore fanout: load subscriptions: %w", err)
	}
	if len(subs) > 0 {
		jobs := buildFanOutJobs(events, subs)
		if len(jobs) > 0 {
			if _, err := f.eng.Store().Jobs.CreateFanOut(ctx, jobs); err != nil {
				return fmt.Errorf("msgstore fanout: create jobs: %w", err)
			}
		}
	}
	if err := f.saveCursor(ctx, lsn); err != nil {
		return err
	}
	advanceAtomicMax(&f.fannedLSN, lsn)
	return nil
}

func (f *FanOut) loadCursor(ctx context.Context) (uint64, error) {
	var lsn int64
	err := f.pool.QueryRow(ctx,
		`SELECT projected_lsn FROM msg_store_cursors WHERE name = $1`, f.cursorName).Scan(&lsn)
	if errors.Is(err, pgx.ErrNoRows) {
		return 0, nil
	}
	if err != nil {
		return 0, fmt.Errorf("msgstore fanout: load cursor: %w", err)
	}
	if lsn < 0 {
		return 0, nil
	}
	return uint64(lsn), nil
}

func (f *FanOut) saveCursor(ctx context.Context, lsn uint64) error {
	if lsn == 0 {
		return nil
	}
	_, err := f.pool.Exec(ctx,
		`INSERT INTO msg_store_cursors (name, projected_lsn, updated_at)
		 VALUES ($1, $2, NOW())
		 ON CONFLICT (name) DO UPDATE
		 SET projected_lsn = GREATEST(msg_store_cursors.projected_lsn, EXCLUDED.projected_lsn),
		     updated_at = NOW()`,
		f.cursorName, int64(lsn)) //nolint:gosec // LSN fits comfortably in signed int64
	if err != nil {
		return fmt.Errorf("msgstore fanout: save cursor: %w", err)
	}
	return nil
}

func (f *FanOut) subscriptions(ctx context.Context) ([]fanOutSub, error) {
	f.cacheMu.Lock()
	defer f.cacheMu.Unlock()
	if !f.lastCacheLoad.IsZero() && time.Since(f.lastCacheLoad) < f.subscriptionTTL {
		return f.subs, nil
	}
	subs, err := loadFanOutSubscriptions(ctx, f.pool)
	if err != nil {
		if !f.lastCacheLoad.IsZero() {
			return f.subs, nil
		}
		return nil, err
	}
	f.subs = subs
	f.lastCacheLoad = time.Now()
	return f.subs, nil
}

func loadFanOutSubscriptions(ctx context.Context, pool *pgxpool.Pool) ([]fanOutSub, error) {
	rows, err := pool.Query(ctx,
		`SELECT s.id, s.client_id, s.application_code, s.target, s.mode, s.data_only,
		        s.dispatch_pool_id, s.service_account_id, s.max_retries,
		        s.timeout_seconds, s.sequence, s.queue,
		        s.delay_seconds, s.max_age_seconds, e.event_type_code
		   FROM msg_subscriptions s
		   LEFT JOIN msg_subscription_event_types e ON e.subscription_id = s.id
		   LEFT JOIN msg_connections c ON c.id = s.connection_id
		  WHERE s.status IN ('ACTIVE', 'PAUSED')
		    AND (c.status IS NULL OR c.status <> 'DISABLED')
		  ORDER BY s.id`)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	byID := map[string]*fanOutSub{}
	var order []string
	for rows.Next() {
		var (
			id, target, mode                                       string
			clientID, appCode, dispatchPoolID, saID, queue, etCode *string
			dataOnly                                               bool
			maxRetries, timeoutSeconds, sequence                   int32
			delaySeconds, maxAgeSeconds                            int32
		)
		if err := rows.Scan(&id, &clientID, &appCode, &target, &mode, &dataOnly,
			&dispatchPoolID, &saID, &maxRetries, &timeoutSeconds,
			&sequence, &queue, &delaySeconds, &maxAgeSeconds, &etCode); err != nil {
			return nil, err
		}
		entry, ok := byID[id]
		if !ok {
			entry = &fanOutSub{
				ID:               id,
				ClientID:         clientID,
				ApplicationCode:  appCode,
				Target:           target,
				Mode:             common.ParseDispatchMode(mode),
				DataOnly:         dataOnly,
				DispatchPoolID:   dispatchPoolID,
				ServiceAccountID: saID,
				MaxRetries:       maxRetries,
				TimeoutSeconds:   timeoutSeconds,
				Sequence:         sequence,
				Queue:            queue,
				DelaySeconds:     delaySeconds,
				MaxAgeSeconds:    maxAgeSeconds,
			}
			byID[id] = entry
			order = append(order, id)
		}
		if etCode != nil {
			entry.EventTypePatterns = append(entry.EventTypePatterns, *etCode)
		}
	}
	if err := rows.Err(); err != nil {
		return nil, err
	}
	out := make([]fanOutSub, 0, len(order))
	for _, id := range order {
		out = append(out, *byID[id])
	}
	return out, nil
}

func (s *fanOutSub) matchesEventType(code string) bool {
	for _, p := range s.EventTypePatterns {
		if common.MatchEventTypePattern(p, code) {
			return true
		}
	}
	return false
}

func (s *fanOutSub) matchesClient(eventClient *string) bool {
	if s.ClientID == nil {
		return true
	}
	if eventClient == nil {
		return false
	}
	return *s.ClientID == *eventClient
}

func (s *fanOutSub) matchesAudience(audience *string) bool {
	if audience == nil || *audience == "" {
		return true
	}
	return s.ApplicationCode != nil && *s.ApplicationCode == *audience
}

func buildFanOutJobs(events []event.Event, subs []fanOutSub) []dispatchjob.FanOutJob {
	var jobs []dispatchjob.FanOutJob
	for i := range events {
		e := &events[i]
		var subj *string
		if e.Subject != "" {
			s := e.Subject
			subj = &s
		}
		var ctxJSON json.RawMessage
		if len(e.Context) > 0 {
			if b, err := json.Marshal(e.Context); err == nil {
				ctxJSON = b
			}
		}
		var payloadID *string
		if e.StoredData != nil && e.StoredData.ID != "" {
			pid := e.StoredData.ID
			payloadID = &pid
		}
		payload := "null"
		if len(e.Data) > 0 {
			payload = string(e.Data)
		} else if e.StoredData != nil && e.StoredData.Data != nil {
			payload = *e.StoredData.Data
		}
		if payloadID != nil && e.DataOffloaded {
			payload = ""
		}

		var audience *string
		if e.Audience != nil && *e.Audience != "" {
			audience = e.Audience
		}

		for j := range subs {
			s := &subs[j]
			if !s.matchesEventType(e.Type) {
				continue
			}
			if !s.matchesClient(e.ClientID) {
				continue
			}
			if !s.matchesAudience(audience) {
				continue
			}
			if !platformevents.ApplicationMayReceive(s.ApplicationCode, e.Type, audience) {
				continue
			}
			jobs = append(jobs, dispatchjob.FanOutJob{
				ID:             fanOutJobID(e.ID, s.ID, e.CreatedAt),
				Code:           e.Type,
				Source:         e.Source,
				Subject:        subj,
				EventID:        e.ID,
				CorrelationID:  e.CorrelationID,
				TargetURL:      s.Target,
				Payload:        payload,
				PayloadID:      payloadID,
				DataOnly:       s.DataOnly,
				ServiceAcctID:  s.ServiceAccountID,
				ClientID:       e.ClientID,
				SubscriptionID: s.ID,
				Mode:           fanOutModeStr(s.Mode),
				DispatchPoolID: s.DispatchPoolID,
				MessageGroup:   dispatchjob.SubscriptionMessageGroup(s.ID, e.MessageGroup),
				Sequence:       s.Sequence,
				TimeoutSeconds: s.TimeoutSeconds,
				MaxRetries:     s.MaxRetries,
				IdempotencyKey: fmt.Sprintf("%s:%s", e.ID, s.ID),
				CreatedAt:      e.CreatedAt,
				Queue:          s.Queue,
				Metadata:       ctxJSON,
				NotBefore:      fanOutOffsetFrom(e.CreatedAt, s.DelaySeconds),
				ExpiresAt:      fanOutOffsetFrom(e.CreatedAt, s.MaxAgeSeconds),
			})
		}
	}
	return jobs
}

// fanOutJobID derives a deterministic 13-char Crockford Base32 TSID from
// (eventID, subID, createdAt) so replaying an event batch after a crash is
// idempotent against CreateFanOut's primary-key dedup.
func fanOutJobID(eventID, subID string, createdAt time.Time) string {
	var top int64
	if evLong, ok := tsid.ToLong(eventID); ok {
		top = evLong & ^int64((1<<22)-1)
	} else {
		ms := max(createdAt.UTC().UnixMilli()-tsidEpochMillis, 0)
		top = (ms << 22) & 0x7fff_ffff_ffc0_0000
	}
	sum := sha256.Sum256([]byte(eventID + ":" + subID))
	low := int64(binary.BigEndian.Uint32(sum[:4]) & ((1 << 22) - 1))
	return tsid.FromLong((top | low) & 0x7fff_ffff_ffff_ffff)
}

func fanOutOffsetFrom(t time.Time, seconds int32) *time.Time {
	if seconds <= 0 {
		return nil
	}
	at := t.Add(time.Duration(seconds) * time.Second)
	return &at
}

func fanOutModeStr(m common.DispatchMode) string {
	switch m {
	case common.DispatchImmediate:
		return "IMMEDIATE"
	case common.DispatchBlockOnError:
		return "BLOCK_ON_ERROR"
	case common.DispatchNextOnError:
		return "NEXT_ON_ERROR"
	default:
		return string(common.DefaultDispatchMode)
	}
}
