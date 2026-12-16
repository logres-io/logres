<?php

declare(strict_types=1);

namespace FlowCatalyst\Auth\Http\Controllers;

use FlowCatalyst\Auth\Contracts\OidcUserHandler;
use FlowCatalyst\Auth\DTOs\FlowCatalystUser;
use FlowCatalyst\Auth\Support\IdTokenValidator;
use FlowCatalyst\Auth\Support\JwtDecoder;
use FlowCatalyst\Auth\Support\OidcConfig;
use FlowCatalyst\Auth\Support\PkceGenerator;
use FlowCatalyst\Auth\Support\TokenRefresher;
use FlowCatalyst\Exceptions\AuthenticationException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

/**
 * OIDC Authentication Controller.
 *
 * Handles the OAuth 2.0 Authorization Code flow with PKCE to authenticate
 * users against FlowCatalyst's OIDC server.
 *
 * Routes:
 * - GET /flowcatalyst/login  - Initiates OIDC login
 * - GET /flowcatalyst/callback - Handles callback from FlowCatalyst
 * - POST /flowcatalyst/logout - Logs out the user
 */
class OidcAuthController extends Controller
{
    /**
     * Session key holding the map of in-flight OIDC login attempts keyed by
     * state (each entry carries verifier, nonce, return_to, created_at).
     */
    public const PENDING_STATES_SESSION_KEY = 'flowcatalyst_oidc_states';

    /** Maximum concurrent in-flight login attempts retained per session. */
    private const MAX_PENDING_STATES = 10;

    /** Default lifetime (seconds) of a pending login state entry. */
    private const STATE_TTL_SECONDS = 900; // 15 minutes

    // Legacy single-slot keys kept read-only for in-flight rolling-upgrade sessions.
    private const STATE_SESSION_KEY = 'flowcatalyst_oidc_state';
    private const VERIFIER_SESSION_KEY = 'flowcatalyst_oidc_verifier';
    private const NONCE_SESSION_KEY = 'flowcatalyst_oidc_nonce';
    private const RETURN_URL_SESSION_KEY = 'flowcatalyst_oidc_return_url';

    private const LOGIN_HINT_COOKIE = 'fc_login_hint';
    private const LOGIN_HINT_TTL_MINUTES = 43200; // 30 days

    /** Session flash key carrying the machine-readable error code alongside `error`. */
    public const ERROR_CODE_SESSION_KEY = 'error_code';
    public const ERROR_STATE_MISMATCH = 'state_mismatch';
    public const ERROR_SESSION_EXPIRED = 'session_expired';
    public const ERROR_PROVIDER_ERROR = 'provider_error';
    public const ERROR_REFUSED = 'refused';

    /**
     * Session key holding the raw OIDC ID token, kept so logout can pass it as
     * id_token_hint for RP-Initiated Logout (single sign-out at the IdP).
     * Public: also written by {@see TokenRefresher} after a token refresh.
     */
    public const ID_TOKEN_SESSION_KEY = 'flowcatalyst_oidc_id_token';

    private Client $httpClient;

    public function __construct(
        private readonly OidcUserHandler $userHandler,
        private readonly TokenRefresher $tokenRefresher,
        private readonly IdTokenValidator $idTokenValidator,
    ) {
        $this->httpClient = new Client([
            'timeout' => 30,
            'http_errors' => false,
        ]);
    }

