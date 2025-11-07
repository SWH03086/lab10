<?php
include('settings.php');

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);
  $email = trim($_POST['email']);

  $check = "SELECT * FROM user WHERE username='$username'";
  $result = $conn->query($check);

  if ($result->num_rows > 0) {
    $message = " Username already exists. Please choose another.";
  } else {
    $sql = "INSERT INTO user (username, password, email) VALUES ('$username', '$password', '$email')";
    if ($conn->query($sql) === TRUE) {
      $message = " Signup successful! You can now <a href='login.php'>login</a>.";
    } else {
      $message = " Error: " . $conn->error;
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Signup</title>
</head>
<body>
  <h2>Signup Page</h2>
  <form method="POST" action="">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <input type="submit" value="Sign Up">
  </form>

  <p><?php echo $message; ?></p>

  <p>Already have an account? <a href="login.php">Login here</a></p>
</body>
</html>
