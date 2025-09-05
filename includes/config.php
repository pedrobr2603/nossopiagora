<?php
// config.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'autosocial_cars');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configurações do site
define('SITE_NAME', 'AutoSocial');
define('SITE_URL', 'http://localhost/autosocial');
define('UPLOAD_PATH', __DIR__ . '/uploads/');

// Iniciar sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Timezone
date_default_timezone_set('America/Sao_Paulo');
?>