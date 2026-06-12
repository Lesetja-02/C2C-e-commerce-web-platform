<?php
session_start();
require 'config.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


$stmt = $pdo->prepare("
    SELECT 
        orders.*,
        listings.title AS listing_title,
        listings.image AS listing_image,
        listings.price AS listing_price,
        categories.name AS category_name,
        payments.method AS payment_method,
        payments.status AS payment_status,
        payments.paid_at,
        delivery.status AS delivery_status,
        delivery.tracking_number,
        users.full_name AS seller_name
    FROM orders
    JOIN listings ON orders.listing_id = listings.listing_id
    JOIN categories ON listings.category_id = categories.category_id
    LEFT JOIN payments ON payments.order_id = orders.order_id
    LEFT JOIN delivery ON delivery.order_id = orders.order_id
    JOIN users ON listings.seller_id = users.user_id
    WHERE orders.buyer_id = ?
    ORDER BY orders.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    
    <title>My Orders — SA Entrepreneurial Marketplace</title>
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
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <section class="orders-section">

        <div class="orders-header">
            <h2>My Orders</h2>
            <p>Track all your purchases in one place</p>
        </div>

        <?php if (count($orders) > 0): ?>

            <?php foreach ($orders as $order): ?>

            <div class="order-card">

                
                <div class="order-top">
                    <div class="order-id">
                        <strong>Order #<?php echo $order['order_id']; ?></strong>
                        <span>Placed on <?php echo date('d M Y', strtotime($order['created_at'])); ?></span>
                    </div>
                    <div class="order-status-group">
                       
                        <span class="status-pill <?php echo $order['payment_status'] == 'successful' ? 'success' : 'pending'; ?>">
                            <?php if ($order['payment_status'] == 'successful'): ?>
                             Payment Approved
                            <?php else: ?>
                                ⏳ Payment Pending
                            <?php endif; ?>
                        </span>
                        
                        <span class="status-pill delivery">
                             <?php echo ucwords($order['delivery_status'] ?? 'Processing'); ?>
                        </span>
                    </div>
                </div>

                
                <div class="order-content">

                    
                    <div class="order-image">
                        <?php if (!empty($order['listing_image'])): ?>
                            <img src="images/<?php echo htmlspecialchars($order['listing_image']); ?>"
                                 alt="<?php echo htmlspecialchars($order['listing_title']); ?>"/>
                        <?php else: ?>
                            <div class="no-image-order">No Image</div>
                        <?php endif; ?>
                    </div>

                    
                    <div class="order-details">
                        <span class="order-category">
                            <?php echo htmlspecialchars($order['category_name']); ?>
                        </span>
                        <h3><?php echo htmlspecialchars($order['listing_title']); ?></h3>
                        <p>Sold by <strong><?php echo htmlspecialchars($order['seller_name']); ?></strong></p>
                        <p>Payment method: <strong><?php echo htmlspecialchars($order['payment_method'] ?? 'N/A'); ?></strong></p>
                        <?php if (!empty($order['paid_at'])): ?>
                            <p>Paid on: <strong><?php echo date('d M Y', strtotime($order['paid_at'])); ?></strong></p>
                        <?php endif; ?>
                    </div>

                    
                    <div class="order-right">
                        <p class="order-price">R <?php echo number_format($order['total_price'], 2); ?></p>

                        
                        <?php if ($order['payment_status'] == 'successful'): ?>
                            <div class="transaction-confirmed">
                                <p> Transaction Confirmed</p>
                                <p>Your payment has been approved and verified.</p>
                            </div>
                        <?php endif; ?>

                        
                        <?php if (!empty($order['delivery_status'])): ?>
                            <div class="delivery-message <?php echo $order['delivery_status'] == 'delivered' ? 'delivered' : ''; ?>">
                                <?php if ($order['delivery_status'] == 'order placed'): ?>
                                    <p> Order received and being processed</p>
                                <?php elseif ($order['delivery_status'] == 'payment confirmed'): ?>
                                    <p> Payment confirmed — seller is preparing your item</p>
                                <?php elseif ($order['delivery_status'] == 'dispatched'): ?>
                                    <p>Your item has been dispatched</p>
                                <?php elseif ($order['delivery_status'] == 'out for delivery'): ?>
                                    <p> Your product is out for delivery!</p>
                                    <p class="delivery-note">Your item is on its way and will arrive soon.</p>
                                <?php elseif ($order['delivery_status'] == 'delivered'): ?>
                                    <p> Your order has been delivered!</p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        
                        <?php if (!empty($order['tracking_number'])): ?>
                            <p class="tracking-num">
                                Tracking: <strong><?php echo htmlspecialchars($order['tracking_number']); ?></strong>
                            </p>
                        <?php endif; ?>

                        
                        <a href="tracking.php?order_id=<?php echo $order['order_id']; ?>" 
                           class="btn-track">
                            Track Order
                        </a>
                    </div>

                </div>

            </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="no-orders">
                <h3>No orders yet</h3>
                <p>You have not placed any orders yet. Start shopping to see your orders here.</p>
                <a href="listings.php" class="btn-shop-now">Browse Listings</a>
            </div>

        <?php endif; ?>

    </section>

    <footer>
        <div class="footer-bottom">
            <p>2026 SA Entrepreneurial Marketplace. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/javascript.js"></script>

</body>

</html>