<?php
// Test database connection with various credential combinations
echo "<h2>MySQL Connection Test</h2>";

$server = "localhost";
$combinations = [
    ["root", ""],          // Default XAMPP: username 'root', empty password
    ["root", "root"],      // Common alternative: username 'root', password 'root'
    ["root", "password"],  // Another common password
    ["root", "1234"],      // Another common password
    ["root", "1qaz"]       // Your previous password attempt
];

foreach ($combinations as $cred) {
    $user = $cred[0];
    $pass = $cred[1];
    
    echo "<p>Testing connection with username: '$user' and password: '" . ($pass === "" ? "empty" : $pass) . "'... ";
    
    try {
        $conn = new mysqli($server, $user, $pass);
        
        if ($conn->connect_error) {
            echo "Failed: " . $conn->connect_error . "</p>";
        } else {
            echo "SUCCESS! This combination works.</p>";
            echo "<p><strong>Use these credentials in your db_connection.php file:</strong><br>";
            echo "Username: $user<br>";
            echo "Password: " . ($pass === "" ? "empty string" : $pass) . "</p>";
            
            // Show available databases
            echo "<p>Available databases:</p><ul>";
            $result = $conn->query("SHOW DATABASES");
            while ($row = $result->fetch_assoc()) {
                echo "<li>" . $row['Database'] . "</li>";
            }
            echo "</ul>";
            
            $conn->close();
        }
    } catch (Exception $e) {
        echo "Failed: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
}

echo "<p>If none of the combinations work, please:</p>";
echo "<ol>";
echo "<li>Check if MySQL is running in XAMPP Control Panel</li>";
echo "<li>Try resetting the MySQL root password</li>";
echo "<li>Check if there are any firewall issues</li>";
echo "<li>Verify the MySQL service is started</li>";
echo "</ol>";
?>
