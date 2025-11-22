<?php
// auth_check.php - Centralized authorization check
session_start();

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // User not logged in, redirect to login
    header('Location: login.php');
    exit();
}

// Optional: Check if user_id exists as additional verification
if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    // Session corrupted, destroy and redirect
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit();
}
?>