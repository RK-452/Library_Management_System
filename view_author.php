<?php
session_start();
include "../../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

$result = $conn->query("SELECT * FROM authors ORDER BY author_id ASC");
?>

<h2>Author List</h2>

<a href="add_author.php">Add New Author</a>

<table border="1" cellpadding="10">
<tr>
    <th>Author ID</th>
    <th>Author Name</th>
    <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?php echo $row['author_id']; ?></td>
    <td><?php echo $row['author_name']; ?></td>

    <td>
        <a href="update_author.php?id=<?php echo $row['author_id']; ?>">Update</a>

        <a href="delete_author.php?id=<?php echo $row['author_id']; ?>">Delete</a>
    </td>
</tr>

<?php } ?>

</table>