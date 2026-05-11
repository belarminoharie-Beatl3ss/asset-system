<?php
session_start();
include("../db.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

/* SESSION CHECK */
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== "admin") {
    header("Location: ../LOGIN_PAGES/login.php");
    exit();
}

/* ADD ASSET */
if (isset($_POST['add_asset'])) {

    $name = $_POST['name'];
    $type = $_POST['type'];
    $qty  = $_POST['qty'];

    $stmt = $conn->prepare("
        INSERT INTO assets (asset_name, asset_type, quantity, borrowed, status)
        VALUES (?, ?, ?, 0, 'Available')
    ");

    $stmt->bind_param("ssi", $name, $type, $qty);
    $stmt->execute();

    header("Location: /asset-system/ADMIN_DASHBOARD/assets.php");
    exit();
}

/* DELETE ASSET */
if (isset($_GET['delete'])) {

    $id = $_GET['delete'];
    $conn->query("DELETE FROM assets WHERE id=$id");

    header("Location: /asset-system/ADMIN_DASHBOARD/assets.php");
    exit();
}

/* FETCH ASSETS */
$res = $conn->query("SELECT * FROM assets");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Assets</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif;}
body{display:flex;background:#eef2f7;}

/* SIDEBAR */
.sidebar{
    width:240px;
    min-height:100vh;
    background:#0d3b82;
    color:#fff;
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

.menu a:hover, .menu a.active{
    background:#1e58ad;
}

/* MAIN */
.main{
    flex:1;
    display:flex;
    flex-direction:column;
}

/* TOPBAR */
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

/* CONTENT */
.content{
    padding:24px;
}

h1{
    font-size:40px;
    margin-bottom:24px;
    color:#1f2d3d;
}

/* FORM */
.form-box{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
    margin-bottom:24px;
    display:grid;
    grid-template-columns:1fr 1fr 1fr auto;
    gap:12px;
}

input, select{
    padding:10px;
    border:1px solid #ccc;
    border-radius:6px;
}

button{
    padding:10px 14px;
    border:none;
    border-radius:6px;
    background:#2563eb;
    color:white;
    cursor:pointer;
}

/* SEARCH + FILTER */
.tools{
    display:flex;
    gap:10px;
    margin-bottom:15px;
}

.tools input, .tools select{
    padding:10px;
    border:1px solid #ccc;
    border-radius:6px;
}

/* TABLE */
table{
    width:100%;
    background:#fff;
    border-collapse:collapse;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
}

th,td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #e5eaf0;
}

th{
    background:#f8fafc;
    color:#445566;
}

.edit-btn{
    background:#16a34a;
    padding:6px 10px;
    color:white;
    border-radius:6px;
    text-decoration:none;
}

.delete-btn{
    background:#dc2626;
    padding:6px 10px;
    color:white;
    border-radius:6px;
    text-decoration:none;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="brand">☰ ADMIN</div>

    <div class="menu">
        <a href="/asset-system/ADMIN_DASHBOARD/admindashboard.php">Dashboard</a>
        <a href="/asset-system/ADMIN_DASHBOARD/admin_users.php">Users</a>
        <a href="/asset-system/ADMIN_DASHBOARD/assets.php" class="active">Assets</a>
        <a href="/asset-system/ADMIN_DASHBOARD/history.php">History</a>
        <a href="/asset-system/LOGIN_PAGES/logout.php">Logout</a>
    </div>
</div>

<!-- MAIN -->
<div class="main">

<div class="topbar">
    <div class="profile"><?= $_SESSION['username'] ?></div>
</div>

<div class="content">

<h1>Assets</h1>

<!-- ADD ASSET -->
<form method="POST" class="form-box">

    <input type="text" name="name" placeholder="Asset Name" required>

    <select name="type" required>
        <option value="">Select Type</option>
        <option value="Laptop">Laptop</option>
        <option value="Projector">Projector</option>
    </select>

    <input type="number" name="qty" placeholder="Total Quantity" required>

    <button type="submit" name="add_asset">Add Asset</button>

</form>

<!-- SEARCH + FILTER -->
<div class="tools">
    <input type="text" id="searchInput" placeholder="Search assets..." onkeyup="filterTable()">

    <select id="statusFilter" onchange="filterTable()">
        <option value="all">All</option>
        <option value="Available">Available</option>
        <option value="Borrowed">Borrowed</option>
        <option value="Partially Borrowed">Partially Borrowed</option>
    </select>
</div>

<!-- TABLE -->
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Asset</th>
            <th>Type</th>
            <th>Total</th>
            <th>Borrowed</th>
            <th>Available</th>
            <th>Status</th>
            <th>Manage</th>
        </tr>
    </thead>

    <tbody>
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
                <?php if ($available == $total) { ?>
                    <span style="color:green;font-weight:bold;">Available</span>
                <?php } elseif ($available > 0) { ?>
                    <span style="color:orange;font-weight:bold;">Partially Borrowed</span>
                <?php } else { ?>
                    <span style="color:red;font-weight:bold;">Fully Borrowed</span>
                <?php } ?>
            </td>

            <td>
                <a class="edit-btn" href="edit_asset.php?id=<?= $row['id'] ?>">Edit</a>

                <a class="delete-btn"
                   href="/asset-system/ADMIN_DASHBOARD/assets.php?delete=<?= $row['id'] ?>"
                   onclick="return confirm('Delete this asset?')">
                   Delete
                </a>
            </td>
        </tr>

        <?php } ?>
    </tbody>
</table>

</div>
</div>

<!-- FILTER SCRIPT -->
<script>
function filterTable() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let filter = document.getElementById("statusFilter").value;
    let rows = document.querySelectorAll("table tbody tr");

    rows.forEach(row => {
        let name = row.children[1].innerText.toLowerCase();
        let status = row.children[6].innerText;

        let matchSearch = name.includes(input);
        let matchStatus = (filter === "all" || status.includes(filter));

        row.style.display = (matchSearch && matchStatus) ? "" : "none";
    });
}
</script>

</body>
</html>