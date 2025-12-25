<?php
$host = "db";
$user = "root";
$pass = "root";
$db   = "crud_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database gagal: " . $conn->connect_error);
}
?>