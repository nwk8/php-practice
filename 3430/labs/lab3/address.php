<?php
require_once __DIR__ . '/includes/library.php';

$pdo = connectdb();

$search = $_GET['search'] ?? '';

if ($search !== '') {
    $query = "SELECT * FROM cois3430_lab_contacts
              WHERE name LIKE ?";

    $stmt = $pdo->prepare($query);
    $stmt->execute(['%' . $search . '%']);
} else {
    $query = "SELECT * FROM cois3430_lab_contacts";
    $stmt = $pdo->query($query);
}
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
    <header>
        <h1>My Address Book</h1>
    </header>

    <main>
        <nav>
            <h2>Menu</h2>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="contact.php">Add Contact</a></li>
                <li><a href="address.php">View Address Book</a></li>
            </ul>
        </nav>

        <div id="center-container">
            <h2>Entries</h2>

<form method="get" action="address.php">
    <label for="search">Search by name:</label>
    <input
        type="text"
        name="search"
        id="search"
        value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
    >
    <button type="submit">Search</button>
</form>
            <table id="results">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>P. Type</th>
                        <th>Phone Number</th>
                        <th>Contact Type</th>
                        <th>Date Added</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($stmt as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($row['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($row['phoneType'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($row['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($row['contactType'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($row['dateAdded'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div id="right-side-container">
            <h2>Filter Results</h2>

            <form method="get" action="address.php">
                <label for="search">Name:</label>
                <input
                    type="text"
                    name="search"
                    id="search"
                    value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                >
                <button type="submit">Filter Address Book</button>
            </form>
        </div>
    </main>

    <footer>
        &copy; COIS 3430, Inc. 2024 &mdash; Built by Neema Kanyi
    </footer>
</body>

</html>