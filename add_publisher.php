<?php
session_start();
include "../../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['Publisher_Name'];

    $stmt = $conn->prepare(
        "INSERT INTO publishers (Publisher_Name) VALUES (?)"
    );

    $stmt->bind_param("s", $name);

    if ($stmt->execute()) {
        echo "Publisher added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<h2>Add Publisher</h2>

<form method="POST">

    Publisher Name:
    <input type="text" name="Publisher_Name" required>

    <button type="submit">Add Publisher</button>

</form>

<a href="view_publisher.php">View Publishers</a>