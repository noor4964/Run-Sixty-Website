-- Create homepage_collections table for the special collection links on homepage
CREATE TABLE IF NOT EXISTS homepage_collections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255) NOT NULL,
    link_url VARCHAR(255) NOT NULL,
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    section VARCHAR(50) DEFAULT 'collection_links', -- Values: collection_links, featured_links
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data for the collection links section
INSERT INTO homepage_collections (name, slug, description, image, link_url, display_order, section) VALUES
('Available Collection', 'available-collection', 'Browse our available collection', 'images/available-collection.jpg', 'collections.php?type=available', 1, 'collection_links'),
('New Collection', 'new-collection', 'Check out our newest arrivals', 'images/new-collection.jpg', 'collections.php?type=new', 2, 'collection_links'),
('Special Deals', 'special-deals', 'Limited time offers and deals', 'images/special-deals.gif', 'collections.php?type=deals', 3, 'collection_links');

-- Insert sample data for the featured links section
INSERT INTO homepage_collections (name, slug, description, image, link_url, display_order, section) VALUES
('Premium Suede', 'premium-suede', 'Luxury suede caps', 'images/premium-suede.jpg', 'collections.php?type=premium-suede', 1, 'featured_links'),
('Premium Curved Visor', 'premium-curved-visor', 'Stylish curved visor caps', 'images/premium-curved-visor.jpg', 'collections.php?type=premium-curved-visor', 2, 'featured_links'),
('3D Patch Premium', '3d-patch-premium', 'Premium caps with 3D patches', 'images/3d-patch-premium.jpg', 'collections.php?type=3d-patch-premium', 3, 'featured_links'),
('Pastel Pulse', 'pastel-pulse', 'Trendy pastel colored caps', 'images/pastel-pulse.jpg', 'collections.php?type=pastel-pulse', 4, 'featured_links');
