//go:build integration

package testpg_test

import (
	"fmt"
	"sync"
	"testing"

	"github.com/logres-io/logres/internal/testpg"
)

func TestMain(m *testing.M) { testpg.RunMain(m) }

// Parallel tests seed the same account at the same moment. Both the id and the
// code are unique, so the loser may hit either one.
func TestSeedServiceAccount_SameAccountAtOnce(t *testing.T) {
	testpg.Pool(t)
	for round := range 40 {
		id := fmt.Sprintf("sva_seedrace%05d", round)
		start := make(chan struct{})
		var wg sync.WaitGroup
		for range 8 {
			wg.Go(func() {
				<-start
				testpg.SeedServiceAccount(t, id, testpg.ServiceAccountSpec{})
			})
		}
		close(start)
		wg.Wait()
	}
}
