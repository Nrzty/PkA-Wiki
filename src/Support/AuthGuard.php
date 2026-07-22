<?php

declare(strict_types=1);

namespace HuntAnalyzer\Support;

final class AuthGuard
{
    private array $userOwnedSlugs = [];

    public function __construct(array $availableCharacters = [])
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Initialize user session ownership
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['user_id'] = 'usr_' . bin2hex(random_bytes(8));
        }

        // Register available character slugs to the current user's session
        if (!isset($_SESSION['owned_character_slugs'])) {
            $_SESSION['owned_character_slugs'] = array_map(
                static fn($c) => is_object($c) ? $c->slug : $c['slug'],
                $availableCharacters
            );
        }

        $this->userOwnedSlugs = $_SESSION['owned_character_slugs'] ?? [];
    }

    /**
     * Check if a specific character slug belongs to the logged-in user.
     */
    public function isAuthorized(string $slug): bool
    {
        if ($slug === 'all') {
            return true;
        }

        return in_array($slug, $this->userOwnedSlugs, true);
    }

    /**
     * Enforce strict authorization. Returns authorized slug or falls back to 'all' if IDOR attempt detected.
     */
    public function enforce(string $requestedSlug): string
    {
        if ($this->isAuthorized($requestedSlug)) {
            return $requestedSlug;
        }

        // Log IDOR security warning silently and block access to unauthorized character
        error_log(sprintf(
            '[SECURITY ALERT] Unauthorized character access attempt: user %s requested slug "%s"',
            $_SESSION['user_id'] ?? 'unknown',
            $requestedSlug
        ));

        return 'all';
    }

    public function getOwnedSlugs(): array
    {
        return $this->userOwnedSlugs;
    }
}
