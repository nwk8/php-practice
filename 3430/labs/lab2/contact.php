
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

    if (
        trim($email) === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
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
    <title>Contact Form</title>
    <link rel="stylesheet" href="styles/reset.css">
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <h1>Contact Form</h1>

    <form method="post" action="contact.php">
        <div class="form-item col">
            <label for="name">Name:</label>
            <input
                type="text"
                id="name"
                name="name"
                value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
            >
            <span class="error <?= isset($errors['name']) ? '' : 'hidden' ?>">
                Please enter your name.
            </span>
        </div>

        <div class="form-item col">
            <label for="email">Email:</label>
            <input
                type="text"
                id="email"
                name="email"
                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
            >
            <span class="error <?= isset($errors['email']) ? '' : 'hidden' ?>">
                Please enter a valid email address.
            </span>
        </div>

        <div class="form-row">
            <div class="form-item col">
                <label for="phone-type">Phone type:</label>
                <select id="phone-type" name="phone-type">
                    <option value="">Select</option>
                    <option value="Home" <?= $phoneType === 'Home' ? 'selected' : '' ?>>Home</option>
                    <option value="Work" <?= $phoneType === 'Work' ? 'selected' : '' ?>>Work</option>
                    <option value="Cell" <?= $phoneType === 'Cell' ? 'selected' : '' ?>>Cell</option>
                </select>
            </div>
            <div class="form-item col">
                <label for="area-code">Area code:</label>
                <input
                    type="text"
                    id="area-code"
                    name="area-code"
                    value="<?= htmlspecialchars($areaCode, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>
        </div>

        <div class="form-row">
            <div class="form-item col">
                <label for="phone">Phone:</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="<?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>
            <div class="form-item col">
                <label for="ext">Extension:</label>
                <input
                    type="text"
                    id="ext"
                    name="ext"
                    value="<?= htmlspecialchars($ext, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>
        </div>

        <fieldset>
            <legend>Contact type:</legend>
            <div class="form-item">
                <label>
                    <input
                        type="checkbox"
                        name="contact-type[]"
                        value="Personal"
                        <?= in_array('Personal', $contactType, true) ? 'checked' : '' ?>
                    >
                    Personal
                </label>
            </div>
            <div class="form-item">
                <label>
                    <input
                        type="checkbox"
                        name="contact-type[]"
                        value="Business"
                        <?= in_array('Business', $contactType, true) ? 'checked' : '' ?>
                    >
                    Business
                </label>
            </div>
            <div class="form-item">
                <label>
                    <input
                        type="checkbox"
                        name="contact-type[]"
                        value="Family"
                        <?= in_array('Family', $contactType, true) ? 'checked' : '' ?>
                    >
                    Family
                </label>
            </div>
        </fieldset>

        <div class="form-item">
            <button type="submit" name="submit">Save Contact</button>
        </div>
    </form>
</body>
</html>
