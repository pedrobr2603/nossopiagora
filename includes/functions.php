<?php
// functions.php - Mantenha apenas funções utilitárias

// Sanitizar dados (DEVE FICAR SOMENTE AQUI)
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Mostrar mensagens de erro
function displayError($message) {
    return '<div class="error-message">' . $message . '</div>';
}

// Mostrar mensagens de sucesso
function displaySuccess($message) {
    return '<div class="success-message">' . $message . '</div>';
}

// Funções utilitárias que não são de autenticação
function formatDate($date) {
    return date('d/m/Y H:i', strtotime($date));
}

// Outras funções utilitárias...
function truncateText($text, $length = 100) {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . '...';
    }
    return $text;
}

// Função para fazer upload de imagens
function uploadImage($file, $destination) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Erro no upload do arquivo'];
    }
    
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'error' => 'Tipo de arquivo não permitido'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'error' => 'Arquivo muito grande (máx. 5MB)'];
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $extension;
    $targetPath = $destination . '/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['success' => false, 'error' => 'Falha ao mover arquivo'];
}
?>