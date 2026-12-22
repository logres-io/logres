// Package streamdispatch handles fast-path dispatch for STREAM event types
// (ephemeral high-volume telemetry). STREAM events bypass msg_events and
// msg_dispatch_jobs on the 2xx happy path: matching subscriptions are fanned
// out in memory, compressed once with zstd, and published directly to the
// dispatch queue with a self-contained StreamPayload (zero secrets).
//
// Held subscriptions (paused or disabled, or on a paused or disabled
// connection), held dispatch pools, and oversized payloads (>190 KiB
// compressed base64) fall back cleanly so zero data is lost.
package streamdispatch

import (
	"bytes"
	"encoding/base64"
	"errors"
	"fmt"
	"io"
	"sync"

	"github.com/klauspost/compress/zstd"
)

// MaxCompressedBase64Bytes caps the base64-encoded zstd payload carried inside
// a queue message's StreamPayload. 190 KiB leaves headroom for the JSON
// envelope, metadata and UTF-8 overhead even under a 256 KiB message limit
// (SQS's own is 1 MiB, for a message and for a whole batch; the publisher cuts
// its batches by size).
// Events exceeding this cap fall back transparently to the DURABLE path.
const MaxCompressedBase64Bytes = 190 * 1024

// DefaultMaxDecodedBytes bounds zstd decompression on /api/dispatch/stream-process
// to prevent unbounded allocation from corrupted or hostile frames.
const DefaultMaxDecodedBytes = 10 << 20 // 10 MiB

var zstdEncoder = sync.OnceValues(func() (*zstd.Encoder, error) {
	return zstd.NewWriter(nil, zstd.WithEncoderLevel(zstd.SpeedDefault))
})

// EncodePayload zstd-compresses raw and returns standard base64 text.
func EncodePayload(raw []byte) (string, error) {
	enc, err := zstdEncoder()
	if err != nil {
		return "", fmt.Errorf("streamdispatch: zstd encoder: %w", err)
	}
	compressed := enc.EncodeAll(raw, make([]byte, 0, len(raw)/2))
	return base64.StdEncoding.EncodeToString(compressed), nil
}

// ErrPayloadTooLarge is returned by DecodePayload when a decompressed frame
// exceeds maxBytes.
var ErrPayloadTooLarge = errors.New("streamdispatch: decoded payload exceeds limit")

// DecodePayload decodes a base64 zstd frame produced by EncodePayload.
// maxBytes <= 0 defaults to DefaultMaxDecodedBytes.
func DecodePayload(b64 string, maxBytes int) ([]byte, error) {
	if maxBytes <= 0 {
		maxBytes = DefaultMaxDecodedBytes
	}
	compressed, err := base64.StdEncoding.DecodeString(b64)
	if err != nil {
		return nil, fmt.Errorf("streamdispatch: base64 decode: %w", err)
	}
	maxWindow := uint64(max(maxBytes, DefaultMaxDecodedBytes)) //nolint:gosec // positive int
	zr, err := zstd.NewReader(bytes.NewReader(compressed),
		zstd.WithDecoderConcurrency(1),
		zstd.WithDecoderMaxMemory(maxWindow),
	)
	if err != nil {
		return nil, fmt.Errorf("streamdispatch: zstd decoder: %w", err)
	}
	defer zr.Close()

	out, err := io.ReadAll(io.LimitReader(zr, int64(maxBytes)+1))
	if err != nil {
		if errors.Is(err, zstd.ErrWindowSizeExceeded) {
			return nil, fmt.Errorf("%w: %w", ErrPayloadTooLarge, err)
		}
		return nil, fmt.Errorf("streamdispatch: zstd decode: %w", err)
	}
	if len(out) > maxBytes {
		return nil, fmt.Errorf("%w (%d > %d)", ErrPayloadTooLarge, len(out), maxBytes)
	}
	return out, nil
}
