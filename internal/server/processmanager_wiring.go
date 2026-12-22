package server

import (
	"context"
	"encoding/json"
	"errors"
	"fmt"
	"strings"
	"time"

	"github.com/jackc/pgx/v5"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/logres/internal/platform/connection"
	"github.com/logres-io/logres/internal/platform/dispatchpool"
	"github.com/logres-io/logres/internal/platform/function"
	"github.com/logres-io/logres/internal/platform/processmanager"
	pmops "github.com/logres-io/logres/internal/platform/processmanager/operations"
	"github.com/logres-io/logres/internal/platform/serviceaccount"
	"github.com/logres-io/logres/internal/platform/shared/platformsink"
	"github.com/logres-io/logres/internal/tsid"
)

func processManagerGuard(repos *repoSet) pmops.Guard {
	return pmops.Guard{
		Apps:        repos.applicationRepo,
		Connections: repos.connectionRepo,
		Accounts:    repos.serviceAccountRepo,
		Functions:   repos.functionRepo,
	}
}

// pmTargetResolver resolves outbound execution URLs and HMAC signing secrets
// for FUNCTION and REMOTE_HTTP Process Managers.
type pmTargetResolver struct {
	repos      *repoSet
	runnerURLs function.RunnerURLs
	bySAID     func(ctx context.Context, id string) (serviceaccount.OutboundCreds, error)
	byAppID    func(ctx context.Context, id string) (serviceaccount.OutboundCreds, error)
}

func newPMTargetResolver(cfg EnvCfg, repos *repoSet) *pmTargetResolver {
	return &pmTargetResolver{
		repos: repos,
		runnerURLs: function.RunnerURLs{
			Default:   cfg.FunctionsRunnerURL,
			ByRuntime: cfg.FunctionsRunnerURLByRuntime,
		},
		bySAID:  serviceaccount.NewCachedOutboundCredsByIDResolver(repos.serviceAccountRepo, time.Minute),
		byAppID: serviceaccount.NewCachedOutboundCredsResolver(repos.serviceAccountRepo, time.Minute),
	}
}

func (r *pmTargetResolver) ResolveTarget(ctx context.Context, mgr processmanager.Manager, ver processmanager.Version) (string, string, error) {
	if r == nil || r.repos == nil {
		return "", "", errors.New("processmanager: target resolver repositories not wired")
	}

	switch mgr.ExecutorKind {
	case processmanager.ExecutorFunction:
		fn, err := r.lookupManagerFunction(ctx, mgr)
		if err != nil {
			return "", "", err
		}
		if fn == nil {
			return "", "", fmt.Errorf("processmanager: function for manager %s not found", mgr.Code)
		}
		runtime, err := r.lookupFunctionRuntime(ctx, fn.ID, ver.FunctionVersion)
		if err != nil {
			return "", "", err
		}
		tpl := r.runnerURLs.For(runtime)
		if strings.TrimSpace(tpl) == "" {
			return "", "", fmt.Errorf("processmanager: FC_FUNCTIONS_RUNNER_URL is not configured for manager %s", mgr.Code)
		}
		path := "/"
		if mgr.EndpointPath != nil && strings.TrimSpace(*mgr.EndpointPath) != "" {
			path = strings.TrimSpace(*mgr.EndpointPath)
		}
		targetURL := function.TargetURL(tpl, fn.RunnerPool(), fn.Address, path)
		secret, err := r.lookupFunctionSigningSecret(ctx, fn)
		if err != nil {
			return "", "", err
		}
		return targetURL, secret, nil

	case processmanager.ExecutorRemoteHTTP, processmanager.ExecutorSelfHosted:
		rawPath := ""
		if mgr.EndpointPath != nil {
			rawPath = strings.TrimSpace(*mgr.EndpointPath)
		}
		var targetURL string
		if strings.HasPrefix(rawPath, "https://") || strings.HasPrefix(rawPath, "http://") {
			targetURL = rawPath
		} else {
			baseURL, err := r.lookupAppBaseURL(ctx, mgr.ApplicationID, mgr.ApplicationCode)
			if err != nil {
				return "", "", err
			}
			if baseURL == "" {
				return "", "", fmt.Errorf("processmanager: application %s has no defaultBaseUrl for manager %s", mgr.ApplicationCode, mgr.Code)
			}
			targetURL = joinBaseAndPath(baseURL, rawPath)
		}
		secret, err := r.lookupRemoteSigningSecret(ctx, mgr)
		if err != nil {
			return "", "", err
		}
		return targetURL, secret, nil

	case processmanager.ExecutorDeclarative:
		return "", "", fmt.Errorf("processmanager: declarative manager %s does not resolve an HTTP target", mgr.Code)
	default:
		return "", "", fmt.Errorf("processmanager: unsupported executor kind %q on manager %s", mgr.ExecutorKind, mgr.Code)
	}
}

