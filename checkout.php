<?php
session_start();
include 'db_config.php';
$conn = getDBConnection();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get cart items
$sql = "SELECT id, item_name, price, qty FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$cart_items = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

// Build WhatsApp message
$message = "Order Details:\n";
$total = 0;
foreach ($cart_items as $item) {
    $subtotal = $item['price'] * $item['qty'];
    $total += $subtotal;
    $message .= "- " . $item['item_name'] . " (Qty: " . $item['qty'] . ") - $" . number_format($subtotal, 2) . "\n";
}
$message .= "Total: $" . number_format($total, 2);
$encoded_message = urlencode($message);
$whatsapp_url = "https://wa.me/919765398592?text=" . $encoded_message;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Checkout</h1>
    <h2>Your Cart</h2>
    <ul>
        <?php foreach ($cart_items as $item): ?>
            <li><?php echo htmlspecialchars($item['item_name']); ?> - $<?php echo number_format($item['price'], 2); ?> x <?php echo $item['qty']; ?> = $<?php echo number_format($item['price'] * $item['qty'], 2); ?></li>
        <?php endforeach; ?>
    </ul>
    <p>Total: $<?php echo number_format($total, 2); ?></p>
    <a href="<?php echo $whatsapp_url; ?>" target="_blank">Pay Now</a>
</body>
</html>
