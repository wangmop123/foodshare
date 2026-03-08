<?php
require_once 'db.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $mysqli->real_escape_string($_POST['food_name']);
    $category = $mysqli->real_escape_string($_POST['category']);
    $quantity = $mysqli->real_escape_string($_POST['quantity']);
    $description = $mysqli->real_escape_string($_POST['description']);
    $expiry_date = $mysqli->real_escape_string($_POST['expiry_date']);
    $donor_id = $mysqli->real_escape_string($_POST['donor_id']);
    
    $sql = "INSERT INTO food_items (name, category, quantity, description, expiry_date, donor_id, admin_approved) 
            VALUES ('$name', '$category', '$quantity', '$description', '$expiry_date', $donor_id, 1)";
    
    if ($mysqli->query($sql)) {
        header("Location: admindashboard.php?success=Food added successfully");
    } else {
        header("Location: admindashboard.php?error=" . urlencode($mysqli->error));
    }
}
?>