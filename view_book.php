<?php
session_start();

if(isset($_SESSION['user_id'])){
    if($_SESSION['role']=="admin"){

    include "../db.php";
$sql = "SELECT * FROM books";
$result = $conn->query($sql);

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
</head>
<body>
    <h2>Book List</h2>
<table border="1" cellpadding="10">
<tr>
<th>Title</th>
<th>Author</th>
<th>ISBN</th>
<th>Quantity</th>
</tr>
<?php

if ($result->num_rows > 0) {
while($row = $result->fetch_assoc()) {
echo "<tr>
<td>".$row['Title']."</td>
<td>".$row['Author']."</td>
<td>".$row['isbn']."</td>
<td>".$row['Quantity']."</td>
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