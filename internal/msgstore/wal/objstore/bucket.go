// Package objstore implements a vendor-neutral, conditional-PUT WALBackend
// (msgstore.WALBackend) over any S3-compatible object store: AWS S3 Express
// One Zone, AWS S3 Standard, MinIO, Cloudflare R2, Google Cloud Storage, or
// Azure Blob Storage (docs/message-store-design.md §5.2).
//
// Durability and single-writer fencing rely exclusively on standard conditional
// writes (If-None-Match: * for immutable WAL blocks; If-Match: <etag> for
// manifest epoch bumps) — zero AWS-specific APIs and zero external lock
// servers.
package objstore

import (
	"context"
	"errors"
	"fmt"
	"strings"
)

var (
	// ErrNotFound is returned by Bucket.Get when an object key does not exist.
	ErrNotFound = errors.New("objstore: object not found")
	// ErrPreconditionFailed is returned by PutIfAbsent / PutIfMatch when a
	// concurrent writer already created or modified the object.
	ErrPreconditionFailed = errors.New("objstore: precondition failed")
	// ErrFenced is returned by WAL operations when another writer has advanced
	// the manifest epoch or claimed the next WAL block sequence. The engine
	// treats this as fatal health loss and fails closed until restarted.
	ErrFenced = errors.New("objstore: writer fenced by newer epoch")
)

// ObjectMeta describes one object returned by Bucket.List.
type ObjectMeta struct {
	Key  string
	ETag string
	Size int64
}

// Bucket is the minimal conditional-PUT object-store contract required by WAL.
// Every key is relative to the bucket's configured prefix.
type Bucket interface {
	// Get returns the full object body and its current ETag, or ErrNotFound.
	Get(ctx context.Context, key string) (data []byte, etag string, err error)
	// PutIfAbsent creates key only if it does not exist (If-None-Match: *).
	// Returns ErrPreconditionFailed if key already exists.
	PutIfAbsent(ctx context.Context, key string, data []byte) (etag string, err error)
	// PutIfMatch overwrites key only if its current ETag equals expectedETag
	// (If-Match: expectedETag). Returns ErrPreconditionFailed on mismatch.
	PutIfMatch(ctx context.Context, key string, expectedETag string, data []byte) (etag string, err error)
	// Put unconditionally writes key.
	Put(ctx context.Context, key string, data []byte) (etag string, err error)
	// List returns all objects whose key starts with prefix, sorted
	// lexicographically by Key.
	List(ctx context.Context, prefix string) ([]ObjectMeta, error)
	// Delete removes key; deleting a missing key is a no-op.
	Delete(ctx context.Context, key string) error
}

// ParseS3URI splits "s3://bucket/optional/prefix" into (bucket, prefix).
func ParseS3URI(raw string) (bucket, prefix string, err error) {
	if !strings.HasPrefix(raw, "s3://") {
		return "", "", fmt.Errorf("objstore: unsupported URI %q (expected s3://bucket[/prefix])", raw)
	}
	rest := strings.TrimPrefix(raw, "s3://")
	bucket, prefix, _ = strings.Cut(rest, "/")
	bucket = strings.TrimSpace(bucket)
	prefix = strings.Trim(strings.TrimSpace(prefix), "/")
	if bucket == "" {
		return "", "", fmt.Errorf("objstore: empty bucket in URI %q", raw)
	}
	return bucket, prefix, nil
}
