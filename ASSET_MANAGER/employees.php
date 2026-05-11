<?php
session_start();
include("../db.php");

/* AUTH CHECK */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "Asset Manager") {
    header("Location: ../LOGIN_PAGES/login.php");
    exit();
}

/* ADD EMPLOYEE */
if (isset($_POST['add_user'])) {

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "Employee";

    $stmt = $conn->prepare("
        INSERT INTO users (username, password, role)
        VALUES (?, ?, ?)
    ");

    $stmt->bind_param("sss", $username, $password, $role);
    $stmt->execute();

    header("Location: employees.php");
    exit();
}

/* DELETE USER */
if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    $conn->query("DELETE FROM users WHERE id=$id AND role='Employee'");

    header("Location: employees.php");
    exit();
}

/* GET USERS */
$res = $conn->query("
    SELECT * FROM users 
    WHERE role='Employee'
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Employees</title>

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

.form-box{
    background:white;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
    display:flex;
    gap:10px;
}

input{
    padding:10px;
    flex:1;
}

button{
    padding:10px 14px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:6px;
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
}

.delete{
    background:#dc2626;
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

<h2>Create Employee</h2>

<form method="POST" class="form-box">

    <input type="text" name="username" placeholder="Username" required>

    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="add_user">Add Employee</button>

</form>

<h2>Employee List</h2>

<table>

<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Action</th>
</tr>

<?php while($row = $res->fetch_assoc()) { ?>

<tr>

    <td><?= $row['id'] ?></td>
    <td><?= $row['username'] ?></td>

    <td>
        <a class="btn delete"
           href="?delete=<?= $row['id'] ?>"
           onclick="return confirm('Delete employee?')">
           Delete
        </a>
    </td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>