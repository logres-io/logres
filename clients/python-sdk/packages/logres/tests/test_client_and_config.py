from __future__ import annotations

import pytest
import respx
from conftest import BASE, token_body

import logres
from logres import ClientCredentials, Logres, Settings

EXPECTED_API = sorted(
    [
        "ApplyIngestionSetItem",
        "AuthError",
        "ClientCredentials",
        "ClientCredentialsTokenProvider",
        "ConfigProperty",
        "ConflictError",
        "CustomSource",
        "Logres",
        "LogresError",
        "LogresSync",
        "ForbiddenError",
        "Ingestion",
        "IngestionDefinition",
        "NetworkError",
        "NotFoundError",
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
        "metadata_to_wire",
        "AsyncDbApiOutboxDriver",
        "AsyncOutboxDriver",
        "AsyncOutboxManager",
        "CreateAuditLogDto",
        "CreateDispatchJobDto",
        "CreateEventDto",
        "DbApiOutboxDriver",
        "Delivery",
        "DeliveryParseError",
        "OutboxDriver",
        "OutboxManager",
        "SIGNING_SECRET_ENV_VAR",
        "WebhookSignatureError",
        "WebhookSignatureErrorCode",
        "check_delivery_signature",
        "parse_delivery",
        "verify_delivery_signature",
    ]
)


def test_public_api_exact() -> None:
    assert sorted(logres.__all__) == EXPECTED_API
    for name in logres.__all__:
        assert hasattr(logres, name)


def test_settings_from_env_default_prefix() -> None:
    env = {
        "LOGRES_BASE_URL": "https://p.example/",
        "LOGRES_CLIENT_ID": "id",
        "LOGRES_CLIENT_SECRET": "sec",
        "LOGRES_APP_CODE": "app",
    }
    s = Settings.from_env(environ=env)
    assert (s.base_url, s.client_id, s.client_secret, s.app_code) == (
        "https://p.example",
        "id",
        "sec",
        "app",
    )
    assert "sec" not in repr(s)


def test_settings_from_env_legacy_flowcatalyst_fallback() -> None:
    env = {
        "FLOWCATALYST_BASE_URL": "https://legacy.example/",
        "FLOWCATALYST_CLIENT_ID": "legacy-id",
        "FLOWCATALYST_CLIENT_SECRET": "legacy-sec",
        "FLOWCATALYST_APP_CODE": "legacy-app",
    }
    s = Settings.from_env(environ=env)
    assert (s.base_url, s.client_id, s.client_secret, s.app_code) == (
        "https://legacy.example",
        "legacy-id",
        "legacy-sec",
        "legacy-app",
    )


def test_settings_from_env_logres_overrides_flowcatalyst() -> None:
    env = {
        "LOGRES_BASE_URL": "https://new.example/",
        "LOGRES_CLIENT_ID": "new-id",
        "LOGRES_CLIENT_SECRET": "new-sec",
        "LOGRES_APP_CODE": "new-app",
        "FLOWCATALYST_BASE_URL": "https://old.example/",
        "FLOWCATALYST_CLIENT_ID": "old-id",
        "FLOWCATALYST_CLIENT_SECRET": "old-sec",
        "FLOWCATALYST_APP_CODE": "old-app",
    }
    s = Settings.from_env(environ=env)
    assert (s.base_url, s.client_id, s.client_secret, s.app_code) == (
        "https://new.example",
        "new-id",
        "new-sec",
        "new-app",
    )


def test_settings_agentplanner_names() -> None:
    env = {
        "CENTRAL_AGENT_FC_BASE_URL": "https://p.example",
        "CENTRAL_AGENT_FC_SERVICE_CLIENT_ID": "svc",
        "CENTRAL_AGENT_FC_SERVICE_CLIENT_SECRET": "svc-sec",
        "CENTRAL_AGENT_FC_CLIENT_ID": "login-client",  # must NOT be picked up
        "FLOWCATALYST_APP_CODE": "wrong-app",  # must NOT fall back for custom prefix
    }
    s = Settings.from_env(
        prefix="CENTRAL_AGENT_FC_",
        client_id_var="SERVICE_CLIENT_ID",
        client_secret_var="SERVICE_CLIENT_SECRET",
        environ=env,
    )
    assert s.client_id == "svc" and s.client_secret == "svc-sec" and s.app_code is None


def test_settings_missing_names_the_variable() -> None:
    with pytest.raises(KeyError, match="LOGRES_BASE_URL"):
        Settings.from_env(environ={})


@respx.mock
async def test_from_settings_and_tokens_property() -> None:
    respx.post(f"{BASE}/oauth/token").respond(200, json=token_body("abc"))
    s = Settings(base_url=BASE, client_id="i", client_secret="s")
    async with Logres.from_settings(s) as fc:
        assert await fc.tokens.get() == "abc"


async def test_requires_credentials_for_tokens() -> None:
    async with Logres(BASE) as fc:
        with pytest.raises(RuntimeError, match="credentials"):
            _ = fc.tokens


def test_credentials_repr_hides_secret() -> None:
    assert "topsecret" not in repr(ClientCredentials("id", "topsecret"))


async def test_closed_client_owned_http_closed() -> None:
    fc = Logres(BASE, credentials=ClientCredentials("i", "s"))
    await fc.aclose()
    await fc.aclose()  # idempotent
