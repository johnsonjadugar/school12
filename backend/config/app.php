<?php
/**
 * Application Configuration
 *
 * General application settings and environment configurations
 */

// Application basic settings
define('APP_NAME', 'School Management System');
define('APP_VERSION', '1.0.0');
define('APP_ENV', getenv('APP_ENV') ?: 'development');
define('APP_DEBUG', APP_ENV === 'development');
define('APP_URL', getenv('APP_URL') ?: 'http://localhost');
define('APP_TIMEZONE', getenv('APP_TIMEZONE') ?: 'Asia/Kolkata');

// Application paths
if (!defined('BASE_PATH')) define('BASE_PATH', dirname(__DIR__, 2));
if (!defined('APP_PATH')) define('APP_PATH', BASE_PATH . '/backend/app');
if (!defined('CONFIG_PATH')) define('CONFIG_PATH', BASE_PATH . '/backend/config');
if (!defined('PUBLIC_PATH')) define('PUBLIC_PATH', BASE_PATH . '/backend/public');
if (!defined('ASSETS_PATH')) define('ASSETS_PATH', BASE_PATH . '/assets');
if (!defined('LOGS_PATH')) define('LOGS_PATH', BASE_PATH . '/backend/logs');
if (!defined('UPLOAD_PATH')) define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');
if (!defined('TEMP_PATH')) define('TEMP_PATH', sys_get_temp_dir() . '/school_management');

// Application features
define('FEATURE_REGISTRATION', true);
define('FEATURE_EMAIL_NOTIFICATIONS', true);
define('FEATURE_SMS_NOTIFICATIONS', false);
define('FEATURE_API_ACCESS', true);
define('FEATURE_FILE_UPLOADS', true);
define('FEATURE_BACKUP', true);

// Pagination settings
define('DEFAULT_PER_PAGE', 25);
define('MAX_PER_PAGE', 100);

// Date and time formats
define('DATE_FORMAT', 'd/m/Y');
define('TIME_FORMAT', 'H:i:s');
define('DATETIME_FORMAT', 'd/m/Y H:i:s');
define('MYSQL_DATE_FORMAT', 'Y-m-d');
define('MYSQL_DATETIME_FORMAT', 'Y-m-d H:i:s');

// Language and localization
define('DEFAULT_LANGUAGE', 'en');
define('SUPPORTED_LANGUAGES', ['en', 'hi']);
define('LOCALE', 'en_US');

// Cache settings
define('CACHE_ENABLED', true);
define('CACHE_DRIVER', 'file'); // file, redis, memcached
define('CACHE_TTL', 3600); // 1 hour
define('CACHE_PATH', TEMP_PATH . '/cache');

// Logging settings
define('LOG_LEVEL', APP_DEBUG ? 'debug' : 'error');
define('LOG_MAX_SIZE', 10485760); // 10MB
define('LOG_MAX_FILES', 5);

// Maintenance mode
define('MAINTENANCE_MODE', false);
define('MAINTENANCE_MESSAGE', 'The system is currently under maintenance. Please try again later.');

// API settings
define('API_VERSION', 'v1');
define('API_RATE_LIMIT', 1000); // requests per hour
define('API_KEY_REQUIRED', false);

// Security settings
define('PASSWORD_MIN_LENGTH', 8);
define('PASSWORD_REQUIRE_UPPERCASE', true);
define('PASSWORD_REQUIRE_LOWERCASE', true);
define('PASSWORD_REQUIRE_NUMBERS', true);
define('PASSWORD_REQUIRE_SYMBOLS', false);

// Session settings
define('SESSION_LIFETIME', 3600); // 1 hour
define('SESSION_NAME', 'school_session');
define('SESSION_SECURE', isset($_SERVER['HTTPS']));
define('SESSION_HTTPONLY', true);
define('SESSION_SAMESITE', 'Strict');

// Cookie settings
define('COOKIE_PREFIX', 'school_');
define('COOKIE_DOMAIN', '');
define('COOKIE_PATH', '/');
define('COOKIE_SECURE', isset($_SERVER['HTTPS']));
define('COOKIE_HTTPONLY', true);

// File upload settings
define('MAX_FILE_SIZE', 10485760); // 10MB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx']);
define('UPLOAD_MAX_WIDTH', 2048);
define('UPLOAD_MAX_HEIGHT', 2048);

// Email settings (configured in email.php)
define('EMAIL_FROM_NAME', APP_NAME);
define('EMAIL_FROM_ADDRESS', 'noreply@school.com');

// Report settings
define('REPORT_PATH', BASE_PATH . '/reports');
define('REPORT_RETENTION_DAYS', 90);

// Backup settings
define('BACKUP_PATH', BASE_PATH . '/backup');
define('BACKUP_RETENTION_DAYS', 30);
define('AUTO_BACKUP_ENABLED', true);
define('AUTO_BACKUP_TIME', '02:00'); // 2 AM

// Performance settings
define('ENABLE_GZIP', true);
define('ENABLE_MINIFICATION', true);
define('ENABLE_CDN', false);
define('CDN_URL', '');

// Third-party integrations
define('GOOGLE_ANALYTICS_ID', '');
define('RECAPTCHA_SITE_KEY', '');
define('RECAPTCHA_SECRET_KEY', '');
define('SMS_GATEWAY_API_KEY', '');

// Development settings
if (APP_DEBUG) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(E_ERROR | E_PARSE);
}

// Set timezone
date_default_timezone_set(APP_TIMEZONE);

// Set locale
setlocale(LC_ALL, LOCALE);