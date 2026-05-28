<?php 
// Database connection eka config folder eken gannawa
include 'config/db.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Coffee Lounge | Premium Experience</title>
    <!-- Google Fonts -->
    <link href="https://googleapis.com" rel="stylesheet">
    <!-- CSS file eka link kireema -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Creative Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo"><span>☕</span> The Coffee Lounge</a>
            
            <!-- Mobile Toggle -->
            <div class="menu-toggle" id="mobile-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>

            <div class="nav-links" id="nav-links-container">
                <a href="index.php">Home</a>
                <a href="index.php#about">About</a>
                <a href="index.php#services">Services</a>
                <a href="index.php#contact">Contact</a>
                <a href="index.php#menu" class="menu-highlight">View Menu</a>
                <a href="book-table.php" class="book-nav-btn">Book a Table 📅</a>
                <a href="cart.php" class="cart-btn">
                    🛒 Cart <span id="cart-count" class="cart-badge"><?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : '0'; ?></span>
                </a>
                
                <!-- DYNAMIC LOGIN / REGISTRATION SECTION -->
                <?php if(isset($_SESSION['user_name'])) { ?>
                    <span class="user-welcome">👋 Hi, <?php echo $_SESSION['user_name']; ?></span>
                    <a href="logout.php" class="logout-nav-btn">Logout</a>
                <?php } else { ?>
                    <a href="login.php" class="login-nav-btn">Login</a>
                    <a href="register.php" class="register-nav-btn">Register</a>
                <?php } ?>
            </div>
        </div>
    </nav>

    <!-- SECTION 1: Shop Welcome & About Us (Pure CSS Coffee Cup with Saucer) -->
    <section id="about" class="about-section">
        <div class="about-container">
            <!-- Left Side: Pure CSS Animated Coffee Cup with Saucer -->
            <div class="about-image">
                <div class="css-coffee-cup">
                    <div class="vapour">
                        <span style="--i:1;"></span>
                        <span style="--i:3;"></span>
                        <span style="--i:16;"></span>
                        <span style="--i:5;"></span>
                        <span style="--i:20;"></span>
                    </div>
                    <div class="cup">
                        <div class="top-view">
                            <div class="coffee"></div>
                        </div>
                        <div class="handle"></div>
                    </div>
                    <!-- පීරිසිය එකතු කළ කොටස -->
                    <div class="saucer"></div>
                </div>
            </div>
            
            <!-- Right Side: Content Box -->
            <div class="about-content">
                <h1>Welcome to Our Premium Coffee Shop ☕</h1>
                <p>We craft the finest coffee experiences in town, using premium roasted beans and fresh ingredients daily. Whether you need a morning espresso boost or a relaxing evening hangout spot with delicious shorties, we have got you covered. Visit us today to experience true coffee artistry!</p>
            </div>
        </div>
    </section>

    <!-- SECTION 2: Our Services -->
    <section id="services" class="services-section">
        <h2>Our Services</h2>
        <div class="services-container">
            <div class="service-card">
                <h3>☕ Fresh Brewing</h3>
                <p>Hot, iced, or blended—crafted perfectly by our master baristas.</p>
            </div>
            <div class="service-card">
                <h3>📅 Table Reservation</h3>
                <p>Book your favorite table in advance for meetings or dates.</p>
            </div>
            <div class="service-card">
                <h3>🚗 Fast Delivery</h3>
                <p>Get your coffee and shorties delivered straight to your door.</p>
            </div>
        </div>
    </section>

        <!-- SECTION 3: Contact Us Details (Splitted with Visual Background) -->
    <section id="contact" class="contact-section">
        <div class="contact-container">
            <!-- Left Side: Communication Details -->
            <div class="contact-content">
                <h2>Contact Us</h2>
                <p>Have questions or want to host an event? Reach out to us anytime.</p>
                <div class="contact-info">
                    <p><strong>📍 Address:</strong> No. 123, Galle Road, Colombo 03, Sri Lanka</p>
                    <p><strong>📞 Phone:</strong> +94 11 234 5678 / +94 77 123 4567</p>
                    <p><strong>✉️ Email:</strong> info@premiumcoffeeshop.com</p>
                    <p><strong>🕒 Opening Hours:</strong> Daily from 7:00 AM to 10:00 PM</p>
                </div>
            </div>

            <!-- Right Side: Aesthetic Image / Map Visuals -->
            <div class="contact-image">
                <div class="coffee-shop-facade">
                    <div class="signboard">THE COFFEE LOUNGE</div>
                    <div class="window">
                        <div class="curtain"></div>
                        <div class="coffee-counter"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- SECTION 4: Menu List -->
    <section id="menu" class="menu-section">
        
        <h2>☕ Premium Coffee Menu</h2>
        <div class="menu-container">
            <?php
            $coffee_query = "SELECT * FROM products WHERE category = 'coffee'";
            $coffee_result = $conn->query($coffee_query);

            if ($coffee_result && $coffee_result->num_rows > 0) {
                while($row = $coffee_result->fetch_assoc()) {
                ?>
                    <div class="product-card">
                        <h3><?php echo $row['name']; ?></h3>
                        <p><?php echo $row['description']; ?></p>
                        <span class="price">Rs. <?php echo $row['price']; ?></span>
                        <button class="add-to-cart-btn" data-id="<?php echo $row['id']; ?>">Add to Cart</button>
                    </div>
                <?php 
                }
            } else {
                echo "<p>No coffee items found.</p>";
            }
            ?>
        </div>

        <h2>🥐 Tasty Shorties Menu</h2>
        <div class="menu-container">
            <?php
            $shorties_query = "SELECT * FROM products WHERE category = 'shorties'";
            $shorties_result = $conn->query($shorties_query);

            if ($shorties_result && $shorties_result->num_rows > 0) {
                while($row = $shorties_result->fetch_assoc()) {
                ?>
                    <div class="product-card">
                        <h3><?php echo $row['name']; ?></h3>
                        <p><?php echo $row['description']; ?></p>
                        <span class="price">Rs. <?php echo $row['price']; ?></span>
                        <button class="add-to-cart-btn" data-id="<?php echo $row['id']; ?>">Add to Cart</button>
                    </div>
                <?php 
                }
            } else {
                echo "<p>No shorties found.</p>";
            }
            ?>
        </div>

    </section>

    <!-- Footer -->
    <footer style="background-color: #6f4e37; color: white; text-align: center; padding: 20px 0; margin-top: 50px;">
        <p>&copy; 2026 Coffee Shop Project. All Rights Reserved.</p>
    </footer>

    <!-- JavaScript file eka link kireema -->
    <script src="assets/js/main.js"></script>
</body>
</html>