    /**
     * Initiate OIDC login flow.
     *
     * Redirects the user to FlowCatalyst's authorization endpoint.
     */
    public function login(Request $request): RedirectResponse
    {
        // If the browser hit login on a secondary host whose session cookie
        // will not be sent to the canonical callback host, bounce to the login
        // route on the callback host BEFORE generating or storing state so the
        // state lives in the same host's session that will receive the callback.
        if ($canonicalLogin = $this->redirectToCallbackHostIfNeeded($request)) {
            return $canonicalLogin;
        }

        $config = OidcConfig::resolve();

        // Generate PKCE values
        $codeVerifier = PkceGenerator::generateCodeVerifier();
        $codeChallenge = PkceGenerator::generateCodeChallenge($codeVerifier);
        $state = PkceGenerator::generateState();
        $nonce = PkceGenerator::generateNonce();

        // Capture the return URL if provided. `returnTo` is the current name
        // (what RequireSession/RequireAuth send when bouncing a guest);
        // `return_url` is kept as a deprecated alias so existing deep links
        // keep working. Validated later, right before the redirect
        // ({@see sanitizeReturnTo}) — never here, since this is only a
        // session write.
        $rawReturnTo = $request->input('returnTo') ?? $request->input('return_url');
        $returnTo = is_string($rawReturnTo) && $rawReturnTo !== '' ? $rawReturnTo : null;

        // Store per-attempt state in a small capped map with TTL so concurrent
        // tabs or stale callbacks cannot clobber another live login attempt.
        $now = time();
        $pending = $this->pruneExpiredStates($this->readPendingStates(), $now);
        $pending[$state] = [
            'verifier' => $codeVerifier,
            'nonce' => $nonce,
            'return_to' => $returnTo,
            'created_at' => $now,
        ];
        $this->writePendingStates($this->capPendingStates($pending));

        // Provider-direct login: route the user straight to a named upstream
        // IdP instead of the FlowCatalyst login page. Per-request ?provider=
        // wins over the configured default. Note the platform reuses a fresh
        // fc_session BEFORE honouring provider=, so pair with prompt=login
        // when a fresh handshake against the IdP is required. (Ignored in
        // portal mode — the portal plane routes IdPs server-side from the
        // user's email domain.)
        $provider = $request->input('provider') ?? config('flowcatalyst.oidc.provider');
        $prompt = $request->input('prompt');

        // Remember who was logged in before session expiry: carry login_hint
        // so Logres can silently re-authenticate the same user (skipping the
        // email screen for SSO) and prompt only if the active Logres session
        // belongs to a different user. Omitted when the caller explicitly asks
        // to switch accounts (prompt=select_account) or in portal mode.
        $explicitHint = is_string($request->input('login_hint')) ? $request->input('login_hint') : null;
        $cookieHint = $prompt === 'select_account' ? null : $request->cookie(self::LOGIN_HINT_COOKIE);
        $loginHint = $this->sanitizeLoginHint($explicitHint ?? (is_string($cookieHint) ? $cookieHint : null));

        // Branded sign-in: name the FlowCatalyst client whose login theme the
        // sign-in pages should wear. Purely cosmetic — the platform falls back
        // to its own theme when this is absent or unrecognised, and it never
        // affects who may sign in or what they may do. Per-request ?client=
        // wins over the configured default, mirroring ?provider=.
        $client = $request->input('client') ?? config('flowcatalyst.oidc.client');

        // Build authorization URL
        $authUrl = $this->buildAuthorizationUrl($config, $state, $nonce, $codeChallenge, $provider, $prompt, $client, $loginHint);

        return redirect()->away($authUrl);
    }

