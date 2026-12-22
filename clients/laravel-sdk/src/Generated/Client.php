<?php

namespace Logres\Generated;

class Client extends \Logres\Generated\Runtime\Client\Client
{
    /**
     * List anchor domains
     * @throws \Logres\Generated\Exception\ListAnchorDomainsDefaultException
     *
     * @return null|\Logres\Generated\Model\AnchorDomainListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listAnchorDomains()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListAnchorDomains());
    }
    /**
     * Create an anchor domain
     * @param null|\Logres\Generated\Model\CreateAnchorDomainRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateAnchorDomainDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createAnchorDomain(?\Logres\Generated\Model\CreateAnchorDomainRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateAnchorDomain($requestBody));
    }
    /**
     * Delete an anchor domain
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteAnchorDomainDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteAnchorDomain(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteAnchorDomain($id));
    }
    /**
     * Update an anchor domain
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateAnchorDomainRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateAnchorDomainDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateAnchorDomain(string $id, ?\Logres\Generated\Model\UpdateAnchorDomainRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateAnchorDomain($id, $requestBody));
    }
    /**
     * List an application's binaries, newest version first
     * @param array{
     *    "applicationCode": string,
     *    "appKey"?: string,
     *    "platform"?: string,
     *    "channel"?: string,
     *    "variant"?: string,
     *    "runtimeVersion"?: string,
     *    "page"?: int,
     *    "size"?: int,
     *    "limit"?: int,
     *    "pageSize"?: int,
     *    "page_size"?: int,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListAppBinariesDefaultException
     *
     * @return null|\Logres\Generated\Model\OffsetPageAppBinaryResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listAppBinaries(array $queryParameters)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListAppBinaries($queryParameters));
    }
    /**
     * Publish an uploaded binary to a channel in a variant
     * @param null|\Logres\Generated\Model\PublishBinaryRequest $requestBody
     * @throws \Logres\Generated\Exception\PublishAppBinaryDefaultException
     *
     * @return null|\Logres\Generated\Model\PublishBinaryResponse|\Logres\Generated\Model\ErrorModel
     */
    public function publishAppBinary(?\Logres\Generated\Model\PublishBinaryRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PublishAppBinary($requestBody));
    }
    /**
     * Get one binary
     * @param string $id
     * @throws \Logres\Generated\Exception\GetAppBinaryDefaultException
     *
     * @return null|\Logres\Generated\Model\AppBinaryResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getAppBinary(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetAppBinary($id));
    }
    /**
     * Whether a binary of a runtime version is published on a channel
     * @param array{
     *    "applicationCode": string,
     *    "appKey": string,
     *    "platform": string,
     *    "channel": string,
     *    "runtimeVersion": string,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\CheckAppBinaryForRuntimeVersionDefaultException
     *
     * @return null|\Logres\Generated\Model\AppBinaryCheckResponse|\Logres\Generated\Model\ErrorModel
     */
    public function checkAppBinaryForRuntimeVersion(array $queryParameters)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CheckAppBinaryForRuntimeVersion($queryParameters));
    }
    /**
     * What the platform read from an uploaded binary (404 when the application has not uploaded it)
     * @param string $applicationCode
     * @param string $sha256 Lower-case hex SHA-256 of the file
     * @throws \Logres\Generated\Exception\GetAppBinaryFileDefaultException
     *
     * @return null|\Logres\Generated\Model\AppBinaryFileResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getAppBinaryFile(string $applicationCode, string $sha256)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetAppBinaryFile($applicationCode, $sha256));
    }
    /**
     * Upload one binary (an APK) by its SHA-256
     *
     * The body is streamed to disk, its SHA-256 checked against the address, and the file parsed: it must be a well-formed APK signed with APK Signature Scheme v2 or v3. What it says about itself (package, version, runtime version, signing certificate) is recorded and is what a publish uses. Idempotent.
     * @param string $applicationCode
     * @param string $sha256 Lower-case hex SHA-256 of the body
     * @param null|string|resource|\Psr\Http\Message\StreamInterface $requestBody
     * @throws \Logres\Generated\Exception\PutAppBinaryFileDefaultException
     *
     * @return null|\Logres\Generated\Model\AppBinaryFileResponse|\Logres\Generated\Model\ErrorModel
     */
    public function putAppBinaryFile(string $applicationCode, string $sha256, $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutAppBinaryFile($applicationCode, $sha256, $requestBody));
    }
    /**
     * List an application's branches with what is live on each
     * @param array{
     *    "applicationCode": string,
     *    "appKey"?: string,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListAppUpdateBranchesDefaultException
     *
     * @return null|\Logres\Generated\Model\AppUpdateBranchesResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listAppUpdateBranches(array $queryParameters)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListAppUpdateBranches($queryParameters));
    }
    /**
     * Which of these files the application has not stored
     * @param string $applicationCode
     * @param null|\Logres\Generated\Model\MissingFilesRequest $requestBody
     * @throws \Logres\Generated\Exception\FindMissingAppUpdateFilesDefaultException
     *
     * @return null|\Logres\Generated\Model\MissingFilesResponse|\Logres\Generated\Model\ErrorModel
     */
    public function findMissingAppUpdateFiles(string $applicationCode, ?\Logres\Generated\Model\MissingFilesRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\FindMissingAppUpdateFiles($applicationCode, $requestBody));
    }
    /**
     * Store one update file by its SHA-256
     * @param string $applicationCode
     * @param string $sha256 Lower-case hex SHA-256 of the body
     * @param null|string|resource|\Psr\Http\Message\StreamInterface $requestBody
     * @throws \Logres\Generated\Exception\PutAppUpdateFileDefaultException
     *
     * @return null|\Logres\Generated\Model\FileStoredResponse|\Logres\Generated\Model\ErrorModel
     */
    public function putAppUpdateFile(string $applicationCode, string $sha256, $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutAppUpdateFile($applicationCode, $sha256, $requestBody));
    }
    /**
     * List an application's install links (never their tokens)
     * @param array{
     *    "applicationCode": string,
     *    "appKey"?: string,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListAppInstallLinksDefaultException
     *
     * @return null|\Logres\Generated\Model\AppInstallLinksResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listAppInstallLinks(array $queryParameters)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListAppInstallLinks($queryParameters));
    }
    /**
     * Create the install link of a phone app's channel
     * @param null|\Logres\Generated\Model\CreateInstallLinkRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateAppInstallLinkDefaultException
     *
     * @return null|\Logres\Generated\Model\InstallLinkWithTokenResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createAppInstallLink(?\Logres\Generated\Model\CreateInstallLinkRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateAppInstallLink($requestBody));
    }
    /**
     * Remove an install link; its address stops working
     * @param string $id
     * @throws \Logres\Generated\Exception\RemoveAppInstallLinkDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function removeAppInstallLink(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RemoveAppInstallLink($id));
    }
    /**
     * Give an install link a new token; the old address stops working
     * @param string $id
     * @throws \Logres\Generated\Exception\ReplaceAppInstallLinkDefaultException
     *
     * @return null|\Logres\Generated\Model\InstallLinkWithTokenResponse|\Logres\Generated\Model\ErrorModel
     */
    public function replaceAppInstallLink(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ReplaceAppInstallLink($id));
    }
    /**
     * Roll a branch back to its previous update or to the embedded bundle
     * @param null|\Logres\Generated\Model\RollbackRequest $requestBody
     * @throws \Logres\Generated\Exception\RollbackAppUpdatesDefaultException
     *
     * @return null|\Logres\Generated\Model\RollbackResponse|\Logres\Generated\Model\ErrorModel
     */
    public function rollbackAppUpdates(?\Logres\Generated\Model\RollbackRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RollbackAppUpdates($requestBody));
    }
    /**
     * List an application's updates, newest first
     * @param array{
     *    "applicationCode": string,
     *    "appKey"?: string,
     *    "platform"?: string,
     *    "runtimeVersion"?: string,
     *    "channel"?: string,
     *    "page"?: int,
     *    "size"?: int,
     *    "limit"?: int,
     *    "pageSize"?: int,
     *    "page_size"?: int,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListAppUpdatesDefaultException
     *
     * @return null|\Logres\Generated\Model\OffsetPageAppUpdateResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listAppUpdates(array $queryParameters)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListAppUpdates($queryParameters));
    }
    /**
     * Publish an update
     * @param null|\Logres\Generated\Model\PublishUpdateRequest $requestBody
     * @throws \Logres\Generated\Exception\PublishAppUpdateDefaultException
     *
     * @return null|\Logres\Generated\Model\AppUpdateResponse|\Logres\Generated\Model\ErrorModel
     */
    public function publishAppUpdate(?\Logres\Generated\Model\PublishUpdateRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PublishAppUpdate($requestBody));
    }
    /**
     * Get one update with its files
     * @param string $id
     * @throws \Logres\Generated\Exception\GetAppUpdateDefaultException
     *
     * @return null|\Logres\Generated\Model\AppUpdateDetailResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getAppUpdate(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetAppUpdate($id));
    }
    /**
     * Make an earlier update live again
     * @param string $id
     * @param null|\Logres\Generated\Model\RepublishRequest $requestBody
     * @throws \Logres\Generated\Exception\RepublishAppUpdateDefaultException
     *
     * @return null|\Logres\Generated\Model\AppUpdateResponse|\Logres\Generated\Model\ErrorModel
     */
    public function republishAppUpdate(string $id, ?\Logres\Generated\Model\RepublishRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RepublishAppUpdate($id, $requestBody));
    }
    /**
     * Change an update's rollout
     * @param string $id
     * @param null|\Logres\Generated\Model\SetRolloutRequest $requestBody
     * @throws \Logres\Generated\Exception\SetAppUpdateRolloutDefaultException
     *
     * @return null|\Logres\Generated\Model\AppUpdateResponse|\Logres\Generated\Model\ErrorModel
     */
    public function setAppUpdateRollout(string $id, ?\Logres\Generated\Model\SetRolloutRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetAppUpdateRollout($id, $requestBody));
    }
    /**
     * List applications
     * @param array{
     *    "type"?: string,
     *    "active"?: string,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListApplicationsDefaultException
     *
     * @return null|\Logres\Generated\Model\ApplicationListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listApplications(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListApplications($queryParameters));
    }
    /**
     * Create an application
     * @param null|\Logres\Generated\Model\CreateApplicationRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateApplicationDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createApplication(?\Logres\Generated\Model\CreateApplicationRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateApplication($requestBody));
    }
    /**
     * Get an application by code
     * @param string $code
     * @throws \Logres\Generated\Exception\GetApplicationByCodeDefaultException
     *
     * @return null|\Logres\Generated\Model\ApplicationResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getApplicationByCode(string $code)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetApplicationByCode($code));
    }
    /**
     * List roles registered against an application
     * @param string $id
     * @throws \Logres\Generated\Exception\ListApplicationRolesDefaultException
     *
     * @return null|\Logres\Generated\Model\ApplicationRolesResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listApplicationRoles(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListApplicationRoles($id));
    }
    /**
     * Claim an offboarding of a client: the answer whether to purge (its service account)
     * @param string $appCode Application code
     * @param string $offboardingId The offboarding's id (cof_...)
     * @throws \Logres\Generated\Exception\ClaimClientOffboardingDefaultException
     *
     * @return null|\Logres\Generated\Model\ClaimOffboardingResponse|\Logres\Generated\Model\ErrorModel
     */
    public function claimClientOffboarding(string $appCode, string $offboardingId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ClaimClientOffboarding($appCode, $offboardingId));
    }
    /**
     * Report the purge of a claimed offboarding (its service account)
     * @param string $appCode Application code
     * @param string $offboardingId The offboarding's id (cof_...)
     * @param null|\Logres\Generated\Model\ReportOffboardingRequest $requestBody
     * @throws \Logres\Generated\Exception\ReportClientOffboardingDefaultException
     *
     * @return null|\Logres\Generated\Model\ReportOffboardingResponse|\Logres\Generated\Model\ErrorModel
     */
    public function reportClientOffboarding(string $appCode, string $offboardingId, ?\Logres\Generated\Model\ReportOffboardingRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ReportClientOffboarding($appCode, $offboardingId, $requestBody));
    }
    /**
     * List the clients an application has an entitlement row for, with their state and revision (its service account)
     * @param string $appCode Application code
     * @throws \Logres\Generated\Exception\ListClientStatesDefaultException
     *
     * @return null|\Logres\Generated\Model\ClientStateListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listClientStates(string $appCode)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListClientStates($appCode));
    }
    /**
     * Read one client's state for an application (its service account)
     * @param string $appCode Application code
     * @param string $clientId The client's id (clt_...)
     * @throws \Logres\Generated\Exception\GetClientStateDefaultException
     *
     * @return null|\Logres\Generated\Model\ClientStateResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getClientState(string $appCode, string $clientId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetClientState($appCode, $clientId));
    }
    /**
     * Sync an application's connections (SDK self-registration)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncConnectionsRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Remove API/CODE connections not in the list
     * } $queryParameters
     * @throws \Logres\Generated\Exception\SyncConnectionsDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncConnections(string $appCode, ?\Logres\Generated\Model\SyncConnectionsRequest $requestBody = null, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncConnections($appCode, $requestBody, $queryParameters));
    }
    /**
     * Sync dispatch pools (SDK self-registration)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncDispatchPoolsRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Archive pools not in the list
     * } $queryParameters
     * @throws \Logres\Generated\Exception\SyncDispatchPoolsDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncDispatchPools(string $appCode, ?\Logres\Generated\Model\SyncDispatchPoolsRequest $requestBody = null, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncDispatchPools($appCode, $requestBody, $queryParameters));
    }
    /**
     * Sync an application's documentation pages (SDK self-registration; declarative full replace)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncDocsRequest $requestBody
     * @throws \Logres\Generated\Exception\SyncAppDocsDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncAppDocs(string $appCode, ?\Logres\Generated\Model\SyncDocsRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncAppDocs($appCode, $requestBody));
    }
    /**
     * Sync an application's event types (SDK self-registration)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncEventTypesRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Remove API-sourced event types not in the list
     * } $queryParameters
     * @throws \Logres\Generated\Exception\SyncEventTypesDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncEventTypes(string $appCode, ?\Logres\Generated\Model\SyncEventTypesRequest $requestBody = null, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncEventTypes($appCode, $requestBody, $queryParameters));
    }
    /**
     * List feature flags for one application
     * @param string $appCode Application code
     * @throws \Logres\Generated\Exception\ListApplicationFeatureFlagsDefaultException
     *
     * @return null|\Logres\Generated\Model\ApplicationFlagListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listApplicationFeatureFlags(string $appCode)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListApplicationFeatureFlags($appCode));
    }
    /**
     * Fetch the compact revisioned feature-flag snapshot for an application
     *
     * Supports conditional GET with If-None-Match returning 304 Not Modified when the revision is unchanged.
     * @param string $appCode Application code
     * @param array{
     *    "If-None-Match"?: string, //ETag from a previous snapshot response; returns 304 when unchanged
     * } $headerParameters
     *
     * @return null|\Logres\Generated\Model\Snapshot
     */
    public function getFeatureFlagSnapshot(string $appCode, array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFeatureFlagSnapshot($appCode, $headerParameters));
    }
    /**
     * Sync code-declared feature flags for an application
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncFlagsRequest $requestBody
     * @throws \Logres\Generated\Exception\SyncFeatureFlagsDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncFlagsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncFeatureFlags(string $appCode, ?\Logres\Generated\Model\SyncFlagsRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncFeatureFlags($appCode, $requestBody));
    }
    /**
     * Stream feature-flag revision change notifications (SSE)
     *
     * Server-Sent Events stream emitting `event: rev` frames (`data: {"revision":"..."}`) on connect and whenever the application's revision advances.
     * @param string $appCode Application code
     * @param array $accept Accept content header application/json|text/event-stream
     * @throws \Logres\Generated\Exception\WatchFeatureFlagsDefaultException
     *
     * @return null|string|\Logres\Generated\Model\ErrorModel
     */
    public function watchFeatureFlags(string $appCode, array $accept = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\WatchFeatureFlags($appCode, $accept));
    }
    /**
     * Delete an orphaned feature flag that is no longer declared in code
     * @param string $appCode Application code
     * @param string $key Feature flag key
     * @throws \Logres\Generated\Exception\DeleteOrphanFeatureFlagDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteOrphanFeatureFlag(string $appCode, string $key)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteOrphanFeatureFlag($appCode, $key));
    }
    /**
     * Get full details and client overrides for one feature flag
     * @param string $appCode Application code
     * @param string $key Feature flag key
     * @throws \Logres\Generated\Exception\GetFeatureFlagDefaultException
     *
     * @return null|\Logres\Generated\Model\FlagDetailResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getFeatureFlag(string $appCode, string $key)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFeatureFlag($appCode, $key));
    }
    /**
     * Update operator-controlled runtime state of a feature flag
     * @param string $appCode Application code
     * @param string $key Feature flag key
     * @param null|\Logres\Generated\Model\UpdateFlagRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateFeatureFlagDefaultException
     *
     * @return null|\Logres\Generated\Model\FlagDetailResponse|\Logres\Generated\Model\ErrorModel
     */
    public function updateFeatureFlag(string $appCode, string $key, ?\Logres\Generated\Model\UpdateFlagRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateFeatureFlag($appCode, $key, $requestBody));
    }
    /**
     * Delete a client's override on a feature flag
     * @param string $appCode Application code
     * @param string $key Feature flag key
     * @param string $clientId Client ID (clt_...) or client identifier slug
     * @param array{
     *    "X-On-Behalf-Of"?: string, //Person the calling service account acts for, recorded in audit logs and domain events. Honoured only from service accounts.
     * } $headerParameters
     * @throws \Logres\Generated\Exception\DeleteFeatureFlagClientOverrideDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteFeatureFlagClientOverride(string $appCode, string $key, string $clientId, array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFeatureFlagClientOverride($appCode, $key, $clientId, $headerParameters));
    }
    /**
     * Set or update a client's override on a feature flag
     * @param string $appCode Application code
     * @param string $key Feature flag key
     * @param string $clientId Client ID (clt_...) or client identifier slug
     * @param null|\Logres\Generated\Model\SetClientOverrideRequest $requestBody
     * @param array{
     *    "X-On-Behalf-Of"?: string, //Person the calling service account acts for, recorded in audit logs and domain events. Honoured only from service accounts.
     * } $headerParameters
     * @throws \Logres\Generated\Exception\SetFeatureFlagClientOverrideDefaultException
     *
     * @return null|\Logres\Generated\Model\ClientOverrideResponse|\Logres\Generated\Model\ErrorModel
     */
    public function setFeatureFlagClientOverride(string $appCode, string $key, string $clientId, ?\Logres\Generated\Model\SetClientOverrideRequest $requestBody = null, array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetFeatureFlagClientOverride($appCode, $key, $clientId, $requestBody, $headerParameters));
    }
    /**
     * List an application's outstanding invitations (users who have not set a password)
     * @param string $appCode Application code
     * @param array{
     *    "status"?: string, //PENDING | EXPIRED; absent = both
     *    "page"?: int, //0-based page (default 0)
     *    "pageSize"?: int, //Page size (default 50, max 200)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListApplicationInvitationsDefaultException
     *
     * @return null|\Logres\Generated\Model\ApplicationInvitationList|\Logres\Generated\Model\ErrorModel
     */
    public function listApplicationInvitations(string $appCode, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListApplicationInvitations($appCode, $queryParameters));
    }
    /**
     * Revoke an application user's invitation (removes the link and deactivates the user)
     * @param string $appCode Application code
     * @param string $id
     * @throws \Logres\Generated\Exception\RevokeApplicationInvitationDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function revokeApplicationInvitation(string $appCode, string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokeApplicationInvitation($appCode, $id));
    }
    /**
     * Resend an application user's invitation (replaces the earlier link)
     * @param string $appCode Application code
     * @param string $id The invited user's id
     * @param null|\Logres\Generated\Model\ResendInvitationRequest $requestBody
     * @throws \Logres\Generated\Exception\ResendApplicationInvitationDefaultException
     *
     * @return null|\Logres\Generated\Model\ResendInvitationResponse|\Logres\Generated\Model\ErrorModel
     */
    public function resendApplicationInvitation(string $appCode, string $id, ?\Logres\Generated\Model\ResendInvitationRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ResendApplicationInvitation($appCode, $id, $requestBody));
    }
    /**
     * Sync an application's mail types (SDK self-registration; an unlisted type is kept; the operator's repeat window and essential mark are never changed)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncMailTypesRequest $requestBody
     * @throws \Logres\Generated\Exception\SyncMailTypesDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncMailTypes(string $appCode, ?\Logres\Generated\Model\SyncMailTypesRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncMailTypes($appCode, $requestBody));
    }
    /**
     * Get an application's mail settings
     * @param string $appCode
     * @throws \Logres\Generated\Exception\GetMailSettingsDefaultException
     *
     * @return null|\Logres\Generated\Model\MailSettings|\Logres\Generated\Model\ErrorModel
     */
    public function getMailSettings(string $appCode)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetMailSettings($appCode));
    }
    /**
     * Set an application's mail settings
     * @param string $appCode
     * @param null|\Logres\Generated\Model\MailSettings $requestBody
     * @throws \Logres\Generated\Exception\SetMailSettingsDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function setMailSettings(string $appCode, ?\Logres\Generated\Model\MailSettings $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetMailSettings($appCode, $requestBody));
    }
    /**
     * Sync an application's meters (SDK self-registration; the payload is the set: an unlisted meter is retired, never deleted)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncMetersRequest $requestBody
     * @throws \Logres\Generated\Exception\SyncMetersDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncMeters(string $appCode, ?\Logres\Generated\Model\SyncMetersRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncMeters($appCode, $requestBody));
    }
    /**
     * Sync an application's OpenAPI document (SDK self-registration)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncOpenapiRequest $requestBody
     * @throws \Logres\Generated\Exception\SyncOpenapiDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncOpenApiSpecResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncOpenapi(string $appCode, ?\Logres\Generated\Model\SyncOpenapiRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncOpenapi($appCode, $requestBody));
    }
    /**
     * Sync an application's principals (SDK self-registration)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncPrincipalsRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Strip SDK_SYNC roles from unlisted principals
     * } $queryParameters
     * @throws \Logres\Generated\Exception\SyncPrincipalsDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncPrincipals(string $appCode, ?\Logres\Generated\Model\SyncPrincipalsRequest $requestBody = null, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncPrincipals($appCode, $requestBody, $queryParameters));
    }
    /**
     * Sync an application's processes (SDK self-registration)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncProcessesRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Remove API/CODE processes not in the list
     * } $queryParameters
     * @throws \Logres\Generated\Exception\SyncProcessesDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncProcesses(string $appCode, ?\Logres\Generated\Model\SyncProcessesRequest $requestBody = null, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncProcesses($appCode, $requestBody, $queryParameters));
    }
    /**
     * Read an application's push gateway limits and pause (anchor-only)
     * @param string $appCode Application code
     * @throws \Logres\Generated\Exception\GetPushSettingsDefaultException
     *
     * @return null|\Logres\Generated\Model\PushSettingsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getPushSettings(string $appCode)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetPushSettings($appCode));
    }
    /**
     * Set an application's push gateway limits and pause (anchor-only, audited)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\PushSettings $requestBody
     * @throws \Logres\Generated\Exception\PutPushSettingsDefaultException
     *
     * @return null|\Logres\Generated\Model\PushSettingsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function putPushSettings(string $appCode, ?\Logres\Generated\Model\PushSettings $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutPushSettings($appCode, $requestBody));
    }
    /**
     * Sync an application's push gateway rules and ticket keys (SDK self-registration; declarative full replace)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncPushRequest $requestBody
     * @throws \Logres\Generated\Exception\SyncPushDefaultException
     *
     * @return null|\Logres\Generated\Model\PushSyncResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncPush(string $appCode, ?\Logres\Generated\Model\SyncPushRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncPush($appCode, $requestBody));
    }
    /**
     * Sync an application's protected resources, such as its MCP endpoint (SDK self-registration; the payload is the set: an unlisted resource is deleted)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncResourcesRequest $requestBody
     * @throws \Logres\Generated\Exception\SyncResourcesDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncResources(string $appCode, ?\Logres\Generated\Model\SyncResourcesRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncResources($appCode, $requestBody));
    }
    /**
     * Sync an application's roles (SDK self-registration)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncRolesRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Remove SDK roles not in the list
     * } $queryParameters
     * @throws \Logres\Generated\Exception\SyncRolesDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncRoles(string $appCode, ?\Logres\Generated\Model\SyncRolesRequest $requestBody = null, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncRoles($appCode, $requestBody, $queryParameters));
    }
    /**
     * Sync scheduled jobs (SDK self-registration)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncScheduledJobsRequest $requestBody
     * @throws \Logres\Generated\Exception\SyncScheduledJobsDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncScheduledJobsResultResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncScheduledJobs(string $appCode, ?\Logres\Generated\Model\SyncScheduledJobsRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncScheduledJobs($appCode, $requestBody));
    }
    /**
     * Sync an application's searchable keys (SDK self-registration; with removeUnlisted the keys a sync created are removed when unlisted, keys declared in the console never)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncSearchableKeysRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Remove the keys this application's sync created (source API) that are not in the list; keys declared in the console are never removed
     * } $queryParameters
     * @throws \Logres\Generated\Exception\SyncSearchableKeysDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncSearchableKeysResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncSearchableKeys(string $appCode, ?\Logres\Generated\Model\SyncSearchableKeysRequest $requestBody = null, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncSearchableKeys($appCode, $requestBody, $queryParameters));
    }
    /**
     * Sync an application's subscriptions (SDK self-registration)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncSubscriptionsRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Remove API/CODE subscriptions not in the list
     * } $queryParameters
     * @throws \Logres\Generated\Exception\SyncSubscriptionsDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncSubscriptions(string $appCode, ?\Logres\Generated\Model\SyncSubscriptionsRequest $requestBody = null, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncSubscriptions($appCode, $requestBody, $queryParameters));
    }
    /**
     * List an application's users (CLIENT users of its enabled clients holding its roles)
     * @param string $appCode Application code
     * @param array{
     *    "q"?: string, //Case-insensitive substring of name or email
     *    "active"?: string, //true | false; absent = both
     *    "clientId"?: string, //Only users homed at this client
     *    "roles"?: string, //CSV of the application's roles; users holding any
     *    "page"?: int, //0-based page (default 0)
     *    "pageSize"?: int, //Page size (default 50, max 200)
     *    "sortField"?: string, //name | email | createdAt (default createdAt)
     *    "sortOrder"?: string, //asc | desc (default asc)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListApplicationUsersDefaultException
     *
     * @return null|\Logres\Generated\Model\ApplicationUserList|\Logres\Generated\Model\ErrorModel
     */
    public function listApplicationUsers(string $appCode, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListApplicationUsers($appCode, $queryParameters));
    }
    /**
     * Invite (create) a user holding the application's roles at one of its enabled clients
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\InviteApplicationUserRequest $requestBody
     * @throws \Logres\Generated\Exception\InviteApplicationUserDefaultException
     *
     * @return null|\Logres\Generated\Model\InviteApplicationUserResponse|\Logres\Generated\Model\ErrorModel
     */
    public function inviteApplicationUser(string $appCode, ?\Logres\Generated\Model\InviteApplicationUserRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\InviteApplicationUser($appCode, $requestBody));
    }
    /**
     * Get one of an application's users
     * @param string $appCode Application code
     * @param string $id
     * @throws \Logres\Generated\Exception\GetApplicationUserDefaultException
     *
     * @return null|\Logres\Generated\Model\ApplicationUser|\Logres\Generated\Model\ErrorModel
     */
    public function getApplicationUser(string $appCode, string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetApplicationUser($appCode, $id));
    }
    /**
     * Delete an application
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteApplicationDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteApplication(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteApplication($id));
    }
    /**
     * Get an application by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetApplicationDefaultException
     *
     * @return null|\Logres\Generated\Model\ApplicationResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getApplication(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetApplication($id));
    }
    /**
     * Update an application
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateApplicationRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateApplicationDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateApplication(string $id, ?\Logres\Generated\Model\UpdateApplicationRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateApplication($id, $requestBody));
    }
    /**
     * Activate an application
     * @param string $id
     * @throws \Logres\Generated\Exception\ActivateApplicationDefaultException
     *
     * @return null|\Logres\Generated\Model\ApplicationResponse|\Logres\Generated\Model\ErrorModel
     */
    public function activateApplication(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivateApplication($id));
    }
    /**
     * List per-client configurations for an application
     * @param string $id
     * @throws \Logres\Generated\Exception\ListApplicationClientConfigsDefaultException
     *
     * @return null|\Logres\Generated\Model\ClientConfigListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listApplicationClientConfigs(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListApplicationClientConfigs($id));
    }
    /**
     * Get a single application-client config
     * @param string $id
     * @param string $clientId
     * @throws \Logres\Generated\Exception\GetApplicationClientConfigDefaultException
     *
     * @return null|\Logres\Generated\Model\ClientConfigResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getApplicationClientConfig(string $id, string $clientId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetApplicationClientConfig($id, $clientId));
    }
    /**
     * Disable an application for a client
     * @param string $id
     * @param string $clientId
     * @throws \Logres\Generated\Exception\DisableApplicationForClientDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function disableApplicationForClient(string $id, string $clientId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableApplicationForClient($id, $clientId));
    }
    /**
     * Enable an application for a client
     * @param string $id
     * @param string $clientId
     * @throws \Logres\Generated\Exception\EnableApplicationForClientDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function enableApplicationForClient(string $id, string $clientId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableApplicationForClient($id, $clientId));
    }
    /**
     * Deactivate an application
     * @param string $id
     * @throws \Logres\Generated\Exception\DeactivateApplicationDefaultException
     *
     * @return null|\Logres\Generated\Model\ApplicationResponse|\Logres\Generated\Model\ErrorModel
     */
    public function deactivateApplication(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeactivateApplication($id));
    }
    /**
     * Create a public OAuth login client for the application
     * @param string $id
     * @param null|\Logres\Generated\Model\ProvisionLoginClientRequest $requestBody
     * @throws \Logres\Generated\Exception\ProvisionApplicationLoginClientDefaultException
     *
     * @return null|\Logres\Generated\Model\ApplicationProvisionLoginClientResponse|\Logres\Generated\Model\ErrorModel
     */
    public function provisionApplicationLoginClient(string $id, ?\Logres\Generated\Model\ProvisionLoginClientRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ProvisionApplicationLoginClient($id, $requestBody));
    }
    /**
     * Create + attach a dedicated service account for the application
     * @param string $id
     * @param null|\Logres\Generated\Model\ProvisionServiceAccountRequest $requestBody
     * @throws \Logres\Generated\Exception\ProvisionApplicationServiceAccountDefaultException
     *
     * @return null|\Logres\Generated\Model\ApplicationProvisionServiceAccountResponse|\Logres\Generated\Model\ErrorModel
     */
    public function provisionApplicationServiceAccount(string $id, ?\Logres\Generated\Model\ProvisionServiceAccountRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ProvisionApplicationServiceAccount($id, $requestBody));
    }
    /**
     * Get the service account attached to an application
     * @param string $id
     * @throws \Logres\Generated\Exception\GetApplicationServiceAccountDefaultException
     *
     * @return null|\Logres\Generated\Model\ServiceAccountResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getApplicationServiceAccount(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetApplicationServiceAccount($id));
    }
    /**
     * Attach a service account to an application
     * @param string $id
     * @param null|\Logres\Generated\Model\AttachServiceAccountRequest $requestBody
     * @throws \Logres\Generated\Exception\AttachApplicationServiceAccountDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function attachApplicationServiceAccount(string $id, ?\Logres\Generated\Model\AttachServiceAccountRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AttachApplicationServiceAccount($id, $requestBody));
    }
    /**
     * List audit logs with filters
     * @param array{
     *    "after"?: string, //Opaque cursor from a previous page's nextCursor
     *    "pageSize"?: int, //Page size (default 50, capped at 200)
     *    "entityType"?: string,
     *    "entityId"?: string,
     *    "principalId"?: string,
     *    "operation"?: string,
     *    "applicationIds"?: string, //CSV of application ids
     *    "clientIds"?: string, //CSV of client ids
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListAuditLogsDefaultException
     *
     * @return null|\Logres\Generated\Model\AuditLogListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listAuditLogs(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListAuditLogs($queryParameters));
    }
    /**
     * Distinct application ids
     * @throws \Logres\Generated\Exception\AuditLogApplicationIDsDefaultException
     *
     * @return null|\Logres\Generated\Model\AuditLogApplicationIDsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function auditLogApplicationIDs()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AuditLogApplicationIDs());
    }
    /**
     * Distinct client ids
     * @throws \Logres\Generated\Exception\AuditLogClientIDsDefaultException
     *
     * @return null|\Logres\Generated\Model\AuditLogClientIDsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function auditLogClientIDs()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AuditLogClientIDs());
    }
    /**
     * Distinct entity types
     * @throws \Logres\Generated\Exception\AuditLogEntityTypesDefaultException
     *
     * @return null|\Logres\Generated\Model\AuditLogEntityTypesResponse|\Logres\Generated\Model\ErrorModel
     */
    public function auditLogEntityTypes()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AuditLogEntityTypes());
    }
    /**
     * Audit logs for a specific entity
     * @param string $entityType
     * @param string $entityId
     * @throws \Logres\Generated\Exception\AuditLogsByEntityDefaultException
     *
     * @return null|\Logres\Generated\Model\AuditLogListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function auditLogsByEntity(string $entityType, string $entityId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AuditLogsByEntity($entityType, $entityId));
    }
    /**
     * Export audit logs as JSON or a signed ZIP bundle
     * @param array{
     *    "format"?: string, //Export format: json (default) or zip (signed ZIP bundle with META-INF/signature.fcsig.json)
     *    "signed"?: string, //Require or disable fc-file-sig/v1 signing (defaults to signed when FC_EXPORT_SIGNING_KEY_PATH is configured)
     *    "limit"?: int, //Maximum rows to export (default 1000, max 10000)
     *    "entityType"?: string,
     *    "entityId"?: string,
     *    "principalId"?: string,
     *    "operation"?: string,
     *    "applicationIds"?: string, //CSV of application ids
     *    "clientIds"?: string, //CSV of client ids
     * } $queryParameters
     * @param array $accept Accept content header application/json|application/zip
     * @throws \Logres\Generated\Exception\ExportAuditLogsDefaultException
     *
     * @return null|string|\Logres\Generated\Model\ErrorModel
     */
    public function exportAuditLogs(array $queryParameters = [], array $accept = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ExportAuditLogs($queryParameters, $accept));
    }
    /**
     * Distinct operations
     * @throws \Logres\Generated\Exception\AuditLogOperationsDefaultException
     *
     * @return null|\Logres\Generated\Model\AuditLogOperationsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function auditLogOperations()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AuditLogOperations());
    }
    /**
     * Audit logs for a specific principal
     * @param string $principalId
     * @throws \Logres\Generated\Exception\AuditLogsByPrincipalDefaultException
     *
     * @return null|\Logres\Generated\Model\AuditLogListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function auditLogsByPrincipal(string $principalId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AuditLogsByPrincipal($principalId));
    }
    /**
     * List recent audit logs (alias for list)
     * @param array{
     *    "after"?: string, //Opaque cursor from a previous page's nextCursor
     *    "pageSize"?: int, //Page size (default 50, capped at 200)
     *    "entityType"?: string,
     *    "entityId"?: string,
     *    "principalId"?: string,
     *    "operation"?: string,
     *    "applicationIds"?: string, //CSV of application ids
     *    "clientIds"?: string, //CSV of client ids
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListAuditLogsRecentDefaultException
     *
     * @return null|\Logres\Generated\Model\AuditLogListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listAuditLogsRecent(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListAuditLogsRecent($queryParameters));
    }
    /**
     * Get an audit log by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetAuditLogDefaultException
     *
     * @return null|\Logres\Generated\Model\AuditLogResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getAuditLog(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetAuditLog($id));
    }
    /**
     * List client auth configs
     * @throws \Logres\Generated\Exception\ListAuthConfigsDefaultException
     *
     * @return null|\Logres\Generated\Model\AuthConfigListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listAuthConfigs()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListAuthConfigs());
    }
    /**
     * Create a client auth config
     * @param null|\Logres\Generated\Model\CreateAuthConfigRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateAuthConfigDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createAuthConfig(?\Logres\Generated\Model\CreateAuthConfigRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateAuthConfig($requestBody));
    }
    /**
     * Delete a client auth config
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteAuthConfigDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteAuthConfig(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteAuthConfig($id));
    }
    /**
     * Update a client auth config
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateAuthConfigRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateAuthConfigDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateAuthConfig(string $id, ?\Logres\Generated\Model\UpdateAuthConfigRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateAuthConfig($id, $requestBody));
    }
    /**
     * List clients
     * @throws \Logres\Generated\Exception\ListClientsDefaultException
     *
     * @return null|\Logres\Generated\Model\ClientListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listClients()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListClients());
    }
    /**
     * Create a client
     * @param null|\Logres\Generated\Model\CreateClientRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateClientDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createClient(?\Logres\Generated\Model\CreateClientRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateClient($requestBody));
    }
    /**
     * Get a client by identifier
     * @param string $identifier
     * @throws \Logres\Generated\Exception\GetClientByIdentifierDefaultException
     *
     * @return null|\Logres\Generated\Model\ClientResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getClientByIdentifier(string $identifier)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetClientByIdentifier($identifier));
    }
    /**
     * Search clients (SDK alias; ?q=<term>)
     * @param array{
     *    "q"?: string,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\SearchClientsByQueryDefaultException
     *
     * @return null|\Logres\Generated\Model\ClientListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function searchClientsByQuery(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SearchClientsByQuery($queryParameters));
    }
    /**
     * Search clients
     * @param null|\Logres\Generated\Model\SearchClientRequest $requestBody
     * @throws \Logres\Generated\Exception\SearchClientsDefaultException
     *
     * @return null|\Logres\Generated\Model\ClientListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function searchClients(?\Logres\Generated\Model\SearchClientRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SearchClients($requestBody));
    }
    /**
     * List feature flags and overrides for one client across enabled applications
     * @param string $clientId Client ID (clt_...) or client identifier slug
     * @throws \Logres\Generated\Exception\ListClientFeatureFlagsDefaultException
     *
     * @return null|\Logres\Generated\Model\ClientFlagListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listClientFeatureFlags(string $clientId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListClientFeatureFlags($clientId));
    }
    /**
     * Delete a client
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteClientDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteClient(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteClient($id));
    }
    /**
     * Get a client by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetClientDefaultException
     *
     * @return null|\Logres\Generated\Model\ClientResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getClient(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetClient($id));
    }
    /**
     * Update a client
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateClientRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateClientDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateClient(string $id, ?\Logres\Generated\Model\UpdateClientRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateClient($id, $requestBody));
    }
    /**
     * Activate a client
     * @param string $id
     * @throws \Logres\Generated\Exception\ActivateClientDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function activateClient(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivateClient($id));
    }
    /**
     * List applications and their enabled state for the client
     * @param string $id
     * @throws \Logres\Generated\Exception\GetClientApplicationsDefaultException
     *
     * @return null|\Logres\Generated\Model\ClientApplicationsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getClientApplications(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetClientApplications($id));
    }
    /**
     * Replace the client's enabled applications (bulk)
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateClientApplicationsRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateClientApplicationsDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateClientApplications(string $id, ?\Logres\Generated\Model\UpdateClientApplicationsRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateClientApplications($id, $requestBody));
    }
    /**
     * Disable an application for the client
     * @param string $id
     * @param string $applicationId
     * @throws \Logres\Generated\Exception\DisableClientApplicationDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function disableClientApplication(string $id, string $applicationId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableClientApplication($id, $applicationId));
    }
    /**
     * Enable an application for the client
     * @param string $id
     * @param string $applicationId
     * @throws \Logres\Generated\Exception\EnableClientApplicationDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function enableClientApplication(string $id, string $applicationId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableClientApplication($id, $applicationId));
    }
    /**
     * Deactivate a client (soft delete)
     * @param string $id
     * @param null|\Logres\Generated\Model\StatusChangeRequest $requestBody
     * @throws \Logres\Generated\Exception\DeactivateClientDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function deactivateClient(string $id, ?\Logres\Generated\Model\StatusChangeRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeactivateClient($id, $requestBody));
    }
    /**
     * Add a note to a client
     * @param string $id
     * @param null|\Logres\Generated\Model\AddNoteRequest $requestBody
     * @throws \Logres\Generated\Exception\AddClientNoteDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function addClientNote(string $id, ?\Logres\Generated\Model\AddNoteRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AddClientNote($id, $requestBody));
    }
    /**
     * List a client's offboardings, newest first, with each application's progress (operator only)
     * @param string $id
     * @throws \Logres\Generated\Exception\ListClientOffboardingsDefaultException
     *
     * @return null|\Logres\Generated\Model\OffboardingListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listClientOffboardings(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListClientOffboardings($id));
    }
    /**
     * Announce a client's offboarding for some or all of its applications (operator only)
     * @param string $id The client's id (clt_...)
     * @param null|\Logres\Generated\Model\AnnounceOffboardingRequest $requestBody
     * @throws \Logres\Generated\Exception\AnnounceClientOffboardingDefaultException
     *
     * @return null|\Logres\Generated\Model\OffboardingListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function announceClientOffboarding(string $id, ?\Logres\Generated\Model\AnnounceOffboardingRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AnnounceClientOffboarding($id, $requestBody));
    }
    /**
     * Cancel an offboarding the application has not claimed (operator only)
     * @param string $id The client's id (clt_...)
     * @param string $offboardingId The offboarding's id (cof_...)
     * @throws \Logres\Generated\Exception\CancelClientOffboardingDefaultException
     *
     * @return null|\Logres\Generated\Model\OffboardingResponse|\Logres\Generated\Model\ErrorModel
     */
    public function cancelClientOffboarding(string $id, string $offboardingId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CancelClientOffboarding($id, $offboardingId));
    }
    /**
     * Suspend a client
     * @param string $id
     * @param null|\Logres\Generated\Model\SuspendClientRequest $requestBody
     * @throws \Logres\Generated\Exception\SuspendClientDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function suspendClient(string $id, ?\Logres\Generated\Model\SuspendClientRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SuspendClient($id, $requestBody));
    }
    /**
     * Delete a platform-config property
     * @param string $app
     * @param string $section
     * @param string $property
     * @param array{
     *    "clientId"?: string, //Scope to one client: the client's id (clt_...) or its identifier (e.g. acme). The platform stores the id, so both name the same value. Omit for the application's global value. An unknown client is 404.
     * } $queryParameters
     * @param array{
     *    "X-On-Behalf-Of"?: string, //Who the calling service account acts for (for example the application's signed-in user), recorded in the platform's audit row. Honoured only from a service account; ignored from anyone else. At most 256 printable characters.
     * } $headerParameters
     * @throws \Logres\Generated\Exception\DeletePlatformConfigPropertyDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deletePlatformConfigProperty(string $app, string $section, string $property, array $queryParameters = [], array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeletePlatformConfigProperty($app, $section, $property, $queryParameters, $headerParameters));
    }
    /**
     * Get a single platform-config property
     * @param string $app
     * @param string $section
     * @param string $property
     * @param array{
     *    "clientId"?: string, //Scope to one client: the client's id (clt_...) or its identifier (e.g. acme). The platform stores the id, so both name the same value. Omit for the application's global value. An unknown client is 404.
     * } $queryParameters
     * @throws \Logres\Generated\Exception\GetPlatformConfigPropertyDefaultException
     *
     * @return null|\Logres\Generated\Model\ConfigResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getPlatformConfigProperty(string $app, string $section, string $property, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetPlatformConfigProperty($app, $section, $property, $queryParameters));
    }
    /**
     * Set a platform-config property
     * @param string $app
     * @param string $section
     * @param string $property
     * @param null|\Logres\Generated\Model\SetPropertyRequest $requestBody
     * @param array{
     *    "clientId"?: string, //Scope to one client: the client's id (clt_...) or its identifier (e.g. acme); the platform stores the id. Omit for the application's global value. An unknown client is 404.
     * } $queryParameters
     * @param array{
     *    "X-On-Behalf-Of"?: string, //Who the calling service account acts for (for example the application's signed-in user), recorded in the platform's audit row. Honoured only from a service account; ignored from anyone else. At most 256 printable characters.
     * } $headerParameters
     * @throws \Logres\Generated\Exception\SetPlatformConfigPropertyDefaultException
     *
     * @return null|\Logres\Generated\Model\ConfigResponse|\Logres\Generated\Model\ErrorModel
     */
    public function setPlatformConfigProperty(string $app, string $section, string $property, ?\Logres\Generated\Model\SetPropertyRequest $requestBody = null, array $queryParameters = [], array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetPlatformConfigProperty($app, $section, $property, $requestBody, $queryParameters, $headerParameters));
    }
    /**
     * Read a SECRET platform-config value in plaintext (audited; the only endpoint that returns one)
     * @param string $app
     * @param string $section
     * @param string $property
     * @param array{
     *    "clientId"?: string, //Scope to one client: the client's id (clt_...) or its identifier (e.g. acme). The platform stores the id, so both name the same value. Omit for the application's global value. An unknown client is 404.
     * } $queryParameters
     * @param array{
     *    "X-On-Behalf-Of"?: string, //Who the calling service account acts for (for example the application's signed-in user), recorded in the platform's audit row. Honoured only from a service account; ignored from anyone else. At most 256 printable characters.
     * } $headerParameters
     * @throws \Logres\Generated\Exception\RevealPlatformConfigSecretDefaultException
     *
     * @return null|\Logres\Generated\Model\SecretResponse|\Logres\Generated\Model\ErrorModel
     */
    public function revealPlatformConfigSecret(string $app, string $section, string $property, array $queryParameters = [], array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevealPlatformConfigSecret($app, $section, $property, $queryParameters, $headerParameters));
    }
    /**
     * List connections
     * @param array{
     *    "status"?: string,
     *    "clientId"?: string,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListConnectionsDefaultException
     *
     * @return null|\Logres\Generated\Model\ConnectionListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listConnections(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListConnections($queryParameters));
    }
    /**
     * Create a connection
     * @param null|\Logres\Generated\Model\CreateConnectionRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateConnectionDefaultException
     *
     * @return null|\Logres\Generated\Model\ConnectionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createConnection(?\Logres\Generated\Model\CreateConnectionRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateConnection($requestBody));
    }
    /**
     * Delete a connection
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteConnectionDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteConnection(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteConnection($id));
    }
    /**
     * Get a connection by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetConnectionDefaultException
     *
     * @return null|\Logres\Generated\Model\ConnectionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getConnection(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetConnection($id));
    }
    /**
     * Update a connection
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateConnectionRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateConnectionDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateConnection(string $id, ?\Logres\Generated\Model\UpdateConnectionRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateConnection($id, $requestBody));
    }
    /**
     * Activate a paused connection
     * @param string $id
     * @throws \Logres\Generated\Exception\ActivateConnectionDefaultException
     *
     * @return null|\Logres\Generated\Model\ConnectionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function activateConnection(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivateConnection($id));
    }
    /**
     * Disable a connection (no jobs are made)
     * @param string $id
     * @throws \Logres\Generated\Exception\DisableConnectionDefaultException
     *
     * @return null|\Logres\Generated\Model\ConnectionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function disableConnection(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableConnection($id));
    }
    /**
     * Enable a disabled connection
     * @param string $id
     * @throws \Logres\Generated\Exception\EnableConnectionDefaultException
     *
     * @return null|\Logres\Generated\Model\ConnectionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function enableConnection(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableConnection($id));
    }
    /**
     * Pause a connection (its jobs are made and held)
     * @param string $id
     * @throws \Logres\Generated\Exception\PauseConnectionDefaultException
     *
     * @return null|\Logres\Generated\Model\ConnectionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function pauseConnection(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PauseConnection($id));
    }
    /**
     * List dispatch job descriptors
     * @param array{
     *    "application"?: string, //Filter by application code
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListDispatchJobDescriptorsDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchJobDescriptorListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listDispatchJobDescriptors(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListDispatchJobDescriptors($queryParameters));
    }
    /**
     * Create a dispatch job descriptor
     * @param null|\Logres\Generated\Model\CreateDispatchJobDescriptorRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateDispatchJobDescriptorDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createDispatchJobDescriptor(?\Logres\Generated\Model\CreateDispatchJobDescriptorRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateDispatchJobDescriptor($requestBody));
    }
    /**
     * Delete a dispatch job descriptor
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteDispatchJobDescriptorDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteDispatchJobDescriptor(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteDispatchJobDescriptor($id));
    }
    /**
     * Get a dispatch job descriptor by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetDispatchJobDescriptorDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchJobDescriptorResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getDispatchJobDescriptor(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetDispatchJobDescriptor($id));
    }
    /**
     * Update a dispatch job descriptor
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateDispatchJobDescriptorRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateDispatchJobDescriptorDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateDispatchJobDescriptor(string $id, ?\Logres\Generated\Model\UpdateDispatchJobDescriptorRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateDispatchJobDescriptor($id, $requestBody));
    }
    /**
     * List dispatch jobs with filters
     * @param array{
     *    "status"?: string,
     *    "clientId"?: string,
     *    "dispatchPoolId"?: string,
     *    "subscriptionId"?: string,
     *    "code"?: string,
     *    "since"?: string, //RFC3339 timestamp
     *    "until"?: string, //RFC3339 timestamp
     *    "messageGroup"?: string, //Message group, exact; a trailing * makes it a prefix. A bare exact event group also matches its per-subscription fan-out form (<group>:<subscriptionId>) across subscriptions.
     *    "clientIds"?: string, //CSV of client ids
     *    "statuses"?: string, //CSV of statuses
     *    "applications"?: string, //CSV of application codes
     *    "subdomains"?: string, //CSV of subdomains
     *    "aggregates"?: string, //CSV of aggregates
     *    "codes"?: string, //CSV of codes
     *    "source"?: string, //Free-text source filter
     *    "eventType"?: string, //Exact event type. A job's code is its event type for a job raised by an event (and the caller's own job code for an SDK or function-dispatched job), so this filters the same column as code, by an index that also orders by createdAt. Combines with eventTypes and codes (all must hold).
     *    "eventTypes"?: string, //CSV of event types (at most 10; more is 400 TOO_MANY_EVENT_TYPES)
     *    "subscriptionIds"?: string, //CSV of subscription ids (at most 50; more is 400 TOO_MANY_SUBSCRIPTION_IDS). Combines with subscriptionId.
     *    "subscriptionCode"?: string, //Subscription code, exact; a trailing * makes it a prefix. Resolved to subscription ids first (400 TOO_MANY_MATCHES past 200); a code that matches nothing lists no jobs.
     *    "subscriptionName"?: string, //Subscription name, exact and case-insensitive; a trailing * makes it a prefix. Resolved like subscriptionCode.
     *    "connectionId"?: string, //Jobs delivered through this connection: the jobs of its subscriptions and the jobs that name the connection themselves (function dispatch).
     *    "connectionCode"?: string, //Connection code, exact; a trailing * makes it a prefix. Resolved to connection ids first (400 TOO_MANY_MATCHES past 50); a code that matches nothing lists no jobs.
     *    "limit"?: int,
     *    "offset"?: int,
     *    "size"?: int, //Max rows (default 50, max 1000)
     *    "sort"?: string, //createdAt.asc | createdAt.desc (default)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListDispatchJobsDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchJobRead[]|\Logres\Generated\Model\ErrorModel
     */
    public function listDispatchJobs(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListDispatchJobs($queryParameters));
    }
    /**
     * Dispatch jobs spawned by an event (SDK alias of /event/{eventId})
     * @param string $eventId
     * @throws \Logres\Generated\Exception\DispatchJobsByEventAliasDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchJobRead[]|\Logres\Generated\Model\ErrorModel
     */
    public function dispatchJobsByEventAlias(string $eventId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DispatchJobsByEventAlias($eventId));
    }
    /**
     * Dispatch jobs spawned by a specific event
     * @param string $eventId
     * @throws \Logres\Generated\Exception\DispatchJobsByEventDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchJobRead[]|\Logres\Generated\Model\ErrorModel
     */
    public function dispatchJobsByEvent(string $eventId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DispatchJobsByEvent($eventId));
    }
    /**
     * Distinct facet values for dispatch jobs
     * @param array{
     *    "since"?: string, //RFC3339; start of the created_at window the values are read from (default: 24 hours before until/now)
     *    "until"?: string, //RFC3339; end of the window (default: now)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\DispatchJobFilterOptionsDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchJobFilterOptionsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function dispatchJobFilterOptions(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DispatchJobFilterOptions($queryParameters));
    }
    /**
     * List dispatch jobs (raw)
     * @param array{
     *    "status"?: string,
     *    "clientId"?: string,
     *    "dispatchPoolId"?: string,
     *    "subscriptionId"?: string,
     *    "code"?: string,
     *    "since"?: string, //RFC3339 timestamp
     *    "until"?: string, //RFC3339 timestamp
     *    "messageGroup"?: string, //Message group, exact; a trailing * makes it a prefix. A bare exact event group also matches its per-subscription fan-out form (<group>:<subscriptionId>) across subscriptions.
     *    "clientIds"?: string, //CSV of client ids
     *    "statuses"?: string, //CSV of statuses
     *    "applications"?: string, //CSV of application codes
     *    "subdomains"?: string, //CSV of subdomains
     *    "aggregates"?: string, //CSV of aggregates
     *    "codes"?: string, //CSV of codes
     *    "source"?: string, //Free-text source filter
     *    "eventType"?: string, //Exact event type. A job's code is its event type for a job raised by an event (and the caller's own job code for an SDK or function-dispatched job), so this filters the same column as code, by an index that also orders by createdAt. Combines with eventTypes and codes (all must hold).
     *    "eventTypes"?: string, //CSV of event types (at most 10; more is 400 TOO_MANY_EVENT_TYPES)
     *    "subscriptionIds"?: string, //CSV of subscription ids (at most 50; more is 400 TOO_MANY_SUBSCRIPTION_IDS). Combines with subscriptionId.
     *    "subscriptionCode"?: string, //Subscription code, exact; a trailing * makes it a prefix. Resolved to subscription ids first (400 TOO_MANY_MATCHES past 200); a code that matches nothing lists no jobs.
     *    "subscriptionName"?: string, //Subscription name, exact and case-insensitive; a trailing * makes it a prefix. Resolved like subscriptionCode.
     *    "connectionId"?: string, //Jobs delivered through this connection: the jobs of its subscriptions and the jobs that name the connection themselves (function dispatch).
     *    "connectionCode"?: string, //Connection code, exact; a trailing * makes it a prefix. Resolved to connection ids first (400 TOO_MANY_MATCHES past 50); a code that matches nothing lists no jobs.
     *    "limit"?: int,
     *    "offset"?: int,
     *    "size"?: int, //Max rows (default 50, max 1000)
     *    "sort"?: string, //createdAt.asc | createdAt.desc (default)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListDispatchJobsRawDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchJobRead[]|\Logres\Generated\Model\ErrorModel
     */
    public function listDispatchJobsRaw(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListDispatchJobsRaw($queryParameters));
    }
    /**
     * List dispatch jobs raw (SDK alias of /list-raw)
     * @param array{
     *    "status"?: string,
     *    "clientId"?: string,
     *    "dispatchPoolId"?: string,
     *    "subscriptionId"?: string,
     *    "code"?: string,
     *    "since"?: string, //RFC3339 timestamp
     *    "until"?: string, //RFC3339 timestamp
     *    "messageGroup"?: string, //Message group, exact; a trailing * makes it a prefix. A bare exact event group also matches its per-subscription fan-out form (<group>:<subscriptionId>) across subscriptions.
     *    "clientIds"?: string, //CSV of client ids
     *    "statuses"?: string, //CSV of statuses
     *    "applications"?: string, //CSV of application codes
     *    "subdomains"?: string, //CSV of subdomains
     *    "aggregates"?: string, //CSV of aggregates
     *    "codes"?: string, //CSV of codes
     *    "source"?: string, //Free-text source filter
     *    "eventType"?: string, //Exact event type. A job's code is its event type for a job raised by an event (and the caller's own job code for an SDK or function-dispatched job), so this filters the same column as code, by an index that also orders by createdAt. Combines with eventTypes and codes (all must hold).
     *    "eventTypes"?: string, //CSV of event types (at most 10; more is 400 TOO_MANY_EVENT_TYPES)
     *    "subscriptionIds"?: string, //CSV of subscription ids (at most 50; more is 400 TOO_MANY_SUBSCRIPTION_IDS). Combines with subscriptionId.
     *    "subscriptionCode"?: string, //Subscription code, exact; a trailing * makes it a prefix. Resolved to subscription ids first (400 TOO_MANY_MATCHES past 200); a code that matches nothing lists no jobs.
     *    "subscriptionName"?: string, //Subscription name, exact and case-insensitive; a trailing * makes it a prefix. Resolved like subscriptionCode.
     *    "connectionId"?: string, //Jobs delivered through this connection: the jobs of its subscriptions and the jobs that name the connection themselves (function dispatch).
     *    "connectionCode"?: string, //Connection code, exact; a trailing * makes it a prefix. Resolved to connection ids first (400 TOO_MANY_MATCHES past 50); a code that matches nothing lists no jobs.
     *    "limit"?: int,
     *    "offset"?: int,
     *    "size"?: int, //Max rows (default 50, max 1000)
     *    "sort"?: string, //createdAt.asc | createdAt.desc (default)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListDispatchJobsRawAliasDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchJobRead[]|\Logres\Generated\Model\ErrorModel
     */
    public function listDispatchJobsRawAlias(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListDispatchJobsRawAlias($queryParameters));
    }
    /**
     * Reset dispatch jobs to PENDING for re-dispatch
     * @param null|\Logres\Generated\Model\RequeueRequest $requestBody
     * @throws \Logres\Generated\Exception\RequeueDispatchJobsDefaultException
     *
     * @return null|\Logres\Generated\Model\RequeueResponse|\Logres\Generated\Model\ErrorModel
     */
    public function requeueDispatchJobs(?\Logres\Generated\Model\RequeueRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RequeueDispatchJobs($requestBody));
    }
    /**
     * Reset every dispatch job a filter matches to PENDING (confirmed count, capped)
     * @param null|\Logres\Generated\Model\RequeueByFilterRequest $requestBody
     * @throws \Logres\Generated\Exception\RequeueDispatchJobsByFilterDefaultException
     *
     * @return null|\Logres\Generated\Model\RequeueByFilterResponse|\Logres\Generated\Model\ErrorModel
     */
    public function requeueDispatchJobsByFilter(?\Logres\Generated\Model\RequeueByFilterRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RequeueDispatchJobsByFilter($requestBody));
    }
    /**
     * Count the dispatch jobs a filter matches and how many a requeue would reset
     * @param null|\Logres\Generated\Model\RequeueByFilterPreviewRequest $requestBody
     * @throws \Logres\Generated\Exception\PreviewRequeueDispatchJobsByFilterDefaultException
     *
     * @return null|\Logres\Generated\Model\RequeueByFilterPreviewResponse|\Logres\Generated\Model\ErrorModel
     */
    public function previewRequeueDispatchJobsByFilter(?\Logres\Generated\Model\RequeueByFilterPreviewRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PreviewRequeueDispatchJobsByFilter($requestBody));
    }
    /**
     * Get a dispatch job by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetDispatchJobDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchJobResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getDispatchJob(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetDispatchJob($id));
    }
    /**
     * List a dispatch job's attempt history
     * @param string $id
     * @throws \Logres\Generated\Exception\ListDispatchJobAttemptsDefaultException
     *
     * @return null|\Logres\Generated\Model\AttemptDTO[]|\Logres\Generated\Model\ErrorModel
     */
    public function listDispatchJobAttempts(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListDispatchJobAttempts($id));
    }
    /**
     * Cancel a PENDING or FAILED dispatch job
     * @param string $id
     * @throws \Logres\Generated\Exception\CancelDispatchJobDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchJobResponse|\Logres\Generated\Model\ErrorModel
     */
    public function cancelDispatchJob(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CancelDispatchJob($id));
    }
    /**
     * Mark a FAILED dispatch job COMPLETED (delivered out of band)
     * @param string $id
     * @throws \Logres\Generated\Exception\CompleteDispatchJobDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchJobResponse|\Logres\Generated\Model\ErrorModel
     */
    public function completeDispatchJob(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CompleteDispatchJob($id));
    }
    /**
     * Replace the payload of a PENDING or FAILED dispatch job (status and attempts are unchanged)
     * @param string $id
     * @param null|\Logres\Generated\Model\EditPayloadRequest $requestBody
     * @throws \Logres\Generated\Exception\EditDispatchJobPayloadDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchJobResponse|\Logres\Generated\Model\ErrorModel
     */
    public function editDispatchJobPayload(string $id, ?\Logres\Generated\Model\EditPayloadRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EditDispatchJobPayload($id, $requestBody));
    }
    /**
     * Get a dispatch job (raw)
     * @param string $id
     * @throws \Logres\Generated\Exception\GetDispatchJobRawDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchJobResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getDispatchJobRaw(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetDispatchJobRaw($id));
    }
    /**
     * Build the job's delivery (signing account, headers, signature) without sending it
     * @param string $id
     * @throws \Logres\Generated\Exception\SignDispatchJobDefaultException
     *
     * @return null|\Logres\Generated\Model\DeliveryPlan|\Logres\Generated\Model\ErrorModel
     */
    public function signDispatchJob(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SignDispatchJob($id));
    }
    /**
     * List dispatch pools
     * @param array{
     *    "status"?: string, //Filter by status (ACTIVE, SUSPENDED, ARCHIVED)
     *    "clientId"?: string, //Filter by client id
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListDispatchPoolsDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchPoolListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listDispatchPools(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListDispatchPools($queryParameters));
    }
    /**
     * Create a dispatch pool
     * @param null|\Logres\Generated\Model\CreateDispatchPoolRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateDispatchPoolDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createDispatchPool(?\Logres\Generated\Model\CreateDispatchPoolRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateDispatchPool($requestBody));
    }
    /**
     * Delete a dispatch pool
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteDispatchPoolDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteDispatchPool(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteDispatchPool($id));
    }
    /**
     * Get a dispatch pool by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetDispatchPoolDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchPoolResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getDispatchPool(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetDispatchPool($id));
    }
    /**
     * Update a dispatch pool
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateDispatchPoolRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateDispatchPoolDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateDispatchPool(string $id, ?\Logres\Generated\Model\UpdateDispatchPoolRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateDispatchPool($id, $requestBody));
    }
    /**
     * Resume a suspended dispatch pool
     * @param string $id
     * @throws \Logres\Generated\Exception\ActivateDispatchPoolDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function activateDispatchPool(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivateDispatchPool($id));
    }
    /**
     * Archive a dispatch pool
     * @param string $id
     * @throws \Logres\Generated\Exception\ArchiveDispatchPoolDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function archiveDispatchPool(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ArchiveDispatchPool($id));
    }
    /**
     * Suspend dispatch into a pool
     * @param string $id
     * @throws \Logres\Generated\Exception\SuspendDispatchPoolDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function suspendDispatchPool(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SuspendDispatchPool($id));
    }
    /**
     * The router's {processingPools, queues} configuration document
     * @param array{
     *    "If-None-Match"?: string, //An ETag from an earlier answer; 304 when the document is unchanged
     * } $headerParameters
     * @throws \Logres\Generated\Exception\GetRouterConfigDefaultException
     *
     * @return null|\Logres\Generated\Model\RouterConfig|\Logres\Generated\Model\ErrorModel
     */
    public function getRouterConfig(array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetRouterConfig($headerParameters));
    }
    /**
     * List documentation: the platform's published pages plus each application's synced pages
     * @throws \Logres\Generated\Exception\ListDocsDefaultException
     *
     * @return null|\Logres\Generated\Model\DocListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listDocs()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListDocs());
    }
    /**
     * Fetch one application-synced page as Markdown
     * @param string $appCode
     * @param string $slug
     * @throws \Logres\Generated\Exception\GetApplicationDocDefaultException
     *
     * @return null|\Logres\Generated\Model\DocResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getApplicationDoc(string $appCode, string $slug)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetApplicationDoc($appCode, $slug));
    }
    /**
     * Fetch one published platform page as Markdown
     * @param string $slug
     * @throws \Logres\Generated\Exception\GetPlatformDocDefaultException
     *
     * @return null|\Logres\Generated\Model\DocResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getPlatformDoc(string $slug)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetPlatformDoc($slug));
    }
    /**
     * List email-domain mappings
     * @throws \Logres\Generated\Exception\ListEmailDomainMappingsDefaultException
     *
     * @return null|\Logres\Generated\Model\MappingListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listEmailDomainMappings()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListEmailDomainMappings());
    }
    /**
     * Create an email-domain mapping
     * @param null|\Logres\Generated\Model\CreateMappingRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateEmailDomainMappingDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createEmailDomainMapping(?\Logres\Generated\Model\CreateMappingRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateEmailDomainMapping($requestBody));
    }
    /**
     * Resolve an email domain to its mapping (path param)
     * @param string $domain Email domain to look up (e.g. example.com)
     * @throws \Logres\Generated\Exception\GetEmailDomainMappingByDomainDefaultException
     *
     * @return null|\Logres\Generated\Model\MappingResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getEmailDomainMappingByDomain(string $domain)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetEmailDomainMappingByDomain($domain));
    }
    /**
     * Resolve an email domain to its mapping
     * @param array{
     *    "domain"?: string, //Email domain to look up (e.g. example.com)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\LookupEmailDomainMappingDefaultException
     *
     * @return null|\stdClass|\Logres\Generated\Model\ErrorModel
     */
    public function lookupEmailDomainMapping(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\LookupEmailDomainMapping($queryParameters));
    }
    /**
     * Delete an email-domain mapping
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteEmailDomainMappingDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteEmailDomainMapping(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteEmailDomainMapping($id));
    }
    /**
     * Get an email-domain mapping by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetEmailDomainMappingDefaultException
     *
     * @return null|\Logres\Generated\Model\MappingResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getEmailDomainMapping(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetEmailDomainMapping($id));
    }
    /**
     * Update an email-domain mapping
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateMappingRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateEmailDomainMappingDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateEmailDomainMapping(string $id, ?\Logres\Generated\Model\UpdateMappingRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateEmailDomainMapping($id, $requestBody));
    }
    /**
     * Re-point an email domain to a different identity provider
     * @param string $id
     * @param null|\Logres\Generated\Model\MoveProviderRequest $requestBody
     * @throws \Logres\Generated\Exception\MoveEmailDomainMappingProviderDefaultException
     *
     * @return null|\Logres\Generated\Model\MoveProviderResponse|\Logres\Generated\Model\ErrorModel
     */
    public function moveEmailDomainMappingProvider(string $id, ?\Logres\Generated\Model\MoveProviderRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\MoveEmailDomainMappingProvider($id, $requestBody));
    }
    /**
     * List event types
     * @param array{
     *    "application"?: string, //Filter by application code
     *    "clientId"?: string, //Filter by client id
     *    "status"?: string, //Filter by status (CURRENT, ARCHIVED)
     *    "subdomain"?: string, //Filter by subdomain
     *    "aggregate"?: string, //Filter by aggregate
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListEventTypesDefaultException
     *
     * @return null|\Logres\Generated\Model\EventTypeListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listEventTypes(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListEventTypes($queryParameters));
    }
    /**
     * Create an event type
     * @param null|\Logres\Generated\Model\CreateEventTypeRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateEventTypeDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createEventType(?\Logres\Generated\Model\CreateEventTypeRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateEventType($requestBody));
    }
    /**
     * Get an event type by code
     * @param string $code Event type code (e.g. platform:iam:user:created)
     * @throws \Logres\Generated\Exception\GetEventTypeByCodeDefaultException
     *
     * @return null|\Logres\Generated\Model\EventTypeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getEventTypeByCode(string $code)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetEventTypeByCode($code));
    }
    /**
     * Archive an event type
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteEventTypeDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteEventType(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteEventType($id));
    }
    /**
     * Get an event type by id
     * @param string $id Event type id (TSID)
     * @throws \Logres\Generated\Exception\GetEventTypeDefaultException
     *
     * @return null|\Logres\Generated\Model\EventTypeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getEventType(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetEventType($id));
    }
    /**
     * Update an event type
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateEventTypeRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateEventTypeDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateEventType(string $id, ?\Logres\Generated\Model\UpdateEventTypeRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateEventType($id, $requestBody));
    }
    /**
     * Add a schema version to an event type (Go-historical alias)
     * @param string $id
     * @param null|\Logres\Generated\Model\AddSchemaRequest $requestBody
     * @throws \Logres\Generated\Exception\AddEventTypeSchemaDefaultException
     *
     * @return null|\Logres\Generated\Model\EventTypeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function addEventTypeSchema(string $id, ?\Logres\Generated\Model\AddSchemaRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AddEventTypeSchema($id, $requestBody));
    }
    /**
     * Add a schema version to an event type
     * @param string $id
     * @param null|\Logres\Generated\Model\AddSchemaRequest $requestBody
     * @throws \Logres\Generated\Exception\AddEventTypeVersionDefaultException
     *
     * @return null|\Logres\Generated\Model\EventTypeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function addEventTypeVersion(string $id, ?\Logres\Generated\Model\AddSchemaRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AddEventTypeVersion($id, $requestBody));
    }
    /**
     * List events with filters
     * @param array{
     *    "type"?: string,
     *    "source"?: string,
     *    "subject"?: string,
     *    "clientId"?: string,
     *    "principalId"?: string,
     *    "correlationId"?: string,
     *    "messageGroup"?: string, //Message group, exact; a trailing * makes it a prefix
     *    "since"?: string, //RFC3339 timestamp
     *    "until"?: string, //RFC3339 timestamp
     *    "limit"?: int,
     *    "offset"?: int,
     *    "size"?: int, //Max rows (default 50, max 1000)
     *    "clientIds"?: string, //CSV of client ids
     *    "applications"?: string, //CSV of application codes
     *    "subdomains"?: string, //CSV of subdomains
     *    "aggregates"?: string, //CSV of aggregates
     *    "types"?: string, //CSV of event types
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListEventsDefaultException
     *
     * @return null|\Logres\Generated\Model\EventRead[]|\Logres\Generated\Model\ErrorModel
     */
    public function listEvents(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListEvents($queryParameters));
    }
    /**
     * Create a single event (SDK)
     * @param null|\Logres\Generated\Model\CreateEventRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateEventDefaultException
     *
     * @return null|\Logres\Generated\Model\CreateEventResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createEvent(?\Logres\Generated\Model\CreateEventRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateEvent($requestBody));
    }
    /**
     * Ingest a batch of events (SDK)
     * @param null|\Logres\Generated\Model\BatchRequest $requestBody
     * @throws \Logres\Generated\Exception\BatchIngestEventsDefaultException
     *
     * @return null|\Logres\Generated\Model\BatchResponse|\Logres\Generated\Model\ErrorModel
     */
    public function batchIngestEvents(?\Logres\Generated\Model\BatchRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\BatchIngestEvents($requestBody));
    }
    /**
     * Distinct event types/sources/clients for filter UI
     * @throws \Logres\Generated\Exception\EventFilterOptionsDefaultException
     *
     * @return null|\Logres\Generated\Model\EventFilterOptionsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function eventFilterOptions()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EventFilterOptions());
    }
    /**
     * List events with raw JSONB rows
     * @param array{
     *    "type"?: string,
     *    "source"?: string,
     *    "subject"?: string,
     *    "clientId"?: string,
     *    "principalId"?: string,
     *    "correlationId"?: string,
     *    "messageGroup"?: string, //Message group, exact; a trailing * makes it a prefix
     *    "since"?: string, //RFC3339 timestamp
     *    "until"?: string, //RFC3339 timestamp
     *    "limit"?: int,
     *    "offset"?: int,
     *    "size"?: int, //Max rows (default 50, max 1000)
     *    "clientIds"?: string, //CSV of client ids
     *    "applications"?: string, //CSV of application codes
     *    "subdomains"?: string, //CSV of subdomains
     *    "aggregates"?: string, //CSV of aggregates
     *    "types"?: string, //CSV of event types
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListEventsRawDefaultException
     *
     * @return null|\Logres\Generated\Model\EventRead[]|\Logres\Generated\Model\ErrorModel
     */
    public function listEventsRaw(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListEventsRaw($queryParameters));
    }
    /**
     * List events raw (SDK alias of /list-raw)
     * @param array{
     *    "type"?: string,
     *    "source"?: string,
     *    "subject"?: string,
     *    "clientId"?: string,
     *    "principalId"?: string,
     *    "correlationId"?: string,
     *    "messageGroup"?: string, //Message group, exact; a trailing * makes it a prefix
     *    "since"?: string, //RFC3339 timestamp
     *    "until"?: string, //RFC3339 timestamp
     *    "limit"?: int,
     *    "offset"?: int,
     *    "size"?: int, //Max rows (default 50, max 1000)
     *    "clientIds"?: string, //CSV of client ids
     *    "applications"?: string, //CSV of application codes
     *    "subdomains"?: string, //CSV of subdomains
     *    "aggregates"?: string, //CSV of aggregates
     *    "types"?: string, //CSV of event types
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListEventsRawAliasDefaultException
     *
     * @return null|\Logres\Generated\Model\EventRead[]|\Logres\Generated\Model\ErrorModel
     */
    public function listEventsRawAlias(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListEventsRawAlias($queryParameters));
    }
    /**
     * Get an event by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetEventDefaultException
     *
     * @return null|\Logres\Generated\Model\EventResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getEvent(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetEvent($id));
    }
    /**
     * List feature flags across all applications
     * @param array{
     *    "applicationCode"?: string, //Filter by application code
     *    "lifecycle"?: string, //Filter by lifecycle (RELEASE, EXPERIMENT, KILL_SWITCH, PERMANENT)
     *    "inCode"?: string, //Filter by in-code status (true or false)
     *    "pastReview"?: bool, //When true, return only flags past their reviewAfter date
     *    "killed"?: string, //Filter by kill switch state (true or false)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListFeatureFlagsDefaultException
     *
     * @return null|\Logres\Generated\Model\FlagListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listFeatureFlags(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFeatureFlags($queryParameters));
    }
    /**
     * List a client's enrolled field devices
     * @param array{
     *    "clientId"?: string, //Tenant client whose devices to list: a clt_ id or the client's identifier
     *    "status"?: string,
     *    "mode"?: string,
     *    "page"?: int, //0-based page index (default 0)
     *    "pageSize"?: int, //Page size (default 100, max 1000)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListFieldDevicesDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldDeviceListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listFieldDevices(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFieldDevices($queryParameters));
    }
    /**
     * Create a single-use device enrolment code
     * @param null|\Logres\Generated\Model\CreateEnrolmentCodeRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateFieldEnrolmentCodeDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldEnrolmentCodeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createFieldEnrolmentCode(?\Logres\Generated\Model\CreateEnrolmentCodeRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateFieldEnrolmentCode($requestBody));
    }
    /**
     * Get a field device with its active session count
     * @param string $id
     * @throws \Logres\Generated\Exception\GetFieldDeviceDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldDeviceResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getFieldDevice(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFieldDevice($id));
    }
    /**
     * Reactivate a suspended field device
     * @param string $id
     * @throws \Logres\Generated\Exception\ActivateFieldDeviceDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function activateFieldDevice(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivateFieldDevice($id));
    }
    /**
     * Permanently revoke a field device and its sessions
     * @param string $id
     * @throws \Logres\Generated\Exception\RevokeFieldDeviceDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function revokeFieldDevice(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokeFieldDevice($id));
    }
    /**
     * Suspend a field device and revoke its sessions
     * @param string $id
     * @throws \Logres\Generated\Exception\SuspendFieldDeviceDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function suspendFieldDevice(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SuspendFieldDevice($id));
    }
    /**
     * Get a client's effective field policy
     * @param string $clientId A clt_ id or the client's identifier
     * @throws \Logres\Generated\Exception\GetFieldPolicyDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldPolicyResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getFieldPolicy(string $clientId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFieldPolicy($clientId));
    }
    /**
     * Set a client's field policy
     * @param string $clientId A clt_ id or the client's identifier
     * @param null|\Logres\Generated\Model\PutFieldPolicyRequest $requestBody
     * @throws \Logres\Generated\Exception\PutFieldPolicyDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldPolicyResponse|\Logres\Generated\Model\ErrorModel
     */
    public function putFieldPolicy(string $clientId, ?\Logres\Generated\Model\PutFieldPolicyRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutFieldPolicy($clientId, $requestBody));
    }
    /**
     * The applications' overrides of a client's field policy (an application sees only its own)
     * @param string $clientId A clt_ id or the client's identifier
     * @throws \Logres\Generated\Exception\ListFieldPolicyOverridesDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldPolicyOverrideListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listFieldPolicyOverrides(string $clientId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFieldPolicyOverrides($clientId));
    }
    /**
     * Clear an application's override of a client's field policy (every member follows the client)
     * @param string $clientId A clt_ id or the client's identifier
     * @param string $appCode The application's code
     * @throws \Logres\Generated\Exception\DeleteFieldPolicyOverrideDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldPolicyApplicationResponse|\Logres\Generated\Model\ErrorModel
     */
    public function deleteFieldPolicyOverride(string $clientId, string $appCode)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFieldPolicyOverride($clientId, $appCode));
    }
    /**
     * An application's view of a client's field policy: each overridable member's effective value, source, lock and override
     * @param string $clientId A clt_ id or the client's identifier
     * @param string $appCode The application's code
     * @throws \Logres\Generated\Exception\GetFieldPolicyOverrideDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldPolicyApplicationResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getFieldPolicyOverride(string $clientId, string $appCode)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFieldPolicyOverride($clientId, $appCode));
    }
    /**
     * Set or clear members of an application's override of a client's field policy
     * @param string $clientId A clt_ id or the client's identifier
     * @param string $appCode The application's code
     * @param null|\Logres\Generated\Model\PatchFieldPolicyOverrideRequest $requestBody
     * @throws \Logres\Generated\Exception\PatchFieldPolicyOverrideDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldPolicyApplicationResponse|\Logres\Generated\Model\ErrorModel
     */
    public function patchFieldPolicyOverride(string $clientId, string $appCode, ?\Logres\Generated\Model\PatchFieldPolicyOverrideRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PatchFieldPolicyOverride($clientId, $appCode, $requestBody));
    }
    /**
     * Disable shared field worker accounts for one application of a client and revoke their active sessions (platform administrators only)
     * @param string $clientId A clt_ id or the client's identifier
     * @param string $appCode The application's code
     * @throws \Logres\Generated\Exception\DisableFieldSharedWorkersDefaultException
     *
     * @return null|\Logres\Generated\Model\DisableFieldSharedWorkersResponse|\Logres\Generated\Model\ErrorModel
     */
    public function disableFieldSharedWorkers(string $clientId, string $appCode)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableFieldSharedWorkers($clientId, $appCode));
    }
    /**
     * Enable shared (non-individual) field worker accounts for one application of a client (platform administrators only; requires Decision Register reference and acknowledgement)
     * @param string $clientId A clt_ id or the client's identifier
     * @param string $appCode The application's code
     * @param null|\Logres\Generated\Model\EnableFieldSharedWorkersRequest $requestBody
     * @throws \Logres\Generated\Exception\EnableFieldSharedWorkersDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldSharedWorkerAppResponse|\Logres\Generated\Model\ErrorModel
     */
    public function enableFieldSharedWorkers(string $clientId, string $appCode, ?\Logres\Generated\Model\EnableFieldSharedWorkersRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableFieldSharedWorkers($clientId, $appCode, $requestBody));
    }
    /**
     * Set the members of a client's field policy its applications may not override (platform administrators only)
     * @param string $clientId A clt_ id or the client's identifier
     * @param null|\Logres\Generated\Model\PutFieldPolicyLocksRequest $requestBody
     * @throws \Logres\Generated\Exception\PutFieldPolicyLocksDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldPolicyResponse|\Logres\Generated\Model\ErrorModel
     */
    public function putFieldPolicyLocks(string $clientId, ?\Logres\Generated\Model\PutFieldPolicyLocksRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutFieldPolicyLocks($clientId, $requestBody));
    }
    /**
     * Delete every field-worker photo of a client
     *
     * Removes every stored photo of the client's field workers in one transaction, whatever the client's photos setting says (switching photos off only hides them). Answers how many were removed; a repeat removes none. Needs platform:iam:field-worker:manage for the client; an application-confined account is refused (403 APPLICATION_FORBIDDEN): it removes its own workers' photos one at a time.
     * @param string $clientId A clt_ id or the client's identifier
     * @throws \Logres\Generated\Exception\DeleteClientFieldWorkerPhotosDefaultException
     *
     * @return null|\Logres\Generated\Model\DeleteClientPhotosResponse|\Logres\Generated\Model\ErrorModel
     */
    public function deleteClientFieldWorkerPhotos(string $clientId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteClientFieldWorkerPhotos($clientId));
    }
    /**
     * List applications where shared field worker accounts are enabled for a client
     * @param string $clientId A clt_ id or the client's identifier
     * @throws \Logres\Generated\Exception\ListFieldSharedWorkerAppsDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldSharedWorkerAppsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listFieldSharedWorkerApps(string $clientId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFieldSharedWorkerApps($clientId));
    }
    /**
     * Online check that a field access token is still usable
     * @param null|\Logres\Generated\Model\FieldTokenIntrospectRequest $requestBody
     * @throws \Logres\Generated\Exception\IntrospectFieldTokenDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldTokenIntrospectResponse|\Logres\Generated\Model\ErrorModel
     */
    public function introspectFieldToken(?\Logres\Generated\Model\FieldTokenIntrospectRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IntrospectFieldToken($requestBody));
    }
    /**
     * Search a client's field workers
     * @param array{
     *    "clientId"?: string, //Tenant client whose workers to list: a clt_ id or the client's identifier
     *    "q"?: string, //Case-insensitive prefix matched against name and worker code
     *    "appCode"?: string, //Only workers granted this application
     *    "status"?: string, //Only workers in this state
     *    "isTest"?: string, //Only test identities (true) or only real workers (false)
     *    "isShared"?: string, //Only shared device accounts (true) or only individual workers (false)
     *    "linkedPrincipalId"?: string, //Only the worker linked to this platform user
     *    "page"?: int, //0-based page index (default 0)
     *    "pageSize"?: int, //Page size (default 100, max 1000)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListFieldWorkersDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldWorkerListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listFieldWorkers(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFieldWorkers($queryParameters));
    }
    /**
     * Ensure a field worker exists for (client, workerCode) and grant applications; without a workerCode the platform generates one
     * @param null|\Logres\Generated\Model\EnsureFieldWorkerRequest $requestBody
     * @throws \Logres\Generated\Exception\EnsureFieldWorkerDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldWorkerResponse|\Logres\Generated\Model\ErrorModel
     */
    public function ensureFieldWorker(?\Logres\Generated\Model\EnsureFieldWorkerRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnsureFieldWorker($requestBody));
    }
    /**
     * Issue badges for up to 200 field workers at once (for printing a sheet); all or nothing
     * @param null|\Logres\Generated\Model\BulkIssueFieldBadgesRequest $requestBody
     * @throws \Logres\Generated\Exception\IssueFieldWorkerBadgesDefaultException
     *
     * @return null|\Logres\Generated\Model\BulkIssueFieldBadgesResponse|\Logres\Generated\Model\ErrorModel
     */
    public function issueFieldWorkerBadges(?\Logres\Generated\Model\BulkIssueFieldBadgesRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IssueFieldWorkerBadges($requestBody));
    }
    /**
     * Delete a field worker (revokes their sessions first)
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteFieldWorkerDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function deleteFieldWorker(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFieldWorker($id));
    }
    /**
     * Get a field worker
     * @param string $id
     * @throws \Logres\Generated\Exception\GetFieldWorkerDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldWorkerResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getFieldWorker(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFieldWorker($id));
    }
    /**
     * Update a field worker's name, email and phone
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateFieldWorkerRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateFieldWorkerDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldWorkerResponse|\Logres\Generated\Model\ErrorModel
     */
    public function updateFieldWorker(string $id, ?\Logres\Generated\Model\UpdateFieldWorkerRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateFieldWorker($id, $requestBody));
    }
    /**
     * Reactivate a suspended field worker
     * @param string $id
     * @throws \Logres\Generated\Exception\ActivateFieldWorkerDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function activateFieldWorker(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivateFieldWorker($id));
    }
    /**
     * Grant a field worker access to an application
     * @param string $id
     * @param null|\Logres\Generated\Model\GrantFieldWorkerAppRequest $requestBody
     * @throws \Logres\Generated\Exception\GrantFieldWorkerAppDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function grantFieldWorkerApp(string $id, ?\Logres\Generated\Model\GrantFieldWorkerAppRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GrantFieldWorkerApp($id, $requestBody));
    }
    /**
     * Revoke a field worker's access to an application (and that application's sessions)
     * @param string $id
     * @param string $appCode
     * @throws \Logres\Generated\Exception\RevokeFieldWorkerAppDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function revokeFieldWorkerApp(string $id, string $appCode)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokeFieldWorkerApp($id, $appCode));
    }
    /**
     * A field worker's badges, newest first (never the token)
     * @param string $id
     * @throws \Logres\Generated\Exception\ListFieldWorkerBadgesDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldBadgeListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listFieldWorkerBadges(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFieldWorkerBadges($id));
    }
    /**
     * Issue a printed QR badge for a field worker (the token is shown once; earlier active badges are revoked)
     * @param string $id
     * @param null|\Logres\Generated\Model\IssueFieldBadgeRequest $requestBody
     * @throws \Logres\Generated\Exception\IssueFieldWorkerBadgeDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldBadgeIssuedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function issueFieldWorkerBadge(string $id, ?\Logres\Generated\Model\IssueFieldBadgeRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IssueFieldWorkerBadge($id, $requestBody));
    }
    /**
     * Revoke a field worker's badge
     * @param string $id
     * @param string $badgeId
     * @throws \Logres\Generated\Exception\RevokeFieldWorkerBadgeDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldBadgeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function revokeFieldWorkerBadge(string $id, string $badgeId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokeFieldWorkerBadge($id, $badgeId));
    }
    /**
     * Remove a field worker's platform user link
     * @param string $id
     * @throws \Logres\Generated\Exception\UnlinkFieldWorkerDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldWorkerResponse|\Logres\Generated\Model\ErrorModel
     */
    public function unlinkFieldWorker(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UnlinkFieldWorker($id));
    }
    /**
     * Link a field worker to a platform user (audit correlation only; grants nothing)
     * @param string $id
     * @param null|\Logres\Generated\Model\LinkFieldWorkerRequest $requestBody
     * @throws \Logres\Generated\Exception\LinkFieldWorkerDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldWorkerResponse|\Logres\Generated\Model\ErrorModel
     */
    public function linkFieldWorker(string $id, ?\Logres\Generated\Model\LinkFieldWorkerRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\LinkFieldWorker($id, $requestBody));
    }
    /**
     * Remove a field worker's photo
     *
     * Answers the worker; removing a photo that is not there is not an error.
     * @param string $id
     * @throws \Logres\Generated\Exception\RemoveFieldWorkerPhotoDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldWorkerResponse|\Logres\Generated\Model\ErrorModel
     */
    public function removeFieldWorkerPhoto(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RemoveFieldWorkerPhoto($id));
    }
    /**
     * A field worker's photo (the image)
     *
     * image/jpeg; size=thumb (128 px, the default) or full (512 px). ETag is "<version>-<size>", Cache-Control is private, no-cache, so a removal or a lost permission takes effect at once; send If-None-Match for a 304.
     * @param string $id
     * @param array{
     *    "size"?: string, //thumb (128 px) or full (512 px)
     * } $queryParameters
     * @param array{
     *    "If-None-Match"?: string, //An ETag from an earlier answer; 304 when the photo is unchanged
     * } $headerParameters
     *
     * @return null|string
     */
    public function getFieldWorkerPhoto(string $id, array $queryParameters = [], array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFieldWorkerPhoto($id, $queryParameters, $headerParameters));
    }
    /**
     * Set or replace a field worker's photo
     *
     * The body is the image itself (JPEG, PNG or WebP; at most FC_FIELD_PHOTO_MAX_BYTES, 10 MiB by default). The platform checks the bytes are an image of that type, applies the orientation, scales it down to a full (512 px) and a thumbnail (128 px) JPEG, and keeps only those: every other byte of the upload, metadata included, is dropped. Answers the worker. 409 PHOTOS_DISABLED_FOR_CLIENT when the client has photos off; 404 PHOTOS_DISABLED when the platform has.
     * @param string $id
     * @param null|string|resource|\Psr\Http\Message\StreamInterface $requestBody
     * @param string|null $contentType Content-Type of the request body application/octet-stream|image/jpeg|image/png|image/webp, null for the first one the body matches
     * @throws \Logres\Generated\Exception\SetFieldWorkerPhotoDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldWorkerResponse|\Logres\Generated\Model\ErrorModel
     */
    public function setFieldWorkerPhoto(string $id, $requestBody = null, ?string $contentType = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetFieldWorkerPhoto($id, $requestBody, $contentType));
    }
    /**
     * Reset a field worker's PIN (a temporary PIN is returned once when none is supplied)
     * @param string $id
     * @param null|\Logres\Generated\Model\ResetFieldWorkerPinRequest $requestBody
     * @throws \Logres\Generated\Exception\ResetFieldWorkerPinDefaultException
     *
     * @return null|\Logres\Generated\Model\ResetFieldWorkerPinResponse|\Logres\Generated\Model\ErrorModel
     */
    public function resetFieldWorkerPin(string $id, ?\Logres\Generated\Model\ResetFieldWorkerPinRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ResetFieldWorkerPin($id, $requestBody));
    }
    /**
     * Create a single-use code that signs the worker in to an application on any device (impersonation)
     * @param string $id
     * @param null|\Logres\Generated\Model\CreateFieldSignInCodeRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateFieldWorkerSignInCodeDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldSignInCodeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createFieldWorkerSignInCode(string $id, ?\Logres\Generated\Model\CreateFieldSignInCodeRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateFieldWorkerSignInCode($id, $requestBody));
    }
    /**
     * A field worker's sign-in attempts, newest first
     * @param string $id
     * @param array{
     *    "page"?: int, //0-based page index (default 0)
     *    "pageSize"?: int, //Page size (default 100, max 1000)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListFieldWorkerSignInsDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldWorkerSignInListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listFieldWorkerSignIns(string $id, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFieldWorkerSignIns($id, $queryParameters));
    }
    /**
     * Suspend a field worker and revoke their sessions
     * @param string $id
     * @throws \Logres\Generated\Exception\SuspendFieldWorkerDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function suspendFieldWorker(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SuspendFieldWorker($id));
    }
    /**
     * Clear a field worker's soft and hard locks
     * @param string $id
     * @throws \Logres\Generated\Exception\UnlockFieldWorkerDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function unlockFieldWorker(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UnlockFieldWorker($id));
    }
    /**
     * A field worker's unlock keys (biometric sign-in on a personal device), newest first, live and revoked
     * @param string $id
     * @throws \Logres\Generated\Exception\ListFieldWorkerUnlockKeysDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldUnlockKeyListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listFieldWorkerUnlockKeys(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFieldWorkerUnlockKeys($id));
    }
    /**
     * Revoke a field worker's unlock key and end the sessions it signed in (on a revoked key, end the sessions it left)
     * @param string $id
     * @param string $unlockKeyId
     * @throws \Logres\Generated\Exception\RevokeFieldWorkerUnlockKeyDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldUnlockKeyResponse|\Logres\Generated\Model\ErrorModel
     */
    public function revokeFieldWorkerUnlockKey(string $id, string $unlockKeyId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokeFieldWorkerUnlockKey($id, $unlockKeyId));
    }
    /**
     * List claimed hostname zones
     * @param array{
     *    "clientId"?: string, //Filter by owning client id
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListFunctionDomainsDefaultException
     *
     * @return null|\Logres\Generated\Model\DomainResponse[]|\Logres\Generated\Model\ErrorModel
     */
    public function listFunctionDomains(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFunctionDomains($queryParameters));
    }
    /**
     * Claim a hostname zone for a client (or the platform)
     * @param null|\Logres\Generated\Model\CreateDomainRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateFunctionDomainDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createFunctionDomain(?\Logres\Generated\Model\CreateDomainRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateFunctionDomain($requestBody));
    }
    /**
     * Release a claimed zone
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteFunctionDomainDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteFunctionDomain(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFunctionDomain($id));
    }
    /**
     * List functions
     * @param array{
     *    "applicationId"?: string, //Filter by owning application id
     *    "clientId"?: string, //Filter by client id
     *    "addressPrefix"?: string, //Filter by address prefix (e.g. an application code)
     *    "page"?: int,
     *    "size"?: int,
     *    "limit"?: int,
     *    "pageSize"?: int,
     *    "page_size"?: int,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListFunctionsDefaultException
     *
     * @return null|\Logres\Generated\Model\OffsetPageFunctionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listFunctions(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFunctions($queryParameters));
    }
    /**
     * Create a function
     * @param null|\Logres\Generated\Model\CreateFunctionRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateFunctionDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createFunction(?\Logres\Generated\Model\CreateFunctionRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateFunction($requestBody));
    }
    /**
     * Delete a function
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteFunctionDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteFunction(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFunction($id));
    }
    /**
     * Get a function by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetFunctionDefaultException
     *
     * @return null|\Logres\Generated\Model\FunctionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getFunction(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFunction($id));
    }
    /**
     * Update a function's settings
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateFunctionRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateFunctionDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateFunction(string $id, ?\Logres\Generated\Model\UpdateFunctionRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateFunction($id, $requestBody));
    }
    /**
     * List a function's aliases
     * @param string $id
     * @throws \Logres\Generated\Exception\ListFunctionAliasesDefaultException
     *
     * @return null|\Logres\Generated\Model\AliasResponse[]|\Logres\Generated\Model\ErrorModel
     */
    public function listFunctionAliases(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFunctionAliases($id));
    }
    /**
     * Remove an alias
     * @param string $id
     * @param string $name
     * @throws \Logres\Generated\Exception\DeleteFunctionAliasDefaultException
     *
     * @return null|\Logres\Generated\Model\WiringResponse|\Logres\Generated\Model\ErrorModel
     */
    public function deleteFunctionAlias(string $id, string $name)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFunctionAlias($id, $name));
    }
    /**
     * Point an alias at a version
     * @param string $id
     * @param string $name
     * @param null|\Logres\Generated\Model\PutAliasRequest $requestBody
     * @throws \Logres\Generated\Exception\PutFunctionAliasDefaultException
     *
     * @return null|\Logres\Generated\Model\PutAliasResponse|\Logres\Generated\Model\ErrorModel
     */
    public function putFunctionAlias(string $id, string $name, ?\Logres\Generated\Model\PutAliasRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutFunctionAlias($id, $name, $requestBody));
    }
    /**
     * Upload a function artifact by its sha256 digest
     * @param string $id
     * @param string $digest Lowercase hex sha256 of the artifact (64 characters)
     * @param null|string|resource|\Psr\Http\Message\StreamInterface $requestBody
     * @throws \Logres\Generated\Exception\PutFunctionArtifactDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function putFunctionArtifact(string $id, string $digest, $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutFunctionArtifact($id, $digest, $requestBody));
    }
    /**
     * Remove a config value
     * @param string $id
     * @param string $key
     * @throws \Logres\Generated\Exception\DeleteFunctionConfigDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteFunctionConfig(string $id, string $key)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFunctionConfig($id, $key));
    }
    /**
     * Set a config value
     * @param string $id
     * @param string $key
     * @param null|\Logres\Generated\Model\PutSettingRequest $requestBody
     * @throws \Logres\Generated\Exception\PutFunctionConfigDefaultException
     *
     * @return null|\Logres\Generated\Model\SettingResponse|\Logres\Generated\Model\ErrorModel
     */
    public function putFunctionConfig(string $id, string $key, ?\Logres\Generated\Model\PutSettingRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutFunctionConfig($id, $key, $requestBody));
    }
    /**
     * Remove a database DSN
     * @param string $id
     * @param string $name
     * @throws \Logres\Generated\Exception\DeleteFunctionDBDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteFunctionDB(string $id, string $name)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFunctionDB($id, $name));
    }
    /**
     * Set a database DSN
     * @param string $id
     * @param string $name
     * @param null|\Logres\Generated\Model\PutSettingRequest $requestBody
     * @throws \Logres\Generated\Exception\PutFunctionDBDefaultException
     *
     * @return null|\Logres\Generated\Model\SettingResponse|\Logres\Generated\Model\ErrorModel
     */
    public function putFunctionDB(string $id, string $name, ?\Logres\Generated\Model\PutSettingRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutFunctionDB($id, $name, $requestBody));
    }
    /**
     * List a function's public routes
     * @param string $id
     * @throws \Logres\Generated\Exception\ListFunctionRoutesDefaultException
     *
     * @return null|\Logres\Generated\Model\RouteResponse[]|\Logres\Generated\Model\ErrorModel
     */
    public function listFunctionRoutes(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFunctionRoutes($id));
    }
    /**
     * Create or update a public route
     * @param string $id
     * @param null|\Logres\Generated\Model\PutRouteRequest $requestBody
     * @throws \Logres\Generated\Exception\PutFunctionRouteDefaultException
     *
     * @return null|\Logres\Generated\Model\RouteResponse|\Logres\Generated\Model\ErrorModel
     */
    public function putFunctionRoute(string $id, ?\Logres\Generated\Model\PutRouteRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutFunctionRoute($id, $requestBody));
    }
    /**
     * Remove a public route
     * @param string $id
     * @param string $routeId
     * @throws \Logres\Generated\Exception\DeleteFunctionRouteDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteFunctionRoute(string $id, string $routeId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFunctionRoute($id, $routeId));
    }
    /**
     * Remove a secret value
     * @param string $id
     * @param string $key
     * @throws \Logres\Generated\Exception\DeleteFunctionSecretDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteFunctionSecret(string $id, string $key)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFunctionSecret($id, $key));
    }
    /**
     * Set a secret value
     * @param string $id
     * @param string $key
     * @param null|\Logres\Generated\Model\PutSettingRequest $requestBody
     * @throws \Logres\Generated\Exception\PutFunctionSecretDefaultException
     *
     * @return null|\Logres\Generated\Model\SettingResponse|\Logres\Generated\Model\ErrorModel
     */
    public function putFunctionSecret(string $id, string $key, ?\Logres\Generated\Model\PutSettingRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutFunctionSecret($id, $key, $requestBody));
    }
    /**
     * List a function's settings keys
     * @param string $id
     * @throws \Logres\Generated\Exception\ListFunctionSettingsDefaultException
     *
     * @return null|\Logres\Generated\Model\SettingResponse[]|\Logres\Generated\Model\ErrorModel
     */
    public function listFunctionSettings(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFunctionSettings($id));
    }
    /**
     * List a function's trace contexts and their windows
     * @param string $id
     * @throws \Logres\Generated\Exception\ListFunctionTraceContextsDefaultException
     *
     * @return null|\Logres\Generated\Model\TraceContextsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listFunctionTraceContexts(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFunctionTraceContexts($id));
    }
    /**
     * Read a function's trace records, newest first
     * @param string $id
     * @param array{
     *    "context"?: string, //Only this context
     *    "kind"?: string, //Only this record kind
     *    "level"?: string, //Only this level (debug, info, warn, error)
     *    "reference"?: string, //The author's business key, exact match
     *    "correlationId"?: string, //The request's X-Correlation-Id, exact match
     *    "invocationId"?: string, //One invocation's records
     *    "version"?: int, //Only this function version
     *    "since"?: string, //Oldest record time: RFC 3339 or unix milliseconds
     *    "until"?: string, //Newest record time: RFC 3339 or unix milliseconds
     *    "limit"?: int, //Page size, default 100, max 500
     *    "cursor"?: string, //nextCursor of the previous page
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListFunctionTraceLogDefaultException
     *
     * @return null|\Logres\Generated\Model\TraceLogResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listFunctionTraceLog(string $id, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFunctionTraceLog($id, $queryParameters));
    }
    /**
     * Switch a trace context off
     * @param string $id
     * @param string $context
     * @throws \Logres\Generated\Exception\DisableFunctionTraceContextDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function disableFunctionTraceContext(string $id, string $context)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableFunctionTraceContext($id, $context));
    }
    /**
     * Switch a trace context on for a bounded time
     * @param string $id
     * @param string $context
     * @param null|\Logres\Generated\Model\EnableTraceRequest $requestBody
     * @throws \Logres\Generated\Exception\EnableFunctionTraceContextDefaultException
     *
     * @return null|\Logres\Generated\Model\TraceContextResponse|\Logres\Generated\Model\ErrorModel
     */
    public function enableFunctionTraceContext(string $id, string $context, ?\Logres\Generated\Model\EnableTraceRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableFunctionTraceContext($id, $context, $requestBody));
    }
    /**
     * List a function's versions
     * @param string $id
     * @throws \Logres\Generated\Exception\ListFunctionVersionsDefaultException
     *
     * @return null|\Logres\Generated\Model\VersionResponse[]|\Logres\Generated\Model\ErrorModel
     */
    public function listFunctionVersions(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFunctionVersions($id));
    }
    /**
     * Publish a new function version from a stored artifact
     * @param string $id
     * @param null|\Logres\Generated\Model\PublishVersionRequest $requestBody
     * @throws \Logres\Generated\Exception\PublishFunctionVersionDefaultException
     *
     * @return null|\Logres\Generated\Model\VersionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function publishFunctionVersion(string $id, ?\Logres\Generated\Model\PublishVersionRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PublishFunctionVersion($id, $requestBody));
    }
    /**
     * Prune a function's oldest untagged versions
     * @param string $id
     * @param null|\Logres\Generated\Model\PruneVersionsRequest $requestBody
     * @throws \Logres\Generated\Exception\PruneFunctionVersionsDefaultException
     *
     * @return null|\Logres\Generated\Model\PruneVersionsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function pruneFunctionVersions(string $id, ?\Logres\Generated\Model\PruneVersionsRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PruneFunctionVersions($id, $requestBody));
    }
    /**
     * Get one function version
     * @param string $id
     * @param int $number
     * @throws \Logres\Generated\Exception\GetFunctionVersionDefaultException
     *
     * @return null|\Logres\Generated\Model\VersionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getFunctionVersion(string $id, int $number)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFunctionVersion($id, $number));
    }
    /**
     * Retire a function version
     * @param string $id
     * @param int $number
     * @throws \Logres\Generated\Exception\RetireFunctionVersionDefaultException
     *
     * @return null|\Logres\Generated\Model\VersionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function retireFunctionVersion(string $id, int $number)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RetireFunctionVersion($id, $number));
    }
    /**
     * List identity providers
     * @throws \Logres\Generated\Exception\ListIdentityProvidersDefaultException
     *
     * @return null|\Logres\Generated\Model\IdentityProviderListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listIdentityProviders()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIdentityProviders());
    }
    /**
     * Create an identity provider
     * @param null|\Logres\Generated\Model\CreateIdentityProviderRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateIdentityProviderDefaultException
     *
     * @return null|\Logres\Generated\Model\IdentityProviderResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createIdentityProvider(?\Logres\Generated\Model\CreateIdentityProviderRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateIdentityProvider($requestBody));
    }
    /**
     * Delete an identity provider
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteIdentityProviderDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteIdentityProvider(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteIdentityProvider($id));
    }
    /**
     * Get an identity provider by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetIdentityProviderDefaultException
     *
     * @return null|\Logres\Generated\Model\IdentityProviderResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getIdentityProvider(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetIdentityProvider($id));
    }
    /**
     * Update an identity provider
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateIdentityProviderRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateIdentityProviderDefaultException
     *
     * @return null|\Logres\Generated\Model\IdentityProviderResponse|\Logres\Generated\Model\ErrorModel
     */
    public function updateIdentityProvider(string $id, ?\Logres\Generated\Model\UpdateIdentityProviderRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateIdentityProvider($id, $requestBody));
    }
    /**
     * List IDP role mappings
     * @throws \Logres\Generated\Exception\ListIdpRoleMappingsDefaultException
     *
     * @return null|\Logres\Generated\Model\IdpRoleMappingListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listIdpRoleMappings()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIdpRoleMappings());
    }
    /**
     * Create an IDP role mapping
     * @param null|\Logres\Generated\Model\CreateIdpRoleMappingRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateIdpRoleMappingDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createIdpRoleMapping(?\Logres\Generated\Model\CreateIdpRoleMappingRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateIdpRoleMapping($requestBody));
    }
    /**
     * Delete an IDP role mapping
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteIdpRoleMappingDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteIdpRoleMapping(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteIdpRoleMapping($id));
    }
    /**
     * Create dispatch jobs from records, under the ingestion's own target (ingestion runtime only)
     * @param string $id
     * @param null|\Logres\Generated\Model\CreateJobsRequest $requestBody
     * @param array{
     *    "runtimeId": string, //The sending runtime, which must belong to the caller's account, carry the ingestion's kind and for a polled source hold its lease
     * } $queryParameters
     * @throws \Logres\Generated\Exception\IngestionRuntimeCreateJobsDefaultException
     *
     * @return null|\Logres\Generated\Model\CreateJobsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function ingestionRuntimeCreateJobs(string $id, ?\Logres\Generated\Model\CreateJobsRequest $requestBody, array $queryParameters)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimeCreateJobs($id, $requestBody, $queryParameters));
    }
    /**
     * Fetch a secret the ingestion's live definition binds (ingestion runtime only; security telemetry, not an audited reveal)
     * @param string $id
     * @param string $name A secret the ingestion's live definition names
     * @param array{
     *    "runtimeId": string, //The asking runtime, which must belong to the caller's account, carry the ingestion's kind and for a polled source hold its lease
     * } $queryParameters
     * @throws \Logres\Generated\Exception\IngestionRuntimeGetSecretDefaultException
     *
     * @return null|\Logres\Generated\Model\SecretValue|\Logres\Generated\Model\ErrorModel
     */
    public function ingestionRuntimeGetSecret(string $id, string $name, array $queryParameters)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimeGetSecret($id, $name, $queryParameters));
    }
    /**
     * Verify an inbound payload or file signature against the ingestion's live signatureVerification config (ingestion runtime only)
     * @param string $id
     * @param null|\Logres\Generated\Model\VerifySignatureRequest $requestBody
     * @param array{
     *    "runtimeId": string, //The asking runtime, which must belong to the caller's account and carry the ingestion's kind
     * } $queryParameters
     * @throws \Logres\Generated\Exception\IngestionRuntimeVerifySignatureDefaultException
     *
     * @return null|\Logres\Generated\Model\VerifySignatureResponse|\Logres\Generated\Model\ErrorModel
     */
    public function ingestionRuntimeVerifySignature(string $id, ?\Logres\Generated\Model\VerifySignatureRequest $requestBody, array $queryParameters)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimeVerifySignature($id, $requestBody, $queryParameters));
    }
    /**
     * A runtime hands back the leases of single-owner routes it has stopped, and says goodbye at shutdown (ingestion runtime only)
     * @param null|\Logres\Generated\Model\ReleaseRequest $requestBody
     * @throws \Logres\Generated\Exception\IngestionRuntimeReleaseLeasesForbiddenException
     * @throws \Logres\Generated\Exception\IngestionRuntimeReleaseLeasesConflictException
     * @throws \Logres\Generated\Exception\IngestionRuntimeReleaseLeasesUnprocessableEntityException
     * @throws \Logres\Generated\Exception\IngestionRuntimeReleaseLeasesInternalServerErrorException
     *
     * @return null|\Logres\Generated\Model\ReleaseResponse
     */
    public function ingestionRuntimeReleaseLeases(?\Logres\Generated\Model\ReleaseRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimeReleaseLeases($requestBody));
    }
    /**
     * A runtime asks what it should run (ingestion runtime only)
     * @param null|\Logres\Generated\Model\PollRequest $requestBody
     * @throws \Logres\Generated\Exception\IngestionRuntimePollForbiddenException
     * @throws \Logres\Generated\Exception\IngestionRuntimePollConflictException
     * @throws \Logres\Generated\Exception\IngestionRuntimePollUnprocessableEntityException
     * @throws \Logres\Generated\Exception\IngestionRuntimePollUpgradeRequiredException
     * @throws \Logres\Generated\Exception\IngestionRuntimePollInternalServerErrorException
     *
     * @return null|\Logres\Generated\Model\PollResponse
     */
    public function ingestionRuntimePoll(?\Logres\Generated\Model\PollRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimePoll($requestBody));
    }
    /**
     * A runtime reports route states, exchange windows, failures and test answers (ingestion runtime only)
     * @param null|\Logres\Generated\Model\ReportRequest $requestBody
     * @throws \Logres\Generated\Exception\IngestionRuntimeReportDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function ingestionRuntimeReport(?\Logres\Generated\Model\ReportRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimeReport($requestBody));
    }
    /**
     * Read a value a polled source keeps (lease holder only)
     * @param string $ingestionId
     * @param string $key
     * @param array{
     *    "runtimeId": string, //The asking runtime, which must belong to the caller's account and hold the ingestion's lease
     * } $queryParameters
     * @throws \Logres\Generated\Exception\IngestionRuntimeGetStateDefaultException
     *
     * @return null|\Logres\Generated\Model\StateValue|\Logres\Generated\Model\ErrorModel
     */
    public function ingestionRuntimeGetState(string $ingestionId, string $key, array $queryParameters)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimeGetState($ingestionId, $key, $queryParameters));
    }
    /**
     * Store a value a polled source keeps (lease holder only)
     * @param string $ingestionId
     * @param string $key
     * @param null|\Logres\Generated\Model\StateValue $requestBody
     * @param array{
     *    "runtimeId": string, //The writing runtime, which must belong to the caller's account and hold the ingestion's lease
     * } $queryParameters
     * @throws \Logres\Generated\Exception\IngestionRuntimePutStateDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function ingestionRuntimePutState(string $ingestionId, string $key, ?\Logres\Generated\Model\StateValue $requestBody, array $queryParameters)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimePutState($ingestionId, $key, $requestBody, $queryParameters));
    }
    /**
     * Ship trace records captured inside an ingestion's open trace window (ingestion runtime only)
     * @param null|\Logres\Generated\Model\IngestionTraceBatch $requestBody
     * @throws \Logres\Generated\Exception\IngestionRuntimeTracesDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionTraceAck|\Logres\Generated\Model\ErrorModel
     */
    public function ingestionRuntimeTraces(?\Logres\Generated\Model\IngestionTraceBatch $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimeTraces($requestBody));
    }
    /**
     * List the sets that own ingestions
     * @throws \Logres\Generated\Exception\ListIngestionSetsDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionSetListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listIngestionSets()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestionSets());
    }
    /**
     * Make a set's ingestions what its items say: create, change, take in ones made by hand, and delete what it no longer lists
     * @param string $name The set's name: lowercase letters, digits and hyphens
     * @param null|\Logres\Generated\Model\ApplyIngestionSetRequest $requestBody
     * @param array{
     *    "dryRun"?: bool, //Do all the checks and say what would be done, writing nothing
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ApplyIngestionSetDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionSetPlanResponse|\Logres\Generated\Model\ErrorModel
     */
    public function applyIngestionSet(string $name, ?\Logres\Generated\Model\ApplyIngestionSetRequest $requestBody = null, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ApplyIngestionSet($name, $requestBody, $queryParameters));
    }
    /**
     * List a set's kept applies, newest first
     * @param string $name The set's name: lowercase letters, digits and hyphens
     * @throws \Logres\Generated\Exception\ListIngestionSetAppliesDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionSetApplyListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listIngestionSetApplies(string $name)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestionSetApplies($name));
    }
    /**
     * Get what one apply of a set was given
     * @param string $name
     * @param string $applyId
     * @throws \Logres\Generated\Exception\GetIngestionSetApplyDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionSetArchiveResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getIngestionSetApply(string $name, string $applyId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetIngestionSetApply($name, $applyId));
    }
    /**
     * Go back to an earlier apply: apply the set again with the items that apply was given, as a new apply
     * @param string $name
     * @param string $applyId
     * @param array{
     *    "dryRun"?: bool, //Do all the checks and say what would be done, writing nothing
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ReapplyIngestionSetDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionSetPlanResponse|\Logres\Generated\Model\ErrorModel
     */
    public function reapplyIngestionSet(string $name, string $applyId, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ReapplyIngestionSet($name, $applyId, $queryParameters));
    }
    /**
     * Let go of a set: its ingestions stay as they are and are edited one at a time again
     * @param string $name The set's name: lowercase letters, digits and hyphens
     * @throws \Logres\Generated\Exception\ReleaseIngestionSetDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionSetReleaseResponse|\Logres\Generated\Model\ErrorModel
     */
    public function releaseIngestionSet(string $name)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ReleaseIngestionSet($name));
    }
    /**
     * List the source kinds a definition can use
     * @throws \Logres\Generated\Exception\ListIngestionSourceKindsDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionSourceKindListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listIngestionSourceKinds()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestionSourceKinds());
    }
    /**
     * Queue a test of an ingestion's source
     * @param null|\Logres\Generated\Model\TestIngestionRequest $requestBody
     * @throws \Logres\Generated\Exception\TestIngestionConnectionDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionTestResponse|\Logres\Generated\Model\ErrorModel
     */
    public function testIngestionConnection(?\Logres\Generated\Model\TestIngestionRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\TestIngestionConnection($requestBody));
    }
    /**
     * Get a queued test and, once a runtime has answered, its result
     * @param string $id
     * @throws \Logres\Generated\Exception\GetIngestionTestDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionTestResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getIngestionTest(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetIngestionTest($id));
    }
    /**
     * List ingestions
     * @param array{
     *    "applicationCode"?: string, //Only the ingestions of this application
     *    "clientId"?: string, //Only the ingestions of this client: its id or identifier
     *    "q"?: string, //Matches the code or name, ignoring case
     *    "status"?: string,
     *    "kind"?: string, //A source kind; for an extension's kind, its type
     *    "after"?: string, //Cursor from a previous page's nextCursor
     *    "limit"?: int, //Page size (default 50, at most 200)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListIngestionsDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listIngestions(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestions($queryParameters));
    }
    /**
     * Create an ingestion
     * @param null|\Logres\Generated\Model\CreateIngestionRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateIngestionDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createIngestion(?\Logres\Generated\Model\CreateIngestionRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateIngestion($requestBody));
    }
    /**
     * Delete an ingestion
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteIngestionDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteIngestion(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteIngestion($id));
    }
    /**
     * Get an ingestion by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetIngestionDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getIngestion(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetIngestion($id));
    }
    /**
     * Save a definition as the next version: made live with promote, a draft awaiting promote without it; a definition an existing version says is not saved again
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateIngestionRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateIngestionDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function updateIngestion(string $id, ?\Logres\Generated\Model\UpdateIngestionRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateIngestion($id, $requestBody));
    }
    /**
     * Delete the config entry the ingestion's source names; the ingestions that name it wait for it
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteIngestionConfigDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionConfigDeletedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function deleteIngestionConfig(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteIngestionConfig($id));
    }
    /**
     * Get the config entry the ingestion's source names (its settings in this environment)
     * @param string $id
     * @throws \Logres\Generated\Exception\GetIngestionConfigDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionConfigResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getIngestionConfig(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetIngestionConfig($id));
    }
    /**
     * Write the config entry the ingestion's source names, after checking it against every ingestion that names it
     * @param string $id
     * @param null|\Logres\Generated\Model\SetIngestionConfigRequest $requestBody
     * @throws \Logres\Generated\Exception\SetIngestionConfigDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionConfigWritten|\Logres\Generated\Model\ErrorModel
     */
    public function setIngestionConfig(string $id, ?\Logres\Generated\Model\SetIngestionConfigRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetIngestionConfig($id, $requestBody));
    }
    /**
     * Get an ingestion as a definition file (YAML)
     * @param string $id
     * @param array $accept Accept content header application/json|application/yaml
     * @throws \Logres\Generated\Exception\GetIngestionDefinitionDefaultException
     *
     * @return null|string|\Logres\Generated\Model\ErrorModel
     */
    public function getIngestionDefinition(string $id, array $accept = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetIngestionDefinition($id, $accept));
    }
    /**
     * List the failures runtimes reported for an ingestion
     * @param string $id
     * @param array{
     *    "after"?: string, //Cursor from a previous page's nextCursor
     *    "limit"?: int, //Page size (default 50, at most 200)
     *    "undismissed"?: bool, //Only the failures nobody has dismissed
     *    "category"?: string, //Only this category; rejected is the notices
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListIngestionFailuresDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionFailureListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listIngestionFailures(string $id, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestionFailures($id, $queryParameters));
    }
    /**
     * Dismiss a failure (a notice stops showing on the ingestion)
     * @param string $id
     * @param string $failureId
     * @throws \Logres\Generated\Exception\DismissIngestionFailureDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionFailureResponse|\Logres\Generated\Model\ErrorModel
     */
    public function dismissIngestionFailure(string $id, string $failureId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DismissIngestionFailure($id, $failureId));
    }
    /**
     * List the audit history of an ingestion
     * @param string $id
     * @param array{
     *    "limit"?: int, //Page size (default 50, at most 200)
     *    "offset"?: int,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListIngestionHistoryDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionHistoryResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listIngestionHistory(string $id, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestionHistory($id, $queryParameters));
    }
    /**
     * Pause an ingestion
     * @param string $id
     * @throws \Logres\Generated\Exception\PauseIngestionDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function pauseIngestion(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PauseIngestion($id));
    }
    /**
     * Resume a paused ingestion
     * @param string $id
     * @throws \Logres\Generated\Exception\ResumeIngestionDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function resumeIngestion(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ResumeIngestion($id));
    }
    /**
     * List the secrets the live definition binds and when each runtime last fetched them (names only, never values)
     * @param string $id
     * @throws \Logres\Generated\Exception\ListIngestionSecretsDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionSecretListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listIngestionSecrets(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestionSecrets($id));
    }
    /**
     * Switch tracing off now (idempotent)
     * @param string $id
     * @throws \Logres\Generated\Exception\DisableIngestionTraceDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function disableIngestionTrace(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableIngestionTrace($id));
    }
    /**
     * Read an ingestion's trace window: whether tracing is on and until when
     * @param string $id
     * @throws \Logres\Generated\Exception\GetIngestionTraceDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionTraceStateResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getIngestionTrace(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetIngestionTrace($id));
    }
    /**
     * Switch tracing on: a new window every runtime that runs the ingestion captures under
     * @param string $id
     * @param null|\Logres\Generated\Model\IngestionEnableTraceRequest $requestBody
     * @throws \Logres\Generated\Exception\EnableIngestionTraceDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionTraceStateResponse|\Logres\Generated\Model\ErrorModel
     */
    public function enableIngestionTrace(string $id, ?\Logres\Generated\Model\IngestionEnableTraceRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableIngestionTrace($id, $requestBody));
    }
    /**
     * List the trace records runtimes captured for an ingestion, newest first
     * @param string $id
     * @param array{
     *    "kind"?: string, //Only this record kind
     *    "runtimeId"?: string, //Only this runtime's records
     *    "captureId"?: string, //One capture's records
     *    "since"?: string, //Oldest record time: RFC 3339 or unix milliseconds
     *    "until"?: string, //Newest record time: RFC 3339 or unix milliseconds
     *    "limit"?: int, //Page size, default 100, max 500
     *    "cursor"?: string, //nextCursor of the previous page
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListIngestionTraceLogDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionTraceLogResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listIngestionTraceLog(string $id, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestionTraceLog($id, $queryParameters));
    }
    /**
     * List an ingestion's saved versions
     * @param string $id
     * @throws \Logres\Generated\Exception\ListIngestionVersionsDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionVersionListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listIngestionVersions(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestionVersions($id));
    }
    /**
     * Save a definition as the next version (a definition an existing version says is not saved again)
     * @param string $id
     * @param null|\Logres\Generated\Model\SaveIngestionVersionRequest $requestBody
     * @throws \Logres\Generated\Exception\SaveIngestionVersionDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionVersionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function saveIngestionVersion(string $id, ?\Logres\Generated\Model\SaveIngestionVersionRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SaveIngestionVersion($id, $requestBody));
    }
    /**
     * Make a saved version the live one
     * @param string $id
     * @param int $version
     * @throws \Logres\Generated\Exception\MakeIngestionVersionLiveDefaultException
     *
     * @return null|\Logres\Generated\Model\IngestionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function makeIngestionVersionLive(string $id, int $version)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\MakeIngestionVersionLive($id, $version));
    }
    /**
     * List login attempts (cursor-paginated)
     * @param array{
     *    "attemptType"?: string,
     *    "outcome"?: string,
     *    "identifier"?: string,
     *    "principalId"?: string,
     *    "oauthClientId"?: string,
     *    "dateFrom"?: string,
     *    "dateTo"?: string,
     *    "after"?: string,
     *    "pageSize"?: int,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListLoginAttemptsDefaultException
     *
     * @return null|\Logres\Generated\Model\LoginAttemptListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listLoginAttempts(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListLoginAttempts($queryParameters));
    }
    /**
     * Accept outbound mail (the outbox processor's MAIL rows; accepted is not sent: the controls decide each delivery)
     * @param null|\Logres\Generated\Model\MailBatchRequest $requestBody
     * @throws \Logres\Generated\Exception\IngestMailDefaultException
     *
     * @return null|\Logres\Generated\Model\MailBatchResponse|\Logres\Generated\Model\ErrorModel
     */
    public function ingestMail(?\Logres\Generated\Model\MailBatchRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestMail($requestBody));
    }
    /**
     * Search mail deliveries
     * @param array{
     *    "applicationCode"?: string,
     *    "clientId"?: string, //The client's id or identifier
     *    "typeCode"?: string,
     *    "recipient"?: string,
     *    "status"?: string,
     *    "reference"?: string,
     *    "messageId"?: string,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\SearchMailDeliveriesDefaultException
     *
     * @return null|\Logres\Generated\Model\MailDeliveriesResponse|\Logres\Generated\Model\ErrorModel
     */
    public function searchMailDeliveries(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SearchMailDeliveries($queryParameters));
    }
    /**
     * List sending domains with the DNS records to publish
     * @param array{
     *    "clientId"?: string, //The client's id or identifier
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListMailDomainsDefaultException
     *
     * @return null|\Logres\Generated\Model\MailDomainsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listMailDomains(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListMailDomains($queryParameters));
    }
    /**
     * Add a sending domain and register it with the providers
     * @param null|\Logres\Generated\Model\CreateMailDomainRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateMailDomainDefaultException
     *
     * @return null|\Logres\Generated\Model\MailDomainResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createMailDomain(?\Logres\Generated\Model\CreateMailDomainRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateMailDomain($requestBody));
    }
    /**
     * Remove a domain no sender names
     * @param string $id
     * @throws \Logres\Generated\Exception\RemoveMailDomainDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function removeMailDomain(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RemoveMailDomain($id));
    }
    /**
     * Check a domain's ownership record and its providers' status
     * @param string $id
     * @throws \Logres\Generated\Exception\CheckMailDomainDefaultException
     *
     * @return null|\Logres\Generated\Model\MailDomainResponse|\Logres\Generated\Model\ErrorModel
     */
    public function checkMailDomain(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CheckMailDomain($id));
    }
    /**
     * List mail limits
     * @param array{
     *    "applicationCode"?: string,
     *    "clientId"?: string, //The client's id or identifier
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListMailLimitsDefaultException
     *
     * @return null|\Logres\Generated\Model\MailLimitsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listMailLimits(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListMailLimits($queryParameters));
    }
    /**
     * Set a mail limit (per client; a level and its keys)
     * @param null|\Logres\Generated\Model\SetMailLimitRequest $requestBody
     * @throws \Logres\Generated\Exception\SetMailLimitDefaultException
     *
     * @return null|\Logres\Generated\Model\IDResponse|\Logres\Generated\Model\ErrorModel
     */
    public function setMailLimit(?\Logres\Generated\Model\SetMailLimitRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetMailLimit($requestBody));
    }
    /**
     * Remove a mail limit
     * @param string $id
     * @throws \Logres\Generated\Exception\RemoveMailLimitDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function removeMailLimit(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RemoveMailLimit($id));
    }
    /**
     * List mail pauses (operators' and surges')
     * @param array{
     *    "applicationCode"?: string,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListMailPausesDefaultException
     *
     * @return null|\Logres\Generated\Model\MailPausesResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listMailPauses(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListMailPauses($queryParameters));
    }
    /**
     * Pause an application's mail, or a type's, for every client or one
     * @param null|\Logres\Generated\Model\PauseMailRequest $requestBody
     * @throws \Logres\Generated\Exception\PauseMailDefaultException
     *
     * @return null|\Logres\Generated\Model\IDResponse|\Logres\Generated\Model\ErrorModel
     */
    public function pauseMail(?\Logres\Generated\Model\PauseMailRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PauseMail($requestBody));
    }
    /**
     * Remove a pause; the deliveries it held are due at once
     * @param string $id
     * @throws \Logres\Generated\Exception\ResumeMailDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function resumeMail(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ResumeMail($id));
    }
    /**
     * List senders
     * @param array{
     *    "applicationCode"?: string,
     *    "clientId"?: string, //The client's id or identifier
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListMailSendersDefaultException
     *
     * @return null|\Logres\Generated\Model\MailSendersResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listMailSenders(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListMailSenders($queryParameters));
    }
    /**
     * Set an application's sender of a code
     * @param null|\Logres\Generated\Model\SetMailSenderRequest $requestBody
     * @throws \Logres\Generated\Exception\SetMailSenderDefaultException
     *
     * @return null|\Logres\Generated\Model\IDResponse|\Logres\Generated\Model\ErrorModel
     */
    public function setMailSender(?\Logres\Generated\Model\SetMailSenderRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetMailSender($requestBody));
    }
    /**
     * Remove a sender
     * @param string $id
     * @throws \Logres\Generated\Exception\RemoveMailSenderDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function removeMailSender(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RemoveMailSender($id));
    }
    /**
     * Search the suppression list
     * @param array{
     *    "clientId"?: string, //The client's id or identifier
     *    "address"?: string,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListMailSuppressionsDefaultException
     *
     * @return null|\Logres\Generated\Model\MailSuppressionsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listMailSuppressions(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListMailSuppressions($queryParameters));
    }
    /**
     * Remove an address from the suppression list
     * @param string $id
     * @throws \Logres\Generated\Exception\RemoveMailSuppressionDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function removeMailSuppression(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RemoveMailSuppression($id));
    }
    /**
     * List mail types with their settings
     * @param array{
     *    "applicationCode"?: string, //Only this application's types
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListMailTypesDefaultException
     *
     * @return null|\Logres\Generated\Model\MailTypesResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listMailTypes(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListMailTypes($queryParameters));
    }
    /**
     * Set a mail type's essential mark and repeat window
     * @param string $id
     * @param null|\Logres\Generated\Model\MailTypeSettingsRequest $requestBody
     * @throws \Logres\Generated\Exception\SetMailTypeSettingsDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function setMailTypeSettings(string $id, ?\Logres\Generated\Model\MailTypeSettingsRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetMailTypeSettings($id, $requestBody));
    }
    /**
     * List OAuth clients
     * @throws \Logres\Generated\Exception\ListOAuthClientsDefaultException
     *
     * @return null|\Logres\Generated\Model\OAuthClientListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listOAuthClients()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListOAuthClients());
    }
    /**
     * Create an OAuth client
     * @param null|\Logres\Generated\Model\CreateOAuthClientRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateOAuthClientDefaultException
     *
     * @return null|\Logres\Generated\Model\CreateOAuthClientResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createOAuthClient(?\Logres\Generated\Model\CreateOAuthClientRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateOAuthClient($requestBody));
    }
    /**
     * Get an OAuth client by its client_id (SDK lookup)
     * @param string $clientId
     * @throws \Logres\Generated\Exception\GetOAuthClientByClientIDDefaultException
     *
     * @return null|\Logres\Generated\Model\OAuthClientResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getOAuthClientByClientID(string $clientId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetOAuthClientByClientID($clientId));
    }
    /**
     * Delete an OAuth client
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteOAuthClientDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteOAuthClient(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteOAuthClient($id));
    }
    /**
     * Get an OAuth client by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetOAuthClientDefaultException
     *
     * @return null|\Logres\Generated\Model\OAuthClientResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getOAuthClient(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetOAuthClient($id));
    }
    /**
     * Update an OAuth client
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateOAuthClientRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateOAuthClientDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateOAuthClient(string $id, ?\Logres\Generated\Model\UpdateOAuthClientRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateOAuthClient($id, $requestBody));
    }
    /**
     * Activate an OAuth client
     * @param string $id
     * @throws \Logres\Generated\Exception\ActivateOAuthClientDefaultException
     *
     * @return null|\Logres\Generated\Model\SuccessResponse|\Logres\Generated\Model\ErrorModel
     */
    public function activateOAuthClient(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivateOAuthClient($id));
    }
    /**
     * Switch off publishing; the published parameters are deleted
     * @param string $id
     * @throws \Logres\Generated\Exception\DisableOAuthClientCredentialPublicationDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function disableOAuthClientCredentialPublication(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableOAuthClientCredentialPublication($id));
    }
    /**
     * Read whether and where an OAuth client's credentials are published
     * @param string $id
     * @throws \Logres\Generated\Exception\GetOAuthClientCredentialPublicationDefaultException
     *
     * @return null|\Logres\Generated\Model\PublicationResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getOAuthClientCredentialPublication(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetOAuthClientCredentialPublication($id));
    }
    /**
     * Switch on publishing a confidential OAuth client's credentials to the configured store
     * @param string $id
     * @param null|\Logres\Generated\Model\EnableRequest $requestBody
     * @throws \Logres\Generated\Exception\EnableOAuthClientCredentialPublicationDefaultException
     *
     * @return null|\Logres\Generated\Model\PublicationResponse|\Logres\Generated\Model\ErrorModel
     */
    public function enableOAuthClientCredentialPublication(string $id, ?\Logres\Generated\Model\EnableRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableOAuthClientCredentialPublication($id, $requestBody));
    }
    /**
     * Retry the waiting publishes now
     * @param string $id
     * @throws \Logres\Generated\Exception\RetryOAuthClientCredentialPublicationDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function retryOAuthClientCredentialPublication(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RetryOAuthClientCredentialPublication($id));
    }
    /**
     * Deactivate an OAuth client
     * @param string $id
     * @throws \Logres\Generated\Exception\DeactivateOAuthClientDefaultException
     *
     * @return null|\Logres\Generated\Model\SuccessResponse|\Logres\Generated\Model\ErrorModel
     */
    public function deactivateOAuthClient(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeactivateOAuthClient($id));
    }
    /**
     * Regenerate an OAuth client's secret (SDK alias of rotate-secret)
     * @param string $id
     * @param null|\Logres\Generated\Model\RotateOAuthClientSecretRequest $requestBody
     * @throws \Logres\Generated\Exception\RegenerateOAuthClientSecretDefaultException
     *
     * @return null|\Logres\Generated\Model\RotateOAuthClientSecretResponse|\Logres\Generated\Model\ErrorModel
     */
    public function regenerateOAuthClientSecret(string $id, ?\Logres\Generated\Model\RotateOAuthClientSecretRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RegenerateOAuthClientSecret($id, $requestBody));
    }
    /**
     * End a secret-rotation overlap immediately
     * @param string $id
     * @throws \Logres\Generated\Exception\RevokeOAuthClientPreviousSecretDefaultException
     *
     * @return null|\Logres\Generated\Model\SuccessResponse|\Logres\Generated\Model\ErrorModel
     */
    public function revokeOAuthClientPreviousSecret(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokeOAuthClientPreviousSecret($id));
    }
    /**
     * Rotate an OAuth client's secret
     * @param string $id
     * @param null|\Logres\Generated\Model\RotateOAuthClientSecretRequest $requestBody
     * @throws \Logres\Generated\Exception\RotateOAuthClientSecretDefaultException
     *
     * @return null|\Logres\Generated\Model\RotateOAuthClientSecretResponse|\Logres\Generated\Model\ErrorModel
     */
    public function rotateOAuthClientSecret(string $id, ?\Logres\Generated\Model\RotateOAuthClientSecretRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RotateOAuthClientSecret($id, $requestBody));
    }
    /**
     * List the protected resources applications declared (anchor-only)
     * @param array{
     *    "applicationCode"?: string, //Only this application's resources
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListOAuthResourcesDefaultException
     *
     * @return null|\Logres\Generated\Model\ListResourcesOutputBody|\Logres\Generated\Model\ErrorModel
     */
    public function listOAuthResources(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListOAuthResources($queryParameters));
    }
    /**
     * Revoke a platform-config access grant
     * @param string $id
     * @throws \Logres\Generated\Exception\RevokePlatformConfigAccessDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function revokePlatformConfigAccess(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokePlatformConfigAccess($id));
    }
    /**
     * List platform-config properties for an application
     * @param string $app
     * @throws \Logres\Generated\Exception\ListPlatformConfigPropertiesDefaultException
     *
     * @return null|\Logres\Generated\Model\ConfigListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listPlatformConfigProperties(string $app)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPlatformConfigProperties($app));
    }
    /**
     * List access grants for an application
     * @param string $app
     * @throws \Logres\Generated\Exception\ListPlatformConfigAccessDefaultException
     *
     * @return null|\Logres\Generated\Model\AccessListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listPlatformConfigAccess(string $app)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPlatformConfigAccess($app));
    }
    /**
     * Grant access to platform-config for a role
     * @param string $app
     * @param null|\Logres\Generated\Model\GrantAccessRequest $requestBody
     * @throws \Logres\Generated\Exception\GrantPlatformConfigAccessDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function grantPlatformConfigAccess(string $app, ?\Logres\Generated\Model\GrantAccessRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GrantPlatformConfigAccess($app, $requestBody));
    }
    /**
     * List CORS origins (anchor)
     * @throws \Logres\Generated\Exception\ListCorsOriginsDefaultException
     *
     * @return null|\Logres\Generated\Model\CorsOriginListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listCorsOrigins()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListCorsOrigins());
    }
    /**
     * Add a CORS origin
     * @param null|\Logres\Generated\Model\AddOriginRequest $requestBody
     * @throws \Logres\Generated\Exception\AddCorsOriginDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function addCorsOrigin(?\Logres\Generated\Model\AddOriginRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AddCorsOrigin($requestBody));
    }
    /**
     * List allowed CORS origins (public)
     * @throws \Logres\Generated\Exception\PublicAllowedOriginsDefaultException
     *
     * @return null|\Logres\Generated\Model\PublicAllowedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function publicAllowedOrigins()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PublicAllowedOrigins());
    }
    /**
     * Remove a CORS origin
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteCorsOriginDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteCorsOrigin(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteCorsOrigin($id));
    }
    /**
     * Get a CORS origin by id (anchor)
     * @param string $id
     * @throws \Logres\Generated\Exception\GetCorsOriginDefaultException
     *
     * @return null|\Logres\Generated\Model\AllowedOriginResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getCorsOrigin(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetCorsOrigin($id));
    }
    /**
     * List portal apps (a client's, or every client's for anchors)
     * @param array{
     *    "clientId"?: string, //Tenant client whose portal apps to list (anchors may omit it for every client's)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListPortalAppsDefaultException
     *
     * @return null|\Logres\Generated\Model\PortalAppListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listPortalApps(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPortalApps($queryParameters));
    }
    /**
     * Register a portal app for a client and provision its portal OAuth client
     * @param null|\Logres\Generated\Model\CreatePortalAppRequest $requestBody
     * @throws \Logres\Generated\Exception\CreatePortalAppDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatePortalAppResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createPortalApp(?\Logres\Generated\Model\CreatePortalAppRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreatePortalApp($requestBody));
    }
    /**
     * Delete a portal app together with its portal OAuth clients
     * @param string $id
     * @param array{
     *    "clientId"?: string, //Tenant client that owns the portal app
     * } $queryParameters
     * @throws \Logres\Generated\Exception\DeletePortalAppDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function deletePortalApp(string $id, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeletePortalApp($id, $queryParameters));
    }
    /**
     * Update a portal app's name, description, or active flag
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdatePortalAppRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdatePortalAppDefaultException
     *
     * @return null|\Logres\Generated\Model\PortalAppResponse|\Logres\Generated\Model\ErrorModel
     */
    public function updatePortalApp(string $id, ?\Logres\Generated\Model\UpdatePortalAppRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdatePortalApp($id, $requestBody));
    }
    /**
     * Grant a portal app to every one of the client's portal users that has no portal app
     * @param string $id
     * @param null|\Logres\Generated\Model\AssignUnassignedBody $requestBody
     * @throws \Logres\Generated\Exception\AssignUnassignedPortalUsersDefaultException
     *
     * @return null|\Logres\Generated\Model\AssignUnassignedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function assignUnassignedPortalUsers(string $id, ?\Logres\Generated\Model\AssignUnassignedBody $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AssignUnassignedPortalUsers($id, $requestBody));
    }
    /**
     * Search a client's portal identities (prefix match on email and name)
     * @param array{
     *    "clientId"?: string, //Tenant client whose portal identities to list
     *    "q"?: string, //Prefix (TERM%) matched case-insensitively against email and name
     *    "portalAppCode"?: string, //Only identities granted this portal app
     *    "unassigned"?: bool, //Only identities granted no portal app (cannot be combined with portalAppCode)
     *    "page"?: int, //0-based page index (default 0)
     *    "size"?: int, //Page size (default 100, max 1000)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListPortalUsersDefaultException
     *
     * @return null|\Logres\Generated\Model\PortalUserListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listPortalUsers(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPortalUsers($queryParameters));
    }
    /**
     * Ensure a portal identity exists for (client, email), grant a portal app, and deliver a set-password invite
     * @param null|\Logres\Generated\Model\PortalUserRequest $requestBody
     * @throws \Logres\Generated\Exception\EnsurePortalUserDefaultException
     *
     * @return null|\Logres\Generated\Model\PortalUserResponse|\Logres\Generated\Model\ErrorModel
     */
    public function ensurePortalUser(?\Logres\Generated\Model\PortalUserRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnsurePortalUser($requestBody));
    }
    /**
     * Delete a portal identity (offboarding from every portal of the client)
     * @param string $id
     * @param array{
     *    "clientId"?: string, //Tenant client whose portal identity to delete
     * } $queryParameters
     * @throws \Logres\Generated\Exception\DeletePortalUserDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function deletePortalUser(string $id, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeletePortalUser($id, $queryParameters));
    }
    /**
     * Reactivate a suspended portal identity
     * @param string $id
     * @param null|\Logres\Generated\Model\PortalUserClientBody $requestBody
     * @throws \Logres\Generated\Exception\ActivatePortalUserDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function activatePortalUser(string $id, ?\Logres\Generated\Model\PortalUserClientBody $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivatePortalUser($id, $requestBody));
    }
    /**
     * Grant a portal identity access to one of the client's portal apps
     * @param string $id
     * @param null|\Logres\Generated\Model\PortalUserAppGrantBody $requestBody
     * @throws \Logres\Generated\Exception\GrantPortalUserAppDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function grantPortalUserApp(string $id, ?\Logres\Generated\Model\PortalUserAppGrantBody $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GrantPortalUserApp($id, $requestBody));
    }
    /**
     * Revoke a portal identity's access to one portal app (the identity stays)
     * @param string $id
     * @param string $portalAppCode
     * @param array{
     *    "clientId"?: string, //Tenant client that owns the portal identity and app
     * } $queryParameters
     * @throws \Logres\Generated\Exception\RevokePortalUserAppDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function revokePortalUserApp(string $id, string $portalAppCode, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokePortalUserApp($id, $portalAppCode, $queryParameters));
    }
    /**
     * Suspend a portal identity (blocks portal login, keeps the row)
     * @param string $id
     * @param null|\Logres\Generated\Model\PortalUserClientBody $requestBody
     * @throws \Logres\Generated\Exception\DeactivatePortalUserDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function deactivatePortalUser(string $id, ?\Logres\Generated\Model\PortalUserClientBody $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeactivatePortalUser($id, $requestBody));
    }
    /**
     * List principals
     * @param array{
     *    "type"?: string, //Filter by principal type (USER or SERVICE)
     *    "clientId"?: string, //Filter to principals homed at, or granted access to, this client
     *    "active"?: string, //Filter by active status (true/false); absent = both
     *    "synthetic"?: string, //Filter by synthetic test-user flag (true/false); absent = both
     *    "q"?: string, //Case-insensitive substring search across name and email
     *    "roles"?: string, //CSV of role names; matches principals holding any of them
     *    "page"?: int, //0-based page index (default 0)
     *    "pageSize"?: int, //Page size; <=0 returns all matches (default: all)
     *    "sortField"?: string, //Sort key: name | email | createdAt (default createdAt)
     *    "sortOrder"?: string, //Sort direction: asc | desc (default asc)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListPrincipalsDefaultException
     *
     * @return null|\Logres\Generated\Model\PrincipalListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listPrincipals(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPrincipals($queryParameters));
    }
    /**
     * Create a principal
     * @param null|\Logres\Generated\Model\CreatePrincipalRequest $requestBody
     * @throws \Logres\Generated\Exception\CreatePrincipalDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatePrincipalResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createPrincipal(?\Logres\Generated\Model\CreatePrincipalRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreatePrincipal($requestBody));
    }
    /**
     * Bulk-import CLIENT users for a client (CSV onboarding)
     * @param null|\Logres\Generated\Model\BulkImportRequest $requestBody
     * @throws \Logres\Generated\Exception\BulkImportUsersDefaultException
     *
     * @return null|\Logres\Generated\Model\BulkImportResponse|\Logres\Generated\Model\ErrorModel
     */
    public function bulkImportUsers(?\Logres\Generated\Model\BulkImportRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\BulkImportUsers($requestBody));
    }
    /**
     * Resolve auth-method for an email's domain
     * @param array{
     *    "email"?: string,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\CheckPrincipalEmailDomainDefaultException
     *
     * @return null|\Logres\Generated\Model\CheckEmailDomainResponse|\Logres\Generated\Model\ErrorModel
     */
    public function checkPrincipalEmailDomain(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CheckPrincipalEmailDomain($queryParameters));
    }
    /**
     * List USER principals holding the developer role
     * @throws \Logres\Generated\Exception\ListDeveloperUsersDefaultException
     *
     * @return null|\Logres\Generated\Model\DeveloperUserListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listDeveloperUsers()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListDeveloperUsers());
    }
    /**
     * Match a pasted list of email addresses against the users the caller can see
     * @param null|\Logres\Generated\Model\MatchEmailsRequest $requestBody
     * @throws \Logres\Generated\Exception\MatchPrincipalEmailsDefaultException
     *
     * @return null|\Logres\Generated\Model\MatchEmailsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function matchPrincipalEmails(?\Logres\Generated\Model\MatchEmailsRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\MatchPrincipalEmails($requestBody));
    }
    /**
     * Sync users (declarative upsert by email; no application scope)
     * @param null|\Logres\Generated\Model\SyncUsersRequest $requestBody
     * @throws \Logres\Generated\Exception\SyncUsersDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncUsersResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncUsers(?\Logres\Generated\Model\SyncUsersRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncUsers($requestBody));
    }
    /**
     * Create a user principal (scope optional, default CLIENT; ANCHOR/PARTNER must be backed by the email domain's setup)
     * @param null|\Logres\Generated\Model\CreateUserRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateUserDefaultException
     *
     * @return null|\Logres\Generated\Model\PrincipalResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createUser(?\Logres\Generated\Model\CreateUserRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateUser($requestBody));
    }
    /**
     * Delete a principal
     * @param string $id
     * @throws \Logres\Generated\Exception\DeletePrincipalDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deletePrincipal(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeletePrincipal($id));
    }
    /**
     * Get a principal by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetPrincipalDefaultException
     *
     * @return null|\Logres\Generated\Model\PrincipalResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getPrincipal(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetPrincipal($id));
    }
    /**
     * Update a principal
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdatePrincipalRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdatePrincipalDefaultException
     *
     * @return null|\Logres\Generated\Model\PrincipalResponse|\Logres\Generated\Model\ErrorModel
     */
    public function updatePrincipal(string $id, ?\Logres\Generated\Model\UpdatePrincipalRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdatePrincipal($id, $requestBody));
    }
    /**
     * Activate a principal
     * @param string $id
     * @throws \Logres\Generated\Exception\ActivatePrincipalDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function activatePrincipal(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivatePrincipal($id));
    }
    /**
     * List application IDs the principal can access
     * @param string $id
     * @throws \Logres\Generated\Exception\ListPrincipalApplicationAccessDefaultException
     *
     * @return null|\Logres\Generated\Model\ApplicationAccessListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listPrincipalApplicationAccess(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPrincipalApplicationAccess($id));
    }
    /**
     * Assign application access to a principal
     * @param string $id
     * @param null|\Logres\Generated\Model\AssignApplicationAccessRequest $requestBody
     * @throws \Logres\Generated\Exception\AssignPrincipalApplicationAccessDefaultException
     *
     * @return null|\Logres\Generated\Model\SetApplicationAccessResponse|\Logres\Generated\Model\ErrorModel
     */
    public function assignPrincipalApplicationAccess(string $id, ?\Logres\Generated\Model\AssignApplicationAccessRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AssignPrincipalApplicationAccess($id, $requestBody));
    }
    /**
     * List applications a principal can be granted access to
     * @param string $id
     * @throws \Logres\Generated\Exception\ListPrincipalAvailableApplicationsDefaultException
     *
     * @return null|\Logres\Generated\Model\PrincipalAvailableApplicationsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listPrincipalAvailableApplications(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPrincipalAvailableApplications($id));
    }
    /**
     * List client-access grants for a principal
     * @param string $id
     * @throws \Logres\Generated\Exception\ListPrincipalClientAccessDefaultException
     *
     * @return null|\Logres\Generated\Model\ClientAccessGrantListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listPrincipalClientAccess(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPrincipalClientAccess($id));
    }
    /**
     * Grant a client-access for a principal
     * @param string $id
     * @param null|\Logres\Generated\Model\GrantClientAccessRequest $requestBody
     * @throws \Logres\Generated\Exception\GrantPrincipalClientAccessDefaultException
     *
     * @return null|\Logres\Generated\Model\ClientAccessGrantResponse|\Logres\Generated\Model\ErrorModel
     */
    public function grantPrincipalClientAccess(string $id, ?\Logres\Generated\Model\GrantClientAccessRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GrantPrincipalClientAccess($id, $requestBody));
    }
    /**
     * Revoke a client-access grant
     * @param string $id
     * @param string $clientId
     * @throws \Logres\Generated\Exception\RevokePrincipalClientAccessDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function revokePrincipalClientAccess(string $id, string $clientId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokePrincipalClientAccess($id, $clientId));
    }
    /**
     * Change a principal's scope/client association (anchor-gated)
     * @param string $id
     * @param null|\Logres\Generated\Model\ClientAssociationRequest $requestBody
     * @throws \Logres\Generated\Exception\SetPrincipalClientAssociationDefaultException
     *
     * @return null|\Logres\Generated\Model\PrincipalResponse|\Logres\Generated\Model\ErrorModel
     */
    public function setPrincipalClientAssociation(string $id, ?\Logres\Generated\Model\ClientAssociationRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetPrincipalClientAssociation($id, $requestBody));
    }
    /**
     * Deactivate a principal
     * @param string $id
     * @throws \Logres\Generated\Exception\DeactivatePrincipalDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function deactivatePrincipal(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeactivatePrincipal($id));
    }
    /**
     * Revoke a principal's self-service developer API credential
     * @param string $id
     * @throws \Logres\Generated\Exception\RevokePrincipalDeveloperCredentialDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function revokePrincipalDeveloperCredential(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokePrincipalDeveloperCredential($id));
    }
    /**
     * Create or rotate a principal's self-service developer API credential
     * @param string $id
     * @throws \Logres\Generated\Exception\SetPrincipalDeveloperCredentialDefaultException
     *
     * @return null|\Logres\Generated\Model\SetDeveloperCredentialResponse|\Logres\Generated\Model\ErrorModel
     */
    public function setPrincipalDeveloperCredential(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetPrincipalDeveloperCredential($id));
    }
    /**
     * Clear a user's two-factor methods (forces re-enrollment)
     * @param string $id
     * @throws \Logres\Generated\Exception\ResetPrincipalTwoFactorDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function resetPrincipalTwoFactor(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ResetPrincipalTwoFactor($id));
    }
    /**
     * Reset a user's password
     * @param string $id
     * @param null|\Logres\Generated\Model\ResetPasswordRequest $requestBody
     * @throws \Logres\Generated\Exception\ResetPrincipalPasswordDefaultException
     *
     * @return null|\Logres\Generated\Model\ResetPasswordResponse|\Logres\Generated\Model\ErrorModel
     */
    public function resetPrincipalPassword(string $id, ?\Logres\Generated\Model\ResetPasswordRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ResetPrincipalPassword($id, $requestBody));
    }
    /**
     * List a principal's assigned roles
     * @param string $id
     * @throws \Logres\Generated\Exception\ListPrincipalRolesDefaultException
     *
     * @return null|\Logres\Generated\Model\PrincipalRoleListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listPrincipalRoles(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPrincipalRoles($id));
    }
    /**
     * Add a single role to a principal
     * @param string $id
     * @param null|\Logres\Generated\Model\AddRoleRequest $requestBody
     * @throws \Logres\Generated\Exception\AddPrincipalRoleDefaultException
     *
     * @return null|\Logres\Generated\Model\PrincipalResponse|\Logres\Generated\Model\ErrorModel
     */
    public function addPrincipalRole(string $id, ?\Logres\Generated\Model\AddRoleRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AddPrincipalRole($id, $requestBody));
    }
    /**
     * Assign roles to a principal (replaces full set)
     * @param string $id
     * @param null|\Logres\Generated\Model\AssignPrincipalRolesRequest $requestBody
     * @throws \Logres\Generated\Exception\AssignPrincipalRolesDefaultException
     *
     * @return null|\Logres\Generated\Model\RolesAssignedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function assignPrincipalRoles(string $id, ?\Logres\Generated\Model\AssignPrincipalRolesRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AssignPrincipalRoles($id, $requestBody));
    }
    /**
     * Remove a single role from a principal
     * @param string $id
     * @param string $role
     * @throws \Logres\Generated\Exception\RemovePrincipalRoleDefaultException
     *
     * @return null|\Logres\Generated\Model\PrincipalResponse|\Logres\Generated\Model\ErrorModel
     */
    public function removePrincipalRole(string $id, string $role)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RemovePrincipalRole($id, $role));
    }
    /**
     * Send a password-reset email to a user
     * @param string $id
     * @param null|\Logres\Generated\Model\SendPasswordResetInputBody $requestBody
     * @throws \Logres\Generated\Exception\SendPrincipalPasswordResetDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function sendPrincipalPasswordReset(string $id, ?\Logres\Generated\Model\SendPasswordResetInputBody $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SendPrincipalPasswordReset($id, $requestBody));
    }
    /**
     * Get when a principal (or a role it holds) last changed — used by SDKs to detect a revoked/changed session
     * @param string $id
     * @throws \Logres\Generated\Exception\GetPrincipalVersionDefaultException
     *
     * @return null|\Logres\Generated\Model\PrincipalVersionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getPrincipalVersion(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetPrincipalVersion($id));
    }
    /**
     * List processes
     * @param array{
     *    "application"?: string,
     *    "subdomain"?: string,
     *    "status"?: string,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListProcessesDefaultException
     *
     * @return null|\Logres\Generated\Model\ProcessListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listProcesses(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListProcesses($queryParameters));
    }
    /**
     * Create a process
     * @param null|\Logres\Generated\Model\CreateProcessRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateProcessDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createProcess(?\Logres\Generated\Model\CreateProcessRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateProcess($requestBody));
    }
    /**
     * Get a process by code
     * @param string $code
     * @throws \Logres\Generated\Exception\GetProcessByCodeDefaultException
     *
     * @return null|\Logres\Generated\Model\ProcessResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getProcessByCode(string $code)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetProcessByCode($code));
    }
    /**
     * Sync processes (SDK alias; applicationCode in the body)
     * @param null|\Logres\Generated\Model\SyncProcessesByBodyRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Remove API/CODE processes not in the list
     * } $queryParameters
     * @throws \Logres\Generated\Exception\SyncProcessesByBodyDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel
     */
    public function syncProcessesByBody(?\Logres\Generated\Model\SyncProcessesByBodyRequest $requestBody = null, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncProcessesByBody($requestBody, $queryParameters));
    }
    /**
     * Delete a process
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteProcessDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteProcess(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteProcess($id));
    }
    /**
     * Get a process by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetProcessDefaultException
     *
     * @return null|\Logres\Generated\Model\ProcessResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getProcess(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetProcess($id));
    }
    /**
     * Update a process
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateProcessRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateProcessDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateProcess(string $id, ?\Logres\Generated\Model\UpdateProcessRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateProcess($id, $requestBody));
    }
    /**
     * Archive a process
     * @param string $id
     * @throws \Logres\Generated\Exception\ArchiveProcessDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function archiveProcess(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ArchiveProcess($id));
    }
    /**
     * List pending lost-device reset requests for your client(s)
     * @throws \Logres\Generated\Exception\ListResetApprovalsDefaultException
     *
     * @return null|\Logres\Generated\Model\ListOutputBody|\Logres\Generated\Model\ErrorModel
     */
    public function listResetApprovals()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListResetApprovals());
    }
    /**
     * Approve a lost-device reset (emails the user a reset link)
     * @param string $id
     * @throws \Logres\Generated\Exception\ApproveResetApprovalDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function approveResetApproval(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ApproveResetApproval($id));
    }
    /**
     * Deny a lost-device reset request
     * @param string $id
     * @throws \Logres\Generated\Exception\DenyResetApprovalDefaultException
     *
     * @return null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel
     */
    public function denyResetApproval(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DenyResetApproval($id));
    }
    /**
     * List roles
     * @throws \Logres\Generated\Exception\ListRolesDefaultException
     *
     * @return null|\Logres\Generated\Model\RoleListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listRoles()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListRoles());
    }
    /**
     * Create a role
     * @param null|\Logres\Generated\Model\CreateRoleRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateRoleDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createRole(?\Logres\Generated\Model\CreateRoleRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateRole($requestBody));
    }
    /**
     * List roles for an application
     * @param string $applicationId
     * @throws \Logres\Generated\Exception\GetRolesByApplicationDefaultException
     *
     * @return null|\Logres\Generated\Model\RoleResponse[]|\Logres\Generated\Model\ErrorModel
     */
    public function getRolesByApplication(string $applicationId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetRolesByApplication($applicationId));
    }
    /**
     * Get a role by name (code)
     * @param string $code
     * @throws \Logres\Generated\Exception\GetRoleByCodeDefaultException
     *
     * @return null|\Logres\Generated\Model\RoleResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getRoleByCode(string $code)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetRoleByCode($code));
    }
    /**
     * List roles by source (CODE | DATABASE | SDK)
     * @param string $source
     * @throws \Logres\Generated\Exception\GetRolesBySourceDefaultException
     *
     * @return null|\Logres\Generated\Model\RoleResponse[]|\Logres\Generated\Model\ErrorModel
     */
    public function getRolesBySource(string $source)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetRolesBySource($source));
    }
    /**
     * List distinct application codes used by roles
     * @throws \Logres\Generated\Exception\GetRoleApplicationFiltersDefaultException
     *
     * @return null|\Logres\Generated\Model\ApplicationFilterListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getRoleApplicationFilters()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetRoleApplicationFilters());
    }
    /**
     * List the platform permission catalog
     * @throws \Logres\Generated\Exception\ListPermissionsDefaultException
     *
     * @return null|\Logres\Generated\Model\PermissionListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listPermissions()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPermissions());
    }
    /**
     * Delete a permission from the catalog
     * @param string $permission
     * @throws \Logres\Generated\Exception\DeletePermissionDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deletePermission(string $permission)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeletePermission($permission));
    }
    /**
     * Get a single permission catalog entry
     * @param string $permission
     * @throws \Logres\Generated\Exception\GetPermissionDefaultException
     *
     * @return null|\Logres\Generated\Model\PermissionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getPermission(string $permission)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetPermission($permission));
    }
    /**
     * Delete a role
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteRoleDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteRole(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteRole($id));
    }
    /**
     * Get a role by id
     * @param string $id Role id (TSID)
     * @throws \Logres\Generated\Exception\GetRoleDefaultException
     *
     * @return null|\Logres\Generated\Model\RoleResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getRole(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetRole($id));
    }
    /**
     * Update a role
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateRoleRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateRoleDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateRole(string $id, ?\Logres\Generated\Model\UpdateRoleRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateRole($id, $requestBody));
    }
    /**
     * List permissions granted to a role
     * @param string $roleName
     * @throws \Logres\Generated\Exception\ListRolePermissionsDefaultException
     *
     * @return null|\Logres\Generated\Model\RolePermissionListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listRolePermissions(string $roleName)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListRolePermissions($roleName));
    }
    /**
     * Grant a permission to a role (SDK; permission in body)
     * @param string $roleName
     * @param null|\Logres\Generated\Model\GrantPermissionRequest $requestBody
     * @throws \Logres\Generated\Exception\GrantRolePermissionByBodyDefaultException
     *
     * @return null|\Logres\Generated\Model\RoleResponse|\Logres\Generated\Model\ErrorModel
     */
    public function grantRolePermissionByBody(string $roleName, ?\Logres\Generated\Model\GrantPermissionRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GrantRolePermissionByBody($roleName, $requestBody));
    }
    /**
     * Revoke a permission from a role
     * @param string $roleName
     * @param string $permission
     * @throws \Logres\Generated\Exception\RevokeRolePermissionDefaultException
     *
     * @return null|\Logres\Generated\Model\RoleResponse|\Logres\Generated\Model\ErrorModel
     */
    public function revokeRolePermission(string $roleName, string $permission)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokeRolePermission($roleName, $permission));
    }
    /**
     * Grant a permission to a role
     * @param string $roleName
     * @param string $permission
     * @throws \Logres\Generated\Exception\GrantRolePermissionDefaultException
     *
     * @return null|\Logres\Generated\Model\RoleResponse|\Logres\Generated\Model\ErrorModel
     */
    public function grantRolePermission(string $roleName, string $permission)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GrantRolePermission($roleName, $permission));
    }
    /**
     * List scheduled jobs
     * @param array{
     *    "status"?: string,
     *    "clientId"?: string,
     *    "search"?: string,
     *    "page"?: int,
     *    "size"?: int,
     *    "limit"?: int,
     *    "pageSize"?: int,
     *    "page_size"?: int,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListScheduledJobsDefaultException
     *
     * @return null|\Logres\Generated\Model\OffsetPageScheduledJobResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listScheduledJobs(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListScheduledJobs($queryParameters));
    }
    /**
     * Create a scheduled job
     * @param null|\Logres\Generated\Model\CreateScheduledJobRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateScheduledJobDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createScheduledJob(?\Logres\Generated\Model\CreateScheduledJobRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateScheduledJob($requestBody));
    }
    /**
     * Get a scheduled job by code
     * @param string $code
     * @param array{
     *    "clientId"?: string, //Optional client scope; omit for platform-scoped lookup
     * } $queryParameters
     * @throws \Logres\Generated\Exception\GetScheduledJobByCodeDefaultException
     *
     * @return null|\Logres\Generated\Model\ScheduledJobResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getScheduledJobByCode(string $code, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetScheduledJobByCode($code, $queryParameters));
    }
    /**
     * Get a single scheduled-job instance
     * @param string $instanceId
     * @throws \Logres\Generated\Exception\GetScheduledJobInstanceDefaultException
     *
     * @return null|\Logres\Generated\Model\ScheduledJobInstanceResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getScheduledJobInstance(string $instanceId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetScheduledJobInstance($instanceId));
    }
    /**
     * Mark a scheduled-job instance as completed
     * @param string $instanceId
     * @param null|\Logres\Generated\Model\CompleteInstanceRequest $requestBody
     * @throws \Logres\Generated\Exception\CompleteScheduledJobInstanceDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function completeScheduledJobInstance(string $instanceId, ?\Logres\Generated\Model\CompleteInstanceRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CompleteScheduledJobInstance($instanceId, $requestBody));
    }
    /**
     * Append a log entry to an instance
     * @param string $instanceId
     * @param null|\Logres\Generated\Model\WriteInstanceLogRequest $requestBody
     * @throws \Logres\Generated\Exception\WriteScheduledJobInstanceLogDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function writeScheduledJobInstanceLog(string $instanceId, ?\Logres\Generated\Model\WriteInstanceLogRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\WriteScheduledJobInstanceLog($instanceId, $requestBody));
    }
    /**
     * List log entries for an instance
     * @param string $instanceId
     * @throws \Logres\Generated\Exception\ListScheduledJobInstanceLogsDefaultException
     *
     * @return null|\Logres\Generated\Model\ScheduledJobInstanceLogResponse[]|\Logres\Generated\Model\ErrorModel
     */
    public function listScheduledJobInstanceLogs(string $instanceId)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListScheduledJobInstanceLogs($instanceId));
    }
    /**
     * Delete a scheduled job
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteScheduledJobDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteScheduledJob(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteScheduledJob($id));
    }
    /**
     * Get a scheduled job by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetScheduledJobDefaultException
     *
     * @return null|\Logres\Generated\Model\ScheduledJobResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getScheduledJob(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetScheduledJob($id));
    }
    /**
     * Update a scheduled job
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateScheduledJobRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateScheduledJobDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateScheduledJob(string $id, ?\Logres\Generated\Model\UpdateScheduledJobRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateScheduledJob($id, $requestBody));
    }
    /**
     * Archive a scheduled job
     * @param string $id
     * @throws \Logres\Generated\Exception\ArchiveScheduledJobDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function archiveScheduledJob(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ArchiveScheduledJob($id));
    }
    /**
     * Fire a scheduled job immediately
     * @param string $id
     * @param null|\Logres\Generated\Model\FireNowRequest $requestBody
     * @throws \Logres\Generated\Exception\FireScheduledJobNowDefaultException
     *
     * @return null|\Logres\Generated\Model\FireNowResponse|\Logres\Generated\Model\ErrorModel
     */
    public function fireScheduledJobNow(string $id, ?\Logres\Generated\Model\FireNowRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\FireScheduledJobNow($id, $requestBody));
    }
    /**
     * List firings for a scheduled job
     * @param string $id
     * @param array{
     *    "status"?: string,
     *    "page"?: int,
     *    "size"?: int,
     *    "limit"?: int,
     *    "pageSize"?: int,
     *    "page_size"?: int,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListScheduledJobInstancesDefaultException
     *
     * @return null|\Logres\Generated\Model\OffsetPageScheduledJobInstanceResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listScheduledJobInstances(string $id, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListScheduledJobInstances($id, $queryParameters));
    }
    /**
     * Pause a scheduled job
     * @param string $id
     * @throws \Logres\Generated\Exception\PauseScheduledJobDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function pauseScheduledJob(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PauseScheduledJob($id));
    }
    /**
     * Resume a scheduled job
     * @param string $id
     * @throws \Logres\Generated\Exception\ResumeScheduledJobDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function resumeScheduledJob(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ResumeScheduledJob($id));
    }
    /**
     * List service accounts
     * @throws \Logres\Generated\Exception\ListServiceAccountsDefaultException
     *
     * @return null|\Logres\Generated\Model\ServiceAccountListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listServiceAccounts()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListServiceAccounts());
    }
    /**
     * Create a service account
     * @param null|\Logres\Generated\Model\CreateServiceAccountRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateServiceAccountDefaultException
     *
     * @return null|\Logres\Generated\Model\CreateServiceAccountResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createServiceAccount(?\Logres\Generated\Model\CreateServiceAccountRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateServiceAccount($requestBody));
    }
    /**
     * Get a service account by code
     * @param string $code
     * @throws \Logres\Generated\Exception\GetServiceAccountByCodeDefaultException
     *
     * @return null|\Logres\Generated\Model\ServiceAccountResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getServiceAccountByCode(string $code)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetServiceAccountByCode($code));
    }
    /**
     * Delete a service account
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteServiceAccountDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteServiceAccount(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteServiceAccount($id));
    }
    /**
     * Get a service account by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetServiceAccountDefaultException
     *
     * @return null|\Logres\Generated\Model\ServiceAccountResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getServiceAccount(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetServiceAccount($id));
    }
    /**
     * Update a service account
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateServiceAccountRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateServiceAccountDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateServiceAccount(string $id, ?\Logres\Generated\Model\UpdateServiceAccountRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateServiceAccount($id, $requestBody));
    }
    /**
     * Switch off publishing; the published parameters are deleted
     * @param string $id
     * @throws \Logres\Generated\Exception\DisableServiceAccountCredentialPublicationDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function disableServiceAccountCredentialPublication(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableServiceAccountCredentialPublication($id));
    }
    /**
     * Read whether and where a service account's credentials are published
     * @param string $id
     * @throws \Logres\Generated\Exception\GetServiceAccountCredentialPublicationDefaultException
     *
     * @return null|\Logres\Generated\Model\PublicationResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getServiceAccountCredentialPublication(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetServiceAccountCredentialPublication($id));
    }
    /**
     * Switch on publishing a service account's credentials to the configured store
     * @param string $id
     * @param null|\Logres\Generated\Model\EnableRequest $requestBody
     * @throws \Logres\Generated\Exception\EnableServiceAccountCredentialPublicationDefaultException
     *
     * @return null|\Logres\Generated\Model\PublicationResponse|\Logres\Generated\Model\ErrorModel
     */
    public function enableServiceAccountCredentialPublication(string $id, ?\Logres\Generated\Model\EnableRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableServiceAccountCredentialPublication($id, $requestBody));
    }
    /**
     * Retry the waiting publishes now
     * @param string $id
     * @throws \Logres\Generated\Exception\RetryServiceAccountCredentialPublicationDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function retryServiceAccountCredentialPublication(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RetryServiceAccountCredentialPublication($id));
    }
    /**
     * Deactivate a service account
     * @param string $id
     * @throws \Logres\Generated\Exception\DeactivateServiceAccountDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deactivateServiceAccount(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeactivateServiceAccount($id));
    }
    /**
     * Regenerate a service account's auth token
     * @param string $id
     * @throws \Logres\Generated\Exception\RegenerateServiceAccountAuthTokenRegenerateAuthTokenDefaultException
     *
     * @return null|\Logres\Generated\Model\RegenerateAuthTokenResponse|\Logres\Generated\Model\ErrorModel
     */
    public function regenerateServiceAccountAuthTokenRegenerateAuthToken(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RegenerateServiceAccountAuthTokenRegenerateAuthToken($id));
    }
    /**
     * Regenerate a service account's signing secret
     * @param string $id
     * @throws \Logres\Generated\Exception\RegenerateServiceAccountSigningSecretRegenerateSecretDefaultException
     *
     * @return null|\Logres\Generated\Model\RegenerateSigningSecretResponse|\Logres\Generated\Model\ErrorModel
     */
    public function regenerateServiceAccountSigningSecretRegenerateSecret(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RegenerateServiceAccountSigningSecretRegenerateSecret($id));
    }
    /**
     * Regenerate a service account's signing secret
     * @param string $id
     * @throws \Logres\Generated\Exception\RegenerateServiceAccountSigningSecretRegenerateSigningSecretDefaultException
     *
     * @return null|\Logres\Generated\Model\RegenerateSigningSecretResponse|\Logres\Generated\Model\ErrorModel
     */
    public function regenerateServiceAccountSigningSecretRegenerateSigningSecret(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RegenerateServiceAccountSigningSecretRegenerateSigningSecret($id));
    }
    /**
     * Regenerate a service account's auth token
     * @param string $id
     * @throws \Logres\Generated\Exception\RegenerateServiceAccountAuthTokenRegenerateTokenDefaultException
     *
     * @return null|\Logres\Generated\Model\RegenerateAuthTokenResponse|\Logres\Generated\Model\ErrorModel
     */
    public function regenerateServiceAccountAuthTokenRegenerateToken(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RegenerateServiceAccountAuthTokenRegenerateToken($id));
    }
    /**
     * List a service account's roles
     * @param string $id
     * @throws \Logres\Generated\Exception\ListServiceAccountRolesDefaultException
     *
     * @return null|\Logres\Generated\Model\ServiceAccountRoleListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listServiceAccountRoles(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListServiceAccountRoles($id));
    }
    /**
     * Assign roles to a service account
     * @param string $id
     * @param null|\Logres\Generated\Model\AssignRolesRequest $requestBody
     * @throws \Logres\Generated\Exception\AssignServiceAccountRolesDefaultException
     *
     * @return null|\Logres\Generated\Model\ServiceAccountRolesAssignedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function assignServiceAccountRoles(string $id, ?\Logres\Generated\Model\AssignRolesRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AssignServiceAccountRoles($id, $requestBody));
    }
    /**
     * Mint a short-lived bearer token for the service account (anchor-only, audited)
     * @param string $id
     * @throws \Logres\Generated\Exception\MintServiceAccountTokenDefaultException
     *
     * @return null|\Logres\Generated\Model\ServiceAccountTokenResponse|\Logres\Generated\Model\ErrorModel
     */
    public function mintServiceAccountToken(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\MintServiceAccountToken($id));
    }
    /**
     * List subscriptions
     * @param array{
     *    "status"?: string,
     *    "clientId"?: string,
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListSubscriptionsDefaultException
     *
     * @return null|\Logres\Generated\Model\SubscriptionListResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listSubscriptions(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListSubscriptions($queryParameters));
    }
    /**
     * Create a subscription
     * @param null|\Logres\Generated\Model\CreateSubscriptionRequest $requestBody
     * @throws \Logres\Generated\Exception\CreateSubscriptionDefaultException
     *
     * @return null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel
     */
    public function createSubscription(?\Logres\Generated\Model\CreateSubscriptionRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateSubscription($requestBody));
    }
    /**
     * Delete a subscription
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteSubscriptionDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteSubscription(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteSubscription($id));
    }
    /**
     * Get a subscription by id
     * @param string $id
     * @throws \Logres\Generated\Exception\GetSubscriptionDefaultException
     *
     * @return null|\Logres\Generated\Model\SubscriptionResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getSubscription(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetSubscription($id));
    }
    /**
     * Update a subscription
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateSubscriptionRequest $requestBody
     * @throws \Logres\Generated\Exception\UpdateSubscriptionDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function updateSubscription(string $id, ?\Logres\Generated\Model\UpdateSubscriptionRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateSubscription($id, $requestBody));
    }
    /**
     * Disable a subscription (no jobs are made)
     * @param string $id
     * @throws \Logres\Generated\Exception\DisableSubscriptionDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function disableSubscription(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableSubscription($id));
    }
    /**
     * Enable a disabled subscription
     * @param string $id
     * @throws \Logres\Generated\Exception\EnableSubscriptionDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function enableSubscription(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableSubscription($id));
    }
    /**
     * Pause a subscription (its jobs are made and held)
     * @param string $id
     * @throws \Logres\Generated\Exception\PauseSubscriptionDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function pauseSubscription(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PauseSubscription($id));
    }
    /**
     * Resume a paused subscription
     * @param string $id
     * @throws \Logres\Generated\Exception\ResumeSubscriptionDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function resumeSubscription(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ResumeSubscription($id));
    }
    /**
     * List usage adjustments
     * @param array{
     *    "clientId"?: string, //Only this client's (its id or identifier)
     *    "period"?: string, //Only those landed on this month's statement, YYYY-MM
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListUsageAdjustmentsDefaultException
     *
     * @return null|\Logres\Generated\Model\AdjustmentsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listUsageAdjustments(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListUsageAdjustments($queryParameters));
    }
    /**
     * Record a usage adjustment
     * @param null|\Logres\Generated\Model\AdjustmentRequest $requestBody
     * @throws \Logres\Generated\Exception\RecordUsageAdjustmentDefaultException
     *
     * @return null|\Logres\Generated\Model\AdjustmentResponse|\Logres\Generated\Model\ErrorModel
     */
    public function recordUsageAdjustment(?\Logres\Generated\Model\AdjustmentRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RecordUsageAdjustment($requestBody));
    }
    /**
     * Record usage (the outbox processor's USAGE rows; counted once, attributed to the instant it happened)
     * @param null|\Logres\Generated\Model\UsageBatchRequest $requestBody
     * @throws \Logres\Generated\Exception\IngestUsageDefaultException
     *
     * @return null|\Logres\Generated\Model\UsageBatchResponse|\Logres\Generated\Model\ErrorModel
     */
    public function ingestUsage(?\Logres\Generated\Model\UsageBatchRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestUsage($requestBody));
    }
    /**
     * Check a client's quota on a meter before the work (an application's own meters and the clients it serves)
     * @param null|\Logres\Generated\Model\CheckRequest $requestBody
     * @throws \Logres\Generated\Exception\CheckUsageDefaultException
     *
     * @return null|\Logres\Generated\Model\CheckResponse|\Logres\Generated\Model\ErrorModel
     */
    public function checkUsage(?\Logres\Generated\Model\CheckRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CheckUsage($requestBody));
    }
    /**
     * List the synced meters
     * @param array{
     *    "application"?: string, //Only this application's meters (its code)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListUsageMetersDefaultException
     *
     * @return null|\Logres\Generated\Model\MetersResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listUsageMeters(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListUsageMeters($queryParameters));
    }
    /**
     * List quotas
     * @param array{
     *    "clientId"?: string, //Only this client's quotas (its id or identifier)
     *    "meter"?: string, //Only this meter's quotas (its code)
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListUsageQuotasDefaultException
     *
     * @return null|\Logres\Generated\Model\QuotasResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listUsageQuotas(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListUsageQuotas($queryParameters));
    }
    /**
     * Set a client's quota on a meter
     * @param null|\Logres\Generated\Model\SetQuotaRequest $requestBody
     * @throws \Logres\Generated\Exception\SetUsageQuotaDefaultException
     *
     * @return null|\Logres\Generated\Model\QuotaSetResponse|\Logres\Generated\Model\ErrorModel
     */
    public function setUsageQuota(?\Logres\Generated\Model\SetQuotaRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetUsageQuota($requestBody));
    }
    /**
     * Remove a quota
     * @param string $id
     * @throws \Logres\Generated\Exception\RemoveUsageQuotaDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function removeUsageQuota(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RemoveUsageQuota($id));
    }
    /**
     * List closed usage statements
     * @param array{
     *    "clientId"?: string, //Only this client's (its id or identifier)
     *    "period"?: string, //Only this month's, YYYY-MM
     * } $queryParameters
     * @throws \Logres\Generated\Exception\ListUsageStatementsDefaultException
     *
     * @return null|\Logres\Generated\Model\StatementsResponse|\Logres\Generated\Model\ErrorModel
     */
    public function listUsageStatements(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListUsageStatements($queryParameters));
    }
    /**
     * Get a client's usage statement of a month (open, closing or closed)
     * @param string $clientId The client's id or identifier
     * @param string $period YYYY-MM
     * @throws \Logres\Generated\Exception\GetUsageStatementDefaultException
     *
     * @return null|\Logres\Generated\Model\StatementResponse|\Logres\Generated\Model\ErrorModel
     */
    public function getUsageStatement(string $clientId, string $period)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetUsageStatement($clientId, $period));
    }
    /**
     * Get a client's usage statement of a month as CSV
     * @param string $clientId The client's id or identifier
     * @param string $period YYYY-MM
     * @param array $accept Accept content header application/json|text/csv
     * @throws \Logres\Generated\Exception\GetUsageStatementCsvDefaultException
     *
     * @return null|string|\Logres\Generated\Model\ErrorModel
     */
    public function getUsageStatementCsv(string $clientId, string $period, array $accept = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetUsageStatementCsv($clientId, $period, $accept));
    }
    /**
     * Begin a WebAuthn authentication ceremony
     * @param null|\Logres\Generated\Model\AuthenticateBeginRequest $requestBody
     * @throws \Logres\Generated\Exception\WebauthnAuthenticateBeginDefaultException
     *
     * @return null|\Logres\Generated\Model\AuthenticateBeginResponse|\Logres\Generated\Model\ErrorModel
     */
    public function webauthnAuthenticateBegin(?\Logres\Generated\Model\AuthenticateBeginRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\WebauthnAuthenticateBegin($requestBody));
    }
    /**
     * Complete a WebAuthn authentication ceremony
     * @param null|\Logres\Generated\Model\AuthenticateCompleteRequest $requestBody
     * @throws \Logres\Generated\Exception\WebauthnAuthenticateCompleteDefaultException
     *
     * @return null|\Logres\Generated\Model\WebauthnAuthenticateCompleteResponse|\Logres\Generated\Model\ErrorModel
     */
    public function webauthnAuthenticateComplete(?\Logres\Generated\Model\AuthenticateCompleteRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\WebauthnAuthenticateComplete($requestBody));
    }
    /**
     * List the current user's WebAuthn credentials
     * @throws \Logres\Generated\Exception\ListWebauthnCredentialsDefaultException
     *
     * @return null|\Logres\Generated\Model\WebauthnCredentialSummary[]|\Logres\Generated\Model\ErrorModel
     */
    public function listWebauthnCredentials()
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListWebauthnCredentials());
    }
    /**
     * Revoke a WebAuthn credential
     * @param string $id
     * @throws \Logres\Generated\Exception\DeleteWebauthnCredentialDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function deleteWebauthnCredential(string $id)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteWebauthnCredential($id));
    }
    /**
     * Begin a WebAuthn registration ceremony
     * @param null|\Logres\Generated\Model\RegisterBeginRequest $requestBody
     * @throws \Logres\Generated\Exception\WebauthnRegisterBeginDefaultException
     *
     * @return null|\Logres\Generated\Model\RegisterBeginResponse|\Logres\Generated\Model\ErrorModel
     */
    public function webauthnRegisterBegin(?\Logres\Generated\Model\RegisterBeginRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\WebauthnRegisterBegin($requestBody));
    }
    /**
     * Complete a WebAuthn registration ceremony
     * @param null|\Logres\Generated\Model\RegisterCompleteRequest $requestBody
     * @throws \Logres\Generated\Exception\WebauthnRegisterCompleteDefaultException
     *
     * @return null|\Logres\Generated\Model\RegisterCompleteResponse|\Logres\Generated\Model\ErrorModel
     */
    public function webauthnRegisterComplete(?\Logres\Generated\Model\RegisterCompleteRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\WebauthnRegisterComplete($requestBody));
    }
    /**
     * Download a function artifact by digest (function-runner role only)
     * @param string $digest Lowercase hex sha256 of the artifact (64 characters)
     * @throws \Logres\Generated\Exception\GetFunctionRunnerArtifactDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function getFunctionRunnerArtifact(string $digest)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFunctionRunnerArtifact($digest));
    }
    /**
     * A function pool's desired state (long-poll; function-runner role only)
     * @param array{
     *    "pool": string, //The runner pool to fetch desired state for
     *    "wait"?: int, //Seconds to hold the request open for a change, capped at control.MaxWait
     *    "runtimes"?: string, //Comma-separated runtimes the runner can run (for example wasm,js). Only versions of these runtimes are returned. Absent means wasm,js.
     * } $queryParameters
     * @param array{
     *    "If-None-Match"?: string,
     * } $headerParameters
     * @throws \Logres\Generated\Exception\GetFunctionRunnerDesiredDefaultException
     *
     * @return null|\Logres\Generated\Model\Desired|\Logres\Generated\Model\ErrorModel
     */
    public function getFunctionRunnerDesired(array $queryParameters, array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFunctionRunnerDesired($queryParameters, $headerParameters));
    }
    /**
     * Create a dispatch job on a function's behalf (function-runner role only)
     * @param null|\Logres\Generated\Model\DispatchRequest $requestBody
     * @throws \Logres\Generated\Exception\PostFunctionRunnerDispatchJobDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchResponse|\Logres\Generated\Model\ErrorModel
     */
    public function postFunctionRunnerDispatchJob(?\Logres\Generated\Model\DispatchRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PostFunctionRunnerDispatchJob($requestBody));
    }
    /**
     * Emit an event on a function's behalf (function-runner role only)
     * @param null|\Logres\Generated\Model\EmitRequest $requestBody
     * @throws \Logres\Generated\Exception\PostFunctionRunnerEventDefaultException
     *
     * @return null|\Logres\Generated\Model\EmitResponse|\Logres\Generated\Model\ErrorModel
     */
    public function postFunctionRunnerEvent(?\Logres\Generated\Model\EmitRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PostFunctionRunnerEvent($requestBody));
    }
    /**
     * A function runner's heartbeat report (function-runner role only)
     * @param null|\Logres\Generated\Model\Heartbeat $requestBody
     * @throws \Logres\Generated\Exception\PostFunctionRunnerHeartbeatDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    public function postFunctionRunnerHeartbeat(?\Logres\Generated\Model\Heartbeat $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PostFunctionRunnerHeartbeat($requestBody));
    }
    /**
     * Mint the application's service account token for a function that declares platformToken (function-runner role only)
     * @param null|\Logres\Generated\Model\FunctionTokenRequest $requestBody
     * @throws \Logres\Generated\Exception\PostFunctionRunnerTokenDefaultException
     *
     * @return null|\Logres\Generated\Model\FunctionTokenResponse|\Logres\Generated\Model\ErrorModel
     */
    public function postFunctionRunnerToken(?\Logres\Generated\Model\FunctionTokenRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PostFunctionRunnerToken($requestBody));
    }
    /**
     * Ship trace records captured by a function runner (function-runner role only)
     * @param null|\Logres\Generated\Model\TraceBatch $requestBody
     * @throws \Logres\Generated\Exception\PostFunctionRunnerTraceLogDefaultException
     *
     * @return null|\Logres\Generated\Model\TraceAck|\Logres\Generated\Model\ErrorModel
     */
    public function postFunctionRunnerTraceLog(?\Logres\Generated\Model\TraceBatch $requestBody = null)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PostFunctionRunnerTraceLog($requestBody));
    }
    /**
     * @param list<callable(\Symfony\Contracts\HttpClient\HttpClientInterface): \Symfony\Contracts\HttpClient\HttpClientInterface> $additionalPlugins HttpClientInterface decorator factories, applied left-to-right after the server URL decorator
     * @param list<\Symfony\Component\Serializer\Normalizer\NormalizerInterface|\Symfony\Component\Serializer\Normalizer\DenormalizerInterface> $additionalNormalizers
     */
    public static function create(?\Symfony\Contracts\HttpClient\HttpClientInterface $httpClient = null, array $additionalPlugins = [], array $additionalNormalizers = [])
    {
        if (null === $httpClient) {
            $httpClient = \Symfony\Component\HttpClient\HttpClient::create();
        }
        $plugins = [];
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        foreach ($plugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Logres\Generated\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Logres\Generated\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}