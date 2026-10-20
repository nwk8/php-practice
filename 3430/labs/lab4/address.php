
<?php
session_start();

// Only logged-in users can view the address book.
if (!isset($_SESSION['username']) || !isset($_SESSION['userID'])) {
    header('Location: login.php');
    exit();
}

require_once __DIR__ . '/includes/library.php';
$pdo = connectdb();

// Get the search term from the URL.
$search = $_GET['search'] ?? '';
$userID = $_SESSION['userID'];

// If searching, filter by both the user's ID and the name.
if ($search !== '') {
    $query = "SELECT * FROM cois3430_lab_contacts
              WHERE userID = ? AND name LIKE ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$userID, '%' . $search . '%']);
} else {
    // Otherwise, retrieve only this user's contacts.
    $query = "SELECT * FROM cois3430_lab_contacts
              WHERE userID = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$userID]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Address Book</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>

<header>
    <h1>My Address Book</h1>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="contact.php">Add Contact</a>
    <a href="address.php">View Address Book</a>
</nav>

<main>
    <h2><?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>'s Entries</h2>

    <form method="get" action="address.php">
        <label for="search">Search by name:</label>
        <input
            type="text"
            name="search"
            id="search"
            value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
        >
        <button type="submit">Search</button>
        <a href="address.php">Clear</a>
    </form>

    <table id="results">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone Type</th>
                <th>Phone Number</th>
                <th>Contact Type</th>
                <th>Date Added</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($stmt as $row): ?>
            <tr>
         
            <td><?= htmlspecialchars($row['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['phoneType'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['contactType'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['dateAdded'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>

<footer>
    <p>&copy; COIS 3430, Inc. 2024</p>
</footer>

</body>
</html>
