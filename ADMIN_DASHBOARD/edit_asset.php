<?php
session_start();
include("../db.php");

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== "admin") {
    header("Location: ../LOGIN PAGES/login.php");
    exit();
}

/* GET ASSET ID */
$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invalid asset ID");
}

/* GET CURRENT DATA */
$result = $conn->query("SELECT * FROM assets WHERE id=$id");
$asset = $result->fetch_assoc();

if (!$asset) {
    die("Asset not found");
}

/* UPDATE HANDLER */
if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE assets SET asset_name=?, status=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $status, $id);
    $stmt->execute();

    header("Location: assets.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Asset</title>

<style>
body{
    font-family:Arial;
    background:#eef2f7;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    background:#fff;
    padding:30px;
    border-radius:12px;
    width:400px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

input, select{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:6px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:10px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="box">

<h2>Edit Asset</h2>

<form method="POST">

    <input type="text" name="name" value="<?= $asset['asset_name'] ?>" required>

    <select name="status" required>
        <option value="Available" <?= $asset['status']=="Available"?"selected":"" ?>>Available</option>
        <option value="Borrowed" <?= $asset['status']=="Borrowed"?"selected":"" ?>>Borrowed</option>
        <option value="Under Maintenance" <?= $asset['status']=="Under Maintenance"?"selected":"" ?>>Under Maintenance</option>
    </select>

    <button type="submit" name="update">Update Asset</button>

</form>

</div>

</body>
</html>