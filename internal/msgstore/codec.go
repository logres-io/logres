package msgstore

import (
	"encoding/binary"
	"errors"
	"fmt"
	"hash/crc32"
	"io"
	"math"
	"time"
)

// Binary WAL frame constants (docs/message-store-design.md §5.2).
//
// Wire layout (24-byte header + BodyLen bytes):
//
//	[0..4)   Magic     "FCW1" (0x46435731, big-endian ASCII)
//	[4..5)   Version   1
//	[5..6)   FrameType uint8
//	[6..8)   Flags     uint16 LE (bit 0 = zstd compressed, bit 1 = event batch v2 with Audience)
//	[8..16)  LSN       uint64 LE (strictly monotonic)
//	[16..20) BodyLen   uint32 LE (<= MaxFrameBodyLen)
//	[20..24) CRC32C    uint32 LE (Castagnoli over header[4:20] || body)
//	[24..24+BodyLen)   Body
const (
	FrameHeaderSize         = 24
	FrameVersion     uint8  = 1
	MaxFrameBodyLen         = 16 << 20 // 16 MiB
	FlagCompressed   uint16 = 1 << 0
	FlagEventBatchV2 uint16 = 1 << 1
)

var (
	frameMagic  = [4]byte{'F', 'C', 'W', '1'}
	crc32cTable = crc32.MakeTable(crc32.Castagnoli)

	// ErrTornFrame indicates an incomplete or checksum-mismatched frame, as
	// produced by a power cut mid-append. At the tail of the latest WAL
	// segment, WALBackend truncates it cleanly; elsewhere it is promoted to
	// ErrCorruptWAL.
	ErrTornFrame = errors.New("msgstore: torn or checksum-mismatched WAL frame")
	// ErrCorruptWAL indicates structural corruption in a closed or non-tail
	// WAL segment; the store refuses to boot rather than silently lose data.
	ErrCorruptWAL = errors.New("msgstore: corrupt WAL")
)

// EncodeFrame appends one framed WAL record to dst and returns the extended slice.
func EncodeFrame(dst []byte, lsn uint64, f Frame) ([]byte, error) {
	if len(f.Body) > MaxFrameBodyLen {
		return nil, fmt.Errorf("msgstore: frame body %d exceeds max %d", len(f.Body), MaxFrameBodyLen)
	}
	start := len(dst)
	total := FrameHeaderSize + len(f.Body)
	if cap(dst)-start < total {
		grown := make([]byte, start+total)
		copy(grown, dst)
		dst = grown
	} else {
		dst = dst[:start+total]
	}

	hdr := dst[start : start+FrameHeaderSize]
	copy(hdr[0:4], frameMagic[:])
	hdr[4] = FrameVersion
	hdr[5] = byte(f.Type)
	binary.LittleEndian.PutUint16(hdr[6:8], f.Flags)
	binary.LittleEndian.PutUint64(hdr[8:16], lsn)
	binary.LittleEndian.PutUint32(hdr[16:20], uint32(len(f.Body)))

	copy(dst[start+FrameHeaderSize:], f.Body)

	crc := crc32.Update(0, crc32cTable, hdr[4:20])
	crc = crc32.Update(crc, crc32cTable, f.Body)
	binary.LittleEndian.PutUint32(hdr[20:24], crc)
	return dst, nil
}

// ReadFrame reads the next framed record from r.
//
// At clean EOF (zero bytes read), it returns (0, Frame{}, 0, io.EOF).
// Any partial read, bad magic, unsupported version, oversized length, or
// CRC32C mismatch returns ErrTornFrame so callers can distinguish clean EOF
// from a torn write.
func ReadFrame(r io.Reader) (uint64, Frame, int64, error) {
	var hdr [FrameHeaderSize]byte
	n, err := io.ReadFull(r, hdr[:])
	if err != nil {
		if errors.Is(err, io.EOF) && n == 0 {
			return 0, Frame{}, 0, io.EOF
		}
		return 0, Frame{}, int64(n), fmt.Errorf("%w: header: %w", ErrTornFrame, err)
	}
	if hdr[0] != frameMagic[0] || hdr[1] != frameMagic[1] || hdr[2] != frameMagic[2] || hdr[3] != frameMagic[3] {
		return 0, Frame{}, int64(n), fmt.Errorf("%w: bad magic %x", ErrTornFrame, hdr[0:4])
	}
	if hdr[4] != FrameVersion {
		return 0, Frame{}, int64(n), fmt.Errorf("%w: unsupported version %d", ErrTornFrame, hdr[4])
	}
	bodyLen := binary.LittleEndian.Uint32(hdr[16:20])
	if bodyLen > MaxFrameBodyLen {
		return 0, Frame{}, int64(n), fmt.Errorf("%w: body length %d exceeds max %d", ErrTornFrame, bodyLen, MaxFrameBodyLen)
	}
	body := make([]byte, bodyLen)
	bn, err := io.ReadFull(r, body)
	total := int64(n) + int64(bn)
	if err != nil {
		return 0, Frame{}, total, fmt.Errorf("%w: body: %w", ErrTornFrame, err)
	}
	wantCRC := binary.LittleEndian.Uint32(hdr[20:24])
	gotCRC := crc32.Update(0, crc32cTable, hdr[4:20])
	gotCRC = crc32.Update(gotCRC, crc32cTable, body)
	if gotCRC != wantCRC {
		return 0, Frame{}, total, fmt.Errorf("%w: crc32c mismatch (got %08x want %08x)", ErrTornFrame, gotCRC, wantCRC)
	}

	lsn := binary.LittleEndian.Uint64(hdr[8:16])
	f := Frame{
		Type:  FrameType(hdr[5]),
		Flags: binary.LittleEndian.Uint16(hdr[6:8]),
		Body:  body,
	}
	return lsn, f, total, nil
}

