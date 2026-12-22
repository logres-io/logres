package scheduler

import (
	"bytes"
	"context"
	"crypto/hmac"
	"crypto/sha256"
	"encoding/hex"
	"encoding/json"
	"errors"
	"fmt"
	"io"
	"log/slog"
	"net/http"
	"strconv"
	"strings"
	"sync"
	"time"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/platform/scheduledjob"
	"github.com/logres-io/logres/internal/platform/serviceaccount"
	"github.com/logres-io/logres/internal/tsid"
)

// Signature headers on delivered firings. Byte-format matches the router's
// webhook signing (internal/router/mediator.go signWebhook) and the SDK's
// WebhookValidator: HMAC-SHA256 over `timestamp + body`, millisecond-precision
// ISO8601 UTC timestamp.
const (
	logresSignatureHeader = "X-Logres-Signature"
	logresTimestampHeader = "X-Logres-Timestamp"
	signatureHeader       = "X-FlowCatalyst-Signature"
	timestampHeader       = "X-FlowCatalyst-Timestamp"
)

// DeliveryCredsResolver returns the delivery credentials (bearer token +
// HMAC signing secret) for an application's service account (zero-value when
// the application has none). The server wires this to the service-account
// repository with a short TTL cache, so credential rotation takes effect
// without a restart or job re-sync.
type DeliveryCredsResolver func(ctx context.Context, applicationID string) (serviceaccount.OutboundCreds, error)

// signFiring computes the delivery signature. Must byte-match the SDK
// verifier (WebhookValidator: hash_hmac over timestamp . rawBody).
func signFiring(payload []byte, secret string) (sigHex, ts string) {
	ts = time.Now().UTC().Format("2006-01-02T15:04:05.000Z")
	mac := hmac.New(sha256.New, []byte(secret))
	mac.Write([]byte(ts))
	mac.Write(payload)
	return hex.EncodeToString(mac.Sum(nil)), ts
}

// dispatcher claims QUEUED instances and POSTs the firing webhook, treating
// any 2xx response as delivered —
// deliberately widened from the original 202-only contract: many consumer
// endpoints return a plain 200, and there is no meaningful difference between
// 2xx codes for this purpose.
type dispatcher struct {
	cfg       Config
	jobs      *scheduledjob.Repository
	instances *scheduledjob.InstanceRepository
	http      *http.Client
	// fnHTTP delivers the jobs a function promote materialised (FunctionID
	// set); nil falls back to http. See clientFor.
	fnHTTP   *http.Client
	isLeader func() bool
	// creds resolves the application's SA delivery credentials; nil (or
	// zero-value resolved creds) delivers bare — the SDK's fail-closed
	// fc-signature middleware then rejects with a descriptive 401 that lands
	// in delivery_error, making the missing pairing diagnosable.
	creds DeliveryCredsResolver
	// wake is signalled by the poller when it queues an instance.
	wake <-chan struct{}

	// done is signalled when a delivery finishes, so the slot it frees is
	// filled at once. nil (a dispatcher driven without run) signals nobody.
	done chan struct{}
	// deliveries tracks the calls in progress; mu guards the two counts the
	// pool and the per-client cap are enforced with.
	deliveries sync.WaitGroup
	mu         sync.Mutex
	active     int
	perClient  map[string]int
}

// Bounds of a shutdown. Vars only so tests can shorten them.
var (
	// shutdownGrace is how long calls in progress may run on after shutdown
	// begins. With outcomeWriteTimeout it stays inside the 30 s the server
	// gives its HTTP drain (and a container its stop).
	shutdownGrace = 20 * time.Second
	// outcomeWriteTimeout bounds the status writes around a call. They run
	// detached from the service context, so shutdown cannot lose them.
	outcomeWriteTimeout = 5 * time.Second
)

// detached is a context for a status write: it survives shutdown, and is
// bounded so a stuck database cannot hold the process.
func detached(ctx context.Context) (context.Context, context.CancelFunc) {
	return context.WithTimeout(context.WithoutCancel(ctx), outcomeWriteTimeout)
}

