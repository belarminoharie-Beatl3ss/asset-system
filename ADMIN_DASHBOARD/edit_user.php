<?php
include("../db.php");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM users WHERE id=$id");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit User</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{
    background:#eef2f7;
}

/* CENTER CARD */
.container{
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* FORM CARD */
.card{
    width:400px;
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

h2{
    margin-bottom:15px;
    color:#1f2d3d;
}

/* INPUTS */
input, select{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:6px;
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    background:#2563eb;
    border:none;
    color:white;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#1e4fd6;
}

/* BACK LINK */
a{
    display:block;
    margin-top:10px;
    text-align:center;
    text-decoration:none;
    color:#555;
}

a:hover{
    color:#000;
}
</style>

</head>

<body>

<div class="container">
    <div class="card">

        <h2>Edit User</h2>

        <form action="update_user.php" method="POST">

            <input type="hidden" name="id" value="<?= $user['id'] ?>">

            <input type="text" name="username" value="<?= $user['username'] ?>" required>

            <input type="password" name="password" placeholder="New Password (leave blank if no change)">

            <select name="role" required>
                <option value="Admin" <?= $user['role']=="Admin"?"selected":"" ?>>Admin</option>
                <option value="Asset Manager" <?= $user['role']=="Asset Manager"?"selected":"" ?>>Asset Manager</option>
            </select>

            <button type="submit">Update User</button>

        </form>

        <a href="admin_users.php">← Back to Users</a>

    </div>
</div>

</body>
</html>