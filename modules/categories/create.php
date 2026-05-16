<?php
session_start();
require_once '../../includes/config.php';
require_once '../../includes/csrf.php';
require_once '../../includes/functions.php';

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

    if (empty($name)) {
        $error = "Category name is required";
    } else {

        // IMAGE UPLOAD
        $imageName = null;

        if (!empty($_FILES['image']['name'])) {

            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = uniqid() . "." . $ext;

            if (!is_dir("../../uploads/categories")) {
                mkdir("../../uploads/categories", 0777, true);
            }

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                "../../uploads/categories/" . $imageName
            );
        }

        // INSERT INTO DB (prepared statement)
        $stmt = $conn->prepare("INSERT INTO categories (category_name, description, category_image) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $description, $imageName);
        $stmt->execute();

        $success = "Category created successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Category</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Create Category</h2>

<?php if ($error) echo "<p class='error'>$error</p>"; ?>
<?php if ($success) echo "<p class='success'>$success</p>"; ?>

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="csrf_token" value="<?php echo generateCSRF(); ?>">

<label>Category Name</label>
<input type="text" name="name">

<label>Description</label>
<textarea name="description"></textarea>

<label>Image</label>
<input type="file" name="image">

<button type="submit">Save</button>

</form>

<a href="index.php">Back</a>

</div>

</body>
</html>