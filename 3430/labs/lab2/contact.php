<?php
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
        session_start();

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