<?php
/**
 * School Management System - Main Entry Point
 *
 * This file serves as the main entry point for the School Management System.
 * It initializes the application, handles routing, and dispatches requests
 * to the appropriate controllers based on the MVC architecture.
 *
 * @version 1.0.0
 * @author School Management System Team
 */

// Define application constants
define('ROOT_PATH', __DIR__);
define('APP_PATH', ROOT_PATH . '/backend/app');
define('CONFIG_PATH', ROOT_PATH . '/backend/config');
define('PUBLIC_PATH', ROOT_PATH . '/backend/public');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include autoloader or manual class loading
require_once APP_PATH . '/core/Database.php';
require_once APP_PATH . '/core/Router.php';
require_once APP_PATH . '/core/Security.php';
require_once APP_PATH . '/core/Session.php';
require_once APP_PATH . '/core/Validator.php';

// Load configuration
require_once CONFIG_PATH . '/app.php';
require_once CONFIG_PATH . '/database.php';
require_once CONFIG_PATH . '/security.php';

// Handle the request
try {
    // Include controllers
    require_once APP_PATH . '/controllers/PublicController.php';
    require_once APP_PATH . '/controllers/AuthController.php';
    require_once APP_PATH . '/controllers/AdminController.php';

    // Initialize core components
    $database = Database::getInstance();
    $router = new Router();
    $security = new Security();
    $session = new Session();
    $validator = new Validator();

    // Set up routes
    setupRoutes($router);
    // Get the current URI and method
    $uri = $_SERVER['REQUEST_URI'];
    $method = $_SERVER['REQUEST_METHOD'];

    // Remove query string from URI
    $uri = parse_url($uri, PHP_URL_PATH);

    // Remove base path if application is in subdirectory
    $basePath = '/'; // Adjust if needed
    if (strpos($uri, $basePath) === 0) {
        $uri = substr($uri, strlen($basePath));
    }

    // Remove trailing slash
    $uri = rtrim($uri, '/');

    // Ensure URI starts with /
    if (!empty($uri) && $uri[0] !== '/') {
        $uri = '/' . $uri;
    }

    // Default to homepage if empty
    if (empty($uri)) {
        $uri = '/';
    }

    // Route the request
    $router->dispatch($uri, $method);

} catch (Exception $e) {
    // Handle exceptions
    error_log('Application Error: ' . $e->getMessage());

    // Show error page
    if (APP_DEBUG) {
        echo '<h1>Error</h1><pre>' . $e->getMessage() . '</pre>';
    } else {
        http_response_code(500);
        include APP_PATH . '/views/errors/500.php';
    }
}

/**
 * Set up application routes
 */
function setupRoutes($router) {
    // Public routes
    $router->get('/', 'PublicController@homepage');
    $router->get('/about', 'PublicController@about');
    $router->get('/courses', 'PublicController@courses');
    $router->get('/events', 'PublicController@events');
    $router->get('/gallery', 'PublicController@gallery');
    $router->get('/contact', 'PublicController@contact');

    // Authentication routes
    $router->get('/login', 'AuthController@showLogin');
    $router->post('/login', 'AuthController@login');
    $router->get('/logout', 'AuthController@logout');
    $router->get('/forgot-password', 'AuthController@showForgotPassword');
    $router->post('/forgot-password', 'AuthController@forgotPassword');
    $router->get('/reset-password/{token}', 'AuthController@showResetPassword');
    $router->post('/reset-password', 'AuthController@resetPassword');

    // Admin routes (protected)
    $router->get('/admin/dashboard', 'AdminController@dashboard');

    // Student CRUD routes
    $router->get('/admin/students', 'AdminController@students');
    $router->get('/admin/students/create', 'AdminController@createStudent');
    $router->post('/admin/students', 'AdminController@storeStudent');
    $router->get('/admin/students/{id}', 'AdminController@showStudent');
    $router->get('/admin/students/{id}/edit', 'AdminController@editStudent');
    $router->post('/admin/students/{id}', 'AdminController@updateStudent');
    $router->post('/admin/students/{id}/delete', 'AdminController@destroyStudent');

    $router->get('/admin/teachers', 'AdminController@teachers');
    $router->get('/admin/classes', 'AdminController@classes');
    $router->get('/admin/attendance', 'AdminController@attendance');
    $router->get('/admin/exams', 'AdminController@exams');
    $router->get('/admin/fees', 'AdminController@fees');
    $router->get('/admin/events', 'AdminController@events');
    $router->get('/admin/gallery', 'AdminController@gallery');
    $router->get('/admin/reports', 'AdminController@reports');
    $router->get('/admin/settings', 'AdminController@settings');
    $router->get('/admin/search', 'AdminController@search');
}