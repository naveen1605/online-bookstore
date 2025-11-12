<?php
/**
 * Database Connection Configuration
 * BookStore Application
 */

// Database configuration constants
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_DATABASE', 'book_store_db');

// Establish database connection
$db_connection = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);

// Verify connection success
if ($db_connection === false) {
    die("CONNECTION ERROR: Unable to connect to database. " . mysqli_connect_error());
}

// Set character encoding
mysqli_set_charset($db_connection, "utf8mb4");

// Function to sanitize user input
function cleanInput($input) {
    global $db_connection;
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input);
    return mysqli_real_escape_string($db_connection, $input);
}

// Function to close database connection
function terminateConnection() {
    global $db_connection;
    if ($db_connection) {
        mysqli_close($db_connection);
    }
}
?>