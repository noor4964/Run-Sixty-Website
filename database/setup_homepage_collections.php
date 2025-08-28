<?php
// Check if we're already including the main setup script
if (!defined('SETUP_INCLUDED')) {
    // Include database connection
    require_once '../includes/db_connection.php';
}

// Create the homepage_collections table
$sql = "
CREATE TABLE IF NOT EXISTS homepage_collections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255) NOT NULL,
    link_url VARCHAR(255) NOT NULL,
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    section VARCHAR(50) DEFAULT 'collection_links', 
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Check if data exists before inserting
INSERT INTO homepage_collections (name, slug, description, image, link_url, display_order, section)
SELECT 'Available Collection', 'available-collection', 'Browse our available collection', 'images/available-collection.jpg', 'collections.php?type=available', 1, 'collection_links'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM homepage_collections WHERE slug = 'available-collection');

INSERT INTO homepage_collections (name, slug, description, image, link_url, display_order, section)
SELECT 'New Collection', 'new-collection', 'Check out our newest arrivals', 'images/new-collection.jpg', 'collections.php?type=new', 2, 'collection_links'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM homepage_collections WHERE slug = 'new-collection');

INSERT INTO homepage_collections (name, slug, description, image, link_url, display_order, section)
SELECT 'Special Deals', 'special-deals', 'Limited time offers and deals', 'images/special-deals.gif', 'collections.php?type=deals', 3, 'collection_links'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM homepage_collections WHERE slug = 'special-deals');

INSERT INTO homepage_collections (name, slug, description, image, link_url, display_order, section)
SELECT 'Premium Suede', 'premium-suede', 'Luxury suede caps', 'images/premium-suede.jpg', 'collections.php?type=premium-suede', 1, 'featured_links'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM homepage_collections WHERE slug = 'premium-suede');

INSERT INTO homepage_collections (name, slug, description, image, link_url, display_order, section)
SELECT 'Premium Curved Visor', 'premium-curved-visor', 'Stylish curved visor caps', 'images/premium-curved-visor.jpg', 'collections.php?type=premium-curved-visor', 2, 'featured_links'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM homepage_collections WHERE slug = 'premium-curved-visor');

INSERT INTO homepage_collections (name, slug, description, image, link_url, display_order, section)
SELECT '3D Patch Premium', '3d-patch-premium', 'Premium caps with 3D patches', 'images/3d-patch-premium.jpg', 'collections.php?type=3d-patch-premium', 3, 'featured_links'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM homepage_collections WHERE slug = '3d-patch-premium');

INSERT INTO homepage_collections (name, slug, description, image, link_url, display_order, section)
SELECT 'Pastel Pulse', 'pastel-pulse', 'Trendy pastel colored caps', 'images/pastel-pulse.jpg', 'collections.php?type=pastel-pulse', 4, 'featured_links'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM homepage_collections WHERE slug = 'pastel-pulse');
";

// Execute multi-query SQL
if ($conn->multi_query($sql)) {
    echo "<h2>Homepage Collections Setup</h2>";
    echo "<p>Homepage collections table created and populated with initial data.</p>";
    
    // Clear any remaining result sets
    while ($conn->more_results()) {
        $conn->next_result();
    }
} else {
    echo "<h2>Error</h2>";
    echo "<p>Error setting up homepage collections: " . $conn->error . "</p>";
}

// If this script is run directly (not included from main setup)
if (!defined('SETUP_INCLUDED')) {
    echo "<p><a href='../index.php'>Return to Homepage</a></p>";
}
