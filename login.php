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
    <title>Login - AutoSocial</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <h2>Welcome Back</h2>
            <p>Join the Community. Connect with fellow car enthusiasts, share your rides, and discover automotive excellence.</p>
            
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="success-message">Conta criada com sucesso! Faça login para continuar.</div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn-primary">Sign in</button>
            </form>
            
            <p class="auth-link">Don't have an account? <a href="register.php">Sign up here</a></p>
        </div>
    </div>
</body>
</html>''