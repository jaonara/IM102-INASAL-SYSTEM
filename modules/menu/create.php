<?php
session_start();
require_once '../../includes/config.php';
require_once '../../includes/csrf.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!validateCSRF($_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $category_id = (int)$_POST['category_id'];

    if (empty($name)) {
        $error = "Menu item name is required";
    } elseif ($price <= 0) {
        $error = "Price must be greater than 0";
    } else {

        // IMAGE UPLOAD
        $imageName = null;

        if (!empty($_FILES['image']['name'])) {

            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = uniqid() . "." . $ext;

            if (!is_dir("../../uploads/menu")) {
                mkdir("../../uploads/menu", 0777, true);
            }

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                "../../uploads/menu/" . $imageName
            );
        }

        // INSERT INTO DB
        $stmt = $conn->prepare("INSERT INTO menu_items (item_name, description, price, category_id, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdsi", $name, $description, $price, $category_id, $imageName);
        $stmt->execute();

        $success = "Menu item created successfully!";
    }
}

// Get categories for dropdown
$categories = $conn->query("SELECT id, category_name FROM categories ORDER BY category_name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Menu Item</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Create Menu Item</h2>

<?php if ($error) echo "<p class='error'>$error</p>"; ?>
<?php if ($success) echo "<p class='success'>$success</p>"; ?>

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="csrf_token" value="<?php echo generateCSRF(); ?>">

<label>Name</label>
<input type="text" name="name" required>

<label>Description</label>
<textarea name="description"></textarea>

<label>Price</label>
<input type="number" step="0.01" name="price" required>

<label>Category</label>
<select name="category_id">
    <option value="">Select Category</option>
    <?php while ($cat = $categories->fetch_assoc()): ?>
        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['category_name']); ?></option>
    <?php endwhile; ?>
</select>

<label>Image</label>
<input type="file" name="image">

<button type="submit">Save</button>

</form>

<a href="index.php">Back</a>

</div>

</body>
</html>