// webhookEnvelope is the POST body delivered to a job's target URL. Field
// names are camelCase to match the
// SDK runner's ScheduledJobEnvelope —
// this is an external SDK contract: the receiver deserializes these exact keys
// and rejects (HTTP 400) on a missing required field, so snake_case would fail
// every firing.
type webhookEnvelope struct {
	JobID            string           `json:"jobId"`
	JobCode          string           `json:"jobCode"`
	InstanceID       string           `json:"instanceId"`
	ScheduledFor     *time.Time       `json:"scheduledFor,omitempty"`
	FiredAt          time.Time        `json:"firedAt"`
	TriggerKind      string           `json:"triggerKind"`
	CorrelationID    *string          `json:"correlationId,omitempty"`
	Payload          *json.RawMessage `json:"payload,omitempty"`
	TracksCompletion bool             `json:"tracksCompletion"`
	TimeoutSeconds   *int32           `json:"timeoutSeconds,omitempty"`
	// Concurrent echoes the job definition's `concurrent` attribute so SDK
	// runners can enforce their overlap lock exactly when the definition asks
	// for it (concurrent=false ⇒ lock), instead of needing a separate runner
	// option. Additive — older runners ignore it.
	Concurrent bool `json:"concurrent"`
}

func (d *dispatcher) run(ctx context.Context) {
	// Calls run on a context of their own: shutdown stops new claims at once
	// but lets the calls in progress finish (see drain).
	callCtx, cancelCalls := context.WithCancel(context.WithoutCancel(ctx))
	defer cancelCalls()
	d.done = make(chan struct{}, 1)
	t := time.NewTicker(d.cfg.DispatchInterval)
	defer t.Stop()
	for {
		sweep := true
		select {
		case <-ctx.Done():
			d.drain(cancelCalls)
			slog.Info("scheduled-job dispatcher stopped")
			return
		case <-t.C:
		case <-d.wake:
		case <-d.done:
			sweep = false // a freed slot, not a reason to sweep again
		}
		if !d.isLeader() {
			continue
		}
		if sweep {
			d.recoverStuck(ctx)
		}
		if _, err := d.fill(ctx, callCtx); err != nil && ctx.Err() == nil {
			slog.Warn("scheduled-job dispatcher tick error", "err", err)
		}
	}
}

// drain waits up to shutdownGrace for the calls in progress, then cuts off the
// rest and waits for their outcomes to be written.
func (d *dispatcher) drain(cancelCalls context.CancelFunc) {
	finished := make(chan struct{})
	go func() {
		d.deliveries.Wait()
		close(finished)
	}()
	select {
	case <-finished:
	case <-time.After(shutdownGrace):
		slog.Warn("scheduled-job dispatcher: shutdown grace expired; cutting off calls in progress", "grace", shutdownGrace)
		cancelCalls()
		<-finished
	}
}

// requestTimeout is the deadline for one delivery call: the job's
// timeoutSeconds, bounded to [1s, MaxHTTPTimeout] (default 300s), or
// HTTPTimeout (default 10s) when the job sets none.
func (c Config) requestTimeout(job *scheduledjob.ScheduledJob) time.Duration {
	def := c.HTTPTimeout
	if def <= 0 {
		def = 10 * time.Second
	}
	if job == nil || job.TimeoutSeconds == nil || *job.TimeoutSeconds <= 0 {
		return def
	}
	return min(time.Duration(*job.TimeoutSeconds)*time.Second, c.maxHTTPTimeout())
}

func (c Config) maxHTTPTimeout() time.Duration {
	if c.MaxHTTPTimeout <= 0 {
		return 300 * time.Second
	}
	return c.MaxHTTPTimeout
}

// inFlightGrace is how long an instance may stay IN_FLIGHT: the longest
// possible delivery call plus a margin. Beyond it the process that held the
// instance is presumed dead.
func (c Config) inFlightGrace() time.Duration {
	m := c.InFlightMargin
	if m <= 0 {
		m = 60 * time.Second
	}
	return c.maxHTTPTimeout() + m
}

