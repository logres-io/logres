<?php

declare(strict_types=1);

namespace Logres\Tests;

use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Logres\Auth\DefaultOidcUserHandler;
use Logres\Auth\DTOs\LogresUser;
use Logres\Auth\Http\Middleware\AuthenticateField;
use Logres\Auth\Http\Middleware\AuthenticateLogres;
use Logres\Auth\Http\Middleware\AuthenticateServiceTokenOrFallback;
use Logres\Auth\Http\Middleware\RequireAuth;
use Logres\Auth\Http\Middleware\RequireBearer;
use Logres\Auth\Http\Middleware\RequireSession;
use Logres\Auth\LogresAuthenticatable;
use Logres\Auth\LogresSessionGuard;
use Logres\Auth\LogresTokenGuard;
use Logres\Auth\Rbac\RbacBuilder;
use Logres\Client\LogresClient;
use Logres\Exceptions\LogresException;
use Logres\Exceptions\WebhookValidationException;
use Logres\Facades\Logres;
use Logres\Facades\LogresAuth;
use Logres\Flags\FeatureFlagsClient;
use Logres\Flags\LogresPennantDriver;
use Logres\Http\Middleware\ValidateWebhookSignature;
use Logres\LogresServiceProvider;
use Logres\Outbox\OutboxManager;
use Logres\Testing\InteractsWithLogres;
use Logres\Testing\LogresTestPrincipal;
use Logres\UseCase\UnitOfWork;
use Logres\Webhook\WebhookValidator;
use Orchestra\Testbench\TestCase;

/**
 * Verifies the 1-cycle backwards-compatibility bridge for the
 * `FlowCatalyst\*` -> `Logres\*` SDK rename.
 */
final class CompatBridgeTest extends TestCase
{
    use \FlowCatalyst\Testing\InteractsWithFlowCatalyst;

    protected function getPackageProviders($app): array
    {
        // Boot via the legacy service provider FQN to prove class_alias works
        // even when listed in an app's config/app.php or bootstrap/providers.php.
        return [\FlowCatalyst\FlowCatalystServiceProvider::class];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('app.key', 'base64:' . base64_encode(str_repeat('a', 32)));

        // Simulate an app that still has a published config/flowcatalyst.php.
        $app['config']->set('flowcatalyst', [
            'base_url' => 'https://legacy-config.example.test',
            'application_code' => 'legacy-app',
            'signing_secret' => 'boot-legacy-secret',
            'oidc' => [
                'enabled' => true,
                'client_id' => 'legacy-oidc-client',
            ],
        ]);
    }

    public function test_all_renamed_classes_resolve_to_logres_equivalents(): void
    {
        $renamed = [
            'FlowCatalyst\\FlowCatalystServiceProvider' => LogresServiceProvider::class,
            'FlowCatalyst\\Client\\FlowCatalystClient' => LogresClient::class,
            'FlowCatalyst\\Exceptions\\FlowCatalystException' => LogresException::class,
            'FlowCatalyst\\Facades\\FlowCatalyst' => Logres::class,
            'FlowCatalyst\\Facades\\FlowCatalystAuth' => LogresAuth::class,
            'FlowCatalyst\\Auth\\FlowCatalystTokenGuard' => LogresTokenGuard::class,
            'FlowCatalyst\\Auth\\FlowCatalystSessionGuard' => LogresSessionGuard::class,
            'FlowCatalyst\\Auth\\FlowCatalystAuthenticatable' => LogresAuthenticatable::class,
            'FlowCatalyst\\Auth\\DTOs\\FlowCatalystUser' => LogresUser::class,
            'FlowCatalyst\\Auth\\Http\\Middleware\\AuthenticateFc' => AuthenticateLogres::class,
            'FlowCatalyst\\Flags\\FlowCatalystPennantDriver' => LogresPennantDriver::class,
            'FlowCatalyst\\Testing\\InteractsWithFlowCatalyst' => InteractsWithLogres::class,
            'FlowCatalyst\\Testing\\FlowCatalystTestPrincipal' => LogresTestPrincipal::class,
        ];

        foreach ($renamed as $legacy => $current) {
            $exists = class_exists($legacy) || trait_exists($legacy);
            $this->assertTrue($exists, "Expected legacy symbol {$legacy} to exist");
            $this->assertSame(
                $current,
                (new \ReflectionClass($legacy))->getName(),
                "Expected {$legacy} to alias {$current}",
            );
        }
    }

