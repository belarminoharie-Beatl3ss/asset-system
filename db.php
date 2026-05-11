<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "asset_db";// change if your DB name is different

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>