<?php
session_start();

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    // Redirect based on role
    if ($_SESSION['role'] === 'faculty') {
        header('Location: facultydashboard.php');
    } elseif ($_SESSION['role'] === 'student') {
        header('Location: studentdashboard.php');
    } elseif ($_SESSION['role'] === 'intern') {
        header('Location: fi_dashboard.php');
    } else {
        header('Location: facultydashboard.php');
    }
    exit();
} else {
    // User not logged in, redirect to login page
    header('Location: login.php');
    exit();
}
?>