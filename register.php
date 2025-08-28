<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
        $error = 'Please fill in all fields.';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters long.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        $db = new Database();
        
        // Check if username or email already exists
        $existingUser = $db->fetch(
            "SELECT id FROM users WHERE username = ? OR email = ?", 
            [$username, $email]
        );
        
        if ($existingUser) {
            $error = 'Username or email already exists.';
        } else {
            // Create new user
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            $userId = $db->insert(
                "INSERT INTO users (username, email, password, created_at) VALUES (?, ?, ?, NOW())",
                [$username, $email, $hashedPassword]
            );
            
            if ($userId) {
                $success = 'Account created successfully! You can now sign in.';
            } else {
                $error = 'Failed to create account. Please try again.';
            }
        }
    }
}

$pageTitle = 'Register - CarConnect';
$bodyClass = 'auth-page';
include 'includes/header.php';
?>

<main class="auth-container">
    <div class="auth-wrapper">
        <div class="auth-form-container">
            <div class="auth-header">
                <h1>Join CarConnect</h1>
                <p>Create your account and start sharing your automotive passion</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="icon-alert"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="icon-check"></i>
                    <?= htmlspecialchars($success) ?>
                    <br><a href="login.php">Sign in now</a>
                </div>
            <?php endif; ?>

            <form class="auth-form" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required minlength="3"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required 
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required minlength="6">
                    <small>At least 6 characters</small>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    Create Account
                </button>
            </form>

            <div class="auth-links">
                <p>Already have an account? <a href="login.php">Sign in here</a></p>
            </div>
        </div>

        <div class="auth-visual">
            <div class="visual-content">
                <h2>Share Your Passion</h2>
                <p>Showcase your rides, connect with enthusiasts, and be part of the ultimate car community.</p>
            </div>
            <div class="visual-bg register-bg"></div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
