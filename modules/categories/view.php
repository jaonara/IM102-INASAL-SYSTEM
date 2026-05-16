<?php
session_start();
require_once '../../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Category not found");
}

$category = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Category</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>View Category</h2>

<p><strong>Name:</strong> <?php echo htmlspecialchars($category['category_name']); ?></p>
<p><strong>Description:</strong> <?php echo htmlspecialchars($category['description']); ?></p>
<p><strong>Image:</strong></p>
<?php if ($category['category_image']): ?>
    <img src="../../uploads/categories/<?php echo $category['category_image']; ?>" width="200">
<?php else: ?>
    No Image
<?php endif; ?>

<a href="index.php">Back</a>

</div>

</body>
</html>