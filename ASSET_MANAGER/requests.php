<?php
session_start();
include("../db.php");

/* AUTH CHECK */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "Asset Manager") {
    header("Location: ../LOGIN_PAGES/login.php");
    exit();
}

/* APPROVE REQUEST */
if (isset($_GET['approve'])) {

    $id = $_GET['approve'];

    // get request
    $req = $conn->query("SELECT * FROM asset_requests WHERE id=$id")->fetch_assoc();

    $asset_id = $req['asset_id'];

    // update request
    $conn->query("UPDATE asset_requests SET status='Approved' WHERE id=$id");

    // update asset borrowed count
    $conn->query("
        UPDATE assets 
        SET borrowed = borrowed + {$req['quantity']}
        WHERE id=$asset_id
    ");

    header("Location: requests.php");
    exit();
}

/* REJECT REQUEST */
if (isset($_GET['reject'])) {

    $id = $_GET['reject'];

    $conn->query("UPDATE asset_requests SET status='Rejected' WHERE id=$id");

    header("Location: requests.php");
    exit();
}

/* RETURN APPROVAL */
if (isset($_GET['return'])) {

    $id = $_GET['return'];

    $req = $conn->query("SELECT * FROM asset_requests WHERE id=$id")->fetch_assoc();

    $asset_id = $req['asset_id'];

    $conn->query("
        UPDATE asset_requests 
        SET returned=1, return_date=NOW(), status='Returned'
        WHERE id=$id
    ");

    $conn->query("
        UPDATE assets 
        SET borrowed = borrowed - {$req['quantity']}
        WHERE id=$asset_id
    ");

    header("Location: requests.php");
    exit();
}

/* GET REQUESTS */
$res = $conn->query("
    SELECT ar.*, u.username, a.asset_name
    FROM asset_requests ar
    JOIN users u ON ar.user_id = u.id
    JOIN assets a ON ar.asset_id = a.id
    ORDER BY ar.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Borrow Requests</title>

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

table{
    width:100%;
    background:white;
    border-collapse:collapse;
    border-radius:10px;
    overflow:hidden;
}

th,td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #eee;
}

th{
    background:#f8fafc;
}

.btn{
    padding:6px 10px;
    border-radius:6px;
    color:white;
    text-decoration:none;
    font-size:13px;
}

.approve{background:#16a34a;}
.reject{background:#dc2626;}
.return{background:#2563eb;}

.pending{color:orange;font-weight:bold;}
.approved{color:green;font-weight:bold;}
.rejected{color:red;font-weight:bold;}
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

<h2>Borrow Requests</h2>

<table>

<tr>
    <th>ID</th>
    <th>User</th>
    <th>Asset</th>
    <th>Qty</th>
    <th>Status</th>
    <th>Date</th>
    <th>Actions</th>
</tr>

<?php while($row = $res->fetch_assoc()) { ?>

<tr>

    <td><?= $row['id'] ?></td>
    <td><?= $row['username'] ?></td>
    <td><?= $row['asset_name'] ?></td>
    <td><?= $row['quantity'] ?></td>

    <td>
        <?php if($row['status']=="Pending"){ ?>
            <span class="pending">Pending</span>
        <?php } elseif($row['status']=="Approved"){ ?>
            <span class="approved">Approved</span>
        <?php } elseif($row['status']=="Rejected"){ ?>
            <span class="rejected">Rejected</span>
        <?php } else { ?>
            <?= $row['status'] ?>
        <?php } ?>
    </td>

    <td><?= $row['request_date'] ?></td>

    <td>

        <?php if($row['status']=="Pending"){ ?>

            <a class="btn approve" href="?approve=<?= $row['id'] ?>">Approve</a>
            <a class="btn reject" href="?reject=<?= $row['id'] ?>">Reject</a>

        <?php } elseif($row['status']=="Approved" && $row['returned']==0){ ?>

            <a class="btn return" href="?return=<?= $row['id'] ?>">Mark Returned</a>

        <?php } else { ?>

            Done

        <?php } ?>

    </td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>