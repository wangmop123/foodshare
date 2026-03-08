<?php
require_once 'includes/init.php';

require_once 'includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$mysqli = new mysqli('localhost', 'root', '', 'foodshare_db');

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    
    switch ($action) {
        case 'delete':
            $mysqli->query("DELETE FROM food_items WHERE id = $id");
            $_SESSION['success'] = "Donation deleted";
            break;
            
        case 'approve':
            $mysqli->query("UPDATE food_items SET admin_approved = 1 WHERE id = $id");
            $_SESSION['success'] = "Donation approved";
            break;
    }
    
    header("Location: manage_donations.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_food'])) {
    $name = $mysqli->real_escape_string($_POST['food_name']);
    $category = $mysqli->real_escape_string($_POST['category']);
    $quantity = $mysqli->real_escape_string($_POST['quantity']);
    $description = $mysqli->real_escape_string($_POST['description']);
    $expiry_date = $mysqli->real_escape_string($_POST['expiry_date']);
    $donor_id = intval($_POST['donor_id']);
    
    $sql = "INSERT INTO food_items (name, category, quantity, description, expiry_date, donor_id, admin_approved) 
            VALUES ('$name', '$category', '$quantity', '$description', '$expiry_date', $donor_id, 1)";
    
    if ($mysqli->query($sql)) {
        $_SESSION['success'] = "Food item added";
    } else {
        $_SESSION['error'] = "Error: " . $mysqli->error;
    }
    
    header("Location: manage_donations.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Donations - FDA Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="index.php" class="logo">FDA</a>
            </div>
            <div class="nav-menu">
                <a href="admindashboard.php" class="nav-link">Dashboard</a>
                <a href="manage_users.php" class="nav-link">Manage Users</a>
                <a href="manage_donations.php" class="nav-link active">Manage Donations</a>
                <a href="food-items.php" class="nav-link">Food Items</a>
                <a href="index.php" class="nav-link">Back to Site</a>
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
            <div class="section-header">
                <h1>Manage Donations</h1>
                <button class="btn btn-primary" onclick="openModal('addFoodModal')">Add Food Item</button>
            </div>
            
            <?php 
            if (isset($_SESSION['success'])) {
                echo '<div class="message message-success">' . $_SESSION['success'] . '</div>';
                unset($_SESSION['success']);
            }
            if (isset($_SESSION['error'])) {
                echo '<div class="message message-error">' . $_SESSION['error'] . '</div>';
                unset($_SESSION['error']);
            }
            ?>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Food Item</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Donor</th>
                            <th>Expiry</th>
                            <th>Status</th>
                            <th>Approved</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $donations = $mysqli->query("
                            SELECT f.*, u.name as donor_name 
                            FROM food_items f 
                            JOIN users u ON f.donor_id = u.id 
                            ORDER BY f.created_at DESC
                        ");
                        
                        if ($donations && $donations->num_rows > 0) {
                            while($donation = $donations->fetch_assoc()) {
                                $statusClass = $donation['status'] == 'available' ? 'status-active' : 
                                             ($donation['status'] == 'claimed' ? 'status-pending' : 'status-rejected');
                                $approvedClass = $donation['admin_approved'] ? 'status-active' : 'status-pending';
                                $approvedText = $donation['admin_approved'] ? 'Yes' : 'No';
                                
                                echo "<tr>
                                    <td>{$donation['id']}</td>
                                    <td>{$donation['name']}</td>
                                    <td>{$donation['category']}</td>
                                    <td>{$donation['quantity']}</td>
                                    <td>{$donation['donor_name']}</td>
                                    <td>" . date('M d, Y', strtotime($donation['expiry_date'])) . "</td>
                                    <td><span class='status {$statusClass}'>{$donation['status']}</span></td>
                                    <td><span class='status {$approvedClass}'>{$approvedText}</span></td>
                                    <td>
                                        <div class='action-buttons'>";
                                
                                if (!$donation['admin_approved']) {
                                    echo "<button class='btn btn-success btn-sm' onclick='approveDonation({$donation['id']})'>Approve</button>";
                                }
                                
                                echo "<button class='btn btn-danger btn-sm' onclick='deleteDonation({$donation['id']})'>Delete</button>
                                        </div>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo '<tr><td colspan="9" style="text-align: center; padding: 20px;">No donations found</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Add Food Modal -->
    <div id="addFoodModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('addFoodModal')">&times;</span>
            <h2>Add Food Item</h2>
            <form method="POST" action="">
                <input type="hidden" name="add_food" value="1">
                
                <div class="form-group">
                    <label>Food Name *</label>
                    <input type="text" name="food_name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" class="form-control" required>
                        <option value="">Select Category</option>
                        <option value="vegetables">Vegetables</option>
                        <option value="fruits">Fruits</option>
                        <option value="dairy">Dairy</option>
                        <option value="grains">Grains</option>
                        <option value="prepared">Prepared Food</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Quantity *</label>
                    <input type="text" name="quantity" class="form-control" required placeholder="e.g., 5 kg">
                </div>
                
                <div class="form-group">
                    <label>Expiry Date *</label>
                    <input type="date" name="expiry_date" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="form-group">
                    <label>Select Donor *</label>
                    <select name="donor_id" class="form-control" required>
                        <option value="">Select Donor</option>
                        <?php
                        $donors = $mysqli->query("SELECT id, name FROM users WHERE role = 'donor'");
                        while($donor = $donors->fetch_assoc()) {
                            echo "<option value='{$donor['id']}'>{$donor['name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Add Food Item</button>
            </form>
        </div>
    </div>

    <script>
        function deleteDonation(donationId) {
            if (confirm('Delete this donation?')) {
                window.location.href = 'manage_donations.php?action=delete&id=' + donationId;
            }
        }
        
        function approveDonation(donationId) {
            if (confirm('Approve this donation?')) {
                window.location.href = 'manage_donations.php?action=approve&id=' + donationId;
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