package operations

import (
	"context"
	"encoding/json"
	"slices"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/logres/internal/functions/abi"
	"github.com/logres-io/logres/internal/platform/function"
	"github.com/logres-io/logres/internal/platform/processmanager"
)

// CheckFunctionManagers applies the registration rules to the managers a
// function version declares, before a promote registers them: each code names
// the function's application, a client's function serves only that client (and
// replaces no manager that serves others), and every account that would sign
// is the application's or the function's own.
func CheckFunctionManagers(ctx context.Context, repo *processmanager.Repository, guard Guard, f *function.Function, entries []abi.ProcessManagerDescribe) error {
	for _, entry := range entries {
		var g processmanager.Graph
		if err := json.Unmarshal(entry.Graph, &g); err != nil {
			return usecase.BusinessRule("INVALID_PROCESS_MANAGER", "decode processManager graph for "+entry.EndpointPath+": "+err.Error())
		}
		g.Normalize()
		if err := g.Validate(); err != nil {
			return usecase.BusinessRule("INVALID_PROCESS_MANAGER", err.Error())
		}
		if processmanager.CodeApplication(g.Code) != f.ApplicationCode {
			return usecase.Authorization("PROCESS_MANAGER_NOT_ALLOWED",
				"function "+f.Address+" may declare only process managers of its own application "+f.ApplicationCode+", not "+g.Code)
		}
		d := Definition{Graph: g, ApplicationID: f.ApplicationID, ApplicationCode: f.ApplicationCode}
		if f.ServiceAccountID != nil {
			d.OwnAccountID = *f.ServiceAccountID
		}
		if f.ClientID != nil && *f.ClientID != "" {
			if g.Availability == processmanager.AvailabilityGlobal {
				return usecase.Authorization("PROCESS_MANAGER_NOT_ALLOWED",
					"function "+f.Address+" belongs to one client; its process manager "+g.Code+" cannot be GLOBAL (the default): name the client in clientCodes")
			}
			d.ClientIDs = []string{*f.ClientID}
			existing, err := repo.FindManagerByCode(ctx, g.Code)
			if err != nil {
				return usecase.Internal("REPO", "find process manager failed", err)
			}
			if existing != nil && (existing.Availability == processmanager.AvailabilityGlobal ||
				slices.ContainsFunc(existing.ScopedClientIDs, func(id string) bool { return id != *f.ClientID })) {
				return usecase.Authorization("PROCESS_MANAGER_NOT_ALLOWED",
					"process manager "+g.Code+" also serves other clients; function "+f.Address+" may not replace it")
			}
		}
		var err error
		if d.Approved, err = approvedCodes(ctx, repo, g); err != nil {
			return err
		}
		if err := guard.CheckDispatches(ctx, d); err != nil {
			return err
		}
	}
	return nil
}
