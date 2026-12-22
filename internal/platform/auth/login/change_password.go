package login

import (
	"context"
	"errors"
	"log/slog"
	"net/http"
	"slices"
	"strings"

	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/auth/loginbackoff"
	"github.com/logres-io/logres/internal/platform/auth/mfatoken"
	"github.com/logres-io/logres/internal/platform/auth/passwordhash"
	"github.com/logres-io/logres/internal/platform/auth/passwordpolicy"
	"github.com/logres-io/logres/internal/platform/loginattempt"
	"github.com/logres-io/logres/internal/platform/mfa"
	"github.com/logres-io/logres/internal/platform/principal"
	platformmw "github.com/logres-io/logres/internal/platform/shared/middleware"
)

// handleChangePassword lets an authenticated internal user change their own
// password from the Profile screen. It verifies the current password and — when
// the user has 2FA enrolled — a current second factor too, so a password change
// carries the same assurance as the user's configured 2FA posture (neither a
// hijacked session nor a known password alone is enough). OIDC / passwordless
// accounts have no password to change here.
func (e *Endpoint) handleChangePassword(w http.ResponseWriter, r *http.Request) {
	// A sign-in credential: never for an API bearer or a stale session.
	p := e.principalForWrite(w, r)
	if p == nil {
		return
	}
	var req struct {
		CurrentPassword string `json:"currentPassword"`
		NewPassword     string `json:"newPassword"`
		Code            string `json:"code"`
	}
	if !decodeJSON(w, r, &req) {
		return
	}
	// Federated accounts manage their password at the identity provider —
	// same rule that closes the password login path, so a leftover hash from
	// before a domain moved to SSO can't be kept alive from the Profile page.
	managed, err := e.ssoManaged(r.Context(), p)
	if err != nil {
		slog.ErrorContext(r.Context(), "change password: sign-in method lookup failed", "principal", p.ID, "err", err)
		writeServerError(w, "SSO_LOOKUP_FAILED", "could not check how this account signs in")
		return
	}
	if managed {
		writeJSON(w, http.StatusBadRequest, errBody("SSO_MANAGED", "Your password is managed by your identity provider and cannot be changed here."))
		return
	}
	if p.UserIdentity == nil || p.UserIdentity.PasswordHash == nil {
		writeJSON(w, http.StatusBadRequest, errBody("NO_PASSWORD", "This account signs in without a password."))
		return
	}
	// The current password and the second factor are guessable secrets like the
	// sign-in ones: they share the per-(email, IP) backoff, checked before
	// either is and fed by a wrong one.
	email, ip := strings.ToLower(strings.TrimSpace(identityEmailOf(p))), clientIP(r)
	if e.cfg.LoginAttempts != nil {
		if d, err := loginbackoff.Check(r.Context(), e.cfg.LoginAttempts, e.cfg.BackoffPolicy, email, ip); err == nil && !d.Allowed {
			writeTooManyRequests(w, d.RetryAfterSecs)
			return
		}
	}
	if err := passwordhash.VerifyContext(r.Context(), req.CurrentPassword, *p.UserIdentity.PasswordHash); err != nil {
		if errors.Is(err, context.Canceled) || errors.Is(err, context.DeadlineExceeded) {
			writeVerifyAborted(w, err)
			return
		}
		e.recordAttempt(r.Context(), loginattempt.OutcomeFailure, email, ids.StringPtr(&p.ID), ip, "Invalid current password")
		writeJSON(w, http.StatusUnauthorized, errBody("INVALID_CURRENT_PASSWORD", "Your current password is incorrect."))
		return
	}
	if v := passwordpolicy.Validate(req.NewPassword, p.UserIdentity.Email, p.Name); v != nil {
		writeJSON(w, http.StatusBadRequest, errBody(v.Code, v.Message))
		return
	}

	// Respect the user's 2FA settings: any confirmed factor means a valid second
	// factor is required to change the password. The frontend first submits with
	// no code; we answer MFA_REQUIRED (+ the user's methods) so it can collect a
	// code, then resubmit.
	if e.cfg.MFA != nil {
		confirmed, err := e.cfg.MFA.ConfirmedMethods(r.Context(), string(p.ID))
		if err != nil {
			writeServerError(w, "MFA_STATUS_FAILED", "could not check two-factor status")
			return
		}
		if len(confirmed) > 0 {
			if req.Code == "" {
				writeJSON(w, http.StatusBadRequest, map[string]any{
					"code":    "MFA_REQUIRED",
					"message": "Enter a code from your second factor to change your password.",
					"methods": methodStrings(confirmed),
				})
				return
			}
			if !e.verifyAnySecondFactor(r, p, confirmed, req.Code) {
				e.recordAttempt(r.Context(), loginattempt.OutcomeFailure, email, ids.StringPtr(&p.ID), ip, "Invalid 2FA code")
				writeJSON(w, http.StatusBadRequest, errBody("INVALID_CODE", "That code didn't match — try again."))
				return
			}
		}
	}

	newHash, err := passwordhash.Hash(req.NewPassword)
	if err != nil {
		writeServerError(w, "HASH_FAILED", "could not set the new password")
		return
	}
	// The hash and the session cut-off are written together: every browser
	// session minted before now (a captured cookie included) stops counting.
	if _, err := e.cfg.Principals.ChangePasswordHash(r.Context(), p.ID, newHash); err != nil {
		writeServerError(w, "UPDATE_FAILED", "could not save the new password")
		return
	}
	// The browser that changed the password stays signed in: its session is
	// replaced in this response, minted after the cut-off above (the stamp is
	// truncated to the second, so a same-second mint still counts).
	if platformmw.AuthenticatedBySessionCookie(r.Context()) {
		// Rotation: the old handle ends as the new session is issued.
		platformmw.EndRequestSessions(r, e.cfg.Provider)
		if token, merr := e.cfg.Provider.MintSessionToken(r.Context(), string(p.ID), SessionTTL); merr != nil {
			slog.Warn("re-issue session after password change failed", "principal", p.ID, "err", merr)
		} else {
			http.SetCookie(w, platformmw.SessionCookie(token, e.cfg.CookieSecure, SessionTTL, true))
		}
	}

	// Post-change hygiene, matching the reset flow's posture: remembered
	// 2FA devices are invalidated, and refresh tokens minted under the old
	// credential are revoked — a password change must cut off whoever held
	// the old one, not just future logins. Best-effort: the password is
	// already changed, so failures are logged rather than surfaced.
	if e.cfg.MFA != nil {
		if err := e.cfg.MFA.RevokeAllTrustedDevices(r.Context(), string(p.ID)); err != nil {
			slog.Warn("revoke trusted devices after password change failed", "principal", p.ID, "err", err)
		}
		e.clearTrustedDeviceCookie(w)
	}
	if e.cfg.RefreshTokens != nil {
		if _, err := e.cfg.RefreshTokens.RevokeAllForPrincipal(r.Context(), string(p.ID)); err != nil {
			slog.Warn("revoke refresh tokens after password change failed", "principal", p.ID, "err", err)
		}
	}

	if e.cfg.Notifier != nil {
		e.cfg.Notifier.PasswordChanged(r.Context(), emailOf(p))
	}
	writeJSON(w, http.StatusOK, map[string]any{"message": "Your password has been changed."})
}

