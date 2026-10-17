
<?php
require_once 'includes/class_contact.php';

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phoneType = $_POST['phone-type'] ?? '';
$areaCode = $_POST['area-code'] ?? '';
$phone = $_POST['phone'] ?? '';
$ext = $_POST['ext'] ?? '';
$contactType = $_POST['contact-type'] ?? [];

$errors = [];

if (isset($_POST['submit'])) {
    if (trim($name) === '') {
        $errors['name'] = true;
    }

    if (trim($email) === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = true;
    }

    if (empty($errors)) {
        session_start();

        $newContact = new Contact(
            $name,
            $email,
            $phoneType,
            $areaCode,
            $phone,
            $ext,
            $contactType
        );

        $_SESSION['contacts'][] = $newContact;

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
    <link rel="stylesheet" href="./styles/main.css">
</head>
<body>
    <h1>Add Contact</h1>

    <form action="contact.php" method="post">
        <label for="name">Name:</label>
        <input
            type="text"
            id="name"
            name="name"
            value="<?= htmlspecialchars($name) ?>"
        >
        <span class="error <?= isset($errors['name']) ? '' : 'hidden' ?>">
            Please enter a name.
        </span>

        <label for="email">Email:</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?= htmlspecialchars($email) ?>"
        >
        <span class="error <?= isset($errors['email']) ? '' : 'hidden' ?>">
            Please enter a valid email.
        </span>

        <label for="phone-type">Phone type:</label>
        <select id="phone-type" name="phone-type">
            <option value="">Select one</option>
            <option value="Mobile" <?= $phoneType === 'Mobile' ? 'selected' : '' ?>>Mobile</option>
            <option value="Home" <?= $phoneType === 'Home' ? 'selected' : '' ?>>Home</option>
            <option value="Work" <?= $phoneType === 'Work' ? 'selected' : '' ?>>Work</option>
        </select>

        <label for="area-code">Area code:</label>
        <input
            type="text"
            id="area-code"
            name="area-code"
            maxlength="3"
            value="<?= htmlspecialchars($areaCode) ?>"
        >

        <label for="phone">Phone:</label>
        <input
            type="text"
            id="phone"
            name="phone"
            placeholder="748-1011"
            maxlength="8"
            value="<?= htmlspecialchars($phone) ?>"
        >

        <label for="ext">Extension:</label>
        <input
            type="text"
            id="ext"
            name="ext"
            value="<?= htmlspecialchars($ext) ?>"
        >

        <p>Contact type:</p>
        <?php
        $types = ['friend', 'family', 'coworker', 'other'];
        foreach ($types as $type):
        ?>
            <label>
                <input
                    type="checkbox"
                    name="contact-type[]"
                    value="<?= $type ?>"
                    <?= in_array($type, $contactType) ? 'checked' : '' ?>
                >
                <?= ucfirst($type) ?>
            </label>
        <?php endforeach; ?>

        <button type="submit" name="submit">Save Contact</button>
    </form>
</body>
</html>
