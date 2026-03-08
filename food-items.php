<?php 
require_once 'includes/init.php';

require 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Items - FDA Food Donation</title>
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
                <a href="index.php" class="nav-link">Home</a>
                <a href="about.php" class="nav-link">About</a>
                <a href="food-items.php" class="nav-link active">Food Items</a>
            </div>
            <div class="nav-auth">
                <?php if (isLoggedIn()): ?>
                    <span style="color: var(--primary); font-weight: 600;">
                        Welcome, <?php echo $_SESSION['user_name']; ?>
                    </span>
                    <?php
                    $dashboardLink = '';
                    switch ($_SESSION['user_role']) {
                        case 'admin':
                            $dashboardLink = 'admindashboard.php';
                            break;
                        case 'donor':
                            $dashboardLink = 'donordashboard.php';
                            break;
                        case 'receiver':
                            $dashboardLink = 'receiverdashboard.php';
                            break;
                    }
                    ?>
                    <a href="<?php echo $dashboardLink; ?>" class="btn btn-outline">Dashboard</a>
                    <a href="logout.php" class="btn btn-primary">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline">Login</a>
                    <a href="signup.php" class="btn btn-primary">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>Available Food Items</h2>
                <p>Browse food donations from our generous donors</p>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="message message-success"><?php echo $_GET['success']; ?></div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="message message-error"><?php echo $_GET['error']; ?></div>
            <?php endif; ?>

            <div class="food-grid">
                <?php
                $foodItems = $mysqli->query("
    SELECT f.*, u.name as donor_name, u.phone as donor_phone, u.address as donor_address
    FROM food_items f 
    JOIN users u ON f.donor_id = u.id 
    WHERE f.status = 'available' AND f.admin_approved = 1
    ORDER BY f.expiry_date ASC
");

if ($foodItems->num_rows > 0) {
    while($food = $foodItems->fetch_assoc()) {
        $expiry_date = strtotime($food['expiry_date']);
        $today = time();
        $days_diff = ceil(($expiry_date - $today) / (60 * 60 * 24));
        
        // Set color based on expiry
        if ($days_diff < 0) {
            $expiry_color = '#dc3545'; 
            $expiry_text = 'EXPIRED';
            $bg_color = '#ffebee';
        } elseif ($days_diff <= 3) {
            $expiry_color = '#ff9800'; 
            $expiry_text = 'Expires soon!';
            $bg_color = '#fff3e0';
        } else {
            $expiry_color = '#28a745'; 
            $expiry_text = 'Fresh';
            $bg_color = '#e8f5e9';
        }
        
        echo '<div class="food-card">';
        echo '<div class="food-content">';
        echo '<h3 class="food-title">' . $food['name'] . '</h3>';
        
        echo '<div class="food-meta" style="display: flex; justify-content: space-between; margin-bottom: 10px;">';
        echo '<span class="food-category" style="background: #f0f0f0; padding: 3px 10px; border-radius: 15px;">' . ucfirst($food['category']) . '</span>';
        echo '<span class="food-expiry" style="background: ' . $bg_color . '; padding: 3px 10px; border-radius: 15px; color: ' . $expiry_color . '; font-weight: bold;">';
        echo 'Exp: ' . date('M d, Y', strtotime($food['expiry_date'])) . ' (' . $expiry_text . ')';
        echo '</span>';
        echo '</div>';
        
        echo '<p><strong>Quantity:</strong> ' . $food['quantity'] . '</p>';
        echo '<p><strong>Donor:</strong> ' . $food['donor_name'] . '</p>';
        echo '<p><strong>Donor Phone:</strong> ' . $food['donor_phone'] . '</p>';
        echo '<p><strong>Description:</strong> ' . $food['description'] . '</p>';
        
        if (isLoggedIn() && $_SESSION['user_role'] == 'receiver') {
            echo '<a href="request_food.php?food_id=' . $food['id'] . '" class="btn btn-primary" style="width: 100%; margin-top: 15px;">
                    Request This Item
                  </a>';
        } elseif (!isLoggedIn()) {
            echo '<a href="login.php" class="btn btn-primary" style="width: 100%; margin-top: 15px;">
                    Login to Request
                  </a>';
        }
        
        echo '</div></div>';
    }
} else {
    echo '<p style="text-align: center; width: 100%; padding: 40px; background: white; border-radius: 10px;">No food items available at the moment.</p>';
}

                ?>

                
            </div>
        </div>
    </section>

    <div id="requestModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('requestModal')">&times;</span>
            <h2>Request Food Item</h2>
            
            <form method="POST" action="request_food.php">
                <input type="hidden" id="food_item_id" name="food_item_id">
                
                <div class="form-group">
                    <label>Food Item</label>
                    <input type="text" id="food_name_display" class="form-control" readonly>
                </div>
                
                <div class="form-group">
                    <label>Donor Name</label>
                    <input type="text" id="donor_name_display" class="form-control" readonly>
                </div>
                
                <div class="form-group">
                    <label>Donor Phone</label>
                    <input type="text" id="donor_phone_display" class="form-control" readonly>
                </div>
                
                <div class="form-group">
                    <label>Donor Address</label>
                    <textarea id="donor_address_display" class="form-control" rows="2" readonly></textarea>
                </div>
                
                <div class="form-group">
                    <label for="requested_quantity">Requested Quantity *</label>
                    <input type="text" id="requested_quantity" name="requested_quantity" class="form-control" required placeholder="e.g., 2 kg, 3 packs">
                </div>
                
                <div class="form-group">
                    <label for="urgency">Urgency Level *</label>
                    <select id="urgency" name="urgency" class="form-control" required>
                        <option value="">Select Urgency</option>
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="message">Additional Message</label>
                    <textarea id="message" name="message" class="form-control" rows="3" placeholder="Any special requirements or notes..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Submit Request</button>
            </form>
        </div>
    </div>

    <script>
        function requestFood(foodId, foodName, donorName, donorPhone, donorAddress) {
            document.getElementById('food_item_id').value = foodId;
            document.getElementById('food_name_display').value = foodName;
            document.getElementById('donor_name_display').value = donorName;
            document.getElementById('donor_phone_display').value = donorPhone;
            document.getElementById('donor_address_display').value = donorAddress;
            openModal('requestModal');
        }
        
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>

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
                        <li><a href="login.php">Login</a></li>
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