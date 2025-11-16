<?php
session_start();
include 'db_config.php';
$conn = getDBConnection();

if (!isset($_SESSION['user_id'])) {
    echo "Please login to view cart.";
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle add to cart
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $action = $_POST['action'];
    if ($action == 'add') {
        $item_name = $_POST['name'];
        $price = $_POST['price'];
        $qty = $_POST['qty'] ?: 1;

        $sql = "INSERT INTO cart (user_id, item_name, price, qty) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isdi", $user_id, $item_name, $price, $qty);
        if ($stmt->execute()) {
            echo "Item added to cart!";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } elseif ($action == 'update') {
        $id = $_POST['id'];
        $qty = $_POST['qty'];

        $sql = "UPDATE cart SET qty = ? WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iii", $qty, $id, $user_id);
        if ($stmt->execute()) {
            echo "Cart updated!";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } elseif ($action == 'remove') {
        $id = $_POST['id'];

        $sql = "DELETE FROM cart WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $id, $user_id);
        if ($stmt->execute()) {
            echo "Item removed!";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } elseif ($action == 'sync') {
        $cart_data = json_decode($_POST['cart'], true);
        // Clear existing cart
        $clear_sql = "DELETE FROM cart WHERE user_id = ?";
        $clear_stmt = $conn->prepare($clear_sql);
        $clear_stmt->bind_param("i", $user_id);
        $clear_stmt->execute();
        $clear_stmt->close();

        // Insert new cart items
        foreach ($cart_data as $item) {
            $sql = "INSERT INTO cart (user_id, item_name, price, qty) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isdi", $user_id, $item['name'], $item['price'], $item['qty']);
            $stmt->execute();
            $stmt->close();
        }
        echo "Cart synced!";
    }
}

// Get cart items
$sql = "SELECT id, item_name, price, qty FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$cart_items = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

echo json_encode($cart_items);
?>
