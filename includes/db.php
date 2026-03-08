<?php
// session_start();

$mysqli = new mysqli('localhost', 'root', '', 'foodshare_db');

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Helper function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper function to require specific role
function requireRole($requiredRole) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    
    if ($_SESSION['user_role'] !== $requiredRole) {
        header("Location: index.php");
        exit();
    }
}

// Helper function to redirect based on role
function redirectBasedOnRole() {
    switch ($_SESSION['user_role']) {
        case 'admin':
            header("Location: admindashboard.php");
            break;
        case 'donor':
            header("Location: donordashboard.php");
            break;
        case 'receiver':
            header("Location: receiverdashboard.php");
            break;
        default:
            header("Location: index.php");
            break;
    }
    exit();
}
?>