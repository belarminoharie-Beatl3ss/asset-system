<?php
session_start();
include("../db.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // GET USER
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {

        $user = $result->fetch_assoc();

        // CHECK PASSWORD
        if (password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            // SET SESSION
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // ROLE REDIRECT (FIXED + COMPLETE)
            if ($user['role'] == "Admin") {

                header("Location: ../ADMIN_DASHBOARD/admindashboard.php");
                exit();

            } elseif ($user['role'] == "Asset Manager") {

                header("Location: ../ASSET_MANAGER/dashboard.php");
                exit();

            } elseif ($user['role'] == "Employee") {

                header("Location: ../EMPLOYEE/dashboard.php");
                exit();

            } else {

                $error = "Invalid role assigned to this user";

            }

        } else {
            $error = "Wrong password";
        }

    } else {
        $error = "User not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:url("photo-1497215728101-856f4ea42174.avif") no-repeat center center/cover;
}

.container{text-align:center;}

h1{
    color:white;
    margin-bottom:25px;
    text-shadow:2px 2px 5px black;
}

.box{
    width:500px;
    background:rgba(255,255,255,0.88);
    padding:40px;
    border-radius:20px;
}

input{
    width:100%;
    padding:15px;
    margin:10px 0;
    font-size:18px;
}

button{
    width:100%;
    padding:14px;
    margin-top:10px;
    border:none;
    color:white;
    font-size:18px;
    border-radius:8px;
    cursor:pointer;
    background:#3498db;
}

.error{
    color:red;
    margin-top:10px;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="container">
    <h1>Office Asset Tracking System</h1>

    <div class="box">
        <h2>Login</h2>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>

        <?php if (!empty($error)) : ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

    </div>
</div>

</body>
</html>