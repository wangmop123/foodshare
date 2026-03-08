<?php
require_once 'db.php';
requireRole('admin');

if (isset($_GET['id'])) {
    $id = $mysqli->real_escape_string($_GET['id']);
    $mysqli->query("DELETE FROM users WHERE id = $id");
    header("Location: admindashboard.php?success=User deleted successfully");
}
?>