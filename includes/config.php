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

/**
 * Get mock product data for demonstration purposes
 * 
 * @param int $id Product ID
 * @return array Product data
 */
function getMockProduct($id) {
    // Define some sample products
    $products = [
        1 => [
            'id' => 1,
            'name' => 'Premium Performance Running Shoes',
            'description' => 'Our signature Premium Performance Running Shoes combine cutting-edge technology with sleek design. Featuring advanced cushioning, lightweight materials, and responsive energy return, these shoes are perfect for both professional athletes and casual runners. The breathable mesh upper and ergonomic sole ensure maximum comfort during your runs.',
            'regular_price' => 4500,
            'sale_price' => 3999,
            'image' => 'images/products/product1.png',
            'gallery_images' => 'images/products/product1.png,images/products/product2.png,images/products/product3.png',
            'is_new' => true,
            'sku' => 'RS3-SHOE-1001',
            'collection' => 'Performance Footwear',
            'stock_quantity' => 25,
            'features' => 'Lightweight, breathable upper|Responsive cushioning|Ergonomic design|Enhanced grip pattern|Reflective elements for visibility|Anti-odor technology'
        ],
        2 => [
            'id' => 2,
            'name' => 'Elite Training Compression Shirt',
            'description' => 'The Elite Training Compression Shirt represents the pinnacle of athletic wear engineering. This premium compression garment enhances performance through muscle stabilization and improved blood circulation. The moisture-wicking fabric keeps you dry during intense workouts, while the ergonomic seams prevent chafing for maximum comfort.',
            'regular_price' => 1800,
            'sale_price' => 1599,
            'image' => 'images/products/product2.png',
            'gallery_images' => 'images/products/product2.png,images/products/product1.png,images/products/product3.png',
            'is_new' => true,
            'sku' => 'RS3-APP-2002',
            'collection' => 'Elite Training Apparel',
            'stock_quantity' => 15,
            'features' => 'Four-way stretch fabric|Strategic compression|Moisture-wicking technology|UV protection|Flatlock seams|Anti-odor treatment'
        ],
        3 => [
            'id' => 3,
            'name' => 'Professional Hydration Belt',
            'description' => 'Our Professional Hydration Belt is designed for endurance athletes who demand the best. With multiple easily accessible water bottles and secure storage compartments, this belt keeps you hydrated and equipped during your longest runs. The adjustable, no-bounce design ensures comfort without restricting movement.',
            'regular_price' => 2500,
            'sale_price' => 2500,
            'image' => 'images/products/product3.png',
            'gallery_images' => 'images/products/product3.png,images/products/product1.png,images/products/product2.png',
            'is_new' => false,
            'sku' => 'RS3-ACC-3003',
            'collection' => 'Performance Accessories',
            'stock_quantity' => 20,
            'features' => 'Dual 10oz water bottles|Secure phone pocket|Adjustable, no-bounce fit|Reflective elements|Quick-access gel loops|Weather-resistant materials'
        ],
    ];
    
    // Return the requested product or default to the first one
    return isset($products[$id]) ? $products[$id] : $products[1];
}

/**
 * Get mock related products
 * 
 * @param int $limit Number of products to return
 * @param string $collection Collection name
 * @param int $exclude_id ID to exclude
 * @return array Array of related products
 */
function getMockRelatedProducts($limit = 4, $collection = null, $exclude_id = null) {
    $products = [
        [
            'id' => 1,
            'name' => 'Premium Performance Running Shoes',
            'regular_price' => 4500,
            'sale_price' => 3999,
            'image' => 'images/products/product1.png',
            'is_new' => true,
            'collection' => 'Performance Footwear'
        ],
        [
            'id' => 2,
            'name' => 'Elite Training Compression Shirt',
            'regular_price' => 1800,
            'sale_price' => 1599,
            'image' => 'images/products/product2.png',
            'is_new' => true,
            'collection' => 'Elite Training Apparel'
        ],
        [
            'id' => 3,
            'name' => 'Professional Hydration Belt',
            'regular_price' => 2500,
            'sale_price' => 2500,
            'image' => 'images/products/product3.png',
            'is_new' => false,
            'collection' => 'Performance Accessories'
        ],
        [
            'id' => 4,
            'name' => 'Lightweight Running Jacket',
            'regular_price' => 3200,
            'sale_price' => 2950,
            'image' => 'images/products/product1.png',
            'is_new' => false,
            'collection' => 'Elite Training Apparel'
        ],
    ];
    
    // Filter by collection if specified
    if ($collection) {
        $products = array_filter($products, function($product) use ($collection) {
            return $product['collection'] == $collection;
        });
    }
    
    // Exclude specific ID if provided
    if ($exclude_id) {
        $products = array_filter($products, function($product) use ($exclude_id) {
            return $product['id'] != $exclude_id;
        });
    }
    
    // Limit the number of products
    return array_slice($products, 0, $limit);
}
