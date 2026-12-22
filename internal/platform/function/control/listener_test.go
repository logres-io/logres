package control

import "testing"

// A wait that ends without a notification leaves nothing behind.
func TestListener_AbandonedWaitsAreForgotten(t *testing.T) {
	l := NewListener(nil, nil)

	_, first := l.Wait("a")
	kept, second := l.Wait("a")
	_, third := l.Wait("a")
	first()
	third()
	if n := len(l.waiters["a"]); n != 1 {
		t.Fatalf("waiters = %d, want 1", n)
	}
	l.wake("a")
	select {
	case <-kept:
	default:
		t.Fatal("the waiter that stayed was not woken")
	}
	second() // after the wake: nothing to do

	_, forget := l.Wait("b")
	forget()
	forget()
	if len(l.waiters) != 0 {
		t.Fatalf("waiters = %v, want none", l.waiters)
	}
}
