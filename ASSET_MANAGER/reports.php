<?php
session_start();
include("../db.php");

/* AUTH CHECK */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "Asset Manager") {
    header("Location: ../LOGIN_PAGES/login.php");
    exit();
}

/* SELECT YEAR (default current year) */
$year = isset($_GET['year']) ? $_GET['year'] : date("Y");

/* TOTAL REQUESTS THIS YEAR */
$stmt = $conn->prepare("
    SELECT COUNT(*) as total
    FROM asset_requests
    WHERE YEAR(request_date) = ?
");
$stmt->bind_param("i", $year);
$stmt->execute();
$totalRequests = $stmt->get_result()->fetch_assoc()['total'];

/* APPROVED */
$stmt = $conn->prepare("
    SELECT COUNT(*) as total
    FROM asset_requests
    WHERE status='Approved'
    AND YEAR(request_date) = ?
");
$stmt->bind_param("i", $year);
$stmt->execute();
$approved = $stmt->get_result()->fetch_assoc()['total'];

/* REJECTED */
$stmt = $conn->prepare("
    SELECT COUNT(*) as total
    FROM asset_requests
    WHERE status='Rejected'
    AND YEAR(request_date) = ?
");
$stmt->bind_param("i", $year);
$stmt->execute();
$rejected = $stmt->get_result()->fetch_assoc()['total'];

/* MOST BORROWED ASSET */
$top = $conn->query("
    SELECT a.asset_name, COUNT(*) as total
    FROM asset_requests ar
    JOIN assets a ON ar.asset_id = a.id
    WHERE YEAR(ar.request_date) = $year
    GROUP BY ar.asset_id
    ORDER BY total DESC
    LIMIT 1
");
$topAsset = $top->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Yearly Reports</title>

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

.main{
    flex:1;
    padding:20px;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
}

.card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
}

.card h2{
    font-size:28px;
    color:#2563eb;
}

input{
    padding:10px;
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

<h2>Yearly Report</h2>

<form method="GET">
    <input type="number" name="year" value="<?= $year ?>">
    <button type="submit">Filter</button>
</form>

<div class="cards">

    <div class="card">
        <h2><?= $totalRequests ?></h2>
        <p>Total Requests</p>
    </div>

    <div class="card">
        <h2><?= $approved ?></h2>
        <p>Approved</p>
    </div>

    <div class="card">
        <h2><?= $rejected ?></h2>
        <p>Rejected</p>
    </div>

    <div class="card">
        <h2>
            <?= $topAsset['asset_name'] ?? 'None' ?>
        </h2>
        <p>Most Borrowed Asset</p>
    </div>

</div>

</div>

</body>
</html>