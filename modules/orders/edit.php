<?php
session_start();
require_once '../../includes/config.php';
require_once '../../includes/csrf.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM orders WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    die("Order not found");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!validateCSRF($_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    $order_status = $_POST['order_status'];

    $stmt = $conn->prepare("UPDATE orders SET order_status=? WHERE id=?");
    $stmt->bind_param("si", $order_status, $id);
    $stmt->execute();

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Order</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Edit Order</h2>

<form method="POST">

<input type="hidden" name="csrf_token" value="<?php echo generateCSRF(); ?>">

<label>Order Number</label>
<input type="text" value="<?php echo htmlspecialchars($data['order_number']); ?>" disabled>

<label>Total Amount</label>
<input type="text" value="<?php echo htmlspecialchars($data['total_amount']); ?>" disabled>

<label>Order Status</label>
<select name="order_status">
    <option value="pending" <?php if ($data['order_status'] == 'pending') echo 'selected'; ?>>Pending</option>
    <option value="preparing" <?php if ($data['order_status'] == 'preparing') echo 'selected'; ?>>Preparing</option>
    <option value="completed" <?php if ($data['order_status'] == 'completed') echo 'selected'; ?>>Completed</option>
    <option value="cancelled" <?php if ($data['order_status'] == 'cancelled') echo 'selected'; ?>>Cancelled</option>
</select>

<button type="submit">Update</button>

</form>

<a href="index.php">Back</a>

</div>

</body>
</html>