<?php 
// Include database connection
require_once 'includes/db_connection.php';
include 'header.php'; 
?>

<!-- Main Banner Slider -->
<div class="slider-container">
    <!-- Logo and Actions Bar -->
    <div class="slider-header">
        <div class="logo">
            <!-- <a href="index.php">
                <img src="images/logo.png" alt="Run Sixty3 Logo">
            </a> -->
        </div>
        <div class="header-actions">
            <a href="#" class="search-icon">
                <i class="fas fa-search"></i>
            </a>
            <a href="#" class="cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </a>
        </div>
    </div>
    
    <div class="slider">
        <div class="slide active">
            <img src="images/logo/banner1.png" alt="Banner 1">
            <div class="slide-content">
                <img src="images/new-arrival.png" alt="New Arrival">
            </div>
        </div>
        <div class="slide">
            <img src="images/products/product1.png" alt="Banner 2">
        </div>
        <div class="slide">
            <img src="images/products/product2.png" alt="Banner 3">
        </div>
        <div class="slide">
            <img src="images/products/product3.png" alt="Banner 4">
        </div>
        <div class="slide">
            <img src="images/logo/banner1.png" alt="Banner 5">
        </div>
    </div>
    <button class="slider-btn prev-btn">&lt;</button>
    <button class="slider-btn next-btn">&gt;</button>
    <div class="slider-dots">
        <span class="dot active" data-index="0"></span>
        <span class="dot" data-index="1"></span>
        <span class="dot" data-index="2"></span>
        <span class="dot" data-index="3"></span>
        <span class="dot" data-index="4"></span>
    </div>
</div>

<!-- Navigation -->
<nav class="main-nav">
    <ul class="nav-menu">
        <li><a href="index.php" class="active">HOME</a></li>
        <li><a href="#" class="daily-deals"><i class="fas fa-bolt"></i> FLASH SALES</a></li>
        <li><a href="#">NEW ARRIVALS</a></li>
        <li><a href="#">PREMIUM COLLECTION</a></li>
        <li><a href="#">BEST SELLERS</a></li>
        <li><a href="#">RUNNING GEAR</a></li>
        <li class="dropdown">
            <a href="#" class="dropdown-toggle">CATEGORIES ▼</a>
            <ul class="dropdown-menu">
                <li><a href="#">Performance Footwear</a></li>
                <li><a href="#">Elite Training Apparel</a></li>
                <li><a href="#">Performance Accessories</a></li>
                <li><a href="#">Training Equipment</a></li>
                <li><a href="#">Nutrition Products</a></li>
                <li><a href="#">Recovery Gear</a></li>
                <li><a href="#">Limited Editions</a></li>
                <li><a href="#">Athleisure Collection</a></li>
                <li><a href="#">Marathon Series</a></li>
            </ul>
        </li>
        <li><a href="#">TRACK ORDER</a></li>
    </ul>
</nav>

<!-- Main Content Area -->
<main class="main-content">

<!-- Collection Links -->
<div class="collection-links">
    <?php
    // Get collection links from database
    $query = "SELECT * FROM homepage_collections 
              WHERE section = 'collection_links' AND is_active = 1 
              ORDER BY display_order ASC";
    
    $result = $conn->query($query);
    
    // If we have collections, display them
    if ($result && $result->num_rows > 0) {
        while($collection = $result->fetch_assoc()) {
            // Use default image if none is set
            $image_path = !empty($collection['image']) ? $collection['image'] : 'images/default-collection.jpg';
            
            // Generate collection URL
            $collection_url = !empty($collection['link_url']) ? $collection['link_url'] : '#';
    ?>
        <a href="<?php echo $collection_url; ?>" class="collection-link">
            <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($collection['name']); ?>">
        </a>
    <?php
        }
    } else {
        // Fallback to default static links if no dynamic content is available
    ?>
        <a href="#" class="collection-link">
            <img src="images/available-collection.jpg" alt="Available Collection">
        </a>
        <a href="#" class="collection-link">
            <img src="images/new-collection.jpg" alt="New Collection">
        </a>
        <a href="#" class="collection-link">
            <img src="images/special-deals.gif" alt="Special Deals">
        </a>
    <?php
    }
    ?>
</div>

