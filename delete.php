<?php
session_start();
include "../db.php";

if(isset($_SESSION['user_id'])){

    if($_SESSION['role']=="admin"){

        if(isset($_GET['transaction_id'])){

            $transaction_id = $_GET['transaction_id'];

            $sql = "DELETE FROM transactions WHERE ID='$transaction_id'";
            $result = $conn->query($sql);

            if($result){
                header("Location: view_trsnsactions.php");
                exit();
            }
            else{
                echo "Error: " . $conn->error;
            }

        }
        else{
            echo "Transaction ID not received!";
        }

    }
    else{
        header("Location: ../dashboard.php");
        exit();
    }

}
else{
    header("Location: ../login.php");
    exit();
}
?>