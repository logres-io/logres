package login

import (
	"errors"
	"net/http"
	"net/http/httptest"
	"strings"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/auth/mfatoken"
	"github.com/logres-io/logres/internal/platform/mfa"
)

const enrollConfirmPath = "/auth/2fa/enroll/totp/confirm"

func setHash(rig *flowRig, hash string) {
	p := rig.tf.Principals.(flowPrincipals)["prn_ann"]
	p.UserIdentity.PasswordHash = &hash
}

// An enroll token issued under one password enrols nothing once it has changed
// (within the same second too).
func TestEnrollTokenIsDeadAfterAPasswordReset(t *testing.T) {
	rig := newFlowRig(t, "TOTP")
	setHash(rig, "old-hash")
	old := "old-hash"
	enroll, err := rig.issuer.MintBound("prn_ann", mfatoken.PurposeEnroll, time.Minute, &old)
	require.NoError(t, err)
	body := `{"enrollToken":"` + enroll + `","code":"111111"}`

	setHash(rig, "new-hash") // the reset
	rec := rig.post(enrollConfirmPath, body)
	assert.Equal(t, http.StatusUnauthorized, rec.Code, rec.Body.String())
	noSessionCookie(t, rec)
	assert.Empty(t, rig.mfa.calls, "nothing was enrolled")
}

func TestCompleteEnrollmentHonoursAForcedPasswordChange(t *testing.T) {
	rig := newFlowRig(t, "TOTP")
	rig.tf.Principals.(flowPrincipals)["prn_ann"].UserIdentity.PasswordChangeRequired = true
	rec := rig.post(enrollConfirmPath, `{"enrollToken":"`+rig.token(t, mfatoken.PurposeEnroll)+`","code":"111111"}`)
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	assert.Contains(t, rec.Body.String(), `"status":"password_change_required"`)
	noSessionCookie(t, rec)
}

// A failed domain-policy lookup refuses the sign-in decision and the enrolment.
func TestPolicyLookupFailureFailsClosed(t *testing.T) {
	rig := newFlowRig(t, "TOTP")
	enroll := rig.token(t, mfatoken.PurposeEnroll)
	rig.tf.Policy = flowPolicy{err: errors.New("database down")}
	p := rig.tf.Principals.(flowPrincipals)["prn_ann"]

	_, err := rig.tf.Decide(httptest.NewRequest(http.MethodPost, "/auth/login", strings.NewReader("")), p)
	assert.Error(t, err, "not 'no second factor needed'")
	_, err = rig.tf.BeginEnrollment(t.Context(), enroll, mfa.MethodTOTP)
	assert.Error(t, err)
	assert.Empty(t, rig.mfa.calls)
}

const verifyPath = "/auth/2fa/verify"

// A pending (challenge) token is bound to the password too.
func TestPendingTokenIsDeadAfterAPasswordReset(t *testing.T) {
	rig := newFlowRig(t, "TOTP")
	rig.mfa.confirmed["prn_ann"] = []mfa.MethodType{mfa.MethodTOTP}
	setHash(rig, "old-hash")
	p := rig.tf.Principals.(flowPrincipals)["prn_ann"]
	d, err := rig.tf.Decide(httptest.NewRequest(http.MethodPost, "/auth/login", nil), p)
	require.NoError(t, err)
	require.Equal(t, ChallengeOwed, d.Kind)

	setHash(rig, "new-hash") // the reset
	rec := rig.post(verifyPath, `{"mfaToken":"`+d.Token+`","method":"TOTP","code":"123456"}`)
	assert.Equal(t, http.StatusUnauthorized, rec.Code, rec.Body.String())
	noSessionCookie(t, rec)
	assert.Empty(t, rig.mfa.calls, "no code was checked")
}

// An account with no password hash still completes its challenge.
func TestPendingTokenWorksForAnAccountWithoutAPassword(t *testing.T) {
	rig := newFlowRig(t, "TOTP")
	rig.mfa.confirmed["prn_ann"] = []mfa.MethodType{mfa.MethodTOTP}
	p := rig.tf.Principals.(flowPrincipals)["prn_ann"]
	require.Nil(t, p.UserIdentity.PasswordHash)
	d, err := rig.tf.Decide(httptest.NewRequest(http.MethodPost, "/auth/login", nil), p)
	require.NoError(t, err)

	// Verify itself: the rig has no provider to mint the session that follows.
	got, err := rig.tf.Verify(httptest.NewRecorder(), httptest.NewRequest(http.MethodPost, verifyPath, nil),
		d.Token, string(mfa.MethodTOTP), "123456", false)
	require.NoError(t, err)
	assert.Equal(t, p.ID, got.ID)
}
