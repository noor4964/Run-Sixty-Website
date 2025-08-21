-- Create database
CREATE DATABASE IF NOT EXISTS headgear_db;
USE headgear_db;

-- Create products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    sku VARCHAR(50),
    description TEXT,
    features TEXT,
    regular_price DECIMAL(10, 2) NOT NULL,
    sale_price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    gallery_images TEXT,
    is_new TINYINT(1) DEFAULT 0,
    stock_quantity INT DEFAULT 0,
    collection VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create collections table
CREATE TABLE IF NOT EXISTS collections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create store_locations table
CREATE TABLE IF NOT EXISTS store_locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    map_link VARCHAR(255),
    hours TEXT,
    off_day VARCHAR(50),
    phone VARCHAR(50),
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample collections
INSERT INTO collections (name, slug, description) VALUES
('New Arrival', 'new', 'Latest additions to our collection'),
('Daily Deals', 'daily-deals', 'Special daily discounts'),
('Premium Suede', 'premium-suede', 'Luxury suede caps'),
('Premium Curved Visor', 'premium-curved-visor', 'Stylish curved visor caps'),
('3D Patch Premium', '3d-patch-premium', 'Premium caps with 3D patches'),
('Pastel Pulse', 'pastel-pulse', 'Trendy pastel colored caps'),
('Limited Edition', 'limited-edition', 'Exclusive limited edition caps'),
('Best Selling', 'best-selling', 'Our most popular caps');

-- Insert sample store locations
INSERT INTO store_locations (name, address, map_link, hours, off_day, phone, image) VALUES
('Bashundhara City Outlet', 'Shop No-38, Block C, Level 5, Bashundhara City Complex, Dhaka 1215', 'https://maps.app.goo.gl/qbE4jFC9WD92j5PC7', 'Fri & Sat: 11 AM – 9 PM | Sun–Thu: 11 AM – 8:30 PM', 'Tuesday', '+880 13 3604 6799', 'images/bashundhara-city-outlet.webp'),
('Jamuna Future Park Outlet', 'Shop No 3A-023B, 3rd Floor, Zone A, West Court, Jamuna Future Park, Dhaka 1229', 'https://maps.app.goo.gl/iKScb2sGacpuo4CJ7', 'Thu–Sat: 11 AM – 10 PM | Sun–Tue: 11 AM – 9 PM', 'Wednesday', '+880 1336 046822', 'images/jamuna-future-park-outlet.jpg'),
('Corporate Office', 'Kuwaiti Moshjid Road, Dhali Bari, Bashundhara, Dhaka-1229', 'https://maps.app.goo.gl/aRvS7oq8Kw6bs8kP9', '', '', '09613-825800', 'images/corporate-office.webp');

-- Insert sample products
INSERT INTO products (name, sku, description, features, regular_price, sale_price, image, is_new, stock_quantity, collection) VALUES
('HEAD GEAR OFF THE GRID TRUCKER CAP', 'HG-OTG-TC', 'The HEAD GEAR OFF THE GRID TRUCKER CAP combines style and comfort. Perfect for daily wear.', 'Premium quality material|Adjustable size|Breathable mesh back|Embroidered logo|Curved visor', 1300, 1000, 'images/products/off-the-grid-trucker-cap.jpg', 1, 50, 'New Arrival'),
('HEAD GEAR CTRL+ME TRUCKER CAP', 'HG-CTM-TC', 'The HEAD GEAR CTRL+ME TRUCKER CAP is perfect for tech enthusiasts. Stylish design with a playful tech reference.', 'Premium quality material|Adjustable size|Breathable mesh back|Embroidered logo|Curved visor', 1300, 1000, 'images/products/ctrl-me-trucker-cap.jpg', 1, 45, 'New Arrival'),
('HEAD GEAR REBEL TRUCKER CAP', 'HG-RBL-TC', 'Make a statement with the HEAD GEAR REBEL TRUCKER CAP. Bold design for those who stand out.', 'Premium quality material|Adjustable size|Breathable mesh back|Embroidered logo|Curved visor', 1300, 1000, 'images/products/rebel-trucker-cap.jpg', 1, 40, 'New Arrival'),
('HEAD GEAR HYPE TRUCKER CAP', 'HG-HPE-TC', 'Stay on trend with the HEAD GEAR HYPE TRUCKER CAP. Modern design for the fashion-forward.', 'Premium quality material|Adjustable size|Breathable mesh back|Embroidered logo|Curved visor', 1300, 1000, 'images/products/hype-trucker-cap.jpg', 1, 55, 'New Arrival'),
('HEAD GEAR NINJA TRUCKER CAP', 'HG-NJA-TC', 'The HEAD GEAR NINJA TRUCKER CAP offers a sleek, stealthy design for a distinctive look.', 'Premium quality material|Adjustable size|Breathable mesh back|Embroidered logo|Curved visor', 1400, 1100, 'images/products/ninja-trucker-cap.jpg', 1, 35, 'New Arrival'),
('HEAD GEAR OFF WHITE AND CHOCOLATE STRUCTURED CAP', 'HG-OWC-SC', 'The HEAD GEAR OFF WHITE AND CHOCOLATE STRUCTURED CAP offers a refined, dual-tone aesthetic.', 'Structured design|Premium materials|Adjustable size|Embroidered logo|Curved visor', 1200, 1000, 'images/products/off-white-chocolate-structured-cap.jpg', 1, 60, 'New Arrival'),
('HEAD GEAR OFF WHITE AND SKY BLUE STRUCTURED CAP', 'HG-OWSB-SC', 'Fresh and clean, the HEAD GEAR OFF WHITE AND SKY BLUE STRUCTURED CAP is perfect for spring and summer.', 'Structured design|Premium materials|Adjustable size|Embroidered logo|Curved visor', 1200, 1000, 'images/products/off-white-sky-blue-structured-cap.jpg', 1, 50, 'New Arrival'),
('HEAD GEAR OFF WHITE AND OLIVE STRUCTURED CAP', 'HG-OWO-SC', 'The HEAD GEAR OFF WHITE AND OLIVE STRUCTURED CAP offers a subtle, earthy color combination.', 'Structured design|Premium materials|Adjustable size|Embroidered logo|Curved visor', 1200, 1000, 'images/products/off-white-olive-structured-cap.jpg', 1, 45, 'New Arrival'),
('HEAD GEAR BROWN STUBBORN CAP', 'HG-BRWN-STB', 'Make a statement with the HEAD GEAR BROWN STUBBORN CAP. A perfect blend of attitude and style.', 'Premium brown fabric|Embroidered stubborn design|Adjustable strap|Comfortable fit|Perfect for daily wear', 1200, 900, 'images/products/brown-stubborn-cap.jpg', 0, 30, 'Best Selling');
