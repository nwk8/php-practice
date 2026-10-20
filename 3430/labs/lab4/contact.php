
<?php
session_start();

// Require a logged-in user.
if (!isset($_SESSION['username']) || !isset($_SESSION['userID'])) {
    header('Location: login.php');
    exit();
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phoneType = $_POST['phone-type'] ?? '';
$areaCode = trim($_POST['area-code'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$ext = trim($_POST['ext'] ?? '');
$contactType = $_POST['contact-type'] ?? [];

$errors = [];

if (isset($_POST['submit'])) {
    // Validate required fields.
    if ($name === '') {
        $errors['name'] = 'Please enter a name.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Build the phone number if phone details were provided.
    $formattedPhone = '';

    if ($areaCode !== '' && $phone !== '') {
        $formattedPhone = '(' . $areaCode . ') ' . $phone;

        if ($ext !== '') {
            $formattedPhone .= ', ' . $ext;
        }
    }

    // Convert the selected contact types to a database string.
    if (!is_array($contactType)) {
        $contactType = [];
    }

    $contactTypeString = implode(', ', $contactType);

    if (empty($errors)) {
        require_once __DIR__ . '/includes/library.php';
        $pdo = connectdb();

        $query = "INSERT INTO cois3430_lab_contacts
                  (userID, name, email, phoneType, phone, contactType, dateAdded)
                  VALUES (?, ?, ?, ?, ?, ?, NOW())";

        $stmt = $pdo->prepare($query);
        $stmt->execute([
            $_SESSION['userID'],
            $name,
            $email,
            $phoneType,
            $formattedPhone,
            $contactTypeString
        ]);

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
    <title>Add Contact</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>

<header>
    <h1>My Address Book</h1>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="contact.php">Add Contact</a>
    <a href="address.php">View Address Book</a>
</nav>

<main>
    <h2>Add Contact</h2>

    <form method="post" action="contact.php">
        <div>
            <label for="name">Name:</label>
            <input
                type="text"
                name="name"
                id="name"
                value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <?php if (isset($errors['name'])): ?>
                <p><?= htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') ?></p>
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
            <label for="phone-type">Phone type:</label>
            <select name="phone-type" id="phone-type">
                <option value="">Choose one</option>
                <option value="Mobile" <?= $phoneType === 'Mobile' ? 'selected' : '' ?>>Mobile</option>
                <option value="Home" <?= $phoneType === 'Home' ? 'selected' : '' ?>>Home</option>
                <option value="Work" <?= $phoneType === 'Work' ? 'selected' : '' ?>>Work</option>
            </select>
        </div>

        <div>
            <label for="area-code">Area code:</label>
            <input
                type="text"
                name="area-code"
                id="area-code"
                value="<?= htmlspecialchars($areaCode, ENT_QUOTES, 'UTF-8') ?>"
            >
        </div>

        <div>
            <label for="phone">Phone number:</label>
            <input
                type="text"
                name="phone"
                id="phone"
                value="<?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>"
            >
        </div>

        <div>
            <label for="ext">Extension:</label>
            <input
                type="text"
                name="ext"
                id="ext"
                value="<?= htmlspecialchars($ext, ENT_QUOTES, 'UTF-8') ?>"
            >
        </div>

        <fieldset>
            <legend>Contact type:</legend>
            <?php foreach (['friend', 'family', 'work'] as $type): ?>
                <label>
                    <input
                        type="checkbox"
                        name="contact-type[]"
                        value="<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>"
                        <?= in_array($type, $contactType, true) ? 'checked' : '' ?>
                    >
                    <?= htmlspecialchars(ucfirst($type), ENT_QUOTES, 'UTF-8') ?>
                </label>
            <?php endforeach; ?>
        </fieldset>

        <button type="submit" name="submit">Save Contact</button>
    </form>
</main>

</body>
</html>
