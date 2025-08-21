<?php
// Include database connection
require_once 'includes/db_connection.php';

// Admin credentials to create
$username = "admin";
$password = "admin123";
$email = "admin@runsixty.com";

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// First check if admin already exists
$check_query = "SELECT * FROM admins WHERE username = '$username'";
$result = $conn->query($check_query);

if ($result->num_rows > 0) {
    // Admin already exists, update the password
    $update_query = "UPDATE admins SET password = '$hashed_password' WHERE username = '$username'";
    
    if ($conn->query($update_query) === TRUE) {
        echo "<p style='color:green;'>Admin password updated successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error updating admin password: " . $conn->error . "</p>";
    }
} else {
    // Admin doesn't exist, create it
    $insert_query = "INSERT INTO admins (username, password, email) VALUES ('$username', '$hashed_password', '$email')";
    
    if ($conn->query($insert_query) === TRUE) {
        echo "<p style='color:green;'>Admin user created successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error creating admin user: " . $conn->error . "</p>";
    }
}

echo "<p>You can now <a href='admin/index.php'>login to the admin panel</a> using:</p>";
echo "<p>Username: <strong>$username</strong><br>Password: <strong>$password</strong></p>";
?>