func (r *pmTargetResolver) lookupManagerFunction(ctx context.Context, mgr processmanager.Manager) (*function.Function, error) {
	if r.repos.functionRepo == nil {
		return nil, errors.New("processmanager: function repository not wired")
	}
	if mgr.FunctionID != nil && *mgr.FunctionID != "" {
		return r.repos.functionRepo.FindByID(ctx, *mgr.FunctionID)
	}
	if mgr.FunctionAddress != nil && *mgr.FunctionAddress != "" {
		return r.repos.functionRepo.FindByAddress(ctx, *mgr.FunctionAddress)
	}
	return nil, nil
}

func (r *pmTargetResolver) lookupFunctionRuntime(ctx context.Context, fnID string, fnVer *int) (string, error) {
	if fnVer != nil && *fnVer > 0 {
		v, err := r.repos.functionRepo.GetVersionByNumber(ctx, fnID, int32(*fnVer)) //nolint:gosec // version numbers are small positive ints
		if err != nil || v == nil {
			return "", err
		}
		return string(v.Runtime), nil
	}
	aliases, err := r.repos.functionRepo.ListAliases(ctx, fnID)
	if err != nil {
		return "", err
	}
	for i := range aliases {
		if aliases[i].Name == "live" {
			v, verr := r.repos.functionRepo.GetVersionByID(ctx, aliases[i].VersionID)
			if verr != nil || v == nil {
				return "", verr
			}
			return string(v.Runtime), nil
		}
	}
	return "", nil
}

func (r *pmTargetResolver) lookupFunctionSigningSecret(ctx context.Context, fn *function.Function) (string, error) {
	if fn.ServiceAccountID != nil && *fn.ServiceAccountID != "" {
		creds, err := r.bySAID(ctx, *fn.ServiceAccountID)
		return creds.SigningSecret, err
	}
	creds, err := r.byAppID(ctx, fn.ApplicationID)
	return creds.SigningSecret, err
}

// lookupRemoteSigningSecret is the secret of the account that signs the calls
// to a manager's own endpoint: its connection's, else its application's. The
// application is the one its code names.
func (r *pmTargetResolver) lookupRemoteSigningSecret(ctx context.Context, mgr processmanager.Manager) (string, error) {
	appCode := processmanager.CodeApplication(mgr.Code)
	appID, err := r.applicationID(ctx, appCode)
	if err != nil {
		return "", err
	}
	if mgr.ConnectionCode != nil && strings.TrimSpace(*mgr.ConnectionCode) != "" {
		conn, err := r.findVisibleConnection(ctx, strings.TrimSpace(*mgr.ConnectionCode), appCode, nil)
		if err != nil {
			return "", err
		}
		if conn != nil && strings.TrimSpace(conn.ServiceAccountID) != "" {
			signer, err := r.repos.serviceAccountRepo.FindSigner(ctx, conn.ServiceAccountID)
			if err != nil {
				return "", err
			}
			own := processmanager.JobSigning{ManagerApp: appCode, ManagerAppID: appID, Code: mgr.Code}
			if p := own.Problem(signer); p != "" {
				return "", fmt.Errorf("processmanager: connection %q of manager %s: %s", conn.Code, mgr.Code, p)
			}
			creds, cerr := r.bySAID(ctx, conn.ServiceAccountID)
			return creds.SigningSecret, cerr
		}
	}
	if appID != "" {
		creds, err := r.byAppID(ctx, appID)
		return creds.SigningSecret, err
	}
	return "", nil
}

