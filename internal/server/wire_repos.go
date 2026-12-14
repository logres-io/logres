package server

import (
	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/logres/internal/platform/application"
	"github.com/logres-io/logres/internal/platform/appupdate"
	"github.com/logres-io/logres/internal/platform/appusers"
	"github.com/logres-io/logres/internal/platform/audit"
	"github.com/logres-io/logres/internal/platform/auth"
	"github.com/logres-io/logres/internal/platform/client"
	"github.com/logres-io/logres/internal/platform/connection"
	"github.com/logres-io/logres/internal/platform/cors"
	"github.com/logres-io/logres/internal/platform/credentialpublish"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/dispatchjobdescriptor"
	"github.com/logres-io/logres/internal/platform/dispatchpool"
	"github.com/logres-io/logres/internal/platform/emaildomainmapping"
	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/platform/eventtype"
	"github.com/logres-io/logres/internal/platform/featureflag"
	"github.com/logres-io/logres/internal/platform/fieldidentity"
	"github.com/logres-io/logres/internal/platform/function"
	"github.com/logres-io/logres/internal/platform/functiondomain"
	"github.com/logres-io/logres/internal/platform/identityprovider"
	"github.com/logres-io/logres/internal/platform/loginattempt"
	"github.com/logres-io/logres/internal/platform/passwordreset"
	"github.com/logres-io/logres/internal/platform/platformconfig"
	"github.com/logres-io/logres/internal/platform/portalidentity"
	"github.com/logres-io/logres/internal/platform/principal"
	"github.com/logres-io/logres/internal/platform/process"
	"github.com/logres-io/logres/internal/platform/resetapproval"
	"github.com/logres-io/logres/internal/platform/role"
	"github.com/logres-io/logres/internal/platform/scheduledjob"
	"github.com/logres-io/logres/internal/platform/serviceaccount"
	"github.com/logres-io/logres/internal/platform/subscription"
	"github.com/logres-io/logres/internal/platform/webauthn"
	"github.com/logres-io/go-sdk/usecasepgx"
)

// repoSet bundles every subdomain repository WirePlatform builds against
// the pool. Field names match the original wire.go locals so the wiring
// code reads as `repos.<old local name>`.
type repoSet struct {
	clientRepo                  *client.Repository
	roleRepo                    *role.Repository
	applicationRepo             *application.Repository
	applicationClientConfigRepo *application.ClientConfigRepo
	principalRepo               *principal.Repository
	principalGrantRepo          *principal.ClientAccessGrantRepo
	portalIdentityRepo          *portalidentity.Repository
	fieldRepos                  *fieldidentity.Repos
	portalAppRepo               *portalidentity.AppRepository
	serviceAccountRepo          *serviceaccount.Repository
	authRepo                    *auth.Repository
	corsRepo                    *cors.Repository
	connectionRepo              *connection.Repository
	subscriptionRepo            *subscription.Repository
	dispatchPoolRepo            *dispatchpool.Repository
	dispatchJobDescriptorRepo   *dispatchjobdescriptor.Repository
	dispatchJobRepo             *dispatchjob.Repository
	eventTypeRepo               *eventtype.Repository
	featureFlagRepo             *featureflag.Repository
	functionRepo                *function.Repository
	functionDomainRepo          *functiondomain.Repository
	appUpdateRepo               *appupdate.Repository
	appBinaryRepo               *appupdate.BinaryRepository
	appInstallLinkRepo          *appupdate.LinkRepository
	eventRepo                   *event.Repository
	appUsersRepo                *appusers.Repository
	auditRepo                   *audit.Repository
	idpRepo                     *identityprovider.Repository
	edmRepo                     *emaildomainmapping.Repository
	loginAttemptRepo            *loginattempt.Repository
	platformConfigRepo          *platformconfig.Repository
	processRepo                 *process.Repository
	scheduledJobRepo            *scheduledjob.Repository
	webauthnCredRepo            *webauthn.Repository
	webauthnCeremonyRepo        *webauthn.CeremonyRepository
	resetTokenRepo              *passwordreset.Repository
	resetApprovalRepo           *resetapproval.Repository
	// credentialPublishRepo reads the publishing state of service accounts and
	// OAuth clients (docs/credential-publishing.md). Built whether or not
	// publishing is configured; the setting itself is cfg.CredentialPublish.
	credentialPublishRepo *credentialpublish.Repository
}

func buildRepos(pool *pgxpool.Pool) *repoSet {
	return &repoSet{
		clientRepo:                  client.NewRepository(pool),
		roleRepo:                    role.NewRepository(pool),
		applicationRepo:             application.NewRepository(pool),
		applicationClientConfigRepo: application.NewClientConfigRepo(pool),
		principalRepo:               principal.NewRepository(pool),
		principalGrantRepo:          principal.NewClientAccessGrantRepo(pool),
		portalIdentityRepo:          portalidentity.NewRepository(pool),
		fieldRepos:                  fieldidentity.NewRepos(pool),
		portalAppRepo:               portalidentity.NewAppRepository(pool),
		serviceAccountRepo:          serviceaccount.NewRepository(pool),
		authRepo:                    auth.NewRepository(pool),
		corsRepo:                    cors.NewRepository(pool),
		connectionRepo:              connection.NewRepository(pool),
		subscriptionRepo:            subscription.NewRepository(pool),
		dispatchPoolRepo:            dispatchpool.NewRepository(pool),
		dispatchJobDescriptorRepo:   dispatchjobdescriptor.NewRepository(pool),
		dispatchJobRepo:             dispatchjob.NewRepository(pool),
		eventTypeRepo:               eventtype.NewRepository(pool),
		featureFlagRepo:             featureflag.NewRepository(pool),
		functionRepo:                function.NewRepository(pool),
		functionDomainRepo:          functiondomain.NewRepository(pool),
		appUpdateRepo:               appupdate.NewRepository(pool),
		appBinaryRepo:               appupdate.NewBinaryRepository(pool),
		appInstallLinkRepo:          appupdate.NewLinkRepository(pool),
		eventRepo:                   event.NewRepository(pool),
		appUsersRepo:                appusers.NewRepository(pool),
		auditRepo:                   audit.NewRepository(pool),
		idpRepo:                     identityprovider.NewRepository(pool),
		edmRepo:                     emaildomainmapping.NewRepository(pool),
		loginAttemptRepo:            loginattempt.NewRepository(pool),
		platformConfigRepo:          platformconfig.NewRepository(pool),
		processRepo:                 process.NewRepository(pool),
		scheduledJobRepo:            scheduledjob.NewRepository(pool),
		webauthnCredRepo:            webauthn.NewRepository(pool),
		webauthnCeremonyRepo:        webauthn.NewCeremonyRepository(pool),
		resetTokenRepo:              passwordreset.NewRepository(pool),
		resetApprovalRepo:           resetapproval.NewRepository(pool),
		credentialPublishRepo:       credentialpublish.NewRepository(pool),
	}
}

// platformConfigService is the platform-config access rules, shared by the
// HTTP API and the /ui Configuration page.
func platformConfigService(repos *repoSet, uow *usecasepgx.UnitOfWork) *platformconfig.Service {
	return &platformconfig.Service{
		Repo:    repos.platformConfigRepo,
		UoW:     uow,
		Apps:    repos.applicationRepo,
		Clients: repos.clientRepo,
		Audit:   repos.auditRepo,
	}
}
