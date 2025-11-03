<?php
namespace AdminPanel\Middleware;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthMiddleware
{
    public function handle(Request $request, callable $next)
    {
        // List of routes that do not require authentication
        $excludedRoutes = ['/login', '/logout'];

        // Check authentication or allow excluded routes
        if (!isset($_SESSION['user']) && !in_array($request->getPathInfo(), $excludedRoutes)) {
            // Redirect to login page if not authenticated
            return new Response('Redirecting to login...', 302, ['Location' => $GLOBALS['config']['base_path'].'/login']);
        }

        // If authenticated user tries to access the login page again.
        if (isset($_SESSION['user']) && $request->getPathInfo() == '/login') {
            // Redirect to the home page of the project
            return new Response("Redirecting to main page...", 302, ['Location' => $GLOBALS['config']['base_path'].'/home']);
        }

        // Proceed to the next layer in the pipeline
        return $next($request);
    }
}
