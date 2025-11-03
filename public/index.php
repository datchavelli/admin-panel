<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// File: public/index.php
require_once __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\HttpFoundation\Request;
use AdminPanel\Core\Router;
use AdminPanel\Core\Env;
use AdminPanel\Middleware\AuthMiddleware; // Add the middleware namespace

// Load .env file
Env::load(__DIR__ . '/../.env');

// Start the session for authentication
session_start();

// Initialize the Request object
$request = Request::createFromGlobals();

// Set up the Router
$router = new Router();

// Include routes
require_once __DIR__ . '/../routes/web.php';

// Include configurations
$GLOBALS['config'] = require_once __DIR__ . '/../src/config.php';

// Session Setup
$_SESSION['domain'] = $GLOBALS['config']['domain'];

// Globals Setup
$GLOBALS['domain'] = $GLOBALS['config']['domain'];
$GLOBALS['main_project_url'] = $GLOBALS['config']['main_project_url'];
$GLOBALS['main_project_location'] = $GLOBALS['config']['main_project_location'];
$GLOBALS['podatak_za_slike'] = $GLOBALS['config']['podatak_za_slike'];
$GLOBALS['primary-image'] = $GLOBALS['config']['primary-image'];

// Middleware logic
$middleware = new AuthMiddleware();

// Dispatch the request through middleware
$response = $middleware->handle($request, function ($request) use ($router) {
    return $router->dispatch($request);
});

// Send the response
$response->send();
