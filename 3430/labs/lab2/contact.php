<?php
session_start();
require_once __DIR__ . '/includes/class_contact.php';
//include empty results
$name = $_POST['name'] ?? "";
$email = $_POST['email'] ?? "";
$areaCode = $_POST['areaCode'] ?? "";
$phoneNumber = $_POST['phoneNumber'] ?? "";
$extension = $_POST['extension'] ?? "";
$contactType = $_POST['contactType'] ?? [];

$errors = [];

if (isset($_POST['submit'])) {

    if (empty($name)) {
        $errors['name'] = true;
    }

    if (
        empty($email) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        $errors['email'] = true;
    }

    if (empty($errors)) {

        if (!isset($_SESSION['contacts'])) {
            $_SESSION['contacts'] = [];
        }

        $contact = new Contact(
            $name,
            $email,
            $areaCode,
            $phoneNumber,
            $extension,
            $contactType
        );

        $_SESSION['contacts'][] = $contact;

        header('Location: address.php');
        exit();
    }
}
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Form</title>
    <link rel="stylesheet" href="./styles/main.css">
</head>
<body>
<h1>Add a Contact</h1>

<form action="contact.php" method="POST">

    <div>
        <label for="name">Name:</label>
        <input
            type="text"
            id="name"
            name="name"
            value="<?= htmlspecialchars($name) ?>"
        >

        <span class="<?= isset($errors['name']) ? '' : 'hidden' ?>">
            Please enter your name.
        </span>
    </div>

    <div>
        <label for="email">Email:</label>
        <input
            type="text"
            id="email"
            name="email"
            value="<?= htmlspecialchars($email) ?>"
        >

        <span class="<?= isset($errors['email']) ? '' : 'hidden' ?>">
            Please enter a valid email address.
        </span>
    </div>

    <div>
        <label for="areaCode">Area Code:</label>
        <input
            type="text"
            id="areaCode"
            name="areaCode"
            value="<?= htmlspecialchars($areaCode) ?>"
        >
    </div>

    <div>
        <label for="phoneNumber">Phone Number:</label>
        <input
            type="text"
            id="phoneNumber"
            name="phoneNumber"
            value="<?= htmlspecialchars($phoneNumber) ?>"
        >
    </div>

    <div>
        <label for="extension">Extension:</label>
        <input
            type="text"
            id="extension"
            name="extension"
            value="<?= htmlspecialchars($extension) ?>"
        >
    </div>

    <button type="submit" name="submit">Submit</button>

</form>
</body>
</html>
