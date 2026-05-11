<?php
session_start();
include("../db.php");
include("../config.php");

/* AUTH CHECK */
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== "admin") {
    header("Location: ../LOGIN_PAGES/login.php");
    exit();
}

/* GET AUDIT LOGS */
$res = $conn->query("
    SELECT audit_logs.*, users.username
    FROM audit_logs
    LEFT JOIN users ON audit_logs.user_id = users.id
    ORDER BY audit_logs.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin History</title>

<style>
body{
    margin:0;
    font-family:Arial;
    display:flex;
    background:#eef2f7;
}

/* SIDEBAR */
.sidebar{
    width:240px;
    min-height:100vh;
    background:#0d3b82;
    color:white;
    padding:18px;
}

.menu a{
    display:block;
    color:#dbe8ff;
    text-decoration:none;
    padding:12px;
    margin-bottom:6px;
    border-radius:8px;
}

.menu a:hover{
    background:#1e58ad;
}

/* MAIN */
.main{
    flex:1;
    padding:20px;
}

h1{
    margin-bottom:20px;
}

table{
    width:100%;
    background:white;
    border-collapse:collapse;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
}

th,td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #eee;
}

th{
    background:#f1f5f9;
}

/* FILTER BAR */
.filter{
    margin-bottom:15px;
}

input, select{
    padding:8px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="brand">☰ ADMIN</div>

    <div class="menu">
        <a href="admindashboard.php">Dashboard</a>
        <a href="admin_users.php">Users</a>
        <a href="assets.php">Assets</a>
        <a href="history.php">History</a>
        <a href="../LOGIN_PAGES/logout.php">Logout</a>
    </div>
</div>

<!-- MAIN -->
<div class="main">

<h1>System Audit History</h1>

<table>

<tr>
    <th>User</th>
    <th>Action</th>
    <th>Details</th>
    <th>Date</th>
</tr>

<?php while($row = $res->fetch_assoc()) { ?>

<tr>
    <td><?= $row['username'] ?? 'System' ?></td>
    <td><?= $row['action'] ?></td>
    <td><?= $row['details'] ?></td>
    <td><?= $row['created_at'] ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>