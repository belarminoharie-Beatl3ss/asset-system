<?php
session_start();
include("../db.php");
include("../functions.php");

/* AUTH CHECK */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../LOGIN_PAGES/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* SEND BORROW REQUEST */
if (isset($_POST['borrow'])) {

    $asset_id = $_POST['asset_id'];
    $qty = 1;

    // CHECK IF ALREADY HAS PENDING REQUEST
    $check = $conn->prepare("
        SELECT id FROM asset_requests
        WHERE user_id=? 
        AND asset_id=? 
        AND status='Pending'
        AND returned=0
    ");

    $check->bind_param("ii", $user_id, $asset_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<script>
            alert('You already have a pending request for this asset!');
            window.location='borrow_assets.php';
        </script>";
        exit();
    }

    // INSERT REQUEST
    $stmt = $conn->prepare("
        INSERT INTO asset_requests (user_id, asset_id, quantity, status)
        VALUES (?, ?, ?, 'Pending')
    ");

    $stmt->bind_param("iii", $user_id, $asset_id, $qty);
    $stmt->execute();

    logAction($conn, $user_id, "Requested Asset", "Asset ID: $asset_id");

    header("Location: borrow_assets.php");
    exit();
}

/* GET ASSETS */
$res = $conn->query("SELECT * FROM assets");
?>

<!DOCTYPE html>
<html>
<head>
<title>Borrow Assets</title>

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
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
}

button{
    padding:8px 12px;
    border:none;
    border-radius:6px;
    background:#2563eb;
    color:white;
    cursor:pointer;
}

button:disabled{
    background:gray;
    cursor:not-allowed;
}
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

<h2>Borrow Assets</h2>

<?php while($row = $res->fetch_assoc()) { ?>

<?php
$asset_id = $row['id'];

// CHECK IF USER ALREADY REQUESTED
$check = $conn->prepare("
    SELECT id FROM asset_requests
    WHERE user_id=? AND asset_id=?
    AND status='Pending'
    AND returned=0
");

$check->bind_param("ii", $user_id, $asset_id);
$check->execute();
$check_result = $check->get_result();

$isPending = ($check_result->num_rows > 0);
?>

<div class="card">

    <div>
        <h3><?= $row['asset_name'] ?></h3>
        <p><?= $row['asset_type'] ?></p>
        <p>Status: <?= $row['status'] ?></p>
    </div>

    <form method="POST">

        <input type="hidden" name="asset_id" value="<?= $row['id'] ?>">

        <?php if ($isPending): ?>

            <button type="button" disabled>
                Pending Approval
            </button>

        <?php else: ?>

            <button type="submit" name="borrow">
                Request Borrow
            </button>

        <?php endif; ?>

    </form>

</div>

<?php } ?>

</div>

</body>
</html>