<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin"){
    header("Location: ../login.php");
    exit();
}
if(isset($_GET['user_id'])){

    $user_id = (int)$_GET['user_id'];

    $stmt = $conn->prepare("DELETE FROM users WHERE ID = ?");
    $stmt->bind_param("i", $user_id);

    if($stmt->execute()){

        if($stmt->affected_rows > 0){

            header("Location: manage_users.php");
            exit();

        }
        else{
            echo "User not found!";
        }

    }
    else{
        echo "Error: " . $stmt->error;
    }

    $stmt->close();

}
else{
    echo "User ID not received!";
}

$conn->close();
?>