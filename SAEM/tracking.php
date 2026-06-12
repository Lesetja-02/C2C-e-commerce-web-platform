<?php
session_start();
require 'config.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;


if ($order_id == 0) {
    header("Location: SouthAfricanEntrepreneurialMarketplace.html");
    exit();
}


$stmt = $pdo->prepare("
    SELECT 
        orders.*,
        listings.title AS listing_title,
        listings.image AS listing_image,
        listings.price AS listing_price,
        listings.province AS listing_province,
        categories.name AS category_name,
        payments.method AS payment_method,
        payments.status AS payment_status,
        payments.paid_at,
        delivery.status AS delivery_status,
        delivery.tracking_number,
        delivery.updated_at AS delivery_updated,
        users.full_name AS seller_name
    FROM orders
    JOIN listings ON orders.listing_id = listings.listing_id
    JOIN categories ON listings.category_id = categories.category_id
    JOIN payments ON payments.order_id = orders.order_id
    JOIN delivery ON delivery.order_id = orders.order_id
    JOIN users ON listings.seller_id = users.user_id
    WHERE orders.order_id = ?
    AND orders.buyer_id = ?
");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$order) {
    header("Location: SouthAfricanEntrepreneurialMarketplace.html");
    exit();
}


$delivery_steps = [
    'order placed',
    'payment confirmed',
    'dispatched',
    'out for delivery',
    'delivered'
];


$current_step = array_search($order['delivery_status'], $delivery_steps);
if ($current_step === false) {
    $current_step = 0;
}
?>

<!DOCTYPE html>
<html>

<head>
   
    <title>Track Order — SA Entrepreneurial Marketplace</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

   
    <header>
        <img src="Screenshot 2026-05-22 103122.png" class="logo-img"/>
        <nav>
            <a href="SouthAfricanEntrepreneurialMarketplace.php">Home</a>
            <a href="listings.php">Listings</a>
            <a href="messages.php">Messages</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

   
    <section class="tracking-section">

        
        <div class="tracking-header">
            <h2>Order Tracking</h2>
            <p>Tracking Number: 
                <strong>
                    <?php echo htmlspecialchars($order['tracking_number']); ?>
                </strong>
            </p>
        </div>

        
        <div class="progress-container">

            <?php foreach ($delivery_steps as $index => $step): ?>

            <div class="progress-step 
                <?php echo $index <= $current_step ? 'completed' : ''; ?>
                <?php echo $index == $current_step ? 'active' : ''; ?>">

                <div class="step-circle">
                    <?php if ($index < $current_step): ?>
                        ✓
                    <?php else: ?>
                        <?php echo $index + 1; ?>
                    <?php endif; ?>
                </div>

                <div class="step-label">
                    <?php echo ucwords($step); ?>
                </div>

            </div>

            <?php if ($index < count($delivery_steps) - 1): ?>
                <div class="progress-line 
                    <?php echo $index < $current_step ? 'completed' : ''; ?>">
                </div>
            <?php endif; ?>

            <?php endforeach; ?>

        </div>

        
        <div class="status-message 
            <?php echo $order['delivery_status'] == 'delivered' ? 'delivered' : ''; ?>">

            <?php if ($order['delivery_status'] == 'order placed'): ?>
                <h3> Order Placed Successfully</h3>
                <p>Your order has been placed and is waiting for confirmation.</p>

            <?php elseif ($order['delivery_status'] == 'payment confirmed'): ?>
                <h3>Payment Confirmed</h3>
                <p>Your payment has been confirmed. The seller is preparing your item.</p>

            <?php elseif ($order['delivery_status'] == 'dispatched'): ?>
                <h3> Order Dispatched</h3>
                <p>Your item has been dispatched and is on its way to you.</p>

            <?php elseif ($order['delivery_status'] == 'out for delivery'): ?>
                <h3> Out for Delivery</h3>
                <p>Your item is out for delivery and will arrive soon.</p>

            <?php elseif ($order['delivery_status'] == 'delivered'): ?>
                <h3> Order Delivered</h3>
                <p>Your item has been delivered successfully. Enjoy your purchase!</p>

            <?php endif; ?>

        </div>

        
        <div class="tracking-grid">

           
            <div class="tracking-card">
                <h3>Order Details</h3>
                <div class="detail-row">
                    <span>Order ID</span>
                    <strong>#<?php echo $order['order_id']; ?></strong>
                </div>
                <div class="detail-row">
                    <span>Order Date</span>
                    <strong>
                        <?php echo date('d M Y', strtotime($order['created_at'])); ?>
                    </strong>
                </div>
                <div class="detail-row">
                    <span>Item</span>
                    <strong>
                        <?php echo htmlspecialchars($order['listing_title']); ?>
                    </strong>
                </div>
                <div class="detail-row">
                    <span>Seller</span>
                    <strong>
                        <?php echo htmlspecialchars($order['seller_name']); ?>
                    </strong>
                </div>
                <div class="detail-row">
                    <span>Total Paid</span>
                    <strong class="amount">
                        R <?php echo number_format($order['total_price'], 2); ?>
                    </strong>
                </div>
            </div>

            
            <div class="tracking-card">
                <h3>Payment Details</h3>
                <div class="detail-row">
                    <span>Payment Method</span>
                    <strong>
                        <?php echo htmlspecialchars($order['payment_method']); ?>
                    </strong>
                </div>
                <div class="detail-row">
                    <span>Payment Status</span>
                    <strong class="status-badge 
                        <?php echo $order['payment_status'] == 'successful' ? 'success' : 'pending'; ?>">
                        <?php echo ucfirst($order['payment_status']); ?>
                    </strong>
                </div>
                <div class="detail-row">
                    <span>Date Paid</span>
                    <strong>
                        <?php echo $order['paid_at'] 
                            ? date('d M Y', strtotime($order['paid_at'])) 
                            : 'Pending'; ?>
                    </strong>
                </div>
            </div>

           
            <div class="tracking-card">
                <h3>Delivery Details</h3>
                <div class="detail-row">
                    <span>Delivery Address</span>
                    <strong>
                        <?php echo nl2br(htmlspecialchars($order['delivery_address'])); ?>
                    </strong>
                </div>
                <div class="detail-row">
                    <span>Current Status</span>
                    <strong>
                        <?php echo ucwords($order['delivery_status']); ?>
                    </strong>
                </div>
                <div class="detail-row">
                    <span>Last Updated</span>
                    <strong>
                        <?php echo date('d M Y H:i', strtotime($order['delivery_updated'])); ?>
                    </strong>
                </div>
            </div>

        </div>

       

    </section>

   
    <footer>
        <div class="footer-bottom">
            <p>2025 SA Entrepreneurial Marketplace. All rights reserved.</p>
        </div>
    </footer>

    
    <script>
        const currentStep = <?php echo $current_step; ?>;
        const totalSteps  = <?php echo count($delivery_steps); ?>;
    </script>

    <script src="js/javascript.js"></script>

</body>

</html>