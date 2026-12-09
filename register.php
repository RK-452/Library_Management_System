<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {


include 'db.php';


$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];

$sql = "INSERT INTO users (Username, Email, password, role)
        VALUES ('$name', '$email', '$password', '$role')";

$result = mysqli_query($conn, $sql);

if (!$result) {
echo "Error! : {$result->error}";
} else {
echo "Successfully Registered!";
}
$conn->close();
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Registration</title>
</head>

<body>

<h2>Registration</h2>

<form method="post" action="register.php">
Username: <input type="text" name="name" required><br><br>
Email: <input type="email" name="email" required><br><br>
Password: <input type="password" name="password" required><br><br>
<input type="text" name= "role" value="user" hidden>

<button type= "Submit"> sign up
</button>
</form>
<br>
<a href="index.php">Back to Home</a>
</body>
</html>