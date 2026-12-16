<?php

declare(strict_types=1);

namespace Logres\Testing;

use Logres\Auth\LogresAuthenticatable;

/**
 * Test-case trait: authenticate a FlowCatalyst principal for the duration of a
 * test. Use in a class that extends Laravel's TestCase (so `actingAs()` is
 * available).
 *
 *   use Logres\Testing\InteractsWithLogres;
 *
 *   $this->actingAsFlowCatalyst(['hr-manager'])->get('/dashboard')->assertOk();
 *
 * Because it goes through Laravel's `actingAs`, the guard's user is set
 * directly — no fake token, no JWT parsing.
 */
trait InteractsWithLogres
{
    /**
     * Authenticate as the given principal, or build one from role names.
     *
     * @param LogresAuthenticatable|array<int, string> $principalOrRoles
     *        A ready principal, or a list of role names to build one from.
     */
    protected function actingAsLogres(
        LogresAuthenticatable|array $principalOrRoles,
        string $guard = 'logres-session',
    ): static {
        $principal = is_array($principalOrRoles)
            ? LogresTestPrincipal::make(roles: $principalOrRoles)
            : $principalOrRoles;

        $this->actingAs($principal, $guard);

        return $this;
    }

    /**
     * Backwards-compatible alias for {@see actingAsLogres()}.
     *
     * @param LogresAuthenticatable|array<int, string> $principalOrRoles
     */
    protected function actingAsFlowCatalyst(
        LogresAuthenticatable|array $principalOrRoles,
        string $guard = 'fc-session',
    ): static {
        return $this->actingAsLogres($principalOrRoles, $guard);
    }
}