    /**
     * Handle OIDC callback from FlowCatalyst.
     *
     * Exchanges the authorization code for tokens and calls the user handler.
     */
    public function callback(Request $request): RedirectResponse
    {
        // Check for errors from the authorization server
        if ($request->has('error')) {
            $error = $request->input('error');
            $description = $request->input('error_description', 'Authentication failed');
            Log::warning("OIDC callback error: {$error} - {$description}");
            return $this->errorRedirect((string) $description, self::ERROR_PROVIDER_ERROR);
        }

        // Validate required parameters
        $code = $request->input('code');
        $state = $request->input('state');

        if (!is_string($code) || $code === '') {
            return $this->errorRedirect('No authorization code received', self::ERROR_PROVIDER_ERROR);
        }

        // Validate state without destroying unrelated pending attempts.
        $now = time();
        $pending = $this->readPendingStates();
        $matched = null;
        $expired = false;

        if (is_string($state) && $state !== '' && array_key_exists($state, $pending)) {
            $entry = $pending[$state];
            unset($pending[$state]);
            $this->writePendingStates($this->pruneExpiredStates($pending, $now));

            if ($this->isStateExpired($entry, $now)) {
                $expired = true;
            } else {
                $matched = $entry;
            }
        } elseif (is_string($state) && $state !== '') {
            // Backwards-compatible read of legacy single-slot keys for
            // in-flight logins across a rolling upgrade; never consumed on mismatch.
            $legacyState = session()->get(self::STATE_SESSION_KEY);
            if (is_string($legacyState) && $legacyState !== '' && hash_equals($legacyState, $state)) {
                session()->forget(self::STATE_SESSION_KEY);
                $matched = [
                    'verifier' => session()->pull(self::VERIFIER_SESSION_KEY),
                    'nonce' => session()->pull(self::NONCE_SESSION_KEY),
                    'return_to' => session()->pull(self::RETURN_URL_SESSION_KEY),
                ];
            }
        }

        if ($expired) {
            Log::warning('OIDC state expired', [
                'request_host' => $request->getHost(),
                'redirect_uri_host' => $this->callbackHost(),
                'session_authenticated' => $this->isSessionAuthenticated(),
            ]);
            return $this->errorRedirect('Session expired. Please try again.', self::ERROR_SESSION_EXPIRED);
        }

        if ($matched === null) {
            Log::warning('OIDC state mismatch', [
                'request_host' => $request->getHost(),
                'redirect_uri_host' => $this->callbackHost(),
                'session_authenticated' => $this->isSessionAuthenticated(),
                'pending_state_count' => count($this->pruneExpiredStates($pending, $now)),
                'state_received' => is_string($state) && $state !== '',
            ]);
            return $this->errorRedirect('Invalid state parameter. Please try again.', self::ERROR_STATE_MISMATCH);
        }

        $codeVerifier = $matched['verifier'] ?? null;
        $nonce = $matched['nonce'] ?? null;
        $returnUrl = is_string($matched['return_to'] ?? null) ? $matched['return_to'] : null;

        if (!is_string($codeVerifier) || $codeVerifier === '') {
            return $this->errorRedirect('Session expired. Please try again.', self::ERROR_SESSION_EXPIRED);
        }

        $handshakeComplete = false;

        try {
            $config = OidcConfig::resolve();

            // Exchange code for tokens
            $tokens = $this->exchangeCodeForTokens($config, $code, $codeVerifier);

            // Parse and validate ID token
            $claims = $this->parseIdToken($tokens['id_token']);

            // Validate nonce
            if (is_string($nonce) && $nonce !== '' && ($claims['nonce'] ?? null) !== $nonce) {
                throw new AuthenticationException('Invalid nonce in ID token');
            }

            // The ID token's own `exp` is deliberately short-lived (~5 minutes) —
            // it's a login-moment identity proof, not a session-length signal.
            // Decode the access token too so session capping / the opt-in
            // revocation check have the access token's own exp/iat to anchor on
            // from the very first login, not just after the first refresh.
            $accessTokenClaims = JwtDecoder::decodePayload($tokens['access_token'] ?? '') ?? [];

            // Create FlowCatalystUser from claims
            $fcUser = FlowCatalystUser::fromClaims(
                $claims,
                $tokens['access_token'] ?? null,
                $tokens['refresh_token'] ?? null,
                $accessTokenClaims,
            );

            // Keep the raw ID token so logout() can send it as id_token_hint
            // for RP-Initiated Logout (ends the user's IdP session too).
            if (!empty($tokens['id_token'])) {
                session()->put(self::ID_TOKEN_SESSION_KEY, $tokens['id_token']);
            }

            // Session fixation: a session id known before sign-in must be
            // useless afterwards. The matched attempt was already consumed
            // above; regenerate() keeps the session data (including the
            // id_token stored just now) and only rotates the id.
            session()->regenerate();

            // Handshake succeeded; any AuthenticationException from the app's
            // user handler represents an account/authorization refusal rather
            // than an OIDC protocol error.
            $handshakeComplete = true;

            // Call the user handler (this is where the app customizes login)
            $this->userHandler->handleAuthenticatedUser($fcUser);

            // Redirect to post-login URL. `returnTo`/`return_url` are
            // caller-supplied — validate before ever redirecting to them
            // (open-redirect guard); also honour Laravel's `url.intended`
            // (set by `auth:fc-session` / `redirect()->guest(...)`) so expired
            // sessions return to the exact page the user was trying to visit.
            $intended = session()->pull('url.intended');
            $redirectUrl = $this->sanitizeReturnTo($returnUrl, $request)
                ?? $this->sanitizeReturnTo(is_string($intended) ? $intended : null, $request)
                ?? $this->userHandler->getPostLoginRedirect();

            $response = redirect()->to($redirectUrl);
            $portal = (bool) config('flowcatalyst.oidc.portal', false);
            $hintEmail = $this->sanitizeLoginHint($fcUser->email);
            if (!$portal && $hintEmail !== null) {
                $response->withCookie(cookie(
                    self::LOGIN_HINT_COOKIE,
                    $hintEmail,
                    self::LOGIN_HINT_TTL_MINUTES,
                    $this->loginCookiePath(),
                    null,
                    $request->isSecure(),
                    true,
                    false,
                    'lax',
                ));
            }
            return $response;

        } catch (AuthenticationException $e) {
            $errorCode = $handshakeComplete ? self::ERROR_REFUSED : self::ERROR_PROVIDER_ERROR;
            Log::error('OIDC authentication failed', [
                'error' => $e->getMessage(),
                'error_code' => $errorCode,
            ]);
            return $this->errorRedirect($e->getMessage(), $errorCode);
        } catch (\Exception $e) {
            Log::error('OIDC callback error', [
                'error' => $e->getMessage(),
                'error_code' => self::ERROR_PROVIDER_ERROR,
            ]);
            return $this->errorRedirect('Authentication failed. Please try again.', self::ERROR_PROVIDER_ERROR);
        }
    }

