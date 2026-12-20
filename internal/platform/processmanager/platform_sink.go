package processmanager

import (
	"context"
	"encoding/json"
	"errors"
	"fmt"
	"strings"
	"time"

	"github.com/jackc/pgx/v5"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/functions/abi"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/tsid"
)

// SyncProcessCatalogTx upserts the Process Manager's deterministic Mermaid diagram
// into msg_processes (source='CODE', diagram_type='mermaid') so it is immediately
// visible in the Platform Console Processes catalog.
func SyncProcessCatalogTx(ctx context.Context, tx pgx.Tx, mgr Manager, ver Version) error {
	app, sub, procName, err := ValidateThreeSegmentCode(mgr.Code)
	if err != nil {
		return err
	}
	tags := []string{"process-manager", "executor:" + strings.ToLower(string(mgr.ExecutorKind))}
	if mgr.ScenarioCode != nil && *mgr.ScenarioCode != "" {
		tags = append(tags, "scenario:"+*mgr.ScenarioCode)
	}
	now := time.Now().UTC()
	id := tsid.Generate(tsid.Process)
	_, err = tx.Exec(ctx, `
		INSERT INTO msg_processes (
			id, code, name, description, status, source,
			application, subdomain, process_name, body, diagram_type, tags,
			created_at, updated_at
		) VALUES ($1,$2,$3,$4,'CURRENT','CODE',$5,$6,$7,$8,'mermaid',$9,$10,$10)
		ON CONFLICT (code) DO UPDATE SET
			name = EXCLUDED.name,
			description = EXCLUDED.description,
			body = EXCLUDED.body,
			diagram_type = EXCLUDED.diagram_type,
			tags = EXCLUDED.tags,
			updated_at = EXCLUDED.updated_at
		WHERE msg_processes.source IN ('CODE', 'API')`,
		id, mgr.Code, mgr.Name, mgr.Description,
		app, sub, procName, ver.Mermaid, tags, now,
	)
	return err
}

// ReconcileFunctionProcessManagersTx registers or updates all Process Managers declared
// in a Function version's describe document when that version is promoted to live,
// and syncs their Mermaid diagrams into msg_processes in the same transaction.
func (r *Repository) ReconcileFunctionProcessManagersTx(
	ctx context.Context,
	tx pgx.Tx,
	fnID, fnAddress, appID, appCode, appType string,
	clientIDs []string,
	fnVersion int,
	entries []abi.ProcessManagerDescribe,
) (int, error) {
	if len(entries) == 0 {
		return 0, nil
	}
	count := 0
	fv := fnVersion
	for _, entry := range entries {
		var g Graph
		if err := json.Unmarshal(entry.Graph, &g); err != nil {
			return count, fmt.Errorf("decode processManager graph for %s: %w", entry.EndpointPath, err)
		}
		g.Normalize()
		if err := g.Validate(); err != nil {
			return count, err
		}
		avail := g.Availability
		scopedIDs := clientIDs
		if avail == AvailabilityGlobal {
			scopedIDs = []string{}
		}
		fid := fnID
		faddr := fnAddress
		ep := entry.EndpointPath
		mgr := &Manager{
			Code:            g.Code,
			ApplicationID:   appID,
			ApplicationCode: appCode,
			ApplicationType: appType,
			Availability:    avail,
			ScopedClientIDs: scopedIDs,
			ExecutorKind:    ExecutorFunction,
			FunctionID:      &fid,
			FunctionAddress: &faddr,
			EndpointPath:    &ep,
			Name:            g.Name,
		}
		if g.Description != "" {
			d := g.Description
			mgr.Description = &d
		}
		if g.ScenarioCode != "" {
			sc := g.ScenarioCode
			mgr.ScenarioCode = &sc
		}
		ver, err := r.RegisterManagerVersionTx(ctx, tx, mgr, g, &fv)
		if err != nil {
			return count, err
		}
		if err := SyncProcessCatalogTx(ctx, tx, *mgr, *ver); err != nil {
			return count, err
		}
		count++
	}
	return count, nil
}

// PlatformDispatchSink creates real FlowCatalyst DispatchJobs and domain events
// for emitted Process Manager transitions inside the caller's PostgreSQL
// transaction so state transitions, emitted events, and dispatch jobs commit or
// roll back atomically.
type PlatformDispatchSink struct {
	Lifecycle       *dispatchjob.Lifecycle
	Repo            *dispatchjob.Repository
	TimeoutEndpoint string // optional webhook timeout endpoint; Coordinator.RunTimeouts also polls pm_instances.wake_at directly
	DefaultTargetFn func(ctx context.Context, job EmittedJob) (targetURL string, connID, poolID, saID *string, err error)
	// EventWriter persists one EmittedEvent inside tx (wired to platformsink.Sink.WriteEventTx
	// in production so FC_PAYLOAD_TABLE_WRITES and FC_MSG_STORE outbox routing apply).
	EventWriter func(ctx context.Context, tx pgx.Tx, ev EmittedEvent) error
}

