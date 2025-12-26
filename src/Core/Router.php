<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Router
 *
 * Handles URL routing with support for parameters and middleware.
 */
class Router
{
    private array $routes = [];
    private array $namedRoutes = [];
    private string $currentGroupPrefix = '';
    private array $currentGroupMiddleware = [];

    /**
     * Add a GET route
     */
    public function get(string $path, array|callable $handler, array $middleware = [], ?string $name = null): self
    {
        return $this->addRoute('GET', $path, $handler, $middleware, $name);
    }

    /**
     * Add a POST route
     */
    public function post(string $path, array|callable $handler, array $middleware = [], ?string $name = null): self
    {
        return $this->addRoute('POST', $path, $handler, $middleware, $name);
    }

    /**
     * Add a PUT route
     */
    public function put(string $path, array|callable $handler, array $middleware = [], ?string $name = null): self
    {
        return $this->addRoute('PUT', $path, $handler, $middleware, $name);
    }

    /**
     * Add a DELETE route
     */
    public function delete(string $path, array|callable $handler, array $middleware = [], ?string $name = null): self
    {
        return $this->addRoute('DELETE', $path, $handler, $middleware, $name);
    }

    /**
     * Add a PATCH route
     */
    public function patch(string $path, array|callable $handler, array $middleware = [], ?string $name = null): self
    {
        return $this->addRoute('PATCH', $path, $handler, $middleware, $name);
    }

    /**
     * Add route for any method
     */
    public function any(string $path, array|callable $handler, array $middleware = [], ?string $name = null): self
    {
        foreach (['GET', 'POST', 'PUT', 'DELETE', 'PATCH'] as $method) {
            $this->addRoute($method, $path, $handler, $middleware, $name);
        }
        return $this;
    }

    /**
     * Create a route group with shared attributes
     */
    public function group(array $attributes, callable $callback): self
    {
        $previousPrefix = $this->currentGroupPrefix;
        $previousMiddleware = $this->currentGroupMiddleware;

        $this->currentGroupPrefix .= $attributes['prefix'] ?? '';
        $this->currentGroupMiddleware = array_merge(
            $this->currentGroupMiddleware,
            $attributes['middleware'] ?? []
        );

        $callback($this);

        $this->currentGroupPrefix = $previousPrefix;
        $this->currentGroupMiddleware = $previousMiddleware;

        return $this;
    }

    /**
     * Add a route
     */
    private function addRoute(string $method, string $path, array|callable $handler, array $middleware, ?string $name): self
    {
        $fullPath = $this->currentGroupPrefix . $path;
        $pattern = $this->convertToRegex($fullPath);
        $allMiddleware = array_merge($this->currentGroupMiddleware, $middleware);

        $route = [
            'method' => $method,
            'path' => $fullPath,
            'pattern' => $pattern,
            'handler' => $handler,
            'middleware' => $allMiddleware,
            'name' => $name,
        ];

        $this->routes[] = $route;

        if ($name) {
            $this->namedRoutes[$name] = $route;
        }

        return $this;
    }

    /**
     * Convert a route path to a regex pattern
     */
    private function convertToRegex(string $path): string
    {
        // Convert {param} to named capture groups
        $pattern = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $path);

        // Convert {param?} to optional capture groups
        $pattern = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\?\}/', '(?P<$1>[^/]*)?', $pattern);

        return '#^' . $pattern . '$#';
    }

    /**
     * Dispatch the request to the appropriate handler
     */
    public function dispatch(Request $request): Response
    {
        $method = $request->getMethod();
        $path = $request->getPath();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['pattern'], $path, $matches)) {
                // Extract named parameters
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                // Run middleware
                foreach ($route['middleware'] as $middlewareClass) {
                    $middleware = new $middlewareClass();
                    $result = $middleware->handle($request);
                    if ($result instanceof Response) {
                        return $result;
                    }
                }

                // Execute handler
                return $this->executeHandler($route['handler'], $request, $params);
            }
        }

        return Response::notFound();
    }

    /**
     * Execute the route handler
     */
    private function executeHandler(array|callable $handler, Request $request, array $params): Response
    {
        if (is_callable($handler)) {
            return $handler($request, ...array_values($params));
        }

        [$controllerClass, $method] = $handler;

        if (!class_exists($controllerClass)) {
            throw new \RuntimeException("Controller class not found: $controllerClass");
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $method)) {
            throw new \RuntimeException("Method not found: $controllerClass::$method");
        }

        return $controller->$method($request, ...array_values($params));
    }

    /**
     * Generate URL for a named route
     */
    public function url(string $name, array $params = []): string
    {
        if (!isset($this->namedRoutes[$name])) {
            throw new \RuntimeException("Route not found: $name");
        }

        $route = $this->namedRoutes[$name];
        $path = $route['path'];

        // Replace parameters
        foreach ($params as $key => $value) {
            $path = str_replace('{' . $key . '}', (string)$value, $path);
            $path = str_replace('{' . $key . '?}', (string)$value, $path);
        }

        // Remove optional parameters that weren't provided
        $path = preg_replace('/\{[a-zA-Z_][a-zA-Z0-9_]*\?\}/', '', $path);

        return $path;
    }

    /**
     * Get all registered routes
     */
    public function getRoutes(): array
    {
        return $this->routes;
    }
}