func (r *pmTargetResolver) applicationID(ctx context.Context, code string) (string, error) {
	if r.repos.applicationRepo == nil || code == "" {
		return "", nil
	}
	app, err := r.repos.applicationRepo.FindByCode(ctx, code)
	if err != nil || app == nil {
		return "", err
	}
	return string(app.ID), nil
}

// checkSigner refuses a job its manager may not have signed by the account it
// resolved to (accountID nil: an account of the application its code names).
// The definition was checked when it was registered, but the connection or
// the function may have changed since, and an executor may answer with a code
// its graph does not declare.
func (r *pmTargetResolver) checkSigner(ctx context.Context, ej processmanager.EmittedJob, accountID *string) error {
	job := processmanager.JobSigning{
		ManagerApp: processmanager.CodeApplication(ej.ManagerCode),
		Code:       ej.Code, Allowed: ej.Allowed, TargetURL: ej.TargetURL,
	}
	var signer *serviceaccount.Signer
	if accountID != nil {
		var err error
		if signer, err = r.repos.serviceAccountRepo.FindSigner(ctx, *accountID); err != nil {
			return err
		}
		if job.ManagerAppID, err = r.applicationID(ctx, job.ManagerApp); err != nil {
			return err
		}
		if job.CodeAppID, err = r.applicationID(ctx, processmanager.CodeApplication(ej.Code)); err != nil {
			return err
		}
		if ej.FunctionID != nil && *ej.FunctionID != "" && r.repos.functionRepo != nil {
			fn, err := r.repos.functionRepo.FindByID(ctx, *ej.FunctionID)
			if err != nil {
				return err
			}
			if fn != nil && fn.ServiceAccountID != nil {
				job.OwnAccountID = *fn.ServiceAccountID
			}
		}
	}
	if p := job.Problem(signer); p != "" {
		return fmt.Errorf("processmanager: manager %s may not send %s: %s", ej.ManagerCode, ej.Code, p)
	}
	return nil
}

func (r *pmTargetResolver) lookupAppBaseURL(ctx context.Context, appID, appCode string) (string, error) {
	if r.repos.applicationRepo == nil {
		return "", nil
	}
	if appID != "" {
		app, err := r.repos.applicationRepo.FindByID(ctx, appID)
		if err != nil {
			return "", err
		}
		if app != nil && app.DefaultBaseURL != nil {
			return strings.TrimSpace(*app.DefaultBaseURL), nil
		}
	}
	if appCode != "" {
		app, err := r.repos.applicationRepo.FindByCode(ctx, appCode)
		if err != nil {
			return "", err
		}
		if app != nil && app.DefaultBaseURL != nil {
			return strings.TrimSpace(*app.DefaultBaseURL), nil
		}
	}
	return "", nil
}

func (r *pmTargetResolver) findVisibleConnection(ctx context.Context, code, appCode string, clientID *string) (*connection.Connection, error) {
	if r.repos.connectionRepo == nil {
		return nil, nil
	}
	return pmops.FindVisibleConnection(ctx, r.repos.connectionRepo, code, appCode, clientID)
}

func (r *pmTargetResolver) findVisiblePool(ctx context.Context, code string, clientID *string) (*dispatchpool.DispatchPool, error) {
	if r.repos.dispatchPoolRepo == nil {
		return nil, nil
	}
	if clientID != nil && *clientID != "" {
		p, err := r.repos.dispatchPoolRepo.FindByCode(ctx, code, clientID)
		if err != nil {
			return nil, err
		}
		if p != nil {
			return p, nil
		}
	}
	return r.repos.dispatchPoolRepo.FindByCode(ctx, code, nil)
}

