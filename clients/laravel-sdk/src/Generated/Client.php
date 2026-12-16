<?php

namespace Logres\Generated;

class Client extends \Logres\Generated\Runtime\Client\Client
{
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AnchorDomainListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listAnchorDomains(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListAnchorDomains(), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateAnchorDomainRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createAnchorDomain(?\Logres\Generated\Model\CreateAnchorDomainRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateAnchorDomain($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteAnchorDomain(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteAnchorDomain($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateAnchorDomainRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateAnchorDomain(string $id, ?\Logres\Generated\Model\UpdateAnchorDomainRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateAnchorDomain($id, $requestBody), $fetch);
    }
    /**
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\OffsetPageAppBinaryResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listAppBinaries(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListAppBinaries($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\PublishBinaryRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PublishBinaryResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function publishAppBinary(?\Logres\Generated\Model\PublishBinaryRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PublishAppBinary($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AppBinaryResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getAppBinary(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetAppBinary($id), $fetch);
    }
    /**
     * @param array{
     *    "applicationCode": string,
     *    "appKey": string,
     *    "platform": string,
     *    "channel": string,
     *    "runtimeVersion": string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AppBinaryCheckResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function checkAppBinaryForRuntimeVersion(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CheckAppBinaryForRuntimeVersion($queryParameters), $fetch);
    }
    /**
     * @param string $applicationCode
     * @param string $sha256 Lower-case hex SHA-256 of the file
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AppBinaryFileResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getAppBinaryFile(string $applicationCode, string $sha256, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetAppBinaryFile($applicationCode, $sha256), $fetch);
    }
    /**
     * The body is streamed to disk, its SHA-256 checked against the address, and the file parsed: it must be a well-formed APK signed with APK Signature Scheme v2 or v3. What it says about itself (package, version, runtime version, signing certificate) is recorded and is what a publish uses. Idempotent.
     * @param string $applicationCode
     * @param string $sha256 Lower-case hex SHA-256 of the body
     * @param null|string|resource|\Psr\Http\Message\StreamInterface $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AppBinaryFileResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function putAppBinaryFile(string $applicationCode, string $sha256, $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutAppBinaryFile($applicationCode, $sha256, $requestBody), $fetch);
    }
    /**
     * @param array{
     *    "applicationCode": string,
     *    "appKey"?: string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AppUpdateBranchesResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listAppUpdateBranches(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListAppUpdateBranches($queryParameters), $fetch);
    }
    /**
     * @param string $applicationCode
     * @param null|\Logres\Generated\Model\MissingFilesRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MissingFilesResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function findMissingAppUpdateFiles(string $applicationCode, ?\Logres\Generated\Model\MissingFilesRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\FindMissingAppUpdateFiles($applicationCode, $requestBody), $fetch);
    }
    /**
     * @param string $applicationCode
     * @param string $sha256 Lower-case hex SHA-256 of the body
     * @param null|string|resource|\Psr\Http\Message\StreamInterface $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FileStoredResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function putAppUpdateFile(string $applicationCode, string $sha256, $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutAppUpdateFile($applicationCode, $sha256, $requestBody), $fetch);
    }
    /**
     * @param array{
     *    "applicationCode": string,
     *    "appKey"?: string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AppInstallLinksResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listAppInstallLinks(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListAppInstallLinks($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateInstallLinkRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\InstallLinkWithTokenResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createAppInstallLink(?\Logres\Generated\Model\CreateInstallLinkRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateAppInstallLink($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function removeAppInstallLink(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RemoveAppInstallLink($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\InstallLinkWithTokenResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function replaceAppInstallLink(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ReplaceAppInstallLink($id), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\RollbackRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RollbackResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function rollbackAppUpdates(?\Logres\Generated\Model\RollbackRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RollbackAppUpdates($requestBody), $fetch);
    }
    /**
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\OffsetPageAppUpdateResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listAppUpdates(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListAppUpdates($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\PublishUpdateRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AppUpdateResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function publishAppUpdate(?\Logres\Generated\Model\PublishUpdateRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PublishAppUpdate($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AppUpdateDetailResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getAppUpdate(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetAppUpdate($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\RepublishRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AppUpdateResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function republishAppUpdate(string $id, ?\Logres\Generated\Model\RepublishRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RepublishAppUpdate($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\SetRolloutRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AppUpdateResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function setAppUpdateRollout(string $id, ?\Logres\Generated\Model\SetRolloutRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetAppUpdateRollout($id, $requestBody), $fetch);
    }
    /**
     * @param array{
     *    "type"?: string,
     *    "active"?: string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ApplicationListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listApplications(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListApplications($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateApplicationRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createApplication(?\Logres\Generated\Model\CreateApplicationRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateApplication($requestBody), $fetch);
    }
    /**
     * @param string $code
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ApplicationResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getApplicationByCode(string $code, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetApplicationByCode($code), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ApplicationRolesResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listApplicationRoles(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListApplicationRoles($id), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param string $offboardingId The offboarding's id (cof_...)
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ClaimOffboardingResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function claimClientOffboarding(string $appCode, string $offboardingId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ClaimClientOffboarding($appCode, $offboardingId), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param string $offboardingId The offboarding's id (cof_...)
     * @param null|\Logres\Generated\Model\ReportOffboardingRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ReportOffboardingResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function reportClientOffboarding(string $appCode, string $offboardingId, ?\Logres\Generated\Model\ReportOffboardingRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ReportClientOffboarding($appCode, $offboardingId, $requestBody), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ClientStateListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listClientStates(string $appCode, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListClientStates($appCode), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param string $clientId The client's id (clt_...)
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ClientStateResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getClientState(string $appCode, string $clientId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetClientState($appCode, $clientId), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncConnectionsRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Remove API/CODE connections not in the list
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncConnections(string $appCode, ?\Logres\Generated\Model\SyncConnectionsRequest $requestBody = null, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncConnections($appCode, $requestBody, $queryParameters), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncDispatchPoolsRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Archive pools not in the list
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncDispatchPools(string $appCode, ?\Logres\Generated\Model\SyncDispatchPoolsRequest $requestBody = null, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncDispatchPools($appCode, $requestBody, $queryParameters), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncDocsRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncAppDocs(string $appCode, ?\Logres\Generated\Model\SyncDocsRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncAppDocs($appCode, $requestBody), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncEventTypesRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Remove API-sourced event types not in the list
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncEventTypes(string $appCode, ?\Logres\Generated\Model\SyncEventTypesRequest $requestBody = null, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncEventTypes($appCode, $requestBody, $queryParameters), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ApplicationFlagListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listApplicationFeatureFlags(string $appCode, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListApplicationFeatureFlags($appCode), $fetch);
    }
    /**
     * Supports conditional GET with If-None-Match returning 304 Not Modified when the revision is unchanged.
     * @param string $appCode Application code
     * @param array{
     *    "If-None-Match"?: string, //ETag from a previous snapshot response; returns 304 when unchanged
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\Snapshot : \Psr\Http\Message\ResponseInterface)
     */
    public function getFeatureFlagSnapshot(string $appCode, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFeatureFlagSnapshot($appCode, $headerParameters), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncFlagsRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncFlagsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncFeatureFlags(string $appCode, ?\Logres\Generated\Model\SyncFlagsRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncFeatureFlags($appCode, $requestBody), $fetch);
    }
    /**
     * Server-Sent Events stream emitting `event: rev` frames (`data: {"revision":"..."}`) on connect and whenever the application's revision advances.
     * @param string $appCode Application code
     * @param array $accept Accept content header text/event-stream|application/json
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function watchFeatureFlags(string $appCode, string $fetch = self::FETCH_OBJECT, array $accept = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\WatchFeatureFlags($appCode, $accept), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param string $key Feature flag key
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteOrphanFeatureFlag(string $appCode, string $key, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteOrphanFeatureFlag($appCode, $key), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param string $key Feature flag key
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FlagDetailResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getFeatureFlag(string $appCode, string $key, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFeatureFlag($appCode, $key), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param string $key Feature flag key
     * @param null|\Logres\Generated\Model\UpdateFlagRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FlagDetailResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateFeatureFlag(string $appCode, string $key, ?\Logres\Generated\Model\UpdateFlagRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateFeatureFlag($appCode, $key, $requestBody), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param string $key Feature flag key
     * @param string $clientId Client ID (clt_...) or client identifier slug
     * @param array{
     *    "X-On-Behalf-Of"?: string, //Person the calling service account acts for, recorded in audit logs and domain events. Honoured only from service accounts.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteFeatureFlagClientOverride(string $appCode, string $key, string $clientId, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFeatureFlagClientOverride($appCode, $key, $clientId, $headerParameters), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param string $key Feature flag key
     * @param string $clientId Client ID (clt_...) or client identifier slug
     * @param null|\Logres\Generated\Model\SetClientOverrideRequest $requestBody
     * @param array{
     *    "X-On-Behalf-Of"?: string, //Person the calling service account acts for, recorded in audit logs and domain events. Honoured only from service accounts.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ClientOverrideResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function setFeatureFlagClientOverride(string $appCode, string $key, string $clientId, ?\Logres\Generated\Model\SetClientOverrideRequest $requestBody = null, array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetFeatureFlagClientOverride($appCode, $key, $clientId, $requestBody, $headerParameters), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param array{
     *    "status"?: string, //PENDING | EXPIRED; absent = both
     *    "page"?: int, //0-based page (default 0)
     *    "pageSize"?: int, //Page size (default 50, max 200)
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ApplicationInvitationList|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listApplicationInvitations(string $appCode, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListApplicationInvitations($appCode, $queryParameters), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function revokeApplicationInvitation(string $appCode, string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokeApplicationInvitation($appCode, $id), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param string $id The invited user's id
     * @param null|\Logres\Generated\Model\ResendInvitationRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ResendInvitationResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function resendApplicationInvitation(string $appCode, string $id, ?\Logres\Generated\Model\ResendInvitationRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ResendApplicationInvitation($appCode, $id, $requestBody), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncMailTypesRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncMailTypes(string $appCode, ?\Logres\Generated\Model\SyncMailTypesRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncMailTypes($appCode, $requestBody), $fetch);
    }
    /**
     * @param string $appCode
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MailSettings|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getMailSettings(string $appCode, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetMailSettings($appCode), $fetch);
    }
    /**
     * @param string $appCode
     * @param null|\Logres\Generated\Model\MailSettings $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function setMailSettings(string $appCode, ?\Logres\Generated\Model\MailSettings $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetMailSettings($appCode, $requestBody), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncMetersRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncMeters(string $appCode, ?\Logres\Generated\Model\SyncMetersRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncMeters($appCode, $requestBody), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncOpenapiRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncOpenApiSpecResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncOpenapi(string $appCode, ?\Logres\Generated\Model\SyncOpenapiRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncOpenapi($appCode, $requestBody), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncPrincipalsRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Strip SDK_SYNC roles from unlisted principals
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncPrincipals(string $appCode, ?\Logres\Generated\Model\SyncPrincipalsRequest $requestBody = null, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncPrincipals($appCode, $requestBody, $queryParameters), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncProcessesRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Remove API/CODE processes not in the list
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncProcesses(string $appCode, ?\Logres\Generated\Model\SyncProcessesRequest $requestBody = null, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncProcesses($appCode, $requestBody, $queryParameters), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PushSettingsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getPushSettings(string $appCode, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetPushSettings($appCode), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\PushSettings $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PushSettingsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function putPushSettings(string $appCode, ?\Logres\Generated\Model\PushSettings $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutPushSettings($appCode, $requestBody), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncPushRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PushSyncResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncPush(string $appCode, ?\Logres\Generated\Model\SyncPushRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncPush($appCode, $requestBody), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncResourcesRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncResources(string $appCode, ?\Logres\Generated\Model\SyncResourcesRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncResources($appCode, $requestBody), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncRolesRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Remove SDK roles not in the list
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncRoles(string $appCode, ?\Logres\Generated\Model\SyncRolesRequest $requestBody = null, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncRoles($appCode, $requestBody, $queryParameters), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncScheduledJobsRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncScheduledJobsResultResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncScheduledJobs(string $appCode, ?\Logres\Generated\Model\SyncScheduledJobsRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncScheduledJobs($appCode, $requestBody), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncSearchableKeysRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Remove the keys this application's sync created (source API) that are not in the list; keys declared in the console are never removed
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncSearchableKeysResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncSearchableKeys(string $appCode, ?\Logres\Generated\Model\SyncSearchableKeysRequest $requestBody = null, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncSearchableKeys($appCode, $requestBody, $queryParameters), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncSubscriptionsRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Remove API/CODE subscriptions not in the list
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncSubscriptions(string $appCode, ?\Logres\Generated\Model\SyncSubscriptionsRequest $requestBody = null, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncSubscriptions($appCode, $requestBody, $queryParameters), $fetch);
    }
    /**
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ApplicationUserList|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listApplicationUsers(string $appCode, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListApplicationUsers($appCode, $queryParameters), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\InviteApplicationUserRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\InviteApplicationUserResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function inviteApplicationUser(string $appCode, ?\Logres\Generated\Model\InviteApplicationUserRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\InviteApplicationUser($appCode, $requestBody), $fetch);
    }
    /**
     * @param string $appCode Application code
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ApplicationUser|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getApplicationUser(string $appCode, string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetApplicationUser($appCode, $id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteApplication(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteApplication($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ApplicationResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getApplication(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetApplication($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateApplicationRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateApplication(string $id, ?\Logres\Generated\Model\UpdateApplicationRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateApplication($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ApplicationResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function activateApplication(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivateApplication($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ClientConfigListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listApplicationClientConfigs(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListApplicationClientConfigs($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $clientId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ClientConfigResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getApplicationClientConfig(string $id, string $clientId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetApplicationClientConfig($id, $clientId), $fetch);
    }
    /**
     * @param string $id
     * @param string $clientId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function disableApplicationForClient(string $id, string $clientId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableApplicationForClient($id, $clientId), $fetch);
    }
    /**
     * @param string $id
     * @param string $clientId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function enableApplicationForClient(string $id, string $clientId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableApplicationForClient($id, $clientId), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ApplicationResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deactivateApplication(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeactivateApplication($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\ProvisionLoginClientRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ApplicationProvisionLoginClientResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function provisionApplicationLoginClient(string $id, ?\Logres\Generated\Model\ProvisionLoginClientRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ProvisionApplicationLoginClient($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\ProvisionServiceAccountRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ApplicationProvisionServiceAccountResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function provisionApplicationServiceAccount(string $id, ?\Logres\Generated\Model\ProvisionServiceAccountRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ProvisionApplicationServiceAccount($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ServiceAccountResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getApplicationServiceAccount(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetApplicationServiceAccount($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\AttachServiceAccountRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function attachApplicationServiceAccount(string $id, ?\Logres\Generated\Model\AttachServiceAccountRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AttachApplicationServiceAccount($id, $requestBody), $fetch);
    }
    /**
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AuditLogListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listAuditLogs(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListAuditLogs($queryParameters), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AuditLogApplicationIDsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function auditLogApplicationIDs(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AuditLogApplicationIDs(), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AuditLogClientIDsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function auditLogClientIDs(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AuditLogClientIDs(), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AuditLogEntityTypesResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function auditLogEntityTypes(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AuditLogEntityTypes(), $fetch);
    }
    /**
     * @param string $entityType
     * @param string $entityId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AuditLogListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function auditLogsByEntity(string $entityType, string $entityId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AuditLogsByEntity($entityType, $entityId), $fetch);
    }
    /**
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|string|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function exportAuditLogs(array $queryParameters = [], string $fetch = self::FETCH_OBJECT, array $accept = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ExportAuditLogs($queryParameters, $accept), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AuditLogOperationsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function auditLogOperations(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AuditLogOperations(), $fetch);
    }
    /**
     * @param string $principalId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AuditLogListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function auditLogsByPrincipal(string $principalId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AuditLogsByPrincipal($principalId), $fetch);
    }
    /**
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AuditLogListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listAuditLogsRecent(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListAuditLogsRecent($queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AuditLogResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getAuditLog(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetAuditLog($id), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AuthConfigListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listAuthConfigs(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListAuthConfigs(), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateAuthConfigRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createAuthConfig(?\Logres\Generated\Model\CreateAuthConfigRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateAuthConfig($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteAuthConfig(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteAuthConfig($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateAuthConfigRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateAuthConfig(string $id, ?\Logres\Generated\Model\UpdateAuthConfigRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateAuthConfig($id, $requestBody), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ClientListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listClients(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListClients(), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateClientRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createClient(?\Logres\Generated\Model\CreateClientRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateClient($requestBody), $fetch);
    }
    /**
     * @param string $identifier
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ClientResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getClientByIdentifier(string $identifier, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetClientByIdentifier($identifier), $fetch);
    }
    /**
     * @param array{
     *    "q"?: string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ClientListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function searchClientsByQuery(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SearchClientsByQuery($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\SearchClientRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ClientListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function searchClients(?\Logres\Generated\Model\SearchClientRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SearchClients($requestBody), $fetch);
    }
    /**
     * @param string $clientId Client ID (clt_...) or client identifier slug
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ClientFlagListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listClientFeatureFlags(string $clientId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListClientFeatureFlags($clientId), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteClient(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteClient($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ClientResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getClient(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetClient($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateClientRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateClient(string $id, ?\Logres\Generated\Model\UpdateClientRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateClient($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function activateClient(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivateClient($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ClientApplicationsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getClientApplications(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetClientApplications($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateClientApplicationsRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateClientApplications(string $id, ?\Logres\Generated\Model\UpdateClientApplicationsRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateClientApplications($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $applicationId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function disableClientApplication(string $id, string $applicationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableClientApplication($id, $applicationId), $fetch);
    }
    /**
     * @param string $id
     * @param string $applicationId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function enableClientApplication(string $id, string $applicationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableClientApplication($id, $applicationId), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\StatusChangeRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deactivateClient(string $id, ?\Logres\Generated\Model\StatusChangeRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeactivateClient($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\AddNoteRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function addClientNote(string $id, ?\Logres\Generated\Model\AddNoteRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AddClientNote($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\OffboardingListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listClientOffboardings(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListClientOffboardings($id), $fetch);
    }
    /**
     * @param string $id The client's id (clt_...)
     * @param null|\Logres\Generated\Model\AnnounceOffboardingRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\OffboardingListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function announceClientOffboarding(string $id, ?\Logres\Generated\Model\AnnounceOffboardingRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AnnounceClientOffboarding($id, $requestBody), $fetch);
    }
    /**
     * @param string $id The client's id (clt_...)
     * @param string $offboardingId The offboarding's id (cof_...)
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\OffboardingResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function cancelClientOffboarding(string $id, string $offboardingId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CancelClientOffboarding($id, $offboardingId), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\SuspendClientRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function suspendClient(string $id, ?\Logres\Generated\Model\SuspendClientRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SuspendClient($id, $requestBody), $fetch);
    }
    /**
     * @param string $app
     * @param string $section
     * @param string $property
     * @param array{
     *    "clientId"?: string, //Scope to one client: the client's id (clt_...) or its identifier (e.g. acme). The platform stores the id, so both name the same value. Omit for the application's global value. An unknown client is 404.
     * } $queryParameters
     * @param array{
     *    "X-On-Behalf-Of"?: string, //Who the calling service account acts for (for example the application's signed-in user), recorded in the platform's audit row. Honoured only from a service account; ignored from anyone else. At most 256 printable characters.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deletePlatformConfigProperty(string $app, string $section, string $property, array $queryParameters = [], array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeletePlatformConfigProperty($app, $section, $property, $queryParameters, $headerParameters), $fetch);
    }
    /**
     * @param string $app
     * @param string $section
     * @param string $property
     * @param array{
     *    "clientId"?: string, //Scope to one client: the client's id (clt_...) or its identifier (e.g. acme). The platform stores the id, so both name the same value. Omit for the application's global value. An unknown client is 404.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ConfigResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getPlatformConfigProperty(string $app, string $section, string $property, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetPlatformConfigProperty($app, $section, $property, $queryParameters), $fetch);
    }
    /**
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ConfigResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function setPlatformConfigProperty(string $app, string $section, string $property, ?\Logres\Generated\Model\SetPropertyRequest $requestBody = null, array $queryParameters = [], array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetPlatformConfigProperty($app, $section, $property, $requestBody, $queryParameters, $headerParameters), $fetch);
    }
    /**
     * @param string $app
     * @param string $section
     * @param string $property
     * @param array{
     *    "clientId"?: string, //Scope to one client: the client's id (clt_...) or its identifier (e.g. acme). The platform stores the id, so both name the same value. Omit for the application's global value. An unknown client is 404.
     * } $queryParameters
     * @param array{
     *    "X-On-Behalf-Of"?: string, //Who the calling service account acts for (for example the application's signed-in user), recorded in the platform's audit row. Honoured only from a service account; ignored from anyone else. At most 256 printable characters.
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SecretResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function revealPlatformConfigSecret(string $app, string $section, string $property, array $queryParameters = [], array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevealPlatformConfigSecret($app, $section, $property, $queryParameters, $headerParameters), $fetch);
    }
    /**
     * @param array{
     *    "status"?: string,
     *    "clientId"?: string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ConnectionListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listConnections(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListConnections($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateConnectionRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ConnectionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createConnection(?\Logres\Generated\Model\CreateConnectionRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateConnection($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteConnection(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteConnection($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ConnectionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getConnection(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetConnection($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateConnectionRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateConnection(string $id, ?\Logres\Generated\Model\UpdateConnectionRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateConnection($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ConnectionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function activateConnection(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivateConnection($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ConnectionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function disableConnection(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableConnection($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ConnectionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function enableConnection(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableConnection($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ConnectionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function pauseConnection(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PauseConnection($id), $fetch);
    }
    /**
     * @param array{
     *    "application"?: string, //Filter by application code
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DispatchJobDescriptorListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listDispatchJobDescriptors(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListDispatchJobDescriptors($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateDispatchJobDescriptorRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createDispatchJobDescriptor(?\Logres\Generated\Model\CreateDispatchJobDescriptorRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateDispatchJobDescriptor($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteDispatchJobDescriptor(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteDispatchJobDescriptor($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DispatchJobDescriptorResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getDispatchJobDescriptor(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetDispatchJobDescriptor($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateDispatchJobDescriptorRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateDispatchJobDescriptor(string $id, ?\Logres\Generated\Model\UpdateDispatchJobDescriptorRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateDispatchJobDescriptor($id, $requestBody), $fetch);
    }
    /**
     * @param array{
     *    "status"?: string,
     *    "clientId"?: string,
     *    "dispatchPoolId"?: string,
     *    "subscriptionId"?: string,
     *    "code"?: string,
     *    "since"?: string, //RFC3339 timestamp
     *    "until"?: string, //RFC3339 timestamp
     *    "messageGroup"?: string, //Message group, exact; a trailing * makes it a prefix. When combined with a subscription or connection filter, a bare event group also matches its subscription-prefixed fan-out form (<subscriptionId>:<group>).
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DispatchJobRead[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listDispatchJobs(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListDispatchJobs($queryParameters), $fetch);
    }
    /**
     * @param string $eventId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DispatchJobRead[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function dispatchJobsByEventAlias(string $eventId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DispatchJobsByEventAlias($eventId), $fetch);
    }
    /**
     * @param string $eventId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DispatchJobRead[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function dispatchJobsByEvent(string $eventId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DispatchJobsByEvent($eventId), $fetch);
    }
    /**
     * @param array{
     *    "since"?: string, //RFC3339; start of the created_at window the values are read from (default: 24 hours before until/now)
     *    "until"?: string, //RFC3339; end of the window (default: now)
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DispatchJobFilterOptionsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function dispatchJobFilterOptions(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DispatchJobFilterOptions($queryParameters), $fetch);
    }
    /**
     * @param array{
     *    "status"?: string,
     *    "clientId"?: string,
     *    "dispatchPoolId"?: string,
     *    "subscriptionId"?: string,
     *    "code"?: string,
     *    "since"?: string, //RFC3339 timestamp
     *    "until"?: string, //RFC3339 timestamp
     *    "messageGroup"?: string, //Message group, exact; a trailing * makes it a prefix. When combined with a subscription or connection filter, a bare event group also matches its subscription-prefixed fan-out form (<subscriptionId>:<group>).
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DispatchJobRead[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listDispatchJobsRaw(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListDispatchJobsRaw($queryParameters), $fetch);
    }
    /**
     * @param array{
     *    "status"?: string,
     *    "clientId"?: string,
     *    "dispatchPoolId"?: string,
     *    "subscriptionId"?: string,
     *    "code"?: string,
     *    "since"?: string, //RFC3339 timestamp
     *    "until"?: string, //RFC3339 timestamp
     *    "messageGroup"?: string, //Message group, exact; a trailing * makes it a prefix. When combined with a subscription or connection filter, a bare event group also matches its subscription-prefixed fan-out form (<subscriptionId>:<group>).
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DispatchJobRead[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listDispatchJobsRawAlias(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListDispatchJobsRawAlias($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\RequeueRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RequeueResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function requeueDispatchJobs(?\Logres\Generated\Model\RequeueRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RequeueDispatchJobs($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\RequeueByFilterRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RequeueByFilterResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function requeueDispatchJobsByFilter(?\Logres\Generated\Model\RequeueByFilterRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RequeueDispatchJobsByFilter($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\RequeueByFilterPreviewRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RequeueByFilterPreviewResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function previewRequeueDispatchJobsByFilter(?\Logres\Generated\Model\RequeueByFilterPreviewRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PreviewRequeueDispatchJobsByFilter($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DispatchJobResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getDispatchJob(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetDispatchJob($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AttemptDTO[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listDispatchJobAttempts(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListDispatchJobAttempts($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DispatchJobResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function cancelDispatchJob(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CancelDispatchJob($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DispatchJobResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function completeDispatchJob(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CompleteDispatchJob($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\EditPayloadRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DispatchJobResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function editDispatchJobPayload(string $id, ?\Logres\Generated\Model\EditPayloadRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EditDispatchJobPayload($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DispatchJobResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getDispatchJobRaw(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetDispatchJobRaw($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DeliveryPlan|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function signDispatchJob(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SignDispatchJob($id), $fetch);
    }
    /**
     * @param array{
     *    "status"?: string, //Filter by status (ACTIVE, SUSPENDED, ARCHIVED)
     *    "clientId"?: string, //Filter by client id
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DispatchPoolListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listDispatchPools(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListDispatchPools($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateDispatchPoolRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createDispatchPool(?\Logres\Generated\Model\CreateDispatchPoolRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateDispatchPool($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteDispatchPool(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteDispatchPool($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DispatchPoolResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getDispatchPool(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetDispatchPool($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateDispatchPoolRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateDispatchPool(string $id, ?\Logres\Generated\Model\UpdateDispatchPoolRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateDispatchPool($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function activateDispatchPool(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivateDispatchPool($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function archiveDispatchPool(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ArchiveDispatchPool($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function suspendDispatchPool(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SuspendDispatchPool($id), $fetch);
    }
    /**
     * @param array{
     *    "If-None-Match"?: string, //An ETag from an earlier answer; 304 when the document is unchanged
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RouterConfig|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getRouterConfig(array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetRouterConfig($headerParameters), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DocListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listDocs(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListDocs(), $fetch);
    }
    /**
     * @param string $appCode
     * @param string $slug
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DocResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getApplicationDoc(string $appCode, string $slug, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetApplicationDoc($appCode, $slug), $fetch);
    }
    /**
     * @param string $slug
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DocResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getPlatformDoc(string $slug, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetPlatformDoc($slug), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MappingListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listEmailDomainMappings(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListEmailDomainMappings(), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateMappingRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createEmailDomainMapping(?\Logres\Generated\Model\CreateMappingRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateEmailDomainMapping($requestBody), $fetch);
    }
    /**
     * @param string $domain Email domain to look up (e.g. example.com)
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MappingResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getEmailDomainMappingByDomain(string $domain, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetEmailDomainMappingByDomain($domain), $fetch);
    }
    /**
     * @param array{
     *    "domain"?: string, //Email domain to look up (e.g. example.com)
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function lookupEmailDomainMapping(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\LookupEmailDomainMapping($queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteEmailDomainMapping(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteEmailDomainMapping($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MappingResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getEmailDomainMapping(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetEmailDomainMapping($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateMappingRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateEmailDomainMapping(string $id, ?\Logres\Generated\Model\UpdateMappingRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateEmailDomainMapping($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\MoveProviderRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MoveProviderResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function moveEmailDomainMappingProvider(string $id, ?\Logres\Generated\Model\MoveProviderRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\MoveEmailDomainMappingProvider($id, $requestBody), $fetch);
    }
    /**
     * @param array{
     *    "application"?: string, //Filter by application code
     *    "clientId"?: string, //Filter by client id
     *    "status"?: string, //Filter by status (CURRENT, ARCHIVED)
     *    "subdomain"?: string, //Filter by subdomain
     *    "aggregate"?: string, //Filter by aggregate
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\EventTypeListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listEventTypes(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListEventTypes($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateEventTypeRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createEventType(?\Logres\Generated\Model\CreateEventTypeRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateEventType($requestBody), $fetch);
    }
    /**
     * @param string $code Event type code (e.g. platform:iam:user:created)
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\EventTypeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getEventTypeByCode(string $code, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetEventTypeByCode($code), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteEventType(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteEventType($id), $fetch);
    }
    /**
     * @param string $id Event type id (TSID)
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\EventTypeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getEventType(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetEventType($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateEventTypeRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateEventType(string $id, ?\Logres\Generated\Model\UpdateEventTypeRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateEventType($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\AddSchemaRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\EventTypeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function addEventTypeSchema(string $id, ?\Logres\Generated\Model\AddSchemaRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AddEventTypeSchema($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\AddSchemaRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\EventTypeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function addEventTypeVersion(string $id, ?\Logres\Generated\Model\AddSchemaRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AddEventTypeVersion($id, $requestBody), $fetch);
    }
    /**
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\EventRead[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listEvents(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListEvents($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateEventRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreateEventResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createEvent(?\Logres\Generated\Model\CreateEventRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateEvent($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\BatchRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\BatchResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function batchIngestEvents(?\Logres\Generated\Model\BatchRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\BatchIngestEvents($requestBody), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\EventFilterOptionsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function eventFilterOptions(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EventFilterOptions(), $fetch);
    }
    /**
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\EventRead[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listEventsRaw(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListEventsRaw($queryParameters), $fetch);
    }
    /**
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\EventRead[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listEventsRawAlias(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListEventsRawAlias($queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\EventResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getEvent(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetEvent($id), $fetch);
    }
    /**
     * @param array{
     *    "applicationCode"?: string, //Filter by application code
     *    "lifecycle"?: string, //Filter by lifecycle (RELEASE, EXPERIMENT, KILL_SWITCH, PERMANENT)
     *    "inCode"?: string, //Filter by in-code status (true or false)
     *    "pastReview"?: bool, //When true, return only flags past their reviewAfter date
     *    "killed"?: string, //Filter by kill switch state (true or false)
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FlagListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listFeatureFlags(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFeatureFlags($queryParameters), $fetch);
    }
    /**
     * @param array{
     *    "clientId"?: string, //Tenant client whose devices to list: a clt_ id or the client's identifier
     *    "status"?: string,
     *    "mode"?: string,
     *    "page"?: int, //0-based page index (default 0)
     *    "pageSize"?: int, //Page size (default 100, max 1000)
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldDeviceListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listFieldDevices(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFieldDevices($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateEnrolmentCodeRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldEnrolmentCodeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createFieldEnrolmentCode(?\Logres\Generated\Model\CreateEnrolmentCodeRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateFieldEnrolmentCode($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldDeviceResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getFieldDevice(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFieldDevice($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function activateFieldDevice(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivateFieldDevice($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function revokeFieldDevice(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokeFieldDevice($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function suspendFieldDevice(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SuspendFieldDevice($id), $fetch);
    }
    /**
     * @param string $clientId A clt_ id or the client's identifier
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldPolicyResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getFieldPolicy(string $clientId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFieldPolicy($clientId), $fetch);
    }
    /**
     * @param string $clientId A clt_ id or the client's identifier
     * @param null|\Logres\Generated\Model\PutFieldPolicyRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldPolicyResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function putFieldPolicy(string $clientId, ?\Logres\Generated\Model\PutFieldPolicyRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutFieldPolicy($clientId, $requestBody), $fetch);
    }
    /**
     * @param string $clientId A clt_ id or the client's identifier
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldPolicyOverrideListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listFieldPolicyOverrides(string $clientId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFieldPolicyOverrides($clientId), $fetch);
    }
    /**
     * @param string $clientId A clt_ id or the client's identifier
     * @param string $appCode The application's code
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldPolicyApplicationResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteFieldPolicyOverride(string $clientId, string $appCode, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFieldPolicyOverride($clientId, $appCode), $fetch);
    }
    /**
     * @param string $clientId A clt_ id or the client's identifier
     * @param string $appCode The application's code
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldPolicyApplicationResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getFieldPolicyOverride(string $clientId, string $appCode, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFieldPolicyOverride($clientId, $appCode), $fetch);
    }
    /**
     * @param string $clientId A clt_ id or the client's identifier
     * @param string $appCode The application's code
     * @param null|\Logres\Generated\Model\PatchFieldPolicyOverrideRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldPolicyApplicationResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function patchFieldPolicyOverride(string $clientId, string $appCode, ?\Logres\Generated\Model\PatchFieldPolicyOverrideRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PatchFieldPolicyOverride($clientId, $appCode, $requestBody), $fetch);
    }
    /**
     * @param string $clientId A clt_ id or the client's identifier
     * @param string $appCode The application's code
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DisableFieldSharedWorkersResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function disableFieldSharedWorkers(string $clientId, string $appCode, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableFieldSharedWorkers($clientId, $appCode), $fetch);
    }
    /**
     * @param string $clientId A clt_ id or the client's identifier
     * @param string $appCode The application's code
     * @param null|\Logres\Generated\Model\EnableFieldSharedWorkersRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldSharedWorkerAppResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function enableFieldSharedWorkers(string $clientId, string $appCode, ?\Logres\Generated\Model\EnableFieldSharedWorkersRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableFieldSharedWorkers($clientId, $appCode, $requestBody), $fetch);
    }
    /**
     * @param string $clientId A clt_ id or the client's identifier
     * @param null|\Logres\Generated\Model\PutFieldPolicyLocksRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldPolicyResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function putFieldPolicyLocks(string $clientId, ?\Logres\Generated\Model\PutFieldPolicyLocksRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutFieldPolicyLocks($clientId, $requestBody), $fetch);
    }
    /**
     * Removes every stored photo of the client's field workers in one transaction, whatever the client's photos setting says (switching photos off only hides them). Answers how many were removed; a repeat removes none. Needs platform:iam:field-worker:manage for the client; an application-confined account is refused (403 APPLICATION_FORBIDDEN): it removes its own workers' photos one at a time.
     * @param string $clientId A clt_ id or the client's identifier
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DeleteClientPhotosResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteClientFieldWorkerPhotos(string $clientId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteClientFieldWorkerPhotos($clientId), $fetch);
    }
    /**
     * @param string $clientId A clt_ id or the client's identifier
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldSharedWorkerAppsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listFieldSharedWorkerApps(string $clientId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFieldSharedWorkerApps($clientId), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\FieldTokenIntrospectRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldTokenIntrospectResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function introspectFieldToken(?\Logres\Generated\Model\FieldTokenIntrospectRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IntrospectFieldToken($requestBody), $fetch);
    }
    /**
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldWorkerListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listFieldWorkers(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFieldWorkers($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\EnsureFieldWorkerRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldWorkerResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function ensureFieldWorker(?\Logres\Generated\Model\EnsureFieldWorkerRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnsureFieldWorker($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\BulkIssueFieldBadgesRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\BulkIssueFieldBadgesResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function issueFieldWorkerBadges(?\Logres\Generated\Model\BulkIssueFieldBadgesRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IssueFieldWorkerBadges($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteFieldWorker(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFieldWorker($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldWorkerResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getFieldWorker(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFieldWorker($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateFieldWorkerRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldWorkerResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateFieldWorker(string $id, ?\Logres\Generated\Model\UpdateFieldWorkerRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateFieldWorker($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function activateFieldWorker(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivateFieldWorker($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\GrantFieldWorkerAppRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function grantFieldWorkerApp(string $id, ?\Logres\Generated\Model\GrantFieldWorkerAppRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GrantFieldWorkerApp($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $appCode
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function revokeFieldWorkerApp(string $id, string $appCode, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokeFieldWorkerApp($id, $appCode), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldBadgeListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listFieldWorkerBadges(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFieldWorkerBadges($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\IssueFieldBadgeRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldBadgeIssuedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function issueFieldWorkerBadge(string $id, ?\Logres\Generated\Model\IssueFieldBadgeRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IssueFieldWorkerBadge($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $badgeId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldBadgeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function revokeFieldWorkerBadge(string $id, string $badgeId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokeFieldWorkerBadge($id, $badgeId), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldWorkerResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function unlinkFieldWorker(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UnlinkFieldWorker($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\LinkFieldWorkerRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldWorkerResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function linkFieldWorker(string $id, ?\Logres\Generated\Model\LinkFieldWorkerRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\LinkFieldWorker($id, $requestBody), $fetch);
    }
    /**
     * Answers the worker; removing a photo that is not there is not an error.
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldWorkerResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function removeFieldWorkerPhoto(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RemoveFieldWorkerPhoto($id), $fetch);
    }
    /**
     * image/jpeg; size=thumb (128 px, the default) or full (512 px). ETag is "<version>-<size>", Cache-Control is private, no-cache, so a removal or a lost permission takes effect at once; send If-None-Match for a 304.
     * @param string $id
     * @param array{
     *    "size"?: string, //thumb (128 px) or full (512 px)
     * } $queryParameters
     * @param array{
     *    "If-None-Match"?: string, //An ETag from an earlier answer; 304 when the photo is unchanged
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     */
    public function getFieldWorkerPhoto(string $id, array $queryParameters = [], array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFieldWorkerPhoto($id, $queryParameters, $headerParameters), $fetch);
    }
    /**
     * The body is the image itself (JPEG, PNG or WebP; at most FC_FIELD_PHOTO_MAX_BYTES, 10 MiB by default). The platform checks the bytes are an image of that type, applies the orientation, scales it down to a full (512 px) and a thumbnail (128 px) JPEG, and keeps only those: every other byte of the upload, metadata included, is dropped. Answers the worker. 409 PHOTOS_DISABLED_FOR_CLIENT when the client has photos off; 404 PHOTOS_DISABLED when the platform has.
     * @param string $id
     * @param null|string|resource|\Psr\Http\Message\StreamInterface $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldWorkerResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function setFieldWorkerPhoto(string $id, $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetFieldWorkerPhoto($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\ResetFieldWorkerPinRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ResetFieldWorkerPinResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function resetFieldWorkerPin(string $id, ?\Logres\Generated\Model\ResetFieldWorkerPinRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ResetFieldWorkerPin($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\CreateFieldSignInCodeRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldSignInCodeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createFieldWorkerSignInCode(string $id, ?\Logres\Generated\Model\CreateFieldSignInCodeRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateFieldWorkerSignInCode($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param array{
     *    "page"?: int, //0-based page index (default 0)
     *    "pageSize"?: int, //Page size (default 100, max 1000)
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldWorkerSignInListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listFieldWorkerSignIns(string $id, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFieldWorkerSignIns($id, $queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function suspendFieldWorker(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SuspendFieldWorker($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function unlockFieldWorker(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UnlockFieldWorker($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldUnlockKeyListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listFieldWorkerUnlockKeys(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFieldWorkerUnlockKeys($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $unlockKeyId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FieldUnlockKeyResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function revokeFieldWorkerUnlockKey(string $id, string $unlockKeyId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokeFieldWorkerUnlockKey($id, $unlockKeyId), $fetch);
    }
    /**
     * @param array{
     *    "clientId"?: string, //Filter by owning client id
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DomainResponse[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listFunctionDomains(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFunctionDomains($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateDomainRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createFunctionDomain(?\Logres\Generated\Model\CreateDomainRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateFunctionDomain($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteFunctionDomain(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFunctionDomain($id), $fetch);
    }
    /**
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\OffsetPageFunctionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listFunctions(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFunctions($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateFunctionRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createFunction(?\Logres\Generated\Model\CreateFunctionRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateFunction($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteFunction(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFunction($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FunctionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getFunction(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFunction($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateFunctionRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateFunction(string $id, ?\Logres\Generated\Model\UpdateFunctionRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateFunction($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AliasResponse[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listFunctionAliases(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFunctionAliases($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $name
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\WiringResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteFunctionAlias(string $id, string $name, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFunctionAlias($id, $name), $fetch);
    }
    /**
     * @param string $id
     * @param string $name
     * @param null|\Logres\Generated\Model\PutAliasRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PutAliasResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function putFunctionAlias(string $id, string $name, ?\Logres\Generated\Model\PutAliasRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutFunctionAlias($id, $name, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $digest Lowercase hex sha256 of the artifact (64 characters)
     * @param null|string|resource|\Psr\Http\Message\StreamInterface $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function putFunctionArtifact(string $id, string $digest, $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutFunctionArtifact($id, $digest, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $key
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteFunctionConfig(string $id, string $key, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFunctionConfig($id, $key), $fetch);
    }
    /**
     * @param string $id
     * @param string $key
     * @param null|\Logres\Generated\Model\PutSettingRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SettingResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function putFunctionConfig(string $id, string $key, ?\Logres\Generated\Model\PutSettingRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutFunctionConfig($id, $key, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $name
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteFunctionDB(string $id, string $name, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFunctionDB($id, $name), $fetch);
    }
    /**
     * @param string $id
     * @param string $name
     * @param null|\Logres\Generated\Model\PutSettingRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SettingResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function putFunctionDB(string $id, string $name, ?\Logres\Generated\Model\PutSettingRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutFunctionDB($id, $name, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RouteResponse[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listFunctionRoutes(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFunctionRoutes($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\PutRouteRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RouteResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function putFunctionRoute(string $id, ?\Logres\Generated\Model\PutRouteRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutFunctionRoute($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $routeId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteFunctionRoute(string $id, string $routeId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFunctionRoute($id, $routeId), $fetch);
    }
    /**
     * @param string $id
     * @param string $key
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteFunctionSecret(string $id, string $key, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteFunctionSecret($id, $key), $fetch);
    }
    /**
     * @param string $id
     * @param string $key
     * @param null|\Logres\Generated\Model\PutSettingRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SettingResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function putFunctionSecret(string $id, string $key, ?\Logres\Generated\Model\PutSettingRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PutFunctionSecret($id, $key, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SettingResponse[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listFunctionSettings(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFunctionSettings($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\TraceContextsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listFunctionTraceContexts(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFunctionTraceContexts($id), $fetch);
    }
    /**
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\TraceLogResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listFunctionTraceLog(string $id, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFunctionTraceLog($id, $queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param string $context
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function disableFunctionTraceContext(string $id, string $context, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableFunctionTraceContext($id, $context), $fetch);
    }
    /**
     * @param string $id
     * @param string $context
     * @param null|\Logres\Generated\Model\EnableTraceRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\TraceContextResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function enableFunctionTraceContext(string $id, string $context, ?\Logres\Generated\Model\EnableTraceRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableFunctionTraceContext($id, $context, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\VersionResponse[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listFunctionVersions(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListFunctionVersions($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\PublishVersionRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\VersionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function publishFunctionVersion(string $id, ?\Logres\Generated\Model\PublishVersionRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PublishFunctionVersion($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\PruneVersionsRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PruneVersionsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function pruneFunctionVersions(string $id, ?\Logres\Generated\Model\PruneVersionsRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PruneFunctionVersions($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param int $number
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\VersionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getFunctionVersion(string $id, int $number, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFunctionVersion($id, $number), $fetch);
    }
    /**
     * @param string $id
     * @param int $number
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\VersionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function retireFunctionVersion(string $id, int $number, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RetireFunctionVersion($id, $number), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IdentityProviderListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listIdentityProviders(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIdentityProviders(), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateIdentityProviderRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IdentityProviderResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createIdentityProvider(?\Logres\Generated\Model\CreateIdentityProviderRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateIdentityProvider($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteIdentityProvider(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteIdentityProvider($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IdentityProviderResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getIdentityProvider(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetIdentityProvider($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateIdentityProviderRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IdentityProviderResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateIdentityProvider(string $id, ?\Logres\Generated\Model\UpdateIdentityProviderRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateIdentityProvider($id, $requestBody), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IdpRoleMappingListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listIdpRoleMappings(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIdpRoleMappings(), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateIdpRoleMappingRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createIdpRoleMapping(?\Logres\Generated\Model\CreateIdpRoleMappingRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateIdpRoleMapping($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteIdpRoleMapping(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteIdpRoleMapping($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\CreateJobsRequest $requestBody
     * @param array{
     *    "runtimeId": string, //The sending runtime, which must belong to the caller's account, carry the ingestion's kind and for a polled source hold its lease
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreateJobsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function ingestionRuntimeCreateJobs(string $id, ?\Logres\Generated\Model\CreateJobsRequest $requestBody = null, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimeCreateJobs($id, $requestBody, $queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param string $name A secret the ingestion's live definition names
     * @param array{
     *    "runtimeId": string, //The asking runtime, which must belong to the caller's account, carry the ingestion's kind and for a polled source hold its lease
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SecretValue|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function ingestionRuntimeGetSecret(string $id, string $name, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimeGetSecret($id, $name, $queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\VerifySignatureRequest $requestBody
     * @param array{
     *    "runtimeId": string, //The asking runtime, which must belong to the caller's account and carry the ingestion's kind
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\VerifySignatureResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function ingestionRuntimeVerifySignature(string $id, ?\Logres\Generated\Model\VerifySignatureRequest $requestBody = null, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimeVerifySignature($id, $requestBody, $queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\ReleaseRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Logres\Generated\Exception\IngestionRuntimeReleaseLeasesForbiddenException
     * @throws \Logres\Generated\Exception\IngestionRuntimeReleaseLeasesConflictException
     * @throws \Logres\Generated\Exception\IngestionRuntimeReleaseLeasesUnprocessableEntityException
     * @throws \Logres\Generated\Exception\IngestionRuntimeReleaseLeasesInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ReleaseResponse : \Psr\Http\Message\ResponseInterface)
     */
    public function ingestionRuntimeReleaseLeases(?\Logres\Generated\Model\ReleaseRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimeReleaseLeases($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\PollRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     * @throws \Logres\Generated\Exception\IngestionRuntimePollForbiddenException
     * @throws \Logres\Generated\Exception\IngestionRuntimePollConflictException
     * @throws \Logres\Generated\Exception\IngestionRuntimePollUnprocessableEntityException
     * @throws \Logres\Generated\Exception\IngestionRuntimePollUpgradeRequiredException
     * @throws \Logres\Generated\Exception\IngestionRuntimePollInternalServerErrorException
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PollResponse : \Psr\Http\Message\ResponseInterface)
     */
    public function ingestionRuntimePoll(?\Logres\Generated\Model\PollRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimePoll($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\ReportRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function ingestionRuntimeReport(?\Logres\Generated\Model\ReportRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimeReport($requestBody), $fetch);
    }
    /**
     * @param string $ingestionId
     * @param string $key
     * @param array{
     *    "runtimeId": string, //The asking runtime, which must belong to the caller's account and hold the ingestion's lease
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StateValue|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function ingestionRuntimeGetState(string $ingestionId, string $key, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimeGetState($ingestionId, $key, $queryParameters), $fetch);
    }
    /**
     * @param string $ingestionId
     * @param string $key
     * @param null|\Logres\Generated\Model\StateValue $requestBody
     * @param array{
     *    "runtimeId": string, //The writing runtime, which must belong to the caller's account and hold the ingestion's lease
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function ingestionRuntimePutState(string $ingestionId, string $key, ?\Logres\Generated\Model\StateValue $requestBody = null, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimePutState($ingestionId, $key, $requestBody, $queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\IngestionTraceBatch $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionTraceAck|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function ingestionRuntimeTraces(?\Logres\Generated\Model\IngestionTraceBatch $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestionRuntimeTraces($requestBody), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionSetListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listIngestionSets(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestionSets(), $fetch);
    }
    /**
     * @param string $name The set's name: lowercase letters, digits and hyphens
     * @param null|\Logres\Generated\Model\ApplyIngestionSetRequest $requestBody
     * @param array{
     *    "dryRun"?: bool, //Do all the checks and say what would be done, writing nothing
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionSetPlanResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function applyIngestionSet(string $name, ?\Logres\Generated\Model\ApplyIngestionSetRequest $requestBody = null, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ApplyIngestionSet($name, $requestBody, $queryParameters), $fetch);
    }
    /**
     * @param string $name The set's name: lowercase letters, digits and hyphens
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionSetApplyListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listIngestionSetApplies(string $name, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestionSetApplies($name), $fetch);
    }
    /**
     * @param string $name
     * @param string $applyId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionSetArchiveResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getIngestionSetApply(string $name, string $applyId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetIngestionSetApply($name, $applyId), $fetch);
    }
    /**
     * @param string $name
     * @param string $applyId
     * @param array{
     *    "dryRun"?: bool, //Do all the checks and say what would be done, writing nothing
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionSetPlanResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function reapplyIngestionSet(string $name, string $applyId, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ReapplyIngestionSet($name, $applyId, $queryParameters), $fetch);
    }
    /**
     * @param string $name The set's name: lowercase letters, digits and hyphens
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionSetReleaseResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function releaseIngestionSet(string $name, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ReleaseIngestionSet($name), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionSourceKindListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listIngestionSourceKinds(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestionSourceKinds(), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\TestIngestionRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionTestResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function testIngestionConnection(?\Logres\Generated\Model\TestIngestionRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\TestIngestionConnection($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionTestResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getIngestionTest(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetIngestionTest($id), $fetch);
    }
    /**
     * @param array{
     *    "applicationCode"?: string, //Only the ingestions of this application
     *    "clientId"?: string, //Only the ingestions of this client: its id or identifier
     *    "q"?: string, //Matches the code or name, ignoring case
     *    "status"?: string,
     *    "kind"?: string, //A source kind; for an extension's kind, its type
     *    "after"?: string, //Cursor from a previous page's nextCursor
     *    "limit"?: int, //Page size (default 50, at most 200)
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listIngestions(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestions($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateIngestionRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createIngestion(?\Logres\Generated\Model\CreateIngestionRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateIngestion($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteIngestion(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteIngestion($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getIngestion(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetIngestion($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateIngestionRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateIngestion(string $id, ?\Logres\Generated\Model\UpdateIngestionRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateIngestion($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionConfigDeletedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteIngestionConfig(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteIngestionConfig($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionConfigResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getIngestionConfig(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetIngestionConfig($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\SetIngestionConfigRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionConfigWritten|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function setIngestionConfig(string $id, ?\Logres\Generated\Model\SetIngestionConfigRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetIngestionConfig($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param array $accept Accept content header application/yaml|application/json
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getIngestionDefinition(string $id, string $fetch = self::FETCH_OBJECT, array $accept = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetIngestionDefinition($id, $accept), $fetch);
    }
    /**
     * @param string $id
     * @param array{
     *    "after"?: string, //Cursor from a previous page's nextCursor
     *    "limit"?: int, //Page size (default 50, at most 200)
     *    "undismissed"?: bool, //Only the failures nobody has dismissed
     *    "category"?: string, //Only this category; rejected is the notices
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionFailureListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listIngestionFailures(string $id, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestionFailures($id, $queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param string $failureId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionFailureResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function dismissIngestionFailure(string $id, string $failureId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DismissIngestionFailure($id, $failureId), $fetch);
    }
    /**
     * @param string $id
     * @param array{
     *    "limit"?: int, //Page size (default 50, at most 200)
     *    "offset"?: int,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionHistoryResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listIngestionHistory(string $id, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestionHistory($id, $queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function pauseIngestion(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PauseIngestion($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function resumeIngestion(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ResumeIngestion($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionSecretListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listIngestionSecrets(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestionSecrets($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function disableIngestionTrace(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableIngestionTrace($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionTraceStateResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getIngestionTrace(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetIngestionTrace($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\IngestionEnableTraceRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionTraceStateResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function enableIngestionTrace(string $id, ?\Logres\Generated\Model\IngestionEnableTraceRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableIngestionTrace($id, $requestBody), $fetch);
    }
    /**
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionTraceLogResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listIngestionTraceLog(string $id, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestionTraceLog($id, $queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionVersionListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listIngestionVersions(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListIngestionVersions($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\SaveIngestionVersionRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionVersionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function saveIngestionVersion(string $id, ?\Logres\Generated\Model\SaveIngestionVersionRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SaveIngestionVersion($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param int $version
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IngestionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function makeIngestionVersionLive(string $id, int $version, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\MakeIngestionVersionLive($id, $version), $fetch);
    }
    /**
     * @param array{
     *    "attemptType"?: string,
     *    "outcome"?: string,
     *    "identifier"?: string,
     *    "principalId"?: string,
     *    "dateFrom"?: string,
     *    "dateTo"?: string,
     *    "after"?: string,
     *    "pageSize"?: int,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\LoginAttemptListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listLoginAttempts(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListLoginAttempts($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\MailBatchRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MailBatchResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function ingestMail(?\Logres\Generated\Model\MailBatchRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestMail($requestBody), $fetch);
    }
    /**
     * @param array{
     *    "applicationCode"?: string,
     *    "clientId"?: string, //The client's id or identifier
     *    "typeCode"?: string,
     *    "recipient"?: string,
     *    "status"?: string,
     *    "reference"?: string,
     *    "messageId"?: string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MailDeliveriesResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function searchMailDeliveries(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SearchMailDeliveries($queryParameters), $fetch);
    }
    /**
     * @param array{
     *    "clientId"?: string, //The client's id or identifier
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MailDomainsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listMailDomains(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListMailDomains($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateMailDomainRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MailDomainResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createMailDomain(?\Logres\Generated\Model\CreateMailDomainRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateMailDomain($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function removeMailDomain(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RemoveMailDomain($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MailDomainResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function checkMailDomain(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CheckMailDomain($id), $fetch);
    }
    /**
     * @param array{
     *    "applicationCode"?: string,
     *    "clientId"?: string, //The client's id or identifier
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MailLimitsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listMailLimits(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListMailLimits($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\SetMailLimitRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IDResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function setMailLimit(?\Logres\Generated\Model\SetMailLimitRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetMailLimit($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function removeMailLimit(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RemoveMailLimit($id), $fetch);
    }
    /**
     * @param array{
     *    "applicationCode"?: string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MailPausesResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listMailPauses(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListMailPauses($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\PauseMailRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IDResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function pauseMail(?\Logres\Generated\Model\PauseMailRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PauseMail($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function resumeMail(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ResumeMail($id), $fetch);
    }
    /**
     * @param array{
     *    "applicationCode"?: string,
     *    "clientId"?: string, //The client's id or identifier
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MailSendersResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listMailSenders(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListMailSenders($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\SetMailSenderRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\IDResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function setMailSender(?\Logres\Generated\Model\SetMailSenderRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetMailSender($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function removeMailSender(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RemoveMailSender($id), $fetch);
    }
    /**
     * @param array{
     *    "clientId"?: string, //The client's id or identifier
     *    "address"?: string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MailSuppressionsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listMailSuppressions(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListMailSuppressions($queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function removeMailSuppression(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RemoveMailSuppression($id), $fetch);
    }
    /**
     * @param array{
     *    "applicationCode"?: string, //Only this application's types
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MailTypesResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listMailTypes(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListMailTypes($queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\MailTypeSettingsRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function setMailTypeSettings(string $id, ?\Logres\Generated\Model\MailTypeSettingsRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetMailTypeSettings($id, $requestBody), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\OAuthClientListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listOAuthClients(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListOAuthClients(), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateOAuthClientRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreateOAuthClientResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createOAuthClient(?\Logres\Generated\Model\CreateOAuthClientRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateOAuthClient($requestBody), $fetch);
    }
    /**
     * @param string $clientId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\OAuthClientResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getOAuthClientByClientID(string $clientId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetOAuthClientByClientID($clientId), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteOAuthClient(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteOAuthClient($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\OAuthClientResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getOAuthClient(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetOAuthClient($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateOAuthClientRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateOAuthClient(string $id, ?\Logres\Generated\Model\UpdateOAuthClientRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateOAuthClient($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SuccessResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function activateOAuthClient(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivateOAuthClient($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function disableOAuthClientCredentialPublication(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableOAuthClientCredentialPublication($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PublicationResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getOAuthClientCredentialPublication(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetOAuthClientCredentialPublication($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\EnableRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PublicationResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function enableOAuthClientCredentialPublication(string $id, ?\Logres\Generated\Model\EnableRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableOAuthClientCredentialPublication($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function retryOAuthClientCredentialPublication(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RetryOAuthClientCredentialPublication($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SuccessResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deactivateOAuthClient(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeactivateOAuthClient($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\RotateOAuthClientSecretRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RotateOAuthClientSecretResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function regenerateOAuthClientSecret(string $id, ?\Logres\Generated\Model\RotateOAuthClientSecretRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RegenerateOAuthClientSecret($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SuccessResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function revokeOAuthClientPreviousSecret(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokeOAuthClientPreviousSecret($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\RotateOAuthClientSecretRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RotateOAuthClientSecretResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function rotateOAuthClientSecret(string $id, ?\Logres\Generated\Model\RotateOAuthClientSecretRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RotateOAuthClientSecret($id, $requestBody), $fetch);
    }
    /**
     * @param array{
     *    "applicationCode"?: string, //Only this application's resources
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ListResourcesOutputBody|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listOAuthResources(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListOAuthResources($queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function revokePlatformConfigAccess(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokePlatformConfigAccess($id), $fetch);
    }
    /**
     * @param string $app
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ConfigListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listPlatformConfigProperties(string $app, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPlatformConfigProperties($app), $fetch);
    }
    /**
     * @param string $app
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AccessListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listPlatformConfigAccess(string $app, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPlatformConfigAccess($app), $fetch);
    }
    /**
     * @param string $app
     * @param null|\Logres\Generated\Model\GrantAccessRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function grantPlatformConfigAccess(string $app, ?\Logres\Generated\Model\GrantAccessRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GrantPlatformConfigAccess($app, $requestBody), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CorsOriginListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listCorsOrigins(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListCorsOrigins(), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\AddOriginRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function addCorsOrigin(?\Logres\Generated\Model\AddOriginRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AddCorsOrigin($requestBody), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PublicAllowedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function publicAllowedOrigins(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PublicAllowedOrigins(), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteCorsOrigin(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteCorsOrigin($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AllowedOriginResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getCorsOrigin(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetCorsOrigin($id), $fetch);
    }
    /**
     * @param array{
     *    "clientId"?: string, //Tenant client whose portal apps to list (anchors may omit it for every client's)
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PortalAppListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listPortalApps(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPortalApps($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreatePortalAppRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatePortalAppResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createPortalApp(?\Logres\Generated\Model\CreatePortalAppRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreatePortalApp($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param array{
     *    "clientId"?: string, //Tenant client that owns the portal app
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deletePortalApp(string $id, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeletePortalApp($id, $queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdatePortalAppRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PortalAppResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updatePortalApp(string $id, ?\Logres\Generated\Model\UpdatePortalAppRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdatePortalApp($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\AssignUnassignedBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AssignUnassignedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function assignUnassignedPortalUsers(string $id, ?\Logres\Generated\Model\AssignUnassignedBody $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AssignUnassignedPortalUsers($id, $requestBody), $fetch);
    }
    /**
     * @param array{
     *    "clientId"?: string, //Tenant client whose portal identities to list
     *    "q"?: string, //Prefix (TERM%) matched case-insensitively against email and name
     *    "portalAppCode"?: string, //Only identities granted this portal app
     *    "unassigned"?: bool, //Only identities granted no portal app (cannot be combined with portalAppCode)
     *    "page"?: int, //0-based page index (default 0)
     *    "size"?: int, //Page size (default 100, max 1000)
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PortalUserListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listPortalUsers(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPortalUsers($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\PortalUserRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PortalUserResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function ensurePortalUser(?\Logres\Generated\Model\PortalUserRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnsurePortalUser($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param array{
     *    "clientId"?: string, //Tenant client whose portal identity to delete
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deletePortalUser(string $id, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeletePortalUser($id, $queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\PortalUserClientBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function activatePortalUser(string $id, ?\Logres\Generated\Model\PortalUserClientBody $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivatePortalUser($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\PortalUserAppGrantBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function grantPortalUserApp(string $id, ?\Logres\Generated\Model\PortalUserAppGrantBody $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GrantPortalUserApp($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $portalAppCode
     * @param array{
     *    "clientId"?: string, //Tenant client that owns the portal identity and app
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function revokePortalUserApp(string $id, string $portalAppCode, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokePortalUserApp($id, $portalAppCode, $queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\PortalUserClientBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deactivatePortalUser(string $id, ?\Logres\Generated\Model\PortalUserClientBody $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeactivatePortalUser($id, $requestBody), $fetch);
    }
    /**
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PrincipalListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listPrincipals(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPrincipals($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreatePrincipalRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatePrincipalResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createPrincipal(?\Logres\Generated\Model\CreatePrincipalRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreatePrincipal($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\BulkImportRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\BulkImportResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function bulkImportUsers(?\Logres\Generated\Model\BulkImportRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\BulkImportUsers($requestBody), $fetch);
    }
    /**
     * @param array{
     *    "email"?: string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CheckEmailDomainResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function checkPrincipalEmailDomain(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CheckPrincipalEmailDomain($queryParameters), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DeveloperUserListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listDeveloperUsers(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListDeveloperUsers(), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\MatchEmailsRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MatchEmailsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function matchPrincipalEmails(?\Logres\Generated\Model\MatchEmailsRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\MatchPrincipalEmails($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\SyncUsersRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncUsersResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncUsers(?\Logres\Generated\Model\SyncUsersRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncUsers($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateUserRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PrincipalResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createUser(?\Logres\Generated\Model\CreateUserRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateUser($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deletePrincipal(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeletePrincipal($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PrincipalResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getPrincipal(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetPrincipal($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdatePrincipalRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PrincipalResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updatePrincipal(string $id, ?\Logres\Generated\Model\UpdatePrincipalRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdatePrincipal($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function activatePrincipal(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ActivatePrincipal($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ApplicationAccessListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listPrincipalApplicationAccess(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPrincipalApplicationAccess($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\AssignApplicationAccessRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SetApplicationAccessResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function assignPrincipalApplicationAccess(string $id, ?\Logres\Generated\Model\AssignApplicationAccessRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AssignPrincipalApplicationAccess($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PrincipalAvailableApplicationsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listPrincipalAvailableApplications(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPrincipalAvailableApplications($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ClientAccessGrantListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listPrincipalClientAccess(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPrincipalClientAccess($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\GrantClientAccessRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ClientAccessGrantResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function grantPrincipalClientAccess(string $id, ?\Logres\Generated\Model\GrantClientAccessRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GrantPrincipalClientAccess($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $clientId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function revokePrincipalClientAccess(string $id, string $clientId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokePrincipalClientAccess($id, $clientId), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\ClientAssociationRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PrincipalResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function setPrincipalClientAssociation(string $id, ?\Logres\Generated\Model\ClientAssociationRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetPrincipalClientAssociation($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deactivatePrincipal(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeactivatePrincipal($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function revokePrincipalDeveloperCredential(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokePrincipalDeveloperCredential($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SetDeveloperCredentialResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function setPrincipalDeveloperCredential(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetPrincipalDeveloperCredential($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function resetPrincipalTwoFactor(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ResetPrincipalTwoFactor($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\ResetPasswordRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ResetPasswordResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function resetPrincipalPassword(string $id, ?\Logres\Generated\Model\ResetPasswordRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ResetPrincipalPassword($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PrincipalRoleListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listPrincipalRoles(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPrincipalRoles($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\AddRoleRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PrincipalResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function addPrincipalRole(string $id, ?\Logres\Generated\Model\AddRoleRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AddPrincipalRole($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\AssignPrincipalRolesRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RolesAssignedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function assignPrincipalRoles(string $id, ?\Logres\Generated\Model\AssignPrincipalRolesRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AssignPrincipalRoles($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $role
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PrincipalResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function removePrincipalRole(string $id, string $role, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RemovePrincipalRole($id, $role), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\SendPasswordResetInputBody $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function sendPrincipalPasswordReset(string $id, ?\Logres\Generated\Model\SendPasswordResetInputBody $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SendPrincipalPasswordReset($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PrincipalVersionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getPrincipalVersion(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetPrincipalVersion($id), $fetch);
    }
    /**
     * @param array{
     *    "application"?: string,
     *    "subdomain"?: string,
     *    "status"?: string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ProcessListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listProcesses(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListProcesses($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateProcessRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createProcess(?\Logres\Generated\Model\CreateProcessRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateProcess($requestBody), $fetch);
    }
    /**
     * @param string $code
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ProcessResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getProcessByCode(string $code, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetProcessByCode($code), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\SyncProcessesByBodyRequest $requestBody
     * @param array{
     *    "removeUnlisted"?: bool, //Remove API/CODE processes not in the list
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function syncProcessesByBody(?\Logres\Generated\Model\SyncProcessesByBodyRequest $requestBody = null, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SyncProcessesByBody($requestBody, $queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteProcess(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteProcess($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ProcessResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getProcess(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetProcess($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateProcessRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateProcess(string $id, ?\Logres\Generated\Model\UpdateProcessRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateProcess($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function archiveProcess(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ArchiveProcess($id), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ListOutputBody|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listResetApprovals(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListResetApprovals(), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function approveResetApproval(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ApproveResetApproval($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatusChangeResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function denyResetApproval(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DenyResetApproval($id), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RoleListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listRoles(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListRoles(), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateRoleRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createRole(?\Logres\Generated\Model\CreateRoleRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateRole($requestBody), $fetch);
    }
    /**
     * @param string $applicationId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RoleResponse[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getRolesByApplication(string $applicationId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetRolesByApplication($applicationId), $fetch);
    }
    /**
     * @param string $code
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RoleResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getRoleByCode(string $code, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetRoleByCode($code), $fetch);
    }
    /**
     * @param string $source
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RoleResponse[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getRolesBySource(string $source, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetRolesBySource($source), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ApplicationFilterListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getRoleApplicationFilters(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetRoleApplicationFilters(), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PermissionListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listPermissions(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListPermissions(), $fetch);
    }
    /**
     * @param string $permission
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deletePermission(string $permission, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeletePermission($permission), $fetch);
    }
    /**
     * @param string $permission
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PermissionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getPermission(string $permission, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetPermission($permission), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteRole(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteRole($id), $fetch);
    }
    /**
     * @param string $id Role id (TSID)
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RoleResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getRole(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetRole($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateRoleRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateRole(string $id, ?\Logres\Generated\Model\UpdateRoleRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateRole($id, $requestBody), $fetch);
    }
    /**
     * @param string $roleName
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RolePermissionListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listRolePermissions(string $roleName, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListRolePermissions($roleName), $fetch);
    }
    /**
     * @param string $roleName
     * @param null|\Logres\Generated\Model\GrantPermissionRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RoleResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function grantRolePermissionByBody(string $roleName, ?\Logres\Generated\Model\GrantPermissionRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GrantRolePermissionByBody($roleName, $requestBody), $fetch);
    }
    /**
     * @param string $roleName
     * @param string $permission
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RoleResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function revokeRolePermission(string $roleName, string $permission, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RevokeRolePermission($roleName, $permission), $fetch);
    }
    /**
     * @param string $roleName
     * @param string $permission
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RoleResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function grantRolePermission(string $roleName, string $permission, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GrantRolePermission($roleName, $permission), $fetch);
    }
    /**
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
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\OffsetPageScheduledJobResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listScheduledJobs(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListScheduledJobs($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateScheduledJobRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createScheduledJob(?\Logres\Generated\Model\CreateScheduledJobRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateScheduledJob($requestBody), $fetch);
    }
    /**
     * @param string $code
     * @param array{
     *    "clientId"?: string, //Optional client scope; omit for platform-scoped lookup
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ScheduledJobResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getScheduledJobByCode(string $code, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetScheduledJobByCode($code, $queryParameters), $fetch);
    }
    /**
     * @param string $instanceId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ScheduledJobInstanceResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getScheduledJobInstance(string $instanceId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetScheduledJobInstance($instanceId), $fetch);
    }
    /**
     * @param string $instanceId
     * @param null|\Logres\Generated\Model\CompleteInstanceRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function completeScheduledJobInstance(string $instanceId, ?\Logres\Generated\Model\CompleteInstanceRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CompleteScheduledJobInstance($instanceId, $requestBody), $fetch);
    }
    /**
     * @param string $instanceId
     * @param null|\Logres\Generated\Model\WriteInstanceLogRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function writeScheduledJobInstanceLog(string $instanceId, ?\Logres\Generated\Model\WriteInstanceLogRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\WriteScheduledJobInstanceLog($instanceId, $requestBody), $fetch);
    }
    /**
     * @param string $instanceId
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ScheduledJobInstanceLogResponse[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listScheduledJobInstanceLogs(string $instanceId, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListScheduledJobInstanceLogs($instanceId), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteScheduledJob(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteScheduledJob($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ScheduledJobResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getScheduledJob(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetScheduledJob($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateScheduledJobRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateScheduledJob(string $id, ?\Logres\Generated\Model\UpdateScheduledJobRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateScheduledJob($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function archiveScheduledJob(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ArchiveScheduledJob($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\FireNowRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FireNowResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function fireScheduledJobNow(string $id, ?\Logres\Generated\Model\FireNowRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\FireScheduledJobNow($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param array{
     *    "status"?: string,
     *    "page"?: int,
     *    "size"?: int,
     *    "limit"?: int,
     *    "pageSize"?: int,
     *    "page_size"?: int,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\OffsetPageScheduledJobInstanceResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listScheduledJobInstances(string $id, array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListScheduledJobInstances($id, $queryParameters), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function pauseScheduledJob(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PauseScheduledJob($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function resumeScheduledJob(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ResumeScheduledJob($id), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ServiceAccountListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listServiceAccounts(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListServiceAccounts(), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateServiceAccountRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreateServiceAccountResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createServiceAccount(?\Logres\Generated\Model\CreateServiceAccountRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateServiceAccount($requestBody), $fetch);
    }
    /**
     * @param string $code
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ServiceAccountResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getServiceAccountByCode(string $code, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetServiceAccountByCode($code), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteServiceAccount(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteServiceAccount($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ServiceAccountResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getServiceAccount(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetServiceAccount($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateServiceAccountRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateServiceAccount(string $id, ?\Logres\Generated\Model\UpdateServiceAccountRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateServiceAccount($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function disableServiceAccountCredentialPublication(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableServiceAccountCredentialPublication($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PublicationResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getServiceAccountCredentialPublication(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetServiceAccountCredentialPublication($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\EnableRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\PublicationResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function enableServiceAccountCredentialPublication(string $id, ?\Logres\Generated\Model\EnableRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableServiceAccountCredentialPublication($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function retryServiceAccountCredentialPublication(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RetryServiceAccountCredentialPublication($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deactivateServiceAccount(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeactivateServiceAccount($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RegenerateAuthTokenResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function regenerateServiceAccountAuthTokenRegenerateAuthToken(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RegenerateServiceAccountAuthTokenRegenerateAuthToken($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RegenerateSigningSecretResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function regenerateServiceAccountSigningSecretRegenerateSecret(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RegenerateServiceAccountSigningSecretRegenerateSecret($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RegenerateSigningSecretResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function regenerateServiceAccountSigningSecretRegenerateSigningSecret(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RegenerateServiceAccountSigningSecretRegenerateSigningSecret($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RegenerateAuthTokenResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function regenerateServiceAccountAuthTokenRegenerateToken(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RegenerateServiceAccountAuthTokenRegenerateToken($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ServiceAccountRoleListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listServiceAccountRoles(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListServiceAccountRoles($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\AssignRolesRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ServiceAccountRolesAssignedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function assignServiceAccountRoles(string $id, ?\Logres\Generated\Model\AssignRolesRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\AssignServiceAccountRoles($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ServiceAccountTokenResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function mintServiceAccountToken(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\MintServiceAccountToken($id), $fetch);
    }
    /**
     * @param array{
     *    "status"?: string,
     *    "clientId"?: string,
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SubscriptionListResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listSubscriptions(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListSubscriptions($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CreateSubscriptionRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CreatedResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function createSubscription(?\Logres\Generated\Model\CreateSubscriptionRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CreateSubscription($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteSubscription(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteSubscription($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\SubscriptionResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getSubscription(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetSubscription($id), $fetch);
    }
    /**
     * @param string $id
     * @param null|\Logres\Generated\Model\UpdateSubscriptionRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function updateSubscription(string $id, ?\Logres\Generated\Model\UpdateSubscriptionRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\UpdateSubscription($id, $requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function disableSubscription(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DisableSubscription($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function enableSubscription(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\EnableSubscription($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function pauseSubscription(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PauseSubscription($id), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function resumeSubscription(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ResumeSubscription($id), $fetch);
    }
    /**
     * @param array{
     *    "clientId"?: string, //Only this client's (its id or identifier)
     *    "period"?: string, //Only those landed on this month's statement, YYYY-MM
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AdjustmentsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listUsageAdjustments(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListUsageAdjustments($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\AdjustmentRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AdjustmentResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function recordUsageAdjustment(?\Logres\Generated\Model\AdjustmentRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RecordUsageAdjustment($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\UsageBatchRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\UsageBatchResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function ingestUsage(?\Logres\Generated\Model\UsageBatchRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\IngestUsage($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\CheckRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\CheckResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function checkUsage(?\Logres\Generated\Model\CheckRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\CheckUsage($requestBody), $fetch);
    }
    /**
     * @param array{
     *    "application"?: string, //Only this application's meters (its code)
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\MetersResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listUsageMeters(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListUsageMeters($queryParameters), $fetch);
    }
    /**
     * @param array{
     *    "clientId"?: string, //Only this client's quotas (its id or identifier)
     *    "meter"?: string, //Only this meter's quotas (its code)
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\QuotasResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listUsageQuotas(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListUsageQuotas($queryParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\SetQuotaRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\QuotaSetResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function setUsageQuota(?\Logres\Generated\Model\SetQuotaRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\SetUsageQuota($requestBody), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function removeUsageQuota(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\RemoveUsageQuota($id), $fetch);
    }
    /**
     * @param array{
     *    "clientId"?: string, //Only this client's (its id or identifier)
     *    "period"?: string, //Only this month's, YYYY-MM
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatementsResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listUsageStatements(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListUsageStatements($queryParameters), $fetch);
    }
    /**
     * @param string $clientId The client's id or identifier
     * @param string $period YYYY-MM
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\StatementResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getUsageStatement(string $clientId, string $period, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetUsageStatement($clientId, $period), $fetch);
    }
    /**
     * @param string $clientId The client's id or identifier
     * @param string $period YYYY-MM
     * @param array $accept Accept content header text/csv|application/json
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getUsageStatementCsv(string $clientId, string $period, string $fetch = self::FETCH_OBJECT, array $accept = [])
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetUsageStatementCsv($clientId, $period, $accept), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\AuthenticateBeginRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\AuthenticateBeginResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function webauthnAuthenticateBegin(?\Logres\Generated\Model\AuthenticateBeginRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\WebauthnAuthenticateBegin($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\AuthenticateCompleteRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\WebauthnAuthenticateCompleteResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function webauthnAuthenticateComplete(?\Logres\Generated\Model\AuthenticateCompleteRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\WebauthnAuthenticateComplete($requestBody), $fetch);
    }
    /**
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\WebauthnCredentialSummary[]|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function listWebauthnCredentials(string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\ListWebauthnCredentials(), $fetch);
    }
    /**
     * @param string $id
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function deleteWebauthnCredential(string $id, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\DeleteWebauthnCredential($id), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\RegisterBeginRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RegisterBeginResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function webauthnRegisterBegin(?\Logres\Generated\Model\RegisterBeginRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\WebauthnRegisterBegin($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\RegisterCompleteRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\RegisterCompleteResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function webauthnRegisterComplete(?\Logres\Generated\Model\RegisterCompleteRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\WebauthnRegisterComplete($requestBody), $fetch);
    }
    /**
     * @param string $digest Lowercase hex sha256 of the artifact (64 characters)
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getFunctionRunnerArtifact(string $digest, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFunctionRunnerArtifact($digest), $fetch);
    }
    /**
     * @param array{
     *    "pool": string, //The runner pool to fetch desired state for
     *    "wait"?: int, //Seconds to hold the request open for a change, capped at control.MaxWait
     *    "runtimes"?: string, //Comma-separated runtimes the runner can run (for example wasm,js). Only versions of these runtimes are returned. Absent means wasm,js.
     * } $queryParameters
     * @param array{
     *    "If-None-Match"?: string,
     * } $headerParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\Desired|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function getFunctionRunnerDesired(array $queryParameters = [], array $headerParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\GetFunctionRunnerDesired($queryParameters, $headerParameters), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\DispatchRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\DispatchResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function postFunctionRunnerDispatchJob(?\Logres\Generated\Model\DispatchRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PostFunctionRunnerDispatchJob($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\EmitRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\EmitResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function postFunctionRunnerEvent(?\Logres\Generated\Model\EmitRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PostFunctionRunnerEvent($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\Heartbeat $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function postFunctionRunnerHeartbeat(?\Logres\Generated\Model\Heartbeat $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PostFunctionRunnerHeartbeat($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\FunctionTokenRequest $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\FunctionTokenResponse|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function postFunctionRunnerToken(?\Logres\Generated\Model\FunctionTokenRequest $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PostFunctionRunnerToken($requestBody), $fetch);
    }
    /**
     * @param null|\Logres\Generated\Model\TraceBatch $requestBody
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null|\Logres\Generated\Model\TraceAck|\Logres\Generated\Model\ErrorModel : \Psr\Http\Message\ResponseInterface)
     */
    public function postFunctionRunnerTraceLog(?\Logres\Generated\Model\TraceBatch $requestBody = null, string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new \Logres\Generated\Endpoint\PostFunctionRunnerTraceLog($requestBody), $fetch);
    }
    public static function create($httpClient = null, array $additionalPlugins = [], array $additionalNormalizers = [])
    {
        if (null === $httpClient) {
            $httpClient = \Http\Discovery\Psr18ClientDiscovery::find();
            $plugins = [];
            if (count($additionalPlugins) > 0) {
                $plugins = array_merge($plugins, $additionalPlugins);
            }
            $httpClient = new \Http\Client\Common\PluginClient($httpClient, $plugins);
        }
        $requestFactory = \Http\Discovery\Psr17FactoryDiscovery::findRequestFactory();
        $streamFactory = \Http\Discovery\Psr17FactoryDiscovery::findStreamFactory();
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Logres\Generated\Normalizer\JaneObjectNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Logres\Generated\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $requestFactory, $serializer, $streamFactory);
    }
}