// BinWriter appends compact little-endian binary fields without reflection.
type BinWriter struct {
	Buf []byte
}

func (w *BinWriter) Uint8(v uint8) { w.Buf = append(w.Buf, v) }
func (w *BinWriter) Bool(v bool) {
	if v {
		w.Buf = append(w.Buf, 1)
	} else {
		w.Buf = append(w.Buf, 0)
	}
}
func (w *BinWriter) Uint32(v uint32) { w.Buf = binary.LittleEndian.AppendUint32(w.Buf, v) }
func (w *BinWriter) Int32(v int32)   { w.Uint32(uint32(v)) }
func (w *BinWriter) Uint64(v uint64) { w.Buf = binary.LittleEndian.AppendUint64(w.Buf, v) }
func (w *BinWriter) Int64(v int64)   { w.Uint64(uint64(v)) }

func (w *BinWriter) Bytes(b []byte) {
	if len(b) > math.MaxUint32 {
		panic("msgstore: byte slice exceeds uint32 length")
	}
	w.Uint32(uint32(len(b)))
	w.Buf = append(w.Buf, b...)
}

func (w *BinWriter) String(s string) {
	if len(s) > math.MaxUint32 {
		panic("msgstore: string exceeds uint32 length")
	}
	w.Uint32(uint32(len(s)))
	w.Buf = append(w.Buf, s...)
}

func (w *BinWriter) StringPtr(p *string) {
	if p == nil {
		w.Bool(false)
		return
	}
	w.Bool(true)
	w.String(*p)
}

func (w *BinWriter) Time(t time.Time) {
	if t.IsZero() {
		w.Bool(false)
		return
	}
	w.Bool(true)
	w.Int64(t.UTC().Truncate(time.Microsecond).UnixNano())
}

func (w *BinWriter) TimePtr(p *time.Time) {
	if p == nil || p.IsZero() {
		w.Bool(false)
		return
	}
	w.Bool(true)
	w.Int64(p.UTC().Truncate(time.Microsecond).UnixNano())
}

func (w *BinWriter) Int64Ptr(p *int64) {
	if p == nil {
		w.Bool(false)
		return
	}
	w.Bool(true)
	w.Int64(*p)
}

func (w *BinWriter) IntPtr(p *int) {
	if p == nil {
		w.Bool(false)
		return
	}
	w.Bool(true)
	w.Int64(int64(*p))
}

// BinReader decodes fields written by BinWriter with bounds checks.
type BinReader struct {
	b   []byte
	pos int
	err error
}

// NewBinReader constructs a reader over b.
func NewBinReader(b []byte) *BinReader { return &BinReader{b: b} }

// Err returns the first decode error encountered, if any.
func (r *BinReader) Err() error { return r.err }

// Remaining returns unread byte count.
func (r *BinReader) Remaining() int { return len(r.b) - r.pos }

func (r *BinReader) take(n int) []byte {
	if r.err != nil {
		return nil
	}
	if n < 0 || r.pos+n > len(r.b) {
		r.err = fmt.Errorf("msgstore: unexpected EOF decoding binary record (need %d, have %d)", n, len(r.b)-r.pos)
		return nil
	}
	out := r.b[r.pos : r.pos+n]
	r.pos += n
	return out
}

func (r *BinReader) Uint8() uint8 {
	b := r.take(1)
	if b == nil {
		return 0
	}
	return b[0]
}

func (r *BinReader) Bool() bool { return r.Uint8() != 0 }

func (r *BinReader) Uint32() uint32 {
	b := r.take(4)
	if b == nil {
		return 0
	}
	return binary.LittleEndian.Uint32(b)
}

func (r *BinReader) Int32() int32 { return int32(r.Uint32()) }

func (r *BinReader) Uint64() uint64 {
	b := r.take(8)
	if b == nil {
		return 0
	}
	return binary.LittleEndian.Uint64(b)
}

func (r *BinReader) Int64() int64 { return int64(r.Uint64()) }

func (r *BinReader) Bytes() []byte {
	n := r.Uint32()
	if r.err != nil {
		return nil
	}
	if n == 0 {
		return nil
	}
	if n > MaxFrameBodyLen {
		r.err = fmt.Errorf("msgstore: binary field length %d exceeds limit", n)
		return nil
	}
	raw := r.take(int(n))
	if raw == nil {
		return nil
	}
	cp := make([]byte, len(raw))
	copy(cp, raw)
	return cp
}

func (r *BinReader) String() string {
	n := r.Uint32()
	if r.err != nil || n == 0 {
		return ""
	}
	if n > MaxFrameBodyLen {
		r.err = fmt.Errorf("msgstore: string length %d exceeds limit", n)
		return ""
	}
	raw := r.take(int(n))
	if raw == nil {
		return ""
	}
	return string(raw)
}

func (r *BinReader) StringPtr() *string {
	if !r.Bool() {
		return nil
	}
	s := r.String()
	return &s
}

func (r *BinReader) Time() time.Time {
	if !r.Bool() {
		return time.Time{}
	}
	return time.Unix(0, r.Int64()).UTC()
}

func (r *BinReader) TimePtr() *time.Time {
	if !r.Bool() {
		return nil
	}
	t := time.Unix(0, r.Int64()).UTC()
	return &t
}

func (r *BinReader) Int64Ptr() *int64 {
	if !r.Bool() {
		return nil
	}
	v := r.Int64()
	return &v
}

func (r *BinReader) IntPtr() *int {
	if !r.Bool() {
		return nil
	}
	v := int(r.Int64())
	return &v
}