// handleChangeRequiredPassword completes a sign-in gated by a forced password
// change (after an administrator reset the user's password). It validates the
// short-lived password-change token, enforces the password policy and rejects
// reusing the temporary password, atomically updates the hash while clearing
// password_change_required (making the token single-use), runs any pending
// 2FA enrollment gate, and finally issues the session.
func (e *Endpoint) handleChangeRequiredPassword(w http.ResponseWriter, r *http.Request) {
	if e.cfg.MFATokens == nil {
		writeServerError(w, "PASSWORD_CHANGE_UNAVAILABLE", "password change flow is not configured")
		return
	}
	var req struct {
		PasswordChangeToken string `json:"passwordChangeToken"`
		NewPassword         string `json:"newPassword"`
		OAuthClientID       string `json:"oauthClientId,omitempty"`
		RedirectURI         string `json:"redirectUri,omitempty"`
	}
	if !decodeJSON(w, r, &req) {
		return
	}
	r = r.WithContext(loginattempt.WithClientContext(r.Context(), req.OAuthClientID, req.RedirectURI))
	var (
		claims      *mfatoken.Claims
		mfaVerified bool
	)
	if c, err := e.cfg.MFATokens.Parse(req.PasswordChangeToken, mfatoken.PurposePasswordChangeAfterMFA); err == nil {
		claims, mfaVerified = c, true
	} else if c, err := e.cfg.MFATokens.Parse(req.PasswordChangeToken, mfatoken.PurposePasswordChange); err == nil {
		claims = c
	} else {
		writeUnauthorized(w, "Invalid or expired password change session")
		return
	}
	ctx := r.Context()
	p, err := e.cfg.Principals.FindByID(ctx, ids.PrincipalID(claims.Subject))
	if err != nil {
		writeServerError(w, "LOOKUP_FAILED", "could not load account")
		return
	}
	if p == nil || !p.Active || !p.IsUser() || p.UserIdentity == nil || !p.UserIdentity.PasswordChangeRequired ||
		!claims.BoundTo(p.UserIdentity.PasswordHash) {
		writeUnauthorized(w, "Invalid or expired password change session")
		return
	}
	managed, err := e.ssoManaged(ctx, p)
	if err != nil {
		slog.ErrorContext(ctx, "required password change: sign-in method lookup failed", "principal", p.ID, "err", err)
		writeServerError(w, "SSO_LOOKUP_FAILED", "could not check how this account signs in")
		return
	}
	if managed {
		writeJSON(w, http.StatusBadRequest, errBody("SSO_MANAGED", "Your password is managed by your identity provider and cannot be changed here."))
		return
	}
	if v := passwordpolicy.Validate(req.NewPassword, p.UserIdentity.Email, p.Name); v != nil {
		writeJSON(w, http.StatusBadRequest, errBody(v.Code, v.Message))
		return
	}
	if p.UserIdentity.PasswordHash != nil {
		verr := passwordhash.VerifyContext(ctx, req.NewPassword, *p.UserIdentity.PasswordHash)
		if verr == nil {
			writeJSON(w, http.StatusBadRequest, errBody("SAME_PASSWORD", "New password must be different from your temporary password."))
			return
		}
		if errors.Is(verr, context.Canceled) || errors.Is(verr, context.DeadlineExceeded) {
			writeVerifyAborted(w, verr)
			return
		}
	}
	newHash, err := passwordhash.Hash(req.NewPassword)
	if err != nil {
		writeServerError(w, "HASH_FAILED", "could not set the new password")
		return
	}
	// Atomically updates password_hash, clears password_change_required (making
	// PasswordChangeToken single-use even under concurrent submissions), and
	// invalidates all earlier sessions/access tokens.
	_, changed, err := e.cfg.Principals.ChangeRequiredPasswordHash(ctx, p.ID, newHash)
	if err != nil {
		writeServerError(w, "UPDATE_FAILED", "could not save the new password")
		return
	}
	if !changed {
		writeUnauthorized(w, "Invalid or expired password change session")
		return
	}
	p.UserIdentity.PasswordHash = &newHash
	p.UserIdentity.PasswordChangeRequired = false

	if e.cfg.MFA != nil {
		if err := e.cfg.MFA.RevokeAllTrustedDevices(ctx, string(p.ID)); err != nil {
			slog.Warn("revoke trusted devices after required password change failed", "principal", p.ID, "err", err)
		}
		e.clearTrustedDeviceCookie(w)
	}
	if e.cfg.RefreshTokens != nil {
		if _, err := e.cfg.RefreshTokens.RevokeAllForPrincipal(ctx, string(p.ID)); err != nil {
			slog.Warn("revoke refresh tokens after required password change failed", "principal", p.ID, "err", err)
		}
	}
	if e.cfg.Notifier != nil {
		e.cfg.Notifier.PasswordChanged(ctx, emailOf(p))
	}

	// If 2FA was not already verified in this sign-in, evaluate 2FA now (e.g.
	// mandatory domain 2FA enrollment that was deferred until after the
	// password change).
	if !mfaVerified && e.tf != nil {
		handled, err := e.maybeChallenge2FA(w, r, p)
		if err != nil {
			slog.Error("2FA evaluation after required password change failed; denying login", "principal", p.ID, "err", err)
			writeJSON(w, http.StatusInternalServerError, map[string]any{
				"code":    "MFA_EVAL_FAILED",
				"message": "could not evaluate two-factor requirement",
			})
			return
		}
		if handled {
			return
		}
	}

	e.completeLogin(w, r, p)
}

