<?php require 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - FDA Food Donation</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Additional inline styles for about page */
        .about-hero {
            background: linear-gradient(135deg, #2E8B57 0%, #1F6B45 100%);
            color: white;
            padding: 120px 0 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .about-hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto 40px;
            opacity: 0.9;
        }
        
        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 50px;
        }
        
        .stat-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }
        
        .stat-item i {
            font-size: 2.5rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 10px;
        }
        
        .stat-item span {
            font-size: 1.1rem;
            font-weight: 500;
        }
        
        .about-story {
            padding: 100px 0;
            background: white;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-title {
            font-size: 2.8rem;
            color: #2E8B57;
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: #FF6B35;
            border-radius: 2px;
        }
        
        .section-subtitle {
            color: #6C757D;
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .story-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }
        
        .story-text h3 {
            font-size: 2rem;
            color: #343A40;
            margin-bottom: 25px;
        }
        
        .story-text p {
            margin-bottom: 25px;
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
        }
        
        .story-highlights {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 30px;
        }
        
        .highlight {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        

        
        .highlight span {
            font-weight: 800;
            color: #28A745;
            
        }
        
        .image-wrapper {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .story-img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            display: block;
        }
        
        .image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            color: white;
            padding: 30px;
        }
        
        .image-overlay h4 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }
        
        .mission-vision {
            padding: 100px 0;
            background: linear-gradient(to bottom, #f8f9fa, white);
        }
        
        .mv-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .mv-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border-top: 5px solid transparent;
        }
        
        .mission-card {
            border-top-color: #2E8B57;
        }
        
        .vision-card {
            border-top-color: #FF6B35;
        }
        
        .values-card {
            border-top-color: #6f42c1;
        }
        
        .mv-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }
        
        .mv-card h3 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: #343A40;
        }
        
        .mv-card p {
            color: #6C757D;
            line-height: 1.7;
            margin-bottom: 25px;
        }
        
        .values-list {
            list-style: none;
            margin-top: 20px;
        }
        
        .values-list li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .values-list li:last-child {
            border-bottom: none;
        }
        
        .values-list i {
            color: #2E8B57;
        }
        
        .mv-footer {
            margin-top: 20px;
        }
        
        .btn-read-more {
            color: #2E8B57;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-read-more:hover {
            gap: 12px;
        }
        
        .team-section {
            padding: 100px 0;
            background: white;
        }
        
        .team-members {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 40px;
        }
        
        .team-member {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            text-align: center;
            padding-bottom: 30px;
        }
        
        .team-member:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }
        
        .member-photo {
            position: relative;
            height: 250px;
            overflow: hidden;
        }
        
        .member-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .team-member:hover .member-photo img {
            transform: scale(1.1);
        }
        
        .member-social {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 15px;
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .team-member:hover .member-social {
            transform: translateY(0);
            opacity: 1;
        }
        
        .member-social a {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2E8B57;
            text-decoration: none;
        }
        
        .member-social a:hover {
            background: #2E8B57;
            color: white;
            transform: translateY(-3px);
        }
        
        .team-member h3 {
            margin: 25px 0 5px;
            color: #343A40;
            font-size: 1.5rem;
        }
        
        .member-role {
            color: #2E8B57;
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }
        
        .team-member p {
            color: #6C757D;
            padding: 0 20px;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .member-skills {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            padding: 0 20px;
        }
        
        .skill-tag {
            background: #F8F9FA;
            color: #2E8B57;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .partners-section {
            padding: 100px 0;
            background: linear-gradient(to bottom, white, #f8f9fa);
        }
        
        .partners-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .partner {
            background: white;
            border-radius: 15px;
            padding: 40px 25px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .partner:hover {
            border-color: #2E8B57;
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        

        .partner h4 {
            font-size: 1.4rem;
            margin-bottom: 15px;
            color: #343A40;
        }
        
        .partner p {
            color: #6C757D;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .partner-stats {
            margin-top: 20px;
        }
        
        .partner-stats span {
            display: inline-block;
            background: #F8F9FA;
            color: #2E8B57;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.9rem;
        }
        


        
        .cta-section {
            padding: 100px 0;
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), 
                        url('https://images.unsplash.com/photo-1519996529931-28324d5a630e?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
        }
        
        .cta-content h2 {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        
        .cta-content p {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto 40px;
            opacity: 0.9;
        }
        
        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
        }
        
        .cta-buttons .btn {
            min-width: 180px;
        }
        
        @media (max-width: 992px) {
            .story-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .about-hero h1 {
                font-size: 2.8rem;
            }
            
            .section-title {
                font-size: 2.3rem;
            }
        }
        
        @media (max-width: 768px) {
            .hero-stats {
                flex-direction: column;
                gap: 30px;
            }
            
            .mv-cards,
            .team-members,
            .partners-grid,
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .about-hero {
                padding: 80px 0 60px;
            }
            
            .about-hero h1 {
                font-size: 2.3rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 480px) {
            .section-title {
                font-size: 2rem;
            }
            
            .stat-box h3 {
                font-size: 2.8rem;
            }
            
            .team-member,
            .partner,
            .mv-card {
                padding: 30px 20px;
            }
            
            .cta-content h2 {
                font-size: 2.2rem;
            }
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
                <a href="index.php" class="nav-link">Home</a>
                <a href="about.php" class="nav-link active">About</a>
                <a href="food-items.php" class="nav-link">Food Items</a>
            </div>
            <div class="nav-auth">
                <?php if (isLoggedIn()): ?>
                    <span style="color: #2E8B57; font-weight: 600;">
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

    <section class="about-hero">
        <div class="container">
            <div class="hero-content">
                <h1>About FoodShare Connect</h1>
                <p class="hero-subtitle">Learn about our mission to reduce food waste and fight hunger by connecting communities</p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <i class="fas fa-heart"></i>
                        <span>Since 2020</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-users"></i>
                        <span>1000+ Volunteers</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-utensils"></i>
                        <span>50+ Partners</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="about-story">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Journey</h2>
            </div>
            <div class="story-content">
                <div class="story-text">
                    <h3>Our Story</h3>
                    <p>FoodShare Connect was founded in 2020 with a simple yet powerful vision: to create a world where no food goes to waste while people go hungry. What started as a small community initiative has grown into a robust platform connecting thousands of donors with those in need.</p>
                    <p>We believe that surplus food should nourish people, not landfills. Our innovative approach bridges the gap between food businesses with excess inventory and communities facing food insecurity.</p>
                    <div class="story-highlights">
                        <div class="highlight">
                            <span>Founded in 2020</span>
                        </div>
                        <div class="highlight">
                            <span>15+ Cities Covered</span>
                        </div>
                        <div class="highlight">
                            <span>100K+ Meals Shared</span>
                        </div>
                    </div>
                </div>
                <div class="story-image">
                    <div class="image-wrapper">
                        <img src="image/food donation.avif" alt="Our Story" class="story-img">
                        <div class="image-overlay">
                            <h4>Making a Difference Together</h4>
                            <p>Community-driven impact since day one</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="mission-vision">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Mission & Vision</h2>
            </div>
            <div class="mv-cards">
                <div class="mv-card mission-card">

                    <h3>Our Mission</h3>
                    <p>To eliminate food waste and hunger by creating an efficient, transparent platform that connects food donors with communities in need, ensuring nutritious food reaches those who need it most.</p>
                    <div class="mv-footer">
                        <a href="#" class="btn-read-more">Learn More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="mv-card vision-card">

                    <h3>Our Vision</h3>
                    <p>A world where every community has reliable access to nutritious food, and where surplus food is valued as a resource to be shared, not wasted.</p>
                    <div class="mv-footer">
                        <a href="#" class="btn-read-more">Learn More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="mv-card values-card">

                    <h3>Our Values</h3>
                    <p>Compassion, Sustainability, Community, Transparency, and Innovation guide everything we do at FoodShare Connect.</p>
                    <ul class="values-list">
                        <li><i class="fas fa-hand-holding-heart"></i> Compassion</li>
                        <li><i class="fas fa-leaf"></i> Sustainability</li>
                        <li><i class="fas fa-users"></i> Community</li>
                        <li><i class="fas fa-eye"></i> Transparency</li>
                        <li><i class="fas fa-lightbulb"></i> Innovation</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Meet Our Team</h2>
            </div>
            <div class="team-members">
                <div class="team-member">
                    <div class="member-photo">
                        <img src="image/d3.webp" alt="Sarah Johnson">
                        <div class="member-social">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                    <h3>Sarah Johnson</h3>
                    <p class="member-role">Founder & CEO</p>
                    <p>Former restaurant owner passionate about reducing food waste and serving communities.</p>
                    <div class="member-skills">
                        <span class="skill-tag">Leadership</span>
                        <span class="skill-tag">Strategy</span>
                        <span class="skill-tag">Community</span>
                    </div>
                </div>
                <div class="team-member">
                    <div class="member-photo">
                        <img src="image/d1.webp" alt="Michael Chen">
                        <div class="member-social">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                    <h3>Michael Chen</h3>
                    <p class="member-role">Operations Director</p>
                    <p>Logistics expert with 10+ years in supply chain management and food distribution.</p>
                    <div class="member-skills">
                        <span class="skill-tag">Logistics</span>
                        <span class="skill-tag">Operations</span>
                        <span class="skill-tag">Supply Chain</span>
                    </div>
                </div>
                <div class="team-member">
                    <div class="member-photo">
                        <img src="image/d2.webp" alt="Maria Rodriguez">
                        <div class="member-social">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                    <h3>Maria Rodriguez</h3>
                    <p class="member-role">Community Manager</p>
                    <p>Social worker dedicated to connecting resources with those who need them most.</p>
                    <div class="member-skills">
                        <span class="skill-tag">Community</span>
                        <span class="skill-tag">Outreach</span>
                        <span class="skill-tag">Social Work</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partners Section -->
    <section class="partners-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Partners</h2>
            </div>
            <div class="partners-grid">
                <div class="partner">

                    <h4>Local Restaurants</h4>
                    <p>Partnering with local eateries to rescue surplus food</p>
                    <div class="partner-stats">
                        <span>200+ Partners</span>
                    </div>
                </div>
                <div class="partner">

                    <h4>Grocery Chains</h4>
                    <p>Working with supermarkets to reduce food waste</p>
                    <div class="partner-stats">
                        <span>50+ Stores</span>
                    </div>
                </div>
                <div class="partner">

                    <h4>Food Banks</h4>
                    <p>Collaborating with food banks for wider distribution</p>
                    <div class="partner-stats">
                        <span>30+ Food Banks</span>
                    </div>
                </div>
                <div class="partner">

                    <h4>Community Centers</h4>
                    <p>Connecting with local centers to reach those in need</p>
                    <div class="partner-stats">
                        <span>100+ Centers</span>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Join Our Mission</h2>
                <p>Be part of the solution. Whether you're a donor, volunteer, or recipient, you can help us make a difference.</p>
                <div class="cta-buttons">
                    <a href="signup.php" class="btn btn-primary">Join Now</a>
                    <a href="food-items.php" class="btn btn-outline">Browse Food Items</a>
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