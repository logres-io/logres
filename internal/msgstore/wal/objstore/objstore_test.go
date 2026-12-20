package objstore_test

import (
	"bytes"
	"context"
	"encoding/json"
	"fmt"
	"io"
	"net/http"
	"slices"
	"strings"
	"sync"
	"testing"
	"time"

	"github.com/aws/aws-sdk-go-v2/aws"
	"github.com/aws/aws-sdk-go-v2/service/s3"
	"github.com/aws/aws-sdk-go-v2/service/s3/types"
	smithyhttp "github.com/aws/smithy-go/transport/http"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/msgstore/conformance"
	"github.com/logres-io/logres/internal/msgstore/engine"
	"github.com/logres-io/logres/internal/msgstore/wal/objstore"
	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/tsid"
)

func TestParseS3URI(t *testing.T) {
	b, p, err := objstore.ParseS3URI("s3://my-bucket")
	require.NoError(t, err)
	assert.Equal(t, "my-bucket", b)
	assert.Equal(t, "", p)

	b, p, err = objstore.ParseS3URI("s3://fast--use1-az4--x-s3/fc/msgstore/")
	require.NoError(t, err)
	assert.Equal(t, "fast--use1-az4--x-s3", b)
	assert.Equal(t, "fc/msgstore", p)

	_, _, err = objstore.ParseS3URI("file:///tmp/x")
	require.Error(t, err)
	_, _, err = objstore.ParseS3URI("s3:///no-bucket")
	require.Error(t, err)
}

func TestWALAppendReplaySnapshotPrune(t *testing.T) {
	ctx := context.Background()
	bucket := objstore.NewMemBucket()

	w, err := objstore.Open(ctx, bucket, nil, objstore.Options{WriterID: "w1"})
	require.NoError(t, err)
	assert.Equal(t, uint64(1), w.Epoch())

	lsn1, err := w.AppendBatch(ctx, []msgstore.Frame{
		{Type: msgstore.FrameEventBatch, Body: []byte("ev-1")},
		{Type: msgstore.FrameJobCreate, Body: []byte("job-1")},
	})
	require.NoError(t, err)
	assert.Equal(t, uint64(2), lsn1)

	lsn2, err := w.AppendBatch(ctx, []msgstore.Frame{
		{Type: msgstore.FrameJobTransition, Body: []byte("tr-1")},
	})
	require.NoError(t, err)
	assert.Equal(t, uint64(3), lsn2)

	// Snapshot at LSN 2 and prune strictly below 2.
	require.NoError(t, w.WriteSnapshot(ctx, 2, bytes.NewReader([]byte("snap-payload-2"))))
	require.NoError(t, w.PruneBefore(ctx, 2))
	require.NoError(t, w.Close())

	// Reopen as a new writer: epoch bumps to 2, snapshot LSN 2 loads, LSN 3 replays.
	w2, err := objstore.Open(ctx, bucket, nil, objstore.Options{WriterID: "w2"})
	require.NoError(t, err)
	defer func() { _ = w2.Close() }()
	assert.Equal(t, uint64(2), w2.Epoch())

	snapLSN, rc, err := w2.LatestSnapshot(ctx)
	require.NoError(t, err)
	require.Equal(t, uint64(2), snapLSN)
	rawSnap, err := io.ReadAll(rc)
	require.NoError(t, err)
	require.NoError(t, rc.Close())
	assert.Equal(t, []byte("snap-payload-2"), rawSnap)

	var replayed []uint64
	var bodies []string
	err = w2.Replay(ctx, snapLSN, func(lsn uint64, f msgstore.Frame) error {
		replayed = append(replayed, lsn)
		bodies = append(bodies, string(f.Body))
		return nil
	})
	require.NoError(t, err)
	assert.Equal(t, []uint64{3}, replayed)
	assert.Equal(t, []string{"tr-1"}, bodies)

	// Next append continues monotonically at LSN 4.
	lsn3, err := w2.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: []byte("ev-4")}})
	require.NoError(t, err)
	assert.Equal(t, uint64(4), lsn3)
}