<!-- Featured Collection Links -->
<div class="featured-collections">
    <?php
    // Get featured links from database
    $query = "SELECT * FROM homepage_collections 
              WHERE section = 'featured_links' AND is_active = 1 
              ORDER BY display_order ASC";
    
    $result = $conn->query($query);
    
    // If we have collections, display them
    if ($result && $result->num_rows > 0) {
        while($collection = $result->fetch_assoc()) {
            // Use default image if none is set
            $image_path = !empty($collection['image']) ? $collection['image'] : 'images/default-collection.jpg';
            
            // Generate collection URL
            $collection_url = !empty($collection['link_url']) ? $collection['link_url'] : '#';
    ?>
        <a href="<?php echo $collection_url; ?>" class="featured-link">
            <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($collection['name']); ?>">
        </a>
    <?php
        }
    } else {
        // Fallback to default static links if no dynamic content is available
    ?>
        <a href="#" class="featured-link">
            <!-- <img src="images/premium-suede.jpg" alt="Premium Suede"> -->
        </a>
        <a href="#" class="featured-link">
            <!-- <img src="images/premium-curved-visor.jpg" alt="Premium Curved Visor"> -->
        </a>
        <a href="#" class="featured-link">
            <!-- <img src="images/3d-patch-premium.jpg" alt="3D Patch Premium"> -->
        </a>
        <a href="#" class="featured-link">
            <!-- <img src="images/pastel-pulse.jpg" alt="Pastel Pulse"> -->
        </a>
    <?php
    }
    ?>
</div>

<!-- Featured Collection Section -->
<div class="featured-section">
    <div class="main-content">
        <div class="section-title">
            <h2>FEATURED COLLECTION</h2>
            <p>Discover our exclusive selection of premium headgear designed for style and performance</p>
        </div>

        <div class="products-grid featured-grid">
    <?php
    // Get featured products from database
    $query = "SELECT p.id, p.name, p.regular_price, p.sale_price, p.image, p.is_new, p.is_featured 
              FROM products p 
              WHERE p.status = 'active' AND p.is_featured = 1 
              ORDER BY p.created_at DESC 
              LIMIT 8";
    
    $result = $conn->query($query);
    
    // If we have products, display them
    if ($result && $result->num_rows > 0) {
        while($product = $result->fetch_assoc()) {
            // Calculate discount percentage if there's a sale price
            $discount = '';
            if (!empty($product['sale_price']) && $product['sale_price'] < $product['regular_price']) {
                $discount = round(100 - (($product['sale_price'] / $product['regular_price']) * 100)) . '%';
            }
            
            // Use default image if none is set
            $image_path = !empty($product['image']) ? $product['image'] : 'images/products/default.jpg';
            
            // Product URL
            $product_url = 'product.php?id=' . $product['id'];
            
            // Display product
    ?>
            <div class="product-card featured-card stagger-animation">
                <?php if (!empty($discount)): ?>
                <div class="product-badge discount-badge"><?php echo $discount; ?> OFF</div>
                <?php endif; ?>
                
                <?php if ($product['is_new']): ?>
                <div class="product-badge new-badge">NEW</div>
                <?php endif; ?>
                
                <a href="<?php echo $product_url; ?>" class="product-link">
                    <div class="product-image">
                        <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <div class="product-details">
                        <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="product-pricing">
                            <?php if (!empty($product['sale_price'])): ?>
                            <span class="sale-price">৳<?php echo number_format($product['sale_price']); ?></span>
                            <span class="regular-price">৳<?php echo number_format($product['regular_price']); ?></span>
                            <?php else: ?>
                            <span class="regular-price only-price">৳<?php echo number_format($product['regular_price']); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="product-actions">
                            <a href="#" class="btn-add-to-cart" data-product-id="<?php echo $product['id']; ?>">ADD TO CART</a>
                            <a href="#" class="btn-quick-view" data-product-id="<?php echo $product['id']; ?>">QUICK VIEW</a>
                        </div>
                    </div>
                </a>
            </div>
    <?php
        }
    } else {
        // No products found
        echo '<p class="no-products">No featured products available at this moment.</p>';
    }
    ?>
        </div>
    </div>
    <div class="wave-container">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
        </svg>
    </div>
</div>

