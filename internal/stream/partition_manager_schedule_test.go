package stream

import (
	"context"
	"slices"
	"sync/atomic"
	"testing"
	"testing/synctest"
	"time"
)

// passTimes runs the manager's schedule for a while and returns when it made a pass, from its start.
// ok says how pass number n (from 0) went; leads says when this process leads.
func passTimes(t *testing.T, during time.Duration, leads func(at time.Duration) bool, ok func(n int) bool) []time.Duration {
	t.Helper()
	var times []time.Duration
	synctest.Test(t, func(t *testing.T) {
		began := time.Now()
		var leader atomic.Bool
		leader.Store(leads(0))
		m := &PartitionManager{IsLeader: leader.Load}
		ctx, cancel := context.WithCancel(t.Context())
		done := make(chan struct{})
		go func() {
			defer close(done)
			m.schedule(ctx, 24*time.Hour, func(context.Context) bool {
				times = append(times, time.Since(began))
				return ok(len(times) - 1)
			})
		}()
		for time.Since(began) < during {
			time.Sleep(time.Second)
			leader.Store(leads(time.Since(began)))
		}
		cancel()
		<-done
	})
	return times
}

func always(time.Duration) bool { return true }
func succeeds(int) bool         { return true }

func TestPartitionSchedule_PassesAtOnceAndEveryTick(t *testing.T) {
	got := passTimes(t, 49*time.Hour, always, succeeds)
	if want := []time.Duration{0, 24 * time.Hour, 48 * time.Hour}; !slices.Equal(got, want) {
		t.Errorf("passes at %v, want %v", got, want)
	}
}

// In a rolling deployment the old instance still leads while the new one starts. The new one must make its pass when
// it takes the lead, and not a whole tick later: a day, by default, in which a deployment may replace it again.
func TestPartitionSchedule_PassesSoonAfterTakingTheLead(t *testing.T) {
	got := passTimes(t, time.Hour, func(at time.Duration) bool { return at >= 42*time.Second }, succeeds)
	if len(got) != 1 || got[0] < 42*time.Second || got[0] > 42*time.Second+leaderPollInterval {
		t.Errorf("passes at %v, want one within %v of 42s", got, leaderPollInterval)
	}
}

func TestPartitionSchedule_NoPassWithoutTheLead(t *testing.T) {
	if got := passTimes(t, 49*time.Hour, func(time.Duration) bool { return false }, succeeds); len(got) != 0 {
		t.Errorf("passes at %v, want none", got)
	}
}

func TestPartitionSchedule_RetriesAFailedPassSoon(t *testing.T) {
	got := passTimes(t, 24*time.Hour, always, func(n int) bool { return n >= 2 })
	if want := []time.Duration{0, passRetryInterval, 2 * passRetryInterval}; !slices.Equal(got, want) {
		t.Errorf("passes at %v, want %v", got, want)
	}
}
