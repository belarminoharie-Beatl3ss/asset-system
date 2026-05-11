<?php
session_start();
include("../db.php");

/* AUTH CHECK */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "Asset Manager") {
    header("Location: ../LOGIN_PAGES/login.php");
    exit();
}

/* STATS */
$assets = $conn->query("SELECT COUNT(*) as total FROM assets")->fetch_assoc()['total'];

$pending = $conn->query("
    SELECT COUNT(*) as total 
    FROM asset_requests 
    WHERE status='Pending'
")->fetch_assoc()['total'];

$approved = $conn->query("
    SELECT COUNT(*) as total 
    FROM asset_requests 
    WHERE status='Approved'
")->fetch_assoc()['total'];

$employees = $conn->query("
    SELECT COUNT(*) as total 
    FROM users 
    WHERE role='Employee'
")->fetch_assoc()['total'];

/* MOST BORROWED */
$top = $conn->query("
    SELECT a.asset_name, COUNT(*) as total
    FROM asset_requests ar
    JOIN assets a ON ar.asset_id = a.id
    GROUP BY ar.asset_id
    ORDER BY total DESC
    LIMIT 1
")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Asset Manager Dashboard</title>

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
    padding:12px;
    text-decoration:none;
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

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
}

.card h2{
    font-size:30px;
    color:#2563eb;
}

.card p{
    margin-top:5px;
    color:#555;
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

<h2>Dashboard Overview</h2>

<div class="cards">

    <div class="card">
        <h2><?= $assets ?></h2>
        <p>Total Assets</p>
    </div>

    <div class="card">
        <h2><?= $pending ?></h2>
        <p>Pending Requests</p>
    </div>

    <div class="card">
        <h2><?= $approved ?></h2>
        <p>Approved Requests</p>
    </div>

    <div class="card">
        <h2><?= $employees ?></h2>
        <p>Employees</p>
    </div>

    <div class="card">
        <h2>
            <?= $top['asset_name'] ?? 'None' ?>
        </h2>
        <p>Most Borrowed Asset</p>
    </div>

</div>

</div>

</body>
</html>