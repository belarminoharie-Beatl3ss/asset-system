<?php
session_start();
include("../db.php");

/* AUTH CHECK */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../LOGIN_PAGES/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* GET USER REQUESTS */
$res = $conn->prepare("
    SELECT ar.*, a.asset_name, a.asset_type
    FROM asset_requests ar
    JOIN assets a ON ar.asset_id = a.id
    WHERE ar.user_id = ?
    ORDER BY ar.id DESC
");

$res->bind_param("i", $user_id);
$res->execute();
$result = $res->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>My Borrowings</title>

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

.card{
    background:white;
    padding:15px;
    margin-bottom:12px;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
}

.status{
    font-weight:bold;
}

.pending{color:orange;}
.approved{color:green;}
.rejected{color:red;}
.returned{color:blue;}
</style>
</head>

<body>

<div class="sidebar">
    <h2>EMPLOYEE</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="borrow_assets.php">Borrow Assets</a>
    <a href="my_borrowings.php">My Borrowings</a>
    <a href="history.php">History</a>
    <a href="../LOGIN_PAGES/logout.php">Logout</a>
</div>

<div class="main">

<h2>My Borrowings</h2>

<?php while($row = $result->fetch_assoc()) { ?>

<div class="card">

    <h3><?= $row['asset_name'] ?></h3>
    <p><?= $row['asset_type'] ?></p>
    <p>Quantity: <?= $row['quantity'] ?></p>

    <p class="status">
        Status:

        <?php if($row['status']=="Pending"){ ?>
            <span class="pending">Pending</span>

        <?php } elseif($row['status']=="Approved"){ ?>
            <span class="approved">Approved</span>

        <?php } elseif($row['status']=="Rejected"){ ?>
            <span class="rejected">Rejected</span>

        <?php } elseif($row['status']=="Returned"){ ?>
            <span class="returned">Returned</span>

        <?php } else { ?>
            <?= $row['status'] ?>
        <?php } ?>

    </p>

    <p>Requested: <?= $row['request_date'] ?></p>

    <?php if($row['returned'] == 1){ ?>
        <p><b>Returned on:</b> <?= $row['return_date'] ?></p>
    <?php } ?>

</div>

<?php } ?>

</div>

</body>
</html>