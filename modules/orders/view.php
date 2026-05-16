<?php
session_start();
require_once '../../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT orders.*, users.username FROM orders LEFT JOIN users ON orders.user_id = users.id WHERE orders.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Order not found");
}

$order = $result->fetch_assoc();

// Get order items
$itemsStmt = $conn->prepare("SELECT order_items.*, menu_items.item_name FROM order_items LEFT JOIN menu_items ON order_items.menu_id = menu_items.id WHERE order_items.order_id = ?");
$itemsStmt->bind_param("i", $id);
$itemsStmt->execute();
$items = $itemsStmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Order</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>View Order</h2>

<p><strong>Order Number:</strong> <?php echo htmlspecialchars($order['order_number']); ?></p>
<p><strong>Customer:</strong> <?php echo htmlspecialchars($order['username'] ?? 'N/A'); ?></p>
<p><strong>Total Amount:</strong> <?php echo htmlspecialchars($order['total_amount']); ?></p>
<p><strong>Order Status:</strong> <?php echo htmlspecialchars($order['order_status']); ?></p>
<p><strong>Created At:</strong> <?php echo htmlspecialchars($order['created_at']); ?></p>

<h3>Order Items</h3>
<table>
    <tr>
        <th>Item Name</th>
        <th>Quantity</th>
        <th>Price</th>
    </tr>
    <?php while ($item = $items->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($item['item_name'] ?? 'Unknown'); ?></td>
        <td><?php echo htmlspecialchars($item['quantity']); ?></td>
        <td><?php echo htmlspecialchars($item['price']); ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<a href="index.php">Back</a>

</div>

</body>
</html>