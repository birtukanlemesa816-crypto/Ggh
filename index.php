<?php
include 'config.php';
include 'session_manager.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ODA Hotel - Premium Booking Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <h1>🏨 ODA Hotel</h1>
            </div>
            
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php" class="nav-link active">Home</a></li>
                <li><a href="rooms.php" class="nav-link">Rooms</a></li>
                <li><a href="halls.php" class="nav-link">Halls</a></li>
                <li><a href="restaurant.php" class="nav-link">Restaurant</a></li>
                
                <?php if (isLoggedIn()): ?>
                    <li class="nav-profile">
                        <button class="nav-link profile-btn" id="profileBtn">👤 My Profile</button>
                        <div class="profile-dropdown" id="profileDropdown">
                            <a href="profile.php">View Profile</a>
                            <?php if (isAdmin()): ?>
                                <a href="admin_dashboard.php">Admin Panel</a>
                            <?php endif; ?>
                            <a href="logout.php">Logout</a>
                        </div>
                    </li>
                <?php else: ?>
                    <li><a href="signup.php" class="nav-link">Sign Up</a></li>
                    <li><a href="login.php" class="nav-link">Sign In</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Slideshow Section -->
    <section class="slideshow-container">
        <div class="slide fade">
            <img src="images/slideshow/hotel_slide_1.jpg" alt="Hotel View 1">
            <div class="slide-content">
                <h2>Welcome to ODA Hotel</h2>
                <p>Experience Luxury and Comfort</p>
            </div>
        </div>
        <div class="slide fade">
            <img src="images/slideshow/hotel_slide_2.jpg" alt="Hotel View 2">
            <div class="slide-content">
                <h2>Premium Rooms</h2>
                <p>Choose Your Perfect Stay</p>
            </div>
        </div>
        <div class="slide fade">
            <img src="images/slideshow/hotel_slide_3.jpg" alt="Hotel View 3">
            <div class="slide-content">
                <h2>Elegant Halls</h2>
                <p>Host Your Special Events</p>
            </div>
        </div>
        <div class="slide fade">
            <img src="images/slideshow/hotel_slide_4.jpg" alt="Hotel View 4">
            <div class="slide-content">
                <h2>Fine Dining</h2>
                <p>Taste Authentic Flavors</p>
            </div>
        </div>
        <div class="slide fade">
            <img src="images/slideshow/hotel_slide_5.jpg" alt="Hotel View 5">
            <div class="slide-content">
                <h2>Comfort & Quality</h2>
                <p>Your Satisfaction is Our Priority</p>
            </div>
        </div>
        <div class="slide fade">
            <img src="images/slideshow/hotel_slide_6.jpg" alt="Hotel View 6">
            <div class="slide-content">
                <h2>Book Your Experience</h2>
                <p>Create Unforgettable Memories</p>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <h2>About ODA Hotel</h2>
        <p>
            ODA Hotel is a premier destination for travelers seeking exceptional hospitality and unforgettable experiences. With our three distinct room categories—Deluxe, Standard, and Suite—we cater to every budget and preference, ensuring every guest finds their perfect accommodation. Our state-of-the-art facilities include elegant conference halls for corporate events, spacious banquet halls for celebrations, and cozy meeting rooms for business discussions. Whether you're visiting for business or leisure, our dedicated team is committed to providing personalized service and creating lasting memories through our world-class amenities and warm Ethiopian hospitality.
        </p>
    </section>

    <!-- Reviews Section -->
    <section class="reviews-section">
        <h2>Guest Reviews</h2>
        <div class="reviews-container">
            
            <!-- Review 1 -->
            <div class="review-card">
                <div class="reviewer-header">
                    <div class="avatar avatar-female">👩</div>
                    <div>
                        <h4>Fenet Debebe</h4>
                        <div class="rating">⭐⭐⭐⭐⭐</div>
                    </div>
                </div>
                <p class="review-text">The service at ODA Hotel was absolutely exceptional. The rooms are beautifully decorated and perfectly maintained. The staff went above and beyond to make my stay comfortable and memorable.</p>
            </div>

            <!-- Review 2 -->
            <div class="review-card">
                <div class="reviewer-header">
                    <div class="avatar avatar-female">👩</div>
                    <div>
                        <h4>Firaol Batire</h4>
                        <div class="rating">⭐⭐⭐⭐⭐</div>
                    </div>
                </div>
                <p class="review-text">Outstanding experience from check-in to check-out. The restaurant serves authentic Ethiopian cuisine that tastes like home. I highly recommend ODA Hotel to anyone visiting the city.</p>
            </div>

            <!-- Review 3 -->
            <div class="review-card">
                <div class="reviewer-header">
                    <div class="avatar avatar-male">👨</div>
                    <div>
                        <h4>Fetena Buta</h4>
                        <div class="rating">⭐⭐⭐⭐</div>
                    </div>
                </div>
                <p class="review-text">Great value for money with premium amenities. The conference hall is perfect for business meetings. The location is convenient and the facilities are modern.</p>
            </div>

            <!-- Review 4 -->
            <div class="review-card">
                <div class="reviewer-header">
                    <div class="avatar avatar-male">👨</div>
                    <div>
                        <h4>Dinaol Birhanu</h4>
                        <div class="rating">⭐⭐⭐⭐⭐</div>
                    </div>
                </div>
                <p class="review-text">I held my company's annual event at the banquet hall and everything was perfectly organized. The food quality was excellent and the venue looked stunning.</p>
            </div>

            <!-- Review 5 -->
            <div class="review-card">
                <div class="reviewer-header">
                    <div class="avatar avatar-male">👨</div>
                    <div>
                        <h4>Feyera Wakweya</h4>
                        <div class="rating">⭐⭐⭐⭐</div>
                    </div>
                </div>
                <p class="review-text">Excellent hotel with modern facilities and friendly staff. The rooms are comfortable and the dining experience is world-class. I'll definitely come back for my next visit.</p>
            </div>

        </div>
    </section>

    <!-- Location Section -->
    <section class="location-section">
        <h2>Our Location</h2>
        <div class="location-container">
            <div class="map-image">
                <img src="images/map/hotel_location_map.jpg" alt="Hotel Location Map">
            </div>
            <div class="location-info">
                <h3>Find Us Here</h3>
                <p><strong>Address:</strong> Addis Ababa, Ethiopia</p>
                <p><strong>Phone:</strong> +251 123 456 789</p>
                <p><strong>Email:</strong> info@odahotel.com</p>
                <p>Located in the heart of the city, ODA Hotel is easily accessible from major attractions and business districts. Our prime location makes it ideal for both leisure and business travelers.</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <h2>Get In Touch</h2>
        <div class="contact-container">
            <form class="contact-form" method="POST" action="process_contact.php">
                <input type="text" placeholder="Your Name" name="name" required>
                <input type="email" placeholder="Your Email" name="email" required>
                <textarea placeholder="Your Message" name="message" rows="5" required></textarea>
                <button type="submit" class="btn-primary">Send Message</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-section">
                <h4>About ODA Hotel</h4>
                <p>Premium hospitality and exceptional service since 2020.</p>
            </div>
            <div class="footer-section">
                <h4>Follow Us</h4>
                <div class="social-links">
                    <a href="https://facebook.com" target="_blank">Facebook</a>
                    <a href="https://twitter.com" target="_blank">Twitter</a>
                    <a href="https://instagram.com" target="_blank">Instagram</a>
                    <a href="https://linkedin.com" target="_blank">LinkedIn</a>
                </div>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <a href="rooms.php">Rooms</a>
                <a href="halls.php">Halls</a>
                <a href="restaurant.php">Restaurant</a>
                <a href="index.php#contact-section">Contact</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 ODA Hotel. All rights reserved. | Powered by ODA Management System</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>