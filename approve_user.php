<?php
require_once 'db.php';
requireRole('admin');

if (isset($_GET['id'])) {
    $id = $mysqli->real_escape_string($_GET['id']);
    $mysqli->query("UPDATE users SET status = 'active' WHERE id = $id");
    

    $admin_id = $_SESSION['user_id'];
    $mysqli->query("INSERT INTO notifications (user_id, title, message, type) 
                    VALUES ($id, 'Account Activated', 'Your account has been activated by administrator.', 'system')");
    
    header("Location: admindashboard.php?success=User activated successfully");
}
?>