<?php 
require_once 'includes/init.php';

require 'includes/db.php';
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FDA Food Donation</title>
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
                <a href="signup.php" class="btn btn-primary">Sign Up</a>
            </div>
        </div>
    </nav>

    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <h2>Login to Your Account</h2>
                
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $email = $mysqli->real_escape_string($_POST['email']);
                    $password = $_POST['password'];
                    
                    $sql = "SELECT * FROM users WHERE email = '$email'";
                    $result = $mysqli->query($sql);
                    
                    if ($result->num_rows > 0) {
                        $user = $result->fetch_assoc();
                        
                        if (password_verify($password, $user['password'])) {
                            if ($user['status'] !== 'active') {
                                echo '<div class="message message-error">Your account is inactive. Please contact administrator.</div>';
                            } else {
                                $_SESSION['user_id'] = $user['id'];
                                $_SESSION['user_name'] = $user['name'];
                                $_SESSION['user_email'] = $user['email'];
                                $_SESSION['user_role'] = $user['role'];
                                
                                redirectBasedOnRole();
                            }
                        } else {
                            echo '<div class="message message-error">Invalid password!</div>';
                        }
                    } else {
                        echo '<div class="message message-error">User not found!</div>';
                    }
                }
                ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                    
                    <div style="text-align: center; margin-top: 20px;">
                        <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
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