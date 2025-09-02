<?php
$servername = "localhost"; // Change if using a different host
$username = "root"; // Change if using a different MySQL username
$password = ""; // Change if a password is set
$dbname = "healthcare1";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
