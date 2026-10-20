<?php
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$errors = [];

if (isset($_POST['submit'])) {
    require_once __DIR__ . '/includes/library.php';
    $pdo = connectdb();

    $query = "SELECT userID, username, pwd
              FROM cois3430_lab_users
              WHERE username = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$username]);
    $row = $stmt->fetch();

    if (!$row) {
        // Set the error key expected by the form.
    } elseif (!password_verify($password, $row['pwd'])) {
        // Set the error key expected by the form.
    } else {
        session_start();
        session_regenerate_id(true);

        $_SESSION['username'] = $row['username'];
        $_SESSION['userID'] = $row['userID'];

        header('Location: address.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="./styles/main.css">
</head>

<body>
  <header>
    <h1>My Address Book</h1>
  </header>
  <main>
    <nav>
      <h2>Menu</h2>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="contact.php">Add Contact</a></li>
        <li><a href="address.php">View Address Book</a></li>
      </ul>
    </nav>

    <div id="center-container">
      <h2>Login</h2>
      <form id="login" method="post" action="" />
      <div class="form-item col">
        <label for="username">Username:</label>
        <!--notice the echo of username to allow for a sticky form on error-->
        <input type="text" id="username" name="username" size="25" value="<?= $user ?>" />
        <span class="error <?= !isset($errors['username']) ? 'hidden' : '' ?>">Your username was invalid</span>
      </div>
      <div class="form-item col">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" size="25" />
        <span class="error <?= !isset($errors['password']) ? 'hidden' : '' ?>">Your passwords was invalid</span>
      </div>

      <div class="form-item row">
        <label for="remember">Remember:</label>
        <input type="checkbox" name="remember" value="remember" />
      </div>

      <button id="submit" name="submit" class="centered">Login</button>

      </form>
      <a href="create-account.php">Create a New Account</a>

    </div>

    <div id="right-side-container"></div>
  </main>

  <footer>&copy; COIS 3430, Inc. 2024 &mdash; Built by {{ name }}</footer>


</body>

</html>