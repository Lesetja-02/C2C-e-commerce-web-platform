<?php
session_start();
require 'config.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = "";
$error   = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $recipient_id = (int)$_POST['recipient_id'];
    $listing_id   = !empty($_POST['listing_id']) ? (int)$_POST['listing_id'] : null;
    $body         = trim($_POST['body']);

    if (empty($body)) {
        $error = "Message cannot be empty.";
    } elseif ($recipient_id == $user_id) {
        $error = "You cannot send a message to yourself.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO messages (sender_id, recipient_id, listing_id, body)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$user_id, $recipient_id, $listing_id, $body]);
        $success = "Message sent successfully!";
    }
}


$conversations = $pdo->prepare("
    SELECT DISTINCT
        CASE 
            WHEN messages.sender_id = ? THEN messages.recipient_id
            ELSE messages.sender_id
        END AS other_user_id,
        users.full_name AS other_user_name,
        MAX(messages.sent_at) AS last_message_time,
        listings.title AS listing_title,
        messages.listing_id
    FROM messages
    JOIN users ON users.user_id = CASE 
        WHEN messages.sender_id = ? THEN messages.recipient_id
        ELSE messages.sender_id
    END
    LEFT JOIN listings ON messages.listing_id = listings.listing_id
    WHERE messages.sender_id = ? OR messages.recipient_id = ?
    GROUP BY other_user_id, users.full_name, messages.listing_id, listings.title
    ORDER BY last_message_time DESC
");
$conversations->execute([$user_id, $user_id, $user_id, $user_id]);
$convos = $conversations->fetchAll(PDO::FETCH_ASSOC);


$active_user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 
                 (isset($_GET['recipient_id']) ? (int)$_GET['recipient_id'] : 0);
$active_listing_id = isset($_GET['listing_id']) ? (int)$_GET['listing_id'] : null;
$chat_messages    = [];
$other_user       = null;

if ($active_user_id > 0) {
    // Get the other user info
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$active_user_id]);
    $other_user = $stmt->fetch(PDO::FETCH_ASSOC);

   
    $stmt = $pdo->prepare("
        SELECT messages.*, 
               users.full_name AS sender_name
        FROM messages
        JOIN users ON messages.sender_id = users.user_id
        WHERE (messages.sender_id = ? AND messages.recipient_id = ?)
           OR (messages.sender_id = ? AND messages.recipient_id = ?)
        ORDER BY messages.sent_at ASC
    ");
    $stmt->execute([$user_id, $active_user_id, $active_user_id, $user_id]);
    $chat_messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

  
    $pdo->prepare("
        UPDATE messages SET is_read = 1 
        WHERE sender_id = ? AND recipient_id = ?
    ")->execute([$active_user_id, $user_id]);
}


$listing_info = null;
if (!empty($active_listing_id)) {
    $stmt = $pdo->prepare("SELECT * FROM listings WHERE listing_id = ?");
    $stmt->execute([$active_listing_id]);
    $listing_info = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    
    <title>Messages — SA Entrepreneurial Marketplace</title>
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

    <section class="messages-section">

        
        <div class="conversations-panel">

            <div class="panel-header">
                <h3>Messages</h3>
            </div>

            <?php if (count($convos) > 0): ?>
                <?php foreach ($convos as $convo): ?>
                <a href="messages.php?user_id=<?php echo $convo['other_user_id']; ?><?php echo !empty($convo['listing_id']) ? '&listing_id=' . $convo['listing_id'] : ''; ?>"
                   class="conversation-item <?php echo $active_user_id == $convo['other_user_id'] ? 'active' : ''; ?>">
                    <div class="convo-avatar">
                        <?php echo strtoupper(substr($convo['other_user_name'], 0, 1)); ?>
                    </div>
                    <div class="convo-info">
                        <strong><?php echo htmlspecialchars($convo['other_user_name']); ?></strong>
                        <?php if (!empty($convo['listing_title'])): ?>
                            <span>Re: <?php echo htmlspecialchars($convo['listing_title']); ?></span>
                        <?php endif; ?>
                        <small><?php echo date('d M Y', strtotime($convo['last_message_time'])); ?></small>
                    </div>
                </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-convos">
                    <p>No messages yet.</p>
                    <p>Go to a product listing and click Message Seller to start a conversation.</p>
                </div>
            <?php endif; ?>

        </div>

        
        <div class="chat-panel">

            <?php if ($active_user_id > 0 && $other_user): ?>

                <div class="chat-header">
                    <div class="chat-avatar">
                        <?php echo strtoupper(substr($other_user['full_name'], 0, 1)); ?>
                    </div>
                    <div class="chat-user-info">
                        <strong><?php echo htmlspecialchars($other_user['full_name']); ?></strong>
                        <?php if ($listing_info): ?>
                            <span>About: <?php echo htmlspecialchars($listing_info['title']); ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="chat-messages" id="chatMessages">

                    <?php if (count($chat_messages) > 0): ?>
                        <?php foreach ($chat_messages as $msg): ?>
                        <div class="message-bubble <?php echo $msg['sender_id'] == $user_id ? 'sent' : 'received'; ?>">
                            <p><?php echo nl2br(htmlspecialchars($msg['body'])); ?></p>
                            <small><?php echo date('d M Y H:i', strtotime($msg['sent_at'])); ?></small>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-messages">
                            <p>No messages yet. Send the first message!</p>
                        </div>
                    <?php endif; ?>

                </div>

                
                <?php if (!empty($error)): ?>
                    <div class="message-error"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if (!empty($success)): ?>
                    <div class="message-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form class="chat-form" method="POST" 
                      action="messages.php?user_id=<?php echo $active_user_id; ?>">
                    <input type="hidden" name="recipient_id" value="<?php echo $active_user_id; ?>">
                    <input type="hidden" name="listing_id" value="<?php echo $active_listing_id; ?>">
                    <textarea 
                        name="body" 
                        placeholder="Type your message..."
                        rows="3"
                        required
                    ></textarea>
                    <button type="submit">Send</button>
                </form>

            <?php else: ?>

                <div class="no-chat-selected">
                    <h3> Your Messages</h3>
                    <p>Select a conversation from the left to view messages.</p>
                    <p>Or go to a product listing and click <strong>Message Seller</strong> to start a new conversation.</p>
                    <a href="listings.php" class="btn-browse">Browse Listings</a>
                </div>

            <?php endif; ?>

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