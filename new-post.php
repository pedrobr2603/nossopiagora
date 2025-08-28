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

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $category = sanitize($_POST['category']);
    
    // Validation
    if (empty($title) || empty($description) || empty($category)) {
        $error = 'Please fill in all required fields.';
    } elseif (strlen($title) > 200) {
        $error = 'Title must be less than 200 characters.';
    } elseif (strlen($description) > 2000) {
        $error = 'Description must be less than 2000 characters.';
    } else {
        $imageName = null;
        
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadImage($_FILES['image']);
            if ($uploadResult['success']) {
                $imageName = $uploadResult['filename'];
            } else {
                $error = $uploadResult['error'];
            }
        }
        
        if (!$error) {
            $db = new Database();
            
            // Insert new post
            $postId = $db->insert(
                "INSERT INTO posts (user_id, title, description, category, image, created_at) VALUES (?, ?, ?, ?, ?, NOW())",
                [$_SESSION['user_id'], $title, $description, $category, $imageName]
            );
            
            if ($postId) {
                header('Location: index.php?post=created');
                exit();
            } else {
                $error = 'Failed to create post. Please try again.';
            }
        }
    }
}

$categories = [
    'sports' => 'Sports Cars',
    'classic' => 'Classic Cars',
    'tuning' => 'Tuning & Modified',
    'garage' => 'Garage & Workshop',
    'other' => 'Other'
];

$pageTitle = 'New Post - CarConnect';
include 'includes/header.php';
?>

<main class="main-content">
    <div class="container">
        <div class="page-header">
            <h1>Create New Post</h1>
            <p>Share your automotive passion with the community</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="icon-alert"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form class="post-form" method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label for="title">Title *</label>
                        <input type="text" id="title" name="title" required maxlength="200"
                               value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
                               placeholder="Give your post a compelling title...">
                        <small>Maximum 200 characters</small>
                    </div>

                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" required>
                            <option value="">Select a category</option>
                            <?php foreach ($categories as $value => $label): ?>
                                <option value="<?= $value ?>" <?= (($_POST['category'] ?? '') === $value) ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" required rows="6" maxlength="2000"
                              placeholder="Tell us about your car, experience, or automotive story..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                    <small>Maximum 2000 characters</small>
                </div>

                <div class="form-group">
                    <label for="image">Image</label>
                    <div class="file-upload">
                        <input type="file" id="image" name="image" accept="image/*">
                        <div class="file-upload-area" id="uploadArea">
                            <div class="upload-icon">
                                <i class="icon-upload"></i>
                            </div>
                            <div class="upload-text">
                                <strong>Choose an image</strong> or drag and drop
                                <small>JPG, PNG, GIF up to 5MB</small>
                            </div>
                        </div>
                        <div class="image-preview" id="imagePreview" style="display: none;">
                            <img id="previewImg" src="" alt="Preview">
                            <button type="button" class="remove-image" id="removeImage">
                                <i class="icon-x"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="icon-send"></i>
                        Create Post
                    </button>
                </div>
            </form>
        </div>

        <!-- Tips Section -->
        <div class="tips-section">
            <h3>Tips for Great Posts</h3>
            <div class="tips-grid">
                <div class="tip">
                    <i class="icon-camera"></i>
                    <h4>High-Quality Images</h4>
                    <p>Use clear, well-lit photos that showcase your car's best features</p>
                </div>
                <div class="tip">
                    <i class="icon-edit"></i>
                    <h4>Engaging Descriptions</h4>
                    <p>Tell the story behind your car - modifications, experiences, or memories</p>
                </div>
                <div class="tip">
                    <i class="icon-tag"></i>
                    <h4>Proper Categories</h4>
                    <p>Choose the right category to help others discover your content</p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
