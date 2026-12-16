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
        $normalizer = new $normalizerClass();
        $normalizer->setNormalizer($this->normalizer);
        $normalizer->setDenormalizer($this->denormalizer);
        $this->normalizersCache[$normalizerClass] = $normalizer;
        return $normalizer;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return array_combine(array_keys($this->normalizers), array_fill(0, count($this->normalizers), false));
    }
}