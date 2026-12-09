<?php
session_start();

if(isset($_SESSION['user_id'])){
    if($_SESSION['role']=="admin"){

    include "../db.php";
if(isset($_GET['search_user_id']) && $_GET['search_user_id'] != ""){

    $user_id = (int)$_GET['search_user_id'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE ID = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

}
else{
    $sql = "SELECT * FROM users";
    $result = $conn->query($sql);
}

    }

    else{
    header("Location: ../ad_dashboard.php");
}
}
else{
    header("Location: ../login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
</head>
<body>

<h2>User List</h2>

<form method="GET" action="">
    <input type="number" name="search_user_id" placeholder="Search by User ID">
    <button type="submit">Search</button>
</form>

<br>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Action</th>
</tr>

<?php

if ($result && $result->num_rows > 0) {

    while($row = $result->fetch_assoc()) {

        echo "<tr>
            <td>".$row['ID']."</td>
            <td>".$row['Username']."</td>
            <td>".$row['Email']."</td>
            <td>".$row['role']."</td>
            <td><a href='deleteuser.php?user_id=".$row['ID']."'>Delete</a></td>
        </tr>";

    }

} else {

    echo "<tr><td colspan='5'>No Users Found</td></tr>";

}

$conn->close();

?>

</table>

<br>

<a href="../index.php">Back to Home</a>

</body>
</html>