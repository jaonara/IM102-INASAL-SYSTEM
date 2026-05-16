<?php
session_start();
require_once '../../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$query = "SELECT orders.*, users.username FROM orders LEFT JOIN users ON orders.user_id = users.id WHERE orders.order_number LIKE ? OR users.username LIKE ? ORDER BY orders.id DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($query);
$searchTerm = "%$search%";
$stmt->bind_param("ssii", $searchTerm, $searchTerm, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

// Get total count for pagination
$countQuery = "SELECT COUNT(*) as total FROM orders LEFT JOIN users ON orders.user_id = users.id WHERE orders.order_number LIKE ? OR users.username LIKE ?";
$countStmt = $conn->prepare($countQuery);
$countStmt->bind_param("ss", $searchTerm, $searchTerm);
$countStmt->execute();
$total = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($total / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Orders</h2>

<!-- Search Form -->
<form method="GET" class="search-form">
    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search orders...">
    <button type="submit">Search</button>
    <a href="index.php">Clear</a>
</form>

<a href="create.php" class="btn">+ Add Order</a>

<table>
    <tr>
        <th>Order Number</th>
        <th>Customer</th>
        <th>Total Amount</th>
        <th>Order Status</th>
        <th>Created At</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['order_number']); ?></td>
        <td><?php echo htmlspecialchars($row['username'] ?? 'N/A'); ?></td>
        <td><?php echo htmlspecialchars($row['total_amount']); ?></td>
        <td><?php echo htmlspecialchars($row['order_status']); ?></td>
        <td><?php echo htmlspecialchars($row['created_at']); ?></td>

        <td>
            <a href="view.php?id=<?php echo $row['id']; ?>">View</a>
            <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
            <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

<!-- Pagination -->
<div class="pagination">
    <?php if ($page > 1): ?>
        <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">Previous</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" <?php if ($i == $page) echo 'class="active"'; ?>><?php echo $i; ?></a>
    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>
        <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">Next</a>
    <?php endif; ?>
</div>

</div>

</body>
</html>