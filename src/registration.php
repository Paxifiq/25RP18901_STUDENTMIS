<?php
// Registration form (no DB wiring yet) — created on branch add-registration-branch
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - ISHIMWE Pacifique</title>
</head>
<body>
  <h2>Register</h2>
  <form method="post" action="registration.php">
    <label>First name: <input type="text" name="firstname" required></label><br>
    <label>Last name: <input type="text" name="lastname" required></label><br>
    <label>Gender: 
      <select name="gender">
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
      </select>
    </label><br>
    <label>Email: <input type="email" name="email" required></label><br>
    <label>Password: <input type="password" name="password" required></label><br>
    <button type="submit">Register</button>
  </form>
  <p><a href="index.php">Back to Home</a></p>
</body>
</html>
