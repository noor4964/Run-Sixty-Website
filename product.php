<?php
// Include configuration file
require_once 'includes/config.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch product details
$product = getProduct($product_id);

// If product not found, redirect to homepage
if (!$product) {
    header('Location: index.php');
    exit;
}

// Include header
include 'header.php';
?>

<div class="product-detail-container">
    <div class="product-detail">
        <div class="product-gallery">
            <div class="main-image">
                <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                <?php if ($product['is_new']): ?>
                    <span class="product-badge">New</span>
                <?php endif; ?>
            </div>
            <div class="thumbnail-images">
                <?php if (!empty($product['gallery_images'])): ?>
                    <?php $gallery_images = explode(',', $product['gallery_images']); ?>
                    <?php foreach($gallery_images as $image): ?>
                        <div class="thumbnail">
                            <img src="<?php echo $image; ?>" alt="<?php echo $product['name']; ?>">
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="product-info">
            <h1 class="product-title"><?php echo $product['name']; ?></h1>
            
            <div class="product-price">
                <?php if ($product['sale_price'] < $product['regular_price']): ?>
                    <span class="regular-price"><?php echo formatPrice($product['regular_price']); ?></span>
                    <span class="sale-price"><?php echo formatPrice($product['sale_price']); ?></span>
                    <span class="discount"><?php echo calculateDiscount($product['regular_price'], $product['sale_price']); ?>% Flat</span>
                <?php else: ?>
                    <span class="regular-price"><?php echo formatPrice($product['regular_price']); ?></span>
                <?php endif; ?>
            </div>
            
            <div class="product-description">
                <?php echo $product['description']; ?>
            </div>
            
            <div class="product-meta">
                <?php if (!empty($product['sku'])): ?>
                    <div class="product-sku">
                        <span class="meta-label">SKU:</span>
                        <span class="meta-value"><?php echo $product['sku']; ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($product['collection'])): ?>
                    <div class="product-collection">
                        <span class="meta-label">Collection:</span>
                        <span class="meta-value"><?php echo $product['collection']; ?></span>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="product-actions">
                <div class="quantity-selector">
                    <button class="quantity-btn decrease">-</button>
                    <input type="number" class="quantity-input" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>">
                    <button class="quantity-btn increase">+</button>
                </div>
                
                <div class="action-buttons">
                    <button class="add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">ADD TO CART</button>
                    <button class="buy-now-btn" data-product-id="<?php echo $product['id']; ?>">BUY IT NOW</button>
                </div>
            </div>
            
            <?php if (!empty($product['features'])): ?>
                <div class="product-features">
                    <h3>Features:</h3>
                    <ul>
                        <?php $features = explode('|', $product['features']); ?>
                        <?php foreach($features as $feature): ?>
                            <li><?php echo $feature; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php
    // Get related products
    $related_products = getProducts(4, $product['collection']);
    
    // Remove current product from related products
    foreach($related_products as $key => $related_product) {
        if ($related_product['id'] == $product['id']) {
            unset($related_products[$key]);
            break;
        }
    }
    
    // If we have related products, display them
    if (count($related_products) > 0):
    ?>
    <div class="related-products">
        <div class="section-title">
            <h2>YOU MAY ALSO LIKE</h2>
        </div>
        
        <div class="products-grid">
            <?php foreach($related_products as $related_product): ?>
                <div class="product-card">
                    <a href="product.php?id=<?php echo $related_product['id']; ?>">
                        <div class="product-image">
                            <img src="<?php echo $related_product['image']; ?>" alt="<?php echo $related_product['name']; ?>">
                            <?php if ($related_product['is_new']): ?>
                                <span class="product-badge">New</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="product-info">
                            <h3 class="product-title"><?php echo $related_product['name']; ?></h3>
                            <div class="product-price">
                                <?php if ($related_product['sale_price'] < $related_product['regular_price']): ?>
                                    <span class="regular-price"><?php echo formatPrice($related_product['regular_price']); ?></span>
                                    <span class="sale-price"><?php echo formatPrice($related_product['sale_price']); ?></span>
                                    <span class="discount"><?php echo calculateDiscount($related_product['regular_price'], $related_product['sale_price']); ?>% Flat</span>
                                <?php else: ?>
                                    <span class="regular-price"><?php echo formatPrice($related_product['regular_price']); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
    // Product image gallery functionality
    document.addEventListener('DOMContentLoaded', function() {
        const mainImage = document.querySelector('.main-image img');
        const thumbnails = document.querySelectorAll('.thumbnail img');
        
        // Click event for thumbnails
        thumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', function() {
                // Update main image source
                mainImage.src = this.src;
                
                // Remove active class from all thumbnails
                thumbnails.forEach(thumb => thumb.parentElement.classList.remove('active'));
                
                // Add active class to clicked thumbnail
                this.parentElement.classList.add('active');
            });
        });
        
        // Quantity selector functionality
        const decreaseBtn = document.querySelector('.quantity-btn.decrease');
        const increaseBtn = document.querySelector('.quantity-btn.increase');
        const quantityInput = document.querySelector('.quantity-input');
        const maxQuantity = parseInt(quantityInput.getAttribute('max'));
        
        decreaseBtn.addEventListener('click', function() {
            let quantity = parseInt(quantityInput.value);
            if (quantity > 1) {
                quantityInput.value = quantity - 1;
            }
        });
        
        increaseBtn.addEventListener('click', function() {
            let quantity = parseInt(quantityInput.value);
            if (quantity < maxQuantity) {
                quantityInput.value = quantity + 1;
            }
        });
        
        // Add to cart functionality
        const addToCartBtn = document.querySelector('.add-to-cart-btn');
        addToCartBtn.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const quantity = parseInt(quantityInput.value);
            
            // In a real implementation, this would send an AJAX request to a server
            console.log('Adding product to cart:', productId, 'Quantity:', quantity);
            
            // Show a confirmation message
            alert('Product added to cart!');
        });
        
        // Buy now functionality
        const buyNowBtn = document.querySelector('.buy-now-btn');
        buyNowBtn.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const quantity = parseInt(quantityInput.value);
            
            // In a real implementation, this would redirect to checkout page
            console.log('Buying product:', productId, 'Quantity:', quantity);
            
            // For this demo, just show an alert
            alert('Redirecting to checkout...');
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>
