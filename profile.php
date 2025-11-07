<?php
session_start();
include('settings.php');

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}

$username = $_SESSION['username'];
$sql = "SELECT * FROM user WHERE username='$username'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Profile Page</title>
</head>
<body>
  <h2>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h2>

  <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>

  <h3>Edit Profile</h3>
  <form action="update.php" method="POST">
    <label>New Email:</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
    <br><br>
    <input type="submit" value="Update Email">
  </form>

  <p><a href="logout.php">Logout</a></p>
</body>
</html>
