<?php
// load.php - Arquivo único para gerenciar inclusões de forma segura

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Definir constantes de caminho
define('INCLUDE_PATH', __DIR__ . DIRECTORY_SEPARATOR);

// Lista de arquivos para incluir (na ordem correta)
$required_files = [
    'config.php',
    'conexao.php', 
    'functions.php', // functions antes de auth
    'auth.php'       // auth depois de functions
];

foreach ($required_files as $file) {
    $file_path = INCLUDE_PATH . $file;
    if (file_exists($file_path)) {
        require_once $file_path;
    } else {
        error_log("Arquivo não encontrado: " . $file);
        die("Erro de configuração. Arquivo $file não encontrado.");
    }
}

// Verificar se funções essenciais existem
if (!function_exists('isLoggedIn')) {
    die("Erro: Função isLoggedIn não encontrada.");
}

if (!function_exists('sanitize')) {
    die("Erro: Função sanitize não encontrada.");
}
?>