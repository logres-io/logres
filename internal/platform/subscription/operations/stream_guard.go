package operations

import (
	"context"
	"strings"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/platform/subscription"
	"github.com/logres-io/go-sdk/usecase"
)

// checkStreamBlockOnError refuses configuring a BLOCK_ON_ERROR subscription
// against any STREAM event type (exact or wildcard match). Short-circuits with
// zero DB work for IMMEDIATE and NEXT_ON_ERROR subscriptions.
func checkStreamBlockOnError(ctx context.Context, repo *subscription.Repository, mode common.DispatchMode, bindings []subscription.EventTypeBinding) error {
	if mode != common.DispatchBlockOnError || len(bindings) == 0 {
		return nil
	}
	streamCodes, err := repo.StreamEventTypeCodes(ctx)
	if err != nil {
		return usecase.Internal("REPO", "stream event type lookup failed", err)
	}
	return CheckStreamBlockOnError(mode, bindings, streamCodes)
}

// CheckStreamBlockOnError is the pure validation check that rejects
// BLOCK_ON_ERROR when any binding pattern matches any STREAM event type code.
func CheckStreamBlockOnError(mode common.DispatchMode, bindings []subscription.EventTypeBinding, streamCodes []string) error {
	if mode != common.DispatchBlockOnError || len(bindings) == 0 || len(streamCodes) == 0 {
		return nil
	}
	seen := make(map[string]struct{})
	var matched []string
	for _, b := range bindings {
		for _, code := range streamCodes {
			if common.MatchEventTypePattern(b.EventTypeCode, code) {
				if _, ok := seen[code]; !ok {
					seen[code] = struct{}{}
					matched = append(matched, code)
				}
			}
		}
	}
	if len(matched) == 0 {
		return nil
	}
	return usecase.Validation("STREAM_BLOCK_ON_ERROR_NOT_SUPPORTED",
		"BLOCK_ON_ERROR dispatch mode is not supported for STREAM event types ("+
			strings.Join(matched, ", ")+
			"); use IMMEDIATE or NEXT_ON_ERROR instead")
}