    public function test_moved_neutral_classes_interfaces_traits_enums_and_generated_resolve(): void
    {
        // Neutral classes
        $this->assertTrue(class_exists(\FlowCatalyst\Flags\FeatureFlagsClient::class));
        $this->assertSame(FeatureFlagsClient::class, (new \ReflectionClass(\FlowCatalyst\Flags\FeatureFlagsClient::class))->getName());

        $this->assertTrue(class_exists(\FlowCatalyst\Outbox\OutboxManager::class));
        $this->assertSame(OutboxManager::class, (new \ReflectionClass(\FlowCatalyst\Outbox\OutboxManager::class))->getName());

        $this->assertTrue(class_exists(\FlowCatalyst\Attributes\AsEventType::class));
        $this->assertTrue(class_exists(\FlowCatalyst\Generated\Client::class));

        // Interfaces
        $this->assertTrue(interface_exists(\FlowCatalyst\UseCase\UnitOfWork::class));
        $this->assertSame(UnitOfWork::class, (new \ReflectionClass(\FlowCatalyst\UseCase\UnitOfWork::class))->getName());
        $this->assertTrue(interface_exists(\FlowCatalyst\Auth\Contracts\OidcUserHandler::class));
        $this->assertTrue(interface_exists(\FlowCatalyst\Auth\Contracts\PermissionResolver::class));

        // Traits
        $this->assertTrue(trait_exists(\FlowCatalyst\Client\Resources\Concerns\DeprecatedAdminAccess::class));

        // Enums
        $this->assertTrue(enum_exists(\FlowCatalyst\UseCase\UseCaseErrorType::class));
        $this->assertTrue(enum_exists(\FlowCatalyst\Enums\DispatchMode::class));
        $this->assertSame(
            \Logres\Enums\DispatchMode::IMMEDIATE,
            \FlowCatalyst\Enums\DispatchMode::IMMEDIATE,
        );

        // Non-existent legacy class cleanly returns false without error
        $this->assertFalse(class_exists('FlowCatalyst\\NoSuchNamespace\\DoesNotExist'));
    }

    public function test_exceptions_are_interchangeable_across_legacy_and_logres_catch_blocks(): void
    {
        $caughtAsLegacy = false;
        try {
            throw new WebhookValidationException('bad sig');
        } catch (\FlowCatalyst\Exceptions\FlowCatalystException $e) {
            $caughtAsLegacy = true;
            $this->assertInstanceOf(LogresException::class, $e);
        }
        $this->assertTrue($caughtAsLegacy);

        $legacyInstance = new \FlowCatalyst\Exceptions\FlowCatalystException('boom');
        $this->assertInstanceOf(LogresException::class, $legacyInstance);
    }

    public function test_container_resolves_legacy_and_logres_abstracts_to_same_singletons(): void
    {
        $this->assertSame(
            $this->app->make(LogresClient::class),
            $this->app->make(\FlowCatalyst\Client\FlowCatalystClient::class),
        );
        $this->assertSame(
            $this->app->make(FeatureFlagsClient::class),
            $this->app->make(\FlowCatalyst\Flags\FeatureFlagsClient::class),
        );
        $this->assertSame(
            $this->app->make(UnitOfWork::class),
            $this->app->make(\FlowCatalyst\UseCase\UnitOfWork::class),
        );
        $this->assertSame(
            $this->app->make(OutboxManager::class),
            $this->app->make(\FlowCatalyst\Outbox\OutboxManager::class),
        );
        $this->assertSame(
            $this->app->make(LogresClient::class),
            \FlowCatalyst\Facades\FlowCatalyst::getFacadeRoot(),
        );
    }

    public function test_legacy_rbac_catalogue_binding_is_honored_by_permission_resolver(): void
    {
        $catalogue = RbacBuilder::make()
            ->role('billing-admin')->grants(['billing:invoice:*'])
            ->build();

        $this->app->instance(\FlowCatalyst\Auth\Rbac\RbacCatalogue::class, $catalogue);

        $resolver = $this->app->make(\FlowCatalyst\Auth\Contracts\PermissionResolver::class);
        $this->assertSame(['billing:invoice:*'], $resolver->resolve(['billing-admin']));
    }

    public function test_legacy_and_primary_config_stay_synchronized_at_boot_and_runtime(): void
    {
        // Boot-time overlay from legacy flowcatalyst config
        $this->assertSame('https://legacy-config.example.test', config('logres.base_url'));
        $this->assertSame('https://legacy-config.example.test', config('flowcatalyst.base_url'));
        $this->assertSame('legacy-app', config('logres.application_code'));
        $this->assertSame('boot-legacy-secret', config('logres.signing_secret'));
        $this->assertTrue((bool) config('logres.oidc.enabled'));
        $this->assertSame('legacy-oidc-client', config('logres.oidc.client_id'));
        // Package defaults not specified in legacy config are preserved
        $this->assertSame(30, config('logres.http.timeout'));
        $this->assertSame(30, config('flowcatalyst.http.timeout'));

        // Runtime mutation via legacy key updates logres.*
        config(['flowcatalyst.signing_secret' => 'runtime-legacy-secret']);
        $this->assertSame('runtime-legacy-secret', config('logres.signing_secret'));

        // Runtime mutation via primary key updates flowcatalyst.*
        config(['logres.signing_secret' => 'runtime-logres-secret']);
        $this->assertSame('runtime-logres-secret', config('flowcatalyst.signing_secret'));

        // Standalone WebhookValidator::fromConfig picks up synchronized secret
        $ts = gmdate('Y-m-d\TH:i:s') . '.000Z';
        $body = '{"ok":true}';
        $sig = hash_hmac('sha256', $ts . $body, 'runtime-logres-secret');
        $this->assertTrue(WebhookValidator::fromConfig()->validate($body, $sig, $ts));
    }

