package authcache

import (
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
)

// A value read from the database before an eviction must not be cached after
// it: the eviction would be undone for a whole TTL.
func TestSetAfterAnEvictionIsDiscarded(t *testing.T) {
	exp := time.Now().Add(time.Hour)
	for name, evict := range map[string]func(*Cache){
		"principal": func(c *Cache) { c.EvictPrincipal("prn_1") },
		"role":      func(c *Cache) { c.EvictRole("app:r") },
		"token":     func(c *Cache) { c.EvictTokenHash("h1") },
		"family":    func(c *Cache) { c.EvictFamily("fam") },
		"clear":     func(c *Cache) { c.Clear() },
	} {
		t.Run(name, func(t *testing.T) {
			c := New(time.Minute, nil)
			gen := c.Generation() // the reader, before its database read
			evict(c)              // the invalidation lands
			c.SetAuthority(&Authority{PrincipalID: "prn_1", Active: true}, gen)
			c.SetRole("app:r", []string{"a:b:c:d"}, true, gen)
			c.SetToken(&TokenRecord{TokenHash: "h1", PrincipalID: "prn_1", TokenFamily: "fam", ExpiresAt: exp}, gen)
			_, okA := c.GetAuthority("prn_1")
			_, _, okR := c.GetRole("app:r")
			_, okT := c.GetToken("h1")
			assert.False(t, okA, "authority")
			assert.False(t, okR, "role")
			assert.False(t, okT, "token")

			// A read that starts afterwards is cached.
			c.SetAuthority(&Authority{PrincipalID: "prn_1", Active: true}, c.Generation())
			_, okA = c.GetAuthority("prn_1")
			assert.True(t, okA)
		})
	}
}