func (s *PlatformDispatchSink) Emit(ctx context.Context, tx pgx.Tx, jobs []EmittedJob, events []EmittedEvent, timeout *ScheduledTimeout) error {
	now := time.Now().UTC()

	for _, ev := range events {
		if err := s.emitEvent(ctx, tx, ev, now); err != nil {
			return err
		}
	}

	if s.Repo == nil && s.Lifecycle == nil {
		return nil
	}
	batch := make([]dispatchjob.DispatchJob, 0, len(jobs)+1)

	for _, ej := range jobs {
		targetURL := ej.TargetURL
		var connID, poolID, saID *string
		if s.DefaultTargetFn != nil {
			u, c, p, sa, err := s.DefaultTargetFn(ctx, ej)
			if err != nil {
				return err
			}
			if u != "" {
				targetURL = u
			}
			connID, poolID, saID = c, p, sa
		}
		if strings.TrimSpace(targetURL) == "" {
			return fmt.Errorf("processmanager: dispatch job %q for manager %s has no resolved target URL", ej.Code, ej.ManagerCode)
		}
		cid := ej.ClientID
		corr := ej.CorrelationID
		idem := ej.IdempotencyKey
		payload := string(ej.Payload)
		var mg *string
		if ej.MessageGroup != "" {
			g := ej.MessageGroup
			mg = &g
		}
		src := "process-manager:" + ej.ManagerCode
		batch = append(batch, dispatchjob.DispatchJob{
			ID:                 ej.JobID,
			Kind:               dispatchjob.KindTask,
			Code:               ej.Code,
			Source:             &src,
			ClientID:           &cid,
			TargetURL:          targetURL,
			Protocol:           dispatchjob.ProtocolHTTPWebhook,
			Payload:            &payload,
			PayloadContentType: "application/json",
			CorrelationID:      &corr,
			IdempotencyKey:     &idem,
			MessageGroup:       mg,
			ConnectionID:       connID,
			DispatchPoolID:     poolID,
			ServiceAccountID:   saID,
			Mode:               common.DispatchImmediate,
			Status:             common.DispatchPending,
			MaxRetries:         5,
			RetryStrategy:      dispatchjob.RetryExponentialBackoff,
			TimeoutSeconds:     30,
			ScheduledFor:       ej.ScheduledFor,
			CreatedAt:          now,
			UpdatedAt:          now,
		})
	}

	if timeout != nil && s.TimeoutEndpoint != "" {
		tb, err := json.Marshal(TimeoutTrigger{
			InstanceID:      timeout.InstanceID,
			ExpectedState:   timeout.ExpectedState,
			ExpectedVersion: timeout.ExpectedVersion,
			TimeoutLabel:    timeout.TimeoutLabel,
			FiredAt:         timeout.FireAt,
		})
		if err != nil {
			return err
		}
		payload := string(tb)
		cid := timeout.ClientID
		src := "process-manager:" + timeout.ManagerCode
		idem := fmt.Sprintf("pm-timeout:%s:%s:%d", timeout.InstanceID, timeout.ExpectedState, timeout.ExpectedVersion)
		fireAt := timeout.FireAt
		batch = append(batch, dispatchjob.DispatchJob{
			ID:                 tsid.GenerateUntyped(),
			Kind:               dispatchjob.KindTask,
			Code:               "platform:process-manager:timeout",
			Source:             &src,
			ClientID:           &cid,
			TargetURL:          s.TimeoutEndpoint,
			Protocol:           dispatchjob.ProtocolHTTPWebhook,
			Payload:            &payload,
			PayloadContentType: "application/json",
			IdempotencyKey:     &idem,
			Mode:               common.DispatchImmediate,
			Status:             common.DispatchPending,
			MaxRetries:         5,
			RetryStrategy:      dispatchjob.RetryExponentialBackoff,
			TimeoutSeconds:     30,
			ScheduledFor:       &fireAt,
			CreatedAt:          now,
			UpdatedAt:          now,
		})
	}

	if len(batch) == 0 {
		return nil
	}
	if s.Repo != nil {
		if s.Repo.WritesPayloadTable() {
			for _, err := range s.Repo.PreparePayloads(ctx, batch) {
				if err != nil {
					return fmt.Errorf("processmanager: prepare dispatch payload: %w", err)
				}
			}
		}
		_, err := s.Repo.InTx(tx).CreateBatch(ctx, batch)
		return err
	}
	lc := s.Lifecycle
	if tx != nil {
		lc = lc.In(tx)
	}
	_, err := lc.CreateBatch(ctx, batch)
	return err
}

func (s *PlatformDispatchSink) emitEvent(ctx context.Context, tx pgx.Tx, ev EmittedEvent, now time.Time) error {
	if s.EventWriter != nil {
		return s.EventWriter(ctx, tx, ev)
	}
	if tx == nil {
		return errors.New("processmanager: emitting domain events requires a transaction or EventWriter")
	}
	evID := strings.TrimSpace(ev.EventID)
	if evID == "" || len(evID) > 13 {
		evID = tsid.GenerateUntyped()
	}
	data := ev.Data
	if len(data) == 0 {
		data = json.RawMessage(`{}`)
	}
	var subj, corr, caus, cid *string
	if ev.Subject != "" {
		v := ev.Subject
		subj = &v
	}
	if ev.CorrelationID != "" {
		v := ev.CorrelationID
		corr = &v
	}
	if ev.CausationID != "" {
		v := ev.CausationID
		caus = &v
	}
	if ev.ClientID != "" {
		v := ev.ClientID
		cid = &v
	}
	dedup := ev.EventType + "-" + evID
	_, err := tx.Exec(ctx,
		`INSERT INTO msg_events
		     (id, spec_version, type, source, subject, time, data,
		      correlation_id, causation_id, deduplication_id, client_id,
		      context_data, created_at)
		 VALUES ($1, '1.0', $2, 'process-manager', $3, $4, $5::jsonb, $6, $7, $8, $9, '[]'::jsonb, $4)`,
		evID, ev.EventType, subj, now, data, corr, caus, dedup, cid,
	)
	return err
}
