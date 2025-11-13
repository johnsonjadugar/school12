<?php
/**
 * Authentication Controller
 *
 * Handles user authentication, login, logout, and session management
 *
 * @version 1.0.0
 */

class AuthController
{
    private $db;
    private $session;
    private $security;
    private $validator;

    public function __construct()
    {
        $this->session = new Session();
        $this->security = new Security();
        $this->validator = new Validator();
        // Initialize database connection lazily
        $this->db = null;
    }

    /**
     * Get database instance (lazy loading)
     */
    private function getDb()
    {
        if ($this->db === null) {
            $this->db = Database::getInstance();
        }
        return $this->db;
    }

    /**
     * Show login form
     */
    public function showLogin()
    {
        // If already logged in, redirect to dashboard
        if ($this->session->isAuthenticated()) {
            $this->redirectToDashboard();
        }

        // Check database connection
        $dbError = null;
        try {
            $this->getDb();
        } catch (Exception $e) {
            $dbError = 'Database connection failed. Please set up the database first.';
        }

        // Generate CSRF token
        $csrfToken = $this->security->getCSRFToken();

        // Show login view
        $this->render('auth/login', [
            'csrf_token' => $csrfToken,
            'title' => 'Login - ' . APP_NAME,
            'db_error' => $dbError
        ]);
    }

    /**
     * Process login
     */
    public function login()
    {
        try {
            // Validate CSRF token
            if (!$this->security->validateCSRFToken($_POST['csrf_token'] ?? '')) {
                $this->session->setFlash('error', 'Security token expired. Please refresh the page and try again.');
                $this->redirect('/login');
                return;
            }

            // Get and validate input
            $data = [
                'username' => trim($_POST['username'] ?? ''),
                'password' => $_POST['password'] ?? '',
                'remember' => isset($_POST['remember'])
            ];

            $this->validator->setData($data);
            $this->validator->setRules([
                'username' => 'required|min:3|max:50',
                'password' => 'required|min:6'
            ]);

            if (!$this->validator->validate()) {
                $errors = $this->validator->getErrors();
                $this->session->setFlash('error', 'Please check your username and password.');
                $this->redirect('/login');
                return;
            }

            // Check brute force protection
            if ($this->isBruteForceBlocked($data['username'])) {
                $this->session->setFlash('error', 'Too many failed login attempts. Please try again later.');
                $this->redirect('/login');
                return;
            }

            // Authenticate user
            $user = $this->authenticateUser($data['username'], $data['password']);

            if (!$user) {
                $this->recordFailedLogin($data['username']);
                $this->session->setFlash('error', 'Invalid username or password.');
                $this->redirect('/login');
                return;
            }

            // Check if user is active
            if (!$user['is_active']) {
                $this->session->setFlash('error', 'Your account has been deactivated. Please contact administrator.');
                $this->redirect('/login');
                return;
            }

            // Set user session
            $userData = [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role_id' => $user['role_id'],
                'role_name' => $user['role_name'] ?? $this->getRoleName($user['role_id'])
            ];

            $this->session->setUser($userData);

            // Update last login (optional - don't fail if DB not available)
            try {
                $this->updateLastLogin($user['id']);
            } catch (Exception $e) {
                error_log('Failed to update last login: ' . $e->getMessage());
            }

            // Clear failed login attempts
            $this->clearFailedLogins($data['username']);

            // Log successful login (optional)
            try {
                $this->security->logSecurityEvent('login_successful', [
                    'user_id' => $user['id'],
                    'username' => $user['username']
                ]);
            } catch (Exception $e) {
                error_log('Failed to log login event: ' . $e->getMessage());
            }

            // Redirect to appropriate dashboard
            $this->redirectToDashboard();

        } catch (Exception $e) {
            error_log('Login error: ' . $e->getMessage());
            $this->session->setFlash('error', 'Login failed. Please check your database connection and try again.');
            $this->redirect('/login');
        }
    }

    /**
     * Logout user
     */
    public function logout()
    {
        $user = $this->session->getUser();

        if ($user) {
            // Log logout event
            $this->security->logSecurityEvent('logout', [
                'user_id' => $user['id'],
                'username' => $user['username']
            ]);
        }

        $this->session->logout();
        $this->redirect('/login');
    }

    /**
     * Show forgot password form
     */
    public function showForgotPassword()
    {
        $csrfToken = $this->security->getCSRFToken();

        $this->render('auth/forgot_password', [
            'csrf_token' => $csrfToken,
            'title' => 'Forgot Password - ' . APP_NAME
        ]);
    }

