<?php
// Include database connection
require_once 'includes/db_connection.php';

echo "<h1>Run Sixty Database Setup</h1>";

// Function to check and create tables
function check_and_create_table($conn, $table_name, $create_query, $success_message) {
    $check_table = $conn->query("SHOW TABLES LIKE '$table_name'");
    if ($check_table->num_rows == 0) {
        // Table doesn't exist, create it
        if ($conn->query($create_query) !== TRUE) {
            echo "<p class='error'>Error creating $table_name table: " . $conn->error . "</p>";
            return false;
        }
        echo "<p class='success'>$success_message</p>";
        return true;
    }
    echo "<p class='info'>$table_name table already exists.</p>";
    return false;
}

// Check if admins table exists, if not create it
$create_table_query = "CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (check_and_create_table($conn, 'admins', $create_table_query, "Admins table created successfully!")) {
    // Create default admin user
    $default_username = "admin";
    $default_password = password_hash("admin123", PASSWORD_DEFAULT); // Hashed password
    
    $insert_query = "INSERT INTO admins (username, password, email) 
                    VALUES ('$default_username', '$default_password', 'admin@runsixty3.com')";
    
    if ($conn->query($insert_query) !== TRUE) {
        echo "<p class='error'>Error creating default admin user: " . $conn->error . "</p>";
    } else {
        echo "<p class='success'>Default admin user created with username: <strong>admin</strong> and password: <strong>admin123</strong></p>";
    }
}

// Check if products table exists, if not create it
$create_table_query = "CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    sku VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    short_description TEXT,
    regular_price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2),
    image VARCHAR(255),
    collection_id INT,
    category_id INT,
    stock_quantity INT DEFAULT 0,
    is_new TINYINT(1) DEFAULT 0,
    is_featured TINYINT(1) DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
)";
check_and_create_table($conn, 'products', $create_table_query, "Products table created successfully!");

// Check if product_images table exists, if not create it
$create_table_query = "CREATE TABLE product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";
check_and_create_table($conn, 'product_images', $create_table_query, "Product images table created successfully!");

// Check if product_attributes table exists, if not create it
$create_table_query = "CREATE TABLE product_attributes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    attribute_name VARCHAR(100) NOT NULL,
    attribute_value TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";
check_and_create_table($conn, 'product_attributes', $create_table_query, "Product attributes table created successfully!");

// Check if collections table exists, if not create it
$create_table_query = "CREATE TABLE collections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255),
    is_featured TINYINT(1) DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
)";
$collections_created = check_and_create_table($conn, 'collections', $create_table_query, "Collections table created successfully!");

// Insert default collections if table was just created
if ($collections_created) {
    // Insert default collections
    $default_collections = [
        ["New Arrival", "Latest products added to our collection"],
        ["Best Selling", "Our most popular products"],
        ["Premium Collection", "High-quality premium products"],
        ["Limited Edition", "Exclusive designs available for a limited time"],
        ["Daily Deals", "Special offers and discounted items"]
    ];
    
    $insert_query = "INSERT INTO collections (name, description) VALUES (?, ?)";
    $stmt = $conn->prepare($insert_query);
    
    if ($stmt) {
        foreach ($default_collections as $collection) {
            $stmt->bind_param("ss", $collection[0], $collection[1]);
            $stmt->execute();
        }
        echo "<p class='success'>Default collections added successfully!</p>";
    } else {
        echo "<p class='error'>Error preparing statement: " . $conn->error . "</p>";
    }
}

// Check if categories table exists, if not create it
$create_table_query = "CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    parent_id INT DEFAULT NULL,
    image VARCHAR(255),
    is_featured TINYINT(1) DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
)";
$categories_created = check_and_create_table($conn, 'categories', $create_table_query, "Categories table created successfully!");

// Insert default categories if table was just created
if ($categories_created) {
    $default_categories = [
        ["Men", "Products for men"],
        ["Women", "Products for women"],
        ["Kids", "Products for children"],
        ["Accessories", "Various accessories"],
        ["New Arrivals", "Recently added products"]
    ];
    
    $insert_query = "INSERT INTO categories (name, description) VALUES (?, ?)";
    $stmt = $conn->prepare($insert_query);
    
    if ($stmt) {
        foreach ($default_categories as $category) {
            $stmt->bind_param("ss", $category[0], $category[1]);
            $stmt->execute();
        }
        echo "<p class='success'>Default categories added successfully!</p>";
    } else {
        echo "<p class='error'>Error preparing statement: " . $conn->error . "</p>";
    }
}

// Check if store_locations table exists, if not create it
$create_table_query = "CREATE TABLE store_locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    hours TEXT,
    map_link TEXT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
)";
$locations_created = check_and_create_table($conn, 'store_locations', $create_table_query, "Store locations table created successfully!");

// Insert sample store location if table was just created
if ($locations_created) {
    $stmt = $conn->prepare("INSERT INTO store_locations (name, address, city, phone, email, hours) VALUES (?, ?, ?, ?, ?, ?)");
    
    if ($stmt) {
        $name = "Run Sixty Flagship Store";
        $address = "123 Fashion Street, Gulshan";
        $city = "Dhaka";
        $phone = "+880 1234567890";
        $email = "gulshan@runsixty.com";
        $hours = "Monday - Friday: 10AM - 9PM\nSaturday - Sunday: 11AM - 8PM";
        
        $stmt->bind_param("ssssss", $name, $address, $city, $phone, $email, $hours);
        $stmt->execute();
        echo "<p class='success'>Sample store location added successfully!</p>";
    } else {
        echo "<p class='error'>Error preparing statement: " . $conn->error . "</p>";
    }
}

