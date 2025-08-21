<?php
// Include configuration file
require_once 'includes/config.php';

// Get collection from URL
$collection = isset($_GET['collection']) ? $_GET['collection'] : '';

// Fetch products for this collection
$products = getProducts(null, $collection);

// Include header
include 'header.php';
?>

<div class="collection-container">
    <div class="collection-header">
        <h1 class="collection-title"><?php echo ucwords(str_replace('-', ' ', $collection)); ?></h1>
    </div>
    
    <?php if (count($products) > 0): ?>
        <div class="products-grid">
            <?php foreach($products as $product): ?>
                <div class="product-card">
                    <a href="product.php?id=<?php echo $product['id']; ?>">
                        <div class="product-image">
                            <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                            <?php if ($product['is_new']): ?>
                                <span class="product-badge">New</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="product-info">
                            <h3 class="product-title"><?php echo $product['name']; ?></h3>
                            <div class="product-price">
                                <?php if ($product['sale_price'] < $product['regular_price']): ?>
                                    <span class="regular-price"><?php echo formatPrice($product['regular_price']); ?></span>
                                    <span class="sale-price"><?php echo formatPrice($product['sale_price']); ?></span>
                                    <span class="discount"><?php echo calculateDiscount($product['regular_price'], $product['sale_price']); ?>% Flat</span>
                                <?php else: ?>
                                    <span class="regular-price"><?php echo formatPrice($product['regular_price']); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="no-products">
            <p>No products found in this collection.</p>
        </div>
    <?php endif; ?>
</div>

<?php
// Include footer
include 'footer.php';
?>
