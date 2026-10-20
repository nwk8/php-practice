
<?php

// Send a JSON response and stop the script.
function json_response($status, $data) {
    $json = json_encode($data);

    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Length: ' . strlen($json));
    header('Access-Control-Allow-Origin: *');

    echo $json;
    exit();
}

// Get the requested URL and path.
$url = $_SERVER['REQUEST_URI'];
$path = parse_url($url, PHP_URL_PATH);

$BASE = '/~neemakanyi/3430/labs/lab5/api';
$path = substr($path, strlen($BASE));

$method = $_SERVER['REQUEST_METHOD'];

// GET /contacts
if ($method === 'GET' && $path === '/contacts') {

    require_once __DIR__ . '/../includes/library.php';
    $pdo = connectdb();

    $query = "SELECT * FROM cois3430_lab_contacts";
    $stmt = $pdo->prepare($query);
    $stmt->execute();

    $contacts = $stmt->fetchAll();

    json_response(200, $contacts);

// PATCH /users
} elseif ($method === 'PATCH' && $path === '/users') {

    // Get the API key from the request header.
    $apiKey = trim($_SERVER['HTTP_X_API_KEY'] ?? '');

    // Check for a missing API key first.
    if ($apiKey === '') {
        json_response(400, [
            'error' => 'You must provide an API key'
        ]);
    }

    // Read the form-urlencoded PATCH request body.
    parse_str(file_get_contents('php://input'), $requestData);
    $email = trim($requestData['email'] ?? '');

    // Validate the email address.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        json_response(400, [
            'error' => 'You must provide a valid email address'
        ]);
    }

    require_once __DIR__ . '/../includes/library.php';
    $pdo = connectdb();

    // Check whether the API key exists.
    $query = "SELECT 1 FROM cois3430_lab_users WHERE apikey = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$apiKey]);
    $row = $stmt->fetch();

    if (!$row) {
        json_response(400, [
            'error' => 'The provided apikey is invalid.'
        ]);
    }

    // Update the user's email address.
    $query = "UPDATE cois3430_lab_users SET email = ? WHERE apikey = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$email, $apiKey]);

    json_response(200, [
        'message' => ' update successful '
    ]);

// All other requests.
} else {
    json_response(404, [
        'error' => 'We are unable to respond to this request'
    ]);
}
