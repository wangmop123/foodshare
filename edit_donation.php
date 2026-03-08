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

$donation = $checkDonation->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_food'])) {
    $name = $mysqli->real_escape_string($_POST['food_name']);
    $category = $mysqli->real_escape_string($_POST['category']);
    $quantity = $mysqli->real_escape_string($_POST['quantity']);
    $description = $mysqli->real_escape_string($_POST['description']);
    $expiry_date = $mysqli->real_escape_string($_POST['expiry_date']);
    
    $donor_phone = isset($_POST['donor_phone']) ? $mysqli->real_escape_string($_POST['donor_phone']) : $donation['donor_phone'];
    $donor_address = isset($_POST['donor_address']) ? $mysqli->real_escape_string($_POST['donor_address']) : $donation['donor_address'];
    $pickup_time = isset($_POST['pickup_time']) ? $mysqli->real_escape_string($_POST['pickup_time']) : $donation['pickup_time'];
    

    $checkColumn = $mysqli->query("SHOW COLUMNS FROM food_items LIKE 'updated_at'");
    
    if ($checkColumn->num_rows > 0) {
        // Column exists, include it in the query
        $sql = "UPDATE food_items SET 
                name = '$name',
                category = '$category',
                quantity = '$quantity',
                description = '$description',
                expiry_date = '$expiry_date',
                donor_phone = '$donor_phone',
                donor_address = '$donor_address',
                pickup_time = '$pickup_time',
                admin_approved = 0,
                updated_at = NOW()
                WHERE id = $donationId AND donor_id = $userId";
    } else {
        // Column doesn't exist, exclude it from the query
        $sql = "UPDATE food_items SET 
                name = '$name',
                category = '$category',
                quantity = '$quantity',
                description = '$description',
                expiry_date = '$expiry_date',
                donor_phone = '$donor_phone',
                donor_address = '$donor_address',
                pickup_time = '$pickup_time',
                admin_approved = 0
                WHERE id = $donationId AND donor_id = $userId";
    }
    
    if ($mysqli->query($sql)) {
        header("Location: donordashboard.php?success=Food donation updated successfully! Waiting for admin approval.");
        exit();
    } else {
        $error = "Error: " . $mysqli->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Donation - FDA</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="index.php" class="logo">FDA</a>
            </div>
            <div class="nav-menu">
                <a href="donordashboard.php" class="nav-link">Dashboard</a>
                <a href="food-items.php" class="nav-link">Food Items</a>
                <a href="index.php" class="nav-link">Back to Site</a>
            </div>
            <div class="nav-auth">
                <span style="color: var(--primary); font-weight: 600;">
                    Welcome, <?php echo $_SESSION['user_name']; ?> (Donor)
                </span>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            </div>
        </div>
    </nav>

    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <h2>Edit Food Donation</h2>
                
                <?php if (isset($error)): ?>
                    <div class="message message-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <input type="hidden" name="update_food" value="1">
                    
                    <div class="form-group">
                        <label for="food_name">Food Name *</label>
                        <input type="text" id="food_name" name="food_name" class="form-control" value="<?php echo htmlspecialchars($donation['name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" class="form-control" required>
                            <option value="">Select Category</option>
                            <option value="vegetables" <?php echo $donation['category'] == 'vegetables' ? 'selected' : ''; ?>>Vegetables</option>
                            <option value="fruits" <?php echo $donation['category'] == 'fruits' ? 'selected' : ''; ?>>Fruits</option>
                            <option value="dairy" <?php echo $donation['category'] == 'dairy' ? 'selected' : ''; ?>>Dairy</option>
                            <option value="grains" <?php echo $donation['category'] == 'grains' ? 'selected' : ''; ?>>Grains</option>
                            <option value="prepared" <?php echo $donation['category'] == 'prepared' ? 'selected' : ''; ?>>Prepared Food</option>
                            <option value="other" <?php echo $donation['category'] == 'other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="quantity">Quantity *</label>
                        <input type="text" id="quantity" name="quantity" class="form-control" value="<?php echo htmlspecialchars($donation['quantity']); ?>" required placeholder="e.g., 5 kg, 10 packs">
                    </div>
                    
                    <div class="form-group">
                        <label for="expiry_date">Expiry Date *</label>
                        <input type="date" id="expiry_date" name="expiry_date" class="form-control" value="<?php echo $donation['expiry_date']; ?>" required>
                    </div>
                    
                    <!-- Add donor contact fields for editing -->
                    <div class="form-group">
                        <label for="donor_phone">Your Phone Number for Contact *</label>
                        <input type="tel" id="donor_phone" name="donor_phone" class="form-control" 
                               value="<?php echo htmlspecialchars($donation['donor_phone']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="donor_address">Pickup Address *</label>
                        <textarea id="donor_address" name="donor_address" class="form-control" rows="2" required><?php echo htmlspecialchars($donation['donor_address']); ?></textarea>
                        <small>Where should receivers come to pick up the food?</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="pickup_time">Preferred Pickup Time</label>
                        <input type="text" id="pickup_time" name="pickup_time" class="form-control" 
                               value="<?php echo htmlspecialchars($donation['pickup_time']); ?>" 
                               placeholder="e.g., 9 AM - 5 PM, Weekdays">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" class="form-control" rows="3" placeholder="Describe the food item..."><?php echo htmlspecialchars($donation['description']); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Update Donation</button>
                    <a href="donordashboard.php" class="btn btn-outline btn-block" style="margin-top: 10px;">Cancel</a>
                </form>
            </div>
        </div>
    </section>
</body>
</html>