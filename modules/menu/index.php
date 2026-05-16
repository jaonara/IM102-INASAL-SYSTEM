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

$query = "SELECT menu_items.*, categories.category_name as category_name FROM menu_items LEFT JOIN categories ON menu_items.category_id = categories.id WHERE menu_items.item_name LIKE ? OR menu_items.description LIKE ? ORDER BY menu_items.id DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($query);
$searchTerm = "%$search%";
$stmt->bind_param("ssii", $searchTerm, $searchTerm, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

// Get total count for pagination
$countQuery = "SELECT COUNT(*) as total FROM menu_items WHERE item_name LIKE ? OR description LIKE ?";
$countStmt = $conn->prepare($countQuery);
$countStmt->bind_param("ss", $searchTerm, $searchTerm);
$countStmt->execute();
$total = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($total / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Menu Items</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Menu Items</h2>

<!-- Search Form -->
<form method="GET" class="search-form">
    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search menu items...">
    <button type="submit">Search</button>
    <a href="index.php">Clear</a>
</form>

<a href="create.php" class="btn">+ Add Menu Item</a>

<table>
    <tr>
        <th>Image</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Description</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td>
            <?php if ($row['image']): ?>
                <img src="../../uploads/menu/<?php echo $row['image']; ?>" width="60">
            <?php else: ?>
                No Image
            <?php endif; ?>
        </td>

        <td><?php echo htmlspecialchars($row['item_name']); ?></td>
        <td><?php echo htmlspecialchars($row['category_name'] ?? 'N/A'); ?></td>
        <td><?php echo htmlspecialchars($row['price']); ?></td>
        <td><?php echo htmlspecialchars($row['description']); ?></td>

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