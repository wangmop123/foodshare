<?php 
require_once 'includes/init.php';

require 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FDA Food Donation</title>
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
                <a href="index.php" class="nav-link active">Home</a>
                <a href="about.php" class="nav-link">About</a>
                <a href="food-items.php" class="nav-link">Food Items</a>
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
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>FDA Food Donation System</h1>
                <p>Connecting food donors with those in need. Reduce food waste and fight hunger in our community.</p>
                <div class="hero-buttons">
                    <?php if (!isLoggedIn()): ?>
                        <a href="signup.php?role=donor" class="btn btn-primary">Become a Donor</a>
                        <a href="signup.php?role=receiver" class="btn btn-secondary">Request Food</a>
                    <?php else: ?>
                        <a href="food-items.php" class="btn btn-primary">View Food Items</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <div class="steps">
                <div class="step">
                    <div class="step-icon">1</div>
                    <h3>Donate Food</h3>
                    <p>Register as a donor and list surplus food items that are safe to consume.</p>
                </div>
                <div class="step">
                    <div class="step-icon">2</div>
                    <h3>Admin Approval</h3>
                    <p>Our admin team verifies and approves food donations for quality and safety.</p>
                </div>
                <div class="step">
                    <div class="step-icon">3</div>
                    <h3>Receive Food</h3>
                    <p>Registered receivers can request approved food items.</p>
                </div>
            </div>
        </div>
    </section> 

    <section class="section">
        <div class="container">
            <h2 class="section-title">Our Impact</h2>
            <div class="impact-stats">
                <div class="stat">
                    <h3>1,000+</h3>
                    <p>Meals Shared</p>
                </div>
                <div class="stat">
                    <h3>200+</h3>
                    <p>Donors Connected</p>
                </div>
                <div class="stat">
                    <h3>500+</h3>
                    <p>People Helped</p>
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