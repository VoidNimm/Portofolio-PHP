<?php
// config/db.php

// --- Database Configuration ---
// For security, it's best to use environment variables for credentials.
// You can use a library like `vlucas/phpdotenv` to load a .env file.
// For this example, we'll use getenv() with fallback defaults.

$db_host = getenv('DB_HOST') ?: '127.0.0.1';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') ?: '';
$db_name = getenv('DB_NAME') ?: 'portfolio_db';

// Create a new MySQLi connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check for connection errors
if ($conn->connect_error) {
    // In a production environment, you should log this error, not display it.
    // For development, it's okay to die and show the error.
    die("Connection failed: " . $conn->connect_error);
}

// Set the character set to utf8mb4 for full Unicode support
$conn->set_charset('utf8mb4');

// The $conn variable is now available to any script that includes this file.
