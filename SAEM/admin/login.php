<?php
session_start();
require '../config.php';

$error = "";

if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
        $stmt->execute([$email]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_id']   = $admin['user_id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_role'] = $admin['role'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid credentials or you are not an admin.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    
    <title>Admin Login — SAEM</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="admin-login-page">

    <div class="admin-login-box">

        <div class="admin-login-logo">
            <h1>SAEM</h1>
            <p>Admin Portal</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="admin-error-box">
                <p> <?php echo $error; ?></p>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">

            <div class="admin-form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter admin email" required>
            </div>

            <div class="admin-form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required>
            </div>

            <button type="submit" class="admin-login-btn">
                Login to Admin Portal
            </button>

        </form>

        <a href="../SouthAfricanEntrepreneurialMarketplace.php" class="back-to-site">
            ← Back to Main Site
        </a>

    </div>

</body>
</html>