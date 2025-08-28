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

$db = new Database();
$userId = getCurrentUserId();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Toggle favorite
    $input = json_decode(file_get_contents('php://input'), true);
    $postId = (int)($input['post_id'] ?? 0);
    
    if (!$postId) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid post ID']);
        exit();
    }
    
    try {
        // Check if post exists
        $post = $db->fetch("SELECT id FROM posts WHERE id = ?", [$postId]);
        if (!$post) {
            http_response_code(404);
            echo json_encode(['error' => 'Post not found']);
            exit();
        }
        
        // Check current favorite status
        $existingFavorite = $db->fetch(
            "SELECT id FROM favorites WHERE user_id = ? AND post_id = ?",
            [$userId, $postId]
        );
        
        if ($existingFavorite) {
            // Remove favorite
            $db->execute(
                "DELETE FROM favorites WHERE user_id = ? AND post_id = ?",
                [$userId, $postId]
            );
            $favorited = false;
        } else {
            // Add favorite
            $db->insert(
                "INSERT INTO favorites (user_id, post_id, created_at) VALUES (?, ?, NOW())",
                [$userId, $postId]
            );
            $favorited = true;
        }
        
        echo json_encode([
            'success' => true,
            'favorited' => $favorited
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal server error']);
        error_log("Favorite API error: " . $e->getMessage());
    }
    
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get user's favorites
    try {
        $favorites = $db->fetchAll("
            SELECT p.*, u.username, u.avatar,
                   COUNT(DISTINCT l.id) as like_count,
                   COUNT(DISTINCT c.id) as comment_count,
                   MAX(CASE WHEN l.user_id = ? THEN 1 ELSE 0 END) as user_liked
            FROM favorites f
            JOIN posts p ON f.post_id = p.id
            JOIN users u ON p.user_id = u.id
            LEFT JOIN likes l ON p.id = l.post_id
            LEFT JOIN comments c ON p.id = c.post_id
            WHERE f.user_id = ?
            GROUP BY p.id, u.username, u.avatar
            ORDER BY f.created_at DESC
        ", [$userId, $userId]);
        
        echo json_encode([
            'success' => true,
            'favorites' => $favorites
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal server error']);
        error_log("Favorites fetch error: " . $e->getMessage());
    }
    
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>
