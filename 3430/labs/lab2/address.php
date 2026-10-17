
<?php
session_start();
require_once 'includes/class_contact.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Address Book</title>
    <link rel="stylesheet" href="./styles/main.css">
</head>
<body>
    <h1>Address Book</h1>

    <p><a href="contact.php">Add a contact</a></p>

    <?php
    if (!empty($_SESSION['contacts'])):
        foreach ($_SESSION['contacts'] as $contact):
    ?>
        <section>
            <h2><?= htmlspecialchars($contact->name) ?></h2>
            <p>Email: <?= htmlspecialchars($contact->email) ?></p>
            <p>Phone: <?= htmlspecialchars($contact->phone) ?></p>
            <p>Contact type: <?= htmlspecialchars($contact->contactType) ?></p>
        </section>
    <?php
        endforeach;
    else:
    ?>
        <p>No contacts have been added yet.</p>
    <?php endif; ?>
</body>
</html>
