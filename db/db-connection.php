<?php

// Database Name
const DB_FILE = __DIR__ . "/anup.sqlite";

$options = [
    PDO::ATTR_ERRMODE               =>    PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE    =>    PDO::FETCH_ASSOC,
];

try {
    $db = new PDO("sqlite:" . DB_FILE, null, null, $options);
} catch (PDOException $e) {
    die("<h1>Failed to connect to database!</h1><p>Error: {$e->getMessage()}</p>");
}
