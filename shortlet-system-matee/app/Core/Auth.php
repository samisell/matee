<?php

namespace App\Core;

class Auth
{
    /**
     * Get the currently authenticated user.
     *
     * @return array|null
     */
    public static function user()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return $_SESSION['user'] ?? null;
    }

    /**
     * Check if a user is authenticated.
     *
     * @return bool
     */
    public static function check()
    {
        return self::user() !== null;
    }

    /**
     * Get the ID of the currently authenticated user.
     *
     * @return int|null
     */
    public static function id()
    {
        $user = self::user();
        return $user['id'] ?? null;
    }
}