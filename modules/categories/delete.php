<?php
session_start();
require_once '../../includes/config.php';

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM categories WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php");