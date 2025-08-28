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

// Get profile user ID (current user or viewed user)
$profileUserId = isset($_GET['id']) ? (int)$_GET['id'] : $currentUserId;
$isOwnProfile = ($profileUserId === $currentUserId);

// Get user profile data
$user = $db->fetch(
    "SELECT id, username, email, bio, avatar, created_at FROM users WHERE id = ?",
    [$profileUserId]
);

if (!$user) {
    header('Location: index.php');
    exit();
}

// Get user's posts with stats
$posts = $db->fetchAll("
    SELECT p.*, 
           COUNT(DISTINCT l.id) as like_count,
           COUNT(DISTINCT c.id) as comment_count,
           MAX(CASE WHEN l.user_id = :current_user_id THEN 1 ELSE 0 END) as user_liked,
           MAX(CASE WHEN f.user_id = :current_user_id THEN 1 ELSE 0 END) as user_favorited
    FROM posts p 
    LEFT JOIN likes l ON p.id = l.post_id 
    LEFT JOIN comments c ON p.id = c.post_id 
    LEFT JOIN favorites f ON p.id = f.post_id
    WHERE p.user_id = :profile_user_id
    GROUP BY p.id
    ORDER BY p.is_pinned DESC, p.created_at DESC
", [
    ':current_user_id' => $currentUserId,
    ':profile_user_id' => $profileUserId
]);

// Get user stats
$stats = $db->fetch("
    SELECT 
        (SELECT COUNT(*) FROM posts WHERE user_id = ?) as post_count,
        (SELECT COUNT(*) FROM likes l JOIN posts p ON l.post_id = p.id WHERE p.user_id = ?) as total_likes,
        (SELECT COUNT(*) FROM favorites f WHERE f.user_id = ?) as favorite_count
", [$profileUserId, $profileUserId, $currentUserId]);

// Handle profile update
if ($isOwnProfile && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $bio = sanitize($_POST['bio']);
    
    $db->execute(
        "UPDATE users SET bio = ? WHERE id = ?",
        [$bio, $currentUserId]
    );
    
    header('Location: profile.php');
    exit();
}

$pageTitle = $user['username'] . "'s Profile - CarConnect";
include 'includes/header.php';
?>

<main class="main-content">
    <!-- Profile Header -->
    <section class="profile-header">
        <div class="container">
            <div class="profile-info">
                <div class="profile-avatar">
                    <div class="avatar large">
                        <?= substr($user['username'], 0, 1) ?>
                    </div>
                </div>
                
                <div class="profile-details">
                    <h1><?= htmlspecialchars($user['username']) ?></h1>
                    <p class="join-date">Member since <?= date('M Y', strtotime($user['created_at'])) ?></p>
                    
                    <?php if ($user['bio']): ?>
                        <p class="bio"><?= nl2br(htmlspecialchars($user['bio'])) ?></p>
                    <?php elseif ($isOwnProfile): ?>
                        <p class="bio-empty">Add a bio to tell others about your automotive interests</p>
                    <?php endif; ?>
                    
                    <?php if ($isOwnProfile): ?>
                        <button class="btn btn-secondary" id="editProfileBtn">
                            <i class="icon-edit"></i> Edit Profile
                        </button>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="profile-stats">
                <div class="stat">
                    <span class="stat-number"><?= $stats['post_count'] ?></span>
                    <span class="stat-label">Posts</span>
                </div>
                <div class="stat">
                    <span class="stat-number"><?= $stats['total_likes'] ?></span>
                    <span class="stat-label">Likes</span>
                </div>
                <?php if ($isOwnProfile): ?>
                <div class="stat">
                    <span class="stat-number"><?= $stats['favorite_count'] ?></span>
                    <span class="stat-label">Favorites</span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Profile Navigation -->
    <section class="profile-nav">
        <div class="container">
            <nav class="tab-nav">
                <button class="tab-btn active" data-tab="posts">Posts</button>
                <?php if ($isOwnProfile): ?>
                    <button class="tab-btn" data-tab="favorites">Favorites</button>
                <?php endif; ?>
            </nav>
        </div>
    </section>

    <!-- Posts Tab -->
    <section class="tab-content active" id="posts-tab">
        <div class="container">
            <?php if (empty($posts)): ?>
                <div class="empty-state">
                    <div class="empty-icon">🏁</div>
                    <?php if ($isOwnProfile): ?>
                        <h3>You haven't posted anything yet</h3>
                        <p>Share your first automotive experience with the community!</p>
                        <a href="new-post.php" class="btn btn-primary">Create Your First Post</a>
                    <?php else: ?>
                        <h3><?= htmlspecialchars($user['username']) ?> hasn't posted anything yet</h3>
                        <p>Check back later for new content!</p>
                    <?php endif; ?>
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
                                        <?= substr($user['username'], 0, 1) ?>
                                    </div>
                                    <div class="user-details">
                                        <h4><?= htmlspecialchars($user['username']) ?></h4>
                                        <span class="post-date"><?= timeAgo($post['created_at']) ?></span>
                                    </div>
                                </div>
                                <?php if ($isOwnProfile): ?>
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

    <!-- Favorites Tab -->
    <?php if ($isOwnProfile): ?>
    <section class="tab-content" id="favorites-tab">
        <div class="container">
            <div class="favorites-content">
                <!-- Favorites will be loaded via AJAX -->
                <div class="loading">Loading favorites...</div>
            </div>
        </div>
    </section>
    <?php endif; ?>
</main>

<!-- Edit Profile Modal -->
<?php if ($isOwnProfile): ?>
<div id="editProfileModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Profile</h3>
            <button class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
            <form method="POST">
                <div class="form-group">
                    <label for="bio">Bio</label>
                    <textarea id="bio" name="bio" rows="4" placeholder="Tell us about your automotive interests..."><?= htmlspecialchars($user['bio']) ?></textarea>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                    <button type="submit" name="update_profile" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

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
