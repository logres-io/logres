package scheduler

import "github.com/logres-io/logres/internal/netguard"

// These tests fire jobs at httptest servers, which listen on loopback; the
// production policy refuses that on purpose (see internal/netguard).
func init() { netguard.Default.AllowLoopback = true }