    /**
     * Process forgot password
     */
    public function forgotPassword()
    {
        try {
            // Validate CSRF token
            if (!$this->security->validateCSRFToken($_POST['csrf_token'] ?? '')) {
                throw new Exception('Invalid security token');
            }

            $email = trim($_POST['email'] ?? '');

            $this->validator->setData(['email' => $email]);
            $this->validator->setRules(['email' => 'required|email']);

            if (!$this->validator->validate()) {
                $errors = $this->validator->getErrors();
                return $this->showForgotPasswordWithErrors($errors);
            }

            // Check if email exists
            $user = $this->getUserByEmail($email);

            if ($user) {
                // Generate reset token
                $resetToken = $this->security->generatePasswordResetToken();
                $resetExpires = date('Y-m-d H:i:s', time() + 3600); // 1 hour

                // Save reset token
                $this->savePasswordResetToken($user['id'], $resetToken, $resetExpires);

                // Send reset email (placeholder)
                $this->sendPasswordResetEmail($email, $resetToken);

                $this->session->setFlash('success', 'Password reset instructions have been sent to your email.');
            } else {
                // Don't reveal if email exists or not for security
                $this->session->setFlash('success', 'If an account with that email exists, password reset instructions have been sent.');
            }

            $this->redirect('/login');

        } catch (Exception $e) {
            error_log('Forgot password error: ' . $e->getMessage());
            $this->session->setFlash('error', 'An error occurred. Please try again.');
            return $this->showForgotPassword();
        }
    }

    /**
     * Show reset password form
     */
    public function showResetPassword($token = null)
    {
        if (!$token) {
            $this->session->setFlash('error', 'Invalid password reset link.');
            $this->redirect('/login');
        }

        // Verify token
        $user = $this->verifyResetToken($token);

        if (!$user) {
            $this->session->setFlash('error', 'Invalid or expired password reset link.');
            $this->redirect('/login');
        }

        $csrfToken = $this->security->getCSRFToken();

        $this->render('auth/reset_password', [
            'csrf_token' => $csrfToken,
            'token' => $token,
            'title' => 'Reset Password - ' . APP_NAME
        ]);
    }

    /**
     * Process reset password
     */
    public function resetPassword()
    {
        try {
            // Validate CSRF token
            if (!$this->security->validateCSRFToken($_POST['csrf_token'] ?? '')) {
                throw new Exception('Invalid security token');
            }

            $data = [
                'token' => $_POST['token'] ?? '',
                'password' => $_POST['password'] ?? '',
                'password_confirm' => $_POST['password_confirm'] ?? ''
            ];

            $this->validator->setData($data);
            $this->validator->setRules([
                'token' => 'required',
                'password' => 'required|min:8|confirmed',
                'password_confirm' => 'required'
            ]);

            if (!$this->validator->validate()) {
                $errors = $this->validator->getErrors();
                return $this->showResetPasswordWithErrors($data['token'], $errors);
            }

            // Verify token and get user
            $user = $this->verifyResetToken($data['token']);

            if (!$user) {
                $this->session->setFlash('error', 'Invalid or expired password reset link.');
                $this->redirect('/login');
            }

            // Update password
            $hashedPassword = $this->security->hashPassword($data['password']);
            $this->updateUserPassword($user['id'], $hashedPassword);

            // Clear reset token
            $this->clearPasswordResetToken($user['id']);

            // Log password change
            $this->security->logSecurityEvent('password_reset', [
                'user_id' => $user['id'],
                'username' => $user['username']
            ]);

            $this->session->setFlash('success', 'Password has been reset successfully. Please login with your new password.');
            $this->redirect('/login');

        } catch (Exception $e) {
            error_log('Reset password error: ' . $e->getMessage());
            $this->session->setFlash('error', 'An error occurred. Please try again.');
            return $this->showResetPassword($data['token'] ?? null);
        }
    }

    // ===========================================
    // PRIVATE METHODS
    // ===========================================