<!-- New Arrivals Section -->
<div class="featured-section new-arrivals">
    <div class="main-content">
        <div class="section-title">
            <h2>NEW ARRIVALS</h2>
            <p>Discover our latest additions designed with innovation and style</p>
        </div>

        <div class="products-grid featured-grid">
        <?php
        // Get new arrival products from database
        $query = "SELECT p.id, p.name, p.regular_price, p.sale_price, p.image, p.is_new 
                FROM products p 
                WHERE p.status = 'active' AND p.is_new = 1 
                ORDER BY p.created_at DESC 
                LIMIT 4";
        
        $result = $conn->query($query);
        
        // If we have products, display them
        if ($result && $result->num_rows > 0) {
            while($product = $result->fetch_assoc()) {
                // Calculate discount percentage if there's a sale price
                $discount = '';
                if (!empty($product['sale_price']) && $product['sale_price'] < $product['regular_price']) {
                    $discount = round(100 - (($product['sale_price'] / $product['regular_price']) * 100)) . '%';
                }
                
                // Use default image if none is set
                $image_path = !empty($product['image']) ? $product['image'] : 'images/products/default.jpg';
                
                // Product URL
                $product_url = 'product.php?id=' . $product['id'];
        ?>
                <div class="product-card featured-card stagger-animation">
                    <?php if (!empty($discount)): ?>
                    <div class="product-badge discount-badge"><?php echo $discount; ?> OFF</div>
                    <?php endif; ?>
                    
                    <div class="product-badge new-badge">NEW</div>
                    
                    <a href="<?php echo $product_url; ?>" class="product-link">
                        <div class="product-image">
                            <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </div>
                        <div class="product-details">
                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="product-pricing">
                                <?php if (!empty($product['sale_price'])): ?>
                                <span class="sale-price">৳<?php echo number_format($product['sale_price']); ?></span>
                                <span class="regular-price">৳<?php echo number_format($product['regular_price']); ?></span>
                                <?php else: ?>
                                <span class="regular-price only-price">৳<?php echo number_format($product['regular_price']); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="product-actions">
                                <a href="#" class="btn-add-to-cart" data-product-id="<?php echo $product['id']; ?>">ADD TO CART</a>
                                <a href="#" class="btn-quick-view" data-product-id="<?php echo $product['id']; ?>">QUICK VIEW</a>
                            </div>
                        </div>
                    </a>
                </div>
        <?php
            }
        } else {
            // No products found
            echo '<p class="no-products">No new arrivals available at this moment.</p>';
        }
        ?>
        </div>
    </div>
    <div class="wave-container">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
        </svg>
    </div>
</div>

<!-- Best Sellers Section -->
<div class="featured-section best-sellers">
    <div class="main-content">
        <div class="section-title">
            <h2>BEST SELLERS</h2>
            <p>Our most popular products loved by customers worldwide</p>
        </div>

        <div class="products-grid featured-grid">
        <?php
        // Get best selling products from database
        // We'll base it on products from "Best Selling" collection (ID 2 in our setup)
        $best_selling_collection_id = 2; // Update this based on your actual collection ID
        
        $query = "SELECT p.id, p.name, p.regular_price, p.sale_price, p.image 
                FROM products p 
                WHERE p.status = 'active' AND p.collection_id = $best_selling_collection_id
                ORDER BY p.created_at DESC 
                LIMIT 4";
        
        $result = $conn->query($query);
        
        // If we have products, display them
        if ($result && $result->num_rows > 0) {
            while($product = $result->fetch_assoc()) {
                // Calculate discount percentage if there's a sale price
                $discount = '';
                if (!empty($product['sale_price']) && $product['sale_price'] < $product['regular_price']) {
                    $discount = round(100 - (($product['sale_price'] / $product['regular_price']) * 100)) . '%';
                }
                
                // Use default image if none is set
                $image_path = !empty($product['image']) ? $product['image'] : 'images/products/default.jpg';
                
                // Product URL
                $product_url = 'product.php?id=' . $product['id'];
        ?>
                <div class="product-card featured-card stagger-animation">
                    <?php if (!empty($discount)): ?>
                    <div class="product-badge discount-badge"><?php echo $discount; ?> OFF</div>
                    <?php endif; ?>
                    
                    <a href="<?php echo $product_url; ?>" class="product-link">
                        <div class="product-image">
                            <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </div>
                        <div class="product-details">
                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="product-pricing">
                                <?php if (!empty($product['sale_price'])): ?>
                                <span class="sale-price">৳<?php echo number_format($product['sale_price']); ?></span>
                                <span class="regular-price">৳<?php echo number_format($product['regular_price']); ?></span>
                                <?php else: ?>
                                <span class="regular-price only-price">৳<?php echo number_format($product['regular_price']); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="product-actions">
                                <a href="#" class="btn-add-to-cart" data-product-id="<?php echo $product['id']; ?>">ADD TO CART</a>
                                <a href="#" class="btn-quick-view" data-product-id="<?php echo $product['id']; ?>">QUICK VIEW</a>
                            </div>
                        </div>
                    </a>
                </div>
        <?php
            }
        } else {
            // No products found
            echo '<p class="no-products">No best sellers available at this moment.</p>';
        }
        ?>
        </div>
    </div>
    <div class="wave-container">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
        </svg>
    </div>
