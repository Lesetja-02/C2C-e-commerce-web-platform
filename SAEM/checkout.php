<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$listing_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($listing_id == 0) {
    header("Location: listings.php");
    exit();
}

$stmt = $pdo->prepare("
    SELECT listings.*, 
           categories.name AS category_name,
           users.full_name AS seller_name
    FROM listings
    JOIN categories ON listings.category_id = categories.category_id
    JOIN users ON listings.seller_id = users.user_id
    WHERE listings.listing_id = ?
    AND listings.status = 'approved'
");
$stmt->execute([$listing_id]);
$listing = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$listing) {
    header("Location: listings.php");
    exit();
}

$error = "";
$success = "";

if ($listing['seller_id'] == $_SESSION['user_id']) {
    $error = "You cannot buy your own listing.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($error)) {

    $delivery_address = trim($_POST['delivery_address']);
    $payment_method   = trim($_POST['payment_method']);

    if (empty($delivery_address)) {
        $error = "Please enter your delivery address.";
    } elseif (empty($payment_method)) {
        $error = "Please select a payment method.";
    } else {

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("
                INSERT INTO orders 
                (buyer_id, listing_id, total_price, status, delivery_address)
                VALUES (?, ?, ?, 'pending', ?)
            ");
            $stmt->execute([
                $_SESSION['user_id'],
                $listing_id,
                $listing['price'],
                $delivery_address
            ]);

            $order_id = $pdo->lastInsertId();

            $stmt = $pdo->prepare("
                INSERT INTO payments 
                (order_id, amount, method, status)
                VALUES (?, ?, ?, 'pending')
            ");
            $stmt->execute([
                $order_id,
                $listing['price'],
                $payment_method
            ]);

            $tracking_number = 'SAEM' . strtoupper(uniqid());
            $stmt = $pdo->prepare("
                INSERT INTO delivery 
                (order_id, status, tracking_number)
                VALUES (?, 'order placed', ?)
            ");
            $stmt->execute([$order_id, $tracking_number]);

            $pdo->prepare("UPDATE orders SET status = 'paid' WHERE order_id = ?")->execute([$order_id]);
            $pdo->prepare("UPDATE payments SET status = 'successful', paid_at = NOW() WHERE order_id = ?")->execute([$order_id]);
            $pdo->prepare("UPDATE delivery SET status = 'payment confirmed' WHERE order_id = ?")->execute([$order_id]);
            $pdo->prepare("UPDATE listings SET status = 'sold' WHERE listing_id = ?")->execute([$listing_id]);

            $pdo->commit();

            header("Location: tracking.php?order_id=" . $order_id);
            exit();

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    
    <title>Checkout — SA Entrepreneurial Marketplace</title>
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
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <section class="checkout-section">

        <!-- LEFT — Order Summary -->
        <div class="order-summary">

            <h2>Order Summary</h2>

            <div class="summary-card">
                <div class="summary-image">
                    <?php if (!empty($listing['image'])): ?>
                        <img src="images/<?php echo htmlspecialchars($listing['image']); ?>"/>
                    <?php else: ?>
                        <div class="no-image-small">No Image</div>
                    <?php endif; ?>
                </div>
                <div class="summary-details">
                    <small class="listing-category">
                        <?php echo htmlspecialchars($listing['category_name']); ?>
                    </small>
                    <h3><?php echo htmlspecialchars($listing['title']); ?></h3>
                    <p class="summary-seller">
                        Sold by <?php echo htmlspecialchars($listing['seller_name']); ?>
                    </p>
                    <p class="summary-condition">
                        Condition: <?php echo ucfirst($listing['condition_type']); ?>
                    </p>
                </div>
            </div>

            <div class="price-breakdown">
                <div class="price-row">
                    <span>Item Price</span>
                    <span>R <?php echo number_format($listing['price'], 2); ?></span>
                </div>
                <div class="price-row">
                    <span>Platform Fee</span>
                    <span>R 0.00</span>
                </div>
                <div class="price-row total">
                    <span>Total</span>
                    <span>R <?php echo number_format($listing['price'], 2); ?></span>
                </div>
            </div>

        </div>

   
        <div class="checkout-form-box">

            <h2>Complete Your Order</h2>

            <?php if (!empty($error)): ?>
                <div class="error-box">
                    <p> <?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <form id="checkoutForm" 
                  action="checkout.php?id=<?php echo $listing_id; ?>" 
                  method="POST">

                <!-- Delivery Address -->
                <div class="form-group">
                    <label for="delivery_address">Delivery Address</label>
                    <textarea
                        id="delivery_address"
                        name="delivery_address"
                        placeholder="Enter your full delivery address including street, suburb, city and postal code"
                        rows="4"
                    ><?php echo isset($delivery_address) ? htmlspecialchars($delivery_address) : ''; ?></textarea>
                    <span class="field-error" id="addressError"></span>
                </div>

                <!-- Payment Method -->
                <div class="form-group">
                    <label>Select Payment Method</label>
                    <span class="field-error" id="paymentError"></span>

                    <div class="payment-options">
                        <div class="payment-option" data-value="PayFast">
    <input type="radio" name="payment_method" 
           id="payfast" value="PayFast">
    <label for="payfast">
        <strong>PayFast</strong>
        <span>Credit or Debit Card</span>
    </label>
</div>

                        <div class="payment-option" data-value="Ozow">
                            <input type="radio" name="payment_method" 
                                   id="ozow" value="Ozow">
                            <label for="ozow">
                                <strong>Ozow</strong>
                                <span>Instant EFT</span>
                            </label>
                        </div>

                        <div class="payment-option" data-value="SnapScan">
                            <input type="radio" name="payment_method" 
                                   id="snapscan" value="SnapScan">
                            <label for="snapscan">
                                <strong>SnapScan</strong>
                                <span>QR Code Payment</span>
                            </label>
                        </div>

                        <div class="payment-option" data-value="Manual EFT">
                            <input type="radio" name="payment_method" 
                                   id="eft" value="Manual EFT">
                            <label for="eft">
                                <strong>Manual EFT</strong>
                                <span>Bank Transfer</span>
                            </label>
                        </div>

                        <div class="payment-option" data-value="Cash on Delivery">
                            <input type="radio" name="payment_method" 
                                   id="cod" value="Cash on Delivery">
                            <label for="cod">
                                <strong>Cash on Delivery</strong>
                                <span>Pay when received</span>
                            </label>
                        </div>

                    </div>
                  

                </div>
                
              
                <div id="bankingDetails" style="display:none;">
                    <div class="banking-info-box">
                        <h4> Seller Banking Details</h4>
                        <p>Please use the following banking details to complete your EFT payment:</p>
                        <div class="bank-detail-row">
                            <span>Bank</span>
                            <strong>FNB (First National Bank)</strong>
                        </div>
                        <div class="bank-detail-row">
                            <span>Account Holder</span>
                            <strong><?php echo htmlspecialchars($listing['seller_name']); ?></strong>
                        </div>
                        <div class="bank-detail-row">
                            <span>Account Number</span>
                            <strong>62012345678</strong>
                        </div>
                        <div class="bank-detail-row">
                            <span>Branch Code</span>
                            <strong>250655</strong>
                        </div>
                        <div class="bank-detail-row">
                            <span>Reference</span>
                            <strong>SAEM-<?php echo $listing_id; ?>-<?php echo $_SESSION['user_id']; ?></strong>
                        </div>
                        <p class="bank-note"> Use the reference number above so your payment can be matched to your order.</p>
                    </div>
                </div>

               
                <div id="snapscanDetails" style="display:none;">
                    <div class="banking-info-box snapscan">
                        <h4> SnapScan Payment</h4>
                        <p>Open your SnapScan app and scan the QR code or search for:</p>
                        <div class="bank-detail-row">
                            <span>SnapScan ID</span>
                            <strong>SAEM<?php echo $listing_id; ?></strong>
                        </div>
                        <div class="bank-detail-row">
                            <span>Amount</span>
                            <strong>R <?php echo number_format($listing['price'], 2); ?></strong>
                        </div>
                    </div>
                </div>

                
<div id="cardDetails" style="display:none;">
    <div class="banking-info-box card">
        <h4> Enter Your Card Details</h4>
        <p>Your payment is secured with 256-bit SSL encryption.</p>

        <!-- Card Type -->
        <div class="form-group" style="margin-top:14px;">
            <label for="card_type">Card Type</label>
            <select id="card_type" name="card_type">
                <option value="">Select card type</option>
                <option value="debit">Debit Card</option>
                <option value="credit">Credit Card</option>
            </select>
            <span class="field-error" id="cardTypeError"></span>
        </div>

        <!-- Card Number -->
        <div class="form-group">
            <label for="card_number">Card Number</label>
            <input
                type="text"
                id="card_number"
                name="card_number"
                placeholder="1234 5678 9012 3456"
                autocomplete="off"
            >
            <span class="field-error" id="cardNumberError"></span>
        </div>

        <!-- Expiry and CVV side by side -->
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
            <div class="form-group">
                <label for="card_expiry">Expiry Date</label>
                <input
                    type="month"
                    id="card_expiry"
                    name="card_expiry"
                    min="<?php echo date('Y-m'); ?>"
                >
                <span class="field-error" id="cardExpiryError"></span>
            </div>
            <div class="form-group">
                <label for="card_cvv">CVV</label>
                <input
                    type="password"
                    id="card_cvv"
                    name="card_cvv"
                    placeholder="123"
                    maxlength="4"
                    autocomplete="off"
                >
                <span class="field-error" id="cardCvvError"></span>
            </div>
        </div>

        <p class="bank-note"> We never store your card details. Payment is processed securely.</p>

    </div>
</div>

<!-- Cash on Delivery -->
<div id="codDetails" style="display:none;">
    <div class="banking-info-box">
        <h4> Cash on Delivery</h4>
        <p>You will pay when your item is delivered to your address. Please have the exact amount ready.</p>
        <div class="bank-detail-row">
            <span>Amount Due</span>
            <strong>R <?php echo number_format($listing['price'], 2); ?></strong>
        </div>
    </div>
</div>
                

                <!-- Total and Submit -->
                <div class="checkout-total">
                    <span>Total Amount</span>
                    <strong>R <?php echo number_format($listing['price'], 2); ?></strong>
                </div>

                <button type="submit" class="btn-place-order">
                    Place Order
                </button>

                <a href="product.php?id=<?php echo $listing_id; ?>" 
                   class="btn-go-back">
                    Go Back
                </a>

            </form>

        </div>

    </section>

    <footer>
        <div class="footer-bottom">
            <p>2026 SA Entrepreneurial Marketplace. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/javascript.js"></script>

</body>
</html>