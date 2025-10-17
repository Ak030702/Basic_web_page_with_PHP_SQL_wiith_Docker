<?php
$servername = "mysql_db"; // Name of the MySQL container
$username = "root";
$password = "rootpassword";
$dbname = "testdb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
