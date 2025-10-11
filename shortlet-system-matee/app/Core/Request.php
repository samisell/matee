<?php

namespace App\Core;

class Request
{
    /**
     * Get a value from the request payload.
     *
     * @param string $key
     * @return mixed
     */
    public static function get($key)
    {
        return $_REQUEST[$key] ?? null;
    }

    /**
     * Get the request URI.
     *
     * @return string
     */
    public static function uri()
    {
        return trim(
            parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/'
        );
    }

    /**
     * Get the request method.
     *
     * @return string
     */
    public static function method()
    {
        return $_SERVER['REQUEST_METHOD'];
    }
}