<?php
session_start();
include "db.php";

if(isset($_SESSION['user_id'])){

    $user_id = $_SESSION['user_id'];

    if($_SESSION['role']=="user"){

       $sql = "SELECT * FROM transactions WHERE user_id='$user_id'";
        $result = $conn->query($sql);

    }
    else{
        header("Location: login.php");
        exit();
    }

}
else{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Request Check</title>
</head>

<body>

<h2>Book List</h2>

<table border="1" cellpadding="10">

<tr>
    <th>User ID</th>
    <th>Book ID</th>
    <th>Issue Date</th>
    <th>Return Date</th>
    <th>Status</th>
</tr>

<?php

if($result){

    if($result->num_rows > 0){

        while($row = $result->fetch_assoc()){

            echo "<tr>
                <td>".$row['user_id']."</td>
                <td>".$row['book_id']."</td>
                <td>".$row['issue_date']."</td>
                <td>".$row['return_date']."</td>
                <td>".$row['status']."</td>
            </tr>";

        }

    }
    else{
        echo "<tr><td colspan='5'>No Books Found</td></tr>";
    }

}
else{
    echo "Query Error: " . $conn->error;
}

$conn->close();

?>

</table>

<br>

<a href="logout.php">Logout</a>

</body>
</html>