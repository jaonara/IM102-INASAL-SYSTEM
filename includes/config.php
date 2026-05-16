<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "inasal_system";

$conn = new mysqli("localhost", "root", "", "inasal_system");

if ($conn->connect_error) {
    die("DB Connection failed");
}
?>