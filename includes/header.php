<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'CarConnect - Automotive Social Network' ?></title>
    <meta name="description" content="Join the ultimate car enthusiast community. Share your rides, connect with fellow automotive lovers, and discover amazing cars.">
    
    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23ff4444'><path d='M18.92 6.01C18.72 5.42 18.16 5 17.5 5H6.5C5.84 5 5.28 5.42 5.08 6.01L3 12V20C3 20.55 3.45 21 4 21H5C5.55 21 6 20.55 6 20V19H18V20C18 20.55 18.45 21 19 21H20C20.55 21 21 20.55 21 20V12L18.92 6.01ZM6.5 16C5.67 16 5 15.33 5 14.5S5.67 13 6.5 13 8 13.67 8 14.5 7.33 16 6.5 16ZM17.5 16C16.67 16 16 15.33 16 14.5S16.67 13 17.5 13 19 13.67 19 14.5 18.33 16 17.5 16ZM5.81 11L7.32 7H16.68L18.19 11H5.81Z'/></svg>" type="image/svg+xml">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/feather-icons@4.29.0/dist/feather.min.css">
    
    <!-- Preload critical resources -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">
    
    <?php if (isset($additionalHead)): ?>
        <?= $additionalHead ?>
    <?php endif; ?>
</head>
<body class="<?= $bodyClass ?? '' ?>">
    <?php if (!isset($bodyClass) || $bodyClass !== 'auth-page'): ?>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="index.php" class="brand-link">
                    <div class="brand-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5H6.5C5.84 5 5.28 5.42 5.08 6.01L3 12V20C3 20.55 3.45 21 4 21H5C5.55 21 6 20.55 6 20V19H18V20C18 20.55 18.45 21 19 21H20C20.55 21 21 20.55 21 20V12L18.92 6.01ZM6.5 16C5.67 16 5 15.33 5 14.5S5.67 13 6.5 13 8 13.67 8 14.5 7.33 16 6.5 16ZM17.5 16C16.67 16 16 15.33 16 14.5S16.67 13 17.5 13 19 13.67 19 14.5 18.33 16 17.5 16ZM5.81 11L7.32 7H16.68L18.19 11H5.81Z"/>
                        </svg>
                    </div>
                    <span class="brand-text">CarConnect</span>
                </a>
            </div>
            
            <div class="nav-menu" id="navMenu">
                <?php if (isLoggedIn()): ?>
                    <a href="index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">
                        <i class="icon" data-feather="home"></i>
                        <span>Home</span>
                    </a>
                    <a href="new-post.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'new-post.php' ? 'active' : '' ?>">
                        <i class="icon" data-feather="plus-circle"></i>
                        <span>New Post</span>
                    </a>
                    <a href="profile.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'profile.php' ? 'active' : '' ?>">
                        <i class="icon" data-feather="user"></i>
                        <span>Profile</span>
                    </a>
                    <a href="logout.php" class="nav-link">
                        <i class="icon" data-feather="log-out"></i>
                        <span>Logout</span>
                    </a>
                <?php else: ?>
                    <a href="login.php" class="nav-link">
                        <i class="icon" data-feather="log-in"></i>
                        <span>Login</span>
                    </a>
                    <a href="register.php" class="nav-link">
                        <i class="icon" data-feather="user-plus"></i>
                        <span>Register</span>
                    </a>
                <?php endif; ?>
            </div>
            
            <button class="nav-toggle" id="navToggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>
    <?php endif; ?>
    
    <!-- Main Content Wrapper -->
    <div class="page-wrapper">