func TestWALSplitBrainFencing(t *testing.T) {
	ctx := context.Background()
	bucket := objstore.NewMemBucket()

	// Writer A opens epoch 1 and appends frames 1..2.
	wA, err := objstore.Open(ctx, bucket, nil, objstore.Options{WriterID: "writer-A"})
	require.NoError(t, err)
	defer func() { _ = wA.Close() }()
	lsnA, err := wA.AppendBatch(ctx, []msgstore.Frame{
		{Type: msgstore.FrameEventBatch, Body: []byte("from-A-1")},
		{Type: msgstore.FrameEventBatch, Body: []byte("from-A-2")},
	})
	require.NoError(t, err)
	assert.Equal(t, uint64(2), lsnA)

	// Writer B takes over (epoch 2) and writes its fence block at the next seq.
	wB, err := objstore.Open(ctx, bucket, nil, objstore.Options{WriterID: "writer-B"})
	require.NoError(t, err)
	defer func() { _ = wB.Close() }()
	assert.Equal(t, uint64(2), wB.Epoch())

	// Zombie Writer A tries to append — MUST be fenced via If-None-Match: *!
	_, err = wA.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: []byte("zombie-write")}})
	require.ErrorIs(t, err, objstore.ErrFenced)

	// Zombie Writer A tries to update manifest via WriteSnapshot — MUST be fenced via If-Match!
	err = wA.WriteSnapshot(ctx, 2, bytes.NewReader([]byte("zombie-snap")))
	require.ErrorIs(t, err, objstore.ErrFenced)

	// Writer B continues appending cleanly at LSN 3.
	lsnB, err := wB.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: []byte("from-B-3")}})
	require.NoError(t, err)
	assert.Equal(t, uint64(3), lsnB)

	// Full replay observes only A's committed frames (1,2) and B's frame (3) — zero zombie data.
	var bodies []string
	require.NoError(t, wB.Replay(ctx, 0, func(_ uint64, f msgstore.Frame) error {
		bodies = append(bodies, string(f.Body))
		return nil
	}))
	assert.Equal(t, []string{"from-A-1", "from-A-2", "from-B-3"}, bodies)
}

func TestWALCorruptBlockFailsLoud(t *testing.T) {
	ctx := context.Background()
	bucket := objstore.NewMemBucket()

	w, err := objstore.Open(ctx, bucket, nil, objstore.Options{})
	require.NoError(t, err)
	_, err = w.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: []byte("good")}})
	require.NoError(t, err)
	require.NoError(t, w.Close())

	// Flip a byte in the data WAL block (seq 2; seq 1 is the open fence block).
	objs, err := bucket.List(ctx, "wal/")
	require.NoError(t, err)
	require.GreaterOrEqual(t, len(objs), 2)
	targetKey := objs[len(objs)-1].Key
	raw, _, err := bucket.Get(ctx, targetKey)
	require.NoError(t, err)
	raw[len(raw)-1] ^= 0xff
	bucket.Corrupt(targetKey, raw)

	_, err = objstore.Open(ctx, bucket, nil, objstore.Options{})
	require.ErrorIs(t, err, msgstore.ErrCorruptWAL)
}

func TestWALTieredHotColdBuckets(t *testing.T) {
	ctx := context.Background()
	hotWAL := objstore.NewMemBucket()
	coldStore := objstore.NewMemBucket()

	w, err := objstore.Open(ctx, hotWAL, coldStore, objstore.Options{})
	require.NoError(t, err)
	_, err = w.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: []byte("hot")}})
	require.NoError(t, err)
	require.NoError(t, w.WriteSnapshot(ctx, 1, bytes.NewReader([]byte("cold-snapshot"))))
	require.NoError(t, w.Close())

	walObjs, err := hotWAL.List(ctx, "wal/")
	require.NoError(t, err)
	assert.NotEmpty(t, walObjs)
	hotSnaps, err := hotWAL.List(ctx, "snapshots/")
	require.NoError(t, err)
	assert.Empty(t, hotSnaps, "snapshots must land in cold bucket, not hot WAL bucket")

	coldSnaps, err := coldStore.List(ctx, "snapshots/")
	require.NoError(t, err)
	assert.Len(t, coldSnaps, 1)
}

