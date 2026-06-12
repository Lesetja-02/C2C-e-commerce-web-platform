<?php
session_start();
require 'config.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$errors  = [];
$success = "";

// Get categories for dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price       = trim($_POST['price']);
    $category_id = (int)$_POST['category_id'];
    $condition   = trim($_POST['condition_type']);
    $province    = trim($_POST['province']);

    // Validate
    if (empty($title))       $errors[] = "Title is required.";
    if (empty($description)) $errors[] = "Description is required.";
    if (empty($price) || !is_numeric($price) || $price <= 0) $errors[] = "Please enter a valid price.";
    if ($category_id == 0)   $errors[] = "Please select a category.";
    if (empty($condition))   $errors[] = "Please select a condition.";
    if (empty($province))    $errors[] = "Please select your province.";

    // Handle image upload
    $image_filename = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        $file_type     = $_FILES['image']['type'];
        $file_size     = $_FILES['image']['size'];

        if (!in_array($file_type, $allowed_types)) {
            $errors[] = "Only JPG, PNG and WebP images are allowed.";
        } elseif ($file_size > 5000000) {
            $errors[] = "Image must be smaller than 5MB.";
        } else {
            $ext            = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_filename = 'listing_' . uniqid() . '.' . $ext;
            $upload_path    = 'images/' . $image_filename;
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_path);
        }
    } else {
        $errors[] = "Please upload an image of your product.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO listings 
            (seller_id, category_id, title, description, price, condition_type, status, image, province)
            VALUES (?, ?, ?, ?, ?, ?, 'pending', ?, ?)
        ");
        $stmt->execute([
            $_SESSION['user_id'],
            $category_id,
            $title,
            $description,
            $price,
            $condition,
            $image_filename,
            $province
        ]);

        $success = "Your listing has been submitted for review. It will appear on the marketplace once approved by admin.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    
    <title>Post a Listing — SA Entrepreneurial Marketplace</title>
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
            <a href="post-listing.php">Sell</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <section class="register-section">
        <div class="register-box" style="max-width:600px;">

            <h2>Post a Listing</h2>
            <p class="register-subtitle">
                Fill in the details below to list your product on SAEM. 
                Your listing will be reviewed before going live.
            </p>

            <?php if (!empty($success)): ?>
                <div class="success-box">
                    <p> <?php echo $success; ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="error-box">
                    <?php foreach ($errors as $error): ?>
                        <p> <?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="form-group">
                    <label for="title">Product Title</label>
                    <input type="text" id="title" name="title"
                           placeholder="e.g. iPhone 13 128GB Black"
                           value="<?php echo isset($title) ? htmlspecialchars($title) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id">
                        <option value="0">Select a category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['category_id']; ?>"
                                <?php echo (isset($category_id) && $category_id == $cat['category_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"
                              placeholder="Describe your product — condition, age, any defects, what is included..."
                    ><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="price">Price (R)</label>
                    <input type="number" id="price" name="price"
                           placeholder="e.g. 1500"
                           min="1" step="0.01"
                           value="<?php echo isset($price) ? htmlspecialchars($price) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="condition_type">Condition</label>
                    <select id="condition_type" name="condition_type">
                        <option value="">Select condition</option>
                        <option value="new"         <?php echo (isset($condition) && $condition == 'new')         ? 'selected' : ''; ?>>New</option>
                        <option value="used"        <?php echo (isset($condition) && $condition == 'used')        ? 'selected' : ''; ?>>Used</option>
                        <option value="refurbished" <?php echo (isset($condition) && $condition == 'refurbished') ? 'selected' : ''; ?>>Refurbished</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="province">Your Province</label>
                    <select id="province" name="province">
                        <option value="">Select your province</option>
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

                <div class="form-group">
                    <label for="image">Product Image</label>
                    <input type="file" id="image" name="image"
                           accept=".jpg,.jpeg,.png,.webp">
                    <small style="color:#64748B;font-size:12px;">
                        JPG, PNG or WebP. Maximum 5MB.
                    </small>
                </div>

                <!-- Image preview -->
                <div id="imagePreview" style="display:none;margin-bottom:16px;">
                    <img id="previewImg" style="width:100%;max-height:200px;object-fit:cover;border-radius:8px;border:1px solid #E2E8F0;"/>
                </div>

                <button type="submit" class="btn-register-submit">
                    Submit Listing for Review
                </button>

            </form>

            <p class="login-link">
                Changed your mind? <a href="listings.php">Browse listings instead</a>
            </p>

        </div>
    </section>

    <footer>
        <div class="footer-bottom">
            <p>2026 SA Entrepreneurial Marketplace. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/javascript.js"></script>
    <script>
        // Image preview before upload
        document.getElementById('image').addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('imagePreview').style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>

</body>
</html>