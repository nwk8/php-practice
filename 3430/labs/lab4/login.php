
<?php
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$errors = [];

if (isset($_POST['submit'])) {
    require_once './includes/library.php';
    $pdo = connectdb();

    $stmt = $pdo->prepare(
        "SELECT userID, username, pwd
         FROM cois3430_lab_users
         WHERE username = ?"
    );
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $errors['username'] = 'Username not found';
    } elseif (password_verify($password, $user['pwd'])) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['userID'] = $user['userID'];

        header('Location: address.php');
        exit;
    } else {
        $errors['password'] = 'Incorrect password';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <header>
        <h1>My Address Book</h1>
    </header>

    <main>
        <nav>
            <h2>Menu</h2>
            <ul>
                <li><a href="login.php">Home</a></li>
                <li><a href="contact.php">Add Contact</a></li>
                <li><a href="address.php">View Address Book</a></li>
            </ul>
        </nav>

        <section>
            <h2>Login</h2>

            <form id="login" method="post" action="">
                <div class="form-item">
                    <label for="username">Username:</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="<?= htmlspecialchars($username) ?>"
                        required
                    >
                    <?php if (isset($errors['username'])): ?>
                        <span class="error">Your username was invalid.</span>
                    <?php endif; ?>
                </div>

                <div class="form-item">
                    <label for="password">Password:</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                    >
                    <?php if (isset($errors['password'])): ?>
                        <span class="error">Your password was invalid.</span>
                    <?php endif; ?>
                </div>

                <button id="submit" name="submit" type="submit">
                    Login
                </button>
            </form>

            <p><a href="create-account.php">Create a New Account</a></p>
        </section>
    </main>

    <footer>
        &copy; COIS 3430, Inc. 2024 &mdash; Built by Neema Kanyi
    </footer>
</body>
</html>
