//go:build integration

package login

import (
	"bytes"
	"context"
	"encoding/json"
	"errors"
	"net/http"
	"net/http/httptest"
	"regexp"
	"strings"
	"testing"
	"time"

	"github.com/go-chi/chi/v5"
	"github.com/pquerna/otp/totp"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/auth/twofa"
	"github.com/logres-io/logres/internal/platform/emaildomainmapping"
	"github.com/logres-io/logres/internal/platform/mfa"
	"github.com/logres-io/logres/internal/platform/principal"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/platform/shared/email"
	"github.com/logres-io/logres/internal/platform/shared/encryption"
	"github.com/logres-io/logres/internal/testpg"
)

const (
	factorPassword = "FirstPass-2026!"
	factorNewPass  = "SecondPass-2026!"
)

// pinMail keeps the last PIN mailed to each address.
type pinMail map[string]string

var mailedPin = regexp.MustCompile(`>\s*(\d{6})\s*<`)

func (m pinMail) Send(_ context.Context, msg email.Message) error {
	if got := mailedPin.FindStringSubmatch(msg.HTMLBody); got != nil {
		m[msg.To] = got[1]
	}
	return nil
}

// factorRig is the login endpoint over the real principal and 2FA stores, with
// the domain's 2FA policy under the test's control.
type factorRig struct {
	*forceChangeRig
	ep   *Endpoint
	mail pinMail
}

func newFactorRig(t *testing.T, ev twofa.Eval) *factorRig {
	t.Helper()
	base := newForceChangeRig(t)
	rawKey, err := encryption.GenerateKey()
	require.NoError(t, err)
	enc, err := encryption.New(rawKey)
	require.NoError(t, err)
	mail := pinMail{}
	pool := testpg.Pool(t)
	base.mfaSvc = mfa.NewService(mfa.NewRepository(pool), enc, mail, mfa.DefaultConfig())
	rig := &factorRig{forceChangeRig: base, mail: mail}
	cfg := base.cfg
	cfg.MFA = base.mfaSvc
	rig.ep = New(cfg)
	rig.setPolicy(ev, nil)
	r := chi.NewRouter()
	rig.ep.RegisterRoutes(r)
	rig.router = r
	return rig
}

func (rig *factorRig) setPolicy(ev twofa.Eval, err error) {
	rig.ep.tf.Policy = flowPolicy{ev: ev, err: err}
}

func policy(require2FA bool, rememberDays int, methods ...string) twofa.Eval {
	return twofa.Eval{Internal: true, Mapping: &emaildomainmapping.EmailDomainMapping{
		Require2FA: require2FA, Allowed2FAMethods: methods,
		RememberDeviceEnabled: rememberDays > 0, RememberDeviceDays: rememberDays,
	}}
}

// send posts body to path as p's session (nil: nobody), with cookies.
func (rig *factorRig) send(t *testing.T, p *principal.Principal, path string, body any, cookies ...*http.Cookie) (*httptest.ResponseRecorder, map[string]any) {
	t.Helper()
	b, err := json.Marshal(body)
	require.NoError(t, err)
	req := httptest.NewRequest(http.MethodPost, path, bytes.NewReader(b))
	req.Header.Set("Content-Type", "application/json")
	req.Header.Set("User-Agent", "acme-browser")
	for _, c := range cookies {
		req.AddCookie(c)
	}
	if p != nil {
		req = req.WithContext(auth.WithContext(req.Context(), &auth.AuthContext{PrincipalID: p.ID.String()}))
	}
	rec := httptest.NewRecorder()
	rig.router.ServeHTTP(rec, req)
	var out map[string]any
	require.NoError(t, json.Unmarshal(rec.Body.Bytes(), &out), rec.Body.String())
	return rec, out
}

// totpAt is secret's code offset steps from now. It first waits out the end of
// a time step, so the codes of one test are not split across a boundary.
func totpAt(t *testing.T, secret string, offset int) string {
	t.Helper()
	if left := 30 - time.Now().Unix()%30; left <= 5 {
		time.Sleep(time.Duration(left) * time.Second)
	}
	code, err := totp.GenerateCode(secret, time.Now().Add(time.Duration(offset)*30*time.Second))
	require.NoError(t, err)
	return code
}

