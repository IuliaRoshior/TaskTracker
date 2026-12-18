<?php
declare(strict_types=1);

final class Csrf
{
    private static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        if (headers_sent($file, $line)) {
            error_log("Output started in $file on line $line");
            throw new RuntimeException('Session initialization failed.');
        }

        if (!session_start()) {
            throw new RuntimeException('Cannot start session.');
        }
    }

    public static function token(): string
    {
        self::startSession();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function valid(mixed $token): bool
    {
        self::startSession();

        return is_string($token)
            && isset($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}