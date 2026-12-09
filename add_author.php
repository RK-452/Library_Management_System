<?php
session_start();
include "../../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['Author_Name'];

    $stmt = $conn->prepare(
        "INSERT INTO authors (Author_Name) VALUES (?)"
    );

    $stmt->bind_param("s", $name);

    if ($stmt->execute()) {
        echo "Author added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<h2>Add Author</h2>

<form method="POST">
    Author Name:
    <input type="text" name="Author_Name" required>

    <button type="submit">Add Author</button>
</form>

<a href="view_author.php">View Authors</a>