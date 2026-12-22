//go:build integration

package operations_test

import (
	"context"
	"encoding/json"
	"testing"

	"github.com/stretchr/testify/require"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/logres/internal/functions/abi"
	"github.com/logres-io/logres/internal/platform/application"
	"github.com/logres-io/logres/internal/platform/connection"
	"github.com/logres-io/logres/internal/platform/function"
	pm "github.com/logres-io/logres/internal/platform/processmanager"
	"github.com/logres-io/logres/internal/platform/processmanager/operations"
	"github.com/logres-io/logres/internal/platform/serviceaccount"
	"github.com/logres-io/logres/internal/testpg"
)

func TestMain(m *testing.M) { testpg.RunMain(m) }

func TestCheckFunctionManagers(t *testing.T) {
	pool := testpg.Pool(t)
	ctx := context.Background()
	apps := application.NewRepository(pool)
	repo := pm.NewRepository(pool)
	guard := operations.Guard{
		Apps: apps, Connections: connection.NewRepository(pool),
		Accounts: serviceaccount.NewRepository(pool), Functions: function.NewRepository(pool),
	}
	appID := testpg.EnsureApplication(t, "pmfn-a")
	testpg.EnsureApplication(t, "pmfn-b")
	client, otherClient := "clt_pmfn_a", "clt_pmfn_b"

	graph := func(code string, av pm.Availability, emits string) pm.Graph {
		g := pm.Graph{
			SchemaVersion: 1, Code: code, Name: "x", Availability: av, InitialState: "open",
			States: map[string]pm.StateSpec{"open": {}, "done": {Terminal: true, Outcome: pm.InstanceCompleted}},
			Triggers: []pm.TriggerSpec{{
				EventType: "pmfn-a:s:o:placed", From: []string{pm.FromStart}, WhenMissing: pm.WhenMissingStart, Mode: pm.TriggerModeDeclarative,
				Correlate:  []pm.CorrelationExtractor{{Key: "id", Path: "$.id"}},
				Transition: &pm.DeclarativeTransition{To: "done", Dispatch: []pm.DeclarativeJob{{Code: emits}}},
			}},
		}
		if av == pm.AvailabilityClientScoped {
			g.ClientCodes = []string{"acme"}
		}
		g.Normalize()
		require.NoError(t, g.Validate())
		return g
	}
	shared := graph("pmfn-a:s:shared", pm.AvailabilityClientScoped, "pmfn-a:go")
	_, err := repo.RegisterManagerVersion(ctx, &pm.Manager{
		Code: shared.Code, ApplicationID: appID, ApplicationCode: "pmfn-a",
		ExecutorKind: pm.ExecutorDeclarative, ScopedClientIDs: []string{client, otherClient},
	}, shared, nil)
	require.NoError(t, err)

	for _, tc := range []struct {
		name   string
		g      pm.Graph
		client *string
		want   string
	}{
		{"its own application's", graph("pmfn-a:s:f", pm.AvailabilityClientScoped, "pmfn-a:go"), &client, ""},
		{"GLOBAL from a client-less function", graph("pmfn-a:s:f", pm.AvailabilityGlobal, "pmfn-a:go"), nil, ""},
		{"another application's code", graph("pmfn-b:s:f", pm.AvailabilityClientScoped, "pmfn-a:go"), &client, "PROCESS_MANAGER_NOT_ALLOWED"},
		{"GLOBAL from a client's function", graph("pmfn-a:s:f", pm.AvailabilityGlobal, "pmfn-a:go"), &client, "PROCESS_MANAGER_NOT_ALLOWED"},
		{"replacing one that serves other clients", shared, &client, "PROCESS_MANAGER_NOT_ALLOWED"},
		{"signed as another application", graph("pmfn-a:s:f", pm.AvailabilityClientScoped, "pmfn-b:go"), &client, operations.DispatchSignerNotAllowed},
	} {
		t.Run(tc.name, func(t *testing.T) {
			raw, err := json.Marshal(tc.g)
			require.NoError(t, err)
			err = operations.CheckFunctionManagers(ctx, repo, guard,
				&function.Function{ApplicationID: appID, ApplicationCode: "pmfn-a", Address: "pmfn-a.f", ClientID: tc.client},
				[]abi.ProcessManagerDescribe{{EndpointPath: "/pm", Graph: raw}})
			if tc.want == "" {
				require.NoError(t, err)
				return
			}
			testpg.RequireUsecaseError(t, err, usecase.KindAuthorization, tc.want)
		})
	}
}
