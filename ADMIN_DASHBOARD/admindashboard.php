<?php
session_start();
include("../db.php");
include("../config.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

/* SESSION CHECK */
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../LOGIN_PAGES/login.php");
    exit();
}

/* ROLE CHECK */
if (strtolower($_SESSION['role']) !== "admin") {
    die("Access denied. Not an Admin.");
}

/* STATS */

/* USERS */
$users = $conn->query("SELECT COUNT(*) as total FROM users")
              ->fetch_assoc()['total'];

/* ASSETS */
$assets = $conn->query("SELECT COUNT(*) as total FROM assets")
               ->fetch_assoc()['total'];

/* PENDING REQUESTS */
$pending = $conn->query("
    SELECT COUNT(*) as total 
    FROM asset_requests 
    WHERE status='Pending'
")->fetch_assoc()['total'];

/* ACTIVE BORROWED */
$borrowed = $conn->query("
    SELECT COUNT(*) as total 
    FROM asset_requests 
    WHERE status='Approved' 
    AND returned=0
")->fetch_assoc()['total'];

/* RETURNED */
$returned = $conn->query("
    SELECT COUNT(*) as total 
    FROM asset_requests 
    WHERE status='Returned'
")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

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

/* SIDEBAR (YOUR VERSION - KEEPING IT) */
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

.menu a:hover{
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

/* CONTENT */
.content{
    padding:24px;
}

h1{
    font-size:32px;
    margin-bottom:20px;
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
}

.card{
    background:#fff;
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
    font-weight:bold;
}

/* COLORS */
.pending{color:#f59e0b;}
.borrowed{color:#ef4444;}
.returned{color:#16a34a;}
</style>
</head>

<body>

<!-- SIDEBAR -->
<?php include(__DIR__ . "/../config.php"); ?>

<div class="sidebar">
    <div class="brand">☰ ADMIN</div>

    <div class="menu">
        <a href="<?= BASE_URL ?>ADMIN_DASHBOARD/admindashboard.php">Dashboard</a>
        <a href="<?= BASE_URL ?>ADMIN_DASHBOARD/admin_users.php">Users</a>
        <a href="<?= BASE_URL ?>ADMIN_DASHBOARD/assets.php">Assets</a>
        <a href="<?= BASE_URL ?>ADMIN_DASHBOARD/history.php">History</a>
        <a href="<?= BASE_URL ?>LOGIN_PAGES/logout.php">Logout</a>
    </div>
</div>

<!-- MAIN -->
<div class="main">

<div class="topbar">
    Admin: <?= $_SESSION['username'] ?>
</div>

<div class="content">

<h1>Admin Dashboard</h1>

<div class="cards">

    <div class="card">
        <h2><?= $users ?></h2>
        <p>Total Users</p>
    </div>

    <div class="card">
        <h2><?= $assets ?></h2>
        <p>Total Assets</p>
    </div>

    <div class="card">
        <h2 class="pending"><?= $pending ?></h2>
        <p>Pending Requests</p>
    </div>

    <div class="card">
        <h2 class="borrowed"><?= $borrowed ?></h2>
        <p>Active Borrowed</p>
    </div>

    <div class="card">
        <h2 class="returned"><?= $returned ?></h2>
        <p>Returned Items</p>
    </div>

</div>

</div>

</div>

</body>
</html>