// recoverStuck abandons instances left IN_FLIGHT by a crash. They are marked
// DELIVERY_FAILED with an explicit reason and an instance log entry, never
// re-sent: whether the receiver got the call is unknown and the platform
// promises at most one firing per tick.
func (d *dispatcher) recoverStuck(ctx context.Context) {
	reason := fmt.Sprintf("ABANDONED: instance was IN_FLIGHT for over %s with no recorded outcome "+
		"(the platform likely restarted mid-delivery); NOT re-fired — the receiver may or may not have received it",
		d.cfg.inFlightGrace())
	abandoned, err := d.instances.AbandonStuckInFlight(ctx, time.Now().Add(-d.cfg.inFlightGrace()), reason)
	if err != nil {
		slog.Warn("scheduled-job dispatcher: recover stuck in-flight failed", "err", err)
		return
	}
	for _, a := range abandoned {
		d.logAbandoned(ctx, a.ID, a.ScheduledJobID, a.ClientID, reason)
	}
}

// platformClient is the per-client key of jobs that belong to no client: they
// share one cap, like one client.
const platformClient = ""

func clientKey(inst *scheduledjob.ScheduledJobInstance) string {
	if inst.ClientID == nil {
		return platformClient
	}
	return *inst.ClientID
}

// room reports the free workers, and the clients that are at their cap.
func (d *dispatcher) room() (free int, full []string, platformFull bool) {
	d.mu.Lock()
	defer d.mu.Unlock()
	full = []string{}
	for client, n := range d.perClient {
		switch {
		case n < d.cfg.perClient():
		case client == platformClient:
			platformFull = true
		default:
			full = append(full, client)
		}
	}
	return d.cfg.workers() - d.active, full, platformFull
}

func (d *dispatcher) hasRoom(client string) bool {
	d.mu.Lock()
	defer d.mu.Unlock()
	return d.active < d.cfg.workers() && d.perClient[client] < d.cfg.perClient()
}

// start runs one claimed instance on its own goroutine, counted against the
// pool and its client until the call and its outcome write are over.
func (d *dispatcher) start(ctx context.Context, job *scheduledjob.ScheduledJob, inst *scheduledjob.ScheduledJobInstance) {
	client := clientKey(inst)
	d.mu.Lock()
	if d.perClient == nil {
		d.perClient = make(map[string]int)
	}
	d.active++
	d.perClient[client]++
	d.mu.Unlock()
	d.deliveries.Go(func() {
		defer func() {
			d.mu.Lock()
			d.active--
			if d.perClient[client]--; d.perClient[client] == 0 {
				delete(d.perClient, client)
			}
			d.mu.Unlock()
			select {
			case d.done <- struct{}{}:
			default:
			}
		}()
		d.deliver(ctx, job, inst)
	})
}

// fill claims QUEUED instances, oldest first, until the pool is full or nothing
// claimable is left, and starts a delivery for each. A client at its cap is
// left out of the query, so its backlog cannot hide other clients' firings. An
// instance is claimed only when a worker is free for it, so nothing sits
// IN_FLIGHT waiting. ctx stops the claiming; calls run on callCtx. It returns
// how many deliveries it started.
func (d *dispatcher) fill(ctx, callCtx context.Context) (started int, err error) {
	// Batch-load jobs to avoid N+1 lookups within a pass.
	jobCache := make(map[string]*scheduledjob.ScheduledJob)
	unloadable := []string{}
	limit := d.cfg.batchSize()
	for ctx.Err() == nil {
		free, full, platformFull := d.room()
		if free <= 0 {
			break
		}
		instances, err := d.instances.ListDeliverable(ctx, scheduledjob.DeliverableFilter{
			At:              time.Now(),
			Limit:           limit,
			ExcludeClients:  full,
			ExcludePlatform: platformFull,
			ExcludeJobs:     unloadable,
		})
		if err != nil {
			return started, err
		}
		progressed := false
		for i := range instances {
			if ctx.Err() != nil {
				return started, nil
			}
			inst := &instances[i]
			if !d.hasRoom(clientKey(inst)) {
				continue
			}
			job, cached := jobCache[inst.ScheduledJobID]
			if !cached {
				job, err = d.jobs.FindByID(ctx, inst.ScheduledJobID)
				if err != nil {
					slog.Warn("scheduled-job dispatcher: load job failed", "job_id", inst.ScheduledJobID, "err", err)
					unloadable = append(unloadable, inst.ScheduledJobID)
					progressed = true
					continue
				}
				jobCache[inst.ScheduledJobID] = job
			}
			if job == nil {
				// Job was deleted while the instance sat QUEUED. Mark the
				// instance terminally DELIVERY_FAILED so it doesn't stay QUEUED
				// forever (no FK/CASCADE
				// — instances are firing history).
				slog.Warn("scheduled-job dispatcher: orphan instance (job gone); marking DELIVERY_FAILED",
					"instance_id", inst.ID, "job_id", inst.ScheduledJobID)
				if err := d.instances.MarkDeliveryFailed(ctx, inst.ID, "ScheduledJob no longer exists", true); err != nil {
					return started, err
				}
				progressed = true
				continue
			}
			claimed, err := d.claim(ctx, inst)
			if err != nil {
				return started, err
			}
			progressed = true
			if claimed {
				d.start(callCtx, job, inst)
				started++
			}
		}
		if len(instances) < int(limit) || !progressed {
			break
		}
	}
	return started, nil
}

