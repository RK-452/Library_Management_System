<?php
session_start();
include "../../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

$result = $conn->query("SELECT * FROM categories ORDER BY category_id ASC");
?>

<h2>Category List</h2>

<a href="add_category.php">Add New Category</a>

<table border="1" cellpadding="10">

<tr>
    <th>Category ID</th>
    <th>Category Name</th>
    <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?php echo $row['category_id']; ?></td>
    <td><?php echo $row['category_name']; ?></td>

    <td>
        <a href="update_category.php?id=<?php echo $row['category_id']; ?>">Update</a>

        <a href="delete_category.php?id=<?php echo $row['category_id']; ?>">Delete</a>
    </td>
</tr>

<?php } ?>

</table>