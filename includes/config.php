<?php
// Database configuration - PostgreSQL
define('DB_HOST', $_ENV['PGHOST'] ?? 'localhost');
define('DB_NAME', $_ENV['PGDATABASE'] ?? 'carconnect');
define('DB_USER', $_ENV['PGUSER'] ?? 'postgres');
define('DB_PASS', $_ENV['PGPASSWORD'] ?? '');
define('DB_PORT', $_ENV['PGPORT'] ?? '5432');

// Site configuration
define('SITE_NAME', 'CarConnect');
define('SITE_URL', 'http://localhost:5000');

// Upload configuration
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);

// Security
define('SESSION_LIFETIME', 3600 * 24); // 24 hours

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('UTC');

// Start output buffering
ob_start();
?>
