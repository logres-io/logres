<?php

declare(strict_types=1);

namespace FlowCatalyst\Tests\Feature\Auth;

use FlowCatalyst\Auth\Http\Middleware\RequireAuth;
use FlowCatalyst\Auth\Http\Middleware\RequireSession;
use FlowCatalyst\FlowCatalystServiceProvider;
use FlowCatalyst\Tests\Support\MockIssuer;
use Illuminate\Support\Facades\Route;
use Orchestra\Testbench\TestCase;

final class LoginHintTest extends TestCase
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
    }

    private function queueLogin(string $code, string $email = 'Alice@Example.com'): void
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
                'email' => $email,
                'name' => 'Alice',
                'nonce' => 'nonce-1',
            ]),
            'refresh_token' => 'rt_' . $code,
            'token_type' => 'Bearer',
            'expires_in' => 3600,
        ]);
    }

    public function test_callback_sets_login_hint_cookie_and_honours_url_intended(): void
    {
        $this->queueLogin('code-hint-1');

        $response = $this->withSession([
            'flowcatalyst_oidc_state' => 'state-1',
            'flowcatalyst_oidc_verifier' => 'verifier-1',
            'flowcatalyst_oidc_nonce' => 'nonce-1',
            'url.intended' => 'http://localhost/employees/42?tab=leave',
        ])->get('/flowcatalyst/callback?code=code-hint-1&state=state-1');

        $response->assertRedirect('/employees/42?tab=leave');
        $response->assertCookie('fc_login_hint', 'alice@example.com');
    }

    public function test_login_sends_login_hint_from_cookie_without_prompt(): void
    {
        $response = $this->withCookie('fc_login_hint', 'alice@example.com')
            ->get('/flowcatalyst/login?returnTo=' . rawurlencode('/employees/42?tab=leave'));

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        parse_str((string) parse_url($location, PHP_URL_QUERY), $params);

        $this->assertSame('alice@example.com', $params['login_hint'] ?? null);
        $this->assertArrayNotHasKey('prompt', $params);
    }

    public function test_explicit_select_account_prompt_omits_stored_login_hint(): void
    {
        $response = $this->withCookie('fc_login_hint', 'alice@example.com')
            ->get('/flowcatalyst/login?prompt=select_account');

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        parse_str((string) parse_url($location, PHP_URL_QUERY), $params);

        $this->assertSame('select_account', $params['prompt'] ?? null);
        $this->assertArrayNotHasKey('login_hint', $params);
    }

    public function test_logout_forgets_login_hint_cookie(): void
    {
        $response = $this->post('/flowcatalyst/logout');
        $response->assertRedirect();
        $response->assertCookieExpired('fc_login_hint');
    }

    public function test_portal_mode_omits_login_hint(): void
    {
        config(['flowcatalyst.oidc.portal' => true]);

        $response = $this->withCookie('fc_login_hint', 'alice@example.com')
            ->get('/flowcatalyst/login?login_hint=alice@example.com');

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        parse_str((string) parse_url($location, PHP_URL_QUERY), $params);

        $this->assertArrayNotHasKey('login_hint', $params);
    }

    public function test_require_session_and_require_auth_preserve_relative_return_to(): void
    {
        Route::middleware(['web', RequireSession::class])->get('/orders/99', fn () => 'ok');
        Route::middleware(['web', RequireAuth::class])->get('/reports/weekly', fn () => 'ok');

        $r1 = $this->get('/orders/99?tab=lines');
        $r1->assertRedirect('/flowcatalyst/login?returnTo=' . rawurlencode('/orders/99?tab=lines'));

        $r2 = $this->withHeaders(['Accept' => 'text/html'])->get('/reports/weekly?q=acme');
        $r2->assertRedirect('/flowcatalyst/login?returnTo=' . rawurlencode('/reports/weekly?q=acme'));
    }
}
