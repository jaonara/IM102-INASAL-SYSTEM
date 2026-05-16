<?php
session_start();

require_once 'includes/db.php';
$conn = getDbConnection();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get counts
$userCount = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$categoryCount = $conn->query("SELECT COUNT(*) as count FROM categories")->fetch_assoc()['count'];
$menuCount = $conn->query("SELECT COUNT(*) as count FROM menu_items")->fetch_assoc()['count'];
$orderCount = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
?>
<link rel="stylesheet" href="assets/css/style.css">
<div class="dashboard">

    <!-- HEADER -->
    <div class="dashboard-header">
        <h2>Chicken Inasal Dashboard</h2>

        <div class="user-info">
            Logged in as: <b><?php echo $_SESSION['username']; ?></b><br>
            Role: <b><?php echo $_SESSION['role']; ?></b>
        </div>
    </div>

    <!-- STATS -->
    <div class="stats">
        <div class="card">
            <h3>Users</h3>
            <p><?php echo $userCount; ?></p>
        </div>

        <div class="card">
            <h3>Categories</h3>
            <p><?php echo $categoryCount; ?></p>
        </div>

        <div class="card">
            <h3>Menu Items</h3>
            <p><?php echo $menuCount; ?></p>
        </div>

        <div class="card">
            <h3>Orders</h3>
            <p><?php echo $orderCount; ?></p>
        </div>
    </div>

    <!-- NAVIGATION -->
    <div class="nav-buttons">
        <a href="modules/categories/index.php">Categories</a>
        <a href="modules/menu/index.php">Menu</a>
        <a href="modules/orders/index.php">Orders</a>
        <a href="modules/reports/index.php">Reports</a>
        <a href="logout.php">Logout</a>
    </div>

</div>s