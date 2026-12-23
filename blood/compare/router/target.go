package main

import (
	"encoding/json"
	"fmt"
	"hash/fnv"
	"io"
	"net/http"
	"strings"
	"sync"
	"time"
)

// target answers deliveries, some of them badly, by the message's id: so both routers meet the same failures.
type target struct {
	latency time.Duration

	mu         sync.Mutex
	calls      map[string]int
	done       map[string]string
	active     map[string]string // the message a group is at
	last       map[string]string // the last one a group finished
	deliveries int
	overlaps   int
	disorders  int
	badTokens  int
	notes      []string
	now, most  int
}

func newTarget(latency time.Duration) *target {
	return &target{latency: latency, calls: map[string]int{}, done: map[string]string{}, active: map[string]string{}, last: map[string]string{}}
}

func (t *target) deliver(w http.ResponseWriter, r *http.Request) {
	var m struct {
		MessageID string `json:"messageId"`
	}
	if err := json.NewDecoder(r.Body).Decode(&m); err != nil || m.MessageID == "" {
		http.Error(w, "no messageId", http.StatusBadRequest)
		return
	}
	group := r.URL.Query().Get("group")
	n := t.begin(m.MessageID, group, r.Header.Get("Authorization"))
	time.Sleep(t.latency)
	status, body, result := answer(m.MessageID, n)
	t.end(m.MessageID, group, result)
	if status == http.StatusTooManyRequests {
		w.Header().Set("Retry-After", "1")
	}
	w.WriteHeader(status)
	_, _ = io.WriteString(w, body)
}

func (t *target) begin(id, group, auth string) int {
	t.mu.Lock()
	defer t.mu.Unlock()
	t.deliveries++
	t.calls[id]++
	t.now++
	t.most = max(t.most, t.now)
	if auth != "Bearer token-"+id {
		t.badTokens++
	}
	if t.active[group] != "" {
		t.overlaps++
	}
	if id < t.last[group] {
		t.disorders++
		t.notes = append(t.notes, fmt.Sprintf("%s of %s came after %s, delivery %d", id, group, t.last[group], t.calls[id]))
	}
	t.active[group] = id
	return t.calls[id]
}

func (t *target) end(id, group, result string) {
	t.mu.Lock()
	defer t.mu.Unlock()
	t.now--
	t.active[group] = ""
	if result != "" {
		t.done[id] = result
		t.last[group] = id
	}
}

// answer gives the status and body of the nth delivery, and how the message ended, if it did.
func answer(id string, n int) (status int, body, result string) {
	h := fnv.New32a()
	_, _ = h.Write([]byte(id))
	k := h.Sum32() % 100
	switch {
	case k < 2:
		return http.StatusBadRequest, "no", "refused"
	case n > 1 || k >= 9:
		return http.StatusOK, `{"ack":true}`, "ok"
	case k < 5:
		return http.StatusServiceUnavailable, "later", ""
	case k < 7:
		return http.StatusOK, `{"ack":false,"delaySeconds":1}`, ""
	case k < 8:
		return http.StatusTooManyRequests, "", ""
	default:
		return http.StatusOK, `{"ack":false}`, ""
	}
}

func (t *target) summary() string {
	t.mu.Lock()
	defer t.mu.Unlock()
	lines := []string{fmt.Sprintf("messages %d, deliveries %d, two of a group at once %d, out of order %d, most at once %d, wrong tokens %d",
		len(t.done), t.deliveries, t.overlaps, t.disorders, t.most, t.badTokens)}
	lines = append(lines, t.notes[:min(len(t.notes), 10)]...)
	return strings.Join(lines, "\n       ")
}

func (t *target) broken(o options) bool {
	t.mu.Lock()
	defer t.mu.Unlock()
	return len(t.done) != o.messages || t.overlaps+t.disorders+t.badTokens > 0 || t.most > o.concurrency
}
