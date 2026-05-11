<?php
include("../db.php");

$id = $_POST['id'];
$username = $_POST['username'];
$role = $_POST['role'];
$password = $_POST['password'];

// IF password is NOT empty → update it
if(!empty($password)){
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "UPDATE users 
            SET username='$username',
                role='$role',
                password='$hashedPassword'
            WHERE id=$id";
} 
// IF password is empty → do NOT change password
else {
    $sql = "UPDATE users 
            SET username='$username',
                role='$role'
            WHERE id=$id";
}

$conn->query($sql);

header("Location: admin_users.php");
exit();
?>