// Check if users table exists, if not create it
$create_table_query = "CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    country VARCHAR(100),
    postal_code VARCHAR(20),
    role ENUM('admin', 'customer') DEFAULT 'customer',
    status ENUM('active', 'inactive') DEFAULT 'active',
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
)";
check_and_create_table($conn, 'users', $create_table_query, "Users table created successfully!");

// Check if orders table exists, if not create it
$create_table_query = "CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    total_amount DECIMAL(10,2) NOT NULL,
    shipping_address TEXT,
    billing_address TEXT,
    payment_method VARCHAR(50),
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
)";
check_and_create_table($conn, 'orders', $create_table_query, "Orders table created successfully!");

// Check if order_items table exists, if not create it
$create_table_query = "CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";
check_and_create_table($conn, 'order_items', $create_table_query, "Order items table created successfully!");

// Check if cart table exists, if not create it
$create_table_query = "CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    session_id VARCHAR(255) NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";
check_and_create_table($conn, 'cart', $create_table_query, "Cart table created successfully!");

// Check if wishlist table exists, if not create it
$create_table_query = "CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";
check_and_create_table($conn, 'wishlist', $create_table_query, "Wishlist table created successfully!");
// Check if reviews table exists, if not create it
$create_table_query = "CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT,
    rating INT(1) NOT NULL,
    review_text TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
)";
check_and_create_table($conn, 'reviews', $create_table_query, "Reviews table created successfully!");

// Check if coupons table exists, if not create it
$create_table_query = "CREATE TABLE coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    discount_type ENUM('percentage', 'fixed') DEFAULT 'percentage',
    discount_value DECIMAL(10,2) NOT NULL,
    min_purchase DECIMAL(10,2),
    expiry_date DATE,
    usage_limit INT,
    usage_count INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
)";
check_and_create_table($conn, 'coupons', $create_table_query, "Coupons table created successfully!");

// Check if banners table exists, if not create it
$create_table_query = "CREATE TABLE banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image VARCHAR(255) NOT NULL,
    link VARCHAR(255),
    position VARCHAR(50),
    order_number INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
)";
check_and_create_table($conn, 'banners', $create_table_query, "Banners table created successfully!");

// Check if contact_messages table exists, if not create it
$create_table_query = "CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
check_and_create_table($conn, 'contact_messages', $create_table_query, "Contact messages table created successfully!");

// Check if subscribers table exists, if not create it
$create_table_query = "CREATE TABLE subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
check_and_create_table($conn, 'subscribers', $create_table_query, "Subscribers table created successfully!");

// Check if settings table exists, if not create it
$create_table_query = "CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_group VARCHAR(50) DEFAULT 'general',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
)";
$settings_created = check_and_create_table($conn, 'settings', $create_table_query, "Settings table created successfully!");

// Insert default settings if table was just created
if ($settings_created) {
    // Insert default settings
    $default_settings = [
        ['site_name', 'Run Sixty', 'general'],
        ['site_description', 'Premium Headgear and Accessories', 'general'],
        ['contact_email', 'info@runsixty.com', 'contact'],
        ['contact_phone', '+880 1234567890', 'contact'],
        ['contact_address', 'Dhaka, Bangladesh', 'contact'],
        ['social_facebook', 'https://facebook.com/runsixty', 'social'],
        ['social_instagram', 'https://instagram.com/runsixty', 'social'],
        ['social_twitter', 'https://twitter.com/runsixty', 'social'],
        ['currency_symbol', '৳', 'general'],
        ['footer_copyright', '© ' . date('Y') . ' Run Sixty. All rights reserved.', 'general']
    ];

    $insert_query = "INSERT INTO settings (setting_key, setting_value, setting_group) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($insert_query);
    
    if ($stmt) {
        foreach ($default_settings as $setting) {
            $stmt->bind_param("sss", $setting[0], $setting[1], $setting[2]);
            $stmt->execute();
        }
        echo "<p class='success'>Default settings added successfully!</p>";
    } else {
        echo "<p class='error'>Error preparing statement: " . $conn->error . "</p>";
    }
}

echo "<div class='summary'>";
echo "<h2>Database Setup Complete!</h2>";
echo "<p>All necessary tables have been created for your Run Sixty website.</p>";
echo "<p>You can now <a href='admin/index.php'>access the admin panel</a> with the following credentials:</p>";
echo "<p>Username: <strong>admin</strong><br>Password: <strong>admin123</strong></p>";
echo "</div>";

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Run Sixty - Database Setup</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f4f6f9;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        h1 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        
        h2 {
            color: #2c3e50;
            margin-top: 30px;
        }
        
        p {
            margin-bottom: 15px;
        }
        
        a {
            display: inline-block;
            margin-top: 20px;
            background: #3498db;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        
        a:hover {
            background: #2980b9;
        }
        
        .success {
            color: #2ecc71;
            font-weight: bold;
        }
        
        .error {
            color: #e74c3c;
            font-weight: bold;
        }
        
        .info {
            color: #3498db;
        }
        
        .summary {
            margin-top: 30px;
            padding: 20px;
            background-color: #e8f4fc;
            border-radius: 10px;
            border-left: 5px solid #3498db;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Run Sixty Database Setup</h1>
        <!-- PHP content will be displayed here -->
        <div class="actions">
            <a href="index.php">Go to Homepage</a>
            <a href="admin/index.php">Go to Admin Panel</a>
        </div>
    </div>
</body>
</html>