// claim flips the instance IN_FLIGHT. false means someone else has it.
func (d *dispatcher) claim(ctx context.Context, inst *scheduledjob.ScheduledJobInstance) (bool, error) {
	// Detached: a shutdown landing mid-statement must not leave a row IN_FLIGHT
	// that nothing delivers.
	wctx, cancel := detached(ctx)
	defer cancel()
	if err := d.instances.MarkInFlight(wctx, inst.ID); err != nil {
		if errors.Is(err, scheduledjob.ErrInstanceNotQueued) {
			slog.Debug("scheduled-job dispatcher: instance already claimed; skipping", "instance_id", inst.ID)
			return false, nil
		}
		return false, fmt.Errorf("claim %s: %w", inst.ID, err)
	}
	return true, nil
}

// deliver POSTs a claimed instance's webhook, and accepts any 2xx response as
// delivered (see the widened-from-202 note on the dispatcher type above).
func (d *dispatcher) deliver(ctx context.Context, job *scheduledjob.ScheduledJob, inst *scheduledjob.ScheduledJobInstance) {
	attemptsAfter := inst.DeliveryAttempts + 1 // MarkInFlight bumped the row

	if job.TargetURL == nil || *job.TargetURL == "" {
		d.handleFailure(ctx, job, inst, attemptsAfter, "No target URL configured for job")
		return
	}

	var payload *json.RawMessage
	if len(job.Payload) > 0 {
		p := job.Payload
		payload = &p
	}
	envelope := webhookEnvelope{
		JobID:            job.ID,
		JobCode:          job.Code,
		InstanceID:       inst.ID,
		ScheduledFor:     inst.ScheduledFor,
		FiredAt:          inst.FiredAt,
		TriggerKind:      string(inst.TriggerKind),
		CorrelationID:    inst.CorrelationID,
		Payload:          payload,
		TracksCompletion: job.TracksCompletion,
		TimeoutSeconds:   job.TimeoutSeconds,
		Concurrent:       job.Concurrent,
	}
	body, err := json.Marshal(envelope)
	if err != nil {
		d.handleFailure(ctx, job, inst, attemptsAfter, "marshal webhook envelope: "+err.Error())
		return
	}

	callCtx, cancel := context.WithTimeout(ctx, d.cfg.requestTimeout(job))
	defer cancel()
	req, err := http.NewRequestWithContext(callCtx, http.MethodPost, *job.TargetURL, bytes.NewReader(body))
	if err != nil {
		d.handleFailure(ctx, job, inst, attemptsAfter, "build request: "+err.Error())
		return
	}
	req.Header.Set("Content-Type", "application/json")
	if d.creds != nil && (job.ApplicationID == nil || *job.ApplicationID == "") {
		slog.Warn("scheduled-job dispatcher: job has no application linkage; cannot resolve signing credentials — delivering unsigned "+
			"(re-sync the job from its application to backfill application_id)",
			"job_code", job.Code)
	}
	if d.creds != nil && job.ApplicationID != nil && *job.ApplicationID != "" {
		creds, serr := d.creds(ctx, string(*job.ApplicationID))
		switch {
		case serr != nil:
			slog.Warn("scheduled-job dispatcher: delivery-creds lookup failed; delivering unsigned",
				"job_code", job.Code, "application_id", *job.ApplicationID, "err", serr)
		case creds.SigningSecret == "" && creds.BearerToken == "":
			slog.Warn("scheduled-job dispatcher: application SA has no usable webhook credentials; delivering unsigned",
				"job_code", job.Code, "application_id", *job.ApplicationID, "reason", creds.Reason)
		default:
			// Same header set as router-mediated webhooks: bearer (static
			// convenience credential) + HMAC signature (the real boundary).
			if creds.BearerToken != "" {
				req.Header.Set("Authorization", "Bearer "+creds.BearerToken)
			} else {
				slog.Warn("scheduled-job dispatcher: SA has a signing secret but NO auth token; delivery carries signature only "+
					"(an app enforcing the bearer gate will 401 with 'Missing Authorization bearer token')",
					"job_code", job.Code, "application_id", *job.ApplicationID)
			}
			if creds.SigningSecret != "" {
				sig, ts := signFiring(body, creds.SigningSecret)
				req.Header.Set(logresSignatureHeader, sig)
				req.Header.Set(logresTimestampHeader, ts)
				req.Header.Set(signatureHeader, sig)
				req.Header.Set(timestampHeader, ts)
			} else {
				slog.Warn("scheduled-job dispatcher: SA has an auth token but NO signing secret; delivery carries bearer only",
					"job_code", job.Code, "application_id", *job.ApplicationID)
			}
		}
	}

	resp, err := d.clientFor(job).Do(req)
	if err != nil {
		if ctx.Err() != nil {
			d.abandonCutOff(ctx, inst)
			return
		}
		d.handleFailure(ctx, job, inst, attemptsAfter, "Network/HTTP error: "+err.Error())
		return
	}
	defer resp.Body.Close()

	if resp.StatusCode >= 200 && resp.StatusCode < 300 { // any 2xx = accepted/ack
		wctx, cancel := detached(ctx)
		defer cancel()
		if err := d.instances.MarkDelivered(wctx, inst.ID); err != nil {
			slog.Warn("scheduled-job dispatcher: mark_delivered failed", "instance_id", inst.ID, "err", err)
		}
		return
	}

	// Non-2xx: read up to 500 chars of the body for the error message.
	snippet, _ := io.ReadAll(io.LimitReader(resp.Body, 500))

	switch {
	case resp.StatusCode == http.StatusTooManyRequests:
		// Back-pressure, not failure: ask again after Retry-After without
		// spending an attempt (as dispatch-job delivery does).
		// Never sooner than one dispatch interval: a freed slot is filled at
		// once, and "Retry-After: 0" must not become a loop.
		wait := max(retryAfter(resp.Header.Get("Retry-After")), d.cfg.DispatchInterval)
		wctx, cancel := detached(ctx)
		defer cancel()
		if err := d.instances.DeferDelivery(wctx, inst.ID, time.Now().Add(wait), fmt.Sprintf("HTTP 429: deferred %s", wait)); err != nil {
			slog.Warn("scheduled-job dispatcher: defer_delivery failed", "instance_id", inst.ID, "err", err)
		}
		return
	case common.IsDeliveryRejected(resp.StatusCode, resp.Header.Get(common.DeliveryOutcomeHeader)):
		// The target answered that retrying cannot help: terminal now.
		msg := fmt.Sprintf("HTTP 422 rejected (FlowCatalyst-Outcome: reject), not retried: %s", string(snippet))
		wctx, cancel := detached(ctx)
		defer cancel()
		if err := d.instances.MarkDeliveryFailed(wctx, inst.ID, msg, true); err != nil {
			slog.Warn("scheduled-job dispatcher: mark_delivery_failed failed", "instance_id", inst.ID, "err", err)
		}
		return
	}
	d.handleFailure(ctx, job, inst, attemptsAfter,
		fmt.Sprintf("HTTP %d (expected 2xx): %s", resp.StatusCode, string(snippet)))
}

