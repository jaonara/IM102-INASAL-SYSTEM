<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Reports</h2>

<ul>
    <li><a href="orders_report.php">Orders Report</a></li>
    <li><a href="sales_report.php">Sales Report</a></li>
    <li><a href="export_csv.php">Export Orders to CSV</a></li>
    <li><a href="export_pdf.php">Export Orders to PDF</a></li>
</ul>

</div>

</body>
</html>