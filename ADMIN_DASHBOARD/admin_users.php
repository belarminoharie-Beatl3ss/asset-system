<?php
session_start();
include("../db.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

/* CHECK SESSION PROPERLY */
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../LOGIN PAGES/login.php");
    exit();
}

/* FIX CASE ISSUE (VERY IMPORTANT) */
if (strtolower($_SESSION['role']) !== "admin") {
    die("Access denied. Admins only.");
}
$res = $conn->query("SELECT * FROM users");

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Users</title>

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
.main{flex:1;}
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
.content{padding:24px;}

h1{
    font-size:40px;
    margin-bottom:24px;
    color:#1f2d3d;
}

/* FORM */
form{
    background:#fff;
    padding:20px;
    border-radius:12px;
    margin-bottom:20px;
    display:flex;
    gap:10px;
}

input, select{
    padding:10px;
    border:1px solid #ccc;
    border-radius:6px;
    flex:1;
}

button{
    padding:10px 14px;
    border:none;
    border-radius:6px;
    background:#2563eb;
    color:white;
    cursor:pointer;
}

/* TABLE */
table{
    width:100%;
    background:#fff;
    border-collapse:collapse;
    border-radius:12px;
    overflow:hidden;
}

th,td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #e5eaf0;
}

th{
    background:#f8fafc;
}

.delete-btn{
    background:#dc2626;
    padding:6px 10px;
    border:none;
    color:white;
    border-radius:6px;
    cursor:pointer;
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
        <a href="/asset-system/ADMIN_DASHBOARD/assets.php">Assets</a>
        <a href="/asset-system/ADMIN_DASHBOARD/history.php">History</a>
        <a href="/asset-system/LOGIN_PAGES/logout.php">Logout</a>
    </div>
</div>

<!-- MAIN -->
<div class="main">

<div class="topbar">Admin</div>

<div class="content">

<h1>Users</h1>

<!-- ADD USER -->
<form action="/asset-system/ADMIN_DASHBOARD/add_user.php" method="POST">

    <input type="text" name="username" placeholder="Username" required>

    <input type="password" name="password" placeholder="Password" required>

    <select name="role" required>
        <option value="">Select Role</option>
        <option value="Admin">Admin</option>
        <option value="Asset Manager">Asset Manager</option>
    </select>

    <button type="submit" name="add">Add User</button>

</form>

<!-- TABLE -->
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php while($row = $res->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['username'] ?></td>
            <td><?= $row['role'] ?></td>
            <td>
              <a href="edit_user.php?id=<?= $row['id'] ?>">Edit</a>
    
                <a href="/asset-system/ADMIN_DASHBOARD/delete_user.php?id=<?= $row['id'] ?>" 
                onclick="return confirm('Delete user?')">
                Delete
            </a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</div>
</div>

</body>
</html>