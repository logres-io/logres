// Package operations holds the process manager use cases: registering a
// manager and saving scenarios, with the rules about who may define what and
// whose service account signs the jobs a manager emits.
package operations

import (
	"context"
	"slices"
	"strings"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/application"
	"github.com/logres-io/logres/internal/platform/connection"
	"github.com/logres-io/logres/internal/platform/function"
	"github.com/logres-io/logres/internal/platform/processmanager"
	"github.com/logres-io/logres/internal/platform/serviceaccount"
	saops "github.com/logres-io/logres/internal/platform/serviceaccount/operations"
	"github.com/logres-io/logres/internal/platform/shared/auth"
)

const (
	// DispatchNotAllowed (403) is a scenario allowing the code of an
	// application the caller cannot act for.
	DispatchNotAllowed = "DISPATCH_CODE_NOT_ALLOWED"
	// DispatchSignerNotAllowed (403) is a target signed by an account the
	// manager may not sign as.
	DispatchSignerNotAllowed = "DISPATCH_SIGNER_NOT_ALLOWED"
)

// Guard decides whether a definition's dispatches may be signed by the
// accounts that would sign them. The platform signs each emitted job, so
// whoever writes the definition writes payloads that receivers trust as the
// signing application's.
type Guard struct {
	Apps        *application.Repository
	Connections *connection.Repository
	Accounts    *serviceaccount.Repository
	Functions   *function.Repository
}

// Definition is a manager whose dispatches are checked.
type Definition struct {
	Graph           processmanager.Graph
	ApplicationID   string
	ApplicationCode string
	// ClientIDs are the clients the manager is scoped to; empty for GLOBAL.
	ClientIDs []string
	// OwnAccountID is the service account of the function that runs the
	// manager, "" for none.
	OwnAccountID string
	// Approved are the allowedDispatchCodes of the manager's scenario.
	Approved []string
	// Caller must itself be allowed to use each signing account
	// (saops.MayWieldServiceAccount, MayWieldApplicationIdentity). Nil for a
	// manager a function declares: promoting a function is authorised on its
	// own, and gives it its application's identity.
	Caller *auth.AuthContext
}

// CheckDispatches refuses a definition whose jobs would be signed by an
// account it may not sign as (processmanager.JobSigning). A connection that
// does not exist yet is not refused here (the job is, when it is emitted).
func (g Guard) CheckDispatches(ctx context.Context, d Definition) error {
	for _, code := range d.Graph.AllEmittedDispatchCodes() {
		dt, ok := d.Graph.DispatchTargetFor(code)
		if !ok {
			dt = processmanager.DispatchTargetSpec{Code: code}
		}
		if err := g.checkTarget(ctx, d, dt); err != nil {
			return err
		}
	}
	return nil
}

func (g Guard) checkTarget(ctx context.Context, d Definition, dt processmanager.DispatchTargetSpec) error {
	job := processmanager.JobSigning{
		ManagerApp: d.ApplicationCode, ManagerAppID: d.ApplicationID, OwnAccountID: d.OwnAccountID,
		Code: dt.Code, CodeAppID: d.ApplicationID,
		Allowed: slices.Contains(d.Approved, dt.Code), TargetURL: dt.TargetURL,
	}
	if codeApp := processmanager.CodeApplication(dt.Code); codeApp != d.ApplicationCode {
		app, err := g.application(ctx, codeApp)
		if err != nil {
			return err
		}
		job.CodeAppID = ""
		if app != nil {
			job.CodeAppID = string(app.ID)
		}
	}
	// The order the target resolver takes them in: a connection's account, a
	// function's, then the account of the application the code names.
	switch {
	case strings.TrimSpace(dt.Connection) != "":
		signed, err := g.checkConnection(ctx, d, job, strings.TrimSpace(dt.Connection), d.ClientIDs)
		if err != nil || signed {
			return err
		}
	case strings.TrimSpace(dt.TargetURL) == "" && strings.TrimSpace(dt.Function) != "":
		if err := g.checkFunction(ctx, job, strings.TrimSpace(dt.Function)); err != nil {
			return err
		}
	default:
		if err := refuse(job, nil); err != nil {
			return err
		}
	}
	return d.callerMaySignAsApplication()
}

func refuse(job processmanager.JobSigning, s *serviceaccount.Signer) error {
	if p := job.Problem(s); p != "" {
		return usecase.Authorization(DispatchSignerNotAllowed, "this process manager may not send "+job.Code+": "+p)
	}
	return nil
}

