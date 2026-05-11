<?php
session_start();
include("../db.php");

/* AUTH CHECK */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "Asset Manager") {
    header("Location: ../LOGIN_PAGES/login.php");
    exit();
}

/* ADD ASSET */
if (isset($_POST['add_asset'])) {

    $name = $_POST['asset_name'];
    $type = $_POST['asset_type'];
    $qty  = $_POST['quantity'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("
        INSERT INTO assets 
        (asset_name, asset_type, quantity, borrowed, status)
        VALUES (?, ?, ?, 0, ?)
    ");

    $stmt->bind_param("ssis", $name, $type, $qty, $status);
    $stmt->execute();

    header("Location: assets.php");
    exit();
}

/* DELETE ASSET */
if (isset($_GET['delete'])) {

    $id = $_GET['delete'];
    $conn->query("DELETE FROM assets WHERE id=$id");

    header("Location: assets.php");
    exit();
}

/* UPDATE STATUS */
if (isset($_GET['maintenance'])) {
    $id = $_GET['maintenance'];
    $conn->query("UPDATE assets SET status='Under Maintenance' WHERE id=$id");
    header("Location: assets.php");
    exit();
}

if (isset($_GET['repair'])) {
    $id = $_GET['repair'];
    $conn->query("UPDATE assets SET status='Under Repair' WHERE id=$id");
    header("Location: assets.php");
    exit();
}

if (isset($_GET['available'])) {
    $id = $_GET['available'];
    $conn->query("UPDATE assets SET status='Available' WHERE id=$id");
    header("Location: assets.php");
    exit();
}

/* GET ASSETS */
$res = $conn->query("SELECT * FROM assets ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Asset Manager - Assets</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{
    display:flex;
    background:#eef2f7;
}

/* SIDEBAR */
.sidebar{
    width:240px;
    min-height:100vh;
    background:#0d3b82;
    color:white;
    padding:18px 12px;
}

.brand{
    font-size:26px;
    font-weight:bold;
    margin-bottom:25px;
}

.menu a{
    display:block;
    color:#dbe8ff;
    text-decoration:none;
    padding:14px 16px;
    border-radius:8px;
    margin-bottom:6px;
}

.menu a:hover,
.menu a.active{
    background:#1e58ad;
}

/* MAIN */
.main{flex:1;}

.topbar{
    height:64px;
    background:#0d3b82;
    color:white;
    display:flex;
    justify-content:flex-end;
    align-items:center;
    padding:0 24px;
}

.profile{
    background:#163f7d;
    padding:8px 14px;
    border-radius:8px;
}

.content{padding:24px;}

h1{margin-bottom:20px;}

/* FORM */
.form-box{
    background:white;
    padding:20px;
    border-radius:10px;
    margin-bottom:25px;
    display:grid;
    grid-template-columns:repeat(4,1fr) auto;
    gap:10px;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
}

input, select{
    padding:10px;
    border:1px solid #ccc;
    border-radius:6px;
}

button{
    padding:10px;
    border:none;
    border-radius:6px;
    background:#2563eb;
    color:white;
    cursor:pointer;
}

/* TABLE */
table{
    width:100%;
    background:white;
    border-collapse:collapse;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
}

th,td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #eee;
}

th{background:#f8fafc;}

/* STATUS */
.available{color:green;font-weight:bold;}
.maintenance{color:orange;font-weight:bold;}
.repair{color:red;font-weight:bold;}

/* BUTTONS */
.btn{
    padding:6px 10px;
    border-radius:6px;
    color:white;
    text-decoration:none;
    font-size:14px;
    margin:2px;
}

.delete{background:#dc2626;}
.maintenance-btn{background:#f59e0b;}
.repair-btn{background:#ef4444;}
.available-btn{background:#16a34a;}
</style>
</head>

<body>

<div class="sidebar">

    <div class="brand">☰ ASSET MANAGER</div>

    <div class="menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="assets.php" class="active">Assets</a>
        <a href="employees.php">Employees</a>
        <a href="requests.php">Requests</a>
        <a href="reports.php">Reports</a>
        <a href="history.php">History</a>
        <a href="../LOGIN_PAGES/logout.php">Logout</a>
    </div>

</div>

<div class="main">

<div class="topbar">
    <div class="profile"><?= $_SESSION['username']; ?></div>
</div>

<div class="content">

<h1>Manage Assets</h1>

<form method="POST" class="form-box">

    <input type="text" name="asset_name" placeholder="Asset Name" required>

    <input type="text" name="asset_type" placeholder="Asset Type" required>

    <input type="number" name="quantity" placeholder="Quantity" required>

    <select name="status" required>
        <option value="Available">Available</option>
        <option value="Unavailable">Unavailable</option>
    </select>

    <button type="submit" name="add_asset">Add Asset</button>

</form>

<table>

<tr>
    <th>ID</th>
    <th>Asset</th>
    <th>Type</th>
    <th>Total</th>
    <th>Borrowed</th>
    <th>Available</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php while($row = $res->fetch_assoc()) { ?>

<?php
$total = $row['quantity'];
$borrowed = $row['borrowed'];
$available = $total - $borrowed;
?>

<tr>

    <td><?= $row['id'] ?></td>
    <td><?= $row['asset_name'] ?></td>
    <td><?= $row['asset_type'] ?></td>
    <td><?= $total ?></td>
    <td><?= $borrowed ?></td>

    <td><?= $available ?></td>

    <td>
        <?php if ($row['status'] == "Available") { ?>
            <span class="available">Available</span>
        <?php } elseif ($row['status'] == "Under Maintenance") { ?>
            <span class="maintenance">Under Maintenance</span>
        <?php } elseif ($row['status'] == "Under Repair") { ?>
            <span class="repair">Under Repair</span>
        <?php } else { ?>
            <?= $row['status'] ?>
        <?php } ?>
    </td>

    <td>

        <a class="btn maintenance-btn" href="?maintenance=<?= $row['id'] ?>">Maintenance</a>
        <a class="btn repair-btn" href="?repair=<?= $row['id'] ?>">Repair</a>
        <a class="btn available-btn" href="?available=<?= $row['id'] ?>">Available</a>

        <a class="btn delete"
           href="?delete=<?= $row['id'] ?>"
           onclick="return confirm('Delete asset?')">
           Delete
        </a>

    </td>

</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>