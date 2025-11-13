<?php
/**
 * File Upload Configuration
 *
 * Settings for file uploads and media management
 */

// Upload directories
define('UPLOAD_BASE_PATH', PUBLIC_PATH . '/uploads/');
define('UPLOAD_STUDENT_PHOTOS', UPLOAD_BASE_PATH . 'students/');
define('UPLOAD_TEACHER_PHOTOS', UPLOAD_BASE_PATH . 'teachers/');
define('UPLOAD_GALLERY', UPLOAD_BASE_PATH . 'gallery/');
define('UPLOAD_DOCUMENTS', UPLOAD_BASE_PATH . 'documents/');
define('UPLOAD_TEMP', UPLOAD_BASE_PATH . 'temp/');

// File size limits (in bytes)
define('MAX_UPLOAD_SIZE', MAX_FILE_SIZE);
define('MAX_STUDENT_PHOTO_SIZE', 2097152); // 2MB
define('MAX_TEACHER_PHOTO_SIZE', 2097152); // 2MB
define('MAX_GALLERY_IMAGE_SIZE', 5242880); // 5MB
define('MAX_DOCUMENT_SIZE', 10485760); // 10MB

// Image dimensions
define('STUDENT_PHOTO_MAX_WIDTH', 800);
define('STUDENT_PHOTO_MAX_HEIGHT', 800);
define('TEACHER_PHOTO_MAX_WIDTH', 800);
define('TEACHER_PHOTO_MAX_HEIGHT', 800);
define('GALLERY_IMAGE_MAX_WIDTH', 2048);
define('GALLERY_IMAGE_MAX_HEIGHT', 2048);

// Allowed file types
define('ALLOWED_STUDENT_PHOTO_TYPES', ['jpg', 'jpeg', 'png']);
define('ALLOWED_TEACHER_PHOTO_TYPES', ['jpg', 'jpeg', 'png']);
define('ALLOWED_GALLERY_TYPES', ['jpg', 'jpeg', 'png', 'gif']);
define('ALLOWED_DOCUMENT_TYPES', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt']);

// Image processing
define('IMAGE_PROCESSING_ENABLED', true);
define('IMAGE_QUALITY', 85);
define('CREATE_THUMBNAILS', true);
define('THUMBNAIL_WIDTH', 150);
define('THUMBNAIL_HEIGHT', 150);

// Upload security
define('UPLOAD_RENAME_FILES', true);
define('UPLOAD_CHECK_MIME_TYPE', true);
define('UPLOAD_SCAN_VIRUS', false); // Requires antivirus software
define('UPLOAD_MAX_FILES_PER_REQUEST', 10);

// File naming
define('UPLOAD_NAMING_STRATEGY', 'timestamp'); // timestamp, random, original
define('UPLOAD_PREFIX', '');
define('UPLOAD_SUFFIX', '');

// Cleanup settings
define('UPLOAD_CLEANUP_TEMP', true);
define('UPLOAD_TEMP_LIFETIME', 3600); // 1 hour
define('UPLOAD_MAX_STORAGE', 1073741824); // 1GB total

// CDN settings
define('UPLOAD_USE_CDN', false);
define('CDN_BASE_URL', '');
define('CDN_UPLOAD_ENABLED', false);

// Backup settings
define('UPLOAD_BACKUP_ENABLED', true);
define('UPLOAD_BACKUP_PATH', BACKUP_PATH . '/uploads/');

// Logging
define('UPLOAD_LOG_ENABLED', true);
define('UPLOAD_LOG_PATH', LOGS_PATH . '/uploads.log');

// Error messages
define('UPLOAD_ERROR_MESSAGES', [
    UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
    UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive',
    UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded',
    UPLOAD_ERR_NO_FILE => 'No file was uploaded',
    UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder',
    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
    UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload'
]);