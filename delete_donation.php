<?php
require_once 'includes/init.php';

require_once 'includes/db.php';
requireRole('donor');

$userId = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: donordashboard.php");
    exit();
}

$donationId = $mysqli->real_escape_string($_GET['id']);

$checkDonation = $mysqli->query("SELECT * FROM food_items WHERE id = $donationId AND donor_id = $userId");
if ($checkDonation->num_rows == 0) {
    header("Location: donordashboard.php?error=Donation not found");
    exit();
}

$sql = "DELETE FROM food_items WHERE id = $donationId AND donor_id = $userId";
if ($mysqli->query($sql)) {
    header("Location: donordashboard.php?success=Donation deleted successfully");
} else {
    header("Location: donordashboard.php?error=Error deleting donation");
}
exit();
?>