    /**
     * Handle logout.
     *
     * Calls the user handler's logout method and redirects.
     */
    public function logout(Request $request): RedirectResponse
    {
        // Capture the ID token before the handler tears the session down, so it
        // can be sent as id_token_hint for RP-Initiated Logout.
        $idToken = session(self::ID_TOKEN_SESSION_KEY);
        session()->forget(self::ID_TOKEN_SESSION_KEY);

        $this->userHandler->handleLogout();

        $postLogout = $this->userHandler->getPostLogoutRedirect();

        // RP-Initiated Logout: when enabled, bounce through the IdP's
        // end-session endpoint so the user is signed out of FlowCatalyst too —
        // not just locally. The post_logout_redirect_uri MUST be registered in
        // this client's postLogoutRedirectUris whitelist on the platform.
        if (config('flowcatalyst.oidc.single_logout', false)) {
            $base = rtrim((string) config('flowcatalyst.base_url'), '/');
            $absolute = (str_starts_with($postLogout, 'http://') || str_starts_with($postLogout, 'https://'))
                ? $postLogout
                : url($postLogout);

            $params = ['post_logout_redirect_uri' => $absolute];
            if (!empty($idToken)) {
                $params['id_token_hint'] = $idToken;                 // preferred
            } elseif ($clientId = config('flowcatalyst.oidc.client_id')) {
                $params['client_id'] = $clientId;                    // spec-sanctioned fallback
            }

            return redirect()->away($base . '/auth/oidc/session/end?' . http_build_query($params))
                ->withCookie(cookie()->forget(self::LOGIN_HINT_COOKIE, $this->loginCookiePath()));
        }

        return redirect()->to($postLogout)
            ->withCookie(cookie()->forget(self::LOGIN_HINT_COOKIE, $this->loginCookiePath()));
    }

