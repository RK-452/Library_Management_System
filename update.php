<?php
    session_start();
    include "../db.php";

    
if(isset($_SESSION['user_id'])){
    if($_SESSION['role']=="admin"){
        if(isset($_GET['transaction_id'])){
            $transaction_id= $_GET['transaction_id'];
        }
        if(isset($_POST['submit'])){
            $returndate= $_POST['returndate'];
            $status= $_POST['status'];

           $sql = "UPDATE transactions 
                    SET return_date='$returndate', status= '$status'
                    WHERE ID='$transaction_id'";
            $result = $conn->query($sql);
        }

    }

    else{
    header("Location: ../view_transactions.php");
}
}
else{
    header("Location: ../login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>
    <form action= "update.php?transaction_id= <?php echo $transaction_id; ?>" method= "post">
        <input type= "text" name= "returndate" required
        placeholder= "date-format: 2025-03-04">

        <select name= "status">
            <option value="borrowed">borrowed</option>
            <option value="returned">returned</option>
        </select>

        <input type= "submit" name= "submit" value="update">
</form>
</body>
</html>