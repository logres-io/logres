<?php

declare(strict_types=1);

namespace Logres\Auth\Http\Middleware;

use Closure;
use Logres\Auth\DTOs\LogresUser;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Guard for web routes — redirects to `/flowcatalyst/login?returnTo=…` if
 * the request is unauthenticated. Apply AFTER {@see AuthenticateLogres}.
 *
 *   Route::get('/dashboard', $handler)->middleware(['fc.auth', 'fc.session']);
 */
final class RequireSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $principal = $request->attributes->get('logres.principal') ?? $request->attributes->get('fc.principal');
        if ($principal instanceof LogresUser) {
            return $next($request);
        }
        $returnTo = rawurlencode($request->getRequestUri());
        return redirect("/flowcatalyst/login?returnTo={$returnTo}");
    }
}
