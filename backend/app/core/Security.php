<?php
/**
 * Security Class
 *
 * Handles security-related operations including CSRF protection,
 * input sanitization, encryption, and security utilities
 *
 * @version 1.0.0
 */

class Security
{
    private static $csrfToken = null;

    /**
     * Generate CSRF token
     */
    public function generateCSRFToken()
    {
        if (self::$csrfToken === null) {
            if (empty($_SESSION['csrf_token'])) {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            }
            self::$csrfToken = $_SESSION['csrf_token'];
        }
        return self::$csrfToken;
    }

    /**
     * Validate CSRF token
     */
    public function validateCSRFToken($token)
    {
        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Get CSRF token for forms
     */
    public function getCSRFToken()
    {
        return $this->generateCSRFToken();
    }

    /**
     * Sanitize input data
     */
    public function sanitize($data)
    {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = $this->sanitize($value);
            }
            return $data;
        }

        // Remove null bytes
        $data = str_replace(chr(0), '', $data);

        // Convert special characters to HTML entities
        return htmlspecialchars($data, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Sanitize for database queries
     */
    public function sanitizeForDB($data)
    {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = $this->sanitizeForDB($value);
            }
            return $data;
        }

        return trim(strip_tags($data));
    }

    /**
     * Validate email address
     */
    public function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Hash password
     */
    public function hashPassword($password)
    {
        return password_hash($password, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536,
            'time_cost' => 4,
            'threads' => 3
        ]);
    }

    /**
     * Verify password
     */
    public function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }

    /**
     * Generate secure random string
     */
    public function generateRandomString($length = 32)
    {
        return bin2hex(random_bytes($length / 2));
    }

    /**
     * Generate password reset token
     */
    public function generatePasswordResetToken()
    {
        return $this->generateRandomString(64);
    }

    /**
     * Encrypt data
     */
    public function encrypt($data, $key = null)
    {
        if ($key === null) {
            $key = ENCRYPTION_KEY;
        }

        $iv = random_bytes(16);
        $encrypted = openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);

        return base64_encode($iv . $encrypted);
    }

    /**
     * Decrypt data
     */
    public function decrypt($data, $key = null)
    {
        if ($key === null) {
            $key = ENCRYPTION_KEY;
        }

        $data = base64_decode($data);
        $iv = substr($data, 0, 16);
        $encrypted = substr($data, 16);

        return openssl_decrypt($encrypted, 'AES-256-CBC', $key, 0, $iv);
    }

    /**
     * Check if request is HTTPS
     */
    public function isHTTPS()
    {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || $_SERVER['SERVER_PORT'] == 443;
    }

    /**
     * Get client IP address
     */
    public function getClientIP()
    {
        $ipHeaders = [
            'HTTP_CF_CONNECTING_IP',
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        ];

        foreach ($ipHeaders as $header) {
            if (!empty($_SERVER[$header])) {
                $ip = $_SERVER[$header];
                // Handle comma-separated IPs (like X-Forwarded-For)
                if (strpos($ip, ',') !== false) {
                    $ip = trim(explode(',', $ip)[0]);
                }
                // Validate IP
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }

        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    /**
     * Rate limiting check
     */
    public function checkRateLimit($key, $maxRequests = 100, $timeWindow = 3600)
    {
        $cacheKey = 'rate_limit_' . md5($key . $this->getClientIP());

        // Simple file-based rate limiting (in production, use Redis or similar)
        $cacheFile = sys_get_temp_dir() . '/' . $cacheKey . '.cache';

        $currentTime = time();
        $requests = [];

        if (file_exists($cacheFile)) {
            $requests = json_decode(file_get_contents($cacheFile), true) ?: [];
            // Remove old requests outside the time window
            $requests = array_filter($requests, function($timestamp) use ($currentTime, $timeWindow) {
                return ($currentTime - $timestamp) < $timeWindow;
            });
        }

        // Check if limit exceeded
        if (count($requests) >= $maxRequests) {
            return false;
        }

        // Add current request
        $requests[] = $currentTime;

        // Save to cache
        file_put_contents($cacheFile, json_encode($requests));

        return true;
    }

    /**
     * Log security event
     */
    public function logSecurityEvent($event, $details = [])
    {
        $logData = [
            'timestamp' => date('Y-m-d H:i:s'),
            'event' => $event,
            'ip' => $this->getClientIP(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'details' => $details
        ];

        $logFile = LOGS_PATH . '/security.log';
        $logMessage = json_encode($logData) . PHP_EOL;

        error_log($logMessage, 3, $logFile);
    }

    /**
     * Check for suspicious activity
     */
    public function detectSuspiciousActivity()
    {
        $suspicious = false;
        $reasons = [];

        // Check for SQL injection patterns
        $sqlPatterns = ['/\bunion\b/i', '/\bselect\b/i', '/\binsert\b/i', '/\bupdate\b/i', '/\bdelete\b/i', '/\bdrop\b/i'];
        foreach ($_REQUEST as $key => $value) {
            if (is_string($value)) {
                foreach ($sqlPatterns as $pattern) {
                    if (preg_match($pattern, $value)) {
                        $suspicious = true;
                        $reasons[] = 'Potential SQL injection in ' . $key;
                        break;
                    }
                }
            }
        }

        // Check for XSS patterns
        $xssPatterns = ['/<script/i', '/javascript:/i', '/on\w+\s*=/i'];
        foreach ($_REQUEST as $key => $value) {
            if (is_string($value)) {
                foreach ($xssPatterns as $pattern) {
                    if (preg_match($pattern, $value)) {
                        $suspicious = true;
                        $reasons[] = 'Potential XSS in ' . $key;
                        break;
                    }
                }
            }
        }

        if ($suspicious) {
            $this->logSecurityEvent('suspicious_activity_detected', [
                'reasons' => $reasons,
                'request_data' => $_REQUEST
            ]);
        }

        return $suspicious;
    }

    /**
     * Generate secure file upload path
     */
    public function generateSecureFileName($originalName)
    {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];

        if (!in_array($extension, $allowedExtensions)) {
            throw new Exception('File type not allowed');
        }

        return $this->generateRandomString(16) . '.' . $extension;
    }

    /**
     * Validate file upload
     */
    public function validateFileUpload($file)
    {
        // Check if file was uploaded
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        // Check file size
        if ($file['size'] > MAX_FILE_SIZE) {
            return false;
        }

        // Check MIME type
        $allowedMimes = [
            'image/jpeg', 'image/png', 'image/gif',
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        ];

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $allowedMimes)) {
            return false;
        }

        return true;
    }
}