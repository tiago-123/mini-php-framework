<?php

declare(strict_types=1);

namespace core;

class Session
{
    /**
     * Recommended Security Practices
     * https://www.php.net/manual/en/session.security.php
     */

    public function __construct()
    {
        $this->start();
        $this->checkInactivity();
        $this->initializeCsrfToken();
        $_SESSION['last_active'] = time();
    }

    private function start(): void
    {
        session_start([
            'use_only_cookies'  => true,
            'use_strict_mode'   => true,
            'cookie_secure'     => true,
            'cookie_httponly'   => true,
            'cookie_samesite'   => 'strict'
        ]);
    }

    private function checkInactivity(): void
    {
        $timeout = time() - 1296000; // 15 days
        if (
            isset($_SESSION['is_authenticated']) &&
            $_SESSION['is_authenticated'] === true &&
            $_SESSION['last_active'] < $timeout
        ) {
            // Remove the 'is_authenticated' status.
            $_SESSION['is_authenticated'] = false;
        }
    }

    private function initializeCsrfToken(): void
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = $this->generateToken();
        }
    }

    public static function regenerate(): void
    {
        session_regenerate_id(true);
        $_SESSION['csrf_token'] = self::generateToken();
    }

    public static function confirmAuthentication(): bool
    {
        if (empty($_SESSION['user_id']) || $_SESSION['is_authenticated'] !== true) {
            self::logout();
            exit;
        }
        return true;
    }

    public static function logout(): void
    {
        session_unset();
        session_destroy();
        header('Location: /');
        exit;
    }

    private function generateToken(): string
    {
        return bin2hex(random_bytes(20));
    }
}