    public function test_config_file_reads_logres_env_vars_with_flowcatalyst_fallback(): void
    {
        $prevLogres = getenv('LOGRES_BASE_URL');
        $prevFc = getenv('FLOWCATALYST_BASE_URL');

        try {
            // Only FLOWCATALYST_* set -> falls back
            putenv('LOGRES_BASE_URL');
            unset($_ENV['LOGRES_BASE_URL'], $_SERVER['LOGRES_BASE_URL']);
            putenv('FLOWCATALYST_BASE_URL=https://from-fc-env.test');
            $_ENV['FLOWCATALYST_BASE_URL'] = 'https://from-fc-env.test';

            $loaded = require __DIR__ . '/../config/logres.php';
            $this->assertSame('https://from-fc-env.test', $loaded['base_url']);

            // LOGRES_* set -> takes precedence over FLOWCATALYST_*
            putenv('LOGRES_BASE_URL=https://from-logres-env.test');
            $_ENV['LOGRES_BASE_URL'] = 'https://from-logres-env.test';

            $loaded = require __DIR__ . '/../config/logres.php';
            $this->assertSame('https://from-logres-env.test', $loaded['base_url']);
        } finally {
            if ($prevLogres === false) {
                putenv('LOGRES_BASE_URL');
                unset($_ENV['LOGRES_BASE_URL'], $_SERVER['LOGRES_BASE_URL']);
            } else {
                putenv("LOGRES_BASE_URL={$prevLogres}");
                $_ENV['LOGRES_BASE_URL'] = $prevLogres;
            }
            if ($prevFc === false) {
                putenv('FLOWCATALYST_BASE_URL');
                unset($_ENV['FLOWCATALYST_BASE_URL'], $_SERVER['FLOWCATALYST_BASE_URL']);
            } else {
                putenv("FLOWCATALYST_BASE_URL={$prevFc}");
                $_ENV['FLOWCATALYST_BASE_URL'] = $prevFc;
            }
        }
    }

    public function test_primary_and_legacy_guards_and_acting_as_helpers_work(): void
    {
        foreach (['logres-session', 'logres-token', 'fc-session', 'fc-token'] as $guard) {
            $this->assertNotNull(config("auth.guards.{$guard}"), "Guard {$guard} should be registered");
            $this->assertNotNull(Auth::guard($guard));
        }

        // Legacy InteractsWithFlowCatalyst::actingAsFlowCatalyst + LogresAuthenticatable::fcUser/logresUser
        $principal = \FlowCatalyst\Testing\FlowCatalystTestPrincipal::make(
            roles: ['ops'],
            permissions: ['orders:order:view'],
        );
        $this->assertInstanceOf(\FlowCatalyst\Auth\FlowCatalystAuthenticatable::class, $principal);
        $this->assertInstanceOf(LogresAuthenticatable::class, $principal);
        $this->assertInstanceOf(\FlowCatalyst\Auth\DTOs\FlowCatalystUser::class, $principal->fcUser());
        $this->assertSame($principal->fcUser(), $principal->logresUser());

        $this->actingAsFlowCatalyst($principal);
        $this->assertSame($principal, Auth::guard('fc-session')->user());
        $this->assertTrue(Gate::forUser($principal)->allows('orders:order:view'));

        $this->actingAsLogres($principal);
        $this->assertSame($principal, Auth::guard('logres-session')->user());
    }

