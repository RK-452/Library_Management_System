<?php
session_start();
include "../../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['Category_Name'];

    $stmt = $conn->prepare(
        "INSERT INTO categories (Category_Name) VALUES (?)"
    );

    $stmt->bind_param("s", $name);

    if ($stmt->execute()) {
        echo "Category added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<h2>Add Category</h2>

<form method="POST">

    Category Name:
    <input type="text" name="Category_Name" required>

    <button type="submit">Add Category</button>

</form>

<a href="view_category.php">View Categories</a>