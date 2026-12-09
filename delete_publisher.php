<?php
session_start();
include "../../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

$id = $_GET['id'];

if (isset($_POST['confirm'])) {

    $stmt = $conn->prepare(
        "DELETE FROM publishers WHERE publisher_id=?"
    );

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: view_publisher.php");
        exit();
    } else {
        echo "Cannot delete this publisher. It may be connected to existing books.";
    }
}
?>

<h2>Delete Publisher</h2>

<p>Are you sure you want to delete this publisher?</p>

<form method="POST">
    <button type="submit" name="confirm">Yes, Delete</button>
</form>

<a href="view_publisher.php">Cancel</a>