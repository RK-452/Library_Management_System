<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Prepared Statement
    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE Email = ?"
    );

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        // Check Password
        if ($row['password'] == $password) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $row['ID'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] == "admin") {

                header("Location: admin/ad_dashboard.php");
                exit();

            } else {

                header("Location: dashboard.php");
                exit();

            }

        } else {

            $error = "Invalid Username or Password!";

        }

    } else {

        $error = "Invalid Username or Password!";

    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
</head>

<body>

<h2>Library - Login</h2>

<form method="POST">

    Email:<br>
    <input type="email" name="email" required>
    <br><br>

    Password:<br>
    <input type="password" name="password" required>
    <br><br>

    <input type="submit" name="login" value="Login">

</form>

<?php
if (isset($error)) {
    echo "<p style='color:red;'>" .
         htmlspecialchars($error) .
         "</p>";
}
?>

</body>
</html>