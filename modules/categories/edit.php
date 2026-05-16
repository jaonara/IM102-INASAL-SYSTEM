<?php
session_start();
require_once '../../includes/config.php';
require_once '../../includes/csrf.php';

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM categories WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!validateCSRF($_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    $name = $_POST['name'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("UPDATE categories SET category_name=?, description=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $description, $id);
    $stmt->execute();

    header("Location: index.php");
}
?>

<form method="POST">

<input type="hidden" name="csrf_token" value="<?php echo generateCSRF(); ?>">

<input type="text" name="name" value="<?php echo $data['category_name']; ?>">
<textarea name="description"><?php echo $data['description']; ?></textarea>

<button>Update</button>

</form>