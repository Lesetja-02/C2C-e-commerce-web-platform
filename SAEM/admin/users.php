<?php
session_start();
require '../config.php';
require 'auth.php';

$page_title = "Manage Users";


if (isset($_POST['approve_seller'])) {
    $uid = (int)$_POST['user_id'];
    $pdo->prepare("UPDATE users SET seller_status='approved', role='seller' WHERE user_id=?")->execute([$uid]);
    header("Location: users.php?msg=approved"); exit();
}


if (isset($_POST['reject_seller'])) {
    $uid = (int)$_POST['user_id'];
    $pdo->prepare("UPDATE users SET seller_status='rejected' WHERE user_id=?")->execute([$uid]);
    header("Location: users.php?msg=rejected"); exit();
}


if (isset($_POST['delete_user'])) {
    $uid = (int)$_POST['user_id'];
    $pdo->prepare("DELETE FROM users WHERE user_id=? AND role != 'admin'")->execute([$uid]);
    header("Location: users.php?msg=deleted"); exit();
}


if (isset($_POST['update_role'])) {
    $uid  = (int)$_POST['user_id'];
    $role = trim($_POST['new_role']);
    $pdo->prepare("UPDATE users SET role=? WHERE user_id=?")->execute([$role, $uid]);
    header("Location: users.php?msg=updated"); exit();
}

if (isset($_POST['create_user'])) {
    $full_name    = trim($_POST['full_name']);
    $email        = trim($_POST['email']);
    $phone        = trim($_POST['phone']);
    $province     = trim($_POST['province']);
    $role         = trim($_POST['role']);
    $password     = trim($_POST['password']);

    if (!empty($full_name) && !empty($email) && !empty($password)) {
        // Check email does not already exist
        $check = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->rowCount() > 0) {
            $create_error = "A user with this email already exists.";
        } else {
            $password_hash   = password_hash($password, PASSWORD_DEFAULT);
            $seller_status   = ($role == 'seller') ? 'approved' : 'pending';
            $stmt = $pdo->prepare("
                INSERT INTO users (full_name, email, password_hash, phone, province, role, seller_status)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$full_name, $email, $password_hash, $phone, $province, $role, $seller_status]);
            header("Location: users.php?msg=created"); exit();
        }
    } else {
        $create_error = "Full name, email and password are required.";
    }
}

$users = $pdo->query("SELECT * FROM users WHERE role != 'admin' ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users — SAEM Admin</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="admin-body">

<?php require 'header.php'; ?>

        <?php if (isset($_GET['msg'])): ?>
            <div class="admin-alert green"> Action completed successfully.</div>
        <?php endif; ?>

<div class="admin-card" style="margin-bottom:8px;">
    <div class="card-header">
        <h3> Create New User</h3>
        <span>Add a buyer, seller or moderator account</span>
    </div>
    <div style="padding:20px;">

        <?php if (isset($create_error)): ?>
            <div class="admin-alert red" style="margin:0 0 16px 0;">
                 <?php echo $create_error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:16px;">

                <div class="admin-form-group" style="margin:0;">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" placeholder="e.g. Thabo Molefe" required>
                </div>

                <div class="admin-form-group" style="margin:0;">
                    <label>Email Address *</label>
                    <input type="email" name="email" placeholder="e.g. thabo@email.com" required>
                </div>

                <div class="admin-form-group" style="margin:0;">
                    <label>Password *</label>
                    <input type="text" name="password" placeholder="Set a password" required>
                </div>

                <div class="admin-form-group" style="margin:0;">
                    <label>Phone Number</label>
                    <input type="text" name="phone" placeholder="e.g. 0821234567">
                </div>

                <div class="admin-form-group" style="margin:0;">
                    <label>Province</label>
                    <select name="province">
                        <option value="">Select province</option>
                        <option value="Gauteng">Gauteng</option>
                        <option value="Western Cape">Western Cape</option>
                        <option value="KwaZulu-Natal">KwaZulu-Natal</option>
                        <option value="Eastern Cape">Eastern Cape</option>
                        <option value="Limpopo">Limpopo</option>
                        <option value="Mpumalanga">Mpumalanga</option>
                        <option value="North West">North West</option>
                        <option value="Free State">Free State</option>
                        <option value="Northern Cape">Northern Cape</option>
                    </select>
                </div>

                <div class="admin-form-group" style="margin:0;">
                    <label>Role (RBAC)</label>
                    <select name="role">
                        <option value="buyer">Buyer</option>
                        <option value="seller">Seller</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

            </div>

            <button type="submit" name="create_user" class="btn-edit" style="padding:10px 24px;font-size:14px;">
                Create User Account
            </button>
        </form>

    </div>

        <div class="admin-card">
            <div class="card-header">
                <h3>All Users</h3>
                <span><?php echo count($users); ?> users found</span>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Province</th>
                        <th>Role</th>
                        <th>Seller Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td>#<?php echo $user['user_id']; ?></td>
                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone']); ?></td>
                        <td><?php echo htmlspecialchars($user['province']); ?></td>
                        <td><span class="status-pill <?php echo $user['role']; ?>"><?php echo ucfirst($user['role']); ?></span></td>
                        <td><span class="status-pill <?php echo $user['seller_status']; ?>"><?php echo ucfirst($user['seller_status']); ?></span></td>
                        <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                        <td class="action-buttons">

                            <?php if ($user['seller_status'] == 'pending'): ?>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                    <button type="submit" name="approve_seller" class="btn-approve">Approve</button>
                                </form>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                    <button type="submit" name="reject_seller" class="btn-reject">Reject</button>
                                </form>
                            <?php endif; ?>

                            <form method="POST" style="display:inline">
                                <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                <select name="new_role" class="role-select">
                                    <option value="buyer" <?php echo $user['role']=='buyer'?'selected':''; ?>>Buyer</option>
                                    <option value="seller" <?php echo $user['role']=='seller'?'selected':''; ?>>Seller</option>
                                </select>
                                <button type="submit" name="update_role" class="btn-edit">Update</button>
                            </form>

                            <form method="POST" style="display:inline"
                                  onsubmit="return confirm('Delete this user permanently?')">
                                <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                <button type="submit" name="delete_user" class="btn-delete">Delete</button>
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