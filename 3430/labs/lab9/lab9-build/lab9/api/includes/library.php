<?php

$dirEx = array_slice(explode('/', __FILE__), 1); // Slice to remove empty '' before the first slash
define('__DOC_ROOT__', "/$dirEx[0]/$dirEx[1]");           // -> /home/username
define('__WEB_ROOT__', "/$dirEx[0]/$dirEx[1]/$dirEx[2]"); // -> /home/username/public_html

/*
 * 'SCRIPT_NAME' and 'PHP_SELF' are _usually_ the same, but they differ if "PATH_INFO" are present
 * in the URI. Given the path `/~username/cois3430/labs/api/path/index.php/more/info?a=b`, the
 * variables will be as follows:
 *
 * - SCRIPT_NAME = /~username/cois3430/labs/api/path/index.php
 * - REQUEST_URI = /~username/cois3430/labs/api/path/index.php/more/info?a=b
 * - PHP_SELF    = /~username/cois3430/labs/api/path/index.php/more/info
 * - PATH_INFO   = /more/info
 *
 * The 'index.php' name will always be present in the SCRIPT_NAME variable and PHP_SELF.
 *
 * So, we can trim it off of SCRIPT_NAME to find an our web-relative BASE_URL.
 */
define('__BASE_URL__', preg_replace('/\/index\.php$/', '', $_SERVER['SCRIPT_NAME']));

// var_dump(__DOC_ROOT__);
// var_dump(__WEB_ROOT__);
// var_dump(__BASE_URL__);

/**
 * Establishes a connection to the database.
 * @return PDO
 */
function connect_db(): PDO {
    $config = parse_ini_file(__DOC_ROOT__ . "/pwd/config.ini");
    $dsn = "mysql:host=$config[domain];dbname=$config[dbname];charset=utf8mb4";

    return new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
}

/**
 * Parses the current request URL to retrieve the path relative to the API base.
 */
function request_path(): string {
    $url = parse_url($_SERVER['REQUEST_URI']);
    // Request path should start with the base URL.
    assert(str_starts_with($url['path'], __BASE_URL__), "request path does not start with BASE URL");
    return substr($url['path'], strlen(__BASE_URL__));
}

/**
 * Responds to the current request with the given status code and data.
 */
function json_response(int $status, mixed $data): never {
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    http_response_code($status);
    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json; charset=UTF-8");
    header("Content-Length: " . strlen($json));
    echo $json;

    exit;
}
