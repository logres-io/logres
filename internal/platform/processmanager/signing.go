package processmanager

import (
	"context"
	"fmt"
	"slices"
	"strings"

	"github.com/jackc/pgx/v5"

	"github.com/logres-io/logres/internal/platform/serviceaccount"
)

// CodeApplication is the application a code belongs to: its first segment.
func CodeApplication(code string) string {
	app, _, _ := strings.Cut(code, ":")
	return app
}

// JobSigning is one job a Process Manager emits, seen as work the platform
// will sign. The receiver trusts the job as the signing account's, and its
// payload is whatever the manager's author wrote, so the question is always
// whose account that is.
type JobSigning struct {
	// ManagerApp and ManagerAppID are the application the manager's code names.
	ManagerApp   string
	ManagerAppID string
	// OwnAccountID is the account of the function that runs the manager, "" for
	// none.
	OwnAccountID string
	Code         string
	// CodeAppID is the application Code names, "" when it does not exist.
	CodeAppID string
	// Allowed reports that the manager's scenario lists Code in its
	// allowedDispatchCodes. Listing another application's code needs access to
	// that application, so it is that application's consent.
	Allowed   bool
	TargetURL string
}

// Problem reports why the job may not be signed by s, or "" when it may. s
// nil means no account is named, and the job is signed by an account of the
// application Code names (internal/server/delivery_creds.go, step 3).
//
// The manager's own accounts (serviceaccount.SigningIdentity, the rule
// functions follow) may sign any job. The accounts of another application may
// sign only a job whose code is that application's and Allowed, and only to
// that application's own address: a targetUrl would send its credentials
// wherever the manager's author likes. Nothing else may.
func (j JobSigning) Problem(s *serviceaccount.Signer) string {
	other := CodeApplication(j.Code) != j.ManagerApp
	if s == nil {
		if !other {
			return ""
		}
	} else {
		p := serviceaccount.SigningIdentity{ApplicationID: j.ManagerAppID, OwnAccountID: j.OwnAccountID}.SigningProblem(s)
		if p == "" {
			return ""
		}
		if !other || j.CodeAppID == "" || s.ApplicationID == nil || string(*s.ApplicationID) != j.CodeAppID {
			return p
		}
	}
	codeApp := CodeApplication(j.Code)
	if !j.Allowed {
		return "job " + j.Code + " would be signed as application " + codeApp +
			"; the manager's scenario must list the code in allowedDispatchCodes, or the target must name a connection that signs as " + j.ManagerApp
	}
	if strings.TrimSpace(j.TargetURL) != "" {
		return "job " + j.Code + " is signed as application " + codeApp +
			", so it goes to that application's own address; remove its targetUrl"
	}
	return ""
}

// checkOutputs marks each job a transition is about to emit with what the
// target resolver needs to apply JobSigning.Problem: whether the scenario
// allows the code, and the function that runs the manager. It reads inside
// the transition's transaction. It refuses an event of another application's
// type, which would have the effects of one that application published.
func (c *Coordinator) checkOutputs(ctx context.Context, tx pgx.Tx, mgr Manager, g Graph, jobs []EmittedJob, events []EmittedEvent) error {
	managerApp := CodeApplication(mgr.Code)
	for _, ev := range events {
		if CodeApplication(ev.EventType) != managerApp {
			return fmt.Errorf("processmanager: manager %s may not emit event type %s: it belongs to another application", mgr.Code, ev.EventType)
		}
	}
	var allowed []string
	if g.ScenarioCode != "" && slices.ContainsFunc(jobs, func(j EmittedJob) bool { return CodeApplication(j.Code) != managerApp }) {
		sc, err := c.Repo.findScenarioQ(ctx, tx, g.ScenarioCode)
		if err != nil {
			return err
		}
		if sc != nil {
			allowed = sc.AllowedDispatchCodes
		}
	}
	for i := range jobs {
		jobs[i].Allowed = slices.Contains(allowed, jobs[i].Code)
		jobs[i].FunctionID = mgr.FunctionID
	}
	return nil
}
