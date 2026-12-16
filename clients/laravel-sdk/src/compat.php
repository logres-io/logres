<?php

declare(strict_types=1);

/**
 * 1-cycle backwards-compatibility bridge for the FlowCatalyst\ -> Logres\ rename.
 *
 * Lazily aliases every legacy `FlowCatalyst\*` class, interface, trait, enum,
 * and facade to its `Logres\*` equivalent via `class_alias()` on first reference,
 * without eagerly loading any SDK files.
 */
if (!defined('LOGRES_COMPAT_REGISTERED')) {
    define('LOGRES_COMPAT_REGISTERED', true);

    spl_autoload_register(static function (string $class): void {
        if (!str_starts_with($class, 'FlowCatalyst\\') || str_starts_with($class, 'FlowCatalyst\\Tests\\')) {
            return;
        }

        /** @var array<string, class-string> $renamed */
        static $renamed = [
            'FlowCatalyst\\FlowCatalystServiceProvider' => 'Logres\\LogresServiceProvider',
            'FlowCatalyst\\Client\\FlowCatalystClient' => 'Logres\\Client\\LogresClient',
            'FlowCatalyst\\Exceptions\\FlowCatalystException' => 'Logres\\Exceptions\\LogresException',
            'FlowCatalyst\\Facades\\FlowCatalyst' => 'Logres\\Facades\\Logres',
            'FlowCatalyst\\Facades\\FlowCatalystAuth' => 'Logres\\Facades\\LogresAuth',
            'FlowCatalyst\\Auth\\FlowCatalystTokenGuard' => 'Logres\\Auth\\LogresTokenGuard',
            'FlowCatalyst\\Auth\\FlowCatalystSessionGuard' => 'Logres\\Auth\\LogresSessionGuard',
            'FlowCatalyst\\Auth\\FlowCatalystAuthenticatable' => 'Logres\\Auth\\LogresAuthenticatable',
            'FlowCatalyst\\Auth\\DTOs\\FlowCatalystUser' => 'Logres\\Auth\\DTOs\\LogresUser',
            'FlowCatalyst\\Auth\\Http\\Middleware\\AuthenticateFc' => 'Logres\\Auth\\Http\\Middleware\\AuthenticateLogres',
            'FlowCatalyst\\Flags\\FlowCatalystPennantDriver' => 'Logres\\Flags\\LogresPennantDriver',
            'FlowCatalyst\\Testing\\InteractsWithFlowCatalyst' => 'Logres\\Testing\\InteractsWithLogres',
            'FlowCatalyst\\Testing\\FlowCatalystTestPrincipal' => 'Logres\\Testing\\LogresTestPrincipal',
        ];

        $target = $renamed[$class] ?? ('Logres\\' . substr($class, 13));

        // class_exists($target, true) triggers Composer's PSR-4 autoloader once
        // (which also loads interfaces, traits, and enums in their PSR-4 files).
        if (
            class_exists($target, true)
            || interface_exists($target, false)
            || trait_exists($target, false)
            || enum_exists($target, false)
        ) {
            class_alias($target, $class);
        }
    });
}
