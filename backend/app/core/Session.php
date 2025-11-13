<?php
/**
 * Session Class
 *
 * Handles session management with security features
 * Provides methods for session operations and user authentication
 *
 * @version 1.0.0
 */

class Session
{
    private $sessionLifetime;
    private $sessionName;

    /**
     * Constructor - initialize session settings
     */
    public function __construct()
    {
        $this->sessionLifetime = SESSION_LIFETIME ?? 3600; // 1 hour default
        $this->sessionName = 'school_session';

        // Only configure if session is not already active
        if (session_status() === PHP_SESSION_NONE) {
            $this->configureSession();
            $this->startSession();
        }
        $this->validateSession();
    }

    /**
     * Configure session security settings
     */
    private function configureSession()
    {
        // Set session cookie parameters
        session_name($this->sessionName);

        $cookieParams = session_get_cookie_params();
        session_set_cookie_params([
            'lifetime' => $this->sessionLifetime,
            'path' => '/',
            'domain' => $_SERVER['HTTP_HOST'] ?? '',
            'secure' => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Strict'
        ]);

        // Set session configuration
        ini_set('session.gc_maxlifetime', $this->sessionLifetime);
        ini_set('session.cookie_lifetime', $this->sessionLifetime);
        ini_set('session.use_strict_mode', 1);
        ini_set('session.use_cookies', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
        ini_set('session.hash_function', 'sha256');
    }

    /**
     * Start session with error handling
     */
    private function startSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            if (!session_start()) {
                throw new Exception('Failed to start session');
            }
        }
    }

    /**
     * Validate current session
     */
    private function validateSession()
    {
        // Regenerate session ID periodically for security
        if (!isset($_SESSION['created'])) {
            $_SESSION['created'] = time();
        } elseif (time() - $_SESSION['created'] > 300) { // Regenerate every 5 minutes
            session_regenerate_id(true);
            $_SESSION['created'] = time();
        }

        // Check session expiry
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $this->sessionLifetime) {
            $this->destroy();
            return;
        }

        $_SESSION['last_activity'] = time();

        // Validate user agent for additional security
        if (isset($_SESSION['user_agent'])) {
            if ($_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
                $this->destroy();
                return;
            }
        } else {
            $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
        }
    }

    /**
     * Set session variable
     */
    public function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Get session variable
     */
    public function get($key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Check if session variable exists
     */
    public function has($key)
    {
        return isset($_SESSION[$key]);
    }

    /**
     * Remove session variable
     */
    public function remove($key)
    {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    /**
     * Set user authentication data
     */
    public function setUser($userData)
    {
        $_SESSION['user_id'] = $userData['id'];
        $_SESSION['username'] = $userData['username'];
        $_SESSION['email'] = $userData['email'];
        $_SESSION['role_id'] = $userData['role_id'];
        $_SESSION['role_name'] = $userData['role_name'] ?? '';
        $_SESSION['authenticated'] = true;
        $_SESSION['login_time'] = time();
    }

    /**
     * Get current user data
     */
    public function getUser()
    {
        if (!$this->isAuthenticated()) {
            return null;
        }

        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'email' => $_SESSION['email'],
            'role_id' => $_SESSION['role_id'],
            'role_name' => $_SESSION['role_name'],
            'login_time' => $_SESSION['login_time']
        ];
    }

    /**
     * Check if user is authenticated
     */
    public function isAuthenticated()
    {
        return isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true;
    }

    /**
     * Check if user has specific role
     */
    public function hasRole($roleId)
    {
        return $this->isAuthenticated() && $_SESSION['role_id'] == $roleId;
    }

    /**
     * Check if user has any of the specified roles
     */
    public function hasAnyRole($roles)
    {
        if (!$this->isAuthenticated()) {
            return false;
        }

        return in_array($_SESSION['role_id'], (array) $roles);
    }

    /**
     * Set flash message
     */
    public function setFlash($type, $message)
    {
        $_SESSION['flash_messages'][] = [
            'type' => $type,
            'message' => $message,
            'timestamp' => time()
        ];
    }

    /**
     * Get flash messages
     */
    public function getFlashMessages()
    {
        $messages = $_SESSION['flash_messages'] ?? [];
        unset($_SESSION['flash_messages']);
        return $messages;
    }

    /**
     * Set temporary data that persists for one request
     */
    public function setTemp($key, $value)
    {
        $_SESSION['_temp'][$key] = $value;
    }

    /**
     * Get temporary data
     */
    public function getTemp($key, $default = null)
    {
        $value = $_SESSION['_temp'][$key] ?? $default;
        unset($_SESSION['_temp'][$key]);
        return $value;
    }

    /**
     * Store data for next request
     */
    public function keep($key)
    {
        if (isset($_SESSION['_temp'][$key])) {
            $_SESSION[$key] = $_SESSION['_temp'][$key];
        }
    }

    /**
     * Regenerate session ID
     */
    public function regenerateId()
    {
        session_regenerate_id(true);
    }

    /**
     * Destroy session
     */
    public function destroy()
    {
        // Clear session data
        $_SESSION = [];

        // Destroy session cookie
        if (isset($_COOKIE[$this->sessionName])) {
            setcookie($this->sessionName, '', time() - 3600, '/');
        }

        // Destroy session
        session_destroy();
    }

    /**
     * Logout user
     */
    public function logout()
    {
        $this->setFlash('success', 'You have been logged out successfully.');
        $this->destroy();
    }

    /**
     * Get session statistics
     */
    public function getStats()
    {
        return [
            'session_id' => session_id(),
            'created' => $_SESSION['created'] ?? null,
            'last_activity' => $_SESSION['last_activity'] ?? null,
            'lifetime' => $this->sessionLifetime,
            'is_authenticated' => $this->isAuthenticated(),
            'user_id' => $_SESSION['user_id'] ?? null,
            'role_id' => $_SESSION['role_id'] ?? null
        ];
    }

    /**
     * Clean up expired sessions (call periodically)
     */
    public function cleanup()
    {
        // This would be called by a cron job or scheduled task
        // For file-based sessions, PHP handles this automatically
        // For database sessions, implement custom cleanup logic here
    }
}