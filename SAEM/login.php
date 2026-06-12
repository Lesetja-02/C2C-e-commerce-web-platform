<?php
session_start();
require 'config.php';

$error = "";


if (isset($_SESSION['user_id'])) {
    header("Location: SouthAfricanEntrepreneurialMarketplace.html");
    exit();
}


$registered = isset($_GET['registered']) ? true : false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    
    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {

       
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {

           
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role']      = $user['role'];
            $_SESSION['email']     = $user['email'];

            
            if ($user['role'] == 'admin') {
    header("Location: admin/index.php");
} else {
    header("Location: SouthAfricanEntrepreneurialMarketplace.html");
}
            exit();

        } else {
            $error = "Invalid email or password. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
   
    <title>Login — SA Entrepreneurial Marketplace</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

   
    <header>
        <img src="Screenshot 2026-05-22 103122.png" class="logo-img"/>
        <nav>
            <a href="SouthAfricanEntrepreneurialMarketplace.php">Home</a>
            <a href="orders.php">Orders</a>
            <a href="messages.php">Messages</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>
    </header>

    
    <section class="login-section">

        <div class="login-box">

            <h2>Welcome Back</h2>
            <p class="login-subtitle">
                Login to your SAEM account
            </p>

           
            <?php if ($registered): ?>
                <div class="success-box">
                    <p> Account created successfully! Please login below.</p>
                </div>
            <?php endif; ?>

           
            <?php if (!empty($error)): ?>
                <div class="error-box">
                    <p> <?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <form id="loginForm" action="login.php" method="POST">

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>"
                    >
                    <span class="field-error" id="emailError"></span>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                        >
                        <button type="button" id="togglePassword">Show</button>
                    </div>
                    <span class="field-error" id="passwordError"></span>
                </div>

                <button type="submit" class="btn-login-submit">
                    Login
                </button>

            </form>

            <p class="register-link">
                Do not have an account?
                <a href="register.php">Register here</a>
            </p>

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