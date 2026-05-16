<?php
session_start();
require_once '../../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

$result = $conn->query("SELECT orders.*, users.username FROM orders LEFT JOIN users ON orders.user_id = users.id ORDER BY orders.created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders PDF Report</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

<h2>Orders Report</h2>

<table>
    <tr>
        <th>Order Number</th>
        <th>Customer</th>
        <th>Total Amount</th>
        <th>Order Status</th>
        <th>Created At</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['order_number']); ?></td>
        <td><?php echo htmlspecialchars($row['username'] ?? 'N/A'); ?></td>
        <td><?php echo htmlspecialchars($row['total_amount']); ?></td>
        <td><?php echo htmlspecialchars($row['order_status']); ?></td>
        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
    </tr>
    <?php endwhile; ?>

</table>

</body>
</html>