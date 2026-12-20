package engine

import (
	"context"
	"errors"
	"log/slog"
	"testing"
)

func TestHostTakeWithoutPendingOrMemoryTrapsWithoutPanic(t *testing.T) {
	e := &Engine{log: slog.Default()}

	// Outside an engine call (no callState in ctx): must not panic.
	e.hostTake(context.Background(), nil, []uint64{0})

	// Pending is nil: records ErrTrap on callState without panicking.
	ctx, st := withState(context.Background(), nil)
	e.hostTake(ctx, nil, []uint64{0})
	if !errors.Is(st.trapErr, ErrTrap) {
		t.Fatalf("nil pending: trapErr = %v, want ErrTrap", st.trapErr)
	}

	// Pending is non-nil but module memory cannot satisfy the write: records ErrTrap without panicking.
	ctx2, st2 := withState(context.Background(), nil)
	st2.pending = []byte("payload")
	e.hostTake(ctx2, nil, []uint64{0})
	if !errors.Is(st2.trapErr, ErrTrap) {
		t.Fatalf("unwritable memory: trapErr = %v, want ErrTrap", st2.trapErr)
	}
	if st2.pending != nil {
		t.Fatal("pending frame was not cleared on trap")
	}
}
