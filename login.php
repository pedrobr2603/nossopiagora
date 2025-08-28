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
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $db = new Database();
        
        // Check user credentials
        $user = $db->fetch(
            "SELECT id, username, email, password FROM users WHERE email = ?", 
            [$email]
        );
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            
            header('Location: index.php');
            exit();
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Login - CarConnect';
$bodyClass = 'auth-page';
include 'includes/header.php';
?>

<main class="auth-container">
    <div class="auth-wrapper">
        <div class="auth-form-container">
            <div class="auth-header">
                <h1>Welcome Back</h1>
                <p>Sign in to your CarConnect account</p>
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
                </div>
            <?php endif; ?>

            <form class="auth-form" method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required 
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    Sign In
                </button>
            </form>

            <div class="auth-links">
                <p>Don't have an account? <a href="register.php">Sign up here</a></p>
            </div>
        </div>

        <div class="auth-visual">
            <div class="visual-content">
                <h2>Join the Community</h2>
                <p>Connect with fellow car enthusiasts, share your rides, and discover automotive excellence.</p>
            </div>
            <div class="visual-bg"></div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