// enrolTOTP confirms an authenticator with the previous step's code: a step is
// accepted once, so the current one stays free for the test.
func (rig *factorRig) enrolTOTP(t *testing.T, p *principal.Principal) (secret string) {
	t.Helper()
	enr, err := rig.mfaSvc.BeginTOTPEnrollment(t.Context(), p.ID.String(), "acme")
	require.NoError(t, err)
	ok, err := rig.mfaSvc.ConfirmTOTPEnrollment(t.Context(), p.ID.String(), totpAt(t, enr.Secret, -1))
	require.NoError(t, err)
	require.True(t, ok)
	return enr.Secret
}

func (rig *factorRig) enrolEmail(t *testing.T, p *principal.Principal) {
	t.Helper()
	require.NoError(t, rig.mfaSvc.BeginEmailEnrollment(t.Context(), p.ID.String(), p.UserIdentity.Email))
	ok, err := rig.mfaSvc.ConfirmEmailEnrollment(t.Context(), p.ID.String(), rig.mail[p.UserIdentity.Email])
	require.NoError(t, err)
	require.True(t, ok)
}

// changePassword returns the answer's code ("" when it was changed) and checks
// it against the stored password.
func (rig *factorRig) changePassword(t *testing.T, p *principal.Principal, current, next, code string) string {
	t.Helper()
	before, err := rig.principals.FindByID(t.Context(), p.ID)
	require.NoError(t, err)
	rec, body := rig.send(t, p, "/auth/change-password", map[string]any{"currentPassword": current, "newPassword": next, "code": code})
	after, err := rig.principals.FindByID(t.Context(), p.ID)
	require.NoError(t, err)
	if rec.Code == http.StatusOK {
		assert.NotEqual(t, *before.UserIdentity.PasswordHash, *after.UserIdentity.PasswordHash)
		return ""
	}
	assert.Equal(t, http.StatusBadRequest, rec.Code, rec.Body.String())
	assert.Equal(t, *before.UserIdentity.PasswordHash, *after.UserIdentity.PasswordHash, "a refused change altered the password")
	refusal, _ := body["code"].(string)
	require.NotEmpty(t, refusal)
	return refusal
}

// With an authenticator enrolled, the password alone does not change the
// password: it takes that user's own code, and each code once.
func TestChangePassword_NeedsTheUsersAuthenticatorCode(t *testing.T) {
	rig := newFactorRig(t, policy(false, 0))
	ann := rig.newUser(t, "ann@factor.example.test", factorPassword, false)
	bob := rig.newUser(t, "bob@factor.example.test", factorPassword, false)
	secret, bobs := rig.enrolTOTP(t, ann), rig.enrolTOTP(t, bob)

	rec, body := rig.send(t, ann, "/auth/change-password", map[string]any{"currentPassword": factorPassword, "newPassword": factorNewPass})
	assert.Equal(t, http.StatusBadRequest, rec.Code)
	assert.Equal(t, "MFA_REQUIRED", body["code"])
	assert.Equal(t, []any{"TOTP"}, body["methods"])
	assert.Equal(t, "MFA_REQUIRED", rig.changePassword(t, ann, factorPassword, factorNewPass, ""))
	assert.Equal(t, "INVALID_CODE", rig.changePassword(t, ann, factorPassword, factorNewPass, "not-a-code"))
	assert.Equal(t, "INVALID_CODE", rig.changePassword(t, ann, factorPassword, factorNewPass, totpAt(t, bobs, 0)), "another user's code")

	code := totpAt(t, secret, 0)
	require.Empty(t, rig.changePassword(t, ann, factorPassword, factorNewPass, code))
	assert.Equal(t, "INVALID_CODE", rig.changePassword(t, ann, factorNewPass, factorPassword, code), "a replayed code")
	assert.Empty(t, rig.changePassword(t, ann, factorNewPass, factorPassword, totpAt(t, secret, 1)))
}

