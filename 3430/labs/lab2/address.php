
<?php
require_once 'includes/class_contact.php';
session_start();

$contacts = $_SESSION['contacts'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Address Book</title>
    <link rel="stylesheet" href="styles/reset.css">
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <h1>Address Book</h1>

    <main>
        <?php if (empty($contacts)): ?>
            <p>Your address book is empty.</p>
        <?php else: ?>
            <?php foreach ($contacts as $contact): ?>
                <section class="form-item">
                    <h2><?= htmlspecialchars($contact->name) ?></h2>
                    <p>
                        <strong>Email:</strong>
                        <?= htmlspecialchars($contact->email) ?>
                    </p>
                    <p>
                        <strong>Phone:</strong>
                        <?= htmlspecialchars($contact->phone) ?>
                    </p>
                    <p>
                        <strong>Contact type:</strong>
                        <?= htmlspecialchars($contact->contactType) ?>
                    </p>
                </section>
            <?php endforeach; ?>
        <?php endif; ?>

        <p>
            <a href="contact.php">Add another contact</a>
        </p>
    </main>
</body>
</html>
