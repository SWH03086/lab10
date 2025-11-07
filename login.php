<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
</head>
<body>
  <h2>Login Page</h2>
  <?php include 'header.inc'; ?>
    <form action="process.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
        <br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <br>
        <input type="submit" value="Login">
    </form>
    <?php include 'footer.inc'; ?>

  <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
</body>
</html>



