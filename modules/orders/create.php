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

    $user_id = (int)$_POST['user_id'];
    $status = $_POST['status'];

    // For simplicity, assume one item
    $menu_id = (int)$_POST['menu_id'];
    $quantity = (int)$_POST['quantity'];

    if ($user_id <= 0 || $menu_id <= 0 || $quantity <= 0) {
        $error = "Invalid input";
    } else {

        // Get price
        $priceStmt = $conn->prepare("SELECT price FROM menu_items WHERE id = ?");
        $priceStmt->bind_param("i", $menu_id);
        $priceStmt->execute();
        $price = $priceStmt->get_result()->fetch_assoc()['price'];

        $total = $price * $quantity;

        // Generate order number
        $order_number = 'ORD-' . time() . '-' . rand(1000, 9999);

        // Insert order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, order_number, total_amount, order_status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isds", $user_id, $order_number, $total, $status);
        $stmt->execute();
        $order_id = $conn->insert_id;

        // Insert order item
        $itemStmt = $conn->prepare("INSERT INTO order_items (order_id, menu_id, quantity, price) VALUES (?, ?, ?, ?)");
        $itemStmt->bind_param("iiid", $order_id, $menu_id, $quantity, $price);
        $itemStmt->execute();

        $success = "Order created successfully!";
    }
}

// Get users and menu for dropdown
$users = $conn->query("SELECT id, username FROM users ORDER BY username");
$menu = $conn->query("SELECT id, item_name FROM menu_items ORDER BY item_name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Order</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Create Order</h2>

<?php if ($error) echo "<p class='error'>$error</p>"; ?>
<?php if ($success) echo "<p class='success'>$success</p>"; ?>

<form method="POST">

<input type="hidden" name="csrf_token" value="<?php echo generateCSRF(); ?>">

<label>Customer</label>
<select name="user_id" required>
    <option value="">Select Customer</option>
    <?php while ($user = $users->fetch_assoc()): ?>
        <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['username']); ?></option>
    <?php endwhile; ?>
</select>

<label>Menu Item</label>
<select name="menu_id" required>
    <option value="">Select Item</option>
    <?php while ($item = $menu->fetch_assoc()): ?>
        <option value="<?php echo $item['id']; ?>"><?php echo htmlspecialchars($item['item_name']); ?></option>
    <?php endwhile; ?>
</select>

<label>Quantity</label>
<input type="number" name="quantity" min="1" required>

<label>Status</label>
<select name="status">
    <option value="pending">Pending</option>
    <option value="preparing">Preparing</option>
    <option value="ready">Ready</option>
    <option value="completed">Completed</option>
</select>

<button type="submit">Save</button>

</form>

<a href="index.php">Back</a>

</div>

</body>
</html>