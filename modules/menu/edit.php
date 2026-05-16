<?php
session_start();
require_once '../../includes/config.php';
require_once '../../includes/csrf.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM menu_items WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    die("Menu item not found");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!validateCSRF($_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    $item_name = $_POST['item_name'];
    $description = $_POST['description'];
    $price = (float)$_POST['price'];
    $category_id = (int)$_POST['category_id'];
    $stock = (int)$_POST['stock'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE menu_items SET item_name=?, description=?, price=?, category_id=?, stock=?, status=? WHERE id=?");
    $stmt->bind_param("ssdiiisi", $item_name, $description, $price, $category_id, $stock, $status, $id);
    $stmt->execute();

    header("Location: index.php");
}

// Get categories for dropdown
$categories = $conn->query("SELECT id, category_name FROM categories ORDER BY category_name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Menu Item</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Edit Menu Item</h2>

<form method="POST">

<input type="hidden" name="csrf_token" value="<?php echo generateCSRF(); ?>">

<label>Name</label>
<input type="text" name="item_name" value="<?php echo htmlspecialchars($data['item_name']); ?>" required>

<label>Description</label>
<textarea name="description"><?php echo htmlspecialchars($data['description']); ?></textarea>

<label>Price</label>
<input type="number" step="0.01" name="price" value="<?php echo $data['price']; ?>" required>

<label>Category</label>
<select name="category_id">
    <option value="">Select Category</option>
    <?php while ($cat = $categories->fetch_assoc()): ?>
        <option value="<?php echo $cat['id']; ?>" <?php if ($cat['id'] == $data['category_id']) echo 'selected'; ?>><?php echo htmlspecialchars($cat['category_name']); ?></option>
    <?php endwhile; ?>
</select>

<label>Stock</label>
<input type="number" name="stock" value="<?php echo $data['stock']; ?>" required>

<label>Status</label>
<select name="status">
    <option value="available" <?php if ($data['status'] == 'available') echo 'selected'; ?>>Available</option>
    <option value="unavailable" <?php if ($data['status'] == 'unavailable') echo 'selected'; ?>>Unavailable</option>
</select>

<button type="submit">Update</button>

</form>

<a href="index.php">Back</a>

</div>

</body>
</html>