</div>
</div>

<div class="view-all-container">
    <a href="#" class="view-all-btn">VIEW ALL</a>
</div>

<!-- Featured Product Section -->
<div class="section-title">
    <h2>WHAT ARE YOU WAITING FOR? CHOOSE NOW!</h2>
</div>

<div class="featured-product">
    <div class="featured-product-content">
        <h2>HEAD GEAR BROWN STUBBORN CAP</h2>
        <div class="featured-product-price">
            <span class="regular-price">Regular price Tk 1,200</span>
            <span class="sale-price">now Tk 900</span>
        </div>
        <div class="featured-product-buttons">
            <button class="add-to-cart-btn">ADD TO CART</button>
            <button class="buy-now-btn">BUY IT NOW</button>
        </div>
        <a href="#" class="full-details-link">FULL DETAILS</a>
    </div>
    <div class="featured-product-image">
        <img src="images/products/brown-stubborn-cap.jpg" alt="HEAD GEAR BROWN STUBBORN CAP">
    </div>
</div>

<!-- Store Locations Section -->
<div class="section-title">
    <h1>STORE LOCATIONS</h1>
</div>

<div class="store-locations">
    <div class="store-location">
        <h2>BASHUNDHARA CITY OUTLET</h2>
        <p>
            <a href="https://maps.app.goo.gl/qbE4jFC9WD92j5PC7" target="_blank">
                Shop No-38, Block C, Level 5, Bashundhara City Complex, Dhaka 1215
            </a>
        </p>
        <p>Fri & Sat: 11 AM – 9 PM | Sun–Thu: 11 AM – 8:30 PM</p>
        <p>Off: Tuesday</p>
        <p><a href="tel:+8801336046799">+880 13 3604 6799</a></p>
        <div class="store-image">
            <img src="images/bashundhara-city-outlet.webp" alt="Bashundhara City Outlet">
        </div>
    </div>
    
    <div class="store-location">
        <h2>JAMUNA FUTURE PARK OUTLET</h2>
        <p>
            <a href="https://maps.app.goo.gl/iKScb2sGacpuo4CJ7" target="_blank">
                Shop No 3A-023B, 3rd Floor, Zone A, West Court, Jamuna Future Park, Dhaka 1229
            </a>
        </p>
        <p>Thu–Sat: 11 AM – 10 PM | Sun–Tue: 11 AM – 9 PM</p>
        <p>Off: Wednesday</p>
        <p><a href="tel:+8801336046822">+880 1336 046822</a></p>
        <div class="store-image">
            <img src="images/jamuna-future-park-outlet.jpg" alt="Jamuna Future Park Outlet">
        </div>
    </div>
    
    <div class="store-location">
        <h2>CORPORATE OFFICE</h2>
        <p>
            <a href="https://maps.app.goo.gl/aRvS7oq8Kw6bs8kP9" target="_blank">
                Kuwaiti Moshjid Road, Dhali Bari, Bashundhara, Dhaka-1229
            </a>
        </p>
        <p><a href="tel:+8809613825800">09613-825800</a></p>
        <p><a href="mailto:support@headgearbd.com">support@headgearbd.com</a></p>
        <div class="store-image">
            <img src="images/corporate-office.webp" alt="Corporate Office">
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
