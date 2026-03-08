<?php
require_once 'includes/init.php';
require_once 'includes/db.php';
requireRole('admin');

if (isset($_GET['action'])) {
    $id = $mysqli->real_escape_string($_GET['id']);
    
    switch ($_GET['action']) {
        case 'delete_user':
            $mysqli->query("DELETE FROM users WHERE id = $id AND role != 'admin'");
            header("Location: manage_users.php?success=User deleted");
            exit();
        case 'toggle_status':
            $user = $mysqli->query("SELECT status FROM users WHERE id = $id")->fetch_assoc();
            $new_status = $user['status'] == 'active' ? 'inactive' : 'active';
            $mysqli->query("UPDATE users SET status = '$new_status' WHERE id = $id");
            header("Location: manage_users.php?success=Status updated");
            exit();
        case 'delete_donation':
            $mysqli->query("DELETE FROM food_items WHERE id = $id");
            header("Location: manage_donations.php?success=Donation deleted");
            exit();
        case 'approve_donation':
            $mysqli->query("UPDATE food_items SET admin_approved = 1 WHERE id = $id");
            header("Location: manage_donations.php?success=Donation approved");
            exit();
        case 'approve_request':
            $request_id = $mysqli->real_escape_string($_GET['request_id']);
            $mysqli->query("UPDATE food_requests SET status = 'approved' WHERE id = $request_id");
            // Update food item status
            $request = $mysqli->query("SELECT food_item_id FROM food_requests WHERE id = $request_id")->fetch_assoc();
            $mysqli->query("UPDATE food_items SET status = 'claimed' WHERE id = {$request['food_item_id']}");
            header("Location: admindashboard.php?success=Request approved");
            exit();
        case 'reject_request':
            $request_id = $mysqli->real_escape_string($_GET['request_id']);
            $mysqli->query("UPDATE food_requests SET status = 'rejected' WHERE id = $request_id");
            header("Location: admindashboard.php?success=Request rejected");
            exit();
    }
}

// Handle add user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $name = $mysqli->real_escape_string($_POST['name']);
    $email = $mysqli->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $mysqli->real_escape_string($_POST['role']);
    $phone = $mysqli->real_escape_string($_POST['phone']);
    
    $sql = "INSERT INTO users (name, email, password, role, phone, status) 
            VALUES ('$name', '$email', '$password', '$role', '$phone', 'active')";
    
    if ($mysqli->query($sql)) {
        header("Location: manage_users.php?success=User added successfully");
        exit();
    }
}

