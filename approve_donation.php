<?php
require_once 'db.php';
requireRole('admin');

if (isset($_GET['id'])) {
    $id = $mysqli->real_escape_string($_GET['id']);
    $mysqli->query("UPDATE food_items SET admin_approved = 1 WHERE id = $id");
    header("Location: admindashboard.php?success=Donation approved successfully");
}
?>