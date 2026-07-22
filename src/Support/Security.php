<?php

declare(strict_types=1);

namespace HuntAnalyzer\Support;

final class Security
{
    private string $sessionSecret;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['app_secret'])) {
            $_SESSION['app_secret'] = bin2hex(random_bytes(32));
        }

        $this->sessionSecret = $_SESSION['app_secret'];
    }

    /**
     * Encode/Obfuscate a character slug into a secure 12-character session token.
     */
    public function encodeToken(string $value): string
    {
        return substr(hash_hmac('sha256', $value, $this->sessionSecret), 0, 12);
    }

    /**
     * Validate an obfuscated token against a list of allowed values (e.g., user's character slugs).
     */
    public function resolveToken(string $token, array $allowedValues, string $default = 'all'): string
    {
        if ($token === 'all' || $this->encodeToken('all') === $token) {
            return 'all';
        }

        foreach ($allowedValues as $val) {
            if ($this->encodeToken($val) === $token || $val === $token) {
                return $val;
            }
        }

        return $default;
    }

    /**
     * Generate an HMAC signature for URL query parameters to prevent tampering.
     */
    public function signParams(array $params): string
    {
        ksort($params);
        $queryString = http_build_query($params);

        return substr(hash_hmac('sha256', $queryString, $this->sessionSecret), 0, 16);
    }

    /**
     * Verify parameter signature.
     */
    public function verifyParams(array $params, string $signature): bool
    {
        return hash_equals($this->signParams($params), $signature);
    }
}
