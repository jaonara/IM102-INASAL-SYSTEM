<?php
function getDbConnection() {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "inasal_system";

    $conn = new mysqli($host, $user, $pass, $db);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}
?>