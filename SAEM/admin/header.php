<?php
$user_count     = $pdo->query("SELECT COUNT(*) FROM users WHERE role != 'admin'")->fetchColumn();
$pending_count  = $pdo->query("SELECT COUNT(*) FROM listings WHERE status = 'pending'")->fetchColumn();
$order_count    = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$current_page   = basename($_SERVER['PHP_SELF']);
?>
<div class="admin-layout">

    <aside class="admin-sidebar">

        <div class="sidebar-logo">
            <h2>SAEM</h2>
            <p>Admin Portal</p>
            <span class="role-badge"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
        </div>

        <nav class="sidebar-nav">
            <ul>
                <li>
                    <a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                         Dashboard
                    </a>
                </li>
                <li>
                    <a href="users.php" class="<?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
                         Users
                        <span class="sidebar-badge"><?php echo $user_count; ?></span>
                    </a>
                </li>
                <li>
                    <a href="listings.php" class="<?php echo $current_page == 'listings.php' ? 'active' : ''; ?>">
                         Listings
                        <?php if ($pending_count > 0): ?>
                            <span class="sidebar-badge pending"><?php echo $pending_count; ?> pending</span>
                        <?php endif; ?>
                    </a>
                </li>
                <li>
                    <a href="orders.php" class="<?php echo $current_page == 'orders.php' ? 'active' : ''; ?>">
                         Orders
                        <span class="sidebar-badge"><?php echo $order_count; ?></span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="sidebar-footer">
            <a href="../SouthAfricanEntrepreneurialMarketplace.php" class="view-site">← View Main Site</a>
            <a href="logout.php" class="admin-logout">Logout</a>
        </div>

    </aside>

    <main class="admin-main">

        <div class="admin-topbar">
            <h3><?php echo $page_title ?? 'Dashboard'; ?></h3>
            <span> <?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
        </div>
