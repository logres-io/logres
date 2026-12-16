package event

import (
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/searchkey"
)

func TestNonPlatformEventHitsSQL(t *testing.T) {
	since := time.Date(2026, 12, 1, 0, 0, 0, 0, time.UTC)
	until := time.Date(2026, 12, 8, 0, 0, 0, 0, time.UTC)

	sql, args := nonPlatformEventHitsSQL(KeyQuery{
		ClientID: searchkey.NoClient,
		Key:      "order",
		Value:    "555",
		Since:    &since,
		Until:    &until,
		Limit:    25,
	})
	assert.Contains(t, sql, "JOIN msg_events_read e ON e.id = k.event_id AND e.created_at = k.created_at")
	assert.Contains(t, sql, "e.application IS DISTINCT FROM 'platform'")
	assert.Contains(t, sql, "k.client_id = $1")
	assert.Contains(t, sql, "ORDER BY k.created_at DESC, k.event_id DESC LIMIT $6")
	require.Equal(t, []any{"", "order", "555", since, until, 26}, args)

	multiSQL, multiArgs := nonPlatformEventHitsSQL(KeyQuery{
		ClientIDs: []string{"clt_1", searchkey.NoClient},
		Key:       "order",
		Value:     "555",
		Limit:     10,
	})
	assert.Contains(t, multiSQL, "k.client_id = ANY($1)")
	assert.Contains(t, multiSQL, "(k.client_id <> '' OR e.application IS DISTINCT FROM 'platform')")
	require.Equal(t, []any{[]string{"clt_1", ""}, "order", "555", 11}, multiArgs)
}
