<?php
session_start();
include "../../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

$result = $conn->query("SELECT * FROM publishers ORDER BY publisher_id ASC");
?>

<h2>Publisher List</h2>

<a href="add_publisher.php">Add New Publisher</a>

<table border="1" cellpadding="10">

<tr>
    <th>Publisher ID</th>
    <th>Publisher Name</th>
    <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?php echo $row['publisher_id']; ?></td>
    <td><?php echo $row['publisher_name']; ?></td>

    <td>
        <a href="update_publisher.php?id=<?php echo $row['publisher_id']; ?>">Update</a>

        <a href="delete_publisher.php?id=<?php echo $row['publisher_id']; ?>">Delete</a>
    </td>
</tr>

<?php } ?>

</table>