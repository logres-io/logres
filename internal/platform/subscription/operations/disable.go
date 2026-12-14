package operations

import (
	"context"

	"github.com/logres-io/logres/internal/platform/subscription"
	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/go-sdk/usecaseop"
)

// DisableSubscription turns a subscription off (owner's ruling 2026-12-10):
// its events make no jobs until it is enabled. Jobs already PENDING for it
// are held, not deleted; missed events can be replayed after enabling. From
// any status. Emits [SubscriptionDisabled], also when it was already
// disabled.
func DisableSubscription(repo *subscription.Repository) usecaseop.Operation[DisableCommand, SubscriptionDisabled] {
	return usecaseop.Operation[DisableCommand, SubscriptionDisabled]{
		Name:     "DisableSubscription",
		Validate: validateStatusCommand,
		// Per-resource authz runs post-load in Execute; the coarse "may write
		// subscriptions" permission is on the controller.
		Authorize: usecaseop.Public[DisableCommand],
		Execute: func(ctx context.Context, cmd DisableCommand, ec usecase.ExecutionContext) (usecaseop.Plan[SubscriptionDisabled], error) {
			s, err := findForStatusChange(ctx, repo, cmd.ID)
			if err != nil {
				return nil, err
			}
			s.Disable()
			event := SubscriptionDisabled{
				Metadata:       usecase.NewEventMetadata(ec, SubscriptionDisabledType, Source, subjectFor(s.ID)),
				SubscriptionID: s.ID,
			}
			return usecaseop.Save(s, repo, event), nil
		},
	}
}
