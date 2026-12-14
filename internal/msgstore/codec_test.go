package msgstore_test

import (
	"bytes"
	"io"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
)

func TestFrameRoundTripAndCorruptionDetection(t *testing.T) {
	t.Parallel()

	f1 := msgstore.Frame{Type: msgstore.FrameEventBatch, Flags: 0, Body: []byte("hello-events")}
	f2 := msgstore.Frame{Type: msgstore.FrameJobTransition, Flags: msgstore.FlagCompressed, Body: []byte("transition-body")}

	var buf []byte
	var err error
	buf, err = msgstore.EncodeFrame(buf, 1, f1)
	require.NoError(t, err)
	buf, err = msgstore.EncodeFrame(buf, 2, f2)
	require.NoError(t, err)

	r := bytes.NewReader(buf)
	lsn, got1, n1, err := msgstore.ReadFrame(r)
	require.NoError(t, err)
	assert.Equal(t, uint64(1), lsn)
	assert.Equal(t, f1, got1)
	assert.Equal(t, int64(msgstore.FrameHeaderSize+len(f1.Body)), n1)

	lsn, got2, n2, err := msgstore.ReadFrame(r)
	require.NoError(t, err)
	assert.Equal(t, uint64(2), lsn)
	assert.Equal(t, f2, got2)
	assert.Equal(t, int64(msgstore.FrameHeaderSize+len(f2.Body)), n2)

	_, _, _, err = msgstore.ReadFrame(r)
	assert.ErrorIs(t, err, io.EOF)

	// Bit flip in body triggers ErrTornFrame.
	corrupt := append([]byte(nil), buf...)
	corrupt[len(corrupt)-1] ^= 0xFF
	rc := bytes.NewReader(corrupt)
	_, _, _, err = msgstore.ReadFrame(rc)
	require.NoError(t, err)
	_, _, _, err = msgstore.ReadFrame(rc)
	assert.ErrorIs(t, err, msgstore.ErrTornFrame)

	// Truncated header triggers ErrTornFrame.
	_, _, _, err = msgstore.ReadFrame(bytes.NewReader(buf[:10]))
	assert.ErrorIs(t, err, msgstore.ErrTornFrame)

	// Truncated body triggers ErrTornFrame.
	_, _, _, err = msgstore.ReadFrame(bytes.NewReader(buf[:msgstore.FrameHeaderSize+3]))
	assert.ErrorIs(t, err, msgstore.ErrTornFrame)
}

func TestBinWriterReaderRoundTrip(t *testing.T) {
	t.Parallel()

	now := time.Now().UTC().Truncate(time.Microsecond)
	s := "hello"
	i64 := int64(9876543210)
	i := 42

	var w msgstore.BinWriter
	w.Uint8(7)
	w.Bool(true)
	w.Bool(false)
	w.Int32(-123)
	w.Uint64(0xCAFEBABE)
	w.String("alpha")
	w.StringPtr(&s)
	w.StringPtr(nil)
	w.Bytes([]byte{1, 2, 3})
	w.Bytes(nil)
	w.Time(now)
	w.Time(time.Time{})
	w.TimePtr(&now)
	w.TimePtr(nil)
	w.Int64Ptr(&i64)
	w.Int64Ptr(nil)
	w.IntPtr(&i)
	w.IntPtr(nil)

	r := msgstore.NewBinReader(w.Buf)
	assert.Equal(t, uint8(7), r.Uint8())
	assert.True(t, r.Bool())
	assert.False(t, r.Bool())
	assert.Equal(t, int32(-123), r.Int32())
	assert.Equal(t, uint64(0xCAFEBABE), r.Uint64())
	assert.Equal(t, "alpha", r.String())
	assert.Equal(t, &s, r.StringPtr())
	assert.Nil(t, r.StringPtr())
	assert.Equal(t, []byte{1, 2, 3}, r.Bytes())
	assert.Nil(t, r.Bytes())
	assert.True(t, now.Equal(r.Time()))
	assert.True(t, r.Time().IsZero())
	assert.True(t, now.Equal(*r.TimePtr()))
	assert.Nil(t, r.TimePtr())
	assert.Equal(t, &i64, r.Int64Ptr())
	assert.Nil(t, r.Int64Ptr())
	assert.Equal(t, &i, r.IntPtr())
	assert.Nil(t, r.IntPtr())
	require.NoError(t, r.Err())
	assert.Equal(t, 0, r.Remaining())
}