// Retry-After bounds for a deferred firing.
const (
	defaultRetryAfter = 30 * time.Second
	maxRetryAfter     = time.Hour
)

// retryAfter reads a Retry-After header in seconds or HTTP-date form,
// defaulting to 30 s and capped at an hour.
func retryAfter(v string) time.Duration {
	v = strings.TrimSpace(v)
	if v == "" {
		return defaultRetryAfter
	}
	if n, err := strconv.Atoi(v); err == nil {
		return min(max(time.Duration(n)*time.Second, 0), maxRetryAfter)
	}
	if t, err := http.ParseTime(v); err == nil {
		return min(max(time.Until(t), 0), maxRetryAfter)
	}
	return defaultRetryAfter
}

// Backoff between failed attempts: retryBackoffBase doubled per attempt
// already made, at most retryBackoffMax.
const (
	retryBackoffBase = 10 * time.Second
	retryBackoffMax  = 5 * time.Minute
)

func retryBackoff(attempts int32) time.Duration {
	wait := retryBackoffBase
	for i := int32(1); i < attempts && wait < retryBackoffMax; i++ {
		wait *= 2
	}
	return min(wait, retryBackoffMax)
}

// handleFailure records a failed attempt: terminal (DELIVERY_FAILED) when max
// attempts reached, else back to QUEUED, not before the backoff has passed.
func (d *dispatcher) handleFailure(ctx context.Context, job *scheduledjob.ScheduledJob, inst *scheduledjob.ScheduledJobInstance, attemptsAfter int32, errMsg string) {
	wctx, cancel := detached(ctx)
	defer cancel()
	if attemptsAfter < job.DeliveryMaxAttempts {
		if err := d.instances.RequeueDelivery(wctx, inst.ID, time.Now().Add(retryBackoff(attemptsAfter)), errMsg); err != nil {
			slog.Warn("scheduled-job dispatcher: requeue_delivery failed", "instance_id", inst.ID, "err", err)
		}
		return
	}
	if err := d.instances.MarkDeliveryFailed(wctx, inst.ID, errMsg, true); err != nil {
		slog.Warn("scheduled-job dispatcher: mark_delivery_failed failed", "instance_id", inst.ID, "err", err)
		return
	}
	slog.Warn("scheduled-job delivery exhausted retries",
		"instance_id", inst.ID, "job_id", job.ID, "attempts", attemptsAfter, "err", errMsg)
}

