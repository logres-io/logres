package objstore

import (
	"context"
	"fmt"
	"slices"
	"strings"
	"sync"
	"sync/atomic"
	"time"
)

// MemBucket is a concurrency-safe in-memory Bucket enforcing strict
// If-None-Match (*) and If-Match (ETag) semantics. Used for unit tests,
// fencing tests, and simulated object-store latency benchmarks.
type MemBucket struct {
	mu      sync.RWMutex
	objects map[string]memObj
	seq     atomic.Uint64

	// Optional simulated round-trip latency for benchmarks.
	PutLatency time.Duration
	GetLatency time.Duration

	// Optional fault injection (protected by mu).
	FailNextPut error
}

type memObj struct {
	data []byte
	etag string
}

// NewMemBucket constructs an empty in-memory bucket.
func NewMemBucket() *MemBucket {
	return &MemBucket{objects: make(map[string]memObj)}
}

func (m *MemBucket) nextETag() string {
	return fmt.Sprintf(`"etag-%d"`, m.seq.Add(1))
}

func (m *MemBucket) sleep(ctx context.Context, d time.Duration) error {
	if d <= 0 {
		return nil
	}
	t := time.NewTimer(d)
	defer t.Stop()
	select {
	case <-ctx.Done():
		return ctx.Err()
	case <-t.C:
		return nil
	}
}

func (m *MemBucket) Get(ctx context.Context, key string) ([]byte, string, error) {
	if err := m.sleep(ctx, m.GetLatency); err != nil {
		return nil, "", err
	}
	m.mu.RLock()
	defer m.mu.RUnlock()
	o, ok := m.objects[key]
	if !ok {
		return nil, "", ErrNotFound
	}
	cp := append([]byte(nil), o.data...)
	return cp, o.etag, nil
}

func (m *MemBucket) PutIfAbsent(ctx context.Context, key string, data []byte) (string, error) {
	if err := m.sleep(ctx, m.PutLatency); err != nil {
		return "", err
	}
	m.mu.Lock()
	defer m.mu.Unlock()
	if m.FailNextPut != nil {
		err := m.FailNextPut
		m.FailNextPut = nil
		return "", err
	}
	if _, exists := m.objects[key]; exists {
		return "", ErrPreconditionFailed
	}
	etag := m.nextETag()
	m.objects[key] = memObj{data: append([]byte(nil), data...), etag: etag}
	return etag, nil
}

func (m *MemBucket) PutIfMatch(ctx context.Context, key string, expectedETag string, data []byte) (string, error) {
	if err := m.sleep(ctx, m.PutLatency); err != nil {
		return "", err
	}
	m.mu.Lock()
	defer m.mu.Unlock()
	if m.FailNextPut != nil {
		err := m.FailNextPut
		m.FailNextPut = nil
		return "", err
	}
	cur, ok := m.objects[key]
	if !ok || cur.etag != expectedETag {
		return "", ErrPreconditionFailed
	}
	etag := m.nextETag()
	m.objects[key] = memObj{data: append([]byte(nil), data...), etag: etag}
	return etag, nil
}

func (m *MemBucket) Put(ctx context.Context, key string, data []byte) (string, error) {
	if err := m.sleep(ctx, m.PutLatency); err != nil {
		return "", err
	}
	m.mu.Lock()
	defer m.mu.Unlock()
	if m.FailNextPut != nil {
		err := m.FailNextPut
		m.FailNextPut = nil
		return "", err
	}
	etag := m.nextETag()
	m.objects[key] = memObj{data: append([]byte(nil), data...), etag: etag}
	return etag, nil
}

func (m *MemBucket) List(_ context.Context, prefix string) ([]ObjectMeta, error) {
	m.mu.RLock()
	defer m.mu.RUnlock()
	var out []ObjectMeta
	for k, o := range m.objects {
		if strings.HasPrefix(k, prefix) {
			out = append(out, ObjectMeta{Key: k, ETag: o.etag, Size: int64(len(o.data))})
		}
	}
	slices.SortFunc(out, func(a, b ObjectMeta) int {
		return strings.Compare(a.Key, b.Key)
	})
	return out, nil
}

func (m *MemBucket) Delete(_ context.Context, key string) error {
	m.mu.Lock()
	defer m.mu.Unlock()
	delete(m.objects, key)
	return nil
}

// Corrupt replaces the raw bytes of key in place (tests only).
func (m *MemBucket) Corrupt(key string, raw []byte) {
	m.mu.Lock()
	defer m.mu.Unlock()
	o := m.objects[key]
	o.data = append([]byte(nil), raw...)
	m.objects[key] = o
}

// Count returns total stored objects (tests only).
func (m *MemBucket) Count() int {
	m.mu.RLock()
	defer m.mu.RUnlock()
	return len(m.objects)
}
