<?php
require_once 'db.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $mysqli->real_escape_string($_POST['name']);
    $email = $mysqli->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $mysqli->real_escape_string($_POST['role']);
    $status = $mysqli->real_escape_string($_POST['status']);
    $phone = $mysqli->real_escape_string($_POST['phone']);
    $address = $mysqli->real_escape_string($_POST['address']);
    
    $sql = "INSERT INTO users (name, email, password, role, status, phone, address) 
            VALUES ('$name', '$email', '$password', '$role', '$status', '$phone', '$address')";
    
    if ($mysqli->query($sql)) {
        header("Location: admindashboard.php?success=User added successfully");
    } else {
        header("Location: admindashboard.php?error=" . urlencode($mysqli->error));
    }
}
?>