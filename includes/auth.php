<?php
// includes/auth.php
session_start();

// Redirect to login if not logged in
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /project/login.php");
        exit();
    }
    // Also enforce status check (prevent pending/blocked users from accessing anything if they bypassed)
    if ($_SESSION['status'] !== 'active') {
        header("Location: /project/register.php?status=pending");
        exit();
    }
}

// Redirect if not admin
function requireAdmin() {
    requireLogin();
    if ($_SESSION['role'] !== 'admin') {
        // Logged in but not admin
        header("Location: /project/user/index.php");
        exit();
    }
}

// Check if user is already logged in for index/login pages
function redirectIfLoggedIn() {
    if (isset($_SESSION['user_id']) && $_SESSION['status'] === 'active') {
        if ($_SESSION['role'] === 'admin') {
            header("Location: /project/admin/index.php");
        } else {
            header("Location: /project/user/index.php");
        }
        exit();
    }
}
?>
