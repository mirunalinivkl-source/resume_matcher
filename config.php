<?php
/**
 * Database Configuration
 * 
 * Central configuration file for MySQL connection
 */

// Support environment variables (useful in Docker / managed hosts)
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USERNAME') ?: getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASSWORD') ?: getenv('DB_PASS') ?: '';
$db   = getenv('DB_DATABASE') ?: 'resume_matcher';

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8");
?>
