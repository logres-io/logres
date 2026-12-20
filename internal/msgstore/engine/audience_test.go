package engine

import (
	"bytes"
	"encoding/json"
	"testing"
	"time"

	"github.com/klauspost/compress/zstd"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/platform/event"
)

func TestEventAudienceCodecAndBackwardCompat(t *testing.T) {
	now := time.Now().UTC().Truncate(time.Microsecond)
	appA := "orders-app"
	evWithAud := event.Event{
		ID:              "0HZX000000001",
		SpecVersion:     "1.0",
		Type:            "platform:lifecycle:client:changed",
		Source:          "platform",
		Subject:         "platform.client.clt_1",
		Time:            now,
		Data:            json.RawMessage(`{"ok":true}`),
		DeduplicationID: "0HZX000000001",
		CreatedAt:       now,
		DataSize:        11,
		Audience:        &appA,
	}

	// 1) V2 frame batch round-trips Audience.
	v2Body := encodeEventBatch([]event.Event{evWithAud})
	decodedV2, err := decodeEventBatchWithFlags(v2Body, msgstore.FlagEventBatchV2)
	require.NoError(t, err)
	require.Len(t, decodedV2, 1)
	require.NotNil(t, decodedV2[0].Audience)
	assert.Equal(t, appA, *decodedV2[0].Audience)

	// 2) Legacy V1 frame batch (no Audience field, flags == 0) decodes cleanly.
	var v1Writer msgstore.BinWriter
	v1Writer.Uint32(1)
	v1Writer.String(evWithAud.ID)
	v1Writer.String(evWithAud.SpecVersion)
	v1Writer.String(evWithAud.Type)
	v1Writer.String(evWithAud.Source)
	v1Writer.String(evWithAud.Subject)
	v1Writer.Time(evWithAud.Time)
	v1Writer.Bytes(evWithAud.Data)
	v1Writer.Uint32(0)
	v1Writer.String(evWithAud.DeduplicationID)
	v1Writer.StringPtr(nil)
	v1Writer.StringPtr(nil)
	v1Writer.StringPtr(nil)
	v1Writer.StringPtr(nil)
	v1Writer.Time(evWithAud.CreatedAt)
	encodeStoredPayload(&v1Writer, nil)
	v1Writer.Int32(int32(evWithAud.DataSize))
	v1Writer.Bool(false)

	decodedV1, err := decodeEventBatchWithFlags(v1Writer.Buf, 0)
	require.NoError(t, err)
	require.Len(t, decodedV1, 1)
	assert.Equal(t, evWithAud.ID, decodedV1[0].ID)
	assert.Nil(t, decodedV1[0].Audience)

	// 3) V2 snapshot round-trips Audience.
	evSt := newEventState(24 * time.Hour)
	evSt.applyBatch([]event.Event{evWithAud}, 7)
	jbSt := newJobState(1000)
	snapBytes, err := encodeSnapshot(evSt, jbSt)
	require.NoError(t, err)

	evRestored := newEventState(24 * time.Hour)
	jbRestored := newJobState(1000)
	require.NoError(t, decodeSnapshot(bytes.NewReader(snapBytes), 7, evRestored, jbRestored))
	got := evRestored.findByIDScoped(evWithAud.ID, nil)
	require.NotNil(t, got)
	require.NotNil(t, got.Audience)
	assert.Equal(t, appA, *got.Audience)

	// 4) Legacy V1 snapshot decodes cleanly.
	var snapV1 msgstore.BinWriter
	snapV1.Buf = append(snapV1.Buf, snapshotMagic...)
	snapV1.Uint8(snapshotVersionV1)
	snapV1.Buf = append(snapV1.Buf, v1Writer.Buf...) // 1 event in V1 layout
	snapV1.Uint32(0)                                 // 0 dedup
	snapV1.Uint32(0)                                 // 0 jobs
	snapV1.Uint32(0)                                 // 0 attempts
	var compBuf bytes.Buffer
	zw, err := zstd.NewWriter(&compBuf)
	require.NoError(t, err)
	_, err = zw.Write(snapV1.Buf)
	require.NoError(t, err)
	require.NoError(t, zw.Close())

	evRestoredV1 := newEventState(24 * time.Hour)
	jbRestoredV1 := newJobState(1000)
	require.NoError(t, decodeSnapshot(bytes.NewReader(compBuf.Bytes()), 3, evRestoredV1, jbRestoredV1))
	gotV1 := evRestoredV1.findByIDScoped(evWithAud.ID, nil)
	require.NotNil(t, gotV1)
	assert.Nil(t, gotV1.Audience)
}

func TestBuildFanOutJobsRespectsEventAudience(t *testing.T) {
	now := time.Now().UTC().Truncate(time.Microsecond)
	appA := "orders-app"
	appB := "billing-app"

	subs := []fanOutSub{
		{
			ID:                "sub_a_lifecycle",
			ApplicationCode:   &appA,
			Target:            "https://orders.example.com/hook",
			Mode:              common.DispatchImmediate,
			EventTypePatterns: []string{"platform:lifecycle:client:changed", "custom:domain:item:updated"},
		},
		{
			ID:                "sub_b_lifecycle",
			ApplicationCode:   &appB,
			Target:            "https://billing.example.com/hook",
			Mode:              common.DispatchImmediate,
			EventTypePatterns: []string{"platform:lifecycle:client:changed", "custom:domain:item:updated"},
		},
		{
			ID:                "sub_unscoped",
			ApplicationCode:   nil,
			Target:            "https://console.example.com/hook",
			Mode:              common.DispatchImmediate,
			EventTypePatterns: []string{"platform:lifecycle:client:changed", "custom:domain:item:updated"},
		},
	}

	// 1) Addressed platform:lifecycle event reaches ONLY orders-app (SEC-16).
	evPlatformAddressed := event.Event{
		ID:        "0HZX000000010",
		Type:      "platform:lifecycle:client:changed",
		Source:    "platform",
		Data:      json.RawMessage(`{}`),
		CreatedAt: now,
		Audience:  &appA,
	}
	jobs := buildFanOutJobs([]event.Event{evPlatformAddressed}, subs)
	require.Len(t, jobs, 1)
	assert.Equal(t, "sub_a_lifecycle", jobs[0].SubscriptionID)

	// 2) Unaddressed platform:lifecycle event reaches ONLY unscoped console subscription,
	//    never leaking to application-scoped subscriptions.
	evPlatformRecord := event.Event{
		ID:        "0HZX000000011",
		Type:      "platform:lifecycle:client:changed",
		Source:    "platform",
		Data:      json.RawMessage(`{}`),
		CreatedAt: now,
	}
	jobs = buildFanOutJobs([]event.Event{evPlatformRecord}, subs)
	require.Len(t, jobs, 1)
	assert.Equal(t, "sub_unscoped", jobs[0].SubscriptionID)

	// 3) Addressed non-platform event reaches ONLY orders-app, not billing-app or unscoped.
	evCustomAddressed := event.Event{
		ID:        "0HZX000000012",
		Type:      "custom:domain:item:updated",
		Source:    "orders",
		Data:      json.RawMessage(`{}`),
		CreatedAt: now,
		Audience:  &appA,
	}
	jobs = buildFanOutJobs([]event.Event{evCustomAddressed}, subs)
	require.Len(t, jobs, 1)
	assert.Equal(t, "sub_a_lifecycle", jobs[0].SubscriptionID)
}
