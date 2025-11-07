<?php
session_start();
include('settings.php');

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}

$username = $_SESSION['username'];
$new_email = $_POST['email'];

$sql = "UPDATE user SET email='$new_email' WHERE username='$username'";

if ($conn->query($sql) === TRUE) {
  header("Location: profile.php");
} else {
  echo "Error updating record: " . $conn->error;
}
?>
