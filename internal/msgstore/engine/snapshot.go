package engine

import (
	"bytes"
	"fmt"
	"io"
	"slices"

	"github.com/klauspost/compress/zstd"

	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/event"
)

const (
	snapshotMagic     = "FCS1"
	snapshotVersionV1 = uint8(1)
	snapshotVersion   = uint8(2)
)

// encodeSnapshot serializes the full deterministic engine state (events +
// dedup entries + jobs + attempts) as a zstd-compressed binary stream.
func encodeSnapshot(ev *eventState, jb *jobState) ([]byte, error) {
	var w msgstore.BinWriter
	w.Buf = append(w.Buf, snapshotMagic...)
	w.Uint8(snapshotVersion)

	// 1. Events (already ordered ascending by (created_at, id)).
	w.Uint32(uint32(len(ev.ordered)))
	for _, e := range ev.ordered {
		encodeEvent(&w, e)
	}

	// 2. Dedup index (sorted by key for deterministic snapshot bytes).
	dedupKeys := make([]string, 0, len(ev.byDedup))
	for k := range ev.byDedup {
		dedupKeys = append(dedupKeys, k)
	}
	slices.Sort(dedupKeys)
	w.Uint32(uint32(len(dedupKeys)))
	for _, k := range dedupKeys {
		entry := ev.byDedup[k]
		w.String(k)
		w.String(entry.eventID)
		w.Time(entry.createdAt)
	}

	// 3. Jobs (sorted by ID for deterministic snapshot bytes).
	jobIDs := make([]string, 0, len(jb.jobs))
	for id := range jb.jobs {
		jobIDs = append(jobIDs, id)
	}
	slices.Sort(jobIDs)
	w.Uint32(uint32(len(jobIDs)))
	for _, id := range jobIDs {
		encodeJob(&w, jb.jobs[id])
	}

	// 4. Attempts per job (sorted by job ID).
	attJobIDs := make([]string, 0, len(jb.attempts))
	for id, list := range jb.attempts {
		if len(list) > 0 {
			attJobIDs = append(attJobIDs, id)
		}
	}
	slices.Sort(attJobIDs)
	w.Uint32(uint32(len(attJobIDs)))
	for _, id := range attJobIDs {
		list := jb.attempts[id]
		w.String(id)
		w.Uint32(uint32(len(list)))
		for i := range list {
			encodeAttempt(&w, &list[i])
		}
	}

	var out bytes.Buffer
	enc, err := zstd.NewWriter(&out)
	if err != nil {
		return nil, fmt.Errorf("engine: zstd encoder: %w", err)
	}
	if _, err := enc.Write(w.Buf); err != nil {
		_ = enc.Close()
		return nil, fmt.Errorf("engine: compress snapshot: %w", err)
	}
	if err := enc.Close(); err != nil {
		return nil, fmt.Errorf("engine: close snapshot encoder: %w", err)
	}
	return out.Bytes(), nil
}

// decodeSnapshot restores eventState and jobState from a zstd-compressed
// snapshot written by encodeSnapshot.
func decodeSnapshot(rc io.Reader, snapLSN uint64, ev *eventState, jb *jobState) error {
	dec, err := zstd.NewReader(rc)
	if err != nil {
		return fmt.Errorf("engine: zstd decoder: %w", err)
	}
	defer dec.Close()

	raw, err := io.ReadAll(dec)
	if err != nil {
		return fmt.Errorf("engine: read snapshot: %w", err)
	}
	if len(raw) < 5 || string(raw[:4]) != snapshotMagic {
		return fmt.Errorf("engine: invalid snapshot magic")
	}
	ver := raw[4]
	if ver != snapshotVersionV1 && ver != snapshotVersion {
		return fmt.Errorf("engine: unsupported snapshot version %d", ver)
	}

	r := msgstore.NewBinReader(raw[5:])

	// 1. Events
	evN := r.Uint32()
	if r.Err() != nil {
		return r.Err()
	}
	evBatch := make([]event.Event, 0, evN)
	for range evN {
		var (
			e   event.Event
			err error
		)
		if ver >= snapshotVersion {
			e, err = decodeEvent(r)
		} else {
			e, err = decodeEventV1(r)
		}
		if err != nil {
			return err
		}
		evBatch = append(evBatch, e)
	}
	for i := range evBatch {
		e := evBatch[i]
		ptr := &e
		ev.byID[ptr.ID] = ptr
		ev.lsnByID[ptr.ID] = snapLSN
		ev.ordered = append(ev.ordered, ptr)
	}
	slices.SortFunc(ev.ordered, compareEvents)

	// 2. Dedup index
	dedupN := r.Uint32()
	if r.Err() != nil {
		return r.Err()
	}
	for range dedupN {
		k := r.String()
		evID := r.String()
		ca := r.Time()
		if r.Err() != nil {
			return r.Err()
		}
		ev.byDedup[k] = dedupEntry{eventID: evID, createdAt: ca}
	}

	// 3. Jobs
	jobN := r.Uint32()
	if r.Err() != nil {
		return r.Err()
	}
	for range jobN {
		j, err := decodeJob(r)
		if err != nil {
			return err
		}
		ptr := &j
		jb.jobs[ptr.ID] = ptr
		jb.lsnByID[ptr.ID] = snapLSN
		jb.indexAdd(ptr)
	}

	// 4. Attempts
	attJobN := r.Uint32()
	if r.Err() != nil {
		return r.Err()
	}
	for range attJobN {
		id := r.String()
		n := r.Uint32()
		if r.Err() != nil {
			return r.Err()
		}
		list := make([]dispatchjob.Attempt, 0, n)
		for range n {
			a := decodeAttempt(r)
			if r.Err() != nil {
				return r.Err()
			}
			if a != nil {
				list = append(list, *a)
			}
		}
		jb.attempts[id] = list
	}
	if err := r.Err(); err != nil {
		return fmt.Errorf("engine: decode snapshot: %w", err)
	}
	jb.updateMetrics()
	msgstore.DedupEntriesGauge.Set(float64(len(ev.byDedup)))
	return nil
}
