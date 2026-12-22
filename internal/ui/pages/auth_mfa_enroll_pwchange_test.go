package pages

import (
	"net/http"
	"net/url"
	"testing"

	"github.com/stretchr/testify/assert"
)

// Enrolling a factor does not skip a forced password change: the page goes on
// to the change step, with no session.
func TestEnrollPageHonoursAForcedPasswordChange(t *testing.T) {
	h := newMFAHarness()
	h.policy.ev = mfaRequired(false, "TOTP")
	h.users["prn_ann"].UserIdentity.PasswordChangeRequired = true
	h.mfa.totpConfirm = "111111"
	h.build().Upstream = http.NotFoundHandler()

	rec := h.serve(t, nil, mfaPost("/ui/auth/2fa/enroll/totp/confirm", url.Values{"code": {"111111"}}, enrollCk("prn_ann")))

	assert.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	assert.Contains(t, rec.Body.String(), "passwordChangeToken")
	assert.Nil(t, mfaCookie(rec, "fc_session"))
}
