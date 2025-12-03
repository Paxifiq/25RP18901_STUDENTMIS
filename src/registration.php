<?php
require_once __DIR__ . '/config.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $gender = $_POST['gender'] ?? null;
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($firstname === '' || $lastname === '' || $email === '' || $password === '') {
        $errors[] = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email address.';
    } else {
        // check if email exists
        $stmt = $mysqli->prepare('SELECT user_id FROM tbl_users WHERE user_email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Email already registered.';
            $stmt->close();
        } else {
            $stmt->close();
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $mysqli->prepare('INSERT INTO tbl_users (user_firstname, user_lastname, user_gender, user_email, user_password) VALUES (?, ?, ?, ?, ?)');
            $ins->bind_param('sssss', $firstname, $lastname, $gender, $email, $password_hash);
            if ($ins->execute()) {
                $success = true;
            } else {
                $errors[] = 'Registration failed: ' . $mysqli->error;
            }
            $ins->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - ISHIMWE Pacifique</title>
</head>
<body>
  <h2>Register</h2>
  <?php if ($success): ?>
    <p>Registration successful. <a href="login.php">Login here</a>.</p>
  <?php else: ?>
    <?php if (!empty($errors)): ?>
      <ul style="color:red;">
        <?php foreach ($errors as $e): ?>
          <li><?php echo htmlspecialchars($e); ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" action="registration.php">
      <label>First name: <input type="text" name="firstname" required value="<?php echo htmlspecialchars($_POST['firstname'] ?? ''); ?>"></label><br>
      <label>Last name: <input type="text" name="lastname" required value="<?php echo htmlspecialchars($_POST['lastname'] ?? ''); ?>"></label><br>
      <label>Gender: 
        <select name="gender">
          <option value="Male">Male</option>
          <option value="Female">Female</option>
          <option value="Other">Other</option>
        </select>
      </label><br>
      <label>Email: <input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"></label><br>
      <label>Password: <input type="password" name="password" required></label><br>
      <button type="submit">Register</button>
    </form>
  <?php endif; ?>
  <p><a href="index.php">Back to Home</a></p>
</body>
</html>