// abandonCutOff records a call that outlasted the shutdown grace. Like a firing
// orphaned by a crash (recoverStuck) it is not re-fired: whether the receiver
// got it is unknown.
func (d *dispatcher) abandonCutOff(ctx context.Context, inst *scheduledjob.ScheduledJobInstance) {
	reason := fmt.Sprintf("ABANDONED: the platform shut down and the call had not answered within %s; "+
		"NOT re-fired — the receiver may or may not have received it", shutdownGrace)
	wctx, cancel := detached(ctx)
	defer cancel()
	if err := d.instances.MarkDeliveryFailed(wctx, inst.ID, reason, true); err != nil {
		slog.Warn("scheduled-job dispatcher: mark_delivery_failed failed", "instance_id", inst.ID, "err", err)
		return
	}
	d.logAbandoned(wctx, inst.ID, inst.ScheduledJobID, inst.ClientID, reason)
}

func (d *dispatcher) logAbandoned(ctx context.Context, instanceID, jobID string, clientID *string, reason string) {
	slog.Warn("scheduled-job dispatcher: abandoned IN_FLIGHT instance (not re-fired)",
		"instance_id", instanceID, "job_id", jobID)
	if err := d.instances.WriteLog(ctx, &scheduledjob.ScheduledJobInstanceLog{
		ID:             tsid.Generate(tsid.ScheduledJobInstanceLog),
		InstanceID:     instanceID,
		ScheduledJobID: &jobID,
		ClientID:       clientID,
		Level:          "ERROR",
		Message:        reason,
	}); err != nil {
		slog.Warn("scheduled-job dispatcher: write abandon log failed", "instance_id", instanceID, "err", err)
	}
}

// clientFor picks the delivery client by who wrote the job's target. A job
// with FunctionID was materialised by a function promote (the only writer of
// that column; the API, UI and SDK sync never set it), so its target is the
// platform's own runner and goes through the internal policy. Every other job's
// target is customer input and goes through the customer policy.
func (d *dispatcher) clientFor(job *scheduledjob.ScheduledJob) *http.Client {
	if job.FunctionID != nil && *job.FunctionID != "" && d.fnHTTP != nil {
		return d.fnHTTP
	}
	return d.http
}
