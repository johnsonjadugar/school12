<?php
/**
 * Security Configuration
 *
 * Security-related settings and constants
 */

// Encryption settings
define('ENCRYPTION_KEY', getenv('ENCRYPTION_KEY') ?: 'your-32-character-encryption-key-here');
define('ENCRYPTION_METHOD', 'AES-256-CBC');
define('HASH_ALGORITHM', 'sha256');

// CSRF protection
define('CSRF_TOKEN_NAME', 'csrf_token');
define('CSRF_TOKEN_LENGTH', 32);
define('CSRF_TOKEN_LIFETIME', 3600); // 1 hour

// Password hashing
define('PASSWORD_ALGORITHM', PASSWORD_ARGON2ID);
define('PASSWORD_OPTIONS', [
    'memory_cost' => 65536,
    'time_cost' => 4,
    'threads' => 3
]);

// Rate limiting
define('RATE_LIMIT_MAX_REQUESTS', 100);
define('RATE_LIMIT_TIME_WINDOW', 3600); // 1 hour
define('RATE_LIMIT_BLOCK_DURATION', 900); // 15 minutes

// Brute force protection
define('BRUTE_FORCE_MAX_ATTEMPTS', 5);
define('BRUTE_FORCE_LOCKOUT_TIME', 900); // 15 minutes
define('BRUTE_FORCE_RESET_TIME', 3600); // 1 hour

// Session security
define('SESSION_REGENERATE_FREQUENCY', 300); // 5 minutes
define('SESSION_MAX_IDLE_TIME', SESSION_LIFETIME);
define('SESSION_MAX_LIFETIME', 86400); // 24 hours

// Input validation
define('MAX_INPUT_LENGTH', 10000);
define('MAX_FIELD_LENGTH', 255);
define('SANITIZE_HTML', true);
define('ALLOW_HTML_TAGS', '<p><br><strong><em><u><h1><h2><h3><h4><h5><h6><ul><ol><li><a>');

// File upload security
define('MAX_FILE_SIZE_SECURITY', MAX_FILE_SIZE);
define('ALLOWED_MIME_TYPES', [
    'image/jpeg',
    'image/png',
    'image/gif',
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'application/vnd.ms-excel',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
]);
define('FILE_NAME_MAX_LENGTH', 255);
define('SECURE_FILE_NAMES', true);

// SQL injection prevention
define('USE_PREPARED_STATEMENTS', true);
define('ESCAPE_STRINGS', true);

// XSS prevention
define('AUTO_ESCAPE_OUTPUT', true);
define('CONTENT_SECURITY_POLICY', "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'");

// CORS settings
define('CORS_ALLOWED_ORIGINS', ['http://localhost', 'https://localhost']);
define('CORS_ALLOWED_METHODS', ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS']);
define('CORS_ALLOWED_HEADERS', ['Content-Type', 'Authorization', 'X-Requested-With']);
define('CORS_ALLOW_CREDENTIALS', true);

// Security headers
define('SECURITY_HEADERS', [
    'X-Frame-Options' => 'DENY',
    'X-Content-Type-Options' => 'nosniff',
    'X-XSS-Protection' => '1; mode=block',
    'Referrer-Policy' => 'strict-origin-when-cross-origin',
    'Permissions-Policy' => 'geolocation=(), microphone=(), camera=()'
]);

// Audit logging
define('AUDIT_LOG_ENABLED', true);
define('AUDIT_LOG_LEVEL', 'all'); // all, security, errors, changes
define('AUDIT_LOG_RETENTION_DAYS', 365);

// Two-factor authentication
define('TFA_ENABLED', false);
define('TFA_METHOD', 'totp'); // totp, sms, email
define('TFA_CODE_LENGTH', 6);
define('TFA_CODE_LIFETIME', 300); // 5 minutes

// API security
define('API_KEY_LENGTH', 64);
define('API_REQUEST_TIMEOUT', 30);
define('API_MAX_REQUEST_SIZE', 1048576); // 1MB

// SSL/TLS settings
define('REQUIRE_SSL', false);
define('SSL_CERT_PATH', '');
define('SSL_KEY_PATH', '');

// Security monitoring
define('SECURITY_MONITORING_ENABLED', true);
define('FAILED_LOGIN_THRESHOLD', 5);
define('SUSPICIOUS_ACTIVITY_THRESHOLD', 10);

// Data encryption
define('ENCRYPT_SENSITIVE_DATA', true);
define('ENCRYPTION_FIELDS', ['password', 'email', 'phone', 'address']);

// Backup security
define('BACKUP_ENCRYPTION_ENABLED', true);
define('BACKUP_ENCRYPTION_KEY', ENCRYPTION_KEY);

// Maintenance security
define('MAINTENANCE_BYPASS_KEY', 'maintenance_bypass_123');
define('MAINTENANCE_IP_WHITELIST', []);

// Error handling
define('DISPLAY_ERRORS', APP_DEBUG);
define('LOG_ERRORS', true);
define('ERROR_LOG_PATH', LOGS_PATH . '/errors.log');
define('ERROR_REPORTING_LEVEL', APP_DEBUG ? E_ALL : E_ERROR | E_PARSE);

// Security notifications
define('SECURITY_EMAIL_NOTIFICATIONS', true);
define('SECURITY_EMAIL_RECIPIENTS', ['admin@school.com']);
define('NOTIFY_FAILED_LOGINS', true);
define('NOTIFY_SUSPICIOUS_ACTIVITY', true);
define('NOTIFY_SECURITY_BREACHES', true);