// A recovery code stands in for the authenticator, once, and for nobody else.
func TestChangePassword_RecoveryCodeWorksOnce(t *testing.T) {
	rig := newFactorRig(t, policy(false, 0))
	ann := rig.newUser(t, "ann@recovery.example.test", factorPassword, false)
	bob := rig.newUser(t, "bob@recovery.example.test", factorPassword, false)
	rig.enrolTOTP(t, ann)
	rig.enrolTOTP(t, bob)
	codes, err := rig.mfaSvc.GenerateRecoveryCodes(t.Context(), ann.ID.String())
	require.NoError(t, err)

	assert.Equal(t, "INVALID_CODE", rig.changePassword(t, bob, factorPassword, factorNewPass, codes[0]), "another user's recovery code")
	require.Empty(t, rig.changePassword(t, ann, factorPassword, factorNewPass, codes[0]))
	assert.Equal(t, "INVALID_CODE", rig.changePassword(t, ann, factorNewPass, factorPassword, codes[0]), "a spent recovery code")
	assert.Empty(t, rig.changePassword(t, ann, factorNewPass, factorPassword, codes[1]))
}

// Recovery codes replace a lost authenticator only: codes left over from one
// that was removed do not stand in for an emailed code, which itself works once.
func TestChangePassword_EmailOnlyUserNeedsTheMailedCode(t *testing.T) {
	rig := newFactorRig(t, policy(false, 0))
	ann := rig.newUser(t, "ann@mailed.example.test", factorPassword, false)
	rig.enrolEmail(t, ann)
	enrolPin := rig.mail[ann.UserIdentity.Email]
	codes, err := rig.mfaSvc.GenerateRecoveryCodes(t.Context(), ann.ID.String())
	require.NoError(t, err)

	rec, _ := rig.send(t, ann, "/auth/change-password/send-email-code", map[string]any{})
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	pin := rig.mail[ann.UserIdentity.Email]
	require.NotEmpty(t, pin)

	assert.Equal(t, "INVALID_CODE", rig.changePassword(t, ann, factorPassword, factorNewPass, codes[0]))
	if enrolPin != pin { // one in a million
		assert.Equal(t, "INVALID_CODE", rig.changePassword(t, ann, factorPassword, factorNewPass, enrolPin))
	}
	require.Empty(t, rig.changePassword(t, ann, factorPassword, factorNewPass, pin))
	assert.Equal(t, "INVALID_CODE", rig.changePassword(t, ann, factorNewPass, factorPassword, pin), "a spent PIN")
}

// login signs in with the password and returns the status and the step token.
func (rig *factorRig) login(t *testing.T, p *principal.Principal, cookies ...*http.Cookie) (status, token string) {
	t.Helper()
	rec, body := rig.send(t, nil, "/auth/login", map[string]any{"email": p.UserIdentity.Email, "password": factorPassword}, cookies...)
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	status, _ = body["status"].(string)
	token, _ = body["mfaToken"].(string)
	if status != "ok" {
		noSessionCookie(t, rec)
	}
	return status, token
}

// verify answers the challenge and returns the remembered-device cookie, if any.
func (rig *factorRig) verify(t *testing.T, token, code string, remember bool) (status int, device *http.Cookie) {
	t.Helper()
	rec, _ := rig.send(t, nil, "/auth/2fa/verify", map[string]any{"mfaToken": token, "method": "TOTP", "code": code, "rememberDevice": remember})
	for _, c := range rec.Result().Cookies() {
		if c.Name == trustedDeviceCookieName(rig.ep.tf.CookieSecure) && c.Value != "" {
			device = c
		}
	}
	return rec.Code, device
}