func TestEngineConformanceOverObjStore(t *testing.T) {
	conformance.RunAll(t, func(t *testing.T) *msgstore.Store {
		t.Helper()
		ctx := context.Background()
		walBucket := objstore.NewMemBucket()
		coldBucket := objstore.NewMemBucket()
		w, err := objstore.Open(ctx, walBucket, coldBucket, objstore.Options{})
		require.NoError(t, err)
		cfg := msgstore.DefaultConfig()
		cfg.Store = "s3://test-cold/msgstore"
		cfg.WAL = "s3://test-hot/msgstore"
		cfg.SyncInterval = 0
		eng, err := engine.Open(ctx, cfg, w)
		require.NoError(t, err)
		t.Cleanup(func() { _ = eng.Close() })
		return eng.Store()
	})
}

// TestObjStoreGroupCommitLatencyProfile measures adaptive group-commit
// throughput under simulated S3 Express One Zone (5 ms PUT) and S3 Standard
// (25 ms PUT) object-store round-trip latencies.
func TestObjStoreGroupCommitLatencyProfile(t *testing.T) {
	if testing.Short() {
		t.Skip("skipping simulated object-store latency profile in -short mode")
	}
	profiles := []struct {
		name    string
		putLat  time.Duration
		workers int
		perW    int
	}{
		{"S3_Express_5ms_64w", 5 * time.Millisecond, 64, 20},
		{"S3_Standard_25ms_64w", 25 * time.Millisecond, 64, 10},
	}

	for _, prof := range profiles {
		t.Run(prof.name, func(t *testing.T) {
			ctx := context.Background()
			hot := objstore.NewMemBucket()
			cold := objstore.NewMemBucket()
			w, err := objstore.Open(ctx, hot, cold, objstore.Options{})
			require.NoError(t, err)
			// Enable simulated PUT latency after startup open.
			hot.PutLatency = prof.putLat

			cfg := msgstore.DefaultConfig()
			cfg.Store = "s3://bench-cold/msgstore"
			cfg.WAL = "s3://bench-hot/msgstore"
			cfg.SyncInterval = 0 // adaptive group commit
			eng, err := engine.Open(ctx, cfg, w)
			require.NoError(t, err)
			defer func() { _ = eng.Close() }()
			st := eng.Store()

			total := prof.workers * prof.perW
			lats := make([]time.Duration, total)
			start := time.Now()
			var wg sync.WaitGroup
			for wi := range prof.workers {
				wg.Go(func() {
					now := time.Now().UTC()
					for j := range prof.perW {
						idx := wi*prof.perW + j
						id := tsid.GenerateUntyped()
						t0 := time.Now()
						res, ierr := st.Events.Ingest(ctx, []event.Event{{
							ID:              id,
							SpecVersion:     "1.0",
							Type:            "orders:order:created",
							Source:          "bench",
							Subject:         "ord:" + id,
							Time:            now,
							Data:            json.RawMessage(`{"amount":42}`),
							DeduplicationID: "dedup-" + id,
							CreatedAt:       now,
						}})
						require.NoError(t, ierr)
						require.Equal(t, 1, res.Inserted)
						lats[idx] = time.Since(t0)
					}
				})
			}
			wg.Wait()
			elapsed := time.Since(start)
			slices.Sort(lats)
			p50 := lats[len(lats)/2]
			p99 := lats[(len(lats)*99)/100]
			objs, err := hot.List(ctx, "wal/")
			require.NoError(t, err)
			puts := len(objs) - 1 // exclude initial fence block
			rate := float64(total) / elapsed.Seconds()
			t.Logf("%s: %d single-events in %v -> %.0f ev/s (p50=%v p99=%v, PUTs=%d, avgBatch=%.1f)",
				prof.name, total, elapsed.Round(time.Millisecond), rate, p50.Round(time.Microsecond), p99.Round(time.Microsecond),
				puts, float64(total)/float64(max(puts, 1)))
		})
	}
}

// ── Fake AWS S3 API test for S3Bucket ─────────────────────────────────────

type fakeS3Client struct {
	mu      sync.Mutex
	objects map[string]struct {
		data []byte
		etag string
	}
	seq int
}

func newFakeS3Client() *fakeS3Client {
	return &fakeS3Client{objects: make(map[string]struct {
		data []byte
		etag string
	})}
}