// CheckExecutor applies the same rules to the calls the platform makes to a
// REMOTE_HTTP or SELF_HOSTED manager's own endpoint, which are signed by its
// connection's account or its application's.
func (g Guard) CheckExecutor(ctx context.Context, d Definition, connectionCode *string) error {
	if connectionCode != nil && strings.TrimSpace(*connectionCode) != "" {
		// The call is the manager's own work, as a job of its own code is.
		own := processmanager.JobSigning{ManagerApp: d.ApplicationCode, ManagerAppID: d.ApplicationID, Code: d.Graph.Code}
		signed, err := g.checkConnection(ctx, d, own, strings.TrimSpace(*connectionCode), nil)
		if err != nil || signed {
			return err
		}
	}
	return d.callerMaySignAsApplication()
}

func (d Definition) callerMaySignAsApplication() error {
	if d.Caller == nil {
		return nil
	}
	return saops.MayWieldApplicationIdentity(d.Caller, d.ApplicationID)
}

// checkConnection checks every connection the code can resolve to for the
// manager's clients. signed reports that each lookup found one with an
// account, so the application's own account never signs instead.
func (g Guard) checkConnection(ctx context.Context, d Definition, job processmanager.JobSigning, code string, clientIDs []string) (signed bool, err error) {
	if g.Connections == nil || g.Accounts == nil {
		return false, usecase.Internal("GUARD_UNWIRED", "the connection and service account repositories are not configured", nil)
	}
	clients := []*string{nil}
	if len(clientIDs) > 0 {
		clients = nil
		for i := range clientIDs {
			clients = append(clients, &clientIDs[i])
		}
	}
	signed = true
	var checked []string
	for _, client := range clients {
		conn, err := FindVisibleConnection(ctx, g.Connections, code, d.ApplicationCode, client)
		if err != nil {
			return false, usecase.Internal("REPO", "find connection failed", err)
		}
		if conn == nil {
			signed = false
			continue
		}
		id := strings.TrimSpace(conn.ServiceAccountID)
		if id == "" {
			signed = false
			if err := refuse(job, nil); err != nil {
				return false, err
			}
			continue
		}
		if slices.Contains(checked, id) {
			continue
		}
		checked = append(checked, id)
		if err := g.checkAccount(ctx, job, id); err != nil {
			return false, err
		}
		if d.Caller != nil {
			if _, err := saops.RequireWieldableAccount(ctx, g.Accounts, id); err != nil {
				return false, err
			}
		}
	}
	return signed, nil
}

func (g Guard) checkFunction(ctx context.Context, job processmanager.JobSigning, address string) error {
	if g.Functions == nil {
		return usecase.Internal("GUARD_UNWIRED", "the function repository is not configured", nil)
	}
	fn, err := g.Functions.FindByAddress(ctx, address)
	if err != nil {
		return usecase.Internal("REPO", "find function failed", err)
	}
	if fn == nil {
		return nil
	}
	if fn.ServiceAccountID != nil && *fn.ServiceAccountID != "" {
		return g.checkAccount(ctx, job, *fn.ServiceAccountID)
	}
	// Signed by whichever account of its application is the oldest.
	appID := ids.ApplicationID(fn.ApplicationID)
	return refuse(job, &serviceaccount.Signer{Code: "of application " + fn.ApplicationCode, ApplicationID: &appID})
}

func (g Guard) checkAccount(ctx context.Context, job processmanager.JobSigning, accountID string) error {
	if g.Accounts == nil {
		return usecase.Internal("GUARD_UNWIRED", "the service account repository is not configured", nil)
	}
	signer, err := g.Accounts.FindSigner(ctx, accountID)
	if err != nil {
		return usecase.Internal("REPO", "find service account failed", err)
	}
	return refuse(job, signer)
}

func (g Guard) application(ctx context.Context, code string) (*application.Application, error) {
	if g.Apps == nil {
		return nil, usecase.Internal("GUARD_UNWIRED", "the application repository is not configured", nil)
	}
	app, err := g.Apps.FindByCode(ctx, code)
	if err != nil {
		return nil, usecase.Internal("REPO", "find_application_by_code failed", err)
	}
	return app, nil
}

// FindVisibleConnection is the connection a manager of appCode reaches by
// code for a client: its application's (the client's, then the client-less
// one), else a shared one in the same order. Nil when there is none.
func FindVisibleConnection(ctx context.Context, repo *connection.Repository, code, appCode string, clientID *string) (*connection.Connection, error) {
	apps := []*string{nil}
	if appCode != "" {
		apps = []*string{&appCode, nil}
	}
	clients := []*string{nil}
	if clientID != nil && *clientID != "" {
		clients = []*string{clientID, nil}
	}
	for _, app := range apps {
		for _, clt := range clients {
			c, err := repo.FindByCode(ctx, code, app, clt)
			if err != nil || c != nil {
				return c, err
			}
		}
	}
	return nil, nil
}
