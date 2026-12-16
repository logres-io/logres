"""Logres platform SDK. ``__all__`` is the public contract."""

from logres.auth.tokens import ClientCredentials, ClientCredentialsTokenProvider
from logres.client import Logres, LogresSync
from logres.config import Settings
from logres.errors import (
    AuthError,
    ConflictError,
    ForbiddenError,
    LogresError,
    NetworkError,
    NotFoundError,
    OutcomeUnknownError,
    PartialError,
    RateLimitedError,
    RequestTimeoutError,
    ServerError,
    ValidationError,
)
from logres.metadata import metadata_to_wire
from logres.models.ingestion import (
    ApplyIngestionSetItem,
    CustomSource,
    Ingestion,
    IngestionDefinition,
    Target,
)
from logres.models.platform_config import ConfigProperty, SecretResponse
from logres.models.sync import SyncResult, SyncRole
from logres.outbox import (
    AsyncDbApiOutboxDriver,
    AsyncOutboxDriver,
    AsyncOutboxManager,
    CreateAuditLogDto,
    CreateDispatchJobDto,
    CreateEventDto,
    DbApiOutboxDriver,
    OutboxDriver,
    OutboxManager,
)
from logres.retry import RetryPolicy, Timeouts
from logres.webhook import (
    SIGNING_SECRET_ENV_VAR,
    Delivery,
    DeliveryParseError,
    WebhookSignatureError,
    WebhookSignatureErrorCode,
    check_delivery_signature,
    parse_delivery,
    verify_delivery_signature,
)

__all__ = [
    "SIGNING_SECRET_ENV_VAR",
    "ApplyIngestionSetItem",
    "AsyncDbApiOutboxDriver",
    "AsyncOutboxDriver",
    "AsyncOutboxManager",
    "AuthError",
    "ClientCredentials",
    "ClientCredentialsTokenProvider",
    "ConfigProperty",
    "ConflictError",
    "CreateAuditLogDto",
    "CreateDispatchJobDto",
    "CreateEventDto",
    "CustomSource",
    "DbApiOutboxDriver",
    "Delivery",
    "DeliveryParseError",
    "ForbiddenError",
    "Ingestion",
    "IngestionDefinition",
    "Logres",
    "LogresError",
    "LogresSync",
    "NetworkError",
    "NotFoundError",
    "OutboxDriver",
    "OutboxManager",
    "OutcomeUnknownError",
    "PartialError",
    "RateLimitedError",
    "RequestTimeoutError",
    "RetryPolicy",
    "SecretResponse",
    "ServerError",
    "Settings",
    "SyncResult",
    "SyncRole",
    "Target",
    "Timeouts",
    "ValidationError",
    "WebhookSignatureError",
    "WebhookSignatureErrorCode",
    "check_delivery_signature",
    "metadata_to_wire",
    "parse_delivery",
    "verify_delivery_signature",
]
