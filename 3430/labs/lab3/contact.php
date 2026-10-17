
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
// - Check that name is not empty
    if (empty($name)) {
        $errors['name'] = 'Please enter a name.';
    }
// - Check that email is not empty and is valid using filter_var().
    if (empty($email)) {
// - Add errors to $errors when validation fails.
         $errors['email'] = 'Please enter a valid email address.';} 
       elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
       }
}
 if (empty($errors)) {
    require_once 'includes/library.php';
    $pdo = connectdb();
 }
// - Only create a phone number if area code and phone are provided.
$formattedPhone = '';
if (!empty($areaCode) && !empty($phone)) {
    $formattedPhone = "($areaCode) $phone";
}
$formattedPhoneWithExt = $formattedPhone;
// - If an extension is provided, append it with a comma.
if (!empty($ext)) {
    $formattedPhoneWithExt .= ", Ext. $ext";
}
// - Convert the contact-type array into a comma-separated string.
$contactTypeString = implode(', ', $contactType);
require_once 'includes/library.php';
$pdo = connectdb();
$sql = "INSERT INTO cois3430_lab_contacts
        (name, email, phoneType, phone, contactType, dateAdded)
        VALUES (:name, :email, :phoneType, :phone, :contactType, NOW())";
        // TODO 7: Prepare and execute the statement using PDO.
        $stmt = $pdo->prepare($sql);
        // edirect back to address.php and exit 
    header('Location: address.php');
    exit;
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