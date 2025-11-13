<?php
/**
 * Router Class
 *
 * Handles URL routing and dispatches requests to appropriate controllers
 * Supports RESTful routing and middleware execution
 *
 * @version 1.0.0
 */

class Router
{
    private $routes = [];
    private $middlewares = [];

    /**
     * Add a route to the routing table
     */
    public function add($method, $path, $handler, $middleware = [])
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $this->parsePath($path),
            'handler' => $handler,
            'middleware' => $middleware,
            'params' => []
        ];
        return $this;
    }

    /**
     * Add GET route
     */
    public function get($path, $handler, $middleware = [])
    {
        return $this->add('GET', $path, $handler, $middleware);
    }

    /**
     * Add POST route
     */
    public function post($path, $handler, $middleware = [])
    {
        return $this->add('POST', $path, $handler, $middleware);
    }

    /**
     * Add PUT route
     */
    public function put($path, $handler, $middleware = [])
    {
        return $this->add('PUT', $path, $handler, $middleware);
    }

    /**
     * Add DELETE route
     */
    public function delete($path, $handler, $middleware = [])
    {
        return $this->add('DELETE', $path, $handler, $middleware);
    }

    /**
     * Add middleware globally
     */
    public function addMiddleware($middleware)
    {
        $this->middlewares[] = $middleware;
        return $this;
    }

    /**
     * Parse route path and extract parameters
     */
    private function parsePath($path)
    {
        // Convert {param} to regex pattern
        $pattern = preg_replace('/\{([^}]+)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    /**
     * Dispatch the request to appropriate handler
     */
    public function dispatch($uri, $method)
    {
        $method = strtoupper($method);

        // Remove query string from URI
        $uri = parse_url($uri, PHP_URL_PATH);

        // Find matching route
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['path'], $uri, $matches)) {
                // Extract parameters
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                // Execute global middlewares
                foreach ($this->middlewares as $middleware) {
                    $this->executeMiddleware($middleware);
                }

                // Execute route middlewares
                foreach ($route['middleware'] as $middleware) {
                    $this->executeMiddleware($middleware);
                }

                // Execute handler
                return $this->executeHandler($route['handler'], $params);
            }
        }

        // No route found
        $this->handle404();
    }

    /**
     * Execute middleware
     */
    private function executeMiddleware($middleware)
    {
        if (is_callable($middleware)) {
            call_user_func($middleware);
        } elseif (is_string($middleware)) {
            // Assume it's a class name
            if (class_exists($middleware)) {
                $instance = new $middleware();
                if (method_exists($instance, 'handle')) {
                    $instance->handle();
                }
            }
        }
    }

    /**
     * Execute route handler
     */
    private function executeHandler($handler, $params = [])
    {
        if (is_callable($handler)) {
            return call_user_func_array($handler, array_values($params));
        } elseif (is_string($handler)) {
            // Parse controller@method format
            if (strpos($handler, '@') !== false) {
                list($controller, $method) = explode('@', $handler);

                if (class_exists($controller)) {
                    $instance = new $controller();

                    if (method_exists($instance, $method)) {
                        return call_user_func_array([$instance, $method], array_values($params));
                    }
                }
            }
        }

        throw new Exception("Handler not found: $handler");
    }

    /**
     * Handle 404 errors
     */
    private function handle404()
    {
        http_response_code(404);
        if (file_exists(APP_PATH . '/views/errors/404.php')) {
            include APP_PATH . '/views/errors/404.php';
        } else {
            echo '<h1>404 - Page Not Found</h1>';
            echo '<p>The requested page could not be found.</p>';
        }
        exit;
    }

    /**
     * Get all registered routes (for debugging)
     */
    public function getRoutes()
    {
        return $this->routes;
    }

    /**
     * Group routes with common prefix and middleware
     */
    public function group($prefix, $callback, $middleware = [])
    {
        $originalRoutes = $this->routes;

        // Execute callback to add routes
        call_user_func($callback, $this);

        // Apply prefix and middleware to new routes
        $newRoutes = array_slice($this->routes, count($originalRoutes));
        foreach ($newRoutes as &$route) {
            $route['path'] = '#^' . $prefix . ltrim(substr($route['path'], 2));
            $route['middleware'] = array_merge($middleware, $route['middleware']);
        }

        return $this;
    }

    /**
     * Add resource routes (RESTful routes for CRUD)
     */
    public function resource($path, $controller, $middleware = [])
    {
        $this->get("$path", "$controller@index", $middleware);
        $this->get("$path/create", "$controller@create", $middleware);
        $this->post("$path", "$controller@store", $middleware);
        $this->get("$path/{id}", "$controller@show", $middleware);
        $this->get("$path/{id}/edit", "$controller@edit", $middleware);
        $this->put("$path/{id}", "$controller@update", $middleware);
        $this->delete("$path/{id}", "$controller@destroy", $middleware);

        return $this;
    }
}