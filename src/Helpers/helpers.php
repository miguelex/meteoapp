<?php

declare(strict_types=1);

/**
 * Funciones helper globales
 */

if (!function_exists('env')) {
    /**
     * Obtener variable de entorno
     */
    function env(string $key, mixed $default = null): mixed
    {
        return $_ENV[$key] ?? $default;
    }
}

if (!function_exists('config')) {
    /**
     * Obtener valor de configuración
     */
    function config(string $key, mixed $default = null): mixed
    {
        [$file, $configKey] = explode('.', $key, 2);

        $configPath = __DIR__ . '/../../config/' . $file . '.php';

        if (!file_exists($configPath)) {
            return $default;
        }

        $config = require $configPath;

        return $config[$configKey] ?? $default;
    }
}
