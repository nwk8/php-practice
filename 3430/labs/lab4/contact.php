<?php
session_start();

if (!isset($_SESSION['username'], $_SESSION['userID'])) {
    header('Location: login.php');
    exit;
}

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phoneType = $_POST['phone-type'] ?? '';
$area = $_POST['area-code'] ?? '';
$phoneNumber = $_POST['phone'] ?? '';
$ext = $_POST['ext'] ?? '';
$contactType = $_POST['contact-type'] ?? [];
$errors = [];

if (isset($_POST['submit'])) {
    require_once './includes/library.php';
    $pdo = connectdb();

    if (trim($name) === '') {
        $errors['name'] = true;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = true;
    }

    $phone = '';

    if ($area !== '' && $phoneNumber !== '') {
        $phone = '(' . $area . ') ' . $phoneNumber;

        if ($ext !== '') {
            $phone .= ', ' . $ext;
        }
    }

    $contactTypes = implode(', ', $contactType);

    if (empty($errors)) {
        $insert = "INSERT INTO cois3430_lab_contacts
            (userID, name, email, phoneType, phone, contactType, dateAdded)
            VALUES (?, ?, ?, ?, ?, ?, NOW())";

        $stmt = $pdo->prepare($insert);
        $stmt->execute([
            $_SESSION['userID'],
            $name,
            $email,
            $phoneType,
            $phone,
            $contactTypes
        ]);

        header('Location: address.php');
        exit;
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
        <h1><?= htmlspecialchars($_SESSION['username']) ?>'s Address Book</h1>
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
            <h2>Add Contact Entry</h2>

            <form method="post" action="" novalidate>
                <div class="form-item">
                    <label for="name">Name</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        placeholder="Tom Jones"
                        value="<?= htmlspecialchars($name) ?>"
                        required
                    >
                    <?php if (isset($errors['name'])): ?>
                        <span class="error">You must enter a name.</span>
                    <?php endif; ?>
                </div>

                <div class="form-item">
                    <label for="email">Email Address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        placeholder="tom@example.com"
                        value="<?= htmlspecialchars($email) ?>"
                        required
                    >
                    <?php if (isset($errors['email'])): ?>
                        <span class="error">Enter a valid email address.</span>
                    <?php endif; ?>
                </div>

                <fieldset>
                    <legend>Phone Number</legend>

                    <div class="form-item">
                        <label for="phone-type">Number Type</label>
                        <select name="phone-type" id="phone-type">
                            <option value="">Type</option>
                            <option value="Mobile" <?= $phoneType === 'Mobile' ? 'selected' : '' ?>>Mobile</option>
                            <option value="Home" <?= $phoneType === 'Home' ? 'selected' : '' ?>>Home</option>
                            <option value="Work" <?= $phoneType === 'Work' ? 'selected' : '' ?>>Work</option>
                        </select>
                    </div>

                    <div class="phone-row">
                        <div class="form-item area-code">
                            <label for="area-code">Area Code</label>
                            <input
                                id="area-code"
                                type="text"
                                name="area-code"
                                maxlength="3"
                                placeholder="705"
                                value="<?= htmlspecialchars($area) ?>"
                            >
                        </div>

                        <div class="form-item phone-number">
                            <label for="phone">Phone</label>
                            <input
                                id="phone"
                                type="tel"
                                name="phone"
                                maxlength="8"
                                placeholder="748-1011"
                                value="<?= htmlspecialchars($phoneNumber) ?>"
                            >
                        </div>

                        <div class="form-item extension">
                            <label for="ext">Extension</label>
                            <input
                                id="ext"
                                type="text"
                                name="ext"
                                maxlength="10"
                                placeholder="1559"
                                value="<?= htmlspecialchars($ext) ?>"
                            >
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Contact Type</legend>

                    <?php
                    $contactOptions = [
                        'friend' => 'Friend',
                        'family' => 'Family',
                        'coworker' => 'Co-worker',
                        'other' => 'Other'
                    ];
                    ?>

                    <?php foreach ($contactOptions as $value => $label): ?>
                        <div class="form-item">
                            <label>
                                <input
                                    type="checkbox"
                                    name="contact-type[]"
                                    value="<?= $value ?>"
                                    <?= in_array($value, $contactType, true) ? 'checked' : '' ?>
                                >
                                <?= $label ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </fieldset>

                <button id="submit" type="submit" name="submit">
                    Submit
                </button>
            </form>
        </section>
    </main>

    <footer>
        &copy; COIS 3430, Inc. 2024 &mdash; Built by {{ name }}
    </footer>
</body>
</html>