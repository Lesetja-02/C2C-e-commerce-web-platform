<?php
session_start();
require 'config.php';


$listing_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;


if ($listing_id == 0) {
    header("Location: listings.php");
    exit();
}


$stmt = $pdo->prepare("
    SELECT 
        listings.*,
        categories.name AS category_name,
        users.full_name AS seller_name,
        users.phone AS seller_phone,
        users.province AS seller_province,
        users.created_at AS seller_joined
    FROM listings
    JOIN categories ON listings.category_id = categories.category_id
    JOIN users ON listings.seller_id = users.user_id
    WHERE listings.listing_id = ?
    AND listings.status = 'approved'
");
$stmt->execute([$listing_id]);
$listing = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$listing) {
    header("Location: listings.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    
    <header>
        <img src="Screenshot 2026-05-22 103122.png" class="logo-img"/>
        <nav>
    <a href="SouthAfricanEntrepreneurialMarketplace.php">Home</a>
    <a href="listings.php">Listings</a>
    <a href="orders.php">My Orders</a>
    <a href="messages.php">Messages</a>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php endif; ?>
</nav>
    </header>

    
    <div class="breadcrumb">
        <a href="SouthAfricanEntrepreneurialMarketplace.html">Home</a>
        <a href="listings.php">Listings</a> →
        <a href="listings.php?category=
            <?php echo urlencode($listing['category_name']); ?>">
            <?php echo htmlspecialchars($listing['category_name']); ?>
        </a> →
        <span><?php echo htmlspecialchars($listing['title']); ?></span>
    </div>

   
    <section class="product-section">

        
        <div class="product-image-box">
            <?php if (!empty($listing['image'])): ?>
                <img 
    src="images/<?php echo htmlspecialchars($listing['image']); ?>"
                    alt="<?php echo htmlspecialchars($listing['title']); ?>"
                />
            <?php else: ?>
                <div class="no-image-large">No Image Available</div>
            <?php endif; ?>
        </div>

        
        <div class="product-details">

            <small class="product-category">
                <?php echo htmlspecialchars($listing['category_name']); ?>
            </small>

            <h1><?php echo htmlspecialchars($listing['title']); ?></h1>

            <p class="product-price">
                R <?php echo number_format($listing['price'], 2); ?>
            </p>

            <div class="product-meta">
                <div class="meta-item">
                    <strong>Condition</strong>
                    <span><?php echo ucfirst($listing['condition_type']); ?></span>
                </div>
                <div class="meta-item">
                    <strong>Category</strong>
                    <span><?php echo htmlspecialchars($listing['category_name']); ?></span>
                </div>
                <div class="meta-item">
                    <strong>Listed</strong>
                    <span><?php echo date('d M Y', strtotime($listing['created_at'])); ?></span>
                </div>
            </div>

            <div class="product-description">
                <h3>Description</h3>
                <p><?php echo nl2br(htmlspecialchars($listing['description'])); ?></p>
            </div>

            <!-- ACTION BUTTONS -->
<div class="product-actions">

    <?php if (isset($_SESSION['user_id'])): ?>

        <a href="checkout.php?id=<?php echo $listing['listing_id']; ?>" class="btn-buy-now">
            Buy Now
        </a>

        <a href="messages.php?listing_id=<?php echo $listing['listing_id']; ?>&user_id=<?php echo $listing['seller_id']; ?>" class="btn-message-seller">
            Message Seller
        </a>

    <?php else: ?>

        <a href="login.php" class="btn-buy-now">
            Login to Buy
        </a>

        <a href="login.php" class="btn-message-seller">
            Login to Message
        </a>

    <?php endif; ?>

</div>

            
    </section>

   
    <section class="seller-section">

        <h3>About the Seller</h3>

        <div class="seller-card">
            <div class="seller-avatar">
                <?php echo strtoupper(substr($listing['seller_name'], 0, 1)); ?>
            </div>
            <div class="seller-info">
                <h4><?php echo htmlspecialchars($listing['seller_name']); ?></h4>
                <p> <?php echo htmlspecialchars($listing['seller_province']); ?></p>
                <p>Member since <?php echo date('M Y', strtotime($listing['seller_joined'])); ?></p>
            </div>
        </div>

    </section>

   
    <footer>
        <div class="footer-bottom">
            <p>2025 SA Entrepreneurial Marketplace. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/javascript.js"></script>

</body>

</html>