func (r *pmTargetResolver) resolveEmittedJobTarget(ctx context.Context, ej processmanager.EmittedJob) (targetURL string, connID, poolID, saID *string, err error) {
	mgrApp, _, _ := strings.Cut(ej.ManagerCode, ":")
	jobApp, _, _ := strings.Cut(ej.Code, ":")
	var cltPtr *string
	if ej.ClientID != "" {
		c := ej.ClientID
		cltPtr = &c
	}

	var conn *connection.Connection
	if ej.Connection != "" {
		lookupApp := mgrApp
		if lookupApp == "" {
			lookupApp = jobApp
		}
		conn, err = r.findVisibleConnection(ctx, ej.Connection, lookupApp, cltPtr)
		if err != nil {
			return "", nil, nil, nil, err
		}
		if conn == nil {
			return "", nil, nil, nil, fmt.Errorf("processmanager: connection %q not found for manager %s", ej.Connection, ej.ManagerCode)
		}
		if !conn.AcceptsNewJobs() {
			return "", nil, nil, nil, fmt.Errorf("processmanager: connection %q is disabled", ej.Connection)
		}
		id := conn.ID
		connID = &id
		if strings.TrimSpace(conn.ServiceAccountID) != "" {
			sa := strings.TrimSpace(conn.ServiceAccountID)
			saID = &sa
		}
	}

	if ej.Pool != "" {
		p, perr := r.findVisiblePool(ctx, ej.Pool, cltPtr)
		if perr != nil {
			return "", nil, nil, nil, perr
		}
		if p == nil {
			return "", nil, nil, nil, fmt.Errorf("processmanager: dispatch pool %q not found for manager %s", ej.Pool, ej.ManagerCode)
		}
		if p.Status == dispatchpool.StatusArchived {
			return "", nil, nil, nil, fmt.Errorf("processmanager: dispatch pool %q is archived", ej.Pool)
		}
		pid := p.ID
		poolID = &pid
	}

	switch {
	case strings.TrimSpace(ej.TargetURL) != "":
		targetURL = strings.TrimSpace(ej.TargetURL)
		if ej.Path != "" {
			targetURL = joinBaseAndPath(targetURL, ej.Path)
		}
	case strings.TrimSpace(ej.Function) != "":
		if r.repos.functionRepo == nil {
			return "", nil, nil, nil, errors.New("processmanager: function repository not wired")
		}
		fn, ferr := r.repos.functionRepo.FindByAddress(ctx, strings.TrimSpace(ej.Function))
		if ferr != nil {
			return "", nil, nil, nil, ferr
		}
		if fn == nil || (fn.ClientID != nil && *fn.ClientID != ej.ClientID) {
			return "", nil, nil, nil, fmt.Errorf("processmanager: target function %q not found for client %s", ej.Function, ej.ClientID)
		}
		rt, rerr := r.lookupFunctionRuntime(ctx, fn.ID, nil)
		if rerr != nil {
			return "", nil, nil, nil, rerr
		}
		tpl := r.runnerURLs.For(rt)
		if strings.TrimSpace(tpl) == "" {
			return "", nil, nil, nil, fmt.Errorf("processmanager: FC_FUNCTIONS_RUNNER_URL is not configured for function %s", fn.Address)
		}
		path := ej.Path
		if strings.TrimSpace(path) == "" {
			path = "/"
		}
		targetURL = function.TargetURL(tpl, fn.RunnerPool(), fn.Address, path)
		if poolID == nil {
			if p, perr := r.findVisiblePool(ctx, fn.DispatchPoolCode(), fn.ClientID); perr == nil && p != nil {
				pid := p.ID
				poolID = &pid
			}
		}
		if connID == nil && saID == nil {
			if fn.ServiceAccountID != nil && *fn.ServiceAccountID != "" {
				sa := *fn.ServiceAccountID
				saID = &sa
			} else if r.repos.serviceAccountRepo != nil {
				if firstSA, serr := r.repos.serviceAccountRepo.FindFirstByApplicationID(ctx, fn.ApplicationID); serr == nil && firstSA != nil {
					sa := firstSA.ID
					saID = &sa
				}
			}
		}
	default:
		appCode := jobApp
		if conn != nil && conn.ApplicationCode != nil && *conn.ApplicationCode != "" {
			appCode = *conn.ApplicationCode
		}
		if appCode == "" {
			appCode = mgrApp
		}
		baseURL, berr := r.lookupAppBaseURL(ctx, "", appCode)
		if berr != nil {
			return "", nil, nil, nil, berr
		}
		if baseURL != "" {
			path := ej.Path
			if strings.TrimSpace(path) == "" {
				path = "/webhooks/flowcatalyst"
			}
			targetURL = joinBaseAndPath(baseURL, path)
		}
	}

	if err := r.checkSigner(ctx, ej, saID); err != nil {
		return "", nil, nil, nil, err
	}
	return targetURL, connID, poolID, saID, nil
}

