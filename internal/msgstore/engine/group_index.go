package engine

import (
	"cmp"
	"slices"
	"strings"
	"time"

	"github.com/flowcatalyst/flowcatalyst-go/internal/common"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/dispatchjob"
)

func jobPos(j *dispatchjob.DispatchJob) msgstore.JobPosition {
	return msgstore.JobPosition{
		Sequence:  j.Sequence,
		CreatedAt: j.CreatedAt,
		ID:        j.ID,
	}
}

func compareJobPos(a, b *dispatchjob.DispatchJob) int {
	if c := cmp.Compare(a.Sequence, b.Sequence); c != 0 {
		return c
	}
	if !a.CreatedAt.Equal(b.CreatedAt) {
		if a.CreatedAt.Before(b.CreatedAt) {
			return -1
		}
		return 1
	}
	return strings.Compare(a.ID, b.ID)
}

func compareClaimOrder(a, b *dispatchjob.DispatchJob) int {
	switch {
	case a.MessageGroup == nil && b.MessageGroup != nil:
		return 1
	case a.MessageGroup != nil && b.MessageGroup == nil:
		return -1
	case a.MessageGroup != nil && b.MessageGroup != nil:
		if c := strings.Compare(*a.MessageGroup, *b.MessageGroup); c != 0 {
			return c
		}
	}
	return compareJobPos(a, b)
}

func isTerminalFailureHoldingStatus(st common.DispatchStatus) bool {
	return st == common.DispatchFailed || st == "ERROR"
}

func isHoldingAt(j *dispatchjob.DispatchJob, now time.Time) bool {
	if isTerminalFailureHoldingStatus(j.Status) {
		return true
	}
	return j.Status == common.DispatchPending && j.ScheduledFor != nil && j.ScheduledFor.After(now)
}

// groupIndex keeps the live & holding members of one non-nil message_group in
// strict delivery order (sequence, created_at, id).
type groupIndex struct {
	members []*dispatchjob.DispatchJob
}

func (g *groupIndex) upsert(j *dispatchjob.DispatchJob) {
	idx, found := slices.BinarySearchFunc(g.members, j, compareJobPos)
	if found {
		g.members[idx] = j
		return
	}
	g.members = slices.Insert(g.members, idx, j)
}

func (g *groupIndex) remove(j *dispatchjob.DispatchJob) {
	idx, found := slices.BinarySearchFunc(g.members, j, compareJobPos)
	if found {
		g.members = slices.Delete(g.members, idx, idx+1)
	}
}

// earliestFailed returns the earliest FAILED/ERROR member in delivery order,
// or nil if none exists.
func (g *groupIndex) earliestFailed() *dispatchjob.DispatchJob {
	for _, m := range g.members {
		if isTerminalFailureHoldingStatus(m.Status) {
			return m
		}
	}
	return nil
}

// earliestHolderFor matches dispatchjob.GroupHoldersSQL: the earliest member
// that is either FAILED/ERROR (unbounded) OR PENDING with scheduled_for > now
// positioned strictly before lastPos.
func (g *groupIndex) earliestHolderFor(now time.Time, lastPos msgstore.JobPosition) (msgstore.JobPosition, bool) {
	for _, m := range g.members {
		pos := jobPos(m)
		if isTerminalFailureHoldingStatus(m.Status) {
			return pos, true
		}
		if m.Status == common.DispatchPending && m.ScheduledFor != nil && m.ScheduledFor.After(now) && pos.Before(lastPos) {
			return pos, true
		}
	}
	return msgstore.JobPosition{}, false
}

// heldBefore matches dispatchjob.GroupHeldBeforeSQL: true iff an earlier
// member (strictly before pos) is FAILED/ERROR or PENDING with scheduled_for > now.
func (g *groupIndex) heldBefore(now time.Time, pos msgstore.JobPosition) bool {
	for _, m := range g.members {
		mpos := jobPos(m)
		if !mpos.Before(pos) {
			return false
		}
		if isHoldingAt(m, now) {
			return true
		}
	}
	return false
}
