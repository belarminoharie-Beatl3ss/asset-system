<?php
session_start();
include("../db.php");
include("../config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../LOGIN_PAGES/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* STATS */
$pending = $conn->query("
    SELECT COUNT(*) as total 
    FROM asset_requests 
    WHERE user_id=$user_id AND status='Pending'
")->fetch_assoc()['total'];

$approved = $conn->query("
    SELECT COUNT(*) as total 
    FROM asset_requests 
    WHERE user_id=$user_id AND status='Approved'
")->fetch_assoc()['total'];

$returned = $conn->query("
    SELECT COUNT(*) as total 
    FROM asset_requests 
    WHERE user_id=$user_id AND status='Returned'
")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Employee Dashboard</title>

<style>
body{
    margin:0;
    font-family:Arial;
    display:flex;
    background:#eef2f7;
}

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
    padding:12px;
    text-decoration:none;
    margin-bottom:6px;
}

.menu a:hover{background:#1e58ad;}

.main{
    flex:1;
    padding:20px;
}

.cards{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:15px;
}

.card{
    background:white;
    padding:20px;
    border-radius:10px;
    text-align:center;
}

.card h2{
    color:#2563eb;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>EMPLOYEE</h2>

    <div class="menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="borrow_assets.php">Borrow Assets</a>
        <a href="my_borrowings.php">My Borrowings</a>
        <a href="history.php">History</a>
        <a href="../LOGIN_PAGES/logout.php">Logout</a>
    </div>
</div>

<div class="main">

<h1>Welcome <?= $_SESSION['username'] ?></h1>

<div class="cards">

    <div class="card">
        <h2><?= $pending ?></h2>
        <p>Pending Requests</p>
    </div>

    <div class="card">
        <h2><?= $approved ?></h2>
        <p>Approved</p>
    </div>

    <div class="card">
        <h2><?= $returned ?></h2>
        <p>Returned</p>
    </div>

</div>

</div>

</body>
</html>