<?php
session_start();
require '../config.php';
require 'auth.php';

$page_title = "Manage Orders";

if (isset($_POST['update_delivery'])) {
    $order_id  = (int)$_POST['order_id'];
    $new_status = trim($_POST['delivery_status']);
    $pdo->prepare("UPDATE delivery SET status=? WHERE order_id=?")->execute([$new_status, $order_id]);
    header("Location: orders.php?msg=updated"); exit();
}

$orders = $pdo->query("
    SELECT orders.*, listings.title AS listing_title,
           buyers.full_name AS buyer_name,
           sellers.full_name AS seller_name,
           payments.method AS payment_method,
           payments.status AS payment_status,
           delivery.status AS delivery_status,
           delivery.tracking_number
    FROM orders
    JOIN listings ON orders.listing_id = listings.listing_id
    JOIN users AS buyers ON orders.buyer_id = buyers.user_id
    JOIN users AS sellers ON listings.seller_id = sellers.user_id
    LEFT JOIN payments ON payments.order_id = orders.order_id
    LEFT JOIN delivery ON delivery.order_id = orders.order_id
    ORDER BY orders.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

$delivery_statuses = ['order placed','payment confirmed','dispatched','out for delivery','delivered'];
?>
<!DOCTYPE html>
<html>
<head>
    
    <title>Manage Orders — SAEM Admin</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="admin-body">

<?php require 'header.php'; ?>

        <?php if (isset($_GET['msg'])): ?>
            <div class="admin-alert green"> Order updated successfully.</div>
        <?php endif; ?>

        <div class="admin-card">
            <div class="card-header">
                <h3>All Orders</h3>
                <span><?php echo count($orders); ?> orders found</span>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Buyer</th>
                        <th>Seller</th>
                        <th>Item</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Delivery</th>
                        <th>Tracking</th>
                        <th>Date</th>
                        <th>Update</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['order_id']; ?></td>
                        <td><?php echo htmlspecialchars($order['buyer_name']); ?></td>
                        <td><?php echo htmlspecialchars($order['seller_name']); ?></td>
                        <td><?php echo htmlspecialchars($order['listing_title']); ?></td>
                        <td>R <?php echo number_format($order['total_price'], 2); ?></td>
                        <td>
                            <span class="status-pill <?php echo $order['payment_status']; ?>">
                                <?php echo ucfirst($order['payment_status'] ?? 'pending'); ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-pill">
                                <?php echo ucwords($order['delivery_status'] ?? 'pending'); ?>
                            </span>
                        </td>
                        <td><small><?php echo htmlspecialchars($order['tracking_number'] ?? ''); ?></small></td>
                        <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                        <td>
                            <form method="POST" style="display:flex;gap:6px;align-items:center;">
                                <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                <select name="delivery_status" class="role-select">
                                    <?php foreach ($delivery_statuses as $status): ?>
                                        <option value="<?php echo $status; ?>"
                                            <?php echo ($order['delivery_status'] ?? '') == $status ? 'selected' : ''; ?>>
                                            <?php echo ucwords($status); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" name="update_delivery" class="btn-edit">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </main>
</div>
</body>
</html>