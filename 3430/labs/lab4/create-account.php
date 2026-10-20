
<?php
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirmPassword'] ?? '';

$errors = [];

if (isset($_POST['submit'])) {
    // Validate username.
    if ($username === '') {
        $errors['username'] = 'Please enter a username.';
    }

    // Validate email.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Check whether passwords match.
    if ($password !== $confirmPassword) {
        $errors['passwordMatch'] = 'The passwords do not match.';
    }

    // Password must be longer than 10 characters.
    if (strlen($password) <= 10) {
        $errors['passwordLength'] = 'Your password must be longer than 10 characters.';
    }

    if (empty($errors)) {
        require_once __DIR__ . '/includes/library.php';
        $pdo = connectdb();

        // Prevent duplicate usernames.
        $query = "SELECT userID
                  FROM cois3430_lab_users
                  WHERE username = ?";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $errors['username'] = 'That username is already taken.';
        } else {
            // Hash the password before saving it.
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO cois3430_lab_users
                      (username, email, pwd)
                      VALUES (?, ?, ?)";

            $stmt = $pdo->prepare($query);
            $stmt->execute([$username, $email, $passwordHash]);

            header('Location: login.php');
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>

<header>
    <h1>Create Account</h1>
</header>

<main>
    <form method="post" action="create-account.php">
        <div>
            <label for="username">Username:</label>
            <input
                type="text"
                name="username"
                id="username"
                value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <?php if (isset($errors['username'])): ?>
                <p><?= htmlspecialchars($errors['username'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="email">Email:</label>
            <input
                type="email"
                name="email"
                id="email"
                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <?php if (isset($errors['email'])): ?>
                <p><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="password">Password:</label>
            <input
                type="password"
                name="password"
                id="password"
                required
            >
            <?php if (isset($errors['passwordMatch'])): ?>
                <p><?= htmlspecialchars($errors['passwordMatch'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if (isset($errors['passwordLength'])): ?>
                <p><?= htmlspecialchars($errors['passwordLength'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="confirmPassword">Confirm password:</label>
            <input
                type="password"
                name="confirmPassword"
                id="confirmPassword"
                required
            >
        </div>

        <button type="submit" name="submit">Create Account</button>
    </form>

    <p><a href="login.php">Return to login</a></p>
</main>

</body>
</html>
