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
$action = $input['action'] ?? 'toggle'; // like, unlike, toggle

if (!$postId) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid post ID']);
    exit();
}

$db = new Database();
$userId = getCurrentUserId();

try {
    // Check if post exists
    $post = $db->fetch("SELECT id FROM posts WHERE id = ?", [$postId]);
    if (!$post) {
        http_response_code(404);
        echo json_encode(['error' => 'Post not found']);
        exit();
    }
    
    // Check current like status
    $existingLike = $db->fetch(
        "SELECT id FROM likes WHERE user_id = ? AND post_id = ?",
        [$userId, $postId]
    );
    
    $liked = false;
    
    if ($action === 'toggle' || ($action === 'like' && !$existingLike) || ($action === 'unlike' && $existingLike)) {
        if ($existingLike) {
            // Remove like
            $db->execute(
                "DELETE FROM likes WHERE user_id = ? AND post_id = ?",
                [$userId, $postId]
            );
            $liked = false;
        } else {
            // Add like
            $db->insert(
                "INSERT INTO likes (user_id, post_id, created_at) VALUES (?, ?, NOW())",
                [$userId, $postId]
            );
            $liked = true;
        }
    } else {
        $liked = (bool)$existingLike;
    }
    
    // Get updated like count
    $likeCount = $db->fetch(
        "SELECT COUNT(*) as count FROM likes WHERE post_id = ?",
        [$postId]
    )['count'];
    
    echo json_encode([
        'success' => true,
        'liked' => $liked,
        'like_count' => (int)$likeCount
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error']);
    error_log("Like API error: " . $e->getMessage());
}
?>
