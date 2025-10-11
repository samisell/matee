<?php

if (!function_exists('env')) {
    function env($key, $default = null)
    {
        return getenv($key) ?: $default;
    }
}

if (!function_exists('config')) {
    function config($key, $default = null)
    {
        $keys = explode('.', $key);
        $file = array_shift($keys);
        $config = require __DIR__ . '/../../config/' . $file . '.php';

        foreach ($keys as $key) {
            if (!isset($config[$key])) {
                return $default;
            }
            $config = $config[$key];
        }

        return $config;
    }
}

if (!function_exists('base_path')) {
    function base_path($path = '')
    {
        return __DIR__ . '/../../' . ($path ? DIRECTORY_SEPARATOR . $path : $path);
    }
}

if (!function_exists('redirect')) {
    function redirect($path)
    {
        header("Location: {$path}");
        exit();
    }
}

if (!function_exists('view')) {
    function view($view, $data = [])
    {
        extract($data);

        return require base_path("views/{$view}.view.php");
    }
}