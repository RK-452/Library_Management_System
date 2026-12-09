<?php
session_start();
include "../../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['Publisher_Name'];

    $stmt = $conn->prepare(
        "UPDATE publishers SET Publisher_Name=? WHERE publisher_id=?"
    );

    $stmt->bind_param("si", $name, $id);

    if ($stmt->execute()) {
        header("Location: view_publisher.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}

$result = $conn->query(
    "SELECT * FROM publishers WHERE publisher_id=$id"
);

$row = $result->fetch_assoc();
?>

<h2>Update Publisher</h2>

<form method="POST">

    Publisher Name:
    <input type="text" name="Publisher_Name"
    value="<?php echo htmlspecialchars($row['publisher_name']); ?>" required>

    <button type="submit">Update</button>

</form>