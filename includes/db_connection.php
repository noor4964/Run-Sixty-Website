<?php
// Database connection configuration
$servername = "localhost";
$username = "root"; // Default XAMPP username
$password = ""; // Empty password (confirmed working)
$dbname = "runsixty3_db";

// Connect to MySQL
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if database exists, if not create it
$check_db = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$dbname'");
if ($check_db->num_rows == 0) {
    // Database doesn't exist, create it
    if ($conn->query("CREATE DATABASE $dbname") === TRUE) {
        // Successfully created database
    } else {
        die("Error creating database: " . $conn->error);
    }
}

// Select the database
$conn->select_db($dbname);
