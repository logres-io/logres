<?php

namespace Logres\Generated\Normalizer;

use Logres\Generated\Runtime\Normalizer\CheckArray;
use Logres\Generated\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class JaneObjectNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    protected $normalizers = [
        
        \Logres\Generated\Model\AccessListResponse::class => \Logres\Generated\Normalizer\AccessListResponseNormalizer::class,
        
        \Logres\Generated\Model\AccessResponse::class => \Logres\Generated\Normalizer\AccessResponseNormalizer::class,
        
        \Logres\Generated\Model\AddNoteRequest::class => \Logres\Generated\Normalizer\AddNoteRequestNormalizer::class,
        
        \Logres\Generated\Model\AddOriginRequest::class => \Logres\Generated\Normalizer\AddOriginRequestNormalizer::class,
        
        \Logres\Generated\Model\AddRoleRequest::class => \Logres\Generated\Normalizer\AddRoleRequestNormalizer::class,
        
        \Logres\Generated\Model\AddSchemaRequest::class => \Logres\Generated\Normalizer\AddSchemaRequestNormalizer::class,
        
        \Logres\Generated\Model\AdjustmentRequest::class => \Logres\Generated\Normalizer\AdjustmentRequestNormalizer::class,
        
        \Logres\Generated\Model\AdjustmentResponse::class => \Logres\Generated\Normalizer\AdjustmentResponseNormalizer::class,
        
        \Logres\Generated\Model\AdjustmentsResponse::class => \Logres\Generated\Normalizer\AdjustmentsResponseNormalizer::class,
        
        \Logres\Generated\Model\AliasResponse::class => \Logres\Generated\Normalizer\AliasResponseNormalizer::class,
        
        \Logres\Generated\Model\AllowedOriginResponse::class => \Logres\Generated\Normalizer\AllowedOriginResponseNormalizer::class,
        
        \Logres\Generated\Model\AnchorDomainListResponse::class => \Logres\Generated\Normalizer\AnchorDomainListResponseNormalizer::class,
        
        \Logres\Generated\Model\AnchorDomainResponse::class => \Logres\Generated\Normalizer\AnchorDomainResponseNormalizer::class,
        
        \Logres\Generated\Model\AnnounceOffboardingRequest::class => \Logres\Generated\Normalizer\AnnounceOffboardingRequestNormalizer::class,
        
        \Logres\Generated\Model\AppBinaryCheckResponse::class => \Logres\Generated\Normalizer\AppBinaryCheckResponseNormalizer::class,
        
        \Logres\Generated\Model\AppBinaryFactsResponse::class => \Logres\Generated\Normalizer\AppBinaryFactsResponseNormalizer::class,
        
        \Logres\Generated\Model\AppBinaryFileResponse::class => \Logres\Generated\Normalizer\AppBinaryFileResponseNormalizer::class,
        
        \Logres\Generated\Model\AppBinaryResponse::class => \Logres\Generated\Normalizer\AppBinaryResponseNormalizer::class,
        
        \Logres\Generated\Model\AppDocsGroup::class => \Logres\Generated\Normalizer\AppDocsGroupNormalizer::class,
        
        \Logres\Generated\Model\AppInstallLinkResponse::class => \Logres\Generated\Normalizer\AppInstallLinkResponseNormalizer::class,
        
        \Logres\Generated\Model\AppInstallLinksResponse::class => \Logres\Generated\Normalizer\AppInstallLinksResponseNormalizer::class,
        
        \Logres\Generated\Model\AppUpdateAssetResponse::class => \Logres\Generated\Normalizer\AppUpdateAssetResponseNormalizer::class,
        
        \Logres\Generated\Model\AppUpdateBranchResponse::class => \Logres\Generated\Normalizer\AppUpdateBranchResponseNormalizer::class,
        
        \Logres\Generated\Model\AppUpdateBranchesResponse::class => \Logres\Generated\Normalizer\AppUpdateBranchesResponseNormalizer::class,
        
        \Logres\Generated\Model\AppUpdateDetailResponse::class => \Logres\Generated\Normalizer\AppUpdateDetailResponseNormalizer::class,
        
        \Logres\Generated\Model\AppUpdateResponse::class => \Logres\Generated\Normalizer\AppUpdateResponseNormalizer::class,
        
        \Logres\Generated\Model\ApplicationAccessListResponse::class => \Logres\Generated\Normalizer\ApplicationAccessListResponseNormalizer::class,
        
        \Logres\Generated\Model\ApplicationAccessResponse::class => \Logres\Generated\Normalizer\ApplicationAccessResponseNormalizer::class,
        
        \Logres\Generated\Model\ApplicationFilterListResponse::class => \Logres\Generated\Normalizer\ApplicationFilterListResponseNormalizer::class,
        
        \Logres\Generated\Model\ApplicationFlagListResponse::class => \Logres\Generated\Normalizer\ApplicationFlagListResponseNormalizer::class,
        
        \Logres\Generated\Model\ApplicationInvitation::class => \Logres\Generated\Normalizer\ApplicationInvitationNormalizer::class,
        
        \Logres\Generated\Model\ApplicationInvitationList::class => \Logres\Generated\Normalizer\ApplicationInvitationListNormalizer::class,
        
        \Logres\Generated\Model\ApplicationListResponse::class => \Logres\Generated\Normalizer\ApplicationListResponseNormalizer::class,
        
        \Logres\Generated\Model\ApplicationLoginClientCredentials::class => \Logres\Generated\Normalizer\ApplicationLoginClientCredentialsNormalizer::class,
        
        \Logres\Generated\Model\ApplicationOAuthClientCredentials::class => \Logres\Generated\Normalizer\ApplicationOAuthClientCredentialsNormalizer::class,
        
        \Logres\Generated\Model\ApplicationProvisionLoginClientResponse::class => \Logres\Generated\Normalizer\ApplicationProvisionLoginClientResponseNormalizer::class,
        
        \Logres\Generated\Model\ApplicationProvisionServiceAccountResponse::class => \Logres\Generated\Normalizer\ApplicationProvisionServiceAccountResponseNormalizer::class,
        
        \Logres\Generated\Model\ApplicationResponse::class => \Logres\Generated\Normalizer\ApplicationResponseNormalizer::class,
        
        \Logres\Generated\Model\ApplicationRolesResponse::class => \Logres\Generated\Normalizer\ApplicationRolesResponseNormalizer::class,
        
        \Logres\Generated\Model\ApplicationServiceAccountCredentials::class => \Logres\Generated\Normalizer\ApplicationServiceAccountCredentialsNormalizer::class,
        
        \Logres\Generated\Model\ApplicationUser::class => \Logres\Generated\Normalizer\ApplicationUserNormalizer::class,
        
        \Logres\Generated\Model\ApplicationUserList::class => \Logres\Generated\Normalizer\ApplicationUserListNormalizer::class,
        
        \Logres\Generated\Model\ApplyIngestionSetRequest::class => \Logres\Generated\Normalizer\ApplyIngestionSetRequestNormalizer::class,
        
        \Logres\Generated\Model\AssignApplicationAccessRequest::class => \Logres\Generated\Normalizer\AssignApplicationAccessRequestNormalizer::class,
        
        \Logres\Generated\Model\AssignPrincipalRolesRequest::class => \Logres\Generated\Normalizer\AssignPrincipalRolesRequestNormalizer::class,
        
        \Logres\Generated\Model\AssignRolesRequest::class => \Logres\Generated\Normalizer\AssignRolesRequestNormalizer::class,
        
        \Logres\Generated\Model\AssignUnassignedBody::class => \Logres\Generated\Normalizer\AssignUnassignedBodyNormalizer::class,
        
        \Logres\Generated\Model\AssignUnassignedResponse::class => \Logres\Generated\Normalizer\AssignUnassignedResponseNormalizer::class,
        
        \Logres\Generated\Model\AttachServiceAccountRequest::class => \Logres\Generated\Normalizer\AttachServiceAccountRequestNormalizer::class,
        
        \Logres\Generated\Model\AttemptDTO::class => \Logres\Generated\Normalizer\AttemptDTONormalizer::class,
        
        \Logres\Generated\Model\AuditLogApplicationIDsResponse::class => \Logres\Generated\Normalizer\AuditLogApplicationIDsResponseNormalizer::class,
        
        \Logres\Generated\Model\AuditLogClientIDsResponse::class => \Logres\Generated\Normalizer\AuditLogClientIDsResponseNormalizer::class,
        
        \Logres\Generated\Model\AuditLogEntityTypesResponse::class => \Logres\Generated\Normalizer\AuditLogEntityTypesResponseNormalizer::class,
        
        \Logres\Generated\Model\AuditLogListResponse::class => \Logres\Generated\Normalizer\AuditLogListResponseNormalizer::class,
        
        \Logres\Generated\Model\AuditLogOperationsResponse::class => \Logres\Generated\Normalizer\AuditLogOperationsResponseNormalizer::class,
        
        \Logres\Generated\Model\AuditLogResponse::class => \Logres\Generated\Normalizer\AuditLogResponseNormalizer::class,
        
        \Logres\Generated\Model\AuthConfigListResponse::class => \Logres\Generated\Normalizer\AuthConfigListResponseNormalizer::class,
        
        \Logres\Generated\Model\AuthConfigResponse::class => \Logres\Generated\Normalizer\AuthConfigResponseNormalizer::class,
        
        \Logres\Generated\Model\AuthenticateBeginRequest::class => \Logres\Generated\Normalizer\AuthenticateBeginRequestNormalizer::class,
        
        \Logres\Generated\Model\AuthenticateBeginResponse::class => \Logres\Generated\Normalizer\AuthenticateBeginResponseNormalizer::class,
        
        \Logres\Generated\Model\AuthenticateCompleteRequest::class => \Logres\Generated\Normalizer\AuthenticateCompleteRequestNormalizer::class,
        
        \Logres\Generated\Model\BatchEventItem::class => \Logres\Generated\Normalizer\BatchEventItemNormalizer::class,
        
        \Logres\Generated\Model\BatchRequest::class => \Logres\Generated\Normalizer\BatchRequestNormalizer::class,
        
        \Logres\Generated\Model\BatchResponse::class => \Logres\Generated\Normalizer\BatchResponseNormalizer::class,
        
        \Logres\Generated\Model\BatchResultItem::class => \Logres\Generated\Normalizer\BatchResultItemNormalizer::class,
        
        \Logres\Generated\Model\BudgetReport::class => \Logres\Generated\Normalizer\BudgetReportNormalizer::class,
        
        \Logres\Generated\Model\BulkImportRequest::class => \Logres\Generated\Normalizer\BulkImportRequestNormalizer::class,
        
        \Logres\Generated\Model\BulkImportResponse::class => \Logres\Generated\Normalizer\BulkImportResponseNormalizer::class,
        
        \Logres\Generated\Model\BulkImportResult::class => \Logres\Generated\Normalizer\BulkImportResultNormalizer::class,
        
        \Logres\Generated\Model\BulkImportUser::class => \Logres\Generated\Normalizer\BulkImportUserNormalizer::class,
        
        \Logres\Generated\Model\BulkIssueFieldBadgesRequest::class => \Logres\Generated\Normalizer\BulkIssueFieldBadgesRequestNormalizer::class,
        
        \Logres\Generated\Model\BulkIssueFieldBadgesResponse::class => \Logres\Generated\Normalizer\BulkIssueFieldBadgesResponseNormalizer::class,
        
        \Logres\Generated\Model\BulkIssuedFieldBadge::class => \Logres\Generated\Normalizer\BulkIssuedFieldBadgeNormalizer::class,
        
        \Logres\Generated\Model\CheckEmailDomainResponse::class => \Logres\Generated\Normalizer\CheckEmailDomainResponseNormalizer::class,
        
        \Logres\Generated\Model\CheckRequest::class => \Logres\Generated\Normalizer\CheckRequestNormalizer::class,
        
        \Logres\Generated\Model\CheckResponse::class => \Logres\Generated\Normalizer\CheckResponseNormalizer::class,
        
        \Logres\Generated\Model\ClaimOffboardingResponse::class => \Logres\Generated\Normalizer\ClaimOffboardingResponseNormalizer::class,
        
        \Logres\Generated\Model\Clause::class => \Logres\Generated\Normalizer\ClauseNormalizer::class,
        
        \Logres\Generated\Model\ClauseDTO::class => \Logres\Generated\Normalizer\ClauseDTONormalizer::class,
        
        \Logres\Generated\Model\ClientAccessGrantListResponse::class => \Logres\Generated\Normalizer\ClientAccessGrantListResponseNormalizer::class,
        
        \Logres\Generated\Model\ClientAccessGrantResponse::class => \Logres\Generated\Normalizer\ClientAccessGrantResponseNormalizer::class,
        
        \Logres\Generated\Model\ClientApplicationResponse::class => \Logres\Generated\Normalizer\ClientApplicationResponseNormalizer::class,
        
        \Logres\Generated\Model\ClientApplicationsResponse::class => \Logres\Generated\Normalizer\ClientApplicationsResponseNormalizer::class,
        
        \Logres\Generated\Model\ClientAssociationRequest::class => \Logres\Generated\Normalizer\ClientAssociationRequestNormalizer::class,
        
        \Logres\Generated\Model\ClientConfigListResponse::class => \Logres\Generated\Normalizer\ClientConfigListResponseNormalizer::class,
        
        \Logres\Generated\Model\ClientConfigResponse::class => \Logres\Generated\Normalizer\ClientConfigResponseNormalizer::class,
        
        \Logres\Generated\Model\ClientFlagItemResponse::class => \Logres\Generated\Normalizer\ClientFlagItemResponseNormalizer::class,
        
        \Logres\Generated\Model\ClientFlagListResponse::class => \Logres\Generated\Normalizer\ClientFlagListResponseNormalizer::class,
        
        \Logres\Generated\Model\ClientListResponse::class => \Logres\Generated\Normalizer\ClientListResponseNormalizer::class,
        
        \Logres\Generated\Model\ClientOverrideResponse::class => \Logres\Generated\Normalizer\ClientOverrideResponseNormalizer::class,
        
        \Logres\Generated\Model\ClientResponse::class => \Logres\Generated\Normalizer\ClientResponseNormalizer::class,
        
        \Logres\Generated\Model\ClientStateListResponse::class => \Logres\Generated\Normalizer\ClientStateListResponseNormalizer::class,
        
        \Logres\Generated\Model\ClientStateOffboarding::class => \Logres\Generated\Normalizer\ClientStateOffboardingNormalizer::class,
        
        \Logres\Generated\Model\ClientStateResponse::class => \Logres\Generated\Normalizer\ClientStateResponseNormalizer::class,
        
        \Logres\Generated\Model\CompleteInstanceRequest::class => \Logres\Generated\Normalizer\CompleteInstanceRequestNormalizer::class,
        
        \Logres\Generated\Model\ConfigEntryDTO::class => \Logres\Generated\Normalizer\ConfigEntryDTONormalizer::class,
        
        \Logres\Generated\Model\ConfigListResponse::class => \Logres\Generated\Normalizer\ConfigListResponseNormalizer::class,
        
        \Logres\Generated\Model\ConfigResponse::class => \Logres\Generated\Normalizer\ConfigResponseNormalizer::class,
        
        \Logres\Generated\Model\ConnectionListResponse::class => \Logres\Generated\Normalizer\ConnectionListResponseNormalizer::class,
        
        \Logres\Generated\Model\ConnectionResponse::class => \Logres\Generated\Normalizer\ConnectionResponseNormalizer::class,
        
        \Logres\Generated\Model\ContextEntryDTO::class => \Logres\Generated\Normalizer\ContextEntryDTONormalizer::class,
        
        \Logres\Generated\Model\CorsOriginListResponse::class => \Logres\Generated\Normalizer\CorsOriginListResponseNormalizer::class,
        
        \Logres\Generated\Model\CreateAnchorDomainRequest::class => \Logres\Generated\Normalizer\CreateAnchorDomainRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateApplicationRequest::class => \Logres\Generated\Normalizer\CreateApplicationRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateAuthConfigRequest::class => \Logres\Generated\Normalizer\CreateAuthConfigRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateClientRequest::class => \Logres\Generated\Normalizer\CreateClientRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateConnectionRequest::class => \Logres\Generated\Normalizer\CreateConnectionRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateDispatchJobDescriptorRequest::class => \Logres\Generated\Normalizer\CreateDispatchJobDescriptorRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateDispatchPoolRequest::class => \Logres\Generated\Normalizer\CreateDispatchPoolRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateDomainRequest::class => \Logres\Generated\Normalizer\CreateDomainRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateEnrolmentCodeRequest::class => \Logres\Generated\Normalizer\CreateEnrolmentCodeRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateEventRequest::class => \Logres\Generated\Normalizer\CreateEventRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateEventResponse::class => \Logres\Generated\Normalizer\CreateEventResponseNormalizer::class,
        
        \Logres\Generated\Model\CreateEventTypeRequest::class => \Logres\Generated\Normalizer\CreateEventTypeRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateFieldSignInCodeRequest::class => \Logres\Generated\Normalizer\CreateFieldSignInCodeRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateFunctionRequest::class => \Logres\Generated\Normalizer\CreateFunctionRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateIdentityProviderRequest::class => \Logres\Generated\Normalizer\CreateIdentityProviderRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateIdpRoleMappingRequest::class => \Logres\Generated\Normalizer\CreateIdpRoleMappingRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateIngestionRequest::class => \Logres\Generated\Normalizer\CreateIngestionRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateInstallLinkRequest::class => \Logres\Generated\Normalizer\CreateInstallLinkRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateJobsRequest::class => \Logres\Generated\Normalizer\CreateJobsRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateJobsResponse::class => \Logres\Generated\Normalizer\CreateJobsResponseNormalizer::class,
        
        \Logres\Generated\Model\CreateMailDomainRequest::class => \Logres\Generated\Normalizer\CreateMailDomainRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateMappingRequest::class => \Logres\Generated\Normalizer\CreateMappingRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateOAuthClientRequest::class => \Logres\Generated\Normalizer\CreateOAuthClientRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateOAuthClientResponse::class => \Logres\Generated\Normalizer\CreateOAuthClientResponseNormalizer::class,
        
        \Logres\Generated\Model\CreatePortalAppRequest::class => \Logres\Generated\Normalizer\CreatePortalAppRequestNormalizer::class,
        
        \Logres\Generated\Model\CreatePortalAppResponse::class => \Logres\Generated\Normalizer\CreatePortalAppResponseNormalizer::class,
        
        \Logres\Generated\Model\CreatePrincipalRequest::class => \Logres\Generated\Normalizer\CreatePrincipalRequestNormalizer::class,
        
        \Logres\Generated\Model\CreatePrincipalResponse::class => \Logres\Generated\Normalizer\CreatePrincipalResponseNormalizer::class,
        
        \Logres\Generated\Model\CreateProcessRequest::class => \Logres\Generated\Normalizer\CreateProcessRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateRoleRequest::class => \Logres\Generated\Normalizer\CreateRoleRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateScheduledJobRequest::class => \Logres\Generated\Normalizer\CreateScheduledJobRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateServiceAccountRequest::class => \Logres\Generated\Normalizer\CreateServiceAccountRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateServiceAccountResponse::class => \Logres\Generated\Normalizer\CreateServiceAccountResponseNormalizer::class,
        
        \Logres\Generated\Model\CreateSubscriptionRequest::class => \Logres\Generated\Normalizer\CreateSubscriptionRequestNormalizer::class,
        
        \Logres\Generated\Model\CreateUserRequest::class => \Logres\Generated\Normalizer\CreateUserRequestNormalizer::class,
        
        \Logres\Generated\Model\CreatedEvent::class => \Logres\Generated\Normalizer\CreatedEventNormalizer::class,
        
        \Logres\Generated\Model\CreatedResponse::class => \Logres\Generated\Normalizer\CreatedResponseNormalizer::class,
        
        \Logres\Generated\Model\DNSRecord::class => \Logres\Generated\Normalizer\DNSRecordNormalizer::class,
        
        \Logres\Generated\Model\DeleteClientPhotosResponse::class => \Logres\Generated\Normalizer\DeleteClientPhotosResponseNormalizer::class,
        
        \Logres\Generated\Model\DeliveryPlan::class => \Logres\Generated\Normalizer\DeliveryPlanNormalizer::class,
        
        \Logres\Generated\Model\Desired::class => \Logres\Generated\Normalizer\DesiredNormalizer::class,
        
        \Logres\Generated\Model\DeveloperUserListResponse::class => \Logres\Generated\Normalizer\DeveloperUserListResponseNormalizer::class,
        
        \Logres\Generated\Model\DisableFieldSharedWorkersResponse::class => \Logres\Generated\Normalizer\DisableFieldSharedWorkersResponseNormalizer::class,
        
        \Logres\Generated\Model\Dispatch::class => \Logres\Generated\Normalizer\DispatchNormalizer::class,
        
        \Logres\Generated\Model\DispatchJobDescriptorListResponse::class => \Logres\Generated\Normalizer\DispatchJobDescriptorListResponseNormalizer::class,
        
        \Logres\Generated\Model\DispatchJobDescriptorResponse::class => \Logres\Generated\Normalizer\DispatchJobDescriptorResponseNormalizer::class,
        
        \Logres\Generated\Model\DispatchJobFilterOptionsResponse::class => \Logres\Generated\Normalizer\DispatchJobFilterOptionsResponseNormalizer::class,
        
        \Logres\Generated\Model\DispatchJobRead::class => \Logres\Generated\Normalizer\DispatchJobReadNormalizer::class,
        
        \Logres\Generated\Model\DispatchJobResponse::class => \Logres\Generated\Normalizer\DispatchJobResponseNormalizer::class,
        
        \Logres\Generated\Model\DispatchPoolListResponse::class => \Logres\Generated\Normalizer\DispatchPoolListResponseNormalizer::class,
        
        \Logres\Generated\Model\DispatchPoolResponse::class => \Logres\Generated\Normalizer\DispatchPoolResponseNormalizer::class,
        
        \Logres\Generated\Model\DispatchRequest::class => \Logres\Generated\Normalizer\DispatchRequestNormalizer::class,
        
        \Logres\Generated\Model\DispatchResponse::class => \Logres\Generated\Normalizer\DispatchResponseNormalizer::class,
        
        \Logres\Generated\Model\DocListResponse::class => \Logres\Generated\Normalizer\DocListResponseNormalizer::class,
        
        \Logres\Generated\Model\DocResponse::class => \Logres\Generated\Normalizer\DocResponseNormalizer::class,
        
        \Logres\Generated\Model\DocSummary::class => \Logres\Generated\Normalizer\DocSummaryNormalizer::class,
        
        \Logres\Generated\Model\DomainResponse::class => \Logres\Generated\Normalizer\DomainResponseNormalizer::class,
        
        \Logres\Generated\Model\EditPayloadRequest::class => \Logres\Generated\Normalizer\EditPayloadRequestNormalizer::class,
        
        \Logres\Generated\Model\EmitRequest::class => \Logres\Generated\Normalizer\EmitRequestNormalizer::class,
        
        \Logres\Generated\Model\EmitResponse::class => \Logres\Generated\Normalizer\EmitResponseNormalizer::class,
        
        \Logres\Generated\Model\EnableFieldSharedWorkersRequest::class => \Logres\Generated\Normalizer\EnableFieldSharedWorkersRequestNormalizer::class,
        
        \Logres\Generated\Model\EnableRequest::class => \Logres\Generated\Normalizer\EnableRequestNormalizer::class,
        
        \Logres\Generated\Model\EnableTraceRequest::class => \Logres\Generated\Normalizer\EnableTraceRequestNormalizer::class,
        
        \Logres\Generated\Model\EnsureFieldWorkerRequest::class => \Logres\Generated\Normalizer\EnsureFieldWorkerRequestNormalizer::class,
        
        \Logres\Generated\Model\ErrorModel::class => \Logres\Generated\Normalizer\ErrorModelNormalizer::class,
        
        \Logres\Generated\Model\Event::class => \Logres\Generated\Normalizer\EventNormalizer::class,
        
        \Logres\Generated\Model\EventFilterOption::class => \Logres\Generated\Normalizer\EventFilterOptionNormalizer::class,
        
        \Logres\Generated\Model\EventFilterOptionsResponse::class => \Logres\Generated\Normalizer\EventFilterOptionsResponseNormalizer::class,
        
        \Logres\Generated\Model\EventRead::class => \Logres\Generated\Normalizer\EventReadNormalizer::class,
        
        \Logres\Generated\Model\EventResponse::class => \Logres\Generated\Normalizer\EventResponseNormalizer::class,
        
        \Logres\Generated\Model\EventTypeBindingDTO::class => \Logres\Generated\Normalizer\EventTypeBindingDTONormalizer::class,
        
        \Logres\Generated\Model\EventTypeListResponse::class => \Logres\Generated\Normalizer\EventTypeListResponseNormalizer::class,
        
        \Logres\Generated\Model\EventTypeResponse::class => \Logres\Generated\Normalizer\EventTypeResponseNormalizer::class,
        
        \Logres\Generated\Model\ExchangeWindow::class => \Logres\Generated\Normalizer\ExchangeWindowNormalizer::class,
        
        \Logres\Generated\Model\Failure::class => \Logres\Generated\Normalizer\FailureNormalizer::class,
        
        \Logres\Generated\Model\FieldAppRef::class => \Logres\Generated\Normalizer\FieldAppRefNormalizer::class,
        
        \Logres\Generated\Model\FieldBadgeIssuedResponse::class => \Logres\Generated\Normalizer\FieldBadgeIssuedResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldBadgeListResponse::class => \Logres\Generated\Normalizer\FieldBadgeListResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldBadgeResponse::class => \Logres\Generated\Normalizer\FieldBadgeResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldDeviceListResponse::class => \Logres\Generated\Normalizer\FieldDeviceListResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldDeviceResponse::class => \Logres\Generated\Normalizer\FieldDeviceResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldEnrolmentCodeResponse::class => \Logres\Generated\Normalizer\FieldEnrolmentCodeResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldError::class => \Logres\Generated\Normalizer\FieldErrorNormalizer::class,
        
        \Logres\Generated\Model\FieldLinkedPrincipalRef::class => \Logres\Generated\Normalizer\FieldLinkedPrincipalRefNormalizer::class,
        
        \Logres\Generated\Model\FieldPolicyApplicationResponse::class => \Logres\Generated\Normalizer\FieldPolicyApplicationResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldPolicyBoolMember::class => \Logres\Generated\Normalizer\FieldPolicyBoolMemberNormalizer::class,
        
        \Logres\Generated\Model\FieldPolicyIntMember::class => \Logres\Generated\Normalizer\FieldPolicyIntMemberNormalizer::class,
        
        \Logres\Generated\Model\FieldPolicyMembers::class => \Logres\Generated\Normalizer\FieldPolicyMembersNormalizer::class,
        
        \Logres\Generated\Model\FieldPolicyOverrideListResponse::class => \Logres\Generated\Normalizer\FieldPolicyOverrideListResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldPolicyOverrideSummary::class => \Logres\Generated\Normalizer\FieldPolicyOverrideSummaryNormalizer::class,
        
        \Logres\Generated\Model\FieldPolicyOverrideValues::class => \Logres\Generated\Normalizer\FieldPolicyOverrideValuesNormalizer::class,
        
        \Logres\Generated\Model\FieldPolicyResponse::class => \Logres\Generated\Normalizer\FieldPolicyResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldSharedWorkerAppResponse::class => \Logres\Generated\Normalizer\FieldSharedWorkerAppResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldSharedWorkerAppsResponse::class => \Logres\Generated\Normalizer\FieldSharedWorkerAppsResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldSignInCodeResponse::class => \Logres\Generated\Normalizer\FieldSignInCodeResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldTokenActor::class => \Logres\Generated\Normalizer\FieldTokenActorNormalizer::class,
        
        \Logres\Generated\Model\FieldTokenIntrospectRequest::class => \Logres\Generated\Normalizer\FieldTokenIntrospectRequestNormalizer::class,
        
        \Logres\Generated\Model\FieldTokenIntrospectResponse::class => \Logres\Generated\Normalizer\FieldTokenIntrospectResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldUnlockKeyAttestation::class => \Logres\Generated\Normalizer\FieldUnlockKeyAttestationNormalizer::class,
        
        \Logres\Generated\Model\FieldUnlockKeyListResponse::class => \Logres\Generated\Normalizer\FieldUnlockKeyListResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldUnlockKeyResponse::class => \Logres\Generated\Normalizer\FieldUnlockKeyResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldWorkerAppRef::class => \Logres\Generated\Normalizer\FieldWorkerAppRefNormalizer::class,
        
        \Logres\Generated\Model\FieldWorkerBadgeRef::class => \Logres\Generated\Normalizer\FieldWorkerBadgeRefNormalizer::class,
        
        \Logres\Generated\Model\FieldWorkerListResponse::class => \Logres\Generated\Normalizer\FieldWorkerListResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldWorkerPhoto::class => \Logres\Generated\Normalizer\FieldWorkerPhotoNormalizer::class,
        
        \Logres\Generated\Model\FieldWorkerResponse::class => \Logres\Generated\Normalizer\FieldWorkerResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldWorkerSignInListResponse::class => \Logres\Generated\Normalizer\FieldWorkerSignInListResponseNormalizer::class,
        
        \Logres\Generated\Model\FieldWorkerSignInResponse::class => \Logres\Generated\Normalizer\FieldWorkerSignInResponseNormalizer::class,
        
        \Logres\Generated\Model\FileStoredResponse::class => \Logres\Generated\Normalizer\FileStoredResponseNormalizer::class,
        
        \Logres\Generated\Model\FireNowRequest::class => \Logres\Generated\Normalizer\FireNowRequestNormalizer::class,
        
        \Logres\Generated\Model\FireNowResponse::class => \Logres\Generated\Normalizer\FireNowResponseNormalizer::class,
        
        \Logres\Generated\Model\FlagDetailResponse::class => \Logres\Generated\Normalizer\FlagDetailResponseNormalizer::class,
        
        \Logres\Generated\Model\FlagListResponse::class => \Logres\Generated\Normalizer\FlagListResponseNormalizer::class,
        
        \Logres\Generated\Model\FlagSummaryResponse::class => \Logres\Generated\Normalizer\FlagSummaryResponseNormalizer::class,
        
        \Logres\Generated\Model\_Function::class => \Logres\Generated\Normalizer\FunctionNormalizer::class,
        
        \Logres\Generated\Model\FunctionResponse::class => \Logres\Generated\Normalizer\FunctionResponseNormalizer::class,
        
        \Logres\Generated\Model\FunctionTokenRequest::class => \Logres\Generated\Normalizer\FunctionTokenRequestNormalizer::class,
        
        \Logres\Generated\Model\FunctionTokenResponse::class => \Logres\Generated\Normalizer\FunctionTokenResponseNormalizer::class,
        
        \Logres\Generated\Model\GrantAccessRequest::class => \Logres\Generated\Normalizer\GrantAccessRequestNormalizer::class,
        
        \Logres\Generated\Model\GrantClientAccessRequest::class => \Logres\Generated\Normalizer\GrantClientAccessRequestNormalizer::class,
        
        \Logres\Generated\Model\GrantFieldWorkerAppRequest::class => \Logres\Generated\Normalizer\GrantFieldWorkerAppRequestNormalizer::class,
        
        \Logres\Generated\Model\GrantPermissionRequest::class => \Logres\Generated\Normalizer\GrantPermissionRequestNormalizer::class,
        
        \Logres\Generated\Model\Heartbeat::class => \Logres\Generated\Normalizer\HeartbeatNormalizer::class,
        
        \Logres\Generated\Model\IDResponse::class => \Logres\Generated\Normalizer\IDResponseNormalizer::class,
        
        \Logres\Generated\Model\IdentityProviderListResponse::class => \Logres\Generated\Normalizer\IdentityProviderListResponseNormalizer::class,
        
        \Logres\Generated\Model\IdentityProviderResponse::class => \Logres\Generated\Normalizer\IdentityProviderResponseNormalizer::class,
        
        \Logres\Generated\Model\IdpRoleMappingListResponse::class => \Logres\Generated\Normalizer\IdpRoleMappingListResponseNormalizer::class,
        
        \Logres\Generated\Model\IdpRoleMappingResponse::class => \Logres\Generated\Normalizer\IdpRoleMappingResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionConfigDeletedResponse::class => \Logres\Generated\Normalizer\IngestionConfigDeletedResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionConfigResponse::class => \Logres\Generated\Normalizer\IngestionConfigResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionConfigSecret::class => \Logres\Generated\Normalizer\IngestionConfigSecretNormalizer::class,
        
        \Logres\Generated\Model\IngestionConfigStatus::class => \Logres\Generated\Normalizer\IngestionConfigStatusNormalizer::class,
        
        \Logres\Generated\Model\IngestionConfigWritten::class => \Logres\Generated\Normalizer\IngestionConfigWrittenNormalizer::class,
        
        \Logres\Generated\Model\IngestionDefinition::class => \Logres\Generated\Normalizer\IngestionDefinitionNormalizer::class,
        
        \Logres\Generated\Model\IngestionEnableTraceRequest::class => \Logres\Generated\Normalizer\IngestionEnableTraceRequestNormalizer::class,
        
        \Logres\Generated\Model\IngestionFailureListResponse::class => \Logres\Generated\Normalizer\IngestionFailureListResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionFailureResponse::class => \Logres\Generated\Normalizer\IngestionFailureResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionHistoryEntry::class => \Logres\Generated\Normalizer\IngestionHistoryEntryNormalizer::class,
        
        \Logres\Generated\Model\IngestionHistoryResponse::class => \Logres\Generated\Normalizer\IngestionHistoryResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionListResponse::class => \Logres\Generated\Normalizer\IngestionListResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionResponse::class => \Logres\Generated\Normalizer\IngestionResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionSaveOutcome::class => \Logres\Generated\Normalizer\IngestionSaveOutcomeNormalizer::class,
        
        \Logres\Generated\Model\IngestionSecretFetchResponse::class => \Logres\Generated\Normalizer\IngestionSecretFetchResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionSecretListResponse::class => \Logres\Generated\Normalizer\IngestionSecretListResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionSecretResponse::class => \Logres\Generated\Normalizer\IngestionSecretResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionSetApplyListResponse::class => \Logres\Generated\Normalizer\IngestionSetApplyListResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionSetApplyResponse::class => \Logres\Generated\Normalizer\IngestionSetApplyResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionSetArchiveResponse::class => \Logres\Generated\Normalizer\IngestionSetArchiveResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionSetItem::class => \Logres\Generated\Normalizer\IngestionSetItemNormalizer::class,
        
        \Logres\Generated\Model\IngestionSetListResponse::class => \Logres\Generated\Normalizer\IngestionSetListResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionSetPlanResponse::class => \Logres\Generated\Normalizer\IngestionSetPlanResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionSetReleaseResponse::class => \Logres\Generated\Normalizer\IngestionSetReleaseResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionSetResponse::class => \Logres\Generated\Normalizer\IngestionSetResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionSourceKindListResponse::class => \Logres\Generated\Normalizer\IngestionSourceKindListResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionSourceKindResponse::class => \Logres\Generated\Normalizer\IngestionSourceKindResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionTestResponse::class => \Logres\Generated\Normalizer\IngestionTestResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionTraceAck::class => \Logres\Generated\Normalizer\IngestionTraceAckNormalizer::class,
        
        \Logres\Generated\Model\IngestionTraceBatch::class => \Logres\Generated\Normalizer\IngestionTraceBatchNormalizer::class,
        
        \Logres\Generated\Model\IngestionTraceLogResponse::class => \Logres\Generated\Normalizer\IngestionTraceLogResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionTraceRecord::class => \Logres\Generated\Normalizer\IngestionTraceRecordNormalizer::class,
        
        \Logres\Generated\Model\IngestionTraceRecordResponse::class => \Logres\Generated\Normalizer\IngestionTraceRecordResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionTraceStateResponse::class => \Logres\Generated\Normalizer\IngestionTraceStateResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionVersionListResponse::class => \Logres\Generated\Normalizer\IngestionVersionListResponseNormalizer::class,
        
        \Logres\Generated\Model\IngestionVersionResponse::class => \Logres\Generated\Normalizer\IngestionVersionResponseNormalizer::class,
        
        \Logres\Generated\Model\InstallLinkWithTokenResponse::class => \Logres\Generated\Normalizer\InstallLinkWithTokenResponseNormalizer::class,
        
        \Logres\Generated\Model\InviteApplicationUserRequest::class => \Logres\Generated\Normalizer\InviteApplicationUserRequestNormalizer::class,
        
        \Logres\Generated\Model\InviteApplicationUserResponse::class => \Logres\Generated\Normalizer\InviteApplicationUserResponseNormalizer::class,
        
        \Logres\Generated\Model\IssueFieldBadgeRequest::class => \Logres\Generated\Normalizer\IssueFieldBadgeRequestNormalizer::class,
        
        \Logres\Generated\Model\ItemResponse::class => \Logres\Generated\Normalizer\ItemResponseNormalizer::class,
        
        \Logres\Generated\Model\JobRecord::class => \Logres\Generated\Normalizer\JobRecordNormalizer::class,
        
        \Logres\Generated\Model\JobResult::class => \Logres\Generated\Normalizer\JobResultNormalizer::class,
        
        \Logres\Generated\Model\KV::class => \Logres\Generated\Normalizer\KVNormalizer::class,
        
        \Logres\Generated\Model\Limits::class => \Logres\Generated\Normalizer\LimitsNormalizer::class,
        
        \Logres\Generated\Model\LimitsDTO::class => \Logres\Generated\Normalizer\LimitsDTONormalizer::class,
        
        \Logres\Generated\Model\LinkFieldWorkerRequest::class => \Logres\Generated\Normalizer\LinkFieldWorkerRequestNormalizer::class,
        
        \Logres\Generated\Model\LinkedOAuthClient::class => \Logres\Generated\Normalizer\LinkedOAuthClientNormalizer::class,
        
        \Logres\Generated\Model\ListOutputBody::class => \Logres\Generated\Normalizer\ListOutputBodyNormalizer::class,
        
        \Logres\Generated\Model\ListResourcesOutputBody::class => \Logres\Generated\Normalizer\ListResourcesOutputBodyNormalizer::class,
        
        \Logres\Generated\Model\LoginAttemptListResponse::class => \Logres\Generated\Normalizer\LoginAttemptListResponseNormalizer::class,
        
        \Logres\Generated\Model\LoginAttemptResponse::class => \Logres\Generated\Normalizer\LoginAttemptResponseNormalizer::class,
        
        \Logres\Generated\Model\MailAddress::class => \Logres\Generated\Normalizer\MailAddressNormalizer::class,
        
        \Logres\Generated\Model\MailBatchRequest::class => \Logres\Generated\Normalizer\MailBatchRequestNormalizer::class,
        
        \Logres\Generated\Model\MailBatchResponse::class => \Logres\Generated\Normalizer\MailBatchResponseNormalizer::class,
        
        \Logres\Generated\Model\MailDeliveriesResponse::class => \Logres\Generated\Normalizer\MailDeliveriesResponseNormalizer::class,
        
        \Logres\Generated\Model\MailDeliveryResponse::class => \Logres\Generated\Normalizer\MailDeliveryResponseNormalizer::class,
        
        \Logres\Generated\Model\MailDomainResponse::class => \Logres\Generated\Normalizer\MailDomainResponseNormalizer::class,
        
        \Logres\Generated\Model\MailDomainsResponse::class => \Logres\Generated\Normalizer\MailDomainsResponseNormalizer::class,
        
        \Logres\Generated\Model\MailItem::class => \Logres\Generated\Normalizer\MailItemNormalizer::class,
        
        \Logres\Generated\Model\MailLimitResponse::class => \Logres\Generated\Normalizer\MailLimitResponseNormalizer::class,
        
        \Logres\Generated\Model\MailLimitsResponse::class => \Logres\Generated\Normalizer\MailLimitsResponseNormalizer::class,
        
        \Logres\Generated\Model\MailPauseResponse::class => \Logres\Generated\Normalizer\MailPauseResponseNormalizer::class,
        
        \Logres\Generated\Model\MailPausesResponse::class => \Logres\Generated\Normalizer\MailPausesResponseNormalizer::class,
        
        \Logres\Generated\Model\MailResult::class => \Logres\Generated\Normalizer\MailResultNormalizer::class,
        
        \Logres\Generated\Model\MailSenderResponse::class => \Logres\Generated\Normalizer\MailSenderResponseNormalizer::class,
        
        \Logres\Generated\Model\MailSendersResponse::class => \Logres\Generated\Normalizer\MailSendersResponseNormalizer::class,
        
        \Logres\Generated\Model\MailSettings::class => \Logres\Generated\Normalizer\MailSettingsNormalizer::class,
        
        \Logres\Generated\Model\MailSuppressionResponse::class => \Logres\Generated\Normalizer\MailSuppressionResponseNormalizer::class,
        
        \Logres\Generated\Model\MailSuppressionsResponse::class => \Logres\Generated\Normalizer\MailSuppressionsResponseNormalizer::class,
        
        \Logres\Generated\Model\MailTypeResponse::class => \Logres\Generated\Normalizer\MailTypeResponseNormalizer::class,
        
        \Logres\Generated\Model\MailTypeSettingsRequest::class => \Logres\Generated\Normalizer\MailTypeSettingsRequestNormalizer::class,
        
        \Logres\Generated\Model\MailTypesResponse::class => \Logres\Generated\Normalizer\MailTypesResponseNormalizer::class,
        
        \Logres\Generated\Model\MappingListResponse::class => \Logres\Generated\Normalizer\MappingListResponseNormalizer::class,
        
        \Logres\Generated\Model\MappingResponse::class => \Logres\Generated\Normalizer\MappingResponseNormalizer::class,
        
        \Logres\Generated\Model\MatchEmailsRequest::class => \Logres\Generated\Normalizer\MatchEmailsRequestNormalizer::class,
        
        \Logres\Generated\Model\MatchEmailsResponse::class => \Logres\Generated\Normalizer\MatchEmailsResponseNormalizer::class,
        
        \Logres\Generated\Model\MetadataDTO::class => \Logres\Generated\Normalizer\MetadataDTONormalizer::class,
        
        \Logres\Generated\Model\MeterResponse::class => \Logres\Generated\Normalizer\MeterResponseNormalizer::class,
        
        \Logres\Generated\Model\MetersResponse::class => \Logres\Generated\Normalizer\MetersResponseNormalizer::class,
        
        \Logres\Generated\Model\MissingFilesRequest::class => \Logres\Generated\Normalizer\MissingFilesRequestNormalizer::class,
        
        \Logres\Generated\Model\MissingFilesResponse::class => \Logres\Generated\Normalizer\MissingFilesResponseNormalizer::class,
        
        \Logres\Generated\Model\MoveProviderRequest::class => \Logres\Generated\Normalizer\MoveProviderRequestNormalizer::class,
        
        \Logres\Generated\Model\MoveProviderResponse::class => \Logres\Generated\Normalizer\MoveProviderResponseNormalizer::class,
        
        \Logres\Generated\Model\NoteResponse::class => \Logres\Generated\Normalizer\NoteResponseNormalizer::class,
        
        \Logres\Generated\Model\OAuthClientApplicationRef::class => \Logres\Generated\Normalizer\OAuthClientApplicationRefNormalizer::class,
        
        \Logres\Generated\Model\OAuthClientListResponse::class => \Logres\Generated\Normalizer\OAuthClientListResponseNormalizer::class,
        
        \Logres\Generated\Model\OAuthClientResponse::class => \Logres\Generated\Normalizer\OAuthClientResponseNormalizer::class,
        
        \Logres\Generated\Model\OAuthResourceResponse::class => \Logres\Generated\Normalizer\OAuthResourceResponseNormalizer::class,
        
        \Logres\Generated\Model\OffboardingListResponse::class => \Logres\Generated\Normalizer\OffboardingListResponseNormalizer::class,
        
        \Logres\Generated\Model\OffboardingResponse::class => \Logres\Generated\Normalizer\OffboardingResponseNormalizer::class,
        
        \Logres\Generated\Model\OffsetPageAppBinaryResponse::class => \Logres\Generated\Normalizer\OffsetPageAppBinaryResponseNormalizer::class,
        
        \Logres\Generated\Model\OffsetPageAppUpdateResponse::class => \Logres\Generated\Normalizer\OffsetPageAppUpdateResponseNormalizer::class,
        
        \Logres\Generated\Model\OffsetPageFunctionResponse::class => \Logres\Generated\Normalizer\OffsetPageFunctionResponseNormalizer::class,
        
        \Logres\Generated\Model\OffsetPageScheduledJobInstanceResponse::class => \Logres\Generated\Normalizer\OffsetPageScheduledJobInstanceResponseNormalizer::class,
        
        \Logres\Generated\Model\OffsetPageScheduledJobResponse::class => \Logres\Generated\Normalizer\OffsetPageScheduledJobResponseNormalizer::class,
        
        \Logres\Generated\Model\PatchFieldPolicyOverrideRequest::class => \Logres\Generated\Normalizer\PatchFieldPolicyOverrideRequestNormalizer::class,
        
        \Logres\Generated\Model\PauseMailRequest::class => \Logres\Generated\Normalizer\PauseMailRequestNormalizer::class,
        
        \Logres\Generated\Model\PermissionListResponse::class => \Logres\Generated\Normalizer\PermissionListResponseNormalizer::class,
        
        \Logres\Generated\Model\PermissionResponse::class => \Logres\Generated\Normalizer\PermissionResponseNormalizer::class,
        
        \Logres\Generated\Model\PollRequest::class => \Logres\Generated\Normalizer\PollRequestNormalizer::class,
        
        \Logres\Generated\Model\PollResponse::class => \Logres\Generated\Normalizer\PollResponseNormalizer::class,
        
        \Logres\Generated\Model\PoolConfig::class => \Logres\Generated\Normalizer\PoolConfigNormalizer::class,
        
        \Logres\Generated\Model\PortalAppListResponse::class => \Logres\Generated\Normalizer\PortalAppListResponseNormalizer::class,
        
        \Logres\Generated\Model\PortalAppResponse::class => \Logres\Generated\Normalizer\PortalAppResponseNormalizer::class,
        
        \Logres\Generated\Model\PortalUserAppGrantBody::class => \Logres\Generated\Normalizer\PortalUserAppGrantBodyNormalizer::class,
        
        \Logres\Generated\Model\PortalUserAppRef::class => \Logres\Generated\Normalizer\PortalUserAppRefNormalizer::class,
        
        \Logres\Generated\Model\PortalUserClientBody::class => \Logres\Generated\Normalizer\PortalUserClientBodyNormalizer::class,
        
        \Logres\Generated\Model\PortalUserListItem::class => \Logres\Generated\Normalizer\PortalUserListItemNormalizer::class,
        
        \Logres\Generated\Model\PortalUserListResponse::class => \Logres\Generated\Normalizer\PortalUserListResponseNormalizer::class,
        
        \Logres\Generated\Model\PortalUserRequest::class => \Logres\Generated\Normalizer\PortalUserRequestNormalizer::class,
        
        \Logres\Generated\Model\PortalUserResponse::class => \Logres\Generated\Normalizer\PortalUserResponseNormalizer::class,
        
        \Logres\Generated\Model\PrincipalAvailableApplication::class => \Logres\Generated\Normalizer\PrincipalAvailableApplicationNormalizer::class,
        
        \Logres\Generated\Model\PrincipalAvailableApplicationsResponse::class => \Logres\Generated\Normalizer\PrincipalAvailableApplicationsResponseNormalizer::class,
        
        \Logres\Generated\Model\PrincipalListResponse::class => \Logres\Generated\Normalizer\PrincipalListResponseNormalizer::class,
        
        \Logres\Generated\Model\PrincipalResponse::class => \Logres\Generated\Normalizer\PrincipalResponseNormalizer::class,
        
        \Logres\Generated\Model\PrincipalRoleAssignmentDTO::class => \Logres\Generated\Normalizer\PrincipalRoleAssignmentDTONormalizer::class,
        
        \Logres\Generated\Model\PrincipalRoleListResponse::class => \Logres\Generated\Normalizer\PrincipalRoleListResponseNormalizer::class,
        
        \Logres\Generated\Model\PrincipalVersionResponse::class => \Logres\Generated\Normalizer\PrincipalVersionResponseNormalizer::class,
        
        \Logres\Generated\Model\ProcessListResponse::class => \Logres\Generated\Normalizer\ProcessListResponseNormalizer::class,
        
        \Logres\Generated\Model\ProcessResponse::class => \Logres\Generated\Normalizer\ProcessResponseNormalizer::class,
        
        \Logres\Generated\Model\ProvisionLoginClientRequest::class => \Logres\Generated\Normalizer\ProvisionLoginClientRequestNormalizer::class,
        
        \Logres\Generated\Model\ProvisionServiceAccountRequest::class => \Logres\Generated\Normalizer\ProvisionServiceAccountRequestNormalizer::class,
        
        \Logres\Generated\Model\PruneVersionsRequest::class => \Logres\Generated\Normalizer\PruneVersionsRequestNormalizer::class,
        
        \Logres\Generated\Model\PruneVersionsResponse::class => \Logres\Generated\Normalizer\PruneVersionsResponseNormalizer::class,
        
        \Logres\Generated\Model\PrunedVersionResponse::class => \Logres\Generated\Normalizer\PrunedVersionResponseNormalizer::class,
        
        \Logres\Generated\Model\PublicAllowedResponse::class => \Logres\Generated\Normalizer\PublicAllowedResponseNormalizer::class,
        
        \Logres\Generated\Model\PublicationResponse::class => \Logres\Generated\Normalizer\PublicationResponseNormalizer::class,
        
        \Logres\Generated\Model\PublishAssetRequest::class => \Logres\Generated\Normalizer\PublishAssetRequestNormalizer::class,
        
        \Logres\Generated\Model\PublishBinaryRequest::class => \Logres\Generated\Normalizer\PublishBinaryRequestNormalizer::class,
        
        \Logres\Generated\Model\PublishBinaryResponse::class => \Logres\Generated\Normalizer\PublishBinaryResponseNormalizer::class,
        
        \Logres\Generated\Model\PublishLaunchAssetRequest::class => \Logres\Generated\Normalizer\PublishLaunchAssetRequestNormalizer::class,
        
        \Logres\Generated\Model\PublishUpdateRequest::class => \Logres\Generated\Normalizer\PublishUpdateRequestNormalizer::class,
        
        \Logres\Generated\Model\PublishVersionRequest::class => \Logres\Generated\Normalizer\PublishVersionRequestNormalizer::class,
        
        \Logres\Generated\Model\PushSettings::class => \Logres\Generated\Normalizer\PushSettingsNormalizer::class,
        
        \Logres\Generated\Model\PushSettingsResponse::class => \Logres\Generated\Normalizer\PushSettingsResponseNormalizer::class,
        
        \Logres\Generated\Model\PushSettingsResponseEffectiveStruct::class => \Logres\Generated\Normalizer\PushSettingsResponseEffectiveStructNormalizer::class,
        
        \Logres\Generated\Model\PushSyncCounts::class => \Logres\Generated\Normalizer\PushSyncCountsNormalizer::class,
        
        \Logres\Generated\Model\PushSyncResponse::class => \Logres\Generated\Normalizer\PushSyncResponseNormalizer::class,
        
        \Logres\Generated\Model\PutAliasRequest::class => \Logres\Generated\Normalizer\PutAliasRequestNormalizer::class,
        
        \Logres\Generated\Model\PutAliasResponse::class => \Logres\Generated\Normalizer\PutAliasResponseNormalizer::class,
        
        \Logres\Generated\Model\PutFieldPolicyLocksRequest::class => \Logres\Generated\Normalizer\PutFieldPolicyLocksRequestNormalizer::class,
        
        \Logres\Generated\Model\PutFieldPolicyRequest::class => \Logres\Generated\Normalizer\PutFieldPolicyRequestNormalizer::class,
        
        \Logres\Generated\Model\PutRouteRequest::class => \Logres\Generated\Normalizer\PutRouteRequestNormalizer::class,
        
        \Logres\Generated\Model\PutSettingRequest::class => \Logres\Generated\Normalizer\PutSettingRequestNormalizer::class,
        
        \Logres\Generated\Model\QueueConfig::class => \Logres\Generated\Normalizer\QueueConfigNormalizer::class,
        
        \Logres\Generated\Model\QuotaResponse::class => \Logres\Generated\Normalizer\QuotaResponseNormalizer::class,
        
        \Logres\Generated\Model\QuotaSetResponse::class => \Logres\Generated\Normalizer\QuotaSetResponseNormalizer::class,
        
        \Logres\Generated\Model\QuotasResponse::class => \Logres\Generated\Normalizer\QuotasResponseNormalizer::class,
        
        \Logres\Generated\Model\RegenerateAuthTokenResponse::class => \Logres\Generated\Normalizer\RegenerateAuthTokenResponseNormalizer::class,
        
        \Logres\Generated\Model\RegenerateSigningSecretResponse::class => \Logres\Generated\Normalizer\RegenerateSigningSecretResponseNormalizer::class,
        
        \Logres\Generated\Model\RegisterBeginRequest::class => \Logres\Generated\Normalizer\RegisterBeginRequestNormalizer::class,
        
        \Logres\Generated\Model\RegisterBeginResponse::class => \Logres\Generated\Normalizer\RegisterBeginResponseNormalizer::class,
        
        \Logres\Generated\Model\RegisterCompleteRequest::class => \Logres\Generated\Normalizer\RegisterCompleteRequestNormalizer::class,
        
        \Logres\Generated\Model\RegisterCompleteResponse::class => \Logres\Generated\Normalizer\RegisterCompleteResponseNormalizer::class,
        
        \Logres\Generated\Model\ReleaseRequest::class => \Logres\Generated\Normalizer\ReleaseRequestNormalizer::class,
        
        \Logres\Generated\Model\ReleaseResponse::class => \Logres\Generated\Normalizer\ReleaseResponseNormalizer::class,
        
        \Logres\Generated\Model\ReportOffboardingRequest::class => \Logres\Generated\Normalizer\ReportOffboardingRequestNormalizer::class,
        
        \Logres\Generated\Model\ReportOffboardingResponse::class => \Logres\Generated\Normalizer\ReportOffboardingResponseNormalizer::class,
        
        \Logres\Generated\Model\ReportRequest::class => \Logres\Generated\Normalizer\ReportRequestNormalizer::class,
        
        \Logres\Generated\Model\RepublishRequest::class => \Logres\Generated\Normalizer\RepublishRequestNormalizer::class,
        
        \Logres\Generated\Model\RequestDTO::class => \Logres\Generated\Normalizer\RequestDTONormalizer::class,
        
        \Logres\Generated\Model\RequestSummary::class => \Logres\Generated\Normalizer\RequestSummaryNormalizer::class,
        
        \Logres\Generated\Model\RequeueByFilterPreviewRequest::class => \Logres\Generated\Normalizer\RequeueByFilterPreviewRequestNormalizer::class,
        
        \Logres\Generated\Model\RequeueByFilterPreviewResponse::class => \Logres\Generated\Normalizer\RequeueByFilterPreviewResponseNormalizer::class,
        
        \Logres\Generated\Model\RequeueByFilterRequest::class => \Logres\Generated\Normalizer\RequeueByFilterRequestNormalizer::class,
        
        \Logres\Generated\Model\RequeueByFilterResponse::class => \Logres\Generated\Normalizer\RequeueByFilterResponseNormalizer::class,
        
        \Logres\Generated\Model\RequeueRequest::class => \Logres\Generated\Normalizer\RequeueRequestNormalizer::class,
        
        \Logres\Generated\Model\RequeueResponse::class => \Logres\Generated\Normalizer\RequeueResponseNormalizer::class,
        
        \Logres\Generated\Model\ResendInvitationRequest::class => \Logres\Generated\Normalizer\ResendInvitationRequestNormalizer::class,
        
        \Logres\Generated\Model\ResendInvitationResponse::class => \Logres\Generated\Normalizer\ResendInvitationResponseNormalizer::class,
        
        \Logres\Generated\Model\ResetFieldWorkerPinRequest::class => \Logres\Generated\Normalizer\ResetFieldWorkerPinRequestNormalizer::class,
        
        \Logres\Generated\Model\ResetFieldWorkerPinResponse::class => \Logres\Generated\Normalizer\ResetFieldWorkerPinResponseNormalizer::class,
        
        \Logres\Generated\Model\ResetPasswordRequest::class => \Logres\Generated\Normalizer\ResetPasswordRequestNormalizer::class,
        
        \Logres\Generated\Model\ResetPasswordResponse::class => \Logres\Generated\Normalizer\ResetPasswordResponseNormalizer::class,
        
        \Logres\Generated\Model\RoleAssignmentDTO::class => \Logres\Generated\Normalizer\RoleAssignmentDTONormalizer::class,
        
        \Logres\Generated\Model\RoleListResponse::class => \Logres\Generated\Normalizer\RoleListResponseNormalizer::class,
        
        \Logres\Generated\Model\RolePermissionListResponse::class => \Logres\Generated\Normalizer\RolePermissionListResponseNormalizer::class,
        
        \Logres\Generated\Model\RoleResponse::class => \Logres\Generated\Normalizer\RoleResponseNormalizer::class,
        
        \Logres\Generated\Model\RolesAssignedResponse::class => \Logres\Generated\Normalizer\RolesAssignedResponseNormalizer::class,
        
        \Logres\Generated\Model\RollbackRequest::class => \Logres\Generated\Normalizer\RollbackRequestNormalizer::class,
        
        \Logres\Generated\Model\RollbackResponse::class => \Logres\Generated\Normalizer\RollbackResponseNormalizer::class,
        
        \Logres\Generated\Model\Rollout::class => \Logres\Generated\Normalizer\RolloutNormalizer::class,
        
        \Logres\Generated\Model\RolloutDTO::class => \Logres\Generated\Normalizer\RolloutDTONormalizer::class,
        
        \Logres\Generated\Model\RotateOAuthClientSecretRequest::class => \Logres\Generated\Normalizer\RotateOAuthClientSecretRequestNormalizer::class,
        
        \Logres\Generated\Model\RotateOAuthClientSecretResponse::class => \Logres\Generated\Normalizer\RotateOAuthClientSecretResponseNormalizer::class,
        
        \Logres\Generated\Model\Route::class => \Logres\Generated\Normalizer\RouteNormalizer::class,
        
        \Logres\Generated\Model\RouteResponse::class => \Logres\Generated\Normalizer\RouteResponseNormalizer::class,
        
        \Logres\Generated\Model\RouteState::class => \Logres\Generated\Normalizer\RouteStateNormalizer::class,
        
        \Logres\Generated\Model\RouterConfig::class => \Logres\Generated\Normalizer\RouterConfigNormalizer::class,
        
        \Logres\Generated\Model\Rule::class => \Logres\Generated\Normalizer\RuleNormalizer::class,
        
        \Logres\Generated\Model\RuleDTO::class => \Logres\Generated\Normalizer\RuleDTONormalizer::class,
        
        \Logres\Generated\Model\RunnerCapabilities::class => \Logres\Generated\Normalizer\RunnerCapabilitiesNormalizer::class,
        
        \Logres\Generated\Model\RuntimeIngestion::class => \Logres\Generated\Normalizer\RuntimeIngestionNormalizer::class,
        
        \Logres\Generated\Model\RuntimeKind::class => \Logres\Generated\Normalizer\RuntimeKindNormalizer::class,
        
        \Logres\Generated\Model\RuntimeTest::class => \Logres\Generated\Normalizer\RuntimeTestNormalizer::class,
        
        \Logres\Generated\Model\RuntimeTrace::class => \Logres\Generated\Normalizer\RuntimeTraceNormalizer::class,
        
        \Logres\Generated\Model\SaveIngestionVersionRequest::class => \Logres\Generated\Normalizer\SaveIngestionVersionRequestNormalizer::class,
        
        \Logres\Generated\Model\ScheduledJobInstanceLogResponse::class => \Logres\Generated\Normalizer\ScheduledJobInstanceLogResponseNormalizer::class,
        
        \Logres\Generated\Model\ScheduledJobInstanceResponse::class => \Logres\Generated\Normalizer\ScheduledJobInstanceResponseNormalizer::class,
        
        \Logres\Generated\Model\ScheduledJobResponse::class => \Logres\Generated\Normalizer\ScheduledJobResponseNormalizer::class,
        
        \Logres\Generated\Model\SearchClientRequest::class => \Logres\Generated\Normalizer\SearchClientRequestNormalizer::class,
        
        \Logres\Generated\Model\SecretRef::class => \Logres\Generated\Normalizer\SecretRefNormalizer::class,
        
        \Logres\Generated\Model\SecretResponse::class => \Logres\Generated\Normalizer\SecretResponseNormalizer::class,
        
        \Logres\Generated\Model\SecretValue::class => \Logres\Generated\Normalizer\SecretValueNormalizer::class,
        
        \Logres\Generated\Model\SendPasswordResetInputBody::class => \Logres\Generated\Normalizer\SendPasswordResetInputBodyNormalizer::class,
        
        \Logres\Generated\Model\ServiceAccountListResponse::class => \Logres\Generated\Normalizer\ServiceAccountListResponseNormalizer::class,
        
        \Logres\Generated\Model\ServiceAccountOAuthSecrets::class => \Logres\Generated\Normalizer\ServiceAccountOAuthSecretsNormalizer::class,
        
        \Logres\Generated\Model\ServiceAccountResponse::class => \Logres\Generated\Normalizer\ServiceAccountResponseNormalizer::class,
        
        \Logres\Generated\Model\ServiceAccountRoleListResponse::class => \Logres\Generated\Normalizer\ServiceAccountRoleListResponseNormalizer::class,
        
        \Logres\Generated\Model\ServiceAccountRolesAssignedResponse::class => \Logres\Generated\Normalizer\ServiceAccountRolesAssignedResponseNormalizer::class,
        
        \Logres\Generated\Model\ServiceAccountTokenResponse::class => \Logres\Generated\Normalizer\ServiceAccountTokenResponseNormalizer::class,
        
        \Logres\Generated\Model\ServiceAccountWebhookSecrets::class => \Logres\Generated\Normalizer\ServiceAccountWebhookSecretsNormalizer::class,
        
        \Logres\Generated\Model\SetApplicationAccessResponse::class => \Logres\Generated\Normalizer\SetApplicationAccessResponseNormalizer::class,
        
        \Logres\Generated\Model\SetChange::class => \Logres\Generated\Normalizer\SetChangeNormalizer::class,
        
        \Logres\Generated\Model\SetClientOverrideRequest::class => \Logres\Generated\Normalizer\SetClientOverrideRequestNormalizer::class,
        
        \Logres\Generated\Model\SetDeveloperCredentialResponse::class => \Logres\Generated\Normalizer\SetDeveloperCredentialResponseNormalizer::class,
        
        \Logres\Generated\Model\SetFile::class => \Logres\Generated\Normalizer\SetFileNormalizer::class,
        
        \Logres\Generated\Model\SetIngestionConfigRequest::class => \Logres\Generated\Normalizer\SetIngestionConfigRequestNormalizer::class,
        
        \Logres\Generated\Model\SetMailLimitRequest::class => \Logres\Generated\Normalizer\SetMailLimitRequestNormalizer::class,
        
        \Logres\Generated\Model\SetMailSenderRequest::class => \Logres\Generated\Normalizer\SetMailSenderRequestNormalizer::class,
        
        \Logres\Generated\Model\SetPropertyRequest::class => \Logres\Generated\Normalizer\SetPropertyRequestNormalizer::class,
        
        \Logres\Generated\Model\SetQuotaRequest::class => \Logres\Generated\Normalizer\SetQuotaRequestNormalizer::class,
        
        \Logres\Generated\Model\SetRolloutRequest::class => \Logres\Generated\Normalizer\SetRolloutRequestNormalizer::class,
        
        \Logres\Generated\Model\SettingResponse::class => \Logres\Generated\Normalizer\SettingResponseNormalizer::class,
        
        \Logres\Generated\Model\SignatureVerification::class => \Logres\Generated\Normalizer\SignatureVerificationNormalizer::class,
        
        \Logres\Generated\Model\SkippedJobResponse::class => \Logres\Generated\Normalizer\SkippedJobResponseNormalizer::class,
        
        \Logres\Generated\Model\Snapshot::class => \Logres\Generated\Normalizer\SnapshotNormalizer::class,
        
        \Logres\Generated\Model\SnapshotClientOverride::class => \Logres\Generated\Normalizer\SnapshotClientOverrideNormalizer::class,
        
        \Logres\Generated\Model\SnapshotFlagState::class => \Logres\Generated\Normalizer\SnapshotFlagStateNormalizer::class,
        
        \Logres\Generated\Model\SpecVersionResponse::class => \Logres\Generated\Normalizer\SpecVersionResponseNormalizer::class,
        
        \Logres\Generated\Model\StateValue::class => \Logres\Generated\Normalizer\StateValueNormalizer::class,
        
        \Logres\Generated\Model\StatementLineResponse::class => \Logres\Generated\Normalizer\StatementLineResponseNormalizer::class,
        
        \Logres\Generated\Model\StatementResponse::class => \Logres\Generated\Normalizer\StatementResponseNormalizer::class,
        
        \Logres\Generated\Model\StatementSummary::class => \Logres\Generated\Normalizer\StatementSummaryNormalizer::class,
        
        \Logres\Generated\Model\StatementsResponse::class => \Logres\Generated\Normalizer\StatementsResponseNormalizer::class,
        
        \Logres\Generated\Model\StatusChangeRequest::class => \Logres\Generated\Normalizer\StatusChangeRequestNormalizer::class,
        
        \Logres\Generated\Model\StatusChangeResponse::class => \Logres\Generated\Normalizer\StatusChangeResponseNormalizer::class,
        
        \Logres\Generated\Model\SubscriptionListResponse::class => \Logres\Generated\Normalizer\SubscriptionListResponseNormalizer::class,
        
        \Logres\Generated\Model\SubscriptionResponse::class => \Logres\Generated\Normalizer\SubscriptionResponseNormalizer::class,
        
        \Logres\Generated\Model\SuccessResponse::class => \Logres\Generated\Normalizer\SuccessResponseNormalizer::class,
        
        \Logres\Generated\Model\SuspendClientRequest::class => \Logres\Generated\Normalizer\SuspendClientRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncConnectionInputRequest::class => \Logres\Generated\Normalizer\SyncConnectionInputRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncConnectionsRequest::class => \Logres\Generated\Normalizer\SyncConnectionsRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncDispatchPoolInputRequest::class => \Logres\Generated\Normalizer\SyncDispatchPoolInputRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncDispatchPoolsRequest::class => \Logres\Generated\Normalizer\SyncDispatchPoolsRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncDocInputRequest::class => \Logres\Generated\Normalizer\SyncDocInputRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncDocsRequest::class => \Logres\Generated\Normalizer\SyncDocsRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncEventTypeInputRequest::class => \Logres\Generated\Normalizer\SyncEventTypeInputRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncEventTypesRequest::class => \Logres\Generated\Normalizer\SyncEventTypesRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncFlagRequestItem::class => \Logres\Generated\Normalizer\SyncFlagRequestItemNormalizer::class,
        
        \Logres\Generated\Model\SyncFlagsRequest::class => \Logres\Generated\Normalizer\SyncFlagsRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncFlagsResponse::class => \Logres\Generated\Normalizer\SyncFlagsResponseNormalizer::class,
        
        \Logres\Generated\Model\SyncMailTypeRequest::class => \Logres\Generated\Normalizer\SyncMailTypeRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncMailTypesRequest::class => \Logres\Generated\Normalizer\SyncMailTypesRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncMeterRequest::class => \Logres\Generated\Normalizer\SyncMeterRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncMetersRequest::class => \Logres\Generated\Normalizer\SyncMetersRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncOpenApiSpecResponse::class => \Logres\Generated\Normalizer\SyncOpenApiSpecResponseNormalizer::class,
        
        \Logres\Generated\Model\SyncOpenapiRequest::class => \Logres\Generated\Normalizer\SyncOpenapiRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncPrincipalInputRequest::class => \Logres\Generated\Normalizer\SyncPrincipalInputRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncPrincipalsRequest::class => \Logres\Generated\Normalizer\SyncPrincipalsRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncProcessInputRequest::class => \Logres\Generated\Normalizer\SyncProcessInputRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncProcessesByBodyRequest::class => \Logres\Generated\Normalizer\SyncProcessesByBodyRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncProcessesRequest::class => \Logres\Generated\Normalizer\SyncProcessesRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncPushKeyRequest::class => \Logres\Generated\Normalizer\SyncPushKeyRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncPushKeysRequest::class => \Logres\Generated\Normalizer\SyncPushKeysRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncPushRequest::class => \Logres\Generated\Normalizer\SyncPushRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncPushRuleRequest::class => \Logres\Generated\Normalizer\SyncPushRuleRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncResourceRequest::class => \Logres\Generated\Normalizer\SyncResourceRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncResourcesRequest::class => \Logres\Generated\Normalizer\SyncResourcesRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncResultResponse::class => \Logres\Generated\Normalizer\SyncResultResponseNormalizer::class,
        
        \Logres\Generated\Model\SyncRoleInputRequest::class => \Logres\Generated\Normalizer\SyncRoleInputRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncRolesRequest::class => \Logres\Generated\Normalizer\SyncRolesRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncScheduledJobInputRequest::class => \Logres\Generated\Normalizer\SyncScheduledJobInputRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncScheduledJobsRequest::class => \Logres\Generated\Normalizer\SyncScheduledJobsRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncScheduledJobsResultResponse::class => \Logres\Generated\Normalizer\SyncScheduledJobsResultResponseNormalizer::class,
        
        \Logres\Generated\Model\SyncSearchableKeysRequest::class => \Logres\Generated\Normalizer\SyncSearchableKeysRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncSearchableKeysResponse::class => \Logres\Generated\Normalizer\SyncSearchableKeysResponseNormalizer::class,
        
        \Logres\Generated\Model\SyncSubscriptionEventTypeRequest::class => \Logres\Generated\Normalizer\SyncSubscriptionEventTypeRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncSubscriptionInputRequest::class => \Logres\Generated\Normalizer\SyncSubscriptionInputRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncSubscriptionsRequest::class => \Logres\Generated\Normalizer\SyncSubscriptionsRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncUserInput::class => \Logres\Generated\Normalizer\SyncUserInputNormalizer::class,
        
        \Logres\Generated\Model\SyncUsersRequest::class => \Logres\Generated\Normalizer\SyncUsersRequestNormalizer::class,
        
        \Logres\Generated\Model\SyncUsersResponse::class => \Logres\Generated\Normalizer\SyncUsersResponseNormalizer::class,
        
        \Logres\Generated\Model\Target::class => \Logres\Generated\Normalizer\TargetNormalizer::class,
        
        \Logres\Generated\Model\TestAnswer::class => \Logres\Generated\Normalizer\TestAnswerNormalizer::class,
        
        \Logres\Generated\Model\TestIngestionRequest::class => \Logres\Generated\Normalizer\TestIngestionRequestNormalizer::class,
        
        \Logres\Generated\Model\TokenAuth::class => \Logres\Generated\Normalizer\TokenAuthNormalizer::class,
        
        \Logres\Generated\Model\TraceAck::class => \Logres\Generated\Normalizer\TraceAckNormalizer::class,
        
        \Logres\Generated\Model\TraceBatch::class => \Logres\Generated\Normalizer\TraceBatchNormalizer::class,
        
        \Logres\Generated\Model\TraceContextResponse::class => \Logres\Generated\Normalizer\TraceContextResponseNormalizer::class,
        
        \Logres\Generated\Model\TraceContextsResponse::class => \Logres\Generated\Normalizer\TraceContextsResponseNormalizer::class,
        
        \Logres\Generated\Model\TraceLogResponse::class => \Logres\Generated\Normalizer\TraceLogResponseNormalizer::class,
        
        \Logres\Generated\Model\TraceRecord::class => \Logres\Generated\Normalizer\TraceRecordNormalizer::class,
        
        \Logres\Generated\Model\TraceRecordResponse::class => \Logres\Generated\Normalizer\TraceRecordResponseNormalizer::class,
        
        \Logres\Generated\Model\TraceState::class => \Logres\Generated\Normalizer\TraceStateNormalizer::class,
        
        \Logres\Generated\Model\UpdateAnchorDomainRequest::class => \Logres\Generated\Normalizer\UpdateAnchorDomainRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateApplicationRequest::class => \Logres\Generated\Normalizer\UpdateApplicationRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateAuthConfigRequest::class => \Logres\Generated\Normalizer\UpdateAuthConfigRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateClientApplicationsRequest::class => \Logres\Generated\Normalizer\UpdateClientApplicationsRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateClientRequest::class => \Logres\Generated\Normalizer\UpdateClientRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateConnectionRequest::class => \Logres\Generated\Normalizer\UpdateConnectionRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateDispatchJobDescriptorRequest::class => \Logres\Generated\Normalizer\UpdateDispatchJobDescriptorRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateDispatchPoolRequest::class => \Logres\Generated\Normalizer\UpdateDispatchPoolRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateEventTypeRequest::class => \Logres\Generated\Normalizer\UpdateEventTypeRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateFieldWorkerRequest::class => \Logres\Generated\Normalizer\UpdateFieldWorkerRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateFlagRequest::class => \Logres\Generated\Normalizer\UpdateFlagRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateFunctionRequest::class => \Logres\Generated\Normalizer\UpdateFunctionRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateIdentityProviderRequest::class => \Logres\Generated\Normalizer\UpdateIdentityProviderRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateIngestionRequest::class => \Logres\Generated\Normalizer\UpdateIngestionRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateMappingRequest::class => \Logres\Generated\Normalizer\UpdateMappingRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateOAuthClientRequest::class => \Logres\Generated\Normalizer\UpdateOAuthClientRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdatePortalAppRequest::class => \Logres\Generated\Normalizer\UpdatePortalAppRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdatePrincipalRequest::class => \Logres\Generated\Normalizer\UpdatePrincipalRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateProcessRequest::class => \Logres\Generated\Normalizer\UpdateProcessRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateRoleRequest::class => \Logres\Generated\Normalizer\UpdateRoleRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateScheduledJobRequest::class => \Logres\Generated\Normalizer\UpdateScheduledJobRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateServiceAccountRequest::class => \Logres\Generated\Normalizer\UpdateServiceAccountRequestNormalizer::class,
        
        \Logres\Generated\Model\UpdateSubscriptionRequest::class => \Logres\Generated\Normalizer\UpdateSubscriptionRequestNormalizer::class,
        
        \Logres\Generated\Model\UsageBatchRequest::class => \Logres\Generated\Normalizer\UsageBatchRequestNormalizer::class,
        
        \Logres\Generated\Model\UsageBatchResponse::class => \Logres\Generated\Normalizer\UsageBatchResponseNormalizer::class,
        
        \Logres\Generated\Model\UsageItem::class => \Logres\Generated\Normalizer\UsageItemNormalizer::class,
        
        \Logres\Generated\Model\UsageResult::class => \Logres\Generated\Normalizer\UsageResultNormalizer::class,
        
        \Logres\Generated\Model\VerifySignatureRequest::class => \Logres\Generated\Normalizer\VerifySignatureRequestNormalizer::class,
        
        \Logres\Generated\Model\VerifySignatureResponse::class => \Logres\Generated\Normalizer\VerifySignatureResponseNormalizer::class,
        
        \Logres\Generated\Model\Version::class => \Logres\Generated\Normalizer\VersionNormalizer::class,
        
        \Logres\Generated\Model\VersionReport::class => \Logres\Generated\Normalizer\VersionReportNormalizer::class,
        
        \Logres\Generated\Model\VersionResponse::class => \Logres\Generated\Normalizer\VersionResponseNormalizer::class,
        
        \Logres\Generated\Model\WebauthnAuthenticateCompleteResponse::class => \Logres\Generated\Normalizer\WebauthnAuthenticateCompleteResponseNormalizer::class,
        
        \Logres\Generated\Model\WebauthnCredentialSummary::class => \Logres\Generated\Normalizer\WebauthnCredentialSummaryNormalizer::class,
        
        \Logres\Generated\Model\WebhookCredentialsDTO::class => \Logres\Generated\Normalizer\WebhookCredentialsDTONormalizer::class,
        
        \Logres\Generated\Model\WindowResponse::class => \Logres\Generated\Normalizer\WindowResponseNormalizer::class,
        
        \Logres\Generated\Model\WiringResponse::class => \Logres\Generated\Normalizer\WiringResponseNormalizer::class,
        
        \Logres\Generated\Model\WriteInstanceLogRequest::class => \Logres\Generated\Normalizer\WriteInstanceLogRequestNormalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Logres\Generated\Runtime\Normalizer\ReferenceNormalizer::class,
    ], $normalizersCache = [];
    public function setNormalizer(NormalizerInterface $normalizer): void
    {
        $this->normalizer = $normalizer;
        $this->normalizersCache = [];
    }
    public function setDenormalizer(DenormalizerInterface $denormalizer): void
    {
        $this->denormalizer = $denormalizer;
        $this->normalizersCache = [];
    }
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return array_key_exists($type, $this->normalizers);
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && array_key_exists(get_class($data), $this->normalizers);
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $normalizerClass = $this->normalizers[get_class($data)];
        $normalizer = $this->getNormalizer($normalizerClass);
        return $normalizer->normalize($data, $format, $context);
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $denormalizerClass = $this->normalizers[$type];
        $denormalizer = $this->getNormalizer($denormalizerClass);
        return $denormalizer->denormalize($data, $type, $format, $context);
    }
    private function getNormalizer(string $normalizerClass)
    {
        return $this->normalizersCache[$normalizerClass] ?? $this->initNormalizer($normalizerClass);
    }
    private function initNormalizer(string $normalizerClass)
    {
        $normalizer = match ($normalizerClass) {
            \Logres\Generated\Normalizer\AccessListResponseNormalizer::class => new \Logres\Generated\Normalizer\AccessListResponseNormalizer(),
            \Logres\Generated\Normalizer\AccessResponseNormalizer::class => new \Logres\Generated\Normalizer\AccessResponseNormalizer(),
            \Logres\Generated\Normalizer\AddNoteRequestNormalizer::class => new \Logres\Generated\Normalizer\AddNoteRequestNormalizer(),
            \Logres\Generated\Normalizer\AddOriginRequestNormalizer::class => new \Logres\Generated\Normalizer\AddOriginRequestNormalizer(),
            \Logres\Generated\Normalizer\AddRoleRequestNormalizer::class => new \Logres\Generated\Normalizer\AddRoleRequestNormalizer(),
            \Logres\Generated\Normalizer\AddSchemaRequestNormalizer::class => new \Logres\Generated\Normalizer\AddSchemaRequestNormalizer(),
            \Logres\Generated\Normalizer\AdjustmentRequestNormalizer::class => new \Logres\Generated\Normalizer\AdjustmentRequestNormalizer(),
            \Logres\Generated\Normalizer\AdjustmentResponseNormalizer::class => new \Logres\Generated\Normalizer\AdjustmentResponseNormalizer(),
            \Logres\Generated\Normalizer\AdjustmentsResponseNormalizer::class => new \Logres\Generated\Normalizer\AdjustmentsResponseNormalizer(),
            \Logres\Generated\Normalizer\AliasResponseNormalizer::class => new \Logres\Generated\Normalizer\AliasResponseNormalizer(),
            \Logres\Generated\Normalizer\AllowedOriginResponseNormalizer::class => new \Logres\Generated\Normalizer\AllowedOriginResponseNormalizer(),
            \Logres\Generated\Normalizer\AnchorDomainListResponseNormalizer::class => new \Logres\Generated\Normalizer\AnchorDomainListResponseNormalizer(),
            \Logres\Generated\Normalizer\AnchorDomainResponseNormalizer::class => new \Logres\Generated\Normalizer\AnchorDomainResponseNormalizer(),
            \Logres\Generated\Normalizer\AnnounceOffboardingRequestNormalizer::class => new \Logres\Generated\Normalizer\AnnounceOffboardingRequestNormalizer(),
            \Logres\Generated\Normalizer\AppBinaryCheckResponseNormalizer::class => new \Logres\Generated\Normalizer\AppBinaryCheckResponseNormalizer(),
            \Logres\Generated\Normalizer\AppBinaryFactsResponseNormalizer::class => new \Logres\Generated\Normalizer\AppBinaryFactsResponseNormalizer(),
            \Logres\Generated\Normalizer\AppBinaryFileResponseNormalizer::class => new \Logres\Generated\Normalizer\AppBinaryFileResponseNormalizer(),
            \Logres\Generated\Normalizer\AppBinaryResponseNormalizer::class => new \Logres\Generated\Normalizer\AppBinaryResponseNormalizer(),
            \Logres\Generated\Normalizer\AppDocsGroupNormalizer::class => new \Logres\Generated\Normalizer\AppDocsGroupNormalizer(),
            \Logres\Generated\Normalizer\AppInstallLinkResponseNormalizer::class => new \Logres\Generated\Normalizer\AppInstallLinkResponseNormalizer(),
            \Logres\Generated\Normalizer\AppInstallLinksResponseNormalizer::class => new \Logres\Generated\Normalizer\AppInstallLinksResponseNormalizer(),
            \Logres\Generated\Normalizer\AppUpdateAssetResponseNormalizer::class => new \Logres\Generated\Normalizer\AppUpdateAssetResponseNormalizer(),
            \Logres\Generated\Normalizer\AppUpdateBranchResponseNormalizer::class => new \Logres\Generated\Normalizer\AppUpdateBranchResponseNormalizer(),
            \Logres\Generated\Normalizer\AppUpdateBranchesResponseNormalizer::class => new \Logres\Generated\Normalizer\AppUpdateBranchesResponseNormalizer(),
            \Logres\Generated\Normalizer\AppUpdateDetailResponseNormalizer::class => new \Logres\Generated\Normalizer\AppUpdateDetailResponseNormalizer(),
            \Logres\Generated\Normalizer\AppUpdateResponseNormalizer::class => new \Logres\Generated\Normalizer\AppUpdateResponseNormalizer(),
            \Logres\Generated\Normalizer\ApplicationAccessListResponseNormalizer::class => new \Logres\Generated\Normalizer\ApplicationAccessListResponseNormalizer(),
            \Logres\Generated\Normalizer\ApplicationAccessResponseNormalizer::class => new \Logres\Generated\Normalizer\ApplicationAccessResponseNormalizer(),
            \Logres\Generated\Normalizer\ApplicationFilterListResponseNormalizer::class => new \Logres\Generated\Normalizer\ApplicationFilterListResponseNormalizer(),
            \Logres\Generated\Normalizer\ApplicationFlagListResponseNormalizer::class => new \Logres\Generated\Normalizer\ApplicationFlagListResponseNormalizer(),
            \Logres\Generated\Normalizer\ApplicationInvitationNormalizer::class => new \Logres\Generated\Normalizer\ApplicationInvitationNormalizer(),
            \Logres\Generated\Normalizer\ApplicationInvitationListNormalizer::class => new \Logres\Generated\Normalizer\ApplicationInvitationListNormalizer(),
            \Logres\Generated\Normalizer\ApplicationListResponseNormalizer::class => new \Logres\Generated\Normalizer\ApplicationListResponseNormalizer(),
            \Logres\Generated\Normalizer\ApplicationLoginClientCredentialsNormalizer::class => new \Logres\Generated\Normalizer\ApplicationLoginClientCredentialsNormalizer(),
            \Logres\Generated\Normalizer\ApplicationOAuthClientCredentialsNormalizer::class => new \Logres\Generated\Normalizer\ApplicationOAuthClientCredentialsNormalizer(),
            \Logres\Generated\Normalizer\ApplicationProvisionLoginClientResponseNormalizer::class => new \Logres\Generated\Normalizer\ApplicationProvisionLoginClientResponseNormalizer(),
            \Logres\Generated\Normalizer\ApplicationProvisionServiceAccountResponseNormalizer::class => new \Logres\Generated\Normalizer\ApplicationProvisionServiceAccountResponseNormalizer(),
            \Logres\Generated\Normalizer\ApplicationResponseNormalizer::class => new \Logres\Generated\Normalizer\ApplicationResponseNormalizer(),
            \Logres\Generated\Normalizer\ApplicationRolesResponseNormalizer::class => new \Logres\Generated\Normalizer\ApplicationRolesResponseNormalizer(),
            \Logres\Generated\Normalizer\ApplicationServiceAccountCredentialsNormalizer::class => new \Logres\Generated\Normalizer\ApplicationServiceAccountCredentialsNormalizer(),
            \Logres\Generated\Normalizer\ApplicationUserNormalizer::class => new \Logres\Generated\Normalizer\ApplicationUserNormalizer(),
            \Logres\Generated\Normalizer\ApplicationUserListNormalizer::class => new \Logres\Generated\Normalizer\ApplicationUserListNormalizer(),
            \Logres\Generated\Normalizer\ApplyIngestionSetRequestNormalizer::class => new \Logres\Generated\Normalizer\ApplyIngestionSetRequestNormalizer(),
            \Logres\Generated\Normalizer\AssignApplicationAccessRequestNormalizer::class => new \Logres\Generated\Normalizer\AssignApplicationAccessRequestNormalizer(),
            \Logres\Generated\Normalizer\AssignPrincipalRolesRequestNormalizer::class => new \Logres\Generated\Normalizer\AssignPrincipalRolesRequestNormalizer(),
            \Logres\Generated\Normalizer\AssignRolesRequestNormalizer::class => new \Logres\Generated\Normalizer\AssignRolesRequestNormalizer(),
            \Logres\Generated\Normalizer\AssignUnassignedBodyNormalizer::class => new \Logres\Generated\Normalizer\AssignUnassignedBodyNormalizer(),
            \Logres\Generated\Normalizer\AssignUnassignedResponseNormalizer::class => new \Logres\Generated\Normalizer\AssignUnassignedResponseNormalizer(),
            \Logres\Generated\Normalizer\AttachServiceAccountRequestNormalizer::class => new \Logres\Generated\Normalizer\AttachServiceAccountRequestNormalizer(),
            \Logres\Generated\Normalizer\AttemptDTONormalizer::class => new \Logres\Generated\Normalizer\AttemptDTONormalizer(),
            \Logres\Generated\Normalizer\AuditLogApplicationIDsResponseNormalizer::class => new \Logres\Generated\Normalizer\AuditLogApplicationIDsResponseNormalizer(),
            \Logres\Generated\Normalizer\AuditLogClientIDsResponseNormalizer::class => new \Logres\Generated\Normalizer\AuditLogClientIDsResponseNormalizer(),
            \Logres\Generated\Normalizer\AuditLogEntityTypesResponseNormalizer::class => new \Logres\Generated\Normalizer\AuditLogEntityTypesResponseNormalizer(),
            \Logres\Generated\Normalizer\AuditLogListResponseNormalizer::class => new \Logres\Generated\Normalizer\AuditLogListResponseNormalizer(),
            \Logres\Generated\Normalizer\AuditLogOperationsResponseNormalizer::class => new \Logres\Generated\Normalizer\AuditLogOperationsResponseNormalizer(),
            \Logres\Generated\Normalizer\AuditLogResponseNormalizer::class => new \Logres\Generated\Normalizer\AuditLogResponseNormalizer(),
            \Logres\Generated\Normalizer\AuthConfigListResponseNormalizer::class => new \Logres\Generated\Normalizer\AuthConfigListResponseNormalizer(),
            \Logres\Generated\Normalizer\AuthConfigResponseNormalizer::class => new \Logres\Generated\Normalizer\AuthConfigResponseNormalizer(),
            \Logres\Generated\Normalizer\AuthenticateBeginRequestNormalizer::class => new \Logres\Generated\Normalizer\AuthenticateBeginRequestNormalizer(),
            \Logres\Generated\Normalizer\AuthenticateBeginResponseNormalizer::class => new \Logres\Generated\Normalizer\AuthenticateBeginResponseNormalizer(),
            \Logres\Generated\Normalizer\AuthenticateCompleteRequestNormalizer::class => new \Logres\Generated\Normalizer\AuthenticateCompleteRequestNormalizer(),
            \Logres\Generated\Normalizer\BatchEventItemNormalizer::class => new \Logres\Generated\Normalizer\BatchEventItemNormalizer(),
            \Logres\Generated\Normalizer\BatchRequestNormalizer::class => new \Logres\Generated\Normalizer\BatchRequestNormalizer(),
            \Logres\Generated\Normalizer\BatchResponseNormalizer::class => new \Logres\Generated\Normalizer\BatchResponseNormalizer(),
            \Logres\Generated\Normalizer\BatchResultItemNormalizer::class => new \Logres\Generated\Normalizer\BatchResultItemNormalizer(),
            \Logres\Generated\Normalizer\BudgetReportNormalizer::class => new \Logres\Generated\Normalizer\BudgetReportNormalizer(),
            \Logres\Generated\Normalizer\BulkImportRequestNormalizer::class => new \Logres\Generated\Normalizer\BulkImportRequestNormalizer(),
            \Logres\Generated\Normalizer\BulkImportResponseNormalizer::class => new \Logres\Generated\Normalizer\BulkImportResponseNormalizer(),
            \Logres\Generated\Normalizer\BulkImportResultNormalizer::class => new \Logres\Generated\Normalizer\BulkImportResultNormalizer(),
            \Logres\Generated\Normalizer\BulkImportUserNormalizer::class => new \Logres\Generated\Normalizer\BulkImportUserNormalizer(),
            \Logres\Generated\Normalizer\BulkIssueFieldBadgesRequestNormalizer::class => new \Logres\Generated\Normalizer\BulkIssueFieldBadgesRequestNormalizer(),
            \Logres\Generated\Normalizer\BulkIssueFieldBadgesResponseNormalizer::class => new \Logres\Generated\Normalizer\BulkIssueFieldBadgesResponseNormalizer(),
            \Logres\Generated\Normalizer\BulkIssuedFieldBadgeNormalizer::class => new \Logres\Generated\Normalizer\BulkIssuedFieldBadgeNormalizer(),
            \Logres\Generated\Normalizer\CheckEmailDomainResponseNormalizer::class => new \Logres\Generated\Normalizer\CheckEmailDomainResponseNormalizer(),
            \Logres\Generated\Normalizer\CheckRequestNormalizer::class => new \Logres\Generated\Normalizer\CheckRequestNormalizer(),
            \Logres\Generated\Normalizer\CheckResponseNormalizer::class => new \Logres\Generated\Normalizer\CheckResponseNormalizer(),
            \Logres\Generated\Normalizer\ClaimOffboardingResponseNormalizer::class => new \Logres\Generated\Normalizer\ClaimOffboardingResponseNormalizer(),
            \Logres\Generated\Normalizer\ClauseNormalizer::class => new \Logres\Generated\Normalizer\ClauseNormalizer(),
            \Logres\Generated\Normalizer\ClauseDTONormalizer::class => new \Logres\Generated\Normalizer\ClauseDTONormalizer(),
            \Logres\Generated\Normalizer\ClientAccessGrantListResponseNormalizer::class => new \Logres\Generated\Normalizer\ClientAccessGrantListResponseNormalizer(),
            \Logres\Generated\Normalizer\ClientAccessGrantResponseNormalizer::class => new \Logres\Generated\Normalizer\ClientAccessGrantResponseNormalizer(),
            \Logres\Generated\Normalizer\ClientApplicationResponseNormalizer::class => new \Logres\Generated\Normalizer\ClientApplicationResponseNormalizer(),
            \Logres\Generated\Normalizer\ClientApplicationsResponseNormalizer::class => new \Logres\Generated\Normalizer\ClientApplicationsResponseNormalizer(),
            \Logres\Generated\Normalizer\ClientAssociationRequestNormalizer::class => new \Logres\Generated\Normalizer\ClientAssociationRequestNormalizer(),
            \Logres\Generated\Normalizer\ClientConfigListResponseNormalizer::class => new \Logres\Generated\Normalizer\ClientConfigListResponseNormalizer(),
            \Logres\Generated\Normalizer\ClientConfigResponseNormalizer::class => new \Logres\Generated\Normalizer\ClientConfigResponseNormalizer(),
            \Logres\Generated\Normalizer\ClientFlagItemResponseNormalizer::class => new \Logres\Generated\Normalizer\ClientFlagItemResponseNormalizer(),
            \Logres\Generated\Normalizer\ClientFlagListResponseNormalizer::class => new \Logres\Generated\Normalizer\ClientFlagListResponseNormalizer(),
            \Logres\Generated\Normalizer\ClientListResponseNormalizer::class => new \Logres\Generated\Normalizer\ClientListResponseNormalizer(),
            \Logres\Generated\Normalizer\ClientOverrideResponseNormalizer::class => new \Logres\Generated\Normalizer\ClientOverrideResponseNormalizer(),
            \Logres\Generated\Normalizer\ClientResponseNormalizer::class => new \Logres\Generated\Normalizer\ClientResponseNormalizer(),
            \Logres\Generated\Normalizer\ClientStateListResponseNormalizer::class => new \Logres\Generated\Normalizer\ClientStateListResponseNormalizer(),
            \Logres\Generated\Normalizer\ClientStateOffboardingNormalizer::class => new \Logres\Generated\Normalizer\ClientStateOffboardingNormalizer(),
            \Logres\Generated\Normalizer\ClientStateResponseNormalizer::class => new \Logres\Generated\Normalizer\ClientStateResponseNormalizer(),
            \Logres\Generated\Normalizer\CompleteInstanceRequestNormalizer::class => new \Logres\Generated\Normalizer\CompleteInstanceRequestNormalizer(),
            \Logres\Generated\Normalizer\ConfigEntryDTONormalizer::class => new \Logres\Generated\Normalizer\ConfigEntryDTONormalizer(),
            \Logres\Generated\Normalizer\ConfigListResponseNormalizer::class => new \Logres\Generated\Normalizer\ConfigListResponseNormalizer(),
            \Logres\Generated\Normalizer\ConfigResponseNormalizer::class => new \Logres\Generated\Normalizer\ConfigResponseNormalizer(),
            \Logres\Generated\Normalizer\ConnectionListResponseNormalizer::class => new \Logres\Generated\Normalizer\ConnectionListResponseNormalizer(),
            \Logres\Generated\Normalizer\ConnectionResponseNormalizer::class => new \Logres\Generated\Normalizer\ConnectionResponseNormalizer(),
            \Logres\Generated\Normalizer\ContextEntryDTONormalizer::class => new \Logres\Generated\Normalizer\ContextEntryDTONormalizer(),
            \Logres\Generated\Normalizer\CorsOriginListResponseNormalizer::class => new \Logres\Generated\Normalizer\CorsOriginListResponseNormalizer(),
            \Logres\Generated\Normalizer\CreateAnchorDomainRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateAnchorDomainRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateApplicationRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateApplicationRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateAuthConfigRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateAuthConfigRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateClientRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateClientRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateConnectionRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateConnectionRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateDispatchJobDescriptorRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateDispatchJobDescriptorRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateDispatchPoolRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateDispatchPoolRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateDomainRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateDomainRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateEnrolmentCodeRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateEnrolmentCodeRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateEventRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateEventRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateEventResponseNormalizer::class => new \Logres\Generated\Normalizer\CreateEventResponseNormalizer(),
            \Logres\Generated\Normalizer\CreateEventTypeRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateEventTypeRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateFieldSignInCodeRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateFieldSignInCodeRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateFunctionRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateFunctionRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateIdentityProviderRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateIdentityProviderRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateIdpRoleMappingRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateIdpRoleMappingRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateIngestionRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateIngestionRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateInstallLinkRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateInstallLinkRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateJobsRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateJobsRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateJobsResponseNormalizer::class => new \Logres\Generated\Normalizer\CreateJobsResponseNormalizer(),
            \Logres\Generated\Normalizer\CreateMailDomainRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateMailDomainRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateMappingRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateMappingRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateOAuthClientRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateOAuthClientRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateOAuthClientResponseNormalizer::class => new \Logres\Generated\Normalizer\CreateOAuthClientResponseNormalizer(),
            \Logres\Generated\Normalizer\CreatePortalAppRequestNormalizer::class => new \Logres\Generated\Normalizer\CreatePortalAppRequestNormalizer(),
            \Logres\Generated\Normalizer\CreatePortalAppResponseNormalizer::class => new \Logres\Generated\Normalizer\CreatePortalAppResponseNormalizer(),
            \Logres\Generated\Normalizer\CreatePrincipalRequestNormalizer::class => new \Logres\Generated\Normalizer\CreatePrincipalRequestNormalizer(),
            \Logres\Generated\Normalizer\CreatePrincipalResponseNormalizer::class => new \Logres\Generated\Normalizer\CreatePrincipalResponseNormalizer(),
            \Logres\Generated\Normalizer\CreateProcessRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateProcessRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateRoleRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateRoleRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateScheduledJobRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateScheduledJobRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateServiceAccountRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateServiceAccountRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateServiceAccountResponseNormalizer::class => new \Logres\Generated\Normalizer\CreateServiceAccountResponseNormalizer(),
            \Logres\Generated\Normalizer\CreateSubscriptionRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateSubscriptionRequestNormalizer(),
            \Logres\Generated\Normalizer\CreateUserRequestNormalizer::class => new \Logres\Generated\Normalizer\CreateUserRequestNormalizer(),
            \Logres\Generated\Normalizer\CreatedEventNormalizer::class => new \Logres\Generated\Normalizer\CreatedEventNormalizer(),
            \Logres\Generated\Normalizer\CreatedResponseNormalizer::class => new \Logres\Generated\Normalizer\CreatedResponseNormalizer(),
            \Logres\Generated\Normalizer\DNSRecordNormalizer::class => new \Logres\Generated\Normalizer\DNSRecordNormalizer(),
            \Logres\Generated\Normalizer\DeleteClientPhotosResponseNormalizer::class => new \Logres\Generated\Normalizer\DeleteClientPhotosResponseNormalizer(),
            \Logres\Generated\Normalizer\DeliveryPlanNormalizer::class => new \Logres\Generated\Normalizer\DeliveryPlanNormalizer(),
            \Logres\Generated\Normalizer\DesiredNormalizer::class => new \Logres\Generated\Normalizer\DesiredNormalizer(),
            \Logres\Generated\Normalizer\DeveloperUserListResponseNormalizer::class => new \Logres\Generated\Normalizer\DeveloperUserListResponseNormalizer(),
            \Logres\Generated\Normalizer\DisableFieldSharedWorkersResponseNormalizer::class => new \Logres\Generated\Normalizer\DisableFieldSharedWorkersResponseNormalizer(),
            \Logres\Generated\Normalizer\DispatchNormalizer::class => new \Logres\Generated\Normalizer\DispatchNormalizer(),
            \Logres\Generated\Normalizer\DispatchJobDescriptorListResponseNormalizer::class => new \Logres\Generated\Normalizer\DispatchJobDescriptorListResponseNormalizer(),
            \Logres\Generated\Normalizer\DispatchJobDescriptorResponseNormalizer::class => new \Logres\Generated\Normalizer\DispatchJobDescriptorResponseNormalizer(),
            \Logres\Generated\Normalizer\DispatchJobFilterOptionsResponseNormalizer::class => new \Logres\Generated\Normalizer\DispatchJobFilterOptionsResponseNormalizer(),
            \Logres\Generated\Normalizer\DispatchJobReadNormalizer::class => new \Logres\Generated\Normalizer\DispatchJobReadNormalizer(),
            \Logres\Generated\Normalizer\DispatchJobResponseNormalizer::class => new \Logres\Generated\Normalizer\DispatchJobResponseNormalizer(),
            \Logres\Generated\Normalizer\DispatchPoolListResponseNormalizer::class => new \Logres\Generated\Normalizer\DispatchPoolListResponseNormalizer(),
            \Logres\Generated\Normalizer\DispatchPoolResponseNormalizer::class => new \Logres\Generated\Normalizer\DispatchPoolResponseNormalizer(),
            \Logres\Generated\Normalizer\DispatchRequestNormalizer::class => new \Logres\Generated\Normalizer\DispatchRequestNormalizer(),
            \Logres\Generated\Normalizer\DispatchResponseNormalizer::class => new \Logres\Generated\Normalizer\DispatchResponseNormalizer(),
            \Logres\Generated\Normalizer\DocListResponseNormalizer::class => new \Logres\Generated\Normalizer\DocListResponseNormalizer(),
            \Logres\Generated\Normalizer\DocResponseNormalizer::class => new \Logres\Generated\Normalizer\DocResponseNormalizer(),
            \Logres\Generated\Normalizer\DocSummaryNormalizer::class => new \Logres\Generated\Normalizer\DocSummaryNormalizer(),
            \Logres\Generated\Normalizer\DomainResponseNormalizer::class => new \Logres\Generated\Normalizer\DomainResponseNormalizer(),
            \Logres\Generated\Normalizer\EditPayloadRequestNormalizer::class => new \Logres\Generated\Normalizer\EditPayloadRequestNormalizer(),
            \Logres\Generated\Normalizer\EmitRequestNormalizer::class => new \Logres\Generated\Normalizer\EmitRequestNormalizer(),
            \Logres\Generated\Normalizer\EmitResponseNormalizer::class => new \Logres\Generated\Normalizer\EmitResponseNormalizer(),
            \Logres\Generated\Normalizer\EnableFieldSharedWorkersRequestNormalizer::class => new \Logres\Generated\Normalizer\EnableFieldSharedWorkersRequestNormalizer(),
            \Logres\Generated\Normalizer\EnableRequestNormalizer::class => new \Logres\Generated\Normalizer\EnableRequestNormalizer(),
            \Logres\Generated\Normalizer\EnableTraceRequestNormalizer::class => new \Logres\Generated\Normalizer\EnableTraceRequestNormalizer(),
            \Logres\Generated\Normalizer\EnsureFieldWorkerRequestNormalizer::class => new \Logres\Generated\Normalizer\EnsureFieldWorkerRequestNormalizer(),
            \Logres\Generated\Normalizer\ErrorModelNormalizer::class => new \Logres\Generated\Normalizer\ErrorModelNormalizer(),
            \Logres\Generated\Normalizer\EventNormalizer::class => new \Logres\Generated\Normalizer\EventNormalizer(),
            \Logres\Generated\Normalizer\EventFilterOptionNormalizer::class => new \Logres\Generated\Normalizer\EventFilterOptionNormalizer(),
            \Logres\Generated\Normalizer\EventFilterOptionsResponseNormalizer::class => new \Logres\Generated\Normalizer\EventFilterOptionsResponseNormalizer(),
            \Logres\Generated\Normalizer\EventReadNormalizer::class => new \Logres\Generated\Normalizer\EventReadNormalizer(),
            \Logres\Generated\Normalizer\EventResponseNormalizer::class => new \Logres\Generated\Normalizer\EventResponseNormalizer(),
            \Logres\Generated\Normalizer\EventTypeBindingDTONormalizer::class => new \Logres\Generated\Normalizer\EventTypeBindingDTONormalizer(),
            \Logres\Generated\Normalizer\EventTypeListResponseNormalizer::class => new \Logres\Generated\Normalizer\EventTypeListResponseNormalizer(),
            \Logres\Generated\Normalizer\EventTypeResponseNormalizer::class => new \Logres\Generated\Normalizer\EventTypeResponseNormalizer(),
            \Logres\Generated\Normalizer\ExchangeWindowNormalizer::class => new \Logres\Generated\Normalizer\ExchangeWindowNormalizer(),
            \Logres\Generated\Normalizer\FailureNormalizer::class => new \Logres\Generated\Normalizer\FailureNormalizer(),
            \Logres\Generated\Normalizer\FieldAppRefNormalizer::class => new \Logres\Generated\Normalizer\FieldAppRefNormalizer(),
            \Logres\Generated\Normalizer\FieldBadgeIssuedResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldBadgeIssuedResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldBadgeListResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldBadgeListResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldBadgeResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldBadgeResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldDeviceListResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldDeviceListResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldDeviceResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldDeviceResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldEnrolmentCodeResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldEnrolmentCodeResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldErrorNormalizer::class => new \Logres\Generated\Normalizer\FieldErrorNormalizer(),
            \Logres\Generated\Normalizer\FieldLinkedPrincipalRefNormalizer::class => new \Logres\Generated\Normalizer\FieldLinkedPrincipalRefNormalizer(),
            \Logres\Generated\Normalizer\FieldPolicyApplicationResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldPolicyApplicationResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldPolicyBoolMemberNormalizer::class => new \Logres\Generated\Normalizer\FieldPolicyBoolMemberNormalizer(),
            \Logres\Generated\Normalizer\FieldPolicyIntMemberNormalizer::class => new \Logres\Generated\Normalizer\FieldPolicyIntMemberNormalizer(),
            \Logres\Generated\Normalizer\FieldPolicyMembersNormalizer::class => new \Logres\Generated\Normalizer\FieldPolicyMembersNormalizer(),
            \Logres\Generated\Normalizer\FieldPolicyOverrideListResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldPolicyOverrideListResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldPolicyOverrideSummaryNormalizer::class => new \Logres\Generated\Normalizer\FieldPolicyOverrideSummaryNormalizer(),
            \Logres\Generated\Normalizer\FieldPolicyOverrideValuesNormalizer::class => new \Logres\Generated\Normalizer\FieldPolicyOverrideValuesNormalizer(),
            \Logres\Generated\Normalizer\FieldPolicyResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldPolicyResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldSharedWorkerAppResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldSharedWorkerAppResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldSharedWorkerAppsResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldSharedWorkerAppsResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldSignInCodeResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldSignInCodeResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldTokenActorNormalizer::class => new \Logres\Generated\Normalizer\FieldTokenActorNormalizer(),
            \Logres\Generated\Normalizer\FieldTokenIntrospectRequestNormalizer::class => new \Logres\Generated\Normalizer\FieldTokenIntrospectRequestNormalizer(),
            \Logres\Generated\Normalizer\FieldTokenIntrospectResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldTokenIntrospectResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldUnlockKeyAttestationNormalizer::class => new \Logres\Generated\Normalizer\FieldUnlockKeyAttestationNormalizer(),
            \Logres\Generated\Normalizer\FieldUnlockKeyListResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldUnlockKeyListResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldUnlockKeyResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldUnlockKeyResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldWorkerAppRefNormalizer::class => new \Logres\Generated\Normalizer\FieldWorkerAppRefNormalizer(),
            \Logres\Generated\Normalizer\FieldWorkerBadgeRefNormalizer::class => new \Logres\Generated\Normalizer\FieldWorkerBadgeRefNormalizer(),
            \Logres\Generated\Normalizer\FieldWorkerListResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldWorkerListResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldWorkerPhotoNormalizer::class => new \Logres\Generated\Normalizer\FieldWorkerPhotoNormalizer(),
            \Logres\Generated\Normalizer\FieldWorkerResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldWorkerResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldWorkerSignInListResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldWorkerSignInListResponseNormalizer(),
            \Logres\Generated\Normalizer\FieldWorkerSignInResponseNormalizer::class => new \Logres\Generated\Normalizer\FieldWorkerSignInResponseNormalizer(),
            \Logres\Generated\Normalizer\FileStoredResponseNormalizer::class => new \Logres\Generated\Normalizer\FileStoredResponseNormalizer(),
            \Logres\Generated\Normalizer\FireNowRequestNormalizer::class => new \Logres\Generated\Normalizer\FireNowRequestNormalizer(),
            \Logres\Generated\Normalizer\FireNowResponseNormalizer::class => new \Logres\Generated\Normalizer\FireNowResponseNormalizer(),
            \Logres\Generated\Normalizer\FlagDetailResponseNormalizer::class => new \Logres\Generated\Normalizer\FlagDetailResponseNormalizer(),
            \Logres\Generated\Normalizer\FlagListResponseNormalizer::class => new \Logres\Generated\Normalizer\FlagListResponseNormalizer(),
            \Logres\Generated\Normalizer\FlagSummaryResponseNormalizer::class => new \Logres\Generated\Normalizer\FlagSummaryResponseNormalizer(),
            \Logres\Generated\Normalizer\FunctionNormalizer::class => new \Logres\Generated\Normalizer\FunctionNormalizer(),
            \Logres\Generated\Normalizer\FunctionResponseNormalizer::class => new \Logres\Generated\Normalizer\FunctionResponseNormalizer(),
            \Logres\Generated\Normalizer\FunctionTokenRequestNormalizer::class => new \Logres\Generated\Normalizer\FunctionTokenRequestNormalizer(),
            \Logres\Generated\Normalizer\FunctionTokenResponseNormalizer::class => new \Logres\Generated\Normalizer\FunctionTokenResponseNormalizer(),
            \Logres\Generated\Normalizer\GrantAccessRequestNormalizer::class => new \Logres\Generated\Normalizer\GrantAccessRequestNormalizer(),
            \Logres\Generated\Normalizer\GrantClientAccessRequestNormalizer::class => new \Logres\Generated\Normalizer\GrantClientAccessRequestNormalizer(),
            \Logres\Generated\Normalizer\GrantFieldWorkerAppRequestNormalizer::class => new \Logres\Generated\Normalizer\GrantFieldWorkerAppRequestNormalizer(),
            \Logres\Generated\Normalizer\GrantPermissionRequestNormalizer::class => new \Logres\Generated\Normalizer\GrantPermissionRequestNormalizer(),
            \Logres\Generated\Normalizer\HeartbeatNormalizer::class => new \Logres\Generated\Normalizer\HeartbeatNormalizer(),
            \Logres\Generated\Normalizer\IDResponseNormalizer::class => new \Logres\Generated\Normalizer\IDResponseNormalizer(),
            \Logres\Generated\Normalizer\IdentityProviderListResponseNormalizer::class => new \Logres\Generated\Normalizer\IdentityProviderListResponseNormalizer(),
            \Logres\Generated\Normalizer\IdentityProviderResponseNormalizer::class => new \Logres\Generated\Normalizer\IdentityProviderResponseNormalizer(),
            \Logres\Generated\Normalizer\IdpRoleMappingListResponseNormalizer::class => new \Logres\Generated\Normalizer\IdpRoleMappingListResponseNormalizer(),
            \Logres\Generated\Normalizer\IdpRoleMappingResponseNormalizer::class => new \Logres\Generated\Normalizer\IdpRoleMappingResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionConfigDeletedResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionConfigDeletedResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionConfigResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionConfigResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionConfigSecretNormalizer::class => new \Logres\Generated\Normalizer\IngestionConfigSecretNormalizer(),
            \Logres\Generated\Normalizer\IngestionConfigStatusNormalizer::class => new \Logres\Generated\Normalizer\IngestionConfigStatusNormalizer(),
            \Logres\Generated\Normalizer\IngestionConfigWrittenNormalizer::class => new \Logres\Generated\Normalizer\IngestionConfigWrittenNormalizer(),
            \Logres\Generated\Normalizer\IngestionDefinitionNormalizer::class => new \Logres\Generated\Normalizer\IngestionDefinitionNormalizer(),
            \Logres\Generated\Normalizer\IngestionEnableTraceRequestNormalizer::class => new \Logres\Generated\Normalizer\IngestionEnableTraceRequestNormalizer(),
            \Logres\Generated\Normalizer\IngestionFailureListResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionFailureListResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionFailureResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionFailureResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionHistoryEntryNormalizer::class => new \Logres\Generated\Normalizer\IngestionHistoryEntryNormalizer(),
            \Logres\Generated\Normalizer\IngestionHistoryResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionHistoryResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionListResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionListResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionSaveOutcomeNormalizer::class => new \Logres\Generated\Normalizer\IngestionSaveOutcomeNormalizer(),
            \Logres\Generated\Normalizer\IngestionSecretFetchResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionSecretFetchResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionSecretListResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionSecretListResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionSecretResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionSecretResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionSetApplyListResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionSetApplyListResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionSetApplyResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionSetApplyResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionSetArchiveResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionSetArchiveResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionSetItemNormalizer::class => new \Logres\Generated\Normalizer\IngestionSetItemNormalizer(),
            \Logres\Generated\Normalizer\IngestionSetListResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionSetListResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionSetPlanResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionSetPlanResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionSetReleaseResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionSetReleaseResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionSetResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionSetResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionSourceKindListResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionSourceKindListResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionSourceKindResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionSourceKindResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionTestResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionTestResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionTraceAckNormalizer::class => new \Logres\Generated\Normalizer\IngestionTraceAckNormalizer(),
            \Logres\Generated\Normalizer\IngestionTraceBatchNormalizer::class => new \Logres\Generated\Normalizer\IngestionTraceBatchNormalizer(),
            \Logres\Generated\Normalizer\IngestionTraceLogResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionTraceLogResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionTraceRecordNormalizer::class => new \Logres\Generated\Normalizer\IngestionTraceRecordNormalizer(),
            \Logres\Generated\Normalizer\IngestionTraceRecordResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionTraceRecordResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionTraceStateResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionTraceStateResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionVersionListResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionVersionListResponseNormalizer(),
            \Logres\Generated\Normalizer\IngestionVersionResponseNormalizer::class => new \Logres\Generated\Normalizer\IngestionVersionResponseNormalizer(),
            \Logres\Generated\Normalizer\InstallLinkWithTokenResponseNormalizer::class => new \Logres\Generated\Normalizer\InstallLinkWithTokenResponseNormalizer(),
            \Logres\Generated\Normalizer\InviteApplicationUserRequestNormalizer::class => new \Logres\Generated\Normalizer\InviteApplicationUserRequestNormalizer(),
            \Logres\Generated\Normalizer\InviteApplicationUserResponseNormalizer::class => new \Logres\Generated\Normalizer\InviteApplicationUserResponseNormalizer(),
            \Logres\Generated\Normalizer\IssueFieldBadgeRequestNormalizer::class => new \Logres\Generated\Normalizer\IssueFieldBadgeRequestNormalizer(),
            \Logres\Generated\Normalizer\ItemResponseNormalizer::class => new \Logres\Generated\Normalizer\ItemResponseNormalizer(),
            \Logres\Generated\Normalizer\JobRecordNormalizer::class => new \Logres\Generated\Normalizer\JobRecordNormalizer(),
            \Logres\Generated\Normalizer\JobResultNormalizer::class => new \Logres\Generated\Normalizer\JobResultNormalizer(),
            \Logres\Generated\Normalizer\KVNormalizer::class => new \Logres\Generated\Normalizer\KVNormalizer(),
            \Logres\Generated\Normalizer\LimitsNormalizer::class => new \Logres\Generated\Normalizer\LimitsNormalizer(),
            \Logres\Generated\Normalizer\LimitsDTONormalizer::class => new \Logres\Generated\Normalizer\LimitsDTONormalizer(),
            \Logres\Generated\Normalizer\LinkFieldWorkerRequestNormalizer::class => new \Logres\Generated\Normalizer\LinkFieldWorkerRequestNormalizer(),
            \Logres\Generated\Normalizer\LinkedOAuthClientNormalizer::class => new \Logres\Generated\Normalizer\LinkedOAuthClientNormalizer(),
            \Logres\Generated\Normalizer\ListOutputBodyNormalizer::class => new \Logres\Generated\Normalizer\ListOutputBodyNormalizer(),
            \Logres\Generated\Normalizer\ListResourcesOutputBodyNormalizer::class => new \Logres\Generated\Normalizer\ListResourcesOutputBodyNormalizer(),
            \Logres\Generated\Normalizer\LoginAttemptListResponseNormalizer::class => new \Logres\Generated\Normalizer\LoginAttemptListResponseNormalizer(),
            \Logres\Generated\Normalizer\LoginAttemptResponseNormalizer::class => new \Logres\Generated\Normalizer\LoginAttemptResponseNormalizer(),
            \Logres\Generated\Normalizer\MailAddressNormalizer::class => new \Logres\Generated\Normalizer\MailAddressNormalizer(),
            \Logres\Generated\Normalizer\MailBatchRequestNormalizer::class => new \Logres\Generated\Normalizer\MailBatchRequestNormalizer(),
            \Logres\Generated\Normalizer\MailBatchResponseNormalizer::class => new \Logres\Generated\Normalizer\MailBatchResponseNormalizer(),
            \Logres\Generated\Normalizer\MailDeliveriesResponseNormalizer::class => new \Logres\Generated\Normalizer\MailDeliveriesResponseNormalizer(),
            \Logres\Generated\Normalizer\MailDeliveryResponseNormalizer::class => new \Logres\Generated\Normalizer\MailDeliveryResponseNormalizer(),
            \Logres\Generated\Normalizer\MailDomainResponseNormalizer::class => new \Logres\Generated\Normalizer\MailDomainResponseNormalizer(),
            \Logres\Generated\Normalizer\MailDomainsResponseNormalizer::class => new \Logres\Generated\Normalizer\MailDomainsResponseNormalizer(),
            \Logres\Generated\Normalizer\MailItemNormalizer::class => new \Logres\Generated\Normalizer\MailItemNormalizer(),
            \Logres\Generated\Normalizer\MailLimitResponseNormalizer::class => new \Logres\Generated\Normalizer\MailLimitResponseNormalizer(),
            \Logres\Generated\Normalizer\MailLimitsResponseNormalizer::class => new \Logres\Generated\Normalizer\MailLimitsResponseNormalizer(),
            \Logres\Generated\Normalizer\MailPauseResponseNormalizer::class => new \Logres\Generated\Normalizer\MailPauseResponseNormalizer(),
            \Logres\Generated\Normalizer\MailPausesResponseNormalizer::class => new \Logres\Generated\Normalizer\MailPausesResponseNormalizer(),
            \Logres\Generated\Normalizer\MailResultNormalizer::class => new \Logres\Generated\Normalizer\MailResultNormalizer(),
            \Logres\Generated\Normalizer\MailSenderResponseNormalizer::class => new \Logres\Generated\Normalizer\MailSenderResponseNormalizer(),
            \Logres\Generated\Normalizer\MailSendersResponseNormalizer::class => new \Logres\Generated\Normalizer\MailSendersResponseNormalizer(),
            \Logres\Generated\Normalizer\MailSettingsNormalizer::class => new \Logres\Generated\Normalizer\MailSettingsNormalizer(),
            \Logres\Generated\Normalizer\MailSuppressionResponseNormalizer::class => new \Logres\Generated\Normalizer\MailSuppressionResponseNormalizer(),
            \Logres\Generated\Normalizer\MailSuppressionsResponseNormalizer::class => new \Logres\Generated\Normalizer\MailSuppressionsResponseNormalizer(),
            \Logres\Generated\Normalizer\MailTypeResponseNormalizer::class => new \Logres\Generated\Normalizer\MailTypeResponseNormalizer(),
            \Logres\Generated\Normalizer\MailTypeSettingsRequestNormalizer::class => new \Logres\Generated\Normalizer\MailTypeSettingsRequestNormalizer(),
            \Logres\Generated\Normalizer\MailTypesResponseNormalizer::class => new \Logres\Generated\Normalizer\MailTypesResponseNormalizer(),
            \Logres\Generated\Normalizer\MappingListResponseNormalizer::class => new \Logres\Generated\Normalizer\MappingListResponseNormalizer(),
            \Logres\Generated\Normalizer\MappingResponseNormalizer::class => new \Logres\Generated\Normalizer\MappingResponseNormalizer(),
            \Logres\Generated\Normalizer\MatchEmailsRequestNormalizer::class => new \Logres\Generated\Normalizer\MatchEmailsRequestNormalizer(),
            \Logres\Generated\Normalizer\MatchEmailsResponseNormalizer::class => new \Logres\Generated\Normalizer\MatchEmailsResponseNormalizer(),
            \Logres\Generated\Normalizer\MetadataDTONormalizer::class => new \Logres\Generated\Normalizer\MetadataDTONormalizer(),
            \Logres\Generated\Normalizer\MeterResponseNormalizer::class => new \Logres\Generated\Normalizer\MeterResponseNormalizer(),
            \Logres\Generated\Normalizer\MetersResponseNormalizer::class => new \Logres\Generated\Normalizer\MetersResponseNormalizer(),
            \Logres\Generated\Normalizer\MissingFilesRequestNormalizer::class => new \Logres\Generated\Normalizer\MissingFilesRequestNormalizer(),
            \Logres\Generated\Normalizer\MissingFilesResponseNormalizer::class => new \Logres\Generated\Normalizer\MissingFilesResponseNormalizer(),
            \Logres\Generated\Normalizer\MoveProviderRequestNormalizer::class => new \Logres\Generated\Normalizer\MoveProviderRequestNormalizer(),
            \Logres\Generated\Normalizer\MoveProviderResponseNormalizer::class => new \Logres\Generated\Normalizer\MoveProviderResponseNormalizer(),
            \Logres\Generated\Normalizer\NoteResponseNormalizer::class => new \Logres\Generated\Normalizer\NoteResponseNormalizer(),
            \Logres\Generated\Normalizer\OAuthClientApplicationRefNormalizer::class => new \Logres\Generated\Normalizer\OAuthClientApplicationRefNormalizer(),
            \Logres\Generated\Normalizer\OAuthClientListResponseNormalizer::class => new \Logres\Generated\Normalizer\OAuthClientListResponseNormalizer(),
            \Logres\Generated\Normalizer\OAuthClientResponseNormalizer::class => new \Logres\Generated\Normalizer\OAuthClientResponseNormalizer(),
            \Logres\Generated\Normalizer\OAuthResourceResponseNormalizer::class => new \Logres\Generated\Normalizer\OAuthResourceResponseNormalizer(),
            \Logres\Generated\Normalizer\OffboardingListResponseNormalizer::class => new \Logres\Generated\Normalizer\OffboardingListResponseNormalizer(),
            \Logres\Generated\Normalizer\OffboardingResponseNormalizer::class => new \Logres\Generated\Normalizer\OffboardingResponseNormalizer(),
            \Logres\Generated\Normalizer\OffsetPageAppBinaryResponseNormalizer::class => new \Logres\Generated\Normalizer\OffsetPageAppBinaryResponseNormalizer(),
            \Logres\Generated\Normalizer\OffsetPageAppUpdateResponseNormalizer::class => new \Logres\Generated\Normalizer\OffsetPageAppUpdateResponseNormalizer(),
            \Logres\Generated\Normalizer\OffsetPageFunctionResponseNormalizer::class => new \Logres\Generated\Normalizer\OffsetPageFunctionResponseNormalizer(),
            \Logres\Generated\Normalizer\OffsetPageScheduledJobInstanceResponseNormalizer::class => new \Logres\Generated\Normalizer\OffsetPageScheduledJobInstanceResponseNormalizer(),
            \Logres\Generated\Normalizer\OffsetPageScheduledJobResponseNormalizer::class => new \Logres\Generated\Normalizer\OffsetPageScheduledJobResponseNormalizer(),
            \Logres\Generated\Normalizer\PatchFieldPolicyOverrideRequestNormalizer::class => new \Logres\Generated\Normalizer\PatchFieldPolicyOverrideRequestNormalizer(),
            \Logres\Generated\Normalizer\PauseMailRequestNormalizer::class => new \Logres\Generated\Normalizer\PauseMailRequestNormalizer(),
            \Logres\Generated\Normalizer\PermissionListResponseNormalizer::class => new \Logres\Generated\Normalizer\PermissionListResponseNormalizer(),
            \Logres\Generated\Normalizer\PermissionResponseNormalizer::class => new \Logres\Generated\Normalizer\PermissionResponseNormalizer(),
            \Logres\Generated\Normalizer\PollRequestNormalizer::class => new \Logres\Generated\Normalizer\PollRequestNormalizer(),
            \Logres\Generated\Normalizer\PollResponseNormalizer::class => new \Logres\Generated\Normalizer\PollResponseNormalizer(),
            \Logres\Generated\Normalizer\PoolConfigNormalizer::class => new \Logres\Generated\Normalizer\PoolConfigNormalizer(),
            \Logres\Generated\Normalizer\PortalAppListResponseNormalizer::class => new \Logres\Generated\Normalizer\PortalAppListResponseNormalizer(),
            \Logres\Generated\Normalizer\PortalAppResponseNormalizer::class => new \Logres\Generated\Normalizer\PortalAppResponseNormalizer(),
            \Logres\Generated\Normalizer\PortalUserAppGrantBodyNormalizer::class => new \Logres\Generated\Normalizer\PortalUserAppGrantBodyNormalizer(),
            \Logres\Generated\Normalizer\PortalUserAppRefNormalizer::class => new \Logres\Generated\Normalizer\PortalUserAppRefNormalizer(),
            \Logres\Generated\Normalizer\PortalUserClientBodyNormalizer::class => new \Logres\Generated\Normalizer\PortalUserClientBodyNormalizer(),
            \Logres\Generated\Normalizer\PortalUserListItemNormalizer::class => new \Logres\Generated\Normalizer\PortalUserListItemNormalizer(),
            \Logres\Generated\Normalizer\PortalUserListResponseNormalizer::class => new \Logres\Generated\Normalizer\PortalUserListResponseNormalizer(),
            \Logres\Generated\Normalizer\PortalUserRequestNormalizer::class => new \Logres\Generated\Normalizer\PortalUserRequestNormalizer(),
            \Logres\Generated\Normalizer\PortalUserResponseNormalizer::class => new \Logres\Generated\Normalizer\PortalUserResponseNormalizer(),
            \Logres\Generated\Normalizer\PrincipalAvailableApplicationNormalizer::class => new \Logres\Generated\Normalizer\PrincipalAvailableApplicationNormalizer(),
            \Logres\Generated\Normalizer\PrincipalAvailableApplicationsResponseNormalizer::class => new \Logres\Generated\Normalizer\PrincipalAvailableApplicationsResponseNormalizer(),
            \Logres\Generated\Normalizer\PrincipalListResponseNormalizer::class => new \Logres\Generated\Normalizer\PrincipalListResponseNormalizer(),
            \Logres\Generated\Normalizer\PrincipalResponseNormalizer::class => new \Logres\Generated\Normalizer\PrincipalResponseNormalizer(),
            \Logres\Generated\Normalizer\PrincipalRoleAssignmentDTONormalizer::class => new \Logres\Generated\Normalizer\PrincipalRoleAssignmentDTONormalizer(),
            \Logres\Generated\Normalizer\PrincipalRoleListResponseNormalizer::class => new \Logres\Generated\Normalizer\PrincipalRoleListResponseNormalizer(),
            \Logres\Generated\Normalizer\PrincipalVersionResponseNormalizer::class => new \Logres\Generated\Normalizer\PrincipalVersionResponseNormalizer(),
            \Logres\Generated\Normalizer\ProcessListResponseNormalizer::class => new \Logres\Generated\Normalizer\ProcessListResponseNormalizer(),
            \Logres\Generated\Normalizer\ProcessResponseNormalizer::class => new \Logres\Generated\Normalizer\ProcessResponseNormalizer(),
            \Logres\Generated\Normalizer\ProvisionLoginClientRequestNormalizer::class => new \Logres\Generated\Normalizer\ProvisionLoginClientRequestNormalizer(),
            \Logres\Generated\Normalizer\ProvisionServiceAccountRequestNormalizer::class => new \Logres\Generated\Normalizer\ProvisionServiceAccountRequestNormalizer(),
            \Logres\Generated\Normalizer\PruneVersionsRequestNormalizer::class => new \Logres\Generated\Normalizer\PruneVersionsRequestNormalizer(),
            \Logres\Generated\Normalizer\PruneVersionsResponseNormalizer::class => new \Logres\Generated\Normalizer\PruneVersionsResponseNormalizer(),
            \Logres\Generated\Normalizer\PrunedVersionResponseNormalizer::class => new \Logres\Generated\Normalizer\PrunedVersionResponseNormalizer(),
            \Logres\Generated\Normalizer\PublicAllowedResponseNormalizer::class => new \Logres\Generated\Normalizer\PublicAllowedResponseNormalizer(),
            \Logres\Generated\Normalizer\PublicationResponseNormalizer::class => new \Logres\Generated\Normalizer\PublicationResponseNormalizer(),
            \Logres\Generated\Normalizer\PublishAssetRequestNormalizer::class => new \Logres\Generated\Normalizer\PublishAssetRequestNormalizer(),
            \Logres\Generated\Normalizer\PublishBinaryRequestNormalizer::class => new \Logres\Generated\Normalizer\PublishBinaryRequestNormalizer(),
            \Logres\Generated\Normalizer\PublishBinaryResponseNormalizer::class => new \Logres\Generated\Normalizer\PublishBinaryResponseNormalizer(),
            \Logres\Generated\Normalizer\PublishLaunchAssetRequestNormalizer::class => new \Logres\Generated\Normalizer\PublishLaunchAssetRequestNormalizer(),
            \Logres\Generated\Normalizer\PublishUpdateRequestNormalizer::class => new \Logres\Generated\Normalizer\PublishUpdateRequestNormalizer(),
            \Logres\Generated\Normalizer\PublishVersionRequestNormalizer::class => new \Logres\Generated\Normalizer\PublishVersionRequestNormalizer(),
            \Logres\Generated\Normalizer\PushSettingsNormalizer::class => new \Logres\Generated\Normalizer\PushSettingsNormalizer(),
            \Logres\Generated\Normalizer\PushSettingsResponseNormalizer::class => new \Logres\Generated\Normalizer\PushSettingsResponseNormalizer(),
            \Logres\Generated\Normalizer\PushSettingsResponseEffectiveStructNormalizer::class => new \Logres\Generated\Normalizer\PushSettingsResponseEffectiveStructNormalizer(),
            \Logres\Generated\Normalizer\PushSyncCountsNormalizer::class => new \Logres\Generated\Normalizer\PushSyncCountsNormalizer(),
            \Logres\Generated\Normalizer\PushSyncResponseNormalizer::class => new \Logres\Generated\Normalizer\PushSyncResponseNormalizer(),
            \Logres\Generated\Normalizer\PutAliasRequestNormalizer::class => new \Logres\Generated\Normalizer\PutAliasRequestNormalizer(),
            \Logres\Generated\Normalizer\PutAliasResponseNormalizer::class => new \Logres\Generated\Normalizer\PutAliasResponseNormalizer(),
            \Logres\Generated\Normalizer\PutFieldPolicyLocksRequestNormalizer::class => new \Logres\Generated\Normalizer\PutFieldPolicyLocksRequestNormalizer(),
            \Logres\Generated\Normalizer\PutFieldPolicyRequestNormalizer::class => new \Logres\Generated\Normalizer\PutFieldPolicyRequestNormalizer(),
            \Logres\Generated\Normalizer\PutRouteRequestNormalizer::class => new \Logres\Generated\Normalizer\PutRouteRequestNormalizer(),
            \Logres\Generated\Normalizer\PutSettingRequestNormalizer::class => new \Logres\Generated\Normalizer\PutSettingRequestNormalizer(),
            \Logres\Generated\Normalizer\QueueConfigNormalizer::class => new \Logres\Generated\Normalizer\QueueConfigNormalizer(),
            \Logres\Generated\Normalizer\QuotaResponseNormalizer::class => new \Logres\Generated\Normalizer\QuotaResponseNormalizer(),
            \Logres\Generated\Normalizer\QuotaSetResponseNormalizer::class => new \Logres\Generated\Normalizer\QuotaSetResponseNormalizer(),
            \Logres\Generated\Normalizer\QuotasResponseNormalizer::class => new \Logres\Generated\Normalizer\QuotasResponseNormalizer(),
            \Logres\Generated\Normalizer\RegenerateAuthTokenResponseNormalizer::class => new \Logres\Generated\Normalizer\RegenerateAuthTokenResponseNormalizer(),
            \Logres\Generated\Normalizer\RegenerateSigningSecretResponseNormalizer::class => new \Logres\Generated\Normalizer\RegenerateSigningSecretResponseNormalizer(),
            \Logres\Generated\Normalizer\RegisterBeginRequestNormalizer::class => new \Logres\Generated\Normalizer\RegisterBeginRequestNormalizer(),
            \Logres\Generated\Normalizer\RegisterBeginResponseNormalizer::class => new \Logres\Generated\Normalizer\RegisterBeginResponseNormalizer(),
            \Logres\Generated\Normalizer\RegisterCompleteRequestNormalizer::class => new \Logres\Generated\Normalizer\RegisterCompleteRequestNormalizer(),
            \Logres\Generated\Normalizer\RegisterCompleteResponseNormalizer::class => new \Logres\Generated\Normalizer\RegisterCompleteResponseNormalizer(),
            \Logres\Generated\Normalizer\ReleaseRequestNormalizer::class => new \Logres\Generated\Normalizer\ReleaseRequestNormalizer(),
            \Logres\Generated\Normalizer\ReleaseResponseNormalizer::class => new \Logres\Generated\Normalizer\ReleaseResponseNormalizer(),
            \Logres\Generated\Normalizer\ReportOffboardingRequestNormalizer::class => new \Logres\Generated\Normalizer\ReportOffboardingRequestNormalizer(),
            \Logres\Generated\Normalizer\ReportOffboardingResponseNormalizer::class => new \Logres\Generated\Normalizer\ReportOffboardingResponseNormalizer(),
            \Logres\Generated\Normalizer\ReportRequestNormalizer::class => new \Logres\Generated\Normalizer\ReportRequestNormalizer(),
            \Logres\Generated\Normalizer\RepublishRequestNormalizer::class => new \Logres\Generated\Normalizer\RepublishRequestNormalizer(),
            \Logres\Generated\Normalizer\RequestDTONormalizer::class => new \Logres\Generated\Normalizer\RequestDTONormalizer(),
            \Logres\Generated\Normalizer\RequestSummaryNormalizer::class => new \Logres\Generated\Normalizer\RequestSummaryNormalizer(),
            \Logres\Generated\Normalizer\RequeueByFilterPreviewRequestNormalizer::class => new \Logres\Generated\Normalizer\RequeueByFilterPreviewRequestNormalizer(),
            \Logres\Generated\Normalizer\RequeueByFilterPreviewResponseNormalizer::class => new \Logres\Generated\Normalizer\RequeueByFilterPreviewResponseNormalizer(),
            \Logres\Generated\Normalizer\RequeueByFilterRequestNormalizer::class => new \Logres\Generated\Normalizer\RequeueByFilterRequestNormalizer(),
            \Logres\Generated\Normalizer\RequeueByFilterResponseNormalizer::class => new \Logres\Generated\Normalizer\RequeueByFilterResponseNormalizer(),
            \Logres\Generated\Normalizer\RequeueRequestNormalizer::class => new \Logres\Generated\Normalizer\RequeueRequestNormalizer(),
            \Logres\Generated\Normalizer\RequeueResponseNormalizer::class => new \Logres\Generated\Normalizer\RequeueResponseNormalizer(),
            \Logres\Generated\Normalizer\ResendInvitationRequestNormalizer::class => new \Logres\Generated\Normalizer\ResendInvitationRequestNormalizer(),
            \Logres\Generated\Normalizer\ResendInvitationResponseNormalizer::class => new \Logres\Generated\Normalizer\ResendInvitationResponseNormalizer(),
            \Logres\Generated\Normalizer\ResetFieldWorkerPinRequestNormalizer::class => new \Logres\Generated\Normalizer\ResetFieldWorkerPinRequestNormalizer(),
            \Logres\Generated\Normalizer\ResetFieldWorkerPinResponseNormalizer::class => new \Logres\Generated\Normalizer\ResetFieldWorkerPinResponseNormalizer(),
            \Logres\Generated\Normalizer\ResetPasswordRequestNormalizer::class => new \Logres\Generated\Normalizer\ResetPasswordRequestNormalizer(),
            \Logres\Generated\Normalizer\ResetPasswordResponseNormalizer::class => new \Logres\Generated\Normalizer\ResetPasswordResponseNormalizer(),
            \Logres\Generated\Normalizer\RoleAssignmentDTONormalizer::class => new \Logres\Generated\Normalizer\RoleAssignmentDTONormalizer(),
            \Logres\Generated\Normalizer\RoleListResponseNormalizer::class => new \Logres\Generated\Normalizer\RoleListResponseNormalizer(),
            \Logres\Generated\Normalizer\RolePermissionListResponseNormalizer::class => new \Logres\Generated\Normalizer\RolePermissionListResponseNormalizer(),
            \Logres\Generated\Normalizer\RoleResponseNormalizer::class => new \Logres\Generated\Normalizer\RoleResponseNormalizer(),
            \Logres\Generated\Normalizer\RolesAssignedResponseNormalizer::class => new \Logres\Generated\Normalizer\RolesAssignedResponseNormalizer(),
            \Logres\Generated\Normalizer\RollbackRequestNormalizer::class => new \Logres\Generated\Normalizer\RollbackRequestNormalizer(),
            \Logres\Generated\Normalizer\RollbackResponseNormalizer::class => new \Logres\Generated\Normalizer\RollbackResponseNormalizer(),
            \Logres\Generated\Normalizer\RolloutNormalizer::class => new \Logres\Generated\Normalizer\RolloutNormalizer(),
            \Logres\Generated\Normalizer\RolloutDTONormalizer::class => new \Logres\Generated\Normalizer\RolloutDTONormalizer(),
            \Logres\Generated\Normalizer\RotateOAuthClientSecretRequestNormalizer::class => new \Logres\Generated\Normalizer\RotateOAuthClientSecretRequestNormalizer(),
            \Logres\Generated\Normalizer\RotateOAuthClientSecretResponseNormalizer::class => new \Logres\Generated\Normalizer\RotateOAuthClientSecretResponseNormalizer(),
            \Logres\Generated\Normalizer\RouteNormalizer::class => new \Logres\Generated\Normalizer\RouteNormalizer(),
            \Logres\Generated\Normalizer\RouteResponseNormalizer::class => new \Logres\Generated\Normalizer\RouteResponseNormalizer(),
            \Logres\Generated\Normalizer\RouteStateNormalizer::class => new \Logres\Generated\Normalizer\RouteStateNormalizer(),
            \Logres\Generated\Normalizer\RouterConfigNormalizer::class => new \Logres\Generated\Normalizer\RouterConfigNormalizer(),
            \Logres\Generated\Normalizer\RuleNormalizer::class => new \Logres\Generated\Normalizer\RuleNormalizer(),
            \Logres\Generated\Normalizer\RuleDTONormalizer::class => new \Logres\Generated\Normalizer\RuleDTONormalizer(),
            \Logres\Generated\Normalizer\RunnerCapabilitiesNormalizer::class => new \Logres\Generated\Normalizer\RunnerCapabilitiesNormalizer(),
            \Logres\Generated\Normalizer\RuntimeIngestionNormalizer::class => new \Logres\Generated\Normalizer\RuntimeIngestionNormalizer(),
            \Logres\Generated\Normalizer\RuntimeKindNormalizer::class => new \Logres\Generated\Normalizer\RuntimeKindNormalizer(),
            \Logres\Generated\Normalizer\RuntimeTestNormalizer::class => new \Logres\Generated\Normalizer\RuntimeTestNormalizer(),
            \Logres\Generated\Normalizer\RuntimeTraceNormalizer::class => new \Logres\Generated\Normalizer\RuntimeTraceNormalizer(),
            \Logres\Generated\Normalizer\SaveIngestionVersionRequestNormalizer::class => new \Logres\Generated\Normalizer\SaveIngestionVersionRequestNormalizer(),
            \Logres\Generated\Normalizer\ScheduledJobInstanceLogResponseNormalizer::class => new \Logres\Generated\Normalizer\ScheduledJobInstanceLogResponseNormalizer(),
            \Logres\Generated\Normalizer\ScheduledJobInstanceResponseNormalizer::class => new \Logres\Generated\Normalizer\ScheduledJobInstanceResponseNormalizer(),
            \Logres\Generated\Normalizer\ScheduledJobResponseNormalizer::class => new \Logres\Generated\Normalizer\ScheduledJobResponseNormalizer(),
            \Logres\Generated\Normalizer\SearchClientRequestNormalizer::class => new \Logres\Generated\Normalizer\SearchClientRequestNormalizer(),
            \Logres\Generated\Normalizer\SecretRefNormalizer::class => new \Logres\Generated\Normalizer\SecretRefNormalizer(),
            \Logres\Generated\Normalizer\SecretResponseNormalizer::class => new \Logres\Generated\Normalizer\SecretResponseNormalizer(),
            \Logres\Generated\Normalizer\SecretValueNormalizer::class => new \Logres\Generated\Normalizer\SecretValueNormalizer(),
            \Logres\Generated\Normalizer\SendPasswordResetInputBodyNormalizer::class => new \Logres\Generated\Normalizer\SendPasswordResetInputBodyNormalizer(),
            \Logres\Generated\Normalizer\ServiceAccountListResponseNormalizer::class => new \Logres\Generated\Normalizer\ServiceAccountListResponseNormalizer(),
            \Logres\Generated\Normalizer\ServiceAccountOAuthSecretsNormalizer::class => new \Logres\Generated\Normalizer\ServiceAccountOAuthSecretsNormalizer(),
            \Logres\Generated\Normalizer\ServiceAccountResponseNormalizer::class => new \Logres\Generated\Normalizer\ServiceAccountResponseNormalizer(),
            \Logres\Generated\Normalizer\ServiceAccountRoleListResponseNormalizer::class => new \Logres\Generated\Normalizer\ServiceAccountRoleListResponseNormalizer(),
            \Logres\Generated\Normalizer\ServiceAccountRolesAssignedResponseNormalizer::class => new \Logres\Generated\Normalizer\ServiceAccountRolesAssignedResponseNormalizer(),
            \Logres\Generated\Normalizer\ServiceAccountTokenResponseNormalizer::class => new \Logres\Generated\Normalizer\ServiceAccountTokenResponseNormalizer(),
            \Logres\Generated\Normalizer\ServiceAccountWebhookSecretsNormalizer::class => new \Logres\Generated\Normalizer\ServiceAccountWebhookSecretsNormalizer(),
            \Logres\Generated\Normalizer\SetApplicationAccessResponseNormalizer::class => new \Logres\Generated\Normalizer\SetApplicationAccessResponseNormalizer(),
            \Logres\Generated\Normalizer\SetChangeNormalizer::class => new \Logres\Generated\Normalizer\SetChangeNormalizer(),
            \Logres\Generated\Normalizer\SetClientOverrideRequestNormalizer::class => new \Logres\Generated\Normalizer\SetClientOverrideRequestNormalizer(),
            \Logres\Generated\Normalizer\SetDeveloperCredentialResponseNormalizer::class => new \Logres\Generated\Normalizer\SetDeveloperCredentialResponseNormalizer(),
            \Logres\Generated\Normalizer\SetFileNormalizer::class => new \Logres\Generated\Normalizer\SetFileNormalizer(),
            \Logres\Generated\Normalizer\SetIngestionConfigRequestNormalizer::class => new \Logres\Generated\Normalizer\SetIngestionConfigRequestNormalizer(),
            \Logres\Generated\Normalizer\SetMailLimitRequestNormalizer::class => new \Logres\Generated\Normalizer\SetMailLimitRequestNormalizer(),
            \Logres\Generated\Normalizer\SetMailSenderRequestNormalizer::class => new \Logres\Generated\Normalizer\SetMailSenderRequestNormalizer(),
            \Logres\Generated\Normalizer\SetPropertyRequestNormalizer::class => new \Logres\Generated\Normalizer\SetPropertyRequestNormalizer(),
            \Logres\Generated\Normalizer\SetQuotaRequestNormalizer::class => new \Logres\Generated\Normalizer\SetQuotaRequestNormalizer(),
            \Logres\Generated\Normalizer\SetRolloutRequestNormalizer::class => new \Logres\Generated\Normalizer\SetRolloutRequestNormalizer(),
            \Logres\Generated\Normalizer\SettingResponseNormalizer::class => new \Logres\Generated\Normalizer\SettingResponseNormalizer(),
            \Logres\Generated\Normalizer\SignatureVerificationNormalizer::class => new \Logres\Generated\Normalizer\SignatureVerificationNormalizer(),
            \Logres\Generated\Normalizer\SkippedJobResponseNormalizer::class => new \Logres\Generated\Normalizer\SkippedJobResponseNormalizer(),
            \Logres\Generated\Normalizer\SnapshotNormalizer::class => new \Logres\Generated\Normalizer\SnapshotNormalizer(),
            \Logres\Generated\Normalizer\SnapshotClientOverrideNormalizer::class => new \Logres\Generated\Normalizer\SnapshotClientOverrideNormalizer(),
            \Logres\Generated\Normalizer\SnapshotFlagStateNormalizer::class => new \Logres\Generated\Normalizer\SnapshotFlagStateNormalizer(),
            \Logres\Generated\Normalizer\SpecVersionResponseNormalizer::class => new \Logres\Generated\Normalizer\SpecVersionResponseNormalizer(),
            \Logres\Generated\Normalizer\StateValueNormalizer::class => new \Logres\Generated\Normalizer\StateValueNormalizer(),
            \Logres\Generated\Normalizer\StatementLineResponseNormalizer::class => new \Logres\Generated\Normalizer\StatementLineResponseNormalizer(),
            \Logres\Generated\Normalizer\StatementResponseNormalizer::class => new \Logres\Generated\Normalizer\StatementResponseNormalizer(),
            \Logres\Generated\Normalizer\StatementSummaryNormalizer::class => new \Logres\Generated\Normalizer\StatementSummaryNormalizer(),
            \Logres\Generated\Normalizer\StatementsResponseNormalizer::class => new \Logres\Generated\Normalizer\StatementsResponseNormalizer(),
            \Logres\Generated\Normalizer\StatusChangeRequestNormalizer::class => new \Logres\Generated\Normalizer\StatusChangeRequestNormalizer(),
            \Logres\Generated\Normalizer\StatusChangeResponseNormalizer::class => new \Logres\Generated\Normalizer\StatusChangeResponseNormalizer(),
            \Logres\Generated\Normalizer\SubscriptionListResponseNormalizer::class => new \Logres\Generated\Normalizer\SubscriptionListResponseNormalizer(),
            \Logres\Generated\Normalizer\SubscriptionResponseNormalizer::class => new \Logres\Generated\Normalizer\SubscriptionResponseNormalizer(),
            \Logres\Generated\Normalizer\SuccessResponseNormalizer::class => new \Logres\Generated\Normalizer\SuccessResponseNormalizer(),
            \Logres\Generated\Normalizer\SuspendClientRequestNormalizer::class => new \Logres\Generated\Normalizer\SuspendClientRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncConnectionInputRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncConnectionInputRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncConnectionsRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncConnectionsRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncDispatchPoolInputRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncDispatchPoolInputRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncDispatchPoolsRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncDispatchPoolsRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncDocInputRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncDocInputRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncDocsRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncDocsRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncEventTypeInputRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncEventTypeInputRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncEventTypesRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncEventTypesRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncFlagRequestItemNormalizer::class => new \Logres\Generated\Normalizer\SyncFlagRequestItemNormalizer(),
            \Logres\Generated\Normalizer\SyncFlagsRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncFlagsRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncFlagsResponseNormalizer::class => new \Logres\Generated\Normalizer\SyncFlagsResponseNormalizer(),
            \Logres\Generated\Normalizer\SyncMailTypeRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncMailTypeRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncMailTypesRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncMailTypesRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncMeterRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncMeterRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncMetersRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncMetersRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncOpenApiSpecResponseNormalizer::class => new \Logres\Generated\Normalizer\SyncOpenApiSpecResponseNormalizer(),
            \Logres\Generated\Normalizer\SyncOpenapiRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncOpenapiRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncPrincipalInputRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncPrincipalInputRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncPrincipalsRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncPrincipalsRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncProcessInputRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncProcessInputRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncProcessesByBodyRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncProcessesByBodyRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncProcessesRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncProcessesRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncPushKeyRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncPushKeyRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncPushKeysRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncPushKeysRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncPushRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncPushRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncPushRuleRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncPushRuleRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncResourceRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncResourceRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncResourcesRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncResourcesRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncResultResponseNormalizer::class => new \Logres\Generated\Normalizer\SyncResultResponseNormalizer(),
            \Logres\Generated\Normalizer\SyncRoleInputRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncRoleInputRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncRolesRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncRolesRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncScheduledJobInputRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncScheduledJobInputRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncScheduledJobsRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncScheduledJobsRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncScheduledJobsResultResponseNormalizer::class => new \Logres\Generated\Normalizer\SyncScheduledJobsResultResponseNormalizer(),
            \Logres\Generated\Normalizer\SyncSearchableKeysRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncSearchableKeysRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncSearchableKeysResponseNormalizer::class => new \Logres\Generated\Normalizer\SyncSearchableKeysResponseNormalizer(),
            \Logres\Generated\Normalizer\SyncSubscriptionEventTypeRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncSubscriptionEventTypeRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncSubscriptionInputRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncSubscriptionInputRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncSubscriptionsRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncSubscriptionsRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncUserInputNormalizer::class => new \Logres\Generated\Normalizer\SyncUserInputNormalizer(),
            \Logres\Generated\Normalizer\SyncUsersRequestNormalizer::class => new \Logres\Generated\Normalizer\SyncUsersRequestNormalizer(),
            \Logres\Generated\Normalizer\SyncUsersResponseNormalizer::class => new \Logres\Generated\Normalizer\SyncUsersResponseNormalizer(),
            \Logres\Generated\Normalizer\TargetNormalizer::class => new \Logres\Generated\Normalizer\TargetNormalizer(),
            \Logres\Generated\Normalizer\TestAnswerNormalizer::class => new \Logres\Generated\Normalizer\TestAnswerNormalizer(),
            \Logres\Generated\Normalizer\TestIngestionRequestNormalizer::class => new \Logres\Generated\Normalizer\TestIngestionRequestNormalizer(),
            \Logres\Generated\Normalizer\TokenAuthNormalizer::class => new \Logres\Generated\Normalizer\TokenAuthNormalizer(),
            \Logres\Generated\Normalizer\TraceAckNormalizer::class => new \Logres\Generated\Normalizer\TraceAckNormalizer(),
            \Logres\Generated\Normalizer\TraceBatchNormalizer::class => new \Logres\Generated\Normalizer\TraceBatchNormalizer(),
            \Logres\Generated\Normalizer\TraceContextResponseNormalizer::class => new \Logres\Generated\Normalizer\TraceContextResponseNormalizer(),
            \Logres\Generated\Normalizer\TraceContextsResponseNormalizer::class => new \Logres\Generated\Normalizer\TraceContextsResponseNormalizer(),
            \Logres\Generated\Normalizer\TraceLogResponseNormalizer::class => new \Logres\Generated\Normalizer\TraceLogResponseNormalizer(),
            \Logres\Generated\Normalizer\TraceRecordNormalizer::class => new \Logres\Generated\Normalizer\TraceRecordNormalizer(),
            \Logres\Generated\Normalizer\TraceRecordResponseNormalizer::class => new \Logres\Generated\Normalizer\TraceRecordResponseNormalizer(),
            \Logres\Generated\Normalizer\TraceStateNormalizer::class => new \Logres\Generated\Normalizer\TraceStateNormalizer(),
            \Logres\Generated\Normalizer\UpdateAnchorDomainRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateAnchorDomainRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateApplicationRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateApplicationRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateAuthConfigRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateAuthConfigRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateClientApplicationsRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateClientApplicationsRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateClientRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateClientRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateConnectionRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateConnectionRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateDispatchJobDescriptorRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateDispatchJobDescriptorRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateDispatchPoolRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateDispatchPoolRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateEventTypeRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateEventTypeRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateFieldWorkerRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateFieldWorkerRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateFlagRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateFlagRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateFunctionRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateFunctionRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateIdentityProviderRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateIdentityProviderRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateIngestionRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateIngestionRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateMappingRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateMappingRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateOAuthClientRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateOAuthClientRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdatePortalAppRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdatePortalAppRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdatePrincipalRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdatePrincipalRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateProcessRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateProcessRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateRoleRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateRoleRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateScheduledJobRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateScheduledJobRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateServiceAccountRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateServiceAccountRequestNormalizer(),
            \Logres\Generated\Normalizer\UpdateSubscriptionRequestNormalizer::class => new \Logres\Generated\Normalizer\UpdateSubscriptionRequestNormalizer(),
            \Logres\Generated\Normalizer\UsageBatchRequestNormalizer::class => new \Logres\Generated\Normalizer\UsageBatchRequestNormalizer(),
            \Logres\Generated\Normalizer\UsageBatchResponseNormalizer::class => new \Logres\Generated\Normalizer\UsageBatchResponseNormalizer(),
            \Logres\Generated\Normalizer\UsageItemNormalizer::class => new \Logres\Generated\Normalizer\UsageItemNormalizer(),
            \Logres\Generated\Normalizer\UsageResultNormalizer::class => new \Logres\Generated\Normalizer\UsageResultNormalizer(),
            \Logres\Generated\Normalizer\VerifySignatureRequestNormalizer::class => new \Logres\Generated\Normalizer\VerifySignatureRequestNormalizer(),
            \Logres\Generated\Normalizer\VerifySignatureResponseNormalizer::class => new \Logres\Generated\Normalizer\VerifySignatureResponseNormalizer(),
            \Logres\Generated\Normalizer\VersionNormalizer::class => new \Logres\Generated\Normalizer\VersionNormalizer(),
            \Logres\Generated\Normalizer\VersionReportNormalizer::class => new \Logres\Generated\Normalizer\VersionReportNormalizer(),
            \Logres\Generated\Normalizer\VersionResponseNormalizer::class => new \Logres\Generated\Normalizer\VersionResponseNormalizer(),
            \Logres\Generated\Normalizer\WebauthnAuthenticateCompleteResponseNormalizer::class => new \Logres\Generated\Normalizer\WebauthnAuthenticateCompleteResponseNormalizer(),
            \Logres\Generated\Normalizer\WebauthnCredentialSummaryNormalizer::class => new \Logres\Generated\Normalizer\WebauthnCredentialSummaryNormalizer(),
            \Logres\Generated\Normalizer\WebhookCredentialsDTONormalizer::class => new \Logres\Generated\Normalizer\WebhookCredentialsDTONormalizer(),
            \Logres\Generated\Normalizer\WindowResponseNormalizer::class => new \Logres\Generated\Normalizer\WindowResponseNormalizer(),
            \Logres\Generated\Normalizer\WiringResponseNormalizer::class => new \Logres\Generated\Normalizer\WiringResponseNormalizer(),
            \Logres\Generated\Normalizer\WriteInstanceLogRequestNormalizer::class => new \Logres\Generated\Normalizer\WriteInstanceLogRequestNormalizer(),
            \Logres\Generated\Runtime\Normalizer\ReferenceNormalizer::class => new \Logres\Generated\Runtime\Normalizer\ReferenceNormalizer(),
            default => throw new \InvalidArgumentException('Unknown normalizer class: ' . $normalizerClass),
        };
        if ($normalizer instanceof \Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface) {
            $normalizer->setNormalizer($this->normalizer);
        }
        if ($normalizer instanceof \Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface) {
            $normalizer->setDenormalizer($this->denormalizer);
        }
        $this->normalizersCache[$normalizerClass] = $normalizer;
        return $normalizer;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return array_combine(array_keys($this->normalizers), array_fill(0, count($this->normalizers), false));
    }
}