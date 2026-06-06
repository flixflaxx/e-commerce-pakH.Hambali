<?php

namespace App\core;

class Router {
    private static array $routes = [];

    public static function get(string $uri, string $controller, string $action): void {
        self::$routes['GET'][$uri] = [$controller, $action];
    }

    public static function post(string $uri, string $controller, string $action): void {
        self::$routes['POST'][$uri] = [$controller, $action];
    }

    public static function dispatch(string $uri, string $method): void {
        // Strip query string
        $uri = strtok($uri, '?');
        // Remove base path prefix if needed
        $basePath = parse_url(BASE_URL, PHP_URL_PATH) ?? '';
        if ($basePath && str_starts_with($uri, $basePath)) {
            $uri = substr($uri, strlen($basePath));
        }
        $uri = '/' . trim($uri, '/');
        if ($uri === '') $uri = '/';

        $routes = self::$routes[$method] ?? [];

        // Exact match
        if (isset($routes[$uri])) {
            [$controller, $action] = $routes[$uri];
            self::call($controller, $action, []);
            return;
        }

        // Pattern match with params
        foreach ($routes as $pattern => $handler) {
            $regex = preg_replace('/\{(\w+)\}/', '([^/]+)', $pattern);
            $regex = '#^' . $regex . '$#';
            if (preg_match($regex, $uri, $matches)) {
                array_shift($matches);
                [$controller, $action] = $handler;
                self::call($controller, $action, $matches);
                return;
            }
        }

        http_response_code(404);
        echo '<h1>404 Not Found</h1>';
    }

    private static function call(string $controller, string $action, array $params): void {
        if (!class_exists($controller)) {
            http_response_code(500);
            echo "Controller $controller not found.";
            return;
        }
        $obj = new $controller();
        $obj->$action(...$params);
    }
}
