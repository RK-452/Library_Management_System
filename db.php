<?php

// db_connect.php
$host = "localhost";
$user = "root";
$password = ""; // no password
$dbname = "library_management";
// Create connection
$conn = new mysqli($host, $user, $password, $dbname);
// Check connection
if (!$conn) {
    echo "Oops! : {$conn->connect_error}";
}

?>
