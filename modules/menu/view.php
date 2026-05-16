<?php
session_start();
require_once '../../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Menu item not found");
}

$item = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Menu Item</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>View Menu Item</h2>

<p><strong>Name:</strong> <?php echo htmlspecialchars($item['item_name']); ?></p>
<p><strong>Description:</strong> <?php echo htmlspecialchars($item['description']); ?></p>
<p><strong>Price:</strong> <?php echo htmlspecialchars($item['price']); ?></p>
<p><strong>Stock:</strong> <?php echo htmlspecialchars($item['stock']); ?></p>
<p><strong>Status:</strong> <?php echo htmlspecialchars($item['status']); ?></p>
<p><strong>Image:</strong></p>
<?php if ($item['image']): ?>
    <img src="../../uploads/menu/<?php echo $item['image']; ?>" width="200">
<?php else: ?>
    No Image
<?php endif; ?>

<a href="index.php">Back</a>

</div>

</body>
</html>