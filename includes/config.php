<?php
// Database connection settings
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'headgear_db');

// Establish database connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

// Check if connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/**
 * Get all products
 * 
 * @param int $limit Optional limit for number of products to return
 * @param string $collection Optional collection name to filter by
 * @return array Array of products
 */
function getProducts($limit = null, $collection = null) {
    global $conn;
    
    $sql = "SELECT * FROM products";
    
    if ($collection) {
        $sql .= " WHERE collection = '" . mysqli_real_escape_string($conn, $collection) . "'";
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . (int)$limit;
    }
    
    $result = mysqli_query($conn, $sql);
    
    $products = [];
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
    }
    
    return $products;
}

/**
 * Get a single product by ID
 * 
 * @param int $id Product ID
 * @return array|null Product data or null if not found
 */
function getProduct($id) {
    global $conn;
    
    $sql = "SELECT * FROM products WHERE id = " . (int)$id;
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    return null;
}

/**
 * Get all collections
 * 
 * @return array Array of collections
 */
function getCollections() {
    global $conn;
    
    $sql = "SELECT * FROM collections ORDER BY name";
    $result = mysqli_query($conn, $sql);
    
    $collections = [];
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $collections[] = $row;
        }
    }
    
    return $collections;
}

/**
 * Get store locations
 * 
 * @return array Array of store locations
 */
function getStoreLocations() {
    global $conn;
    
    $sql = "SELECT * FROM store_locations";
    $result = mysqli_query($conn, $sql);
    
    $locations = [];
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $locations[] = $row;
        }
    }
    
    return $locations;
}

/**
 * Format price with currency
 * 
 * @param float $price Price value
 * @return string Formatted price
 */
function formatPrice($price) {
    return 'Tk ' . number_format($price, 0);
}

/**
 * Calculate discount percentage
 * 
 * @param float $regular_price Regular price
 * @param float $sale_price Sale price
 * @return int Discount percentage
 */
function calculateDiscount($regular_price, $sale_price) {
    if ($regular_price <= 0) return 0;
    
    $discount = (($regular_price - $sale_price) / $regular_price) * 100;
    return round($discount);
}
