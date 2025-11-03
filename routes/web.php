<?php

// File: routes/web.php
use AdminPanel\Controllers\HomeController;
use AdminPanel\Controllers\AdminController;
use AdminPanel\Controllers\AuthController;
use AdminPanel\Controllers\DownloadController;
use AdminPanel\Models\NavModel;


$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);

$router->get('/admin', [AdminController::class, 'index']);
$router->get('/home', [AdminController::class, 'home']);

$router->get('/getHeaders/{id}', [AdminController::class, 'getHeaders']);
$router->get('/getData/{id}', [AdminController::class, 'getData']);
$router->get('/modal/{type}/{url}/{id}', [AdminController::class, 'getModalContent']);
$router->get('/download/import-artikala', [DownloadController::class, 'downloadBulkExampleFile']);


// Role-based dynamic routes
function loadRoutesFromNavModel($user_role_id)
{
    $navModel = new NavModel(); // Ensure NavModel is properly instantiated (e.g., with a database connection)
    return $navModel->getNavRoutes($user_role_id);
}

function loadStaticRoutesFromNavModel($user_role_id)
{
    $navModel = new NavModel(); // Ensure NavModel is properly instantiated (e.g., with a database connection)
    return $navModel->getStaticNavRoutes($user_role_id);
}

// Example: Fetch user role from session or authentication middleware
$user_role_id = $_SESSION['user']['role_id'] ?? null; // Replace with your actual role-fetching logic

if ($user_role_id) {
    $routes = loadRoutesFromNavModel($user_role_id);
    $staticRoutes = loadStaticRoutesFromNavModel($user_role_id);

    foreach ($routes as $route) {
        $method = "get"; // Assuming 'method' exists in the `admin_panel` table
        $path = $route['url'];               // Assuming 'path' column holds the URL path
        $controller = 'AdminController';   // Assuming 'controller' column holds the controller name
        $action = "index";           // Assuming 'action' column holds the method name

        // Register the route dynamically
        $router->$method($path, [sprintf('AdminPanel\\Controllers\\%s', $controller), $action]);
        if(str_contains($route['akcije'],"insert") || str_contains($route['akcije'],"update")){
            $router->post($path.'/save', [sprintf('AdminPanel\\Controllers\\%s', $controller), 'saveData']);
        }
        if(str_contains($route['akcije'],"slike-ext")){
            $router->get($path.'/image/{data}/{type}', [sprintf('AdminPanel\\Controllers\\%s', $controller), 'getImage']);
            $router->post($path.'/image/save/{data}/{type}', [sprintf('AdminPanel\\Controllers\\%s', $controller), 'saveImage']);
            $router->post($path.'/image/remove/{data}', [sprintf('AdminPanel\\Controllers\\%s', $controller), 'removeImage']);
        }

        if(str_contains($route['akcije'],"bulk")){
            $router->post($path.'/bulk-insert/{data}',[sprintf('AdminPanel\\Controllers\\%s', $controller), 'bulkInsert']);
            $router->get($path.'/bulk-insert/{data}/{guid}',[sprintf('AdminPanel\\Controllers\\%s', $controller), 'bulkInsertPage']);
        }

        if(str_contains($route['akcije'],"delete")){
            $router->post($path.'/remove', [sprintf('AdminPanel\\Controllers\\%s', $controller), 'removeData']);
        }
    }

    foreach ($staticRoutes as $route) {
        $method = "get"; // Assuming 'method' exists in the `admin_panel` table
        $path = $route['link'];               // Assuming 'path' column holds the URL path
        $controller = 'AdminController';   // Assuming 'controller' column holds the controller name
        $action = "index";           // Assuming 'action' column holds the method name

        // Register the route dynamically
        $router->$method($path, [sprintf('AdminPanel\\Controllers\\%s', $controller), $action]);
        
    }

}