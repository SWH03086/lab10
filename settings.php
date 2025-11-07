<?php
$host = "localhost";
$username = "root"; // default for XAMPP
$password = "";
$dbname = "profile_lab";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
