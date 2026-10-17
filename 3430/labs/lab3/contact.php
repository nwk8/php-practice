
<?php
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phoneType = $_POST['phone-type'] ?? '';
$areaCode = trim($_POST['area-code'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$ext = trim($_POST['ext'] ?? '');
$contactType = $_POST['contact-type'] ?? [];

$errors = [];

if (isset($_POST['submit'])) {
    // Validate name
    if ($name === '') {
        $errors['name'] = 'Please enter a name.';
    }

    // Validate email
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Only save if validation passes
    if (empty($errors)) {
        require_once 'includes/library.php';
        $pdo = connectdb();

        // Format phone number
        $formattedPhone = '';
        if ($areaCode !== '' && $phone !== '') {
            $formattedPhone = "($areaCode) $phone";
        } elseif ($phone !== '') {
            $formattedPhone = $phone;
        }

        if ($ext !== '') {
            $formattedPhone .= ", Ext. $ext";
        }

        // Convert contact types to a string
        $contactTypeString = implode(', ', $contactType);

        // Insert the contact into the database
        $sql = "INSERT INTO cois3430_lab_contacts
                (name, email, phoneType, phone, contactType, dateAdded)
                VALUES (:name, :email, :phoneType, :phone, :contactType, NOW())";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phoneType' => $phoneType,
            ':phone' => $formattedPhone,
            ':contactType' => $contactTypeString
        ]);

        // Redirect only after successfully saving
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
    <link rel="stylesheet" href="styles/reset.css">
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <h1>Add Contact</h1>

    <form method="post" action="contact.php">
        <div class="form-item">
            <label for="name">Name</label>
            <input type="text" id="name" name="name"
                   value="<?= htmlspecialchars($name) ?>">
            <span class="error <?= isset($errors['name']) ? '' : 'hidden' ?>">
                Please enter a name.
            </span>
        </div>

        <div class="form-item">
            <label for="email">Email</label>
            <input type="text" id="email" name="email"
                   value="<?= htmlspecialchars($email) ?>">
            <span class="error <?= isset($errors['email']) ? '' : 'hidden' ?>">
                Please enter a valid email address.
            </span>
        </div>

        <div class="form-row">
            <div class="form-item">
                <label for="phone-type">Phone type</label>
                <select id="phone-type" name="phone-type">
                    <option value="">Select</option>
                    <option value="Mobile" <?= $phoneType === 'Mobile' ? 'selected' : '' ?>>Mobile</option>
                    <option value="Home" <?= $phoneType === 'Home' ? 'selected' : '' ?>>Home</option>
                    <option value="Work" <?= $phoneType === 'Work' ? 'selected' : '' ?>>Work</option>
                </select>
            </div>

            <div class="form-item">
                <label for="area-code">Area code</label>
                <input type="text" id="area-code" name="area-code"
                       value="<?= htmlspecialchars($areaCode) ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-item">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone"
                       value="<?= htmlspecialchars($phone) ?>">
            </div>

            <div class="form-item">
                <label for="ext">Extension</label>
                <input type="text" id="ext" name="ext"
                       value="<?= htmlspecialchars($ext) ?>">
            </div>
        </div>

        <fieldset>
            <legend>Contact type</legend>

            <?php foreach (['Personal', 'Business', 'Family'] as $type): ?>
                <label>
                    <input type="checkbox" name="contact-type[]"
                           value="<?= $type ?>"
                           <?= in_array($type, $contactType, true) ? 'checked' : '' ?>>
                    <?= $type ?>
                </label>
            <?php endforeach; ?>
        </fieldset>

        <button type="submit" name="submit">Save Contact</button>
    </form>

    <p><a href="address.php">View Address Book</a></p>
    </body>
</html> 