package dispatchjob

import (
	"fmt"
	"math"

	"github.com/logres-io/logres/internal/platform/shared/storable"
)

// Problem says why no table can hold the job's fields, or "". A caller that
// stores several jobs checks each, because one that PostgreSQL refuses fails
// the insert they are all in. The payload is not looked at (PreparePayloads).
func (j *DispatchJob) Problem() string {
	if p := storable.Problem(
		storable.Text{Name: "id", Value: j.ID, Most: 13},
		storable.Text{Name: "externalId", Value: storable.Deref(j.ExternalID), Most: 100},
		storable.Text{Name: "source", Value: storable.Deref(j.Source), Most: 500},
		storable.Text{Name: "code", Value: j.Code, Most: 200},
		storable.Text{Name: "subject", Value: storable.Deref(j.Subject), Most: 500},
		storable.Text{Name: "eventId", Value: storable.Deref(j.EventID), Most: 13},
		storable.Text{Name: "correlationId", Value: storable.Deref(j.CorrelationID), Most: 100},
		storable.Text{Name: "targetUrl", Value: j.TargetURL, Most: 500},
		storable.Text{Name: "payloadContentType", Value: j.PayloadContentType, Most: 100},
		storable.Text{Name: "serviceAccountId", Value: storable.Deref(j.ServiceAccountID), Most: 17},
		storable.Text{Name: "clientId", Value: storable.Deref(j.ClientID), Most: 17},
		storable.Text{Name: "subscriptionId", Value: storable.Deref(j.SubscriptionID), Most: 17},
		storable.Text{Name: "dispatchPoolId", Value: storable.Deref(j.DispatchPoolID), Most: 17},
		storable.Text{Name: "messageGroup", Value: storable.Deref(j.MessageGroup), Most: 200},
		storable.Text{Name: "idempotencyKey", Value: storable.Deref(j.IdempotencyKey), Most: MaxIdempotencyKeyLen},
		storable.Text{Name: "descriptor", Value: storable.Deref(j.Descriptor), Most: 255},
	); p != "" {
		return p
	}
	if p := storable.CodeProblem("code", j.Code); p != "" {
		return p
	}
	if j.TimeoutSeconds > math.MaxInt32 {
		return "timeoutSeconds is too large"
	}
	if j.MaxRetries > math.MaxInt32 {
		return "maxRetries is too large"
	}
	for i, m := range j.Metadata {
		if storable.HasNUL(m.Key) || storable.HasNUL(m.Value) {
			return fmt.Sprintf("metadata[%d] contains a NUL character", i)
		}
	}
	return ""
}
