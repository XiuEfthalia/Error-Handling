<?php
// Hide errors from users (important for security)
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Log errors to file
ini_set("log_errors", 1);
ini_set("error_log", "error.log");

// Custom error handler
function customError($errno, $errstr, $errfile, $errline) {
    $message = "[" . date("Y-m-d H:i:s") . "] Error: $errstr in $errfile on line $errline\n";
    error_log($message);
    return true; // Prevent default PHP error output
}

set_error_handler("customError");

// Database connection inside try-catch
try {
    $conn = new mysqli("localhost", "root", "", "auth_system");

    if ($conn->connect_error) {
        throw new Exception("Database connection failed.");
    }

} catch (Exception $e) {
    error_log($e->getMessage());
    die("Something went wrong. Please try again later.");
}
?>