func (f *fakeS3Client) PutObject(_ context.Context, in *s3.PutObjectInput, _ ...func(*s3.Options)) (*s3.PutObjectOutput, error) {
	f.mu.Lock()
	defer f.mu.Unlock()
	key := aws.ToString(in.Key)
	if aws.ToString(in.IfNoneMatch) == "*" {
		if _, exists := f.objects[key]; exists {
			return nil, &smithyhttp.ResponseError{Response: &smithyhttp.Response{Response: &http.Response{StatusCode: http.StatusPreconditionFailed}}}
		}
	}
	if in.IfMatch != nil {
		cur, exists := f.objects[key]
		if !exists || cur.etag != aws.ToString(in.IfMatch) {
			return nil, &smithyhttp.ResponseError{Response: &smithyhttp.Response{Response: &http.Response{StatusCode: http.StatusPreconditionFailed}}}
		}
	}
	body, err := io.ReadAll(in.Body)
	if err != nil {
		return nil, err
	}
	f.seq++
	etag := fmt.Sprintf(`"s3-etag-%d"`, f.seq)
	f.objects[key] = struct {
		data []byte
		etag string
	}{data: body, etag: etag}
	return &s3.PutObjectOutput{ETag: aws.String(etag)}, nil
}

func (f *fakeS3Client) GetObject(_ context.Context, in *s3.GetObjectInput, _ ...func(*s3.Options)) (*s3.GetObjectOutput, error) {
	f.mu.Lock()
	defer f.mu.Unlock()
	obj, exists := f.objects[aws.ToString(in.Key)]
	if !exists {
		return nil, &types.NoSuchKey{}
	}
	return &s3.GetObjectOutput{
		Body: io.NopCloser(bytes.NewReader(obj.data)),
		ETag: aws.String(obj.etag),
	}, nil
}

func (f *fakeS3Client) ListObjectsV2(_ context.Context, in *s3.ListObjectsV2Input, _ ...func(*s3.Options)) (*s3.ListObjectsV2Output, error) {
	f.mu.Lock()
	defer f.mu.Unlock()
	prefix := aws.ToString(in.Prefix)
	var keys []string
	for k := range f.objects {
		if strings.HasPrefix(k, prefix) {
			keys = append(keys, k)
		}
	}
	slices.Sort(keys)
	// Paginate 1 item at a time to exercise ContinuationToken handling.
	start := 0
	if in.ContinuationToken != nil {
		_, _ = fmt.Sscanf(aws.ToString(in.ContinuationToken), "%d", &start)
	}
	if start >= len(keys) {
		return &s3.ListObjectsV2Output{}, nil
	}
	k := keys[start]
	o := f.objects[k]
	out := &s3.ListObjectsV2Output{
		Contents: []types.Object{{Key: aws.String(k), ETag: aws.String(o.etag), Size: aws.Int64(int64(len(o.data)))}},
	}
	if start+1 < len(keys) {
		out.IsTruncated = aws.Bool(true)
		out.NextContinuationToken = aws.String(fmt.Sprintf("%d", start+1))
	}
	return out, nil
}

func (f *fakeS3Client) DeleteObject(_ context.Context, in *s3.DeleteObjectInput, _ ...func(*s3.Options)) (*s3.DeleteObjectOutput, error) {
	f.mu.Lock()
	defer f.mu.Unlock()
	delete(f.objects, aws.ToString(in.Key))
	return &s3.DeleteObjectOutput{}, nil
}