// Handle add food item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_food'])) {
    $name = $mysqli->real_escape_string($_POST['food_name']);
    $category = $mysqli->real_escape_string($_POST['category']);
    $quantity = $mysqli->real_escape_string($_POST['quantity']);
    $description = $mysqli->real_escape_string($_POST['description']);
    $expiry_date = $mysqli->real_escape_string($_POST['expiry_date']);
    $donor_id = $mysqli->real_escape_string($_POST['donor_id']);
    
    $sql = "INSERT INTO food_items (name, category, quantity, description, expiry_date, donor_id, admin_approved) 
            VALUES ('$name', '$category', '$quantity', '$description', '$expiry_date', $donor_id, 1)";
    
    if ($mysqli->query($sql)) {
        header("Location: manage_donations.php?success=Food item added successfully");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FDA</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .dashboard-nav {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 2px solid var(--light);
            padding-bottom: 15px;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        /* Vertical layout for sections */
        .sections-vertical {
            display: flex;
            flex-direction: column;
            gap: 30px;
            margin-top: 40px;
        }
        
        .sections-vertical .dashboard-section {
            width: 100%;
            margin-bottom: 0;
        }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="container">
        <div class="nav-brand">
            <a href="index.php" class="logo">FDA</a>
        </div>
        <div class="nav-menu">
            <a href="admindashboard.php" class="nav-link active">Dashboard</a>
            <a href="manage_users.php" class="nav-link">Manage Users</a>
            <a href="manage_donations.php" class="nav-link">Manage Donations</a>
            <a href="food-items.php" class="nav-link">Food Items</a>
            <a href="index.php" class="nav-link">Back to Site</a>
            <a href="admin-locations-map.php" class="nav-link">Locations Map</a>
        </div>
        <div class="nav-auth">
            <span style="color: var(--primary); font-weight: 600;">
                Welcome, <?php echo $_SESSION['user_name']; ?> (Admin)
            </span>
            <a href="logout.php" class="btn btn-outline">Logout</a>
        </div>
    </div>
</nav>

    <section class="dashboard">
        <div class="container">
            <h1 style="color: var(--primary); margin-bottom: 30px;">Admin Dashboard</h1>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="message message-success"><?php echo $_GET['success']; ?></div>
            <?php endif; ?>
            
            <div class="dashboard-stats">
                <?php
                $totalUsers = $mysqli->query("SELECT COUNT(*) as count FROM users WHERE role != 'admin'")->fetch_assoc()['count'];
                $totalDonors = $mysqli->query("SELECT COUNT(*) as count FROM users WHERE role = 'donor'")->fetch_assoc()['count'];
                $totalReceivers = $mysqli->query("SELECT COUNT(*) as count FROM users WHERE role = 'receiver'")->fetch_assoc()['count'];
                $totalFoodItems = $mysqli->query("SELECT COUNT(*) as count FROM food_items")->fetch_assoc()['count'];
                $pendingDonations = $mysqli->query("SELECT COUNT(*) as count FROM food_items WHERE admin_approved = 0")->fetch_assoc()['count'];
                $pendingRequests = $mysqli->query("SELECT COUNT(*) as count FROM food_requests WHERE status = 'pending'")->fetch_assoc()['count'];
                ?>
                
                <div class="stat-card">
                    <div class="stat-number"><?php echo $totalUsers; ?></div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $totalDonors; ?></div>
                    <div class="stat-label">Donors</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $totalReceivers; ?></div>
                    <div class="stat-label">Receivers</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $totalFoodItems; ?></div>
                    <div class="stat-label">Food Items</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $pendingDonations; ?></div>
                    <div class="stat-label">Pending Donations</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $pendingRequests; ?></div>
                    <div class="stat-label">Pending Requests</div>
                </div>
            </div>
            
            <!-- Vertical Sections: Recent Users above Recent Donations -->
            <div class="sections-vertical">
                <!-- Recent Users -->
                <div class="dashboard-section">
                    <h2>Recent Users</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $users = $mysqli->query("SELECT * FROM users WHERE role != 'admin' ORDER BY id DESC LIMIT 5");
                                
                                while($user = $users->fetch_assoc()) {
                                    $statusClass = $user['status'] == 'active' ? 'status-active' : 'status-pending';
                                    echo "<tr>
                                        <td>{$user['name']}</td>
                                        <td>{$user['email']}</td>
                                        <td><span class='status status-active'>{$user['role']}</span></td>
                                        <td><span class='status {$statusClass}'>{$user['status']}</span></td>
                                    </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <a href="manage_users.php" class="btn btn-success" style="display: inline-block; margin-top: 15px; text-decoration: none;">
                        <i class="fas fa-users"></i> View All Users
                    </a>                    
                </div>
                
                <!-- Recent Food Donations -->
                <div class="dashboard-section">
                    <h2>Recent Food Donations</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Food Item</th>
                                    <th>Donor</th>
                                    <th>Status</th>
                                    <th>Approved</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $donations = $mysqli->query("
                                    SELECT f.*, u.name as donor_name 
                                    FROM food_items f 
                                    JOIN users u ON f.donor_id = u.id 
                                    ORDER BY f.created_at DESC LIMIT 5
                                ");
                                
                                while($donation = $donations->fetch_assoc()) {
                                    $statusClass = $donation['status'] == 'available' ? 'status-active' : 'status-pending';
                                    $approvedClass = $donation['admin_approved'] ? 'status-active' : 'status-pending';
                                    $approvedText = $donation['admin_approved'] ? 'Yes' : 'No';
                                    
                                    echo "<tr>
                                        <td>{$donation['name']}</td>
                                        <td>{$donation['donor_name']}</td>
                                        <td><span class='status {$statusClass}'>{$donation['status']}</span></td>
                                        <td><span class='status {$approvedClass}'>{$approvedText}</span></td>
                                    </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <a href="manage_donations.php" class="btn btn-success" style="display: inline-block; margin-top: 15px; text-decoration: none;">
                        <i class="fas fa-hand-holding-heart"></i> View All Donations
                    </a>  
                </div>
            </div>
            
            <!-- Recent Requests -->
            <div class="dashboard-section" style="margin-top: 30px;">
                <h2>Recent Food Requests</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Food Item</th>
                                <th>Receiver</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Quantity</th>
                                <th>Urgency</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $requests = $mysqli->query("
                                SELECT fr.*, fi.name as food_name, u.name as receiver_name 
                                FROM food_requests fr 
                                JOIN food_items fi ON fr.food_item_id = fi.id 
                                JOIN users u ON fr.receiver_id = u.id 
                                ORDER BY fr.created_at DESC LIMIT 10
                            ");
                            
                            if ($requests && $requests->num_rows > 0) {
                                while($request = $requests->fetch_assoc()) {
                                    $statusClass = $request['status'] == 'pending' ? 'status-pending' : 
                                                 ($request['status'] == 'approved' ? 'status-active' : 'status-rejected');
                                    echo "<tr>
                                        <td>{$request['food_name']}</td>
                                        <td>{$request['receiver_name']}</td>
                                        <td>{$request['receiver_phone']}</td>
                                        <td>" . substr($request['receiver_address'], 0, 30) . "...</td>
                                        <td>{$request['requested_quantity']}</td>
                                        <td><span class='status status-active'>{$request['urgency']}</span></td>
                                        <td><span class='status {$statusClass}'>{$request['status']}</span></td>
                                        <td>";
                                    
                                    if ($request['status'] == 'pending') {
                                        echo "<button class='btn btn-success btn-sm' onclick='approveRequest({$request['id']})'>Approve</button>
                                              <button class='btn btn-danger btn-sm' onclick='rejectRequest({$request['id']})'>Reject</button>
                                              <button class='btn btn-info btn-sm' onclick='viewDetails({$request['id']})' title='View Details'>
                                                <i class='fas fa-eye'></i>
                                              </button>";
                                    } else if ($request['status'] == 'approved') {
                                        echo "<span class='status status-active'>Approved</span><br>
                                              <small>Contact: {$request['receiver_phone']}</small>";
                                    }
                                    
                                    echo "</td></tr>";
                                }
                            } else {
                                echo '<tr><td colspan="8" style="text-align: center; padding: 20px;">No food requests found</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- View Request Details Modal -->
    <div id="viewDetailsModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('viewDetailsModal')">&times;</span>
            <h2>Request Details</h2>
            <div id="requestDetails">
            </div>
        </div>
    </div>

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

    <script>
        function viewDetails(requestId) {
            fetch('get_request_details.php?id=' + requestId)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('requestDetails').innerHTML = data;
                    openModal('viewDetailsModal');
                })
                .catch(error => {
                    alert('Error loading details: ' + error);
                });
        }
        
        function approveRequest(requestId) {
            if (confirm('Approve this food request?')) {
                window.location.href = 'admindashboard.php?action=approve_request&request_id=' + requestId;
            }
        }
        
        function rejectRequest(requestId) {
            if (confirm('Reject this food request?')) {
                window.location.href = 'admindashboard.php?action=reject_request&request_id=' + requestId;
            }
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
</body>
</html>