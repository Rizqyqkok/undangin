<?php

namespace App\Support;

class ReservedSlugs
{
    /** lowercase letters, digits and single hyphens; 3–50 chars; no leading/trailing hyphen */
    public const ROUTE_PATTERN = '[a-z0-9](?:[a-z0-9-]{1,48})[a-z0-9]';

    public const VALIDATION_REGEX = '/^[a-z0-9](?:[a-z0-9]|-(?!-)){1,48}[a-z0-9]$/';

    public const RESERVED = [
        'admin', 'api', 'app', 'assets', 'auth', 'billing', 'build', 'checkout', 'confirm-password', 'csrf-token',
        'dashboard', 'email', 'filament', 'forgot-password', 'guest-import-template', 'help', 'home', 'invitations',
        'livewire', 'login', 'logout', 'orders', 'password', 'payment', 'preview', 'pricing', 'profile', 'register',
        'reset-password', 'robots', 'settings', 'sitemap', 'storage', 'support', 'templates', 'up', 'verify-email',
        'webhooks', 'www', 'undangin',
    ];

    public static function isReserved(string $slug): bool
    {
        return in_array($slug, self::RESERVED, true);
    }
}
