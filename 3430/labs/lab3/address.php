<?php
require_once 'includes/library.php';

$pdo = connectdb();

$sql = "SELECT contactID, name, email, phoneType, phone, contactType
        FROM cois3430_lab_contacts
        ORDER BY name ASC";

$stmt = $pdo->query($sql);
$contacts = $stmt->fetchAll();
$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $sql = "SELECT contactID, name, email, phoneType, phone, contactType
            FROM cois3430_lab_contacts
            WHERE name LIKE ?
            ORDER BY name ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["%$search%"]);
} else {
    $sql = "SELECT contactID, name, email, phoneType, phone, contactType
            FROM cois3430_lab_contacts
            ORDER BY name ASC";
    $stmt = $pdo->query($sql);
}

$contacts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Address Book</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Google+Sans:opsz,wght@17..18,400..700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="styles/reset.css">
<link rel="stylesheet" href="styles/main.css">

</head>
<body>
    <h1>Address Book</h1>
    <!-- Menu -->
 <nav>
    <a href="/~neemakanyi/3430/labs/">Home</a> |
    <a href="/~neemakanyi/3430/labs/lab3/contact.php">Add Contact</a> |
    <a href="/~neemakanyi/3430/labs/lab3/address.php">View Address Book</a>
</nav>
    <hr>
    <!-- Entries -->
    <h2>Entries</h2>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>P. Type</th>
                <th>Phone Number</th>
                <th>Contact Type</th>
            </tr>
            <tbody>
    <?php foreach ($contacts as $contact): ?>
        <tr>
            <td>
                <?= htmlspecialchars($contact['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </td>
            <td>
                <?= htmlspecialchars($contact['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </td>
            <td>
                <?= htmlspecialchars($contact['phoneType'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </td>
            <td>
                <?= htmlspecialchars($contact['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </td>
            <td>
                <?= htmlspecialchars($contact['contactType'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </td>
        </tr>
    <?php endforeach; ?>

    <?php if (empty($contacts)): ?>
        <tr>
            <td colspan="5">
                <?= $search !== '' ? 'No contacts matched your search.' : 'No contacts have been added yet.' ?>
            </td>
        </tr>
    <?php endif; ?>
</tbody>
</thead>
    </table>
    <hr>
    <!-- Filter Results -->
    <h2>Filter Results</h2>
    <form action="address.php" method="GET">
        <label for="search">Name:</label>
        <input
            type="text"
            id="search"
            name="search"
            value="<?php echo htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
        >
        <button type="submit">Filter Address Book</button>
    </form>
    <!-- TODO: PHP code to filter entries by name -->
</body>
</html> 