func TestS3BucketConditionalWritesAndPagination(t *testing.T) {
	ctx := context.Background()
	fake := newFakeS3Client()
	b := objstore.NewS3BucketWithClient(fake, "my-bucket", "fc/prod")

	_, _, err := b.Get(ctx, "manifest.json")
	require.ErrorIs(t, err, objstore.ErrNotFound)

	etag1, err := b.PutIfAbsent(ctx, "manifest.json", []byte(`{"epoch":1}`))
	require.NoError(t, err)
	require.NotEmpty(t, etag1)

	_, err = b.PutIfAbsent(ctx, "manifest.json", []byte(`{"epoch":2}`))
	require.ErrorIs(t, err, objstore.ErrPreconditionFailed)

	_, err = b.PutIfMatch(ctx, "manifest.json", `"wrong-etag"`, []byte(`{"epoch":2}`))
	require.ErrorIs(t, err, objstore.ErrPreconditionFailed)

	etag2, err := b.PutIfMatch(ctx, "manifest.json", etag1, []byte(`{"epoch":2}`))
	require.NoError(t, err)
	assert.NotEqual(t, etag1, etag2)

	_, err = b.PutIfAbsent(ctx, "items/item-0001", []byte("a"))
	require.NoError(t, err)
	_, err = b.PutIfAbsent(ctx, "items/item-0002", []byte("b"))
	require.NoError(t, err)

	listed, err := b.List(ctx, "items/")
	require.NoError(t, err)
	require.Len(t, listed, 2)
	assert.Equal(t, "items/item-0001", listed[0].Key)
	assert.Equal(t, "items/item-0002", listed[1].Key)

	require.NoError(t, b.Delete(ctx, "items/item-0001"))
	listed, err = b.List(ctx, "items/")
	require.NoError(t, err)
	require.Len(t, listed, 1)
	assert.Equal(t, "items/item-0002", listed[0].Key)

	// Confirm WAL opens and fences cleanly on top of S3Bucket.
	w, err := objstore.Open(ctx, b, nil, objstore.Options{WriterID: "s3-node"})
	require.NoError(t, err)
	defer func() { _ = w.Close() }()
	assert.Equal(t, uint64(3), w.Epoch())
}

// retrySimBucket simulates an object-store SDK retry where PutIfAbsent writes
// the object on the first network attempt (whose 200 OK was lost) and then
// returns ErrPreconditionFailed to the caller.
type retrySimBucket struct {
	objstore.Bucket
	simulateDuplicateRetry bool
}

func (r *retrySimBucket) PutIfAbsent(ctx context.Context, key string, data []byte) (string, error) {
	etag, err := r.Bucket.PutIfAbsent(ctx, key, data)
	if err != nil {
		return "", err
	}
	if r.simulateDuplicateRetry {
		return "", objstore.ErrPreconditionFailed
	}
	return etag, nil
}

func TestWALIdempotentSameEpochRetryAndFencedSnapshotSkip(t *testing.T) {
	ctx := context.Background()
	hotMem := objstore.NewMemBucket()
	coldMem := objstore.NewMemBucket()
	hot := &retrySimBucket{Bucket: hotMem}

	w1, err := objstore.Open(ctx, hot, coldMem, objstore.Options{WriterID: "w1"})
	require.NoError(t, err)
	defer func() { _ = w1.Close() }()

	// Simulate SDK retry returning ErrPreconditionFailed after our own block landed:
	// same epoch + matching SHA-256 payload digest must succeed without self-fencing!
	hot.simulateDuplicateRetry = true
	lsn, err := w1.AppendBatch(ctx, []msgstore.Frame{
		{Type: msgstore.FrameEventBatch, Body: []byte("idempotent-1")},
		{Type: msgstore.FrameEventBatch, Body: []byte("idempotent-2")},
	})
	require.NoError(t, err)
	assert.Equal(t, uint64(2), lsn)
	assert.False(t, w1.Fenced())
	hot.simulateDuplicateRetry = false

	// Now let Writer 2 take over epoch 2 so w1 becomes genuinely fenced.
	w2, err := objstore.Open(ctx, hotMem, coldMem, objstore.Options{WriterID: "w2"})
	require.NoError(t, err)
	defer func() { _ = w2.Close() }()

	_, err = w1.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: []byte("zombie")}})
	require.ErrorIs(t, err, objstore.ErrFenced)
	assert.True(t, w1.Fenced())

	// Once fenced, w1.WriteSnapshot must return ErrFenced immediately WITHOUT
	// uploading any zombie snapshot object into coldBucket!
	err = w1.WriteSnapshot(ctx, 2, bytes.NewReader([]byte("zombie-cold-snapshot")))
	require.ErrorIs(t, err, objstore.ErrFenced)
	snaps, err := coldMem.List(ctx, "snapshots/")
	require.NoError(t, err)
	assert.Empty(t, snaps, "fenced writer must not upload snapshot objects to cold bucket")
}
