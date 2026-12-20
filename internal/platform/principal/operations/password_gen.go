package operations

import (
	"crypto/rand"
	"encoding/base64"
	"sync"
	"time"
)

// GenerateStrongPassword returns a cryptographically random 32-character
// URL-safe password (192 bits of entropy) suitable for synthetic/smoke users
// and admin-generated initial passwords. The returned string contains only
// unpadded base64url characters, avoiding shell/dotenv escaping hazards.
func GenerateStrongPassword() (string, error) {
	b := make([]byte, 24)
	if _, err := rand.Read(b); err != nil {
		return "", err
	}
	return base64.RawURLEncoding.EncodeToString(b), nil
}

// generatedPasswordStash holds one-shot plaintext generated passwords keyed by
// (executionID, principalID) — mirrors developer_credential.go's devSecretStash
// so the plaintext is returned once on the committing caller's create/reset
// response, never cross-disclosed to another concurrent execution or left
// behind on a rolled-back commit, and never persisted.
var generatedPasswordStash sync.Map

type generatedPasswordKey struct {
	executionID string
	principalID string
}

type generatedPasswordEntry struct {
	plaintext string
	storedAt  time.Time
}

const generatedPasswordStashTTL = 2 * time.Minute

func stashGeneratedPassword(executionID, principalID, value string) {
	now := time.Now().UTC()
	generatedPasswordStash.Range(func(k, v any) bool {
		if e, ok := v.(generatedPasswordEntry); ok && now.Sub(e.storedAt) >= generatedPasswordStashTTL {
			generatedPasswordStash.Delete(k)
		}
		return true
	})
	generatedPasswordStash.Store(generatedPasswordKey{executionID: executionID, principalID: principalID},
		generatedPasswordEntry{plaintext: value, storedAt: now})
}

// PopGeneratedPasswordForExecution retrieves and deletes the one-shot generated
// plaintext password stashed under (executionID, principalID).
func PopGeneratedPasswordForExecution(executionID, principalID string) (string, bool) {
	v, ok := generatedPasswordStash.LoadAndDelete(generatedPasswordKey{executionID: executionID, principalID: principalID})
	if !ok && executionID == "" {
		return "", false
	}
	if !ok {
		return "", false
	}
	e, ok := v.(generatedPasswordEntry)
	if !ok || time.Now().UTC().Sub(e.storedAt) >= generatedPasswordStashTTL {
		return "", false
	}
	return e.plaintext, true
}

// DiscardGeneratedPasswordForExecution clears any stashed generated password
// for (executionID, principalID), used when a unit-of-work commit fails after
// Execute ran.
func DiscardGeneratedPasswordForExecution(executionID, principalID string) {
	generatedPasswordStash.Delete(generatedPasswordKey{executionID: executionID, principalID: principalID})
	if principalID == "" {
		generatedPasswordStash.Range(func(k, _ any) bool {
			if gk, ok := k.(generatedPasswordKey); ok && gk.executionID == executionID {
				generatedPasswordStash.Delete(k)
			}
			return true
		})
	}
}

// PopGeneratedPassword retrieves and deletes a one-shot generated plaintext
// password matching principalID (used by callers without an ExecutionContext
// handle).
func PopGeneratedPassword(principalID string) (string, bool) {
	if pw, ok := PopGeneratedPasswordForExecution("", principalID); ok {
		return pw, true
	}
	var found string
	var matched bool
	now := time.Now().UTC()
	generatedPasswordStash.Range(func(k, v any) bool {
		gk, ok := k.(generatedPasswordKey)
		if !ok || gk.principalID != principalID {
			return true
		}
		if _, loaded := generatedPasswordStash.LoadAndDelete(k); !loaded {
			return true
		}
		if e, eok := v.(generatedPasswordEntry); eok && now.Sub(e.storedAt) < generatedPasswordStashTTL {
			found = e.plaintext
			matched = true
			return false
		}
		return true
	})
	return found, matched
}
