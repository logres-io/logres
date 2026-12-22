// Package deliveryhold records when a subscription, connection or dispatch
// pool held its jobs, so that the time a job waited behind one does not count
// towards its subscription's maxAgeSeconds.
package deliveryhold

import (
	"context"
	"fmt"
	"time"

	"github.com/jackc/pgx/v5"

	"github.com/logres-io/logres/internal/sqlc/dbq"
)

// Kind is what holds the jobs.
type Kind string

// The things that can hold jobs.
const (
	Subscription Kind = "SUBSCRIPTION"
	Connection   Kind = "CONNECTION"
	Pool         Kind = "POOL"
)

// Record starts or ends target's hold, in the transaction that writes its
// status. Recording the state it is already in changes nothing. A deleted
// target is recorded as not held: nothing could end its hold later.
func Record(ctx context.Context, tx pgx.Tx, kind Kind, targetID string, held bool) error {
	q := dbq.New(tx)
	var err error
	if held {
		err = q.DeliveryHoldStart(ctx, dbq.DeliveryHoldStartParams{Kind: string(kind), TargetID: targetID})
	} else {
		err = q.DeliveryHoldEnd(ctx, dbq.DeliveryHoldEndParams{Kind: string(kind), TargetID: targetID})
	}
	if err != nil {
		return fmt.Errorf("record delivery hold: %w", err)
	}
	return nil
}

// Window is one hold. A zero End is a hold still in force.
type Window struct{ Start, End time.Time }

// Expiry is when a job made at created and expiring at expires really expires,
// at now: each hold it waited behind moves the expiry by as long as it lasted.
// windows are in order of Start. Time two holds share counts once, and a hold
// that began after the job had expired does not bring it back.
func Expiry(created, expires, now time.Time, windows []Window) time.Time {
	counted := created // held time up to here is in expires already
	for _, w := range windows {
		start, end := w.Start, w.End
		if end.IsZero() || end.After(now) {
			end = now
		}
		if start.Before(counted) {
			start = counted
		}
		if !end.After(start) {
			continue
		}
		if !start.Before(expires) {
			break
		}
		expires = expires.Add(end.Sub(start))
		counted = end
	}
	return expires
}
