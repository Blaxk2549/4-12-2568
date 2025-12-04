<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Function to check if user is admin
function isAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Function to require admin role
function requireAdmin()
{
    if (!isAdmin()) {
        // Redirect to dashboard or show error if not admin
        header("Location: dashboard.php");
        exit();
    }
}
?>