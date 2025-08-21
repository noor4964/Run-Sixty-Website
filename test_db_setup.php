<?php
// Test database full connectivity including database creation and table setup
echo "<h2>Database Connection and Setup Test</h2>";

// Include the database connection file
include 'includes/db_connection.php';

// If we get here, we're connected to the database
echo "<p style='color:green'>Successfully connected to the database!</p>";

// Test creating a table if it doesn't exist
$table_name = "test_table";
$sql = "CREATE TABLE IF NOT EXISTS $table_name (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL,
    email VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "<p>Table '$table_name' created or already exists.</p>";
} else {
    echo "<p style='color:red'>Error creating table: " . $conn->error . "</p>";
}

// Test inserting a record
$sql = "INSERT INTO $table_name (name, email) VALUES ('Test User', 'test@example.com')";
if ($conn->query($sql) === TRUE) {
    $last_id = $conn->insert_id;
    echo "<p>New record created successfully. Last inserted ID: " . $last_id . "</p>";
} else {
    echo "<p style='color:red'>Error inserting record: " . $conn->error . "</p>";
}

// Test retrieving data
$sql = "SELECT id, name, email FROM $table_name";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<p>Records in test table:</p>";
    echo "<ul>";
    while($row = $result->fetch_assoc()) {
        echo "<li>ID: " . $row["id"] . " - Name: " . $row["name"] . " - Email: " . $row["email"] . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p>No records found in test table.</p>";
}

// Close the connection
$conn->close();

echo "<p>Database connection test completed successfully!</p>";
echo "<p><a href='index.php'>Return to homepage</a></p>";
?>
