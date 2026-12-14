package processing

import "github.com/logres-io/logres/internal/netguard"

// These tests deliver to httptest servers, which listen on loopback; the
// production policy refuses that on purpose (see internal/netguard).
func init() { netguard.Default.AllowLoopback = true }