    /**
     * Refresh the current session principal using the stored refresh token.
     *
     * With stateless auth, permissions live in the access token's `scope` claim,
     * so they go stale when roles/permissions change on the platform. This swaps
     * the stored access token for a fresh one (without a full re-login) and
     * re-stores the principal — picking up the new permissions on the next
     * request. Re-runs the bound OidcUserHandler, so a DB/Spatie-syncing handler
     * also re-syncs.
     */
    public function refresh(Request $request): RedirectResponse
    {
        $current = \FlowCatalyst\Auth\DefaultOidcUserHandler::getCurrentUser();
        if ($current === null) {
            return $this->errorRedirect('Your session can\'t be refreshed — please sign in again.', self::ERROR_SESSION_EXPIRED);
        }

        try {
            $this->tokenRefresher->refresh($current);

            $requestedReturnTo = $request->input('returnTo') ?: $request->input('return_url');
            $returnUrl = $this->sanitizeReturnTo($requestedReturnTo)
                ?? (url()->previous() ?: $this->userHandler->getPostLoginRedirect());
            return redirect()->to($returnUrl)->with('status', 'Session refreshed.');
        } catch (\Throwable $e) {
            Log::error('OIDC refresh failed', ['error' => $e->getMessage()]);
            return $this->errorRedirect('Could not refresh your session. Please sign in again.', self::ERROR_SESSION_EXPIRED);
        }
    }

    /**
     * Build the authorization URL for the OIDC server.
     */
    private function buildAuthorizationUrl(
        array $config,
        string $state,
        string $nonce,
        string $codeChallenge,
        ?string $provider = null,
        ?string $prompt = null,
        ?string $client = null,
        ?string $loginHint = null,
    ): string {
        $baseUrl = rtrim($config['base_url'], '/');
        // Portal mode (flowcatalyst.oidc.portal): this app is a PORTAL for a
        // client's customers, so the flow enters through the portal identity
        // plane — a separate end-user population, no platform SSO reuse. The
        // token exchange and callback are identical; only the entry differs.
        // provider/prompt/login_hint are meaningless there (the portal login
        // page routes IdPs from the email domain) and are omitted. So is
        // client: per-client login branding covers the platform sign-in pages
        // only, never the portal identity plane.
        $portal = (bool) config('flowcatalyst.oidc.portal', false);
        $authorizeUrl = $baseUrl . ($portal ? '/portal/authorize' : '/oauth/authorize');
        if ($portal) {
            $provider = null;
            $prompt = null;
            $client = null;
            $loginHint = null;
        }

        $params = [
            'response_type' => 'code',
            'client_id' => $config['client_id'],
            'redirect_uri' => $this->getCallbackUrl(),
            'scope' => $config['scope'] ?? 'openid profile email',
            'state' => $state,
            'nonce' => $nonce,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
        ];
        if (!empty($provider)) {
            $params['provider'] = $provider;
        }
        if (!empty($prompt)) {
            $params['prompt'] = $prompt;
        }
        if (!empty($loginHint)) {
            $params['login_hint'] = $loginHint;
        }
        if (!empty($client)) {
            $params['client'] = $client;
        }

        return $authorizeUrl . '?' . http_build_query($params);
    }

    /**
     * Exchange authorization code for tokens.
     *
     * @return array{access_token: string, id_token: string, refresh_token?: string}
     * @throws AuthenticationException
     */
    private function exchangeCodeForTokens(array $config, string $code, string $codeVerifier): array
    {
        $baseUrl = rtrim($config['base_url'], '/');
        $tokenUrl = $baseUrl . '/oauth/token';

        $params = [
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => $this->getCallbackUrl(),
            'client_id' => $config['client_id'],
            'code_verifier' => $codeVerifier,
        ];

        // Add client secret if configured (for confidential clients)
        if (!empty($config['client_secret'])) {
            $params['client_secret'] = $config['client_secret'];
        }

        try {
            $response = $this->httpClient->post($tokenUrl, [
                'form_params' => $params,
                'headers' => [
                    'Accept' => 'application/json',
                ],
            ]);

            $statusCode = $response->getStatusCode();
            $body = json_decode((string) $response->getBody(), true);

            if ($statusCode !== 200) {
                $error = $body['error_description'] ?? $body['error'] ?? 'Token exchange failed';
                throw AuthenticationException::tokenFetchFailed($error);
            }

            if (empty($body['id_token'])) {
                throw AuthenticationException::tokenFetchFailed('No ID token received');
            }

            return $body;

        } catch (GuzzleException $e) {
            throw AuthenticationException::tokenFetchFailed($e->getMessage());
        }
    }

