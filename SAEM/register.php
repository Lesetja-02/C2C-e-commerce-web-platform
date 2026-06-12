<?php
session_start();
require 'config.php';

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  
    $full_name = trim($_POST['full_name']);
    $email     = trim($_POST['email']);
    $phone     = trim($_POST['phone']);
    $province  = trim($_POST['province']);
    $password  = $_POST['password'];
    $confirm   = $_POST['confirm_password'];

    
    if (empty($full_name)) {
        $errors[] = "Full name is required.";
    }

    
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    
    if (empty($phone)) {
        $errors[] = "Phone number is required.";
    }

   
    if (empty($province)) {
        $errors[] = "Please select your province.";
    }

    
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    
    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    
    if (empty($errors)) {

        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $errors[] = "An account with this email already exists.";
        } else {

            
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            
            $stmt = $pdo->prepare("
                INSERT INTO users (full_name, email, password_hash, phone, province, role)
                VALUES (?, ?, ?, ?, ?, 'buyer')
            ");
            $stmt->execute([
                $full_name,
                $email,
                $password_hash,
                $phone,
                $province
            ]);

            // Redirect to login page
            header("Location: login.php?registered=1");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
   
    <title>Register — SA Entrepreneurial Marketplace</title>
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
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php endif; ?>
</nav>
    </header>

    
    <section class="register-section">

        <div class="register-box">

            <h2>Create Your Account</h2>
            <p class="register-subtitle">
                Join thousands of South African buyers and sellers on SAEM
            </p>

           
            <?php if (!empty($errors)): ?>
                <div class="error-box">
                    <?php foreach ($errors as $error): ?>
                        <p> <?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form id="registerForm" action="register.php" method="POST">

                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input 
                        type="text" 
                        id="full_name" 
                        name="full_name" 
                        placeholder="Enter your full name"
                        value="<?php echo isset($full_name) ? htmlspecialchars($full_name) : ''; ?>"
                    >
                    <span class="field-error" id="nameError"></span>
                </div>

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
                    <label for="phone">Phone Number</label>
                    <input 
                        type="text" 
                        id="phone" 
                        name="phone" 
                        placeholder="e.g. 0821234567"
                        value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>"
                    >
                    <span class="field-error" id="phoneError"></span>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Minimum 6 characters"
                        >
                        <button type="button" id="togglePassword">Show</button>
                    </div>
                    <span class="field-error" id="passwordError"></span>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <div class="password-wrapper">
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            placeholder="Repeat your password"
                        >
                        <button type="button" id="toggleConfirm">Show</button>
                    </div>
                    <span class="field-error" id="confirmError"></span>
                </div>

                <button type="submit" class="btn-register-submit">
                    Create Account
                </button>

            </form>

            <p class="login-link">
              
                <a href="login.php">Login here</a>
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