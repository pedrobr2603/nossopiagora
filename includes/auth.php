<?php
/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current username
 */
function getCurrentUsername() {
    return $_SESSION['username'] ?? null;
}

/**
 * Require authentication or redirect to login
 */
function requireAuth() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Check if current user owns a post
 */
function userOwnsPost($postUserId) {
    return isLoggedIn() && getCurrentUserId() == $postUserId;
}

/**
 * Redirect if already logged in
 */
function redirectIfLoggedIn($location = 'index.php') {
    if (isLoggedIn()) {
        header("Location: $location");
        exit();
    }
}

// REMOVA A FUNÇÃO sanitize() DAQUI - ELA JÁ EXISTE NO functions.php
// function sanitize($input) {
//     return htmlspecialchars(strip_tags(trim($input)));
// }
?>