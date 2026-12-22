package processmanager

import (
	"testing"

	"github.com/stretchr/testify/assert"

	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/serviceaccount"
)

func TestJobSigningProblem(t *testing.T) {
	signer := func(app string) *serviceaccount.Signer {
		s := &serviceaccount.Signer{ID: "sac_" + app, Code: app + "-sa"}
		if app != "" {
			id := ids.ApplicationID("app_" + app)
			s.ApplicationID = &id
		}
		return s
	}
	const own, other = "orders:notify", "billing:charge"
	for _, tc := range []struct {
		name    string
		code    string
		signer  *serviceaccount.Signer
		allowed bool
		url     string
		ok      bool
	}{
		{"own code, own application signs", own, nil, false, "", true},
		{"own code to any address", own, nil, false, "https://x.example", true},
		{"own code, own named account", own, signer("orders"), false, "", true},
		{"own code signed as another application", own, signer("billing"), false, "", false},
		{"own code signed as another application, code listed", own, signer("billing"), true, "", false},
		{"own code signed by a shared account", own, signer(""), false, "", false},
		{"other code signed as that application", other, nil, false, "", false},
		{"other code its scenario allows", other, nil, true, "", true},
		{"other code allowed, sent elsewhere", other, nil, true, "https://x.example", false},
		{"other code, own named account", other, signer("orders"), false, "https://x.example", true},
		{"other code, that application's named account", other, signer("billing"), false, "", false},
		{"other code allowed, that application's named account", other, signer("billing"), true, "", true},
		{"other code allowed, that account, sent elsewhere", other, signer("billing"), true, "https://x.example", false},
		{"other code allowed, a third application's account", other, signer("stock"), true, "", false},
	} {
		t.Run(tc.name, func(t *testing.T) {
			j := JobSigning{ManagerApp: "orders", ManagerAppID: "app_orders", Code: tc.code, Allowed: tc.allowed, TargetURL: tc.url}
			j.CodeAppID = "app_" + CodeApplication(tc.code)
			assert.Equal(t, tc.ok, j.Problem(tc.signer) == "", j.Problem(tc.signer))
		})
	}
	j := JobSigning{ManagerApp: "orders", ManagerAppID: "app_orders", OwnAccountID: "sac_", Code: own}
	assert.Empty(t, j.Problem(signer("")), "the account of the function that runs the manager")
	j = JobSigning{ManagerApp: "orders", ManagerAppID: "app_orders", Code: "ghost:do", Allowed: true}
	assert.NotEmpty(t, j.Problem(signer("")), "an unknown application's code borrows no account")
}
