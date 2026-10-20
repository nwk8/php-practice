<?php

$name = $_POST['name'] ?? "";
$email = $_POST['email'] ?? "";
$phoneType = $_POST['phone-type'] ?? "";
$area = $_POST['area-code'] ?? "";
$phoneNumber = $_POST['phone'] ?? "";
$ext = $_POST['ext'] ?? "";
$contactType = $_POST['contact-type'] ?? [];

$errors = [];

if (isset($_POST['submit'])) {

    // Validate the name
    if (trim($name) === "") {
        $errors['name'] = true;
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = true;
    }

    if (!empty($area) && !empty($phoneNumber)) {
        $formattedPhone = "(" . $area . ") " . $phoneNumber;

        if (!empty($ext)) {
            $formattedPhone .= ", " . $ext;
        }
    } else {
        $formattedPhone = "";
    }

    // Convert the checkbox array into a string for the database
    $contactTypes = implode(", ", $contactType);

    // Save the contact only if validation succeeds
    if (empty($errors)) {

        require_once __DIR__ . '/includes/library.php';

        $pdo = connectdb();

        $query = "INSERT INTO cois3430_lab_contacts
                  (name, email, phoneType, phone, contactType, dateAdded)
                  VALUES (?, ?, ?, ?, ?, NOW())";

        $stmt = $pdo->prepare($query);

        $stmt->execute([
            $name,
            $email,
            $phoneType,
            $formattedPhone,
            $contactTypes
        ]);

        // Redirect to the address book after inserting the contact
        header('Location: address.php');
        exit();
    }
}

// Safely display values back in the form
$safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$safeArea = htmlspecialchars($area, ENT_QUOTES, 'UTF-8');
$safePhone = htmlspecialchars($phoneNumber, ENT_QUOTES, 'UTF-8');
$safeExt = htmlspecialchars($ext, ENT_QUOTES, 'UTF-8');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Contacts</title>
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
            <h2>Add Contact Entry</h2>

            <form method="post" novalidate>

                <div class="form-item col">
                    <label for="name">Name</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        placeholder="Tom Jones"
                        value="<?= $safeName ?>"
                    />
                    <span class="error <?= !isset($errors['name']) ? 'hidden' : '' ?>">
                        You must enter a name.
                    </span>
                </div>

                <div class="form-item col">
                    <label for="email">Email Address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        placeholder="tom@nookinc.com"
                        value="<?= $safeEmail ?>"
                    />
                    <span class="error <?= !isset($errors['email']) ? 'hidden' : '' ?>">
                        Please enter a valid email address.
                    </span>
                </div>

                <fieldset>
                    <legend>Phone Number</legend>

                    <div class="form-row">
                        <div class="form-item col">
                            <label for="phone-type">Number Type</label>
                            <select name="phone-type" id="phone-type">
                                <option value="">Type</option>
                                <option value="Mobile" <?= $phoneType === 'Mobile' ? 'selected' : '' ?>>Mobile</option>
                                <option value="Home" <?= $phoneType === 'Home' ? 'selected' : '' ?>>Home</option>
                                <option value="Work" <?= $phoneType === 'Work' ? 'selected' : '' ?>>Work</option>
                            </select>
                        </div>

                        <div class="form-item col">
                            <label for="area-code">Area Code</label>
                            <input
                                id="area-code"
                                type="text"
                                name="area-code"
                                size="3"
                                maxlength="3"
                                placeholder="705"
                                value="<?= $safeArea ?>"
                            />
                        </div>

                        <div class="form-item col">
                            <label for="phone">Phone</label>
                            <input
                                id="phone"
                                type="text"
                                name="phone"
                                size="8"
                                maxlength="8"
                                placeholder="748-1011"
                                value="<?= $safePhone ?>"
                            />
                        </div>

                        <div class="form-item col">
                            <label for="ext">Extension</label>
                            <input
                                id="ext"
                                type="text"
                                name="ext"
                                size="4"
                                maxlength="10"
                                placeholder="1559"
                                value="<?= $safeExt ?>"
                            />
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Contact Type</legend>

                    <div class="form-item row">
                        <input type="checkbox" name="contact-type[]" id="friend"
                            value="friend"
                            <?= in_array('friend', $contactType, true) ? 'checked' : '' ?> />
                        <label for="friend">Friend</label>
                    </div>

                    <div class="form-item row">
                        <input type="checkbox" name="contact-type[]" id="family"
                            value="family"
                            <?= in_array('family', $contactType, true) ? 'checked' : '' ?> />
                        <label for="family">Family</label>
                    </div>

                    <div class="form-item row">
                        <input type="checkbox" name="contact-type[]" id="coworker"
                            value="coworker"
                            <?= in_array('coworker', $contactType, true) ? 'checked' : '' ?> />
                        <label for="coworker">Co-worker</label>
                    </div>

                    <div class="form-item row">
                        <input type="checkbox" name="contact-type[]" id="other"
                            value="other"
                            <?= in_array('other', $contactType, true) ? 'checked' : '' ?> />
                        <label for="other">Other</label>
                    </div>
                </fieldset>

                <div>
                    <button id="submit" type="submit" name="submit">Submit</button>
                </div>

            </form>
        </div>

        <div id="right-side-container"></div>
    </main>

    <footer>
        &copy; COIS 3430, Inc. 2024 &mdash; Built by <?= $safeName ?>
    </footer>
</body>

</html>