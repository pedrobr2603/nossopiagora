<?php
require_once 'includes/config.php';
require_once 'includes/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // [Seu código PHP existente]
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - AutoSocial</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <h2>Join CarConnect</h2>
            <p>Create your account and start sharing your automotive passion</p>
            
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="nome">Full Name</label>
                    <input type="text" id="nome" name="nome" required>
                </div>
                
                <div class="form-group">
                    <label for="idade">Age</label>
                    <input type="number" id="idade" name="idade" min="13" max="120" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="btn-primary">Create Account</button>
            </form>
            
            <p class="auth-link">Already have an account? <a href="login.php">Sign in here</a></p>
        </div>
        
        <div class="auth-sidepanel">
            <h3>Share Your Passion</h3>
            <p>Showcase your rides, connect with enthusiasts, and be part of the ultimate car community.</p>
        </div>
    </div>
</body>
</html>