    /**
     * Verify and decode an ID token (JWT).
     *
     * Verified the same way the access token is ({@see IdTokenValidator}):
     * RS256 signature against JWKS, `iss`, `aud`, `exp`, `nbf`. A failure
     * here is a login failure — never a silent fallback to the token's
     * unverified claims, since the whole principal (roles included) is
     * built from this.
     *
     * @return array<string, mixed>
     * @throws AuthenticationException
     */
    private function parseIdToken(string $idToken): array
    {
        $payload = $this->idTokenValidator->validate($idToken);
        if ($payload === null) {
            throw new AuthenticationException('Invalid ID token');
        }

        if (empty($payload['email']) && empty($payload['preferred_username'])) {
            throw new AuthenticationException('Missing email claim in ID token');
        }

        return $payload;
    }

    /**
     * Validate a caller-supplied return URL (the `returnTo`/`return_url`
     * request param) before ever redirecting to it. Only a same-origin
     * relative path is accepted — a single leading `/`, never `//host`
     * (protocol-relative), any scheme, or any absolute URL — mirroring the
     * TypeScript SDK's `sanitizeReturnTo`
     * (`typescript-sdk/src/fastify/plugin.ts`). Anything else returns null
     * so the caller falls back to its own configured redirect.
     */
    private function sanitizeReturnTo(?string $raw, ?Request $request = null): ?string
    {
        if ($raw === null || $raw === '') {
            return null;
        }
        $decoded = rawurldecode($raw);
        if ($decoded === '' || preg_match('/[\x00-\x1f\x7f\\\\]/', $decoded) === 1) {
            return null;
        }
        // Accept a same-origin absolute URL (e.g. Laravel's `url.intended` set
        // by `redirect()->guest(...)`) by reducing it to its relative path+query.
        if ($request !== null && preg_match('#^https?://#i', $decoded) === 1) {
            $origin = $request->getSchemeAndHttpHost();
            if ($origin !== '' && str_starts_with($decoded, $origin . '/')) {
                $decoded = substr($decoded, strlen($origin));
            } elseif ($origin !== '' && $decoded === $origin) {
                $decoded = '/';
            } else {
                return null;
            }
        }
        if (!str_starts_with($decoded, '/') || str_starts_with($decoded, '//')) {
            return null;
        }
        return $decoded;
    }

    private function sanitizeLoginHint(?string $raw): ?string
    {
        if ($raw === null) {
            return null;
        }
        $s = strtolower(trim($raw));
        if ($s === '' || strlen($s) > 320 || preg_match('/[\x00-\x20\x7f]/', $s) === 1) {
            return null;
        }
        $at = strpos($s, '@');
        if ($at === false || $at === 0 || $at >= strlen($s) - 1 || strpos($s, '@', $at + 1) !== false) {
            return null;
        }
        return $s;
    }

    private function loginCookiePath(): string
    {
        $path = (string) config('flowcatalyst.oidc.login_route', '/flowcatalyst/login');
        return str_starts_with($path, '/') ? $path : '/' . $path;
    }

