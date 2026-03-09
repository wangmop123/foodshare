<?php 
require_once 'includes/init.php';
require_once 'includes/db.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - FDA Food Donation</title>
    <link rel="stylesheet" href="css/style.css">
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
                <a href="food-items.php" class="nav-link">Food Items</a>
            </div>
            <div class="nav-auth">
                <a href="login.php" class="btn btn-outline">Login</a>
            </div>
        </div>
    </nav>

    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <h2>Create Your Account</h2>
                
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $name = $mysqli->real_escape_string($_POST['name']);
                    $email = $mysqli->real_escape_string($_POST['email']);
                    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $role = $mysqli->real_escape_string($_POST['role']);
                    $phone = $mysqli->real_escape_string($_POST['phone']);
                    $address = $mysqli->real_escape_string($_POST['address']);
                    
                    // Prevent admin signup
                    if($role != 'donor' && $role != 'receiver'){
                        $role = 'receiver'; // default fallback
                    }

                    // Check if email already exists
                    $checkEmail = $mysqli->query("SELECT id FROM users WHERE email = '$email'");
                    if ($checkEmail->num_rows > 0) {
                        echo '<div class="message message-error">Email already registered!</div>';
                    } else {
                        $sql = "INSERT INTO users (name, email, password, role, phone, address, status) 
                                VALUES ('$name', '$email', '$password', '$role', '$phone', '$address', 'active')";
                        if ($mysqli->query($sql)) {
                            echo '<div class="message message-success">Account created successfully! Please <a href="login.php">login</a>.</div>';
                        } else {
                            echo '<div class="message message-error">Error: ' . $mysqli->error . '</div>';
                        }
                    }
                }
                ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" class="form-control" required minlength="6">
                    </div>
                    
                    <div class="form-group">
                        <label for="role">I want to *</label>
                        <select id="role" name="role" class="form-control" required>
                            <option value="">Select Role</option>
                            <option value="donor">Donor</option>
                            <option value="receiver">Receiver</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Create Account</button>
                    
                    <div style="text-align: center; margin-top: 20px;">
                        <p>Already have an account? <a href="login.php">Login here</a></p>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>FDA Food Donation</h3>
                    <p>Bridging the gap between surplus food and those in need.</p>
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
                        <li>Email: info@fda.org</li>
                        <li>Phone: (123) 456-7890</li>
                        <li>Address: 123 Community St</li>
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