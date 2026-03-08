<?php
require_once 'includes/init.php';
require_once 'includes/db.php';
requireRole('receiver');

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_food'])) {
    $food_item_id = $mysqli->real_escape_string($_POST['food_item_id']);
    $requested_quantity = $mysqli->real_escape_string($_POST['requested_quantity']);
    $urgency = $mysqli->real_escape_string($_POST['urgency']);
    $message = $mysqli->real_escape_string($_POST['message']);
    
    $sql = "INSERT INTO food_requests (food_item_id, receiver_id, requested_quantity, urgency, message) 
            VALUES ($food_item_id, $userId, '$requested_quantity', '$urgency', '$message')";
    
    if ($mysqli->query($sql)) {
        $success = "Food request submitted successfully! Waiting for admin approval.";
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
    <title>Receiver Dashboard - FDA</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="index.php" class="logo">FDA</a>
            </div>
            <div class="nav-menu">
                <a href="receiverdashboard.php" class="nav-link active">Dashboard</a>
                <a href="food-items.php" class="nav-link">Food Items</a>
                <a href="index.php" class="nav-link">Back to Site</a>
            </div>
            <div class="nav-auth">
                <span style="color: var(--primary); font-weight: 600;">
                    Welcome, <?php echo $_SESSION['user_name']; ?> (Receiver)
                </span>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            </div>
        </div>
    </nav>

    <section class="dashboard">
        <div class="container">
            <h1 style="color: var(--primary); margin-bottom: 30px;">Receiver Dashboard</h1>
            
            <?php if (isset($success)): ?>
                <div class="message message-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="message message-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="dashboard-stats">
                <?php
                $totalRequests = $mysqli->query("SELECT COUNT(*) as count FROM food_requests WHERE receiver_id = $userId")->fetch_assoc()['count'];
                $approvedRequests = $mysqli->query("SELECT COUNT(*) as count FROM food_requests WHERE receiver_id = $userId AND status = 'approved'")->fetch_assoc()['count'];
                $pendingRequests = $mysqli->query("SELECT COUNT(*) as count FROM food_requests WHERE receiver_id = $userId AND status = 'pending'")->fetch_assoc()['count'];
                $rejectedRequests = $mysqli->query("SELECT COUNT(*) as count FROM food_requests WHERE receiver_id = $userId AND status = 'rejected'")->fetch_assoc()['count'];
                ?>
                
                <div class="stat-card">
                    <div class="stat-number"><?php echo $totalRequests; ?></div>
                    <div class="stat-label">Total Requests</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $approvedRequests; ?></div>
                    <div class="stat-label">Approved</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $pendingRequests; ?></div>
                    <div class="stat-label">Pending</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $rejectedRequests; ?></div>
                    <div class="stat-label">Rejected</div>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-top: 40px;">

            <div class="dashboard-section">
                    <div class="section-header">
                        <h2>My Food Requests</h2>
                    </div>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Food Item</th>
                                    <th>Requested Quantity</th>
                                    <th>Donor</th>
                                    <th>Urgency</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $requests = $mysqli->query("
                                    SELECT fr.*, fi.name as food_name, u.name as donor_name 
                                    FROM food_requests fr 
                                    JOIN food_items fi ON fr.food_item_id = fi.id 
                                    JOIN users u ON fi.donor_id = u.id 
                                    WHERE fr.receiver_id = $userId 
                                    ORDER BY fr.created_at DESC
                                ");
                                
                                if ($requests && $requests->num_rows > 0) {
                                    while($request = $requests->fetch_assoc()) {
                                        $statusClass = $request['status'] == 'approved' ? 'status-active' : 
                                                      ($request['status'] == 'pending' ? 'status-pending' : 'status-rejected');
                                        echo "<tr>
                                            <td>{$request['food_name']}</td>
                                            <td>{$request['requested_quantity']}</td>
                                            <td>{$request['donor_name']}</td>
                                            <td><span class='status status-active'>{$request['urgency']}</span></td>
                                            <td><span class='status {$statusClass}'>{$request['status']}</span></td>
                                            <td>" . date('M d, Y', strtotime($request['created_at'])) . "</td>
                                        </tr>";
                                    }
                                } else {
                                    echo '<tr><td colspan="6" style="text-align: center; padding: 20px;">No food requests yet</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="dashboard-section">
                    <h2>Quick Actions</h2>
                    <div style="display: flex; flex-direction: column; gap: 15px; margin-top: 20px;">
                        <a href="food-items.php" class="btn btn-primary">Browse Food Items</a>
                        <a href="index.php" class="btn btn-secondary">Back to Home</a>
                    </div>
                    
                    <h3 style="margin-top: 30px;">Available Food</h3>
                    <?php
                    $availableFood = $mysqli->query("
                        SELECT COUNT(*) as count 
                        FROM food_items 
                        WHERE status = 'available' AND admin_approved = 1
                    ")->fetch_assoc()['count'];
                    ?>
                    <p style="font-size: 1.2rem; margin-top: 10px;"><?php echo $availableFood; ?> food items available</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>FDA Food Donation</h3>
                    <p>Bridging the gap between surplus food and those in need.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="food-items.php">Food Items</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <ul>
                        <li><i class="fas fa-envelope"></i> info@fda.org</li>
                        <li><i class="fas fa-phone"></i> (123) 456-7890</li>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Community St</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 FDA Food Donation. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>