    /**
     * If the incoming request host differs from the host of the resolved
     * callback URL, redirect to the login route on the callback host before
     * generating state so the session cookie written at login is the same
     * host's session that receives the callback.
     */
    private function redirectToCallbackHostIfNeeded(Request $request): ?RedirectResponse
    {
        $callbackUrl = $this->getCallbackUrl();
        $parsed = parse_url($callbackUrl);
        if (!is_array($parsed)) {
            return null;
        }
        $callbackHost = is_string($parsed['host'] ?? null) ? strtolower($parsed['host']) : '';
        $requestHost = strtolower($request->getHost());
        if ($callbackHost === '' || $requestHost === '' || $callbackHost === $requestHost) {
            return null;
        }

        $scheme = is_string($parsed['scheme'] ?? null) && $parsed['scheme'] !== ''
            ? strtolower($parsed['scheme'])
            : $request->getScheme();
        $port = isset($parsed['port']) ? ':' . (int) $parsed['port'] : '';
        $target = $scheme . '://' . $callbackHost . $port . $this->loginCookiePath();

        $params = [];
        $returnTo = $request->input('returnTo') ?? $request->input('return_url');
        if (!is_string($returnTo) || $returnTo === '') {
            $intended = session()->get('url.intended');
            $returnTo = $this->sanitizeReturnTo(is_string($intended) ? $intended : null, $request);
        }
        if (is_string($returnTo) && $returnTo !== '') {
            $params['returnTo'] = $returnTo;
        }
        foreach (['prompt', 'provider', 'client', 'login_hint'] as $key) {
            $val = $request->input($key);
            if (is_string($val) && $val !== '') {
                $params[$key] = $val;
            }
        }
        if ($params !== []) {
            $target .= '?' . http_build_query($params);
        }

        return redirect()->away($target);
    }

    /**
     * @return array<string, array{verifier?: mixed, nonce?: mixed, return_to?: mixed, created_at?: mixed}>
     */
    private function readPendingStates(): array
    {
        $raw = session()->get(self::PENDING_STATES_SESSION_KEY, []);
        if (!is_array($raw)) {
            return [];
        }
        $clean = [];
        foreach ($raw as $k => $v) {
            if (is_string($k) && $k !== '' && is_array($v)) {
                $clean[$k] = $v;
            }
        }
        return $clean;
    }

    /**
     * @param array<string, array<string, mixed>> $pending
     */
    private function writePendingStates(array $pending): void
    {
        if ($pending === []) {
            session()->forget(self::PENDING_STATES_SESSION_KEY);
            return;
        }
        session()->put(self::PENDING_STATES_SESSION_KEY, $pending);
    }

    /**
     * @param array<string, mixed> $entry
     */
    private function isStateExpired(array $entry, int $now): bool
    {
        $createdAt = isset($entry['created_at']) ? (int) $entry['created_at'] : 0;
        if ($createdAt <= 0) {
            return false;
        }
        return ($now - $createdAt) > self::STATE_TTL_SECONDS;
    }

    /**
     * @param array<string, array<string, mixed>> $pending
     * @return array<string, array<string, mixed>>
     */
    private function pruneExpiredStates(array $pending, int $now): array
    {
        foreach ($pending as $k => $entry) {
            if ($this->isStateExpired($entry, $now)) {
                unset($pending[$k]);
            }
        }
        return $pending;
    }

    /**
     * @param array<string, array<string, mixed>> $pending
     * @return array<string, array<string, mixed>>
     */
    private function capPendingStates(array $pending): array
    {
        if (count($pending) <= self::MAX_PENDING_STATES) {
            return $pending;
        }
        uasort(
            $pending,
            static fn (array $a, array $b): int => ((int) ($a['created_at'] ?? 0)) <=> ((int) ($b['created_at'] ?? 0)),
        );
        return array_slice($pending, -self::MAX_PENDING_STATES, null, true);
    }

    private function callbackHost(): string
    {
        $host = parse_url($this->getCallbackUrl(), PHP_URL_HOST);
        return is_string($host) ? strtolower($host) : '';
    }

    private function isSessionAuthenticated(): bool
    {
        if (\FlowCatalyst\Auth\DefaultOidcUserHandler::getCurrentUser() !== null) {
            return true;
        }
        try {
            return auth()->check();
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Get the callback URL for this application.
     */
    private function getCallbackUrl(): string
    {
        return url(config('flowcatalyst.oidc.callback_route', '/flowcatalyst/callback'));
    }

    /**
     * Redirect to error page with message and machine-readable error code.
     */
    private function errorRedirect(string $message, string $errorCode = self::ERROR_PROVIDER_ERROR): RedirectResponse
    {
        $errorRoute = config('flowcatalyst.oidc.error_redirect', '/');
        return redirect()->to($errorRoute)
            ->with('error', $message)
            ->with(self::ERROR_CODE_SESSION_KEY, $errorCode);
    }
}
