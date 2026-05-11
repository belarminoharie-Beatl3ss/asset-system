<?php
session_start();
include("../db.php");

/* AUTH CHECK */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "Asset Manager") {
    header("Location: ../LOGIN_PAGES/login.php");
    exit();
}

/* GET LOGS */
$res = $conn->query("
    SELECT audit_logs.*, users.username
    FROM audit_logs
    LEFT JOIN users ON audit_logs.user_id = users.id
    ORDER BY audit_logs.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>System History</title>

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
    padding:18px;
}

.sidebar a{
    display:block;
    color:#dbe8ff;
    text-decoration:none;
    padding:12px;
    border-radius:8px;
    margin-bottom:6px;
}

.sidebar a:hover{
    background:#1e58ad;
}

/* MAIN */
.main{
    flex:1;
    padding:20px;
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
    background:#f8fafc;
}

h2{
    margin-bottom:15px;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>MANAGER</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="assets.php">Assets</a>
    <a href="requests.php">Requests</a>
    <a href="employees.php">Employees</a>
    <a href="reports.php">Reports</a>
    <a href="history.php">History</a>
    <a href="../LOGIN_PAGES/logout.php">Logout</a>
</div>

<div class="main">

<h2>Audit Logs</h2>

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