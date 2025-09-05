<?php
// Configurações do banco de dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'nossopiagora');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configurações do site
define('SITE_URL', 'http://localhost/AutoSocial');
define('SITE_NAME', 'AutoSocial');

// Timezone
date_default_timezone_set('America/Sao_Paulo');

// Iniciar sessão
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Habilitar exibição de erros (desative em produção)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>