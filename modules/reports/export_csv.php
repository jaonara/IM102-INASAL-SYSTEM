<?php
session_start();
require_once '../../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="orders.csv"');

$output = fopen('php://output', 'w');

// Header
fputcsv($output, ['Order Number', 'Customer', 'Total Amount', 'Order Status', 'Created At']);

$result = $conn->query("SELECT orders.*, users.username FROM orders LEFT JOIN users ON orders.user_id = users.id ORDER BY orders.created_at DESC");

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['order_number'],
        $row['username'] ?? 'N/A',
        $row['total_amount'],
        $row['order_status'],
        $row['created_at']
    ]);
}

fclose($output);
?>