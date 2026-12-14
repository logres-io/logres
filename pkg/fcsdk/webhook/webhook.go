// Package webhook implements webhook signature verification for SDK
// consumers receiving FlowCatalyst webhooks.
//
// The signing algorithm MUST match the router's sign_webhook in
// internal/router/mediator.go byte-for-byte. Both sides verify against
// the shared signature vectors in
// clients/rust-sdk/tests/fixtures/wire/webhook-signatures.json (exercised by
// vectors_test.go in this package when that file is present).
package webhook

import (
	"crypto/hmac"
	"crypto/sha256"
	"encoding/hex"
	"errors"
	"net/http"
	"time"
)

// LogresSignatureHeader is the canonical Logres webhook HMAC signature header.
const LogresSignatureHeader = "X-Logres-Signature"

// LogresTimestampHeader is the canonical Logres webhook signing timestamp header.
const LogresTimestampHeader = "X-Logres-Timestamp"

// SignatureHeader matches the legacy router outbound header name (accepted as fallback).
const SignatureHeader = "X-FLOWCATALYST-SIGNATURE"

// TimestampHeader matches the legacy router outbound header name (accepted as fallback).
const TimestampHeader = "X-FLOWCATALYST-TIMESTAMP"

// ExtractHeaders reads the webhook signature and timestamp from h, preferring
// X-Logres-* and falling back to legacy X-FlowCatalyst-*.
func ExtractHeaders(h http.Header) (signature, timestamp string) {
	signature = h.Get(LogresSignatureHeader)
	if signature == "" {
		signature = h.Get(SignatureHeader)
	}
	timestamp = h.Get(LogresTimestampHeader)
	if timestamp == "" {
		timestamp = h.Get(TimestampHeader)
	}
	return signature, timestamp
}

// Verifier validates inbound webhook signatures.
type Verifier struct {
	secret []byte
	// MaxClockSkew is how far the inbound timestamp may differ from now.
	// Defaults to 5 minutes to allow for clock drift between sender and receiver.
	MaxClockSkew time.Duration
}

// NewVerifier wires a verifier with the supplied signing secret. An empty
// secret does not panic here, but every [Verifier.Verify] call then fails
// with [ErrMissingSecret]: a verifier is never usable with the empty key.
func NewVerifier(secret string) *Verifier {
	return &Verifier{secret: []byte(secret), MaxClockSkew: 5 * time.Minute}
}

// Verify validates the signature header against the supplied body.
//
// `body` MUST be the raw bytes received over the wire (don't re-serialize
// — that would re-introduce JSON-library-dependent variation).
// `signature` is the hex from the X-FLOWCATALYST-SIGNATURE header.
// `timestamp` is the X-FLOWCATALYST-TIMESTAMP header.
//
// Returns [ErrMissingSecret], before any other check, when the verifier was
// built with an empty secret.
func (v *Verifier) Verify(body []byte, signature, timestamp string) error {
	if len(v.secret) == 0 {
		return ErrMissingSecret
	}
	if signature == "" {
		return ErrMissingSignature
	}
	if timestamp == "" {
		return ErrMissingTimestamp
	}

	// Clock-skew check.
	ts, err := time.Parse("2006-01-02T15:04:05.000Z", timestamp)
	if err != nil {
		// Tolerate sub-millisecond precision if the sender chose to use it.
		ts, err = time.Parse(time.RFC3339Nano, timestamp)
		if err != nil {
			return ErrBadTimestamp
		}
	}
	if v.MaxClockSkew > 0 {
		delta := time.Since(ts)
		if delta < 0 {
			delta = -delta
		}
		if delta > v.MaxClockSkew {
			return ErrStaleTimestamp
		}
	}

	mac := hmac.New(sha256.New, v.secret)
	mac.Write([]byte(timestamp))
	mac.Write(body)
	want := hex.EncodeToString(mac.Sum(nil))

	if !hmac.Equal([]byte(want), []byte(signature)) {
		return ErrBadSignature
	}
	return nil
}

// Errors.
var (
	ErrMissingSignature = errors.New("webhook: missing signature header")
	ErrMissingTimestamp = errors.New("webhook: missing timestamp header")
	ErrBadTimestamp     = errors.New("webhook: malformed timestamp")
	ErrStaleTimestamp   = errors.New("webhook: timestamp outside clock skew tolerance")
	ErrBadSignature     = errors.New("webhook: signature does not match")
)