    /**
     * Authenticate user credentials
     */
    private function authenticateUser($username, $password)
    {
        try {
            $sql = "SELECT u.*, r.name as role_name
                    FROM users u
                    LEFT JOIN user_roles r ON u.role_id = r.id
                    WHERE u.username = ? OR u.email = ?";

            $result = $this->getDb()->query($sql)
                                   ->bind(1, $username)
                                   ->bind(2, $username)
                                   ->single();

            if ($result && $this->security->verifyPassword($password, $result['password'])) {
                return $result;
            }

            return false;
        } catch (Exception $e) {
            error_log('Database error during authentication: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get role name by ID
     */
    private function getRoleName($roleId)
    {
        $result = $this->getDb()->query("SELECT name FROM user_roles WHERE id = ?")
                               ->bind(1, $roleId)
                               ->single();

        return $result ? $result['name'] : 'Unknown';
    }

    /**
     * Update user's last login
     */
    private function updateLastLogin($userId)
    {
        $this->getDb()->query("UPDATE users SET last_login = NOW() WHERE id = ?")
                     ->bind(1, $userId)
                     ->execute();
    }

    /**
     * Check if brute force protection is active
     */
    private function isBruteForceBlocked($username)
    {
        // Simple implementation - in production, use more sophisticated tracking
        $attempts = $this->session->get('failed_login_attempts', 0);
        $lastAttempt = $this->session->get('last_failed_attempt', 0);

        // Reset counter if enough time has passed
        if (time() - $lastAttempt > BRUTE_FORCE_RESET_TIME) {
            $this->session->remove('failed_login_attempts');
            $this->session->remove('last_failed_attempt');
            return false;
        }

        return $attempts >= BRUTE_FORCE_MAX_ATTEMPTS;
    }

    /**
     * Record failed login attempt
     */
    private function recordFailedLogin($username)
    {
        $attempts = $this->session->get('failed_login_attempts', 0) + 1;
        $this->session->set('failed_login_attempts', $attempts);
        $this->session->set('last_failed_attempt', time());

        // Log security event
        $this->security->logSecurityEvent('failed_login_attempt', [
            'username' => $username,
            'attempts' => $attempts,
            'ip' => $this->security->getClientIP()
        ]);
    }

    /**
     * Clear failed login attempts
     */
    private function clearFailedLogins($username)
    {
        $this->session->remove('failed_login_attempts');
        $this->session->remove('last_failed_attempt');
    }

    /**
     * Redirect to appropriate dashboard based on role
     */
    private function redirectToDashboard()
    {
        $user = $this->session->getUser();

        switch ($user['role_id']) {
            case 1: // Admin
                $this->redirect('/admin/dashboard');
                break;
            case 2: // Teacher
                $this->redirect('/teacher/dashboard');
                break;
            case 3: // Student
                $this->redirect('/student/dashboard');
                break;
            case 4: // Cashier
                $this->redirect('/cashier/dashboard');
                break;
            case 5: // Parent
                $this->redirect('/parent/dashboard');
                break;
            default:
                $this->redirect('/login');
        }
    }

    /**
     * Get user by email
     */
    private function getUserByEmail($email)
    {
        return $this->getDb()->query("SELECT * FROM users WHERE email = ?")
                            ->bind(1, $email)
                            ->single();
    }

    /**
     * Save password reset token
     */
    private function savePasswordResetToken($userId, $token, $expires)
    {
        $this->getDb()->query("UPDATE users SET password_reset_token = ?, password_reset_expires = ? WHERE id = ?")
                     ->bind(1, $token)
                     ->bind(2, $expires)
                     ->bind(3, $userId)
                     ->execute();
    }

    /**
     * Verify reset token
     */
    private function verifyResetToken($token)
    {
        $result = $this->getDb()->query("SELECT * FROM users WHERE password_reset_token = ? AND password_reset_expires > NOW()")
                               ->bind(1, $token)
                               ->single();

        return $result ?: false;
    }

    /**
     * Update user password
     */
    private function updateUserPassword($userId, $password)
    {
        $this->getDb()->query("UPDATE users SET password = ? WHERE id = ?")
                     ->bind(1, $password)
                     ->bind(2, $userId)
                     ->execute();
    }

    /**
     * Clear password reset token
     */
    private function clearPasswordResetToken($userId)
    {
        $this->getDb()->query("UPDATE users SET password_reset_token = NULL, password_reset_expires = NULL WHERE id = ?")
                     ->bind(1, $userId)
                     ->execute();
    }

    /**
     * Send password reset email (placeholder)
     */
    private function sendPasswordResetEmail($email, $token)
    {
        // TODO: Implement actual email sending
        // For now, just log the reset link
        error_log("Password reset link for $email: " . APP_URL . "/reset-password/$token");
    }

    /**
     * Render view with data
     */
    private function render($view, $data = [])
    {
        // Extract data to variables
        extract($data);

        // Include auth header
        include APP_PATH . '/views/layouts/auth_header.php';

        // Include view
        include APP_PATH . '/views/' . $view . '.php';

        // Include auth footer
        include APP_PATH . '/views/layouts/auth_footer.php';
    }

    /**
     * Show login form with errors
     */
    private function showLoginWithErrors($errors)
    {
        $csrfToken = $this->security->getCSRFToken();

        $this->render('auth/login', [
            'csrf_token' => $csrfToken,
            'errors' => $errors,
            'old_input' => $_POST,
            'title' => 'Login - ' . APP_NAME
        ]);
    }

    /**
     * Show forgot password form with errors
     */
    private function showForgotPasswordWithErrors($errors)
    {
        $csrfToken = $this->security->getCSRFToken();

        $this->render('auth/forgot_password', [
            'csrf_token' => $csrfToken,
            'errors' => $errors,
            'old_input' => $_POST,
            'title' => 'Forgot Password - ' . APP_NAME
        ]);
    }

    /**
     * Show reset password form with errors
     */
    private function showResetPasswordWithErrors($token, $errors)
    {
        $csrfToken = $this->security->getCSRFToken();

        $this->render('auth/reset_password', [
            'csrf_token' => $csrfToken,
            'token' => $token,
            'errors' => $errors,
            'title' => 'Reset Password - ' . APP_NAME
        ]);
    }

    /**
     * Redirect to URL
     */
    private function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }
}