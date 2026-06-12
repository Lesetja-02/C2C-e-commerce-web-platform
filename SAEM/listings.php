<?php
session_start();
require 'config.php';


$selected_category = isset($_GET['category']) ? trim($_GET['category']) : '';


$search = isset($_GET['search']) ? trim($_GET['search']) : '';


$sql = "SELECT listings.*, categories.name AS category_name 
        FROM listings 
        JOIN categories ON listings.category_id = categories.category_id
        WHERE listings.status = 'approved'";

$params = [];


if (!empty($selected_category)) {
    $sql .= " AND categories.name = ?";
    $params[] = $selected_category;
}


if (!empty($search)) {
    $sql .= " AND (listings.title LIKE ? OR listings.description LIKE ?)";
    $params[] = "%" . $search . "%";
    $params[] = "%" . $search . "%";
}


$sql .= " ORDER BY listings.created_at DESC";


$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$listings = $stmt->fetchAll(PDO::FETCH_ASSOC);


$cat_stmt = $pdo->query("SELECT * FROM categories");
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>
   
    <title>Listings — SA Entrepreneurial Marketplace</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

   
    <header>
        <img src="Screenshot 2026-05-22 103122.png" class="logo-img"/>
        <nav>
            <a href="SouthAfricanEntrepreneurialMarketplace.php">Home</a>
            <a href="orders.php">Orders</a>
            <a href="messages.php">Messages</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>

      
        <form action="listings.php" method="GET" class="search-form">
            <input 
                type="text" 
                name="search" 
                placeholder="Search for products, sellers..."
                value="<?php echo htmlspecialchars($search); ?>"
            >
            <button type="submit">Search</button>
        </form>

        
        <ul>
            <li>
                <a href="listings.php" 
                   class="<?php echo empty($selected_category) ? 'active' : ''; ?>">
                   All
                </a>
            </li>
            <?php foreach ($categories as $category): ?>
            <li>
                <a href="listings.php?category=<?php echo urlencode($category['name']); ?>"
                   class="<?php echo ($selected_category == $category['name']) ? 'active' : ''; ?>">
                   <?php echo htmlspecialchars($category['name']); ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>

    </header>

   
    <section class="listings-page">

       
        <div class="listings-header">
            <h2>
                <?php if (!empty($selected_category)): ?>
                    <?php echo htmlspecialchars($selected_category); ?> Listings
                <?php elseif (!empty($search)): ?>
                    Search results for "<?php echo htmlspecialchars($search); ?>"
                <?php else: ?>
                    All Listings
                <?php endif; ?>
            </h2>
            <p class="results-count">
                <?php echo count($listings); ?> 
                <?php echo count($listings) == 1 ? 'listing' : 'listings'; ?> found
            </p>
        </div>

        
        <?php if (count($listings) > 0): ?>

            <div class="listings-grid">

                <?php foreach ($listings as $listing): ?>

                <div class="listing-card">
                    <a href="product.php?id=<?php echo $listing['listing_id']; ?>">

                        <div class="listing-image">
                            <?php if (!empty($listing['image'])): ?>
                                <img src="images/<?php echo htmlspecialchars($listing['image']); ?>"
                                     alt="<?php echo htmlspecialchars($listing['title']); ?>"/>
                            <?php else: ?>
                                <div class="no-image">No Image</div>
                            <?php endif; ?>
                        </div>

                        <div class="listing-body">
                            <small class="listing-category">
                                <?php echo htmlspecialchars($listing['category_name']); ?>
                            </small>
                            <h3><?php echo htmlspecialchars($listing['title']); ?></h3>
                            <p class="listing-price">
                                R <?php echo number_format($listing['price'], 2); ?>
                            </p>
                            <div class="listing-footer">
                                <span class="listing-condition">
                                    <?php echo ucfirst($listing['condition_type']); ?>
                                </span>
                            </div>
                        </div>

                    </a>
                </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

           
            <div class="no-listings">
                <h3>No listings found</h3>
                <?php if (!empty($search)): ?>
                    <p>No results for "<?php echo htmlspecialchars($search); ?>". Try a different search term.</p>
                <?php elseif (!empty($selected_category)): ?>
                    <p>No listings in <?php echo htmlspecialchars($selected_category); ?> yet.</p>
                <?php else: ?>
                    <p>No listings available at the moment. Check back soon!</p>
                <?php endif; ?>
                <a href="listings.php" class="btn-back">View All Listings</a>
            </div>

        <?php endif; ?>

    </section>

  
    <footer>
        <div class="footer-bottom">
            <p>2025 SA Entrepreneurial Marketplace. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/javascript.js"></script>

</body>

</html>