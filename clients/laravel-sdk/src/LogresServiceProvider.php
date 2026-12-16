<?php

declare(strict_types=1);

namespace Logres;

use Logres\Auth\Contracts\OidcUserHandler;
use Logres\Auth\DatabaseOidcUserHandler;
use Logres\Auth\DefaultOidcUserHandler;
use Logres\Auth\Http\Middleware\AuthenticateLogres;
use Logres\Auth\Http\Middleware\RequireAuth;
use Logres\Auth\Http\Middleware\RequireBearer;
use Logres\Auth\Http\Middleware\RequireSession;
use Logres\Auth\Rbac\RbacCatalogue;
use Logres\Auth\Support\AccessTokenValidator;
use Logres\Auth\Support\JwksCache;
use Logres\Client\Auth\OidcTokenManager;
use Logres\Client\Auth\TokenProviderInterface;
use Logres\Client\LogresClient;
use Logres\Console\Commands\ScanDefinitionsCommand;
use Logres\Console\Commands\SessionTableCommand;
use Logres\Console\Commands\SyncDefinitionsCommand;
use Logres\Console\Commands\VerifySignatureCommand;
use Logres\Definition\DefinitionRepository;
use Logres\Definition\DefinitionScanner;
use Logres\Sync\DefinitionSynchronizer;
use Logres\Outbox\Contracts\OutboxDriver;
use Logres\Outbox\Drivers\DatabaseDriver;
use Logres\Outbox\Drivers\MongoDriver;
use Logres\Outbox\OutboxManager;
use Logres\ScheduledJobs\CacheLockProvider;
use Logres\ScheduledJobs\ScheduledJobRunner;
use Logres\UseCase\OutboxUnitOfWork;
use Logres\UseCase\UnitOfWork;
use Illuminate\Config\Repository as ConfigRepository;
use Illuminate\Contracts\Foundation\CachesConfiguration;
use Illuminate\Support\ServiceProvider;

class LogresServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeAndSyncConfig();

        $this->registerTokenManager();
        $this->registerClient();
        $this->registerScheduledJobRunner();
        $this->registerOutbox();
        $this->registerUnitOfWork();
        $this->registerOidcUserAuth();
        $this->registerBearerValidator();
        $this->registerDefinitions();
        $this->registerLegacyContainerAliases();
    }

    /**
     * Merge `config/logres.php` into `'logres'` while keeping `'logres'` and
     * legacy `'flowcatalyst'` config trees bidirectionally synchronized.
     *
     * Precedence: package defaults < legacy `config/flowcatalyst.php` < `config/logres.php`.
     * When backed by Laravel's standard Config Repository, `'flowcatalyst'` is
     * linked by reference to `'logres'` so runtime `config(['flowcatalyst.x' => ...])`
     * and `config(['logres.x' => ...])` mutations stay in sync in both directions.
     */
    protected function mergeAndSyncConfig(): void
    {
        $config = $this->app['config'];

        $legacy = $config->get('flowcatalyst', []);
        $primary = $config->get('logres', []);

        if ($this->app instanceof CachesConfiguration && $this->app->configurationIsCached()) {
            $merged = self::mergeConfigRecursive(
                is_array($legacy) ? $legacy : [],
                is_array($primary) ? $primary : [],
            );
        } else {
            /** @var array<string, mixed> $defaults */
            $defaults = require __DIR__ . '/../config/logres.php';
            $merged = self::mergeConfigRecursive($defaults, is_array($legacy) ? $legacy : []);
            $merged = self::mergeConfigRecursive($merged, is_array($primary) ? $primary : []);
        }

        if ($config instanceof ConfigRepository) {
            (\Closure::bind(
                function () use ($merged): void {
                    $this->items['logres'] = $merged;
                    $this->items['flowcatalyst'] = &$this->items['logres'];
                },
                $config,
                ConfigRepository::class,
            ))();
        } else {
            $config->set('logres', $merged);
            $config->set('flowcatalyst', $merged);
        }
    }

    /**
     * Recursively merge associative config arrays while letting list arrays
     * (e.g. `logout_methods`, `paths`, `rules`) replace cleanly.
     *
     * @param array<string, mixed> $base
     * @param array<string, mixed> $override
     * @return array<string, mixed>
     */
    private static function mergeConfigRecursive(array $base, array $override): array
    {
        foreach ($override as $key => $value) {
            if (
                isset($base[$key])
                && is_array($base[$key])
                && is_array($value)
                && $base[$key] !== []
                && !array_is_list($base[$key])
                && !array_is_list($value)
            ) {
                $base[$key] = self::mergeConfigRecursive($base[$key], $value);
            } else {
                $base[$key] = $value;
            }
        }

        return $base;
    }

    /**
     * Alias all legacy `FlowCatalyst\*` service container abstracts to their
     * `Logres\*` bindings so apps type-hinting or resolving old FQNs receive
     * the exact same configured singletons.
     */
    protected function registerLegacyContainerAliases(): void
    {
        $map = [
            'FlowCatalyst\\Client\\Auth\\OidcTokenManager' => OidcTokenManager::class,
            'FlowCatalyst\\Client\\Auth\\TokenProviderInterface' => TokenProviderInterface::class,
            'FlowCatalyst\\Client\\FlowCatalystClient' => LogresClient::class,
            'FlowCatalyst\\Flags\\FeatureFlagsClient' => \Logres\Flags\FeatureFlagsClient::class,
            'FlowCatalyst\\ScheduledJobs\\ScheduledJobRunner' => ScheduledJobRunner::class,
            'FlowCatalyst\\Outbox\\Contracts\\OutboxDriver' => OutboxDriver::class,
            'FlowCatalyst\\Outbox\\OutboxManager' => OutboxManager::class,
            'FlowCatalyst\\UseCase\\OutboxUnitOfWork' => OutboxUnitOfWork::class,
            'FlowCatalyst\\UseCase\\UnitOfWork' => UnitOfWork::class,
            'FlowCatalyst\\Auth\\Contracts\\OidcUserHandler' => OidcUserHandler::class,
            'FlowCatalyst\\Auth\\Support\\JwksCache' => JwksCache::class,
            'FlowCatalyst\\Auth\\Field\\FieldTokenVerifier' => \Logres\Auth\Field\FieldTokenVerifier::class,
            'FlowCatalyst\\Auth\\Support\\AccessTokenValidator' => AccessTokenValidator::class,
            'FlowCatalyst\\Auth\\Support\\IdTokenValidator' => \Logres\Auth\Support\IdTokenValidator::class,
            'FlowCatalyst\\Auth\\Support\\TokenRefresher' => \Logres\Auth\Support\TokenRefresher::class,
            'FlowCatalyst\\Auth\\Support\\RevocationChecker' => \Logres\Auth\Support\RevocationChecker::class,
            'FlowCatalyst\\Auth\\Support\\SessionFreshnessGuard' => \Logres\Auth\Support\SessionFreshnessGuard::class,
            'FlowCatalyst\\Auth\\Http\\Middleware\\AuthenticateFc' => AuthenticateLogres::class,
            'FlowCatalyst\\Auth\\Support\\ApiMePermissionResolver' => \Logres\Auth\Support\ApiMePermissionResolver::class,
            'FlowCatalyst\\Auth\\Contracts\\PermissionResolver' => \Logres\Auth\Contracts\PermissionResolver::class,
            'FlowCatalyst\\Auth\\FlowCatalystTokenGuard' => \Logres\Auth\LogresTokenGuard::class,
            'FlowCatalyst\\Auth\\FlowCatalystSessionGuard' => \Logres\Auth\LogresSessionGuard::class,
            'FlowCatalyst\\Definition\\DefinitionScanner' => DefinitionScanner::class,
            'FlowCatalyst\\Definition\\DefinitionRepository' => DefinitionRepository::class,
            'FlowCatalyst\\Sync\\DefinitionSynchronizer' => DefinitionSynchronizer::class,
        ];

        foreach ($map as $legacy => $current) {
            if (!$this->app->bound($legacy)) {
                $this->app->alias($current, $legacy);
            }
            $ensureAlias = static function () use ($legacy): void {
                // PHP does not invoke spl_autoload during constructor parameter
                // type-hint checks or catch blocks; trigger compat.php eagerly so
                // class_alias($current, $legacy) exists before DI injects $current.
                class_exists($legacy, true) || interface_exists($legacy, false);
            };
            $ensureAlias();
            $this->app->beforeResolving($legacy, $ensureAlias);
            $this->app->resolving($current, $ensureAlias);
        }

        // Also eagerly alias core exceptions and DTOs so catch blocks and typed
        // method parameters referencing FlowCatalyst\* match Logres\* instances
        // even before any FlowCatalyst\* symbol is directly instantiated.
        foreach ([
            'FlowCatalyst\\Auth\\DTOs\\FlowCatalystUser',
            'FlowCatalyst\\Auth\\Rbac\\RbacBuilder',
            'FlowCatalyst\\Auth\\Rbac\\RbacCatalogue',
            'FlowCatalyst\\Exceptions\\FlowCatalystException',
            'FlowCatalyst\\Exceptions\\AuthenticationException',
            'FlowCatalyst\\Exceptions\\DeliveryParseException',
            'FlowCatalyst\\Exceptions\\OutboxException',
            'FlowCatalyst\\Exceptions\\OutcomeUnknownException',
            'FlowCatalyst\\Exceptions\\PushException',
            'FlowCatalyst\\Exceptions\\ValidationException',
            'FlowCatalyst\\Exceptions\\WebhookValidationException',
            'FlowCatalyst\\Flags\\EvalContext',
            'FlowCatalyst\\Flags\\EvalResult',
            'FlowCatalyst\\Outbox\\DTOs\\CreateAuditLogDto',
            'FlowCatalyst\\Outbox\\DTOs\\CreateEventDto',
            'FlowCatalyst\\Outbox\\DTOs\\CreateDispatchJobDto',
            'FlowCatalyst\\Outbox\\DTOs\\CreatePushDto',
            'FlowCatalyst\\UseCase\\ExecutionContext',
            'FlowCatalyst\\UseCase\\Result',
        ] as $legacyType) {
            class_exists($legacyType, true) || interface_exists($legacyType, false);
        }
    }

    /**
     * Resolve an optional app-supplied binding registered under either its new
     * `Logres\*` abstract or its legacy `FlowCatalyst\*` abstract.
     *
     * @internal
     */
    public static function resolveOptional($app, string $primary, string $legacy): ?object
    {
        if ($app->bound($primary) && !$app->isAlias($primary)) {
            return $app->make($primary);
        }
        if ($app->bound($legacy) && !$app->isAlias($legacy)) {
            return $app->make($legacy);
        }
        if ($app->bound($primary)) {
            return $app->make($primary);
        }
        return null;
    }

    /**
     * Resolve LogresClient while honoring test doubles bound directly under the
     * legacy `FlowCatalyst\Client\FlowCatalystClient` abstract via `$app->instance(...)`.
     *
     * @internal
     */
    protected static function resolveClient($app): LogresClient
    {
        $legacy = 'FlowCatalyst\\Client\\FlowCatalystClient';
        if ($app->bound($legacy) && !$app->isAlias($legacy)) {
            /** @var LogresClient */
            return $app->make($legacy);
        }

        return $app->make(LogresClient::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->mergeAndSyncConfig();
        $this->publishConfig();
        $this->publishMigrations();
        $this->registerMiddleware();
        $this->registerTokenGuard();
        $this->registerOidcRoutes();
        $this->registerScheduledJobRoute();
        $this->registerGuestRedirect();
        $this->registerCommands();
    }

    /**
     * Register the stateless `fc-token` auth guard and route Gate checks for
     * FlowCatalyst token identities through their RBAC permissions.
     *
     * Usage:
     *   - FlowCatalyst-only:        ->middleware('auth:fc-token')
     *   - FlowCatalyst OR Passport: ->middleware('auth:fc-token,api')
     *   - in front of Passport's
     *     client-credentials chain:  ->middleware('fc.or-passport')
     */
    protected function registerTokenGuard(): void
    {
        // Expose the primary Logres guards + legacy fc-* guards by name without
        // the app having to edit config/auth.php.
        config(['auth.guards.logres-token' => ['driver' => 'logres-token']]);
        config(['auth.guards.logres-session' => ['driver' => 'logres-session']]);
        config(['auth.guards.fc-token' => ['driver' => 'fc-token']]);
        config(['auth.guards.fc-session' => ['driver' => 'fc-session']]);

        // Field-worker identities (PIN sign-in on an enrolled device).
        if (config('auth.guards.field') === null) {
            config(['auth.guards.field' => ['driver' => 'field']]);
        }
        \Illuminate\Support\Facades\Auth::extend('field', function ($app) {
            return new \Logres\Auth\Field\FieldGuard(
                verifier: $app->make(\Logres\Auth\Field\FieldTokenVerifier::class),
                requestResolver: static fn () => $app['request'],
                appBaseUrl: is_array($v = $app['config']['logres']['field']['app_base_url'] ?? '') ? $v : (string) $v,
                // Looked up per request, so a binding made in the application's provider is seen.
                clientCheck: static fn () => LogresServiceProvider::resolveOptional(
                    $app,
                    \Logres\Auth\Contracts\FieldClientCheck::class,
                    'FlowCatalyst\\Auth\\Contracts\\FieldClientCheck',
                ),
            );
        });

        // Bearer/API identities (user + client_credentials tokens).
        $tokenResolver = function ($request) {
            return $this->app->make(\Logres\Auth\LogresTokenGuard::class)->resolve($request);
        };
        \Illuminate\Support\Facades\Auth::viaRequest('logres-token', $tokenResolver);
        \Illuminate\Support\Facades\Auth::viaRequest('fc-token', $tokenResolver);

        // Browser/session identities (OIDC login) — stateless: no users row,
        // no Spatie. Use `auth:logres-session` (or legacy `auth:fc-session`) or
        // set it as the default guard.
        $sessionResolver = function ($request) {
            return $this->app->make(\Logres\Auth\LogresSessionGuard::class)->resolve($request);
        };
        \Illuminate\Support\Facades\Auth::viaRequest('logres-session', $sessionResolver);
        \Illuminate\Support\Facades\Auth::viaRequest('fc-session', $sessionResolver);

        // $user->can(...) / @can / policies → checkPermissionTo (Logres
        // wildcard RBAC). Scoped to our identity so it never interferes with
        // Eloquent/Spatie users resolved by other guards.
        \Illuminate\Support\Facades\Gate::before(function ($user, $ability) {
            if ($user instanceof \Logres\Auth\LogresAuthenticatable) {
                return $user->checkPermissionTo($ability) ? true : null;
            }
            return null;
        });
    }

    /**
     * Register the OIDC token manager.
     */
    protected function registerTokenManager(): void
    {
        $this->app->singleton(OidcTokenManager::class, function ($app) {
            $config = $app['config']['logres'];

            return new OidcTokenManager(
                baseUrl: $config['base_url'] ?? '',
                clientId: $config['client_id'] ?? '',
                clientSecret: $config['client_secret'] ?? '',
                tokenUrl: $config['token_url'] ?? null,
                cache: $app['cache']->driver($config['token_cache']['driver'] ?? null),
                cacheKey: $config['token_cache']['key'] ?? 'flowcatalyst_access_token'
            );
        });

        // Bind the interface to the config-built singleton explicitly. Binding
        // to the class *string* (bind(..., OidcTokenManager::class)) relies on
        // the container cascading to the singleton above; if that cascade isn't
        // in effect it autowires OidcTokenManager instead, which can't supply
        // the scalar credentials and yields a token manager with empty creds.
        // Resolving through make() guarantees the config-driven instance.
        $this->app->singleton(TokenProviderInterface::class, fn ($app) => $app->make(OidcTokenManager::class));
    }

    /**
     * Register the FlowCatalyst client.
     */
    protected function registerClient(): void
    {
        $this->app->singleton(LogresClient::class, function ($app) {
            $config = $app['config']['logres'];

            return new LogresClient(
                tokenProvider: $app->make(OidcTokenManager::class),
                baseUrl: $config['base_url'],
                timeout: $config['http']['timeout'] ?? 30,
                retryAttempts: $config['http']['retry_attempts'] ?? 3,
                retryDelay: $config['http']['retry_delay'] ?? 100
            );
        });

        $this->app->singletonIf(\Logres\Flags\FeatureFlagsClient::class, function ($app) {
            $config = $app['config']['logres'] ?? [];
            $cacheStore = $config['flags']['cache_store'] ?? null;
            $cache = $cacheStore !== null
                ? $app->make('cache')->store($cacheStore)
                : $app->make('cache.store');

            return new \Logres\Flags\FeatureFlagsClient(
                client: self::resolveClient($app),
                appCode: (string) ($config['application_code'] ?? ''),
                cache: $cache,
                ttlSeconds: (int) ($config['flags']['ttl_seconds'] ?? 30),
            );
        });
    }

    /**
     * Register a pre-configured ScheduledJobRunner. Zero-config overlap
     * protection: the lock provider is the app's default cache store (atomic
     * cache locks — safe across replicas that share the backend), and lock
     * enforcement follows each job definition's `concurrent` attribute as
     * echoed in the firing envelope. singletonIf so an app that constructs
     * its own runner (custom lock backend, TTLs, error hook) wins.
     */
    protected function registerScheduledJobRunner(): void
    {
        $this->app->singletonIf(ScheduledJobRunner::class, function ($app) {
            $runner = new ScheduledJobRunner(
                self::resolveClient($app)->scheduledJobs(),
                ['lockProvider' => new CacheLockProvider($app->make('cache.store'))],
            );

            // Zero-HTTP handler wiring: scanned #[AsScheduledJob] classes with
            // a handle() method (HandlesScheduledJob) are registered
            // automatically, keyed by their declared code — the same code the
            // firing envelope carries. Apps that call $runner->handler()
            // themselves keep full control (manual registrations win; disable
            // wholesale via flowcatalyst.scheduled_jobs.auto_handlers). A scan
            // failure must not break firings for manually-registered codes.
            $auto = $app['config']['logres']['scheduled_jobs']['auto_handlers'] ?? true;
            if ($auto) {
                try {
                    ScheduledJobRunner::registerScannedHandlers(
                        $runner,
                        $app->make(DefinitionRepository::class)->scheduledJobs(),
                        static fn (string $class): object => $app->make($class),
                    );
                } catch (\Throwable $e) {
                    report($e);
                }
            }
            return $runner;
        });
    }

    /**
     * The absolute URL the platform POSTs scheduled-job firings to. Explicit
     * config wins; otherwise APP_URL + the runner's conventional path. Null
     * only when neither is configured (the sync then omits targetUrl, as
     * before).
     */
    protected function scheduledJobProcessUrl($app): ?string
    {
        $explicit = $app['config']['logres']['scheduled_jobs']['process_url'] ?? null;
        if (is_string($explicit) && $explicit !== '') {
            return $explicit;
        }
        $base = $app['config']['app.url'] ?? null;
        if (!is_string($base) || $base === '') {
            return null;
        }
        return rtrim($base, '/') . ScheduledJobRunner::DEFAULT_PROCESS_PATH;
    }

    /**
     * The base URL a subscription's path-style target is resolved against.
     * Explicit config wins; otherwise APP_URL. Null when neither is set — the
     * sync then rejects any subscription whose target is a path.
     */
    protected function subscriptionTargetBaseUrl($app): ?string
    {
        $explicit = $app['config']['logres']['subscriptions']['target_base_url'] ?? null;
        if (is_string($explicit) && $explicit !== '') {
            return $explicit;
        }
        $base = $app['config']['app.url'] ?? null;
        return is_string($base) && $base !== '' ? $base : null;
    }

    /**
     * Mount the conventional scheduled-job process endpoint, wired to the
     * container's ScheduledJobRunner — apps only register handlers. Disable
     * via `flowcatalyst.scheduled_jobs.register_route` to mount your own
     * route (e.g. under extra middleware), in which case set `process_url`
     * (or per-job targetUrl) to match.
     *
     * Guarded by the fc-signature validator, FAIL-CLOSED: the platform signs
     * every firing with the application service account's signing secret, and
     * an app without `flowcatalyst.signing_secret` (FLOWCATALYST_SIGNING_SECRET)
     * rejects all deliveries with a descriptive 401 that lands in the
     * platform's delivery_error — the missing pairing is diagnosable, never
     * silent. The signature is computed over the RAW request body, so this
     * route must stay out of any body-mutating middleware groups.
     */
    protected function registerScheduledJobRoute(): void
    {
        $enabled = $this->app['config']['logres']['scheduled_jobs']['register_route'] ?? true;
        if (!$enabled) {
            return;
        }
        // Controller class, not a closure: `php artisan route:cache` cannot
        // serialize closure routes (a provider-registered closure fatals the
        // cache with infinite recursion on its captured scope).
        \Illuminate\Support\Facades\Route::post(
            ScheduledJobRunner::DEFAULT_PROCESS_PATH,
            \Logres\Http\Controllers\ScheduledJobProcessController::class,
        )->middleware(\Logres\Http\Middleware\ValidateWebhookSignature::class)
            ->name('flowcatalyst.scheduled-jobs.process');
    }

    /**
     * Register the outbox manager.
     */
    protected function registerOutbox(): void
    {
        // Register the driver based on configuration
        $this->app->singleton(OutboxDriver::class, function ($app) {
            $config = $app['config']['logres']['outbox'];
            $driver = $config['driver'] ?? 'database';

            return match ($driver) {
                'mongodb' => new MongoDriver(
                    connection: $config['connection'],
                    collection: $config['table'] ?? 'outbox_messages'
                ),
                default => new DatabaseDriver(
                    connection: $config['connection'],
                    table: $config['table'] ?? 'outbox_messages',
                    strictTransactions: (bool) ($config['strict_transactions'] ?? false),
                    warnOutsideTransaction: (bool) ($config['warn_outside_transaction'] ?? true),
                ),
            };
        });

        $this->app->singleton(OutboxManager::class, function ($app) {
            $config = $app['config']['logres']['outbox'];

            return new OutboxManager(
                driver: $app->make(OutboxDriver::class),
                // The FlowCatalyst client that owns these outbox rows. Defaults
                // to the configured service-account client id; override with
                // FLOWCATALYST_OUTBOX_CLIENT_ID.
                clientId: (string) ($config['client_id']
                    ?? $app['config']['logres']['client_id']
                    ?? ''),
                // The default client (by code) of a PUSH row whose push names none.
                clientCode: $config['client_code'] ?? null,
            );
        });
    }

    /**
     * Register the UnitOfWork binding.
     *
     * Binds the `UnitOfWork` contract to `OutboxUnitOfWork`, wired to the
     * already-registered `OutboxManager`. Consumers type-hint `UnitOfWork`
     * in their use case constructors and Laravel injects the outbox-backed
     * implementation. Audit log emission is toggled by
     * `flowcatalyst.outbox.audit_enabled`.
     */
    protected function registerUnitOfWork(): void
    {
        $this->app->singleton(OutboxUnitOfWork::class, function ($app) {
            $config = $app['config']['logres']['outbox'] ?? [];
            return new OutboxUnitOfWork(
                outboxManager: $app->make(OutboxManager::class),
                auditEnabled:  (bool) ($config['audit_enabled'] ?? false),
                fallbackPrincipalId: $config['fallback_principal_id'] ?? 'system',
                // Same connection the outbox DatabaseDriver uses, so the owned
                // transaction (Runner -> transaction()) covers the event insert.
                connection: $config['connection'] ?? null,
                // Application + client linkage for emitted events / audit logs.
                applicationCode: $app['config']['logres']['application_code'] ?? null,
                clientCode: $config['client_code'] ?? null,
            );
        });

        // Type-hint the contract to get the outbox-backed implementation.
        $this->app->bind(UnitOfWork::class, OutboxUnitOfWork::class);
    }

    /**
     * Publish the configuration file.
     */
    protected function publishConfig(): void
    {
        $this->publishes([
            __DIR__ . '/../config/logres.php' => config_path('logres.php'),
        ], 'logres-config');

        $this->publishes([
            __DIR__ . '/../config/logres.php' => config_path('logres.php'),
        ], 'flowcatalyst-config');
    }

    /**
     * Publish the OPT-IN database migrations — currently just the outbox table
     * (apps using the database outbox driver). Publish-only; the SDK never
     * auto-runs it.
     *
     * NB: the `sessions.user_id` widening is NOT a publishable migration — it's
     * the `logres:session-table` command (idempotent, with --rollback).
     */
    protected function publishMigrations(): void
    {
        $this->publishes([
            __DIR__ . '/../database/migrations/' => database_path('migrations'),
        ], 'logres-migrations');

        $this->publishes([
            __DIR__ . '/../database/migrations/' => database_path('migrations'),
        ], 'flowcatalyst-migrations');
    }

    /**
     * Register the webhook and authentication middleware aliases.
     */
    protected function registerMiddleware(): void
    {
        $router = $this->app['router'];

        // Primary Logres middleware aliases
        $router->aliasMiddleware(
            'logres.webhook',
            \Logres\Http\Middleware\ValidateWebhookSignature::class,
        );
        $router->aliasMiddleware(
            'logres-signature',
            \Logres\Http\Middleware\ValidateWebhookSignature::class,
        );
        $router->aliasMiddleware('logres.auth', AuthenticateLogres::class);
        $router->aliasMiddleware('logres.session', RequireSession::class);
        $router->aliasMiddleware('logres.bearer', RequireBearer::class);
        $router->aliasMiddleware('logres.any', RequireAuth::class);
        $router->aliasMiddleware('logres.field', \Logres\Auth\Http\Middleware\AuthenticateField::class);
        $router->aliasMiddleware(
            'logres.or-passport',
            \Logres\Auth\Http\Middleware\AuthenticateServiceTokenOrFallback::class,
        );

        // Legacy FlowCatalyst middleware aliases (1-cycle backwards compatibility)
        $router->aliasMiddleware(
            'flowcatalyst.webhook',
            \Logres\Http\Middleware\ValidateWebhookSignature::class,
        );
        $router->aliasMiddleware(
            'fc-signature',
            \Logres\Http\Middleware\ValidateWebhookSignature::class,
        );
        $router->aliasMiddleware('fc.auth', AuthenticateLogres::class);
        $router->aliasMiddleware('fc.session', RequireSession::class);
        $router->aliasMiddleware('fc.bearer', RequireBearer::class);
        $router->aliasMiddleware('fc.any', RequireAuth::class);
        $router->aliasMiddleware('fc.field', \Logres\Auth\Http\Middleware\AuthenticateField::class);
        $router->aliasMiddleware(
            'fc.or-passport',
            \Logres\Auth\Http\Middleware\AuthenticateServiceTokenOrFallback::class,
        );
    }

    /**
     * Register the Bearer-token validator + (optional) RBAC catalogue.
     *
     * Apps register their own RBAC catalogue by binding {@see RbacCatalogue}
     * in their `AppServiceProvider`:
     *
     *   $this->app->instance(RbacCatalogue::class, RbacBuilder::make()
     *       ->role('billing-admin')->grants(['invoice:*'])
     *       ->build());
     */
    protected function registerBearerValidator(): void
    {
        $this->app->singleton(JwksCache::class, function ($app) {
            $config = $app['config']['logres'];
            $ttl = (int) ($config['oidc']['jwks_ttl_seconds'] ?? 300);
            return new JwksCache(
                http: new \GuzzleHttp\Client(['timeout' => 10]),
                cache: $app['cache']->driver($config['oidc']['jwks_cache_driver'] ?? null),
                ttlSeconds: $ttl,
            );
        });

        $this->app->singleton(\Logres\Auth\Field\FieldTokenVerifier::class, function ($app) {
            $config = $app['config']['logres'];
            $field = $config['field'] ?? [];
            return new \Logres\Auth\Field\FieldTokenVerifier(
                jwks: $app->make(JwksCache::class),
                baseUrl: $config['base_url'],
                appCode: (string) ($field['app_code'] ?? ''),
                clockSkewSeconds: (int) ($field['clock_skew_seconds'] ?? 60),
                proofMaxAgeSeconds: (int) ($field['proof_max_age_seconds'] ?? 300),
            );
        });

        $this->app->singleton(AccessTokenValidator::class, function ($app) {
            $config = $app['config']['logres'];
            return new AccessTokenValidator(
                jwks: $app->make(JwksCache::class),
                baseUrl: $config['base_url'],
                expectedAudience: $config['oidc']['expected_audience'] ?? null,
                acceptIdTokenShapedTokens: (bool) ($config['oidc']['accept_id_token_as_bearer'] ?? false),
            );
        });

        // Verifies OIDC id_tokens (login + refresh) — separate from
        // AccessTokenValidator because `aud` is mandatory here (the SDK's own
        // OIDC client_id), never the opt-in `expected_audience`.
        $this->app->singleton(\Logres\Auth\Support\IdTokenValidator::class, function ($app) {
            $config = $app['config']['logres'];
            return new \Logres\Auth\Support\IdTokenValidator(
                jwks: $app->make(JwksCache::class),
                baseUrl: $config['base_url'],
                clientId: (string) ($config['oidc']['client_id'] ?? ''),
            );
        });

        $this->app->singleton(\Logres\Auth\Support\TokenRefresher::class, function ($app) {
            return new \Logres\Auth\Support\TokenRefresher(
                userHandler: $app->make(\Logres\Auth\Contracts\OidcUserHandler::class),
                idTokenValidator: $app->make(\Logres\Auth\Support\IdTokenValidator::class),
            );
        });

        $this->app->singleton(\Logres\Auth\Support\RevocationChecker::class, function ($app) {
            $config = $app['config']['logres'];
            return new \Logres\Auth\Support\RevocationChecker(
                http: new \GuzzleHttp\Client(['timeout' => 10]),
                cache: $app['cache']->driver($config['oidc']['revocation_cache_driver'] ?? null),
                baseUrl: $config['base_url'],
                ttlSeconds: (int) ($config['oidc']['revocation_cache_ttl_seconds'] ?? 60),
            );
        });

        $this->app->singleton(\Logres\Auth\Support\SessionFreshnessGuard::class, function ($app) {
            return new \Logres\Auth\Support\SessionFreshnessGuard(
                refresher: $app->make(\Logres\Auth\Support\TokenRefresher::class),
                revocationChecker: $app->make(\Logres\Auth\Support\RevocationChecker::class),
            );
        });

        $this->app->singleton(AuthenticateLogres::class, function ($app) {
            return new AuthenticateLogres(
                validator: $app->make(AccessTokenValidator::class),
                rbac: self::resolveOptional($app, RbacCatalogue::class, 'FlowCatalyst\\Auth\\Rbac\\RbacCatalogue'),
                freshness: $app->make(\Logres\Auth\Support\SessionFreshnessGuard::class),
            );
        });

        $this->app->singleton(\Logres\Auth\Support\ApiMePermissionResolver::class, function ($app) {
            $config = $app['config']['logres'];
            return new \Logres\Auth\Support\ApiMePermissionResolver(
                http: new \GuzzleHttp\Client(['timeout' => 10]),
                cache: $app['cache']->driver($config['oidc']['me_cache_driver'] ?? null),
                baseUrl: $config['base_url'],
                ttlSeconds: (int) ($config['oidc']['me_cache_ttl_seconds'] ?? 60),
            );
        });

        // Default PermissionResolver — apps can bind their own
        // (Logres\Auth\Contracts\PermissionResolver) to override. With a
        // local RbacCatalogue bound we use it (offline); otherwise the
        // TokenScopePermissionResolver (reads the token's `scope` claim,
        // stateless). `oidc.permission_resolver = 'api_me'` opts into the
        // server-backed /api/me resolver instead.
        $this->app->bindIf(\Logres\Auth\Contracts\PermissionResolver::class, function ($app) {
            if (
                $app->bound('FlowCatalyst\\Auth\\Contracts\\PermissionResolver')
                && !$app->isAlias('FlowCatalyst\\Auth\\Contracts\\PermissionResolver')
            ) {
                return $app->make('FlowCatalyst\\Auth\\Contracts\\PermissionResolver');
            }

            // A locally-bound RBAC catalogue (offline) always wins.
            $catalogue = self::resolveOptional($app, RbacCatalogue::class, 'FlowCatalyst\\Auth\\Rbac\\RbacCatalogue');
            if ($catalogue instanceof RbacCatalogue) {
                return new \Logres\Auth\Rbac\CataloguePermissionResolver($catalogue);
            }

            // Default: read permissions straight off the token's `scope` claim
            // (stateless, no HTTP/DB). 'api_me' opts into server-side /api/me
            // resolution (one cached HTTP call, fresher on permission changes).
            return match (config('logres.oidc.permission_resolver', 'token')) {
                'api_me' => $app->make(\Logres\Auth\Support\ApiMePermissionResolver::class),
                default => $app->make(\Logres\Auth\Support\TokenScopePermissionResolver::class),
            };
        });

        $this->app->singleton(\Logres\Auth\LogresTokenGuard::class, function ($app) {
            return new \Logres\Auth\LogresTokenGuard(
                validator: $app->make(AccessTokenValidator::class),
                permissions: $app->make(\Logres\Auth\Contracts\PermissionResolver::class),
            );
        });

        // Session counterpart of the token guard — rebuilds the stateless
        // LogresAuthenticatable from the OIDC session principal.
        $this->app->singleton(\Logres\Auth\LogresSessionGuard::class, function ($app) {
            return new \Logres\Auth\LogresSessionGuard(
                permissions: $app->make(\Logres\Auth\Contracts\PermissionResolver::class),
                freshness: $app->make(\Logres\Auth\Support\SessionFreshnessGuard::class),
            );
        });
    }

    /**
     * Register the OIDC user authentication handler.
     *
     * The default is selected by `flowcatalyst.oidc.handler`:
     *   - 'database' (default) — {@see DatabaseOidcUserHandler}: upserts a local
     *     user and logs them into the native Laravel guard so stock `auth`
     *     middleware works out of the box;
     *   - 'session' — {@see DefaultOidcUserHandler}: session principal only.
     *
     * Bound with `if (!bound)` so an app that binds its own OidcUserHandler in
     * its service provider (e.g. for tenant checks) always wins.
     */
    protected function registerOidcUserAuth(): void
    {
        // Only bind if not already bound (allows app to override). Resolve the
        // handler class LAZILY (at make() time) so it reads the final config,
        // not whatever was set at registration time.
        if (!$this->app->bound(OidcUserHandler::class)) {
            $this->app->singleton(OidcUserHandler::class, function ($app) {
                if (
                    $app->bound('FlowCatalyst\\Auth\\Contracts\\OidcUserHandler')
                    && !$app->isAlias('FlowCatalyst\\Auth\\Contracts\\OidcUserHandler')
                ) {
                    return $app->make('FlowCatalyst\\Auth\\Contracts\\OidcUserHandler');
                }

                // Default follows the native-login bridge: 'database' (upsert +
                // native login) when the bridge is on, else 'session'
                // (principal-only). An explicit `oidc.handler` pins it.
                $default = config('logres.oidc.native_login', false) ? 'database' : 'session';
                $mode = config('logres.oidc.handler') ?: $default;

                return $app->make($mode === 'session'
                    ? DefaultOidcUserHandler::class
                    : DatabaseOidcUserHandler::class);
            });
        }
    }

    /**
     * Make the stock `auth` middleware redirect guests into the FlowCatalyst
     * OIDC flow, so a fresh app needs no `login` route or custom redirect.
     *
     * Safe by construction — it cannot disturb an app that has its own auth:
     *  - opt out entirely via `oidc.auto_guest_redirect = false`;
     *  - never overrides a redirect callback another provider already set;
     *  - defers to the app's own `login` route when one exists (won't hijack a
     *    local login page — evaluated lazily, after routes are loaded);
     *  - an app whose custom Authenticate middleware overrides redirectTo()
     *    bypasses this callback completely.
     */
    protected function registerGuestRedirect(): void
    {
        if (!config('logres.oidc.enabled', false)) {
            return;
        }
        // Bridge-only: never touch a host app's guest redirect unless it opted
        // into the native-login bridge. Existing apps with their own auth keep
        // their own redirect behaviour.
        if (!config('logres.oidc.native_login', false)) {
            return;
        }
        if (!config('logres.oidc.auto_guest_redirect', true)) {
            return;
        }

        // NB: on Laravel 11+ the framework installs its own default guest
        // redirect (`fn () => route('login')`) when the HTTP kernel resolves —
        // which happens BEFORE service providers boot (Application::handleRequest
        // resolves the kernel, then Kernel::handle() boots providers). So this
        // boot-time call runs AFTER the framework default and overrides it. We
        // deliberately do NOT guard on "is a callback already set" — that would
        // always see the framework default and bail, leaving a `route('login')`
        // that 500s on an app with no `login` route.
        //
        // App-safety instead lives in the callback: if the app has its own
        // `login` route we return that (identical to the framework default, so
        // a local login page is never hijacked); only a login-less app is sent
        // to FlowCatalyst. Apps wanting different behaviour set their own
        // redirect in bootstrap/app.php and disable `oidc.auto_guest_redirect`.
        \Illuminate\Auth\Middleware\Authenticate::redirectUsing(function ($request) {
            if (\Illuminate\Support\Facades\Route::has('login')) {
                return route('login');
            }
            if (\Illuminate\Support\Facades\Route::has('flowcatalyst.login')) {
                return route('flowcatalyst.login');
            }
            return null;
        });
    }

    /**
     * Register the definition scanner, repository, and synchronizer.
     */
    protected function registerDefinitions(): void
    {
        $this->app->singleton(DefinitionScanner::class);

        $this->app->singleton(DefinitionRepository::class, function ($app) {
            $cachePath = $app['config']['logres']['definitions']['cache_path']
                ?? storage_path('flowcatalyst');

            return new DefinitionRepository(
                cachePath: $cachePath,
                scanner: $app->make(DefinitionScanner::class)
            );
        });

        $this->app->singleton(DefinitionSynchronizer::class, function ($app) {
            return new DefinitionSynchronizer(
                client: self::resolveClient($app),
                defaultScheduledJobTargetUrl: $this->scheduledJobProcessUrl($app),
                subscriptionTargetBaseUrl: $this->subscriptionTargetBaseUrl($app),
            );
        });
    }

    /**
     * Register the Artisan commands.
     */
    protected function registerCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                ScanDefinitionsCommand::class,
                SyncDefinitionsCommand::class,
                SessionTableCommand::class,
                VerifySignatureCommand::class,
            ]);
        }
    }

    /**
     * Register the OIDC authentication routes.
     *
     * These routes use only the minimal middleware required for session handling.
     * Auth middleware is explicitly excluded since these routes ARE the auth mechanism.
     */
    protected function registerOidcRoutes(): void
    {
        if (!config('logres.oidc.enabled', false)) {
            return;
        }

        // Default auth middleware to exclude, plus any custom ones from config
        $excludeMiddleware = array_merge(
            ['auth', 'auth:sanctum', 'auth:api', 'auth:web'],
            config('logres.oidc.exclude_middleware', [])
        );

        $this->app['router']->group([
            'middleware' => config('logres.oidc.middleware', ['web']),
        ], function ($router) use ($excludeMiddleware) {
            $loginRoute = config('logres.oidc.login_route', '/flowcatalyst/login');
            $callbackRoute = config('logres.oidc.callback_route', '/flowcatalyst/callback');
            $logoutRoute = config('logres.oidc.logout_route', '/flowcatalyst/logout');

            // These routes must not have auth middleware - they ARE the auth mechanism
            $router->get($loginRoute, [\Logres\Auth\Http\Controllers\OidcAuthController::class, 'login'])
                ->name('flowcatalyst.login')
                ->withoutMiddleware($excludeMiddleware);

            $router->get($callbackRoute, [\Logres\Auth\Http\Controllers\OidcAuthController::class, 'callback'])
                ->name('flowcatalyst.callback')
                ->withoutMiddleware($excludeMiddleware);

            $router->match(
                array_values(array_map('strtolower', (array) config('logres.oidc.logout_methods', ['get', 'post']))),
                $logoutRoute, [\Logres\Auth\Http\Controllers\OidcAuthController::class, 'logout'],
            )
                ->name('flowcatalyst.logout')
                ->withoutMiddleware($excludeMiddleware);

            // Refresh the session principal from the stored refresh token (picks
            // up new permissions without a full re-login).
            $refreshRoute = config('logres.oidc.refresh_route', '/flowcatalyst/refresh');
            $router->match(['get', 'post'], $refreshRoute, [\Logres\Auth\Http\Controllers\OidcAuthController::class, 'refresh'])
                ->name('flowcatalyst.refresh')
                ->withoutMiddleware($excludeMiddleware);
        });
    }
}
