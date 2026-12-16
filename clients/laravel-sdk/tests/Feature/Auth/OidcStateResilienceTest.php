<?php

declare(strict_types=1);

namespace FlowCatalyst\Tests\Feature\Auth;

use FlowCatalyst\Auth\Contracts\OidcUserHandler;
use FlowCatalyst\Auth\DefaultOidcUserHandler;
use FlowCatalyst\Auth\DTOs\FlowCatalystUser;
use FlowCatalyst\Auth\Http\Controllers\OidcAuthController;
use FlowCatalyst\Exceptions\AuthenticationException;
use FlowCatalyst\FlowCatalystServiceProvider;
use FlowCatalyst\Tests\Support\MockIssuer;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Orchestra\Testbench\TestCase;

/**
 * Covers multi-domain canonical host redirect, per-attempt capped state map
 * with TTL, non-destructive mismatch handling, machine-readable error codes,
 * and privacy-safe diagnostic logging on OIDC state mismatches.
 */
final class OidcStateResilienceTest extends TestCase
{
    private const CLIENT_ID = 'test-client';

    private MockIssuer $issuer;

    protected function setUp(): void
    {
        $this->issuer = new MockIssuer();
        parent::setUp();
    }

    protected function tearDown(): void
    {
        URL::forceRootUrl(null);
        $this->issuer->stop();
        parent::tearDown();
    }

    protected function getPackageProviders($app): array
    {
        return [FlowCatalystServiceProvider::class];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('app.key', 'base64:' . base64_encode(str_repeat('a', 32)));
        $app['config']->set('session.driver', 'array');
        $app['config']->set('flowcatalyst.base_url', $this->issuer->baseUrl);
        $app['config']->set('flowcatalyst.oidc.enabled', true);
        $app['config']->set('flowcatalyst.oidc.client_id', self::CLIENT_ID);
        $app['config']->set('flowcatalyst.oidc.error_redirect', '/auth/unauthorized');
    }

    private function queueLogin(string $code, string $nonce): void
    {
        $now = time();
        $this->issuer->queueAuthCode($code, [
            'access_token' => $this->issuer->sign([
                'sub' => 'usr_1',
                'iss' => $this->issuer->issuer,
                'aud' => 'flowcatalyst',
                'exp' => $now + 3600,
                'iat' => $now,
                'token_use' => 'identity',
            ]),
            'id_token' => $this->issuer->sign([
                'sub' => 'usr_1',
                'iss' => $this->issuer->issuer,
                'aud' => self::CLIENT_ID,
                'exp' => $now + 300,
                'nbf' => $now - 5,
                'iat' => $now,
                'email' => 'jane@example.com',
                'name' => 'Jane Doe',
                'nonce' => $nonce,
            ]),
            'refresh_token' => 'rt_' . $code,
            'token_type' => 'Bearer',
            'expires_in' => 3600,
        ]);
    }

    /** @return array{state: string, nonce: string} */
    private function startLogin(string $query = ''): array
    {
        $response = $this->get('/flowcatalyst/login' . ($query !== '' ? '?' . $query : ''));
        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        parse_str((string) parse_url($location, PHP_URL_QUERY), $params);
        $this->assertNotEmpty($params['state'] ?? null);
        $this->assertNotEmpty($params['nonce'] ?? null);

        return ['state' => (string) $params['state'], 'nonce' => (string) $params['nonce']];
    }

    /** Ask 1: login on a secondary host bounces to the callback host before creating state. */
    public function test_login_on_secondary_host_redirects_to_callback_host_preserving_params(): void
    {
        URL::forceRootUrl('https://tenant.inhanceapps.com');

        $response = $this->get(
            'https://tenant.inhancesc.com/flowcatalyst/login?' . http_build_query([
                'returnTo' => '/orders/42?tab=items',
                'prompt' => 'select_account',
                'provider' => 'entra',
                'client' => 'value',
                'login_hint' => 'jane@example.com',
            ]),
        );

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        $this->assertSame('https', parse_url($location, PHP_URL_SCHEME));
        $this->assertSame('tenant.inhanceapps.com', parse_url($location, PHP_URL_HOST));
        $this->assertSame('/flowcatalyst/login', parse_url($location, PHP_URL_PATH));

        parse_str((string) parse_url($location, PHP_URL_QUERY), $params);
        $this->assertSame('/orders/42?tab=items', $params['returnTo'] ?? null);
        $this->assertSame('select_account', $params['prompt'] ?? null);
        $this->assertSame('entra', $params['provider'] ?? null);
        $this->assertSame('value', $params['client'] ?? null);
        $this->assertSame('jane@example.com', $params['login_hint'] ?? null);

        // No state should have been written to the secondary host's session.
        $this->assertNull(session(OidcAuthController::PENDING_STATES_SESSION_KEY));
    }

