<?php
// Start session only if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Define base URL for easy redirection
define('BASE_URL', 'http://localhost/food-share/');
?>