// A remembered device skips the second factor for the user who proved it, for
// as long as the domain allows it and until it is revoked, and for nobody else.
func TestRememberDevice_SkipsTheChallengeForThatUserOnly(t *testing.T) {
	remember := policy(true, 7, "TOTP")
	rig := newFactorRig(t, remember)
	rig.ep.tf.CookieSecure = true
	ann := rig.newUser(t, "ann@device.example.test", factorPassword, false)
	bob := rig.newUser(t, "bob@device.example.test", factorPassword, false)
	secret := rig.enrolTOTP(t, ann)
	rig.enrolTOTP(t, bob)

	status, token := rig.login(t, ann)
	require.Equal(t, "mfa_required", status)
	code, device := rig.verify(t, token, "not-a-code", true)
	assert.Equal(t, http.StatusUnauthorized, code)
	assert.Nil(t, device, "a wrong code must not trust the device")

	code, device = rig.verify(t, token, totpAt(t, secret, 0), true)
	require.Equal(t, http.StatusOK, code)
	require.NotNil(t, device)
	assert.Equal(t, "__Host-fc_td", device.Name)
	assert.True(t, device.HttpOnly)
	assert.True(t, device.Secure)
	assert.Equal(t, http.SameSiteStrictMode, device.SameSite)
	assert.Equal(t, int((7 * 24 * time.Hour).Seconds()), device.MaxAge, "the domain's lifetime")

	// The server ends it on its own clock, and keeps no usable copy.
	var stored string
	var expires time.Time
	require.NoError(t, testpg.Pool(t).QueryRow(t.Context(),
		`SELECT d::text, expires_at FROM iam_mfa_trusted_devices d WHERE principal_id = $1`, ann.ID.String()).Scan(&stored, &expires))
	assert.NotContains(t, stored, device.Value)
	assert.WithinDuration(t, time.Now().Add(7*24*time.Hour), expires, 5*time.Minute)

	cookie := &http.Cookie{Name: device.Name, Value: device.Value}
	status, _ = rig.login(t, ann, cookie)
	assert.Equal(t, "ok", status, "the remembered device skips the challenge")
	status, _ = rig.login(t, ann)
	assert.Equal(t, "mfa_required", status, "another browser does not")
	status, _ = rig.login(t, bob, cookie)
	assert.Equal(t, "mfa_required", status, "another user on that browser does not")

	rig.setPolicy(policy(true, 0, "TOTP"), nil)
	status, _ = rig.login(t, ann, cookie)
	assert.Equal(t, "mfa_required", status, "the domain stopped allowing it")
	rig.setPolicy(remember, nil)
	status, _ = rig.login(t, ann, cookie)
	require.Equal(t, "ok", status)

	_, err := testpg.Pool(t).Exec(t.Context(), `UPDATE iam_mfa_trusted_devices SET expires_at = now() - interval '1 minute' WHERE principal_id = $1`, ann.ID.String())
	require.NoError(t, err)
	status, _ = rig.login(t, ann, cookie)
	assert.Equal(t, "mfa_required", status, "it expired on the server")
	_, err = testpg.Pool(t).Exec(t.Context(), `UPDATE iam_mfa_trusted_devices SET expires_at = now() + interval '1 day' WHERE principal_id = $1`, ann.ID.String())
	require.NoError(t, err)

	require.NoError(t, rig.mfaSvc.RevokeAllTrustedDevices(t.Context(), ann.ID.String()))
	status, _ = rig.login(t, ann, cookie)
	assert.Equal(t, "mfa_required", status, "it was revoked")
}

// Asking to be remembered does nothing when the user did not, when the domain
// does not offer it, or when the policy cannot be read; the sign-in itself goes on.
func TestRememberDevice_NotIssuedUnlessAskedAndAllowed(t *testing.T) {
	offered := policy(true, 7, "TOTP")
	external := policy(true, 7, "TOTP")
	external.Internal = false
	for name, tc := range map[string]struct {
		ev  twofa.Eval
		err error
		ask bool
	}{
		"not asked":            {ev: offered},
		"domain does not":      {ev: policy(true, 0, "TOTP"), ask: true},
		"not an internal user": {ev: external, ask: true},
		"policy unreadable":    {ev: offered, err: errors.New("down"), ask: true},
	} {
		t.Run(name, func(t *testing.T) {
			rig := newFactorRig(t, offered)
			ann := rig.newUser(t, "ann@"+mfaSlug(name)+".example.test", factorPassword, false)
			req := httptest.NewRequest(http.MethodPost, "/auth/2fa/verify", nil)
			rec := httptest.NewRecorder()
			if tc.ask {
				rig.setPolicy(tc.ev, tc.err)
				rig.ep.tf.rememberDevice(rec, req, ann)
				assert.Empty(t, rec.Result().Cookies())
			} else {
				secret := rig.enrolTOTP(t, ann)
				_, token := rig.login(t, ann)
				code, device := rig.verify(t, token, totpAt(t, secret, 0), false)
				assert.Equal(t, http.StatusOK, code)
				assert.Nil(t, device)
			}
			devices, err := rig.mfaSvc.ListTrustedDevices(t.Context(), ann.ID.String())
			require.NoError(t, err)
			assert.Empty(t, devices)
		})
	}
}

