package server

import (
	"context"
	"encoding/json"
	"net/http"
	"net/http/httptest"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
)

type stubEventStore struct {
	msgstore.EventStore
	health msgstore.StoreHealth
}

func (s stubEventStore) Health(context.Context) msgstore.StoreHealth { return s.health }
func (s stubEventStore) Close() error                                { return nil }

type stubDispatchStore struct {
	msgstore.DispatchStore
	health msgstore.StoreHealth
}

func (s stubDispatchStore) Health(context.Context) msgstore.StoreHealth { return s.health }
func (s stubDispatchStore) Close() error                                { return nil }

func TestMsgStoreHealthAndReady(t *testing.T) {
	up := &msgstore.Store{
		Kind:   msgstore.KindFile,
		Events: stubEventStore{health: msgstore.StoreHealth{Status: msgstore.HealthUp, Kind: msgstore.KindFile}},
		Jobs:   stubDispatchStore{health: msgstore.StoreHealth{Status: msgstore.HealthUp, Kind: msgstore.KindFile, LSN: 42, LiveJobs: 7}},
	}
	down := &msgstore.Store{
		Kind:   msgstore.KindFile,
		Events: stubEventStore{health: msgstore.StoreHealth{Status: msgstore.HealthUp, Kind: msgstore.KindFile}},
		Jobs:   stubDispatchStore{health: msgstore.StoreHealth{Status: msgstore.HealthDown, Kind: msgstore.KindFile, Error: "disk full"}},
	}

	// /health/msg-store returns 200 for UP and 503 for DOWN.
	rec := httptest.NewRecorder()
	msgStoreHealth(up)(rec, httptest.NewRequest(http.MethodGet, MsgStoreHealthPath, nil))
	assert.Equal(t, http.StatusOK, rec.Code)
	var body msgstore.StoreHealth
	require.NoError(t, json.Unmarshal(rec.Body.Bytes(), &body))
	assert.Equal(t, msgstore.HealthUp, body.Status)
	assert.Equal(t, uint64(42), body.LSN)

	rec = httptest.NewRecorder()
	msgStoreHealth(down)(rec, httptest.NewRequest(http.MethodGet, MsgStoreHealthPath, nil))
	assert.Equal(t, http.StatusServiceUnavailable, rec.Code)
	body = msgstore.StoreHealth{}
	require.NoError(t, json.Unmarshal(rec.Body.Bytes(), &body))
	assert.Equal(t, msgstore.HealthDown, body.Status)
	assert.Equal(t, "disk full", body.Error)

	// /ready fails with 503 when runningMsgStore is DOWN, and succeeds when UP.
	prev := runningMsgStore.Swap(down)
	t.Cleanup(func() { runningMsgStore.Store(prev) })

	mr := metricsRouter(EnvCfg{PlatformEnabled: true})
	rec = httptest.NewRecorder()
	mr.ServeHTTP(rec, httptest.NewRequest(http.MethodGet, "/ready", nil))
	assert.Equal(t, http.StatusServiceUnavailable, rec.Code)

	runningMsgStore.Store(up)
	rec = httptest.NewRecorder()
	mr.ServeHTTP(rec, httptest.NewRequest(http.MethodGet, "/ready", nil))
	assert.Equal(t, http.StatusOK, rec.Code)
	var readyBody map[string]any
	require.NoError(t, json.Unmarshal(rec.Body.Bytes(), &readyBody))
	assert.Equal(t, "ready", readyBody["status"])
	assert.Equal(t, string(msgstore.HealthUp), readyBody["msg_store"])
}
