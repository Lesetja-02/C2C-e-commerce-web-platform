<?php
session_start();
require '../config.php';
require 'auth.php';

$page_title = "Dashboard";

$total_users    = $pdo->query("SELECT COUNT(*) FROM users WHERE role != 'admin'")->fetchColumn();
$total_listings = $pdo->query("SELECT COUNT(*) FROM listings")->fetchColumn();
$total_orders   = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_revenue  = $pdo->query("SELECT SUM(amount) FROM payments WHERE status = 'successful'")->fetchColumn();
$pending_listings = $pdo->query("SELECT COUNT(*) FROM listings WHERE status = 'pending'")->fetchColumn();
$pending_sellers  = $pdo->query("SELECT COUNT(*) FROM users WHERE seller_status = 'pending' AND role = 'seller'")->fetchColumn();

$recent_orders = $pdo->query("
    SELECT orders.*, listings.title AS listing_title, users.full_name AS buyer_name
    FROM orders
    JOIN listings ON orders.listing_id = listings.listing_id
    JOIN users ON orders.buyer_id = users.user_id
    ORDER BY orders.created_at DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    
    <title>Dashboard — SAEM Admin</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="admin-body">

<?php require 'header.php'; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'access_denied'): ?>
            <div class="admin-alert red"> You do not have permission to access that page.</div>
        <?php endif; ?>

        <!-- STAT CARDS -->
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon"></div>
                <div class="stat-info">
                    <strong><?php echo $total_users; ?></strong>
                    <span>Total Users</span>
                </div>
            </div>
            <div class="stat-card green">
                <div class="stat-icon"></div>
                <div class="stat-info">
                    <strong><?php echo $total_listings; ?></strong>
                    <span>Total Listings</span>
                </div>
            </div>
            <div class="stat-card orange">
                <div class="stat-icon"></div>
                <div class="stat-info">
                    <strong><?php echo $total_orders; ?></strong>
                    <span>Total Orders</span>
                </div>
            </div>
            <div class="stat-card purple">
                <div class="stat-icon"></div>
                <div class="stat-info">
                    <strong>R <?php echo number_format($total_revenue ?? 0, 2); ?></strong>
                    <span>Total Revenue</span>
                </div>
            </div>
        </div>

        <!-- ALERTS -->
        <?php if ($pending_listings > 0): ?>
            <div class="admin-alert orange">
                 <?php echo $pending_listings; ?> listing(s) waiting for approval.
                <a href="listings.php?filter=pending">Review now →</a>
            </div>
        <?php endif; ?>

        <?php if ($pending_sellers > 0): ?>
            <div class="admin-alert blue">
                 <?php echo $pending_sellers; ?> seller application(s) waiting for approval.
                <a href="users.php?filter=pending">Review now →</a>
            </div>
        <?php endif; ?>

        <!-- RECENT ORDERS -->
        <div class="admin-card">
            <div class="card-header">
                <h3>Recent Orders</h3>
                <a href="orders.php">View All →</a>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Buyer</th>
                        <th>Item</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($recent_orders) > 0): ?>
                        <?php foreach ($recent_orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['order_id']; ?></td>
                            <td><?php echo htmlspecialchars($order['buyer_name']); ?></td>
                            <td><?php echo htmlspecialchars($order['listing_title']); ?></td>
                            <td>R <?php echo number_format($order['total_price'], 2); ?></td>
                            <td><span class="status-pill <?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                            <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="no-data">No orders yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>
</div>
</body>
</html>