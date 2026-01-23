<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    /** @var array<string, array<string, callable>> */
    private array $routes = [];

    /**
     * Registrar ruta GET
     */
    public function get(string $path, callable $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    /**
     * Registrar ruta POST
     */
    public function post(string $path, callable $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    /**
     * Verificar si existe una ruta
     */
    public function hasRoute(string $method, string $path): bool
    {
        return isset($this->routes[$method][$path]);
    }

    /**
     * Despachar ruta y ejecutar handler
     */
    public function dispatch(string $method, string $path): mixed
    {
        if (!$this->hasRoute($method, $path)) {
            return null;
        }

        $handler = $this->routes[$method][$path];
        
        return $handler();
    }

    /**
     * Añadir ruta al registro
     */
    private function addRoute(string $method, string $path, callable $handler): void
    {
        $this->routes[$method][$path] = $handler;
    }
}