// A browser whose User-Agent the label column could not hold as it is, too long or not UTF-8, is
// remembered all the same.
func TestRememberDevice_AnyUserAgent(t *testing.T) {
	rig := newFactorRig(t, policy(true, 7, "TOTP"))
	ann := rig.newUser(t, "ann@agent.example.test", factorPassword, false)
	for _, agent := range []string{strings.Repeat("a", 249) + "é", "bad\xff", "\xff"} {
		req := httptest.NewRequest(http.MethodPost, "/auth/2fa/verify", nil)
		req.Header.Set("User-Agent", agent)
		rec := httptest.NewRecorder()
		rig.ep.tf.rememberDevice(rec, req, ann)
		assert.Len(t, rec.Result().Cookies(), 1, "%q", agent)
	}
}

var notSlug = regexp.MustCompile(`[^a-z]+`)

func mfaSlug(s string) string { return notSlug.ReplaceAllString(s, "-") }

func (rig *factorRig) recoveryCodesLeft(t *testing.T, p *principal.Principal) int {
	t.Helper()
	n, err := rig.mfaSvc.RemainingRecoveryCodes(t.Context(), p.ID.String())
	require.NoError(t, err)
	return n
}

// Setting up the first authenticator hands out recovery codes once. A later
// factor neither shows nor replaces the ones the user already wrote down.
func TestEnsureRecoveryCodes_FirstAuthenticatorOnly(t *testing.T) {
	rig := newFactorRig(t, policy(false, 0))
	ann := rig.newUser(t, "ann@codes.example.test", factorPassword, false)

	rec, body := rig.send(t, ann, "/auth/2fa/methods/totp/begin", map[string]any{})
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	secret, _ := body["secret"].(string)
	rec, body = rig.send(t, ann, "/auth/2fa/methods/totp/confirm", map[string]any{"code": "not-a-code"})
	assert.GreaterOrEqual(t, rec.Code, 400)
	assert.Empty(t, body["recoveryCodes"])
	require.Zero(t, rig.recoveryCodesLeft(t, ann), "an unconfirmed authenticator earns no recovery codes")

	rec, body = rig.send(t, ann, "/auth/2fa/methods/totp/confirm", map[string]any{"code": totpAt(t, secret, -1)})
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	codes, _ := body["recoveryCodes"].([]any)
	require.Len(t, codes, 10)
	require.Equal(t, 10, rig.recoveryCodesLeft(t, ann))
	use := func(code any) bool {
		t.Helper()
		ok, err := rig.mfaSvc.VerifyRecoveryCode(t.Context(), ann.ID.String(), code.(string))
		require.NoError(t, err)
		return ok
	}
	require.True(t, use(codes[0]))

	rec, _ = rig.send(t, ann, "/auth/2fa/methods/email/begin", map[string]any{})
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	rec, body = rig.send(t, ann, "/auth/2fa/methods/email/confirm", map[string]any{"code": rig.mail[ann.UserIdentity.Email]})
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	assert.Empty(t, body["recoveryCodes"])
	assert.Equal(t, 9, rig.recoveryCodesLeft(t, ann))
	assert.True(t, use(codes[1]), "the codes already handed out still work")
	assert.False(t, use(codes[0]), "and a spent one stays spent")
}

// No recovery codes where they would not be accepted: an email-only user, or an
// authenticator the domain does not count; nor when the policy cannot be read.
func TestEnsureRecoveryCodes_NoneWithoutAUsableAuthenticator(t *testing.T) {
	rig := newFactorRig(t, policy(false, 0))
	mailed := rig.newUser(t, "mailed@nocodes.example.test", factorPassword, false)
	rig.enrolEmail(t, mailed)
	assert.Empty(t, rig.ep.tf.ensureRecoveryCodes(t.Context(), mailed))
	assert.Zero(t, rig.recoveryCodesLeft(t, mailed))

	app := rig.newUser(t, "app@nocodes.example.test", factorPassword, false)
	rig.enrolTOTP(t, app)
	rig.setPolicy(policy(true, 0, "EMAIL_PIN"), nil)
	assert.Empty(t, rig.ep.tf.ensureRecoveryCodes(t.Context(), app))
	rig.setPolicy(policy(false, 0), errors.New("down"))
	assert.Empty(t, rig.ep.tf.ensureRecoveryCodes(t.Context(), app))
	assert.Zero(t, rig.recoveryCodesLeft(t, app))

	rig.setPolicy(policy(false, 0), nil)
	assert.Len(t, rig.ep.tf.ensureRecoveryCodes(t.Context(), app), 10)
}