    /** Ask 1: url.intended on the secondary host is preserved as relative returnTo when bouncing. */
    public function test_login_on_secondary_host_forwards_intended_url_as_return_to(): void
    {
        URL::forceRootUrl('https://tenant.inhanceapps.com');

        $response = $this->withSession([
            'url.intended' => 'https://tenant.inhancesc.com/shipments/7?view=map',
        ])->get('https://tenant.inhancesc.com/flowcatalyst/login');

        $location = (string) $response->headers->get('Location');
        $this->assertSame('tenant.inhanceapps.com', parse_url($location, PHP_URL_HOST));
        parse_str((string) parse_url($location, PHP_URL_QUERY), $params);
        $this->assertSame('/shipments/7?view=map', $params['returnTo'] ?? null);
    }

    /** Ask 1: once on the callback host, login proceeds directly to the authorization endpoint. */
    public function test_login_on_callback_host_proceeds_to_authorize(): void
    {
        URL::forceRootUrl('https://tenant.inhanceapps.com');

        $response = $this->get('https://tenant.inhanceapps.com/flowcatalyst/login?returnTo=/orders');
        $location = (string) $response->headers->get('Location');
        $this->assertStringStartsWith($this->issuer->baseUrl . '/oauth/authorize?', $location);
        $this->assertNotEmpty(session(OidcAuthController::PENDING_STATES_SESSION_KEY));
    }

    /** Ask 2: concurrent login attempts in the same session do not overwrite each other. */
    public function test_concurrent_login_attempts_both_succeed(): void
    {
        $attempt1 = $this->startLogin('returnTo=' . rawurlencode('/tab-one'));
        $attempt2 = $this->startLogin('returnTo=' . rawurlencode('/tab-two'));

        $pending = session(OidcAuthController::PENDING_STATES_SESSION_KEY);
        $this->assertCount(2, $pending);

        // Complete attempt 1 first even though attempt 2 started later.
        $this->queueLogin('code-tab-1', $attempt1['nonce']);
        $r1 = $this->get('/flowcatalyst/callback?code=code-tab-1&state=' . rawurlencode($attempt1['state']));
        $r1->assertRedirect('/tab-one');

        // Attempt 2 must still be present and succeed.
        $this->queueLogin('code-tab-2', $attempt2['nonce']);
        $r2 = $this->get('/flowcatalyst/callback?code=code-tab-2&state=' . rawurlencode($attempt2['state']));
        $r2->assertRedirect('/tab-two');

        $this->assertNull(session(OidcAuthController::PENDING_STATES_SESSION_KEY));
    }

    /** Ask 2: pending state map is capped to keep session size bounded. */
    public function test_pending_states_map_is_capped(): void
    {
        $states = [];
        for ($i = 0; $i < 12; $i++) {
            $states[] = $this->startLogin('returnTo=' . rawurlencode("/p{$i}"))['state'];
        }

        $pending = session(OidcAuthController::PENDING_STATES_SESSION_KEY);
        $this->assertCount(10, $pending);
        $this->assertArrayNotHasKey($states[0], $pending);
        $this->assertArrayNotHasKey($states[1], $pending);
        $this->assertArrayHasKey($states[11], $pending);
    }

    /** Ask 2 + 4: an expired pending state returns session_expired without killing live siblings. */
    public function test_expired_state_returns_session_expired_and_preserves_live_sibling(): void
    {
        $live = $this->startLogin('returnTo=/live');
        $pending = session(OidcAuthController::PENDING_STATES_SESSION_KEY);
        $pending['expired-state'] = [
            'verifier' => 'v-old',
            'nonce' => 'n-old',
            'return_to' => '/old',
            'created_at' => time() - 3600,
        ];
        session()->put(OidcAuthController::PENDING_STATES_SESSION_KEY, $pending);

        $r = $this->get('/flowcatalyst/callback?code=c-old&state=expired-state');
        $r->assertRedirect('/auth/unauthorized');
        $r->assertSessionHas(OidcAuthController::ERROR_CODE_SESSION_KEY, OidcAuthController::ERROR_SESSION_EXPIRED);
        $r->assertSessionHas('error');

        // Live attempt still succeeds.
        $this->queueLogin('code-live', $live['nonce']);
        $r2 = $this->get('/flowcatalyst/callback?code=code-live&state=' . rawurlencode($live['state']));
        $r2->assertRedirect('/live');
    }

