// Command webhook-receiver shows how to mount the webhook validator
// behind a stdlib HTTP handler. Each inbound POST is validated against
// the HMAC-SHA256 signature header before the body is parsed; failures
// map to 401 / 403 with the matching sentinel.
//
// # Run
//
//	FLOWCATALYST_SIGNING_SECRET=shh go run ./examples/webhook-receiver
//
// In another terminal:
//
//	ts=$(date +%s)
//	body='{"hello":"world"}'
//	sig=$(echo -n "${ts}${body}" | openssl dgst -sha256 -hmac shh -hex | awk '{print $2}')
//	curl -X POST http://localhost:8081/webhook \
//	    -H "X-FlowCatalyst-Timestamp: $ts" \
//	    -H "X-FlowCatalyst-Signature: $sig" \
//	    -H "Content-Type: application/json" \
//	    -d "$body"
package main

import (
	"errors"
	"io"
	"log"
	"net/http"
	"time"

	"github.com/logres-io/go-sdk/webhook"
)

const maxWebhookBodyBytes = 1 << 20 // 1 MiB

func main() {
	v, err := webhook.ValidatorFromEnv() // reads LOGRES_SIGNING_SECRET or FLOWCATALYST_SIGNING_SECRET
	if err != nil {
		log.Fatalf("webhook validator: %v", err)
	}

	mux := http.NewServeMux()
	mux.HandleFunc("POST /webhook", func(w http.ResponseWriter, r *http.Request) {
		r.Body = http.MaxBytesReader(w, r.Body, maxWebhookBodyBytes)
		body, err := io.ReadAll(r.Body)
		if err != nil {
			if _, tooLarge := errors.AsType[*http.MaxBytesError](err); tooLarge {
				http.Error(w, "request body too large", http.StatusRequestEntityTooLarge)
				return
			}
			http.Error(w, "read body", http.StatusBadRequest)
			return
		}
		sig, ts := webhook.ExtractHeaders(r.Header)

		if err := v.Validate(sig, ts, body); err != nil {
			// errors.Is is the convention — every webhook error is a
			// declared sentinel.
			switch {
			case errors.Is(err, webhook.ErrValidatorMissingSignature),
				errors.Is(err, webhook.ErrValidatorMissingTimestamp),
				errors.Is(err, webhook.ErrValidatorInvalidTimestamp):
				http.Error(w, err.Error(), http.StatusBadRequest)
			case errors.Is(err, webhook.ErrTimestampExpired),
				errors.Is(err, webhook.ErrTimestampInFuture):
				http.Error(w, err.Error(), http.StatusUnauthorized)
			case errors.Is(err, webhook.ErrValidatorInvalidSignature):
				http.Error(w, err.Error(), http.StatusForbidden)
			default:
				http.Error(w, err.Error(), http.StatusInternalServerError)
			}
			return
		}

		// Body is now trusted — parse and process.
		w.WriteHeader(http.StatusOK)
		_, _ = w.Write([]byte("ok\n"))
	})

	srv := &http.Server{
		Addr:              ":8081",
		Handler:           mux,
		ReadHeaderTimeout: 5 * time.Second,
		ReadTimeout:       10 * time.Second,
		WriteTimeout:      10 * time.Second,
		IdleTimeout:       60 * time.Second,
	}
	log.Println("webhook receiver listening on :8081")
	if err := srv.ListenAndServe(); err != nil && !errors.Is(err, http.ErrServerClosed) {
		log.Fatal(err)
	}
}
