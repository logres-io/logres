//go:build integration

package pgstore_test

import (
	"testing"

	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/conformance"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/pgstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/testpg"
)

func TestMain(m *testing.M) { testpg.RunMain(m) }

func TestPGStoreConformance(t *testing.T) {
	pool := testpg.Pool(t)
	conformance.RunAll(t, func(t *testing.T) *msgstore.Store {
		t.Helper()
		return pgstore.New(pool, nil, nil)
	})
}
