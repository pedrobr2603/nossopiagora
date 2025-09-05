<?php

session_start();
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Redirect to login if not authenticated
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$db = new Database();
$currentUserId = $_SESSION['user_id'];

// Handle category filter
$categoryFilter = isset($_GET['category']) ? sanitize($_GET['category']) : 'all';

// Build query based on filter
$whereClause = "";
if ($categoryFilter !== 'all') {
    $whereClause = "WHERE p.category = :category";
}

// Get posts with user info, likes, and comments count
$query = "
    SELECT p.*, u.username, u.avatar,
           COUNT(DISTINCT l.id) as like_count,
           COUNT(DISTINCT c.id) as comment_count,
           MAX(CASE WHEN l.user_id = :current_user_id THEN 1 ELSE 0 END) as user_liked,
           MAX(CASE WHEN f.user_id = :current_user_id THEN 1 ELSE 0 END) as user_favorited
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    LEFT JOIN likes l ON p.id = l.post_id 
    LEFT JOIN comments c ON p.id = c.post_id 
    LEFT JOIN favorites f ON p.id = f.post_id
    $whereClause
    GROUP BY p.id, u.username, u.avatar
    ORDER BY p.is_pinned DESC, p.created_at DESC
";

$params = [':current_user_id' => $currentUserId];
if ($categoryFilter !== 'all') {
    $params[':category'] = $categoryFilter;
}

$posts = $db->fetchAll($query, $params);

// Get categories for filter
$categories = ['sports', 'classic', 'tuning', 'garage', 'other'];

$pageTitle = 'Home - CarConnect';
include 'includes/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to CarConnect</h1>
            <p>Share your passion for automotive excellence</p>
        </div>
        <div class="hero-bg"></div>
    </section>

    <!-- Feed Controls -->
    <section class="feed-controls">
        <div class="container">
            <div class="controls-wrapper">
                <div class="filter-section">
                    <h3>Filter by Category</h3>
                    <div class="filter-buttons">
                        <a href="?category=all" class="filter-btn <?= $categoryFilter === 'all' ? 'active' : '' ?>">All</a>
                        <a href="?category=sports" class="filter-btn <?= $categoryFilter === 'sports' ? 'active' : '' ?>">Sports Cars</a>
                        <a href="?category=classic" class="filter-btn <?= $categoryFilter === 'classic' ? 'active' : '' ?>">Classic</a>
                        <a href="?category=tuning" class="filter-btn <?= $categoryFilter === 'tuning' ? 'active' : '' ?>">Tuning</a>
                        <a href="?category=garage" class="filter-btn <?= $categoryFilter === 'garage' ? 'active' : '' ?>">Garage</a>
                        <a href="?category=other" class="filter-btn <?= $categoryFilter === 'other' ? 'active' : '' ?>">Other</a>
                    </div>
                </div>
                <a href="new-post.php" class="btn btn-primary">
                    <i class="icon-plus"></i> New Post
                </a>
            </div>
        </div>
    </section>

    <!-- Posts Feed -->
    <section class="posts-feed">
        <div class="container">
            <?php if (empty($posts)): ?>
                <div class="empty-state">
                    <div class="empty-icon">🏁</div>
                    <h3>No posts found</h3>
                    <p>Be the first to share your automotive passion!</p>
                    <a href="new-post.php" class="btn btn-primary">Create First Post</a>
                </div>
            <?php else: ?>
                <div class="posts-grid">
                    <?php foreach ($posts as $post): ?>
                        <article class="post-card <?= $post['is_pinned'] ? 'pinned' : '' ?>" data-post-id="<?= $post['id'] ?>">
                            <?php if ($post['is_pinned']): ?>
                                <div class="pin-indicator">
                                    <i class="icon-pin"></i> Pinned
                                </div>
                            <?php endif; ?>
                            
                            <div class="post-header">
                                <div class="user-info">
                                    <div class="avatar">
                                        <?= substr($post['username'], 0, 1) ?>
                                    </div>
                                    <div class="user-details">
                                        <h4><?= htmlspecialchars($post['username']) ?></h4>
                                        <span class="post-date"><?= timeAgo($post['created_at']) ?></span>
                                    </div>
                                </div>
                                <?php if ($post['user_id'] == $currentUserId): ?>
                                    <div class="post-actions">
                                        <button class="btn-icon dropdown-toggle" data-dropdown="post-<?= $post['id'] ?>">
                                            <i class="icon-dots"></i>
                                        </button>
                                        <div class="dropdown-menu" id="post-<?= $post['id'] ?>">
                                            <a href="edit-post.php?id=<?= $post['id'] ?>" class="dropdown-item">
                                                <i class="icon-edit"></i> Edit
                                            </a>
                                            <button class="dropdown-item pin-btn" data-post-id="<?= $post['id'] ?>">
                                                <i class="icon-pin"></i> <?= $post['is_pinned'] ? 'Unpin' : 'Pin' ?>
                                            </button>
                                            <button class="dropdown-item delete-btn" data-post-id="<?= $post['id'] ?>">
                                                <i class="icon-trash"></i> Delete
                                            </button>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if ($post['image']): ?>
                                <div class="post-image">
                                    <img src="uploads/<?= htmlspecialchars($post['image']) ?>" alt="Post image" loading="lazy">
                                </div>
                            <?php endif; ?>

                            <div class="post-content">
                                <div class="post-category">
                                    <span class="category-tag category-<?= $post['category'] ?>">
                                        <?= ucfirst($post['category']) ?>
                                    </span>
                                </div>
                                <h3><?= htmlspecialchars($post['title']) ?></h3>
                                <p><?= nl2br(htmlspecialchars($post['description'])) ?></p>
                            </div>

                            <div class="post-footer">
                                <div class="post-stats">
                                    <button class="stat-btn like-btn <?= $post['user_liked'] ? 'active' : '' ?>" 
                                            data-post-id="<?= $post['id'] ?>">
                                        <i class="icon-heart"></i>
                                        <span class="like-count"><?= $post['like_count'] ?></span>
                                    </button>
                                    <button class="stat-btn comment-btn" data-post-id="<?= $post['id'] ?>">
                                        <i class="icon-message"></i>
                                        <span><?= $post['comment_count'] ?></span>
                                    </button>
                                    <button class="stat-btn favorite-btn <?= $post['user_favorited'] ? 'active' : '' ?>" 
                                            data-post-id="<?= $post['id'] ?>">
                                        <i class="icon-bookmark"></i>
                                    </button>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<!-- Comment Modal -->
<div id="commentModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Comments</h3>
            <button class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
            <div class="comments-list"></div>
            <form class="comment-form">
                <textarea placeholder="Write a comment..." required></textarea>
                <button type="submit" class="btn btn-primary">Post Comment</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
