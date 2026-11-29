<?php

/*
 * `library.php` has been upgraded to now include the `json_response` function as well as a small
 * `request_path()` helper that trims the base API URL from the request path.
 */
require __DIR__ . '/../includes/library.php';


$path = request_path();

if ($path == '/contacts') {
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        $pdo = connect_db();

        $query = "SELECT
            `contactID` as `id`,
            `name`,
            `email`,
            `phone`,
            `phoneType`,
            `contactType`,
            `dateAdded`
        FROM `cois3430_lab_contacts`";
        $args = [];

        // Did the user search for any contacts?
        if (!empty($_GET['search'])) {
            $query .= " WHERE `name` LIKE ?";
            $args[] = "%{$_GET['search']}%";
        }

        try {
            $statement = $pdo->prepare($query);
            $statement->execute($args);
            $results = $statement->fetchAll();
        } catch (PDOException $err) {
            json_response(500, [
                'error' => "Failed to fetch from database.",
                'detail' => $err->getMessage(),
            ]);
        }

        // Tidy up the raw database responses before sending them down the pipe (ideally the
        // database query would return already valid data, but our table is still pretty simple):
        foreach ($results as &$contact) {
            // These fields might be empty from the database. If they are, remove them from the
            // object completely.
            if (empty($contact['phone'])) unset($contact['phone']);
            if (empty($contact['phoneType'])) unset($contact['phoneType']);

            // For `contactType`, split the comma-separated string "friend, family" into an array
            // named `contactTypes`: ["friend", "family"] (and then always remove the non-plural
            // version).
            if (!empty($contact['contactType'])) {
                $contact['contactTypes'] = preg_split('/,\s*/', $contact['contactType']);
            }

            unset($contact['contactType']);
        }

        json_response(200, $results);
    } else {
        json_response(405, ['error' => "Method $_SERVER[REQUEST_METHOD] not allowed."]);
    }
} else {
    json_response(404, ['error' => "Endpoint '$path' not found."]);
}

// If we accidentally fall out of the if-block above, one of our endpoints forgot to terminate.
json_response(500, ['error' => "An unknown error occurred."]);
