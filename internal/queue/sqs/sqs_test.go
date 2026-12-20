package sqs

import (
	"context"
	"encoding/json"
	"net/http"
	"net/http/httptest"
	"slices"
	"testing"

	"github.com/aws/aws-sdk-go-v2/aws"
	"github.com/aws/aws-sdk-go-v2/credentials"
	"github.com/aws/aws-sdk-go-v2/service/sqs"
	sqstypes "github.com/aws/aws-sdk-go-v2/service/sqs/types"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/common"
)

// T14 (docs/spec/router-deferral-handback.md, R5): SQS answers true —
// Nack's ChangeMessageVisibility call (R3) genuinely holds the message back
// for its delay. Needs no AWS call: HonoursDelayedReturn touches no field.
func TestHonoursDelayedReturnIsTrue(t *testing.T) {
	q := &Queue{}
	if !q.HonoursDelayedReturn() {
		t.Fatal("SQS must answer true — see queue.Consumer.HonoursDelayedReturn's doc comment")
	}
}

func TestParseMessageLenientJSON(t *testing.T) {
	q := &Queue{}
	cases := []struct {
		name   string
		body   string
		wantID string
	}{
		{
			name:   "PascalCase keys",
			body:   `{"Id":"msg-1","MediationType":"HTTP","MediationTarget":"https://example.com/hook"}`,
			wantID: "msg-1",
		},
		{
			name:   "duplicate keys",
			body:   `{"id":"msg-old","id":"msg-2","mediationType":"HTTP","mediationTarget":"https://example.com/hook"}`,
			wantID: "msg-2",
		},
		{
			name:   "invalid UTF-8 in string field",
			body:   "{\"id\":\"msg-3\",\"poolCode\":\"P\xff\",\"mediationType\":\"HTTP\",\"mediationTarget\":\"https://example.com/hook\"}",
			wantID: "msg-3",
		},
	}
	for _, tc := range cases {
		t.Run(tc.name, func(t *testing.T) {
			body := tc.body
			id, rh := "broker-1", "receipt-1"
			m, gotRH, gotBroker, err := q.parseMessage(sqstypes.Message{
				Body:          &body,
				MessageId:     &id,
				ReceiptHandle: &rh,
			})
			if err != nil {
				t.Fatalf("parseMessage failed on %s: %v", tc.name, err)
			}
			if m.ID != tc.wantID || m.MediationType != common.MediationTypeHTTP || gotRH != rh || gotBroker != id {
				t.Fatalf("unexpected parse result: msg=%+v rh=%q broker=%q", m, gotRH, gotBroker)
			}
		})
	}
}

func TestPublishBatchMapsOutOfOrderSuccessfulEntriesByID(t *testing.T) {
	type batchEntry struct {
		ID          string `json:"Id"`
		MessageBody string `json:"MessageBody"`
	}
	type batchReq struct {
		Entries []batchEntry `json:"Entries"`
	}
	type batchSuccess struct {
		ID        string `json:"Id"`
		MessageID string `json:"MessageId"`
		MD5OfBody string `json:"MD5OfMessageBody"`
	}
	type batchFail struct {
		ID          string `json:"Id"`
		Code        string `json:"Code"`
		Message     string `json:"Message"`
		SenderFault bool   `json:"SenderFault"`
	}

	var failEntryID string
	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		var req batchReq
		require.NoError(t, json.NewDecoder(r.Body).Decode(&req))

		var succ []batchSuccess
		var failed []batchFail
		for _, e := range req.Entries {
			if failEntryID != "" && e.ID == failEntryID {
				failed = append(failed, batchFail{
					ID:          e.ID,
					Code:        "InternalError",
					Message:     "simulated failure",
					SenderFault: false,
				})
				continue
			}
			var m common.Message
			require.NoError(t, json.Unmarshal([]byte(e.MessageBody), &m))
			succ = append(succ, batchSuccess{
				ID:        e.ID,
				MessageID: "sqs-id-for-" + m.ID,
				MD5OfBody: "00000000000000000000000000000000",
			})
		}
		// Reverse Successful entries to verify PublishBatch aligns by Id, not response order!
		slices.Reverse(succ)

		w.Header().Set("Content-Type", "application/x-amz-json-1.0")
		_ = json.NewEncoder(w).Encode(map[string]any{
			"Successful": succ,
			"Failed":     failed,
		})
	}))
	t.Cleanup(srv.Close)

	client := sqs.New(sqs.Options{
		Region:                           "us-east-1",
		BaseEndpoint:                     aws.String(srv.URL),
		Credentials:                      credentials.NewStaticCredentialsProvider("test", "test", ""),
		DisableMessageChecksumValidation: true,
	})
	q := &Queue{
		client:   client,
		queueURL: srv.URL + "/000000000000/test-queue.fifo",
	}

	// 13 messages -> 2 SQS batches (10 + 3), each returned in reverse order.
	msgs := make([]common.Message, 13)
	want := make([]string, 13)
	for i := range msgs {
		msgs[i] = common.Message{ID: "msg-" + string(rune('a'+i))}
		want[i] = "sqs-id-for-" + msgs[i].ID
	}

	got, err := q.PublishBatch(context.Background(), msgs)
	require.NoError(t, err)
	assert.Equal(t, want, got, "returned MessageIds must align 1-to-1 positionally with msgs")

	// Partial failure on index 1: index 0 and index 2 still align to positions 0 and 2, while index 1 is "".
	failEntryID = "1"
	partial, err := q.PublishBatch(context.Background(), msgs[:3])
	require.Error(t, err)
	assert.Equal(t, []string{"sqs-id-for-msg-a", "", "sqs-id-for-msg-c"}, partial)
}
