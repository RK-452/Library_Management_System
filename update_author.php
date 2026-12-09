<?php
session_start();
include "../../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['Author_Name'];

    $stmt = $conn->prepare(
        "UPDATE authors SET Author_Name=? WHERE author_id=?"
    );

    $stmt->bind_param("si", $name, $id);

    if ($stmt->execute()) {
        header("Location: view_author.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}

$result = $conn->query(
    "SELECT * FROM authors WHERE author_id=$id"
);

$row = $result->fetch_assoc();
?>

<h2>Update Author</h2>

<form method="POST">

    Author Name:
    <input type="text" name="Author_Name"
    value="<?php echo htmlspecialchars($row['author_name']); ?>" required>

    <button type="submit">Update</button>

</form>