<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "infosec_lab";

// object oriented mysqli connection
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// ensure utf8
$conn->set_charset("utf8mb4");
?>
