package operations

import (
	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
)

// CompleteDispatchJob flips a FAILED job to COMPLETED — an operator override
// recording that the job was actually delivered/handled out of band
// (verified manually, or via a side channel) and should stop reading as a
// failure. Only valid from FAILED; any other source status is a 409 (see
// statusFlip). Like CancelDispatchJob, this also unblocks the rest of the
// job's BLOCK_ON_ERROR message group.
func CompleteDispatchJob(repo *dispatchjob.Repository) usecaseop.Operation[CompleteCommand, DispatchJobCompleted] {
	return statusFlip("CompleteDispatchJob", []common.DispatchStatus{common.DispatchFailed},
		"NOT_FAILED", "a FAILED job can be overridden", repo, repo.CompletePersister(),
		func(j *dispatchjob.DispatchJob) { j.Complete() },
		func(j *dispatchjob.DispatchJob, ec usecase.ExecutionContext) DispatchJobCompleted {
			return DispatchJobCompleted{commonEvent{
				Metadata:      usecase.NewEventMetadata(ec, DispatchJobCompletedType, Source, subjectFor(j.ID)),
				DispatchJobID: j.ID,
			}}
		})
}
