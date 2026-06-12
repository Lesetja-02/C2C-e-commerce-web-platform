<?php
session_start();
require 'config.php';

// Get featured listings from database dynamically
$featured = $pdo->query("
    SELECT listings.*, categories.name AS category_name,
           users.full_name AS seller_name
    FROM listings
    JOIN categories ON listings.category_id = categories.category_id
    JOIN users ON listings.seller_id = users.user_id
    WHERE listings.status = 'approved'
    ORDER BY listings.created_at DESC
    LIMIT 4
")->fetchAll(PDO::FETCH_ASSOC);

// Get categories
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>
    <title>SA Entrepreneurial Marketplace</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <section>
 <header>

       <center><img src="Screenshot 2026-05-22 103122.png" width="350" height="300" class="logo-img"/></center> 

        <nav>
    <a href="SouthAfricanEntrepreneurialMarketplace.php">Home</a>
    <a href="orders.php">Orders</a>
    <a href="listings.php">Messages</a>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
</nav>

        <form action="listings.php" method="GET">
    <input type="text" name="search" placeholder="Search for products, sellers...">
    <button type="submit">Search</button>
</form>

        <ul>
    <li><a href="listings.php">All</a></li>
    <li><a href="listings.php?category=Electronics">Electronics</a></li>
    <li><a href="listings.php?category=Clothing">Clothing</a></li>
    <li><a href="listings.php?category=Furniture">Furniture</a></li>
    <li><a href="listings.php?category=Books">Books</a></li>
</ul>

    </header>

    </section>

   
    <section class="first-bar">

    <p class="first-bar-badge">
        South Africa's Number 1 C2C Marketplace
    </p>

    <h2>
        Buy and Sell. Local. Trusted. South African.
    </h2>

    <p class="first-bar-description">
        Connect with verified sellers across South African region.
        From township entrepreneurs to side-hustlers.
    </p>

    <div class="first-bar-buttons">
        <a href="listings.php">Start Shopping</a>
        <a href="register.php">Start Selling</a>
    </div>

</section>

   <section class="second-bar">

        <h2>Trust and Safety</h2>

        <p><strong>Secure Payments</strong></p>
        <p>PayFast and Ozow protected</p>

        <p><strong>Verified Sellers</strong></p>
        <p>Verified accounts</p>

        <p><strong>Delivery Nationwide</strong></p>
        <p>Nationwide delivery</p>

        <p><strong>Direct Messaging</strong></p>
        <p>Chat before you buy</p>

        </section>

    <section class="categories">
    <h2>Categories</h2>
    <div class="category-grid">
        <?php foreach ($categories as $cat): ?>
        <div class="category-card">
            <a href="listings.php?category=<?php echo urlencode($cat['name']); ?>">
                <p><?php echo htmlspecialchars($cat['name']); ?></p>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</section>

</section>

    <section class="listings">
        <h2>Featured Listings</h2>

        <div class="listings-grid">
<div class="listing-card">
    <a href="product.php?id=1">
        <div class="listing-image">
            <img src="images/iphone_13_midnight_pure_back_iphone_13_midnight_pure_front_2-up_screen__usen_11.webp"/>
        </div>
        <div class="listing-body">
            <small class="listing-category">Electronics</small>
            <h3>iPhone 13 - 128GB Black</h3>
            <p class="listing-price">R 9 500</p>
            <div class="listing-footer">
                <span class="seller-name">Thabo M.</span>
            </div>
        </div>
    </a>
</div>

<div class="listing-card">
    <a href="product.php?id=14">
        <div class="listing-image">
            <img src="images/adidas.webp"/>
        </div>
        <div class="listing-body">
            <small class="listing-category">Clothing</small>
            <h3>Adidas Sneakers Size 9</h3>
            <p class="listing-price">R 900</p>
            <div class="listing-footer">
                <span class="seller-name">Nomsa K.</span>

            </div>
        </div>
    </a>
</div>

<div class="listing-card">
    <a href="product.php?id=3">
        <div class="listing-image">
            <img src="images/hplaptop.webp"/>
        </div>
        <div class="listing-body">
            <small class="listing-category">Electronics</small>
            <h3>HP Laptop i5 - Good Condition</h3>
            <p class="listing-price">R 8 900</p>
            <div class="listing-footer">
                <span class="seller-name">Sipho D.</span>

            </div>
        </div>
    </a>
</div>

<div class="listing-card">
    <a href="product.php?id=22">
        <div class="listing-image">
            <img src="images/couch.webp"/>
        </div>
        <div class="listing-body">
            <small class="listing-category">Furniture</small>
            <h3>L-Shape Couch Excellent Condition</h3>
            <p class="listing-price">R 6 000</p>
            <div class="listing-footer">
                <span class="seller-name">Lerato N.</span>

            </div>
        </div>
    </a>
</div>
    
</section>
   

    <footer>

        <h3>SAEM</h3>

        <p>
            SA Entrepreneurial Marketplace connects South African
            buyers and sellers securely.
        </p>

        <h4>Marketplace</h4>

        <ul>
            <li><a href="listings.php">Browse Listings</a></li>
            <li><a href="listings.php">Categories</a></li>
            <li><a href="listings.php">New Arrivals</a></li>
        </ul>

        <h4>Sell on SAEM</h4>

        <ul>
            <li><a href="register.php">Become a Seller</a></li>
            
        </ul>

        <h4>Support</h4>

        <ul>
            <li>Help Centre</li>
            <li><a href="tracking.php">Track My Order</a></li>
            <li><a href="message.php">Contact Us</a></li>
        </ul>

        <p>2026 SA Entrepreneurial Marketplace. All rights reserved.</p>
        <p>Created by Lesetja kgahlisho Matsena </p>

    </footer>

</body>

</html>