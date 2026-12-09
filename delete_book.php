<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin"){
    header("Location: ../login.php");
    exit();
}

if(!isset($_GET['id'])){
    die("Book ID not found!");
}

$id = (int)$_GET['id'];

if(isset($_POST['confirm_delete'])){

    $stmt = $conn->prepare("DELETE FROM books WHERE ID = ?");
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
        header("Location: ad_dashboard.php");
        exit();
    }
    else{
        echo "Error: " . $stmt->error;
    }
}

$stmt = $conn->prepare("SELECT * FROM books WHERE ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

if(!$row){
    die("Book not found!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Book</title>
</head>
<body>

<h2>Delete Book</h2>

<p>Are you sure you want to delete this book?</p>

<p>
    <b>Title:</b>
    <?php echo htmlspecialchars($row['Title']); ?>
</p>

<p>
    <b>Author:</b>
    <?php echo htmlspecialchars($row['Author']); ?>
</p>

<form method="POST">

    <button type="submit" name="confirm_delete">
        Confirm Delete
    </button>

    <a href="ad_dashboard.php">Cancel</a>

</form>

</body>
</html>