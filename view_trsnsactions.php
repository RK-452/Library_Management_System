<?php
    session_start();
    include "../db.php";

    
if(isset($_SESSION['user_id'])){
    if($_SESSION['role']=="admin"){
        
if(isset($_GET['search_user_id']) && $_GET['search_user_id'] != ""){

    $user_id = (int)$_GET['search_user_id'];

    $stmt = $conn->prepare("SELECT * FROM transactions WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

}
else{
    $sql = "SELECT * FROM transactions";
    $result = $conn->query($sql);
}

    }

    else{
    header("Location: ../dashboard.php");
}
}
else{
    header("Location: ../login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>View Books</title>

<style>
.action-btn {
    background-color: green;
    color: white;
    padding: 8px 12px;
    text-decoration: none;
    border-radius: 5px;
}

.delete-btn {
    background-color: red;
}
</style>

</head>
<body>
    <h2>Book List</h2>

    <br><br>
    <form method="GET" action="">
    <input type="number" name="search_user_id" placeholder="Search by User ID">
    <button type="submit">Search</button>
</form>

<br>

<table border="1" cellpadding="10">
<tr>
<th>User ID</th>
<th>Book ID</th>
<th>Issue Date</th>
<th>Return Date</th>
<th>Status</th>
<th>Action</th>
</tr>
<?php

if ($result->num_rows > 0) {
while($row = $result->fetch_assoc()) {
echo "<tr>
<td>".$row['user_id']."</td>
<td>".$row['book_id']."</td>
<td>".$row['issue_date']."</td>
<td>".$row['return_date']."</td>
<td>".$row['status']."</td>

<td>
    <a class='action-btn' href='update.php?transaction_id=".$row['ID']."'>Update</a>

    <a class='action-btn delete-btn' href='delete.php?transaction_id=".$row['ID']."'>Delete</a>
</td>

</tr>";
}
} else {
echo "<tr><td colspan='4'>No Books Found</td></tr>";
}
$conn->close();
?>
</table>
<br>
<a href="../index.php">Back to Home</a>
</body>
</html>