    public function test_primary_and_legacy_middleware_aliases_work_end_to_end(): void
    {
        $aliases = $this->app['router']->getMiddleware();

        $expected = [
            'logres.auth' => AuthenticateLogres::class,
            'logres.session' => RequireSession::class,
            'logres.bearer' => RequireBearer::class,
            'logres.any' => RequireAuth::class,
            'logres.field' => AuthenticateField::class,
            'logres.or-passport' => AuthenticateServiceTokenOrFallback::class,
            'logres.webhook' => ValidateWebhookSignature::class,
            'logres-signature' => ValidateWebhookSignature::class,
            'fc.auth' => AuthenticateLogres::class,
            'fc.session' => RequireSession::class,
            'fc.bearer' => RequireBearer::class,
            'fc.any' => RequireAuth::class,
            'fc.field' => AuthenticateField::class,
            'fc.or-passport' => AuthenticateServiceTokenOrFallback::class,
            'flowcatalyst.webhook' => ValidateWebhookSignature::class,
            'fc-signature' => ValidateWebhookSignature::class,
        ];

        foreach ($expected as $alias => $class) {
            $this->assertSame($class, $aliases[$alias] ?? null, "Middleware alias '{$alias}' mismatch");
        }

        // Test fc.auth + fc.session middleware on a live route
        Route::middleware(['web', 'fc.auth', 'fc.session'])->get('/compat-session', function (Request $request) {
            return response()->json([
                'fc_sub' => $request->attributes->get('fc.principal')?->sub,
                'logres_sub' => $request->attributes->get('logres.principal')?->sub,
                'facade_sub' => \FlowCatalyst\Facades\FlowCatalystAuth::user()?->sub,
            ]);
        });

        $this->withSession([
            DefaultOidcUserHandler::SESSION_KEY => [
                'sub' => 'prn_compat_1',
                'email' => 'compat@example.test',
                'name' => 'Compat User',
                'claims' => ['roles' => ['ops']],
                'access_token' => 'tok_compat',
                'refresh_token' => null,
                'access_token_claims' => ['exp' => time() + 3600],
            ],
        ])
            ->get('/compat-session')
            ->assertOk()
            ->assertExactJson([
                'fc_sub' => 'prn_compat_1',
                'logres_sub' => 'prn_compat_1',
                'facade_sub' => 'prn_compat_1',
            ]);

        // Test flowcatalyst.webhook and logres.webhook middleware with valid + invalid signatures
        Route::middleware(['flowcatalyst.webhook'])->post('/compat-webhook-legacy', fn () => response()->json(['ok' => true]));
        Route::middleware(['logres.webhook'])->post('/compat-webhook-logres', fn () => response()->json(['ok' => true]));

        $body = '{"event":"order.created"}';
        $ts = gmdate('Y-m-d\TH:i:s') . '.000Z';
        $sig = hash_hmac('sha256', $ts . $body, 'boot-legacy-secret');

        $this->call('POST', '/compat-webhook-legacy', [], [], [], [
            'HTTP_X_FLOWCATALYST_SIGNATURE' => $sig,
            'HTTP_X_FLOWCATALYST_TIMESTAMP' => $ts,
            'CONTENT_TYPE' => 'application/json',
        ], $body)->assertOk();

        $this->call('POST', '/compat-webhook-logres', [], [], [], [
            'HTTP_X_LOGRES_SIGNATURE' => $sig,
            'HTTP_X_LOGRES_TIMESTAMP' => $ts,
            'CONTENT_TYPE' => 'application/json',
        ], $body)->assertOk();

        $this->call('POST', '/compat-webhook-legacy', [], [], [], [
            'HTTP_X_FLOWCATALYST_SIGNATURE' => 'deadbeef',
            'HTTP_X_FLOWCATALYST_TIMESTAMP' => $ts,
            'CONTENT_TYPE' => 'application/json',
        ], $body)->assertStatus(401);
    }

    public function test_primary_and_legacy_artisan_commands_are_registered_and_runnable(): void
    {
        $commands = $this->app->make(ConsoleKernel::class)->all();

        $expected = [
            'logres:sync' => 'flowcatalyst:sync',
            'logres:scan' => 'flowcatalyst:scan',
            'logres:session-table' => 'flowcatalyst:session-table',
            'logres:verify-signature' => 'flowcatalyst:verify-signature',
        ];

        foreach ($expected as $primary => $legacy) {
            $this->assertArrayHasKey($primary, $commands, "Primary command {$primary} missing");
            $this->assertContains($legacy, $commands[$primary]->getAliases(), "Legacy alias {$legacy} missing on {$primary}");
        }

        // Run BOTH primary and legacy command names end-to-end
        $tmp = tempnam(sys_get_temp_dir(), 'logres-compat-sig-');
        $body = '{"compat":true}';
        file_put_contents($tmp, $body);
        $ts = gmdate('Y-m-d\TH:i:s') . '.000Z';
        $sig = hash_hmac('sha256', $ts . $body, 'boot-legacy-secret');

        try {
            $this->artisan('logres:verify-signature', [
                '--timestamp' => $ts,
                '--signature' => $sig,
                '--body-file' => $tmp,
            ])->assertExitCode(0)->expectsOutputToContain('MATCH');

            $this->artisan('flowcatalyst:verify-signature', [
                '--timestamp' => $ts,
                '--signature' => $sig,
                '--body-file' => $tmp,
            ])->assertExitCode(0)->expectsOutputToContain('MATCH');
        } finally {
            @unlink($tmp);
        }
    }
}
