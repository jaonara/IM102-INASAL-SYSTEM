<?php
session_start();
require_once '../../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

// Simple sales report: total sales by status
$result = $conn->query("SELECT order_status, COUNT(*) as count, SUM(total_amount) as total_sales FROM orders GROUP BY order_status");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sales Report</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Sales Report</h2>

<table>
    <tr>
        <th>Order Status</th>
        <th>Number of Orders</th>
        <th>Total Sales</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['order_status']); ?></td>
        <td><?php echo htmlspecialchars($row['count']); ?></td>
        <td><?php echo htmlspecialchars($row['total_sales']); ?></td>
    </tr>
    <?php endwhile; ?>

</table>

<a href="index.php">Back</a>

</div>

</body>
</html>