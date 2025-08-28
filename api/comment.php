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

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get comments for a post
    $postId = (int)($_GET['post_id'] ?? 0);
    
    if (!$postId) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid post ID']);
        exit();
    }
    
    try {
        // Get comments with user info
        $comments = $db->fetchAll("
            SELECT c.*, u.username, u.avatar
            FROM comments c
            JOIN users u ON c.user_id = u.id
            WHERE c.post_id = ?
            ORDER BY c.created_at ASC
        ", [$postId]);
        
        // Format comments
        $formattedComments = array_map(function($comment) use ($userId) {
            return [
                'id' => (int)$comment['id'],
                'content' => $comment['content'],
                'username' => $comment['username'],
                'avatar' => $comment['avatar'] ?: substr($comment['username'], 0, 1),
                'created_at' => $comment['created_at'],
                'time_ago' => timeAgo($comment['created_at']),
                'can_delete' => (int)$comment['user_id'] === $userId
            ];
        }, $comments);
        
        echo json_encode([
            'success' => true,
            'comments' => $formattedComments
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal server error']);
        error_log("Comment fetch error: " . $e->getMessage());
    }
    
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add new comment
    $input = json_decode(file_get_contents('php://input'), true);
    $postId = (int)($input['post_id'] ?? 0);
    $content = trim($input['content'] ?? '');
    
    if (!$postId || empty($content)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit();
    }
    
    if (strlen($content) > 1000) {
        http_response_code(400);
        echo json_encode(['error' => 'Comment too long (max 1000 characters)']);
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
        
        // Add comment
        $commentId = $db->insert(
            "INSERT INTO comments (user_id, post_id, content, created_at) VALUES (?, ?, ?, NOW())",
            [$userId, $postId, $content]
        );
        
        if ($commentId) {
            // Get the new comment with user info
            $newComment = $db->fetch("
                SELECT c.*, u.username, u.avatar
                FROM comments c
                JOIN users u ON c.user_id = u.id
                WHERE c.id = ?
            ", [$commentId]);
            
            // Get updated comment count
            $commentCount = $db->fetch(
                "SELECT COUNT(*) as count FROM comments WHERE post_id = ?",
                [$postId]
            )['count'];
            
            echo json_encode([
                'success' => true,
                'comment' => [
                    'id' => (int)$newComment['id'],
                    'content' => $newComment['content'],
                    'username' => $newComment['username'],
                    'avatar' => $newComment['avatar'] ?: substr($newComment['username'], 0, 1),
                    'created_at' => $newComment['created_at'],
                    'time_ago' => timeAgo($newComment['created_at']),
                    'can_delete' => true
                ],
                'comment_count' => (int)$commentCount
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to add comment']);
        }
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal server error']);
        error_log("Comment add error: " . $e->getMessage());
    }
    
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Delete comment
    $input = json_decode(file_get_contents('php://input'), true);
    $commentId = (int)($input['comment_id'] ?? 0);
    
    if (!$commentId) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid comment ID']);
        exit();
    }
    
    try {
        // Check if user owns the comment
        $comment = $db->fetch(
            "SELECT user_id, post_id FROM comments WHERE id = ?",
            [$commentId]
        );
        
        if (!$comment) {
            http_response_code(404);
            echo json_encode(['error' => 'Comment not found']);
            exit();
        }
        
        if ((int)$comment['user_id'] !== $userId) {
            http_response_code(403);
            echo json_encode(['error' => 'Permission denied']);
            exit();
        }
        
        // Delete comment
        $deleted = $db->execute(
            "DELETE FROM comments WHERE id = ?",
            [$commentId]
        );
        
        if ($deleted) {
            // Get updated comment count
            $commentCount = $db->fetch(
                "SELECT COUNT(*) as count FROM comments WHERE post_id = ?",
                [$comment['post_id']]
            )['count'];
            
            echo json_encode([
                'success' => true,
                'comment_count' => (int)$commentCount
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete comment']);
        }
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal server error']);
        error_log("Comment delete error: " . $e->getMessage());
    }
    
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>
