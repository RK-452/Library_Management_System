<?php
session_start();
include "../../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['Category_Name'];

    $stmt = $conn->prepare(
        "UPDATE categories SET Category_Name=? WHERE category_id=?"
    );

    $stmt->bind_param("si", $name, $id);

    if ($stmt->execute()) {
        header("Location: view_category.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}

$result = $conn->query(
    "SELECT * FROM categories WHERE category_id=$id"
);

$row = $result->fetch_assoc();
?>

<h2>Update Category</h2>

<form method="POST">

    Category Name:
    <input type="text" name="Category_Name"
    value="<?php echo htmlspecialchars($row['category_name']); ?>" required>

    <button type="submit">Update</button>

</form>