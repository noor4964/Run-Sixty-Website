<?php include 'header.php'; ?>

<!-- Main Banner Slider -->
<div class="slider-container">
    <!-- Logo and Actions Bar -->
    <div class="slider-header">
        <div class="logo">
            <a href="index.php">
                <img src="images/logo.png" alt="Head Gear Logo">
            </a>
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
        <li><a href="#" class="daily-deals"><i class="fas fa-bolt"></i> DAILY DEALS</a></li>
        <li><a href="#">NEW ARRIVAL!</a></li>
        <li><a href="#">LIMITED EDITION</a></li>
        <li><a href="#">BEST SELLING</a></li>
        <li><a href="#">AVAILABLE CAPS</a></li>
        <li class="dropdown">
            <a href="#" class="dropdown-toggle">COLLECTIONS ▼</a>
            <ul class="dropdown-menu">
                <li><a href="#">Premium Suede</a></li>
                <li><a href="#">Premium Curved Visor</a></li>
                <li><a href="#">3D Patch Premium</a></li>
                <li><a href="#">Pastel Pulse</a></li>
                <li><a href="#">Daily Deals</a></li>
                <li><a href="#">Dignified Collection</a></li>
                <li><a href="#">High Crown Collection</a></li>
            </ul>
        </li>
        <li><a href="#">TRACK ORDER</a></li>
    </ul>
</nav>

<!-- Main Content Area -->
<main class="main-content">

<!-- Collection Links -->
<div class="collection-links">
    <a href="#" class="collection-link">
        <img src="images/available-collection.jpg" alt="Available Collection">
    </a>
    <a href="#" class="collection-link">
        <img src="images/new-collection.jpg" alt="New Collection">
    </a>
    <a href="#" class="collection-link">
        <img src="images/special-deals.gif" alt="Special Deals">
    </a>
</div>

<!-- Featured Collection Links -->
<div class="featured-collections">
    <a href="#" class="featured-link">
        <img src="images/premium-suede.jpg" alt="Premium Suede">
    </a>
    <a href="#" class="featured-link">
        <img src="images/premium-curved-visor.jpg" alt="Premium Curved Visor">
    </a>
    <a href="#" class="featured-link">
        <img src="images/3d-patch-premium.jpg" alt="3D Patch Premium">
    </a>
    <a href="#" class="featured-link">
        <img src="images/pastel-pulse.jpg" alt="Pastel Pulse">
    </a>
</div>

<!-- Featured Collection Section -->
<div class="featured-section">
    <div class="main-content">
        <div class="section-title">
            <h2>FEATURED COLLECTION</h2>
        </div>

        <div class="products-grid">
    <?php
    // Sample product data - in a real application, this would come from a database
    $products = [
        [
            'id' => 1,
            'name' => 'HEAD GEAR OFF THE GRID TRUCKER CAP',
            'image' => 'images/products/off-the-grid-trucker-cap.jpg',
            'regular_price' => 1300,
            'sale_price' => 1000,
            'discount' => '23%',
            'new' => true,
            'url' => '#'
        ],
        [
            'id' => 2,
            'name' => 'HEAD GEAR CTRL+ME TRUCKER CAP',
            'image' => 'images/products/ctrl-me-trucker-cap.jpg',
            'regular_price' => 1300,
            'sale_price' => 1000,
            'discount' => '23%',
            'new' => true,
            'url' => '#'
        ],
        [
            'id' => 3,
            'name' => 'HEAD GEAR REBEL TRUCKER CAP',
            'image' => 'images/products/rebel-trucker-cap.jpg',
            'regular_price' => 1300,
            'sale_price' => 1000,
            'discount' => '23%',
            'new' => true,
            'url' => '#'
        ],
        [
            'id' => 4,
            'name' => 'HEAD GEAR HYPE TRUCKER CAP',
            'image' => 'images/products/hype-trucker-cap.jpg',
            'regular_price' => 1300,
            'sale_price' => 1000,
            'discount' => '23%',
            'new' => true,
            'url' => '#'
        ],
        [
            'id' => 5,
            'name' => 'HEAD GEAR NINJA TRUCKER CAP',
            'image' => 'images/products/ninja-trucker-cap.jpg',
            'regular_price' => 1400,
            'sale_price' => 1100,
            'discount' => '21%',
            'new' => true,
            'url' => '#'
        ],
        [
            'id' => 6,
            'name' => 'HEAD GEAR OFF WHITE AND CHOCOLATE STRUCTURED CAP',
            'image' => 'images/products/off-white-chocolate-structured-cap.jpg',
            'regular_price' => 1200,
            'sale_price' => 1000,
            'discount' => '16%',
            'new' => true,
            'url' => '#'
        ],
        [
            'id' => 7,
            'name' => 'HEAD GEAR OFF WHITE AND SKY BLUE STRUCTURED CAP',
            'image' => 'images/products/off-white-sky-blue-structured-cap.jpg',
            'regular_price' => 1200,
            'sale_price' => 1000,
            'discount' => '16%',
            'new' => true,
            'url' => '#'
        ],
        [
            'id' => 8,
            'name' => 'HEAD GEAR OFF WHITE AND OLIVE STRUCTURED CAP',
            'image' => 'images/products/off-white-olive-structured-cap.jpg',
            'regular_price' => 1200,
            'sale_price' => 1000,
            'discount' => '16%',
            'new' => true,
            'url' => '#'
        ]
    ];
    
    // Display products
    foreach ($products as $product) {
        echo '<div class="product-card">';
        echo '<a href="' . $product['url'] . '">';
        
        echo '<div class="product-image">';
        echo '<img src="' . $product['image'] . '" alt="' . $product['name'] . '">';
        if ($product['new']) {
            echo '<span class="product-badge">New</span>';
        }
        echo '</div>';
        
        echo '<div class="product-info">';
        echo '<h3 class="product-title">' . $product['name'] . '</h3>';
        echo '<div class="product-price">';
        echo '<span class="regular-price">Regular price Tk ' . $product['regular_price'] . '</span>';
        echo '<span class="sale-price">now Tk ' . $product['sale_price'] . '</span>';
        echo '<span class="discount">' . $product['discount'] . ' Flat</span>';
        echo '</div>';
        echo '</div>';
        
        echo '</a>';
        echo '</div>';
    }
    ?>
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
