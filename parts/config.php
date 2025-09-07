<?php

// start the session (to store error and temporary variables)
session_start();

// Database Connection, Provides $db variable.
require_once __DIR__ . "/../db/db-connection.php";

/**
 * Get data from $_REQUEST (GET / POST) with key.
 *
 * @param string $key
 * @return mixed
 */
function request($key)
{
    return $_REQUEST[$key] ?? null;
}

function sanitize($input)
{
    return trim(strip_tags($input));
}
