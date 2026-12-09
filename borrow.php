<?php
session_start();
include "db.php";

if(isset($_SESSION['user_id'])){

    if($_SESSION['role'] == "user"){

        if(isset($_GET['book_id'])){

            $book_id = $_GET['book_id'];
            $user_id = $_SESSION['user_id'];

            $sql = "INSERT INTO transactions(user_id, book_id, issue_date, status)
                    VALUES('$user_id', '$book_id', CURDATE(), 'borrowed')";

            $result = mysqli_query($conn, $sql);

            if($result){

    $sql2 = "UPDATE books SET Quantity = Quantity - 1
             WHERE id='$book_id'";

    $result2 = $conn->query($sql2);

    echo "
    <h2>Your Request has been sent to the librarian!</h2>

    <br>

    <a href='dashboard.php'>
        <button>Go to Dashboard</button>
    </a>

    ";

}
else{
    echo "Error! " . $conn->error;
}

        }
        else{
            echo "Book ID not found!";
        }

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