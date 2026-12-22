//go:build integration

package fieldauth

import (
	"net/http"
	"testing"

	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/fieldidentity"
)

// The client requires enrolled devices, one application does not: a worker who
// signed in to it from an unenrolled key changes the PIN from that key. The
// other application's rule still stands.
func TestPINChangeFollowsTheApplicationsDeviceRule(t *testing.T) {
	e := newEnv(t, envOpts{limits: roomyLimits()})
	e.worker("pc-1", goodPIN, false, e.codeA)
	e.policy("require_enrolled_device", true)
	e.override(t, e.appA, map[fieldidentity.PolicyMember]any{fieldidentity.MemberRequireEnrolledDevice: false})
	d := e.newDevice() // never enrolled

	in := mustLoginUn(t, d, e.codeA, "pc-1", goodPIN)
	r := d.callBearer("/field/auth/pin", map[string]any{"currentPin": goodPIN, "newPin": "739204"}, in.access)
	require.Equal(t, http.StatusNoContent, r.Code, r.Body.String())
}
