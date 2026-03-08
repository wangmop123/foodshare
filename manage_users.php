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
            $check = $mysqli->query("SELECT role FROM users WHERE id = $id");
            if ($check->num_rows > 0) {
                $user = $check->fetch_assoc();
                if ($user['role'] != 'admin') {
                    $mysqli->query("DELETE FROM users WHERE id = $id");
                    $_SESSION['success'] = "User deleted successfully";
                } else {
                    $_SESSION['error'] = "Cannot delete admin user";
                }
            }
            break;
            
        case 'toggle_status':
            $result = $mysqli->query("SELECT status FROM users WHERE id = $id");
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $new_status = $user['status'] == 'active' ? 'inactive' : 'active';
                $mysqli->query("UPDATE users SET status = '$new_status' WHERE id = $id");
                $_SESSION['success'] = "User status updated";
            }
            break;
    }
    
    header("Location: manage_users.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $name = $mysqli->real_escape_string($_POST['name']);
    $email = $mysqli->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $mysqli->real_escape_string($_POST['role']);
    $phone = $mysqli->real_escape_string($_POST['phone']);
    $address = $mysqli->real_escape_string($_POST['address']);
    
    $check = $mysqli->query("SELECT id FROM users WHERE email = '$email'");
    if ($check->num_rows > 0) {
        $_SESSION['error'] = "Email already registered";
    } else {
        $sql = "INSERT INTO users (name, email, password, role, phone, address, status) 
                VALUES ('$name', '$email', '$password', '$role', '$phone', '$address', 'active')";
        
        if ($mysqli->query($sql)) {
            $_SESSION['success'] = "User added successfully";
        } else {
            $_SESSION['error'] = "Error: " . $mysqli->error;
        }
    }
    
    header("Location: manage_users.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - FDA Admin</title>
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
                <a href="manage_users.php" class="nav-link active">Manage Users</a>
                <a href="manage_donations.php" class="nav-link">Manage Donations</a>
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
                <h1>Manage Users</h1>
                <button class="btn btn-primary" onclick="openModal('addUserModal')">Add New User</button>
            </div>
            
            <?php 
            // Display messages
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
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $users = $mysqli->query("SELECT * FROM users WHERE role != 'admin' ORDER BY id DESC");
                        
                        if ($users && $users->num_rows > 0) {
                            while($user = $users->fetch_assoc()) {
                                $statusClass = $user['status'] == 'active' ? 'status-active' : 'status-pending';
                                echo "<tr>
                                    <td>{$user['id']}</td>
                                    <td>{$user['name']}</td>
                                    <td>{$user['email']}</td>
                                    <td><span class='status status-active'>{$user['role']}</span></td>
                                    <td>{$user['phone']}</td>
                                    <td><span class='status {$statusClass}'>{$user['status']}</span></td>
                                    <td>" . date('M d, Y', strtotime($user['created_at'])) . "</td>
                                    <td>
                                        <div class='action-buttons'>
                                            <button class='btn btn-warning btn-sm' onclick='toggleStatus({$user['id']})'>Toggle Status</button>
                                            <button class='btn btn-danger btn-sm' onclick='deleteUser({$user['id']})'>Delete</button>
                                        </div>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo '<tr><td colspan="8" style="text-align: center; padding: 20px;">No users found</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Add User Modal -->
    <div id="addUserModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('addUserModal')">&times;</span>
            <h2>Add New User</h2>
            <form method="POST" action="">
                <input type="hidden" name="add_user" value="1">
                
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" class="form-control" required minlength="6">
                </div>
                
                <div class="form-group">
                    <label>Role *</label>
                    <select name="role" class="form-control" required>
                        <option value="">Select Role</option>
                        <option value="donor">Donor</option>
                        <option value="receiver">Receiver</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" name="phone" class="form-control">
                </div>
                
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" class="form-control" rows="3"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Add User</button>
            </form>
        </div>
    </div>

    <script>
        function deleteUser(userId) {
            if (confirm('Delete this user?')) {
                window.location.href = 'manage_users.php?action=delete&id=' + userId;
            }
        }
        
        function toggleStatus(userId) {
            if (confirm('Toggle user status?')) {
                window.location.href = 'manage_users.php?action=toggle_status&id=' + userId;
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