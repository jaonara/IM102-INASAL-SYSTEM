<?php
session_start();

// If logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chicken Inasal Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="landing-page">
    <header>
        <h1>Welcome to Chicken Inasal Management System</h1>
        <p>Digitizing operations for your favorite chicken inasal business.</p>
    </header>

    <main>
        <div class="intro">
            <h2>About Our System</h2>
            <p>This system helps manage categories, menu items, orders, payments, reports, and users efficiently.</p>
            <p>Built for real businesses to replace manual processes with a secure, user-friendly digital solution.</p>
        </div>

        <div class="actions">
            <a href="login.php" class="btn btn-primary">Login</a>
            <a href="register.php" class="btn btn-secondary">Register</a>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Chicken Inasal System. All rights reserved.</p>
    </footer>
</div>

</body>
</html>