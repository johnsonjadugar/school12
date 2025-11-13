<?php
/**
 * Email Configuration
 *
 * Email settings for notifications and communications
 */

// SMTP settings
define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.gmail.com');
define('SMTP_PORT', getenv('SMTP_PORT') ?: 587);
define('SMTP_USERNAME', getenv('SMTP_USERNAME') ?: '');
define('SMTP_PASSWORD', getenv('SMTP_PASSWORD') ?: '');
define('SMTP_ENCRYPTION', getenv('SMTP_ENCRYPTION') ?: 'tls'); // tls, ssl, or none

// Email settings
define('EMAIL_FROM_NAME', APP_NAME);
define('EMAIL_FROM_ADDRESS', getenv('EMAIL_FROM_ADDRESS') ?: 'noreply@school.com');
define('EMAIL_REPLY_TO', getenv('EMAIL_REPLY_TO') ?: 'support@school.com');

// Email templates
define('EMAIL_TEMPLATE_PATH', BASE_PATH . '/templates/emails/');
define('EMAIL_LOGO_PATH', ASSETS_PATH . '/images/logo.png');

// Email features
define('EMAIL_HTML_ENABLED', true);
define('EMAIL_QUEUE_ENABLED', false);
define('EMAIL_BATCH_SIZE', 50);

// Notification settings
define('EMAIL_STUDENT_ADMISSION', true);
define('EMAIL_FEE_REMINDER', true);
define('EMAIL_ATTENDANCE_ALERT', true);
define('EMAIL_EXAM_RESULTS', true);
define('EMAIL_EVENT_REMINDER', true);

// Email limits
define('EMAIL_DAILY_LIMIT', 1000);
define('EMAIL_HOURLY_LIMIT', 100);

// Email logging
define('EMAIL_LOG_ENABLED', true);
define('EMAIL_LOG_PATH', LOGS_PATH . '/emails.log');

// Test email settings
define('EMAIL_TEST_RECIPIENT', 'test@school.com');
define('EMAIL_TEST_SUBJECT', 'Test Email from ' . APP_NAME);