// verifyAnySecondFactor accepts a code matching any of the user's confirmed
// factors (TOTP or email PIN), or a valid recovery code (which backs TOTP) — so
// the user can present whichever factor they have, mirroring the login verify.
func (e *Endpoint) verifyAnySecondFactor(r *http.Request, p *principal.Principal, confirmed []mfa.MethodType, code string) bool {
	ctx := r.Context()
	for _, m := range confirmed {
		switch m {
		case mfa.MethodTOTP:
			if ok, _ := e.cfg.MFA.VerifyTOTP(ctx, string(p.ID), code); ok {
				return true
			}
		case mfa.MethodEmailPin:
			if ok, _ := e.cfg.MFA.VerifyLoginEmailPin(ctx, string(p.ID), code); ok {
				return true
			}
		}
	}
	if slices.Contains(confirmed, mfa.MethodTOTP) {
		if ok, _ := e.cfg.MFA.VerifyRecoveryCode(ctx, string(p.ID), code); ok {
			return true
		}
	}
	return false
}

// handleChangePasswordSendEmailCode sends an email 2FA PIN so a user whose
// second factor is email can complete a password change. Rejected when email
// isn't one of their confirmed factors.
func (e *Endpoint) handleChangePasswordSendEmailCode(w http.ResponseWriter, r *http.Request) {
	// As the change it serves: no code for a caller who could not submit it.
	p := e.principalForWrite(w, r)
	if p == nil {
		return
	}
	if e.cfg.MFA == nil {
		writeJSON(w, http.StatusBadRequest, errBody("NO_MFA", "two-factor is not enabled"))
		return
	}
	confirmed, err := e.cfg.MFA.ConfirmedMethods(r.Context(), string(p.ID))
	if err != nil {
		writeServerError(w, "MFA_STATUS_FAILED", "could not check two-factor status")
		return
	}
	if len(confirmed) == 0 {
		writeJSON(w, http.StatusBadRequest, errBody("NO_MFA", "two-factor is not enabled"))
		return
	}
	if !slices.Contains(confirmed, mfa.MethodEmailPin) {
		writeJSON(w, http.StatusBadRequest, errBody("NO_EMAIL_2FA", "email codes are not enabled for your account"))
		return
	}
	email := emailOf(p)
	if email == "" {
		writeJSON(w, http.StatusBadRequest, errBody("NO_EMAIL", "account has no email"))
		return
	}
	if err := e.cfg.MFA.SendLoginEmailPin(r.Context(), string(p.ID), email); err != nil {
		writeServerError(w, "SEND_FAILED", "could not send the code")
		return
	}
	writeJSON(w, http.StatusOK, map[string]any{"message": "A code has been sent to your email."})
}
