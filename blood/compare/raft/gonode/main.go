// Command gonode runs the Go Raft log (internal/msgstore/wal/raft) behind the
// client API of the Blood node, so that kill.py can put both in one cluster.
package main

import (
	"context"
	"encoding/json"
	"errors"
	"io"
	"log"
	"net/http"
	"os"
	"strconv"
	"time"

	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/msgstore/wal/raft"
)

func main() {
	cfg, err := raft.ParseRaftURI(os.Getenv("LOGRES_MSG_STORE"))
	if err != nil {
		log.Fatal(err)
	}
	w, err := raft.Open(context.Background(), cfg)
	if err != nil {
		log.Fatal(err)
	}
	reply := func(rw http.ResponseWriter, status int, body any) {
		rw.Header().Set("Content-Type", "application/json")
		rw.WriteHeader(status)
		_ = json.NewEncoder(rw).Encode(body)
	}
	mux := http.NewServeMux()
	mux.HandleFunc("POST /log", func(rw http.ResponseWriter, r *http.Request) {
		body, err := io.ReadAll(http.MaxBytesReader(rw, r.Body, 1<<20))
		if err != nil {
			reply(rw, http.StatusBadRequest, err.Error())
			return
		}
		if !w.IsLeader() {
			reply(rw, http.StatusMisdirectedRequest, map[string]string{"leader": w.LeaderID()})
			return
		}
		ctx, cancel := context.WithTimeout(r.Context(), 10*time.Second)
		defer cancel()
		lsn, err := w.AppendBatch(ctx, []msgstore.Frame{{Type: 1, Body: body}})
		if err != nil { // it may still be kept
			reply(rw, http.StatusGatewayTimeout, err.Error())
			return
		}
		reply(rw, http.StatusOK, map[string]uint64{"lsn": lsn})
	})
	mux.HandleFunc("GET /log", func(rw http.ResponseWriter, r *http.Request) {
		after, _ := strconv.ParseUint(r.URL.Query().Get("after"), 10, 64)
		type frame struct {
			LSN  uint64 `json:"lsn"`
			Body []byte `json:"body"`
		}
		frames := []frame{}
		enough := errors.New("enough")
		_ = w.Replay(r.Context(), after, func(lsn uint64, f msgstore.Frame) error {
			if len(frames) == 1000 {
				return enough
			}
			frames = append(frames, frame{lsn, f.Body})
			return nil
		})
		reply(rw, http.StatusOK, map[string]any{"frames": frames})
	})
	mux.HandleFunc("GET /status", func(rw http.ResponseWriter, _ *http.Request) {
		role := "follower"
		if w.IsLeader() {
			role = "leader"
		}
		reply(rw, http.StatusOK, map[string]any{"id": cfg.NodeID, "role": role, "leader": w.LeaderID(), "term": w.Term(), "commit": w.CommitIndex()})
	})
	srv := &http.Server{Addr: "127.0.0.1:" + os.Getenv("LOGRES_RAFT_API_PORT"), Handler: mux, ReadHeaderTimeout: 5 * time.Second}
	log.Fatal(srv.ListenAndServe())
}
