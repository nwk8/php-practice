<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Address Book</title>
    <link rel="stylesheet" href="styles/reset.css">
    <link rel="stylesheet" href="styles/main.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap" rel="stylesheet">
</head>
<body>
    <h1>Address Book</h1>
    <!-- Menu -->
    <nav>
        <a href="index.php">Home</a> |
        <a href="contact.php">Add Contact</a> |
        <a href="address.php">View Address Book</a>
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
        </thead>
        <tbody>
            <!-- TODO: PHP code to display address book entries -->
        </tbody>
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