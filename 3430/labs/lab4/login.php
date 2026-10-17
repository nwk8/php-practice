
<?php
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$errors = [];

// TODO 3: Check whether the submit button exists in the $_POST array.
  if (isset($_POST['submit'])) {
  }

require_once 'includes/library.php';
$pdo = connectdb();

    // TODO 6: Create a parametrized SQL query to select the user
    // from cois3430_lab_users using the submitted username.
    // Select the userID, username, and pwd columns.
$stmt = $pdo->prepare("SELECT userID, username, pwd
                       FROM cois3430_lab_users
                       WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();
    // TODO 7: Prepare the SQL statement, execute it with the username,
    // and fetch the matching user record.

    // TODO 8: If fetch() returns false, add an error to $errors
    // indicating that the username was not found.
    // Check the HTML below to find the correct error array key.

    // TODO 9: If the user exists, use password_verify() to compare
    // the submitted password with the stored password hash.

        // TODO 10: If the password is correct:
        // - Start the session.
        // - Store the username in $_SESSION['username'].
        // - Store the user ID in $_SESSION['userID'].
        // - Redirect to address.php using header().
        // - Call exit after the redirect.

        // TODO 11: If the password is incorrect, add an error to
        // $errors using the key expected by the HTML form.


// TODO 12: On address.php, temporarily add var_dump($_SESSION)
// to confirm the session values after a successful login.
// Remove the var_dump after testing.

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