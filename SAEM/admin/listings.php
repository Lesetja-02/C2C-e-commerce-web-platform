<?php
session_start();
require '../config.php';
require 'auth.php';

$page_title = "Manage Listings";

if (isset($_POST['approve_listing'])) {
    $pdo->prepare("UPDATE listings SET status='approved' WHERE listing_id=?")->execute([(int)$_POST['listing_id']]);
    header("Location: listings.php?msg=approved"); exit();
}
if (isset($_POST['reject_listing'])) {
    $pdo->prepare("UPDATE listings SET status='rejected' WHERE listing_id=?")->execute([(int)$_POST['listing_id']]);
    header("Location: listings.php?msg=rejected"); exit();
}
if (isset($_POST['delete_listing'])) {
    $pdo->prepare("DELETE FROM listings WHERE listing_id=?")->execute([(int)$_POST['listing_id']]);
    header("Location: listings.php?msg=deleted"); exit();
}

$filter = isset($_GET['filter']) ? trim($_GET['filter']) : 'all';

$sql = "SELECT listings.*, categories.name AS category_name, users.full_name AS seller_name
        FROM listings
        JOIN categories ON listings.category_id = categories.category_id
        JOIN users ON listings.seller_id = users.user_id";

if ($filter == 'pending')  $sql .= " WHERE listings.status = 'pending'";
if ($filter == 'approved') $sql .= " WHERE listings.status = 'approved'";
if ($filter == 'rejected') $sql .= " WHERE listings.status = 'rejected'";

$sql .= " ORDER BY listings.created_at DESC";
$listings = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Listings — SAEM Admin</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="admin-body">

<?php require 'header.php'; ?>

        <?php if (isset($_GET['msg'])): ?>
            <div class="admin-alert green"> Listing updated successfully.</div>
        <?php endif; ?>

        <!-- Filter tabs -->
        <div class="filter-tabs">
            <a href="listings.php" class="<?php echo $filter=='all'?'active':''; ?>">All</a>
            <a href="listings.php?filter=pending" class="<?php echo $filter=='pending'?'active':''; ?>">Pending</a>
            <a href="listings.php?filter=approved" class="<?php echo $filter=='approved'?'active':''; ?>">Approved</a>
            <a href="listings.php?filter=rejected" class="<?php echo $filter=='rejected'?'active':''; ?>">Rejected</a>
        </div>

        <div class="admin-card">
            <div class="card-header">
                <h3><?php echo ucfirst($filter); ?> Listings</h3>
                <span><?php echo count($listings); ?> found</span>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Seller</th>
                        <th>Price</th>
                        <th>Condition</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($listings as $listing): ?>
                    <tr>
                        <td>#<?php echo $listing['listing_id']; ?></td>
                        <td>
                            <?php if (!empty($listing['image'])): ?>
                                <img src="../images/<?php echo htmlspecialchars($listing['image']); ?>"
                                     style="width:50px;height:50px;object-fit:cover;border-radius:4px;"/>
                            <?php else: ?>
                                <span style="color:#94A3B8;font-size:11px;">No image</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($listing['title']); ?></td>
                        <td><?php echo htmlspecialchars($listing['category_name']); ?></td>
                        <td><?php echo htmlspecialchars($listing['seller_name']); ?></td>
                        <td>R <?php echo number_format($listing['price'], 2); ?></td>
                        <td><?php echo ucfirst($listing['condition_type']); ?></td>
                        <td><span class="status-pill <?php echo $listing['status']; ?>"><?php echo ucfirst($listing['status']); ?></span></td>
                        <td><?php echo date('d M Y', strtotime($listing['created_at'])); ?></td>
                        <td class="action-buttons">

                            <?php if ($listing['status'] == 'pending'): ?>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="listing_id" value="<?php echo $listing['listing_id']; ?>">
                                    <button type="submit" name="approve_listing" class="btn-approve">Approve</button>
                                </form>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="listing_id" value="<?php echo $listing['listing_id']; ?>">
                                    <button type="submit" name="reject_listing" class="btn-reject">Reject</button>
                                </form>
                            <?php endif; ?>

                            <form method="POST" style="display:inline"
                                  onsubmit="return confirm('Delete this listing?')">
                                <input type="hidden" name="listing_id" value="<?php echo $listing['listing_id']; ?>">
                                <button type="submit" name="delete_listing" class="btn-delete">Delete</button>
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