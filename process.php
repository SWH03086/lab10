
<?php
session_start();
include('settings.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM user WHERE username='$username' AND password='$password'";
  $result = $conn->query($sql);

  if ($result->num_rows == 1) {
    $_SESSION['username'] = $username;
    header("Location: profile.php");
    exit();
  } else {
    $error = "Invalid username or password!";
  }
}
?>