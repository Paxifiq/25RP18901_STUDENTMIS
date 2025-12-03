<?php
// Simple login form (no auth wiring yet)
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - ISHIMWE Pacifique</title>
</head>
<body>
  <h2>Login</h2>
  <form method="post" action="login.php">
    <label>Email: <input type="email" name="email" required></label><br>
    <label>Password: <input type="password" name="password" required></label><br>
    <button type="submit">Login</button>
  </form>
  <p><a href="index.php">Back to Home</a></p>
</body>
</html>
