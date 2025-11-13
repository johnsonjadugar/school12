<?php
/**
 * Database Configuration
 *
 * Database connection settings and related configurations
 */

// Database connection settings
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'school_management');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// Database options
define('DB_PERSISTENT', true);
define('DB_EMULATE_PREPARES', false);
define('DB_DEFAULT_FETCH_MODE', PDO::FETCH_ASSOC);

// Connection timeout
define('DB_CONNECT_TIMEOUT', 30);

// Database table prefixes (optional)
define('DB_PREFIX', '');

// Database backup settings
define('DB_BACKUP_PATH', BASE_PATH . '/database/backups/');
define('DB_BACKUP_RETENTION_DAYS', 30);

// Database maintenance settings
define('DB_MAINTENANCE_ENABLED', true);
define('DB_MAINTENANCE_INTERVAL', 86400); // 24 hours

// Query logging (for development)
define('DB_QUERY_LOGGING', defined('APP_DEBUG') ? APP_DEBUG : false);
define('DB_QUERY_LOG_PATH', defined('LOGS_PATH') ? LOGS_PATH . '/queries.log' : '');

// Database performance settings
define('DB_MAX_CONNECTIONS', 100);
define('DB_CONNECTION_POOL_SIZE', 10);

// Database security settings
define('DB_ALLOW_MULTIPLE_STATEMENTS', false);
define('DB_STRICT_MODE', true);

// Database migration settings
define('DB_MIGRATION_PATH', BASE_PATH . '/database/migrations/');
define('DB_MIGRATION_TABLE', 'migrations');

// Database seeding settings
define('DB_SEED_PATH', BASE_PATH . '/database/seeders/');