    /** Ask 3 + 4 + 5: mismatch does not consume live state, sends state_mismatch, and logs host/auth without raw state. */
    public function test_state_mismatch_preserves_live_state_and_logs_safe_diagnostics(): void
    {
        $live = $this->startLogin('returnTo=/keep-me');

        // Mark session as already authenticated to verify session_authenticated=true logging.
        session()->put(DefaultOidcUserHandler::SESSION_KEY, ['sub' => 'usr_existing', 'email' => 'existing@example.com']);

        $captured = null;
        Log::shouldReceive('warning')
            ->once()
            ->withArgs(function (string $message, array $context) use (&$captured): bool {
                $captured = ['message' => $message, 'context' => $context];
                return $message === 'OIDC state mismatch';
            });

        $foreignState = 'SECRET_FOREIGN_STATE_VALUE_12345';
        $bad = $this->get('/flowcatalyst/callback?code=c-bad&state=' . $foreignState);
        $bad->assertRedirect('/auth/unauthorized');
        $bad->assertSessionHas(OidcAuthController::ERROR_CODE_SESSION_KEY, OidcAuthController::ERROR_STATE_MISMATCH);
        $bad->assertSessionHas('error');

        // Diagnostic fields present, no raw state values leaked.
        $this->assertNotNull($captured);
        $ctx = $captured['context'];
        $this->assertSame('localhost', $ctx['request_host']);
        $this->assertSame('localhost', $ctx['redirect_uri_host']);
        $this->assertTrue($ctx['session_authenticated']);
        $this->assertSame(1, $ctx['pending_state_count']);
        $this->assertTrue($ctx['state_received']);
        $this->assertArrayNotHasKey('expected', $ctx);
        $this->assertArrayNotHasKey('received', $ctx);
        $serialized = json_encode($captured);
        $this->assertStringNotContainsString($live['state'], (string) $serialized);
        $this->assertStringNotContainsString($foreignState, (string) $serialized);

        // Live attempt was NOT consumed by the mismatch and completes cleanly.
        $this->queueLogin('code-keep', $live['nonce']);
        $ok = $this->get('/flowcatalyst/callback?code=code-keep&state=' . rawurlencode($live['state']));
        $ok->assertRedirect('/keep-me');
    }

    /** Ask 4: IdP error query param maps to provider_error. */
    public function test_provider_error_sets_provider_error_code(): void
    {
        $r = $this->get('/flowcatalyst/callback?error=access_denied&error_description=User+cancelled');
        $r->assertRedirect('/auth/unauthorized');
        $r->assertSessionHas(OidcAuthController::ERROR_CODE_SESSION_KEY, OidcAuthController::ERROR_PROVIDER_ERROR);
        $r->assertSessionHas('error', 'User cancelled');
    }

    /** Ask 4: user handler refusing an authenticated account maps to refused (distinct from provider_error). */
    public function test_user_handler_refusal_sets_refused_error_code(): void
    {
        $this->app->bind(OidcUserHandler::class, fn () => new class implements OidcUserHandler {
            public function handleAuthenticatedUser(FlowCatalystUser $user): mixed
            {
                throw new AuthenticationException('No account in this tenant');
            }

            public function handleLogout(): void
            {
            }

            public function getPostLoginRedirect(): string
            {
                return '/dashboard';
            }

            public function getPostLogoutRedirect(): string
            {
                return '/';
            }
        });

        $attempt = $this->startLogin();
        $this->queueLogin('code-refused', $attempt['nonce']);

        $r = $this->get('/flowcatalyst/callback?code=code-refused&state=' . rawurlencode($attempt['state']));
        $r->assertRedirect('/auth/unauthorized');
        $r->assertSessionHas(OidcAuthController::ERROR_CODE_SESSION_KEY, OidcAuthController::ERROR_REFUSED);
        $r->assertSessionHas('error', 'No account in this tenant');
    }
}
