<?php
include("../db.php");

// check if ID exists
if(isset($_GET['id'])){
    $id = $_GET['id'];

    // delete query
    $sql = "DELETE FROM users WHERE id = $id";

    if($conn->query($sql) === TRUE){
        header("Location: /asset-system/ADMIN_DASHBOARD/admin_users.php");
        exit();
    } else {
        echo "Error deleting user: " . $conn->error;
    }
} else {
    echo "No ID provided.";
}
?>