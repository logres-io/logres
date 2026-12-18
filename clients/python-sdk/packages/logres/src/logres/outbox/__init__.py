"""Transactional outbox writers.

Write events, dispatch jobs and audit entries to your own ``outbox_messages`` table inside your own
database transaction; the platform's outbox poller (Postgres or MySQL/MariaDB) sends each row's
payload to ``/api/events/batch``, ``/api/dispatch-jobs/batch`` or ``/api/audit-logs/batch``.
"""

from logres.outbox.drivers import (
    CREATE_PENDING_AGE_INDEX_POSTGRES,
    CREATE_TABLE_MYSQL,
    CREATE_TABLE_POSTGRES,
    DEFAULT_TABLE,
    AsyncDbApiOutboxDriver,
    DbApiOutboxDriver,
    Dialect,
    insert_statement,
)
from logres.outbox.dto import (
    CreateAuditLogDto,
    CreateDispatchJobDto,
    CreateEventDto,
    DispatchKind,
    DispatchMode,
)
from logres.outbox.manager import AsyncOutboxManager, OutboxManager
from logres.outbox.qualified_code import assert_qualified_code
from logres.outbox.tsid import generate as generate_tsid
from logres.outbox.types import (
    AsyncOutboxDriver,
    MessageType,
    OutboxDriver,
    OutboxMessage,
    OutboxStatus,
)

__all__ = [
    "CREATE_PENDING_AGE_INDEX_POSTGRES",
    "CREATE_TABLE_MYSQL",
    "CREATE_TABLE_POSTGRES",
    "DEFAULT_TABLE",
    "AsyncDbApiOutboxDriver",
    "AsyncOutboxDriver",
    "AsyncOutboxManager",
    "CreateAuditLogDto",
    "CreateDispatchJobDto",
    "CreateEventDto",
    "DbApiOutboxDriver",
    "Dialect",
    "DispatchKind",
    "DispatchMode",
    "MessageType",
    "OutboxDriver",
    "OutboxManager",
    "OutboxMessage",
    "OutboxStatus",
    "assert_qualified_code",
    "generate_tsid",
    "insert_statement",
]
