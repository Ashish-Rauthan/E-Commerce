<?php

date_default_timezone_set('Asia/Kolkata');

$host = "localhost";
$username = "u837340452_abhishek";
$password = "Aapr1234";
$database = "u837340452_Printing";

// --- This part is now failsafe ---

// Turn off PHP's default error reporting so we can handle it ourselves.
error_reporting(0);
ini_set('display_errors', 0);

// Create the database connection object
$conn = new mysqli($host, $username, $password, $database);

// Check if the connection produced an error
if ($conn->connect_error) {
    // If the connection fails, this code block will now run.
    
    // Set headers to ensure the browser knows this is a JSON error
    header('Content-Type: application/json');
    http_response_code(500); // Set the "Internal Server Error" status
    
    // Create a clear JSON error message and STOP the script immediately.
    die(json_encode([
        'status' => 'error', 
        'message' => 'Database connection failed: ' . $conn->connect_error
    ]));
}

// If the connection was successful, restore normal error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set the character set for good practice
$conn->set_charset("utf8mb4");

