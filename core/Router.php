<?php

class Router
{
    private static $routes = [];

    public static function get($uri, $handler)
    {
        self::$routes['GET'][$uri] = $handler;
    }

    public static function post($uri, $handler)
    {
        self::$routes['POST'][$uri] = $handler;
    }

    public static function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Strip app base path when running in a subdirectory (e.g. /project/project2)
        $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
        if ($scriptDir !== '' && $scriptDir !== '/' && strpos($uri, $scriptDir) === 0) {
            $uri = substr($uri, strlen($scriptDir));
        }

        // Remove query string and normalize
        if (strpos($uri, '?') !== false) {
            $uri = substr($uri, 0, strpos($uri, '?'));
        }

        // Handle root path
        if ($uri === '' || $uri === '/') {
            $uri = '/';
        }

        // Check for exact match
        if (isset(self::$routes[$method][$uri])) {
            $handler = self::$routes[$method][$uri];
            self::callHandler($handler);
            return;
        }

        // Check for dynamic routes (e.g., /books/{id})
        foreach (self::$routes[$method] as $route => $handler) {
            if (strpos($route, '{') !== false) {
                // Convert route pattern to regex
                $routeWithToken = preg_replace('/\{[^}]+\}/', '__PARAM__', $route);
                $pattern = preg_quote($routeWithToken, '#');
                $pattern = str_replace('__PARAM__', '([^/]+)', $pattern);
                $pattern = '#^' . $pattern . '$#';

                if (preg_match($pattern, $uri, $matches)) {
                    array_shift($matches); // Remove full match
                    self::callHandler($handler, $matches);
                    return;
                }
            }
        }

        // Route not found - 404
        http_response_code(404);
        echo "404 Not Found";
    }

    private static function callHandler($handler, $params = [])
    {
        if (is_callable($handler)) {
            call_user_func_array($handler, $params);
            return;
        }

        // Handler is in format 'Controller@method'
        if (is_string($handler) && strpos($handler, '@') !== false) {
            [$controller, $method] = explode('@', $handler);

            // Current project controllers are non-namespaced classes stored in
            // app/controllers (including app/controllers/Admin).
            $controllerClass = basename(str_replace('\\', '/', $controller));

            if (class_exists($controllerClass)) {
                $instance = new $controllerClass();
                if (method_exists($instance, $method)) {
                    call_user_func_array([$instance, $method], $params);
                    return;
                }
            }
        }

        http_response_code(500);
        echo "500 Internal Server Error";
    }
}
