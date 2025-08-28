<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

// Check authentication
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$postId = (int)($input['post_id'] ?? 0);

if (!$postId) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid post ID']);
    exit();
}

$db = new Database();
$userId = getCurrentUserId();

try {
    // Check if user owns the post
    $post = $db->fetch(
        "SELECT id, user_id, is_pinned FROM posts WHERE id = ?",
        [$postId]
    );
    
    if (!$post) {
        http_response_code(404);
        echo json_encode(['error' => 'Post not found']);
        exit();
    }
    
    if ((int)$post['user_id'] !== $userId) {
        http_response_code(403);
        echo json_encode(['error' => 'Permission denied']);
        exit();
    }
    
    // Toggle pin status
    $newPinStatus = !$post['is_pinned'];
    
    $updated = $db->execute(
        "UPDATE posts SET is_pinned = ? WHERE id = ?",
        [$newPinStatus, $postId]
    );
    
    if ($updated) {
        echo json_encode([
            'success' => true,
            'pinned' => $newPinStatus
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update pin status']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error']);
    error_log("Pin API error: " . $e->getMessage());
}
?>
