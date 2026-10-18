<?php
// Get data from POST
$user = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password1 = $_POST['password'] ?? '';
$password2 = $_POST['password2'] ?? '';
$errors = [];
// When the form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Make sure username isn't empty
    if ($user === '') {
        $errors['username'] = true;
    }
    // Verify email is valid
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = true;
    }
    // Check password length
    if (strlen($password1) <= 10) {
        $errors['p_strength'] = true;
    }
    // Check that passwords match
    if ($password1 !== $password2) {
        $errors['p_match'] = true;
    }
    // Create account if there are no validation errors
    if (empty($errors)) {
        require_once './includes/library.php';
        $pdo = connectdb();
        // Check whether username already exists
        $check = $pdo->prepare(
            "SELECT userID FROM cois3430_lab_users WHERE username = ?"
        );
        $check->execute([$user]);
        if ($check->fetch()) {
            $errors['username_taken'] = true;
        } else {
            // Hash password securely
            $hashedPassword = password_hash(
                $password1,
                PASSWORD_DEFAULT
            );
            // Insert new account
            $insert = $pdo->prepare(
                "INSERT INTO cois3430_lab_users (username, email, pwd)
                 VALUES (?, ?, ?)"
            );
            $insert->execute([
                $user,
                $email,
                $hashedPassword
            ]);
            header('Location: login.php');
            exit;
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
            <h2>Create Account</h2>
            <form id="create-account" method="post" action="">
                <div class="form-item">
                    <label for="username">Username:</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="<?= htmlspecialchars($user, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                    <?php if (isset($errors['username'])): ?>
                        <span class="error">Your username cannot be empty.</span>
                    <?php endif; ?>
                    <?php if (isset($errors['username_taken'])): ?>
                        <span class="error">That username is already taken.</span>
                    <?php endif; ?>
                </div>
                <div class="form-item">
                    <label for="email">Email:</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                    <?php if (isset($errors['email'])): ?>
                        <span class="error">Your email is invalid.</span>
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
                    <?php if (isset($errors['p_strength'])): ?>
                        <span class="error">Your password must be longer than 10 characters.</span>
                    <?php endif; ?>
                </div>
                <div class="form-item">
                    <label for="password2">Verify Password:</label>
                    <input
                        type="password"
                        id="password2"
                        name="password2"
                        required
                    >
                    <?php if (isset($errors['p_match'])): ?>
                        <span class="error">Your passwords do not match.</span>
                    <?php endif; ?>
                </div>
                <button id="submit" type="submit" name="submit">
                    Create Account
                </button>
            </form>
        </section>
    </main>
    <footer>
        &copy; COIS 3430, Inc. 2024 &mdash; Built by Neema Kanyi
    </footer>
</body>
</html>