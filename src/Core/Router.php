<?php

namespace AdminPanel\Core;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Router
{
    private $routes = [];

    public function get(string $path, $action)
    {
        $this->routes['GET'][$this->normalizePath($path)] = $action;
    }

    public function post(string $path, $action)
    {
        $this->routes['POST'][$this->normalizePath($path)] = $action;
    }

    public function dispatch(Request $request): Response
    {
        $basePath = $GLOBALS['config']['base_path']; // Access global config
        $path = $this->normalizePath(str_replace($basePath, '', $request->getPathInfo()));

        $method = $request->getMethod();

        foreach ($this->routes[$method] ?? [] as $route => $action) {
            $routePattern = $this->convertRouteToRegex($route);
            if (preg_match($routePattern, $path, $matches)) {
                array_shift($matches); // Remove the full match
                return $this->handleAction($action, $request, $matches);
            }
        }

        return new Response('404 Not Found', 404);
    }

    private function convertRouteToRegex(string $route): string
    {
        // Convert route placeholders {param} to regex patterns
        return '#^' . preg_replace('/\{([\w]+)\}/', '(?P<$1>[^/]+)', $route) . '$#';
    }

    private function handleAction($action, Request $request, array $params): Response
    {
        if (is_array($action)) {
            [$controller, $method] = $action;
            $controllerInstance = new $controller();

            if (method_exists($controllerInstance, $method)) {
                $result = $controllerInstance->$method($request, $params);

                // Ensure the result is a Response
                if ($result instanceof Response) {
                    return $result;
                }

                // If the result is not a Response, wrap it in a Response
                return new Response(
                    is_string($result) ? $result : json_encode($result),
                    200
                );
            }

            return new Response('Method not found', 500);
        }

        return new Response('Invalid route action', 500);
    }


    private function normalizePath(string $path): string
    {
        return '/' . trim($path, '/');
    }
}