func joinBaseAndPath(base, path string) string {
	base = strings.TrimRight(strings.TrimSpace(base), "/")
	path = strings.TrimSpace(path)
	if path == "" {
		return base
	}
	if !strings.HasPrefix(path, "/") {
		path = "/" + path
	}
	return base + path
}

type pmEmittedDomainEvent struct {
	id            string
	eventType     string
	source        string
	subject       string
	occurredAt    time.Time
	correlationID string
	causationID   string
	clientID      string
	data          json.RawMessage
}

func (e pmEmittedDomainEvent) EventID() string       { return e.id }
func (e pmEmittedDomainEvent) EventType() string     { return e.eventType }
func (e pmEmittedDomainEvent) SpecVersion() string   { return "1.0" }
func (e pmEmittedDomainEvent) Source() string        { return e.source }
func (e pmEmittedDomainEvent) Subject() string       { return e.subject }
func (e pmEmittedDomainEvent) Time() time.Time       { return e.occurredAt }
func (e pmEmittedDomainEvent) PrincipalID() string   { return "" }
func (e pmEmittedDomainEvent) CorrelationID() string { return e.correlationID }
func (e pmEmittedDomainEvent) CausationID() string   { return e.causationID }
func (e pmEmittedDomainEvent) ExecutionID() string   { return "" }
func (e pmEmittedDomainEvent) MessageGroup() string  { return "" }
func (e pmEmittedDomainEvent) EventClientID() string { return e.clientID }
func (e pmEmittedDomainEvent) ToDataJSON() ([]byte, error) {
	if len(e.data) == 0 {
		return []byte(`{}`), nil
	}
	return e.data, nil
}

var _ usecase.DomainEvent = pmEmittedDomainEvent{}

func newPMEventWriter(sink *platformsink.Sink) func(ctx context.Context, tx pgx.Tx, ev processmanager.EmittedEvent) error {
	return func(ctx context.Context, tx pgx.Tx, ev processmanager.EmittedEvent) error {
		if sink == nil || tx == nil {
			return errors.New("processmanager: platform event sink requires an open transaction")
		}
		evID := strings.TrimSpace(ev.EventID)
		if evID == "" || len(evID) > 13 {
			evID = tsid.GenerateUntyped()
		}
		subj := ev.Subject
		if subj == "" {
			subj = "process-manager.instance"
		}
		return sink.WriteEventTx(ctx, tx, pmEmittedDomainEvent{
			id:            evID,
			eventType:     ev.EventType,
			source:        "process-manager",
			subject:       subj,
			occurredAt:    time.Now().UTC(),
			correlationID: ev.CorrelationID,
			causationID:   ev.CausationID,
			clientID:      ev.ClientID,
			data:          ev.Data,
		})
	}
}
