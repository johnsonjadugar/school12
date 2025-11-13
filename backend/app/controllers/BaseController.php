<?php
/**
 * Base Controller Class
 *
 * Provides common functionality for all controllers
 *
 * @version 1.0.0
 */

class BaseController
{
    protected $db;
    protected $session;
    protected $security;
    protected $validator;

    public function __construct()
    {
        // Initialize database connection lazily
        $this->db = null;
        $this->session = new Session();
        $this->security = new Security();
        $this->validator = new Validator();
    }

    /**
     * Get database instance (lazy loading)
     */
    protected function getDb()
    {
        if ($this->db === null) {
            $this->db = Database::getInstance();
        }
        return $this->db;
    }

    /**
     * Render view with data
     */
    protected function render($view, $data = [])
    {
        // Extract data to variables
        extract($data);

        // Include header
        include APP_PATH . '/views/layouts/header.php';

        // Include view
        include APP_PATH . '/views/' . $view . '.php';

        // Include footer
        include APP_PATH . '/views/layouts/footer.php';
    }

    /**
     * Render JSON response
     */
    protected function json($data, $statusCode = 200)
    {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }

    /**
     * Redirect to URL
     */
    protected function redirect($url, $statusCode = 302)
    {
        header('Location: ' . $url, true, $statusCode);
        exit;
    }

    /**
     * Check if request is AJAX
     */
    protected function isAjax()
    {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Get POST data
     */
    protected function getPostData()
    {
        return $_POST;
    }

    /**
     * Get GET data
     */
    protected function getQueryData()
    {
        return $_GET;
    }

    /**
     * Sanitize input data
     */
    protected function sanitize($data)
    {
        return $this->security->sanitize($data);
    }

    /**
     * Validate CSRF token
     */
    protected function validateCSRF($token = null)
    {
        $token = $token ?? ($_POST['csrf_token'] ?? '');
        return $this->security->validateCSRFToken($token);
    }

    /**
     * Generate CSRF token
     */
    protected function getCSRFToken()
    {
        return $this->security->getCSRFToken();
    }

    /**
     * Check if user is authenticated
     */
    protected function isAuthenticated()
    {
        return $this->session->isAuthenticated();
    }

    /**
     * Get current user
     */
    protected function getCurrentUser()
    {
        return $this->session->getUser();
    }

    /**
     * Check user role
     */
    protected function hasRole($roleId)
    {
        return $this->session->hasRole($roleId);
    }

    /**
     * Set flash message
     */
    protected function setFlash($type, $message)
    {
        $this->session->setFlash($type, $message);
    }

    /**
     * Get flash messages
     */
    protected function getFlashMessages()
    {
        return $this->session->getFlashMessages();
    }

    /**
     * Handle unauthorized access
     */
    protected function unauthorized($message = 'Unauthorized access')
    {
        if ($this->isAjax()) {
            $this->json(['error' => $message], 403);
        } else {
            $this->setFlash('error', $message);
            $this->redirect('/login');
        }
    }

    /**
     * Handle not found
     */
    protected function notFound($message = 'Page not found')
    {
        if ($this->isAjax()) {
            $this->json(['error' => $message], 404);
        } else {
            http_response_code(404);
            include APP_PATH . '/views/errors/404.php';
            exit;
        }
    }

    /**
     * Handle server error
     */
    protected function serverError($message = 'Internal server error')
    {
        if ($this->isAjax()) {
            $this->json(['error' => $message], 500);
        } else {
            http_response_code(500);
            include APP_PATH . '/views/errors/500.php';
            exit;
        }
    }
}