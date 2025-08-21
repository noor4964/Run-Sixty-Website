/**
 * Enhanced Product Sections UI/UX
 */
document.addEventListener('DOMContentLoaded', function() {
    // Initialize staggered animations for featured products
    initFeaturedAnimations('.featured-section .featured-card');
    
    // Initialize hover effects for all product cards
    initFeaturedHoverEffects();
    
    // Initialize quick view functionality
    initQuickView();
    
    // Create magnifier elements for product images
    createMagnifiers();
    
    // Add direct event listeners to all quick view buttons
    initQuickViewButtons();
});

/**
 * Initialize quick view buttons with direct event listeners
 */
function initQuickViewButtons() {
    const quickViewButtons = document.querySelectorAll('.btn-quick-view');
    
    quickViewButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            showQuickView(productId);
        });
    });
}

/**
 * Create magnifier elements for all product images
 */
function createMagnifiers() {
    const productImages = document.querySelectorAll('.featured-card .product-image');
    
    productImages.forEach(imageContainer => {
        // Create magnifier element
        const magnifier = document.createElement('div');
        magnifier.className = 'magnifier';
        imageContainer.appendChild(magnifier);
        
        // Add event listeners for magnifier movement
        imageContainer.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            magnifier.style.left = `${x}px`;
            magnifier.style.top = `${y}px`;
            magnifier.style.opacity = '1';
        });
        
        imageContainer.addEventListener('mouseleave', function() {
            magnifier.style.opacity = '0';
        });
    });
}

/**
 * Initialize staggered animations for products
 * @param {string} selector - CSS selector for the products to animate
 */
function initFeaturedAnimations(selector = '.featured-card') {
    // Set up intersection observer for scroll-triggered animations
    const options = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };
    
    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Add animation class when product comes into view
                entry.target.classList.add('animate');
                // Stop observing after animation is triggered
                observer.unobserve(entry.target);
            }
        });
    }, options);
    
    // Observe all product cards in each section
    const productCards = document.querySelectorAll(selector);
    productCards.forEach((card, index) => {
        // Set custom animation delay based on index
        card.style.animationDelay = `${index * 0.1}s`;
        observer.observe(card);
    });
}

/**
 * Initialize enhanced hover effects for featured products
 */
function initFeaturedHoverEffects() {
    const productCards = document.querySelectorAll('.featured-card');
    
    productCards.forEach(card => {
        // Get the product image container
        const imageContainer = card.querySelector('.product-image');
        const productImage = imageContainer.querySelector('img');
        
        // Advanced image hover effect with magnification
        imageContainer.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left; // x position within the element
            const y = e.clientY - rect.top; // y position within the element
            
            // Calculate position as a percentage
            const xPercent = ((x / rect.width) * 100).toFixed(2);
            const yPercent = ((y / rect.height) * 100).toFixed(2);
            
            // Move the image in the opposite direction of the mouse
            // to create a parallax effect with focal point at cursor
            productImage.style.transformOrigin = `${xPercent}% ${yPercent}%`;
            
            // Dynamically adjust the magnifier position
            const magnifier = this.querySelector('::before');
            if (magnifier) {
                magnifier.style.left = `${x}px`;
                magnifier.style.top = `${y}px`;
                magnifier.style.transform = 'translate(-50%, -50%)';
            }
        });
        
        // Reset image position on mouse leave
        imageContainer.addEventListener('mouseleave', function() {
            productImage.style.transformOrigin = 'center center';
        });
        
        // 3D tilt effect on hover
        card.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left; // x position within the element
            const y = e.clientY - rect.top; // y position within the element
            
            const xRotation = ((y - rect.height / 2) / rect.height) * 10;
            const yRotation = ((x - rect.width / 2) / rect.width) * -10;
            
            this.style.transform = `perspective(1000px) rotateX(${xRotation}deg) rotateY(${yRotation}deg) scale3d(1.05, 1.05, 1.05)`;
        });
        
        // Reset transform on mouse leave
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
        });
        
        // Add ripple effect to buttons
        const buttons = card.querySelectorAll('.btn-add-to-cart, .btn-quick-view');
        buttons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.width = ripple.style.height = `${size}px`;
                ripple.style.left = `${x}px`;
                ripple.style.top = `${y}px`;
                ripple.classList.add('ripple');
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
                
                // Handle add to cart functionality
                if (this.classList.contains('btn-add-to-cart')) {
                    addToCart(this.getAttribute('data-product-id'));
                }
                
                // Handle quick view functionality
                if (this.classList.contains('btn-quick-view')) {
                    showQuickView(this.getAttribute('data-product-id'));
                }
            });
        });
    });
}

/**
 * Initialize quick view modal functionality
 */
function initQuickView() {
    // Create modal container if it doesn't exist
    let quickViewModal = document.getElementById('quickViewModal');
    
    if (!quickViewModal) {
        quickViewModal = document.createElement('div');
        quickViewModal.id = 'quickViewModal';
        quickViewModal.className = 'quick-view-modal';
        quickViewModal.innerHTML = `
            <div class="quick-view-content">
                <span class="close-modal">&times;</span>
                <div class="product-quick-view"></div>
            </div>
        `;
        document.body.appendChild(quickViewModal);
        
        // Add event listener to close button
        const closeBtn = quickViewModal.querySelector('.close-modal');
        closeBtn.addEventListener('click', () => {
            quickViewModal.classList.remove('active');
        });
        
        // Close modal when clicking outside content
        quickViewModal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('active');
            }
        });
    }
}

/**
 * Show quick view modal with product details
 * @param {string} productId - The ID of the product to display
 */
function showQuickView(productId) {
    const modal = document.getElementById('quickViewModal');
    const contentContainer = modal.querySelector('.product-quick-view');
    
    // Show loading spinner
    contentContainer.innerHTML = '<div class="loading-spinner"></div>';
    modal.classList.add('active');
    
    // In a real implementation, you would fetch product data via AJAX using fetch API
    // For example:
    // fetch(`/api/products/${productId}`)
    //     .then(response => response.json())
    //     .then(data => {
    //         // Display product data
    //         displayProductData(data, contentContainer, productId);
    //     })
    //     .catch(error => {
    //         console.error('Error fetching product data:', error);
    //         contentContainer.innerHTML = '<p class="error">Unable to load product details. Please try again later.</p>';
    //     });
    
    // For demo purposes, we'll simulate a network request
    setTimeout(() => {
        try {
            // Find the product card either by data-product-id attribute or by the quick-view button
            const productCard = 
                document.querySelector(`.btn-quick-view[data-product-id="${productId}"]`)?.closest('.product-card') ||
                document.querySelector(`.product-card[data-product-id="${productId}"]`);
            
            if (!productCard) {
                throw new Error('Product card not found');
            }
            
            // Extract product information from the card
            const productName = productCard.querySelector('.product-name').textContent;
            const productImage = productCard.querySelector('.product-image img').src;
            const productPrice = productCard.querySelector('.sale-price') 
                ? productCard.querySelector('.sale-price').textContent 
                : productCard.querySelector('.regular-price').textContent;
            
            // Get the discount badge text if it exists
            const discountBadge = productCard.querySelector('.discount-badge');
            const discountText = discountBadge ? discountBadge.textContent : '';
            
            // Populate modal with product data
            contentContainer.innerHTML = `
                <div class="quick-view-grid">
                    <div class="quick-view-image">
                        <img src="${productImage}" alt="${productName}">
                        ${discountBadge ? `<div class="product-badge discount-badge">${discountText}</div>` : ''}
                    </div>
                    <div class="quick-view-details">
                        <h2>${productName}</h2>
                        <div class="quick-view-price">${productPrice}</div>
                        <div class="product-rating">
                            <span class="stars">★★★★<span class="half-star">★</span></span>
                            <span class="rating-count">(4.5/5)</span>
                        </div>
                        <p class="quick-view-description">Experience premium quality and unmatched comfort with our exclusive Run Sixty3 collection. This product features advanced materials and innovative design for optimal performance.</p>
                        <div class="quick-view-actions">
                            <div class="quantity-selector">
                                <button class="qty-btn minus">-</button>
                                <input type="number" value="1" min="1" max="10">
                                <button class="qty-btn plus">+</button>
                            </div>
                            <button class="btn-primary add-to-cart-btn" data-product-id="${productId}">ADD TO CART</button>
                        </div>
                        <div class="quick-view-meta">
                            <p><strong>SKU:</strong> RS3-${productId}</p>
                            <p><strong>Categories:</strong> Premium, Headgear</p>
                            <p><strong>Tags:</strong> Athletic, Premium, Featured</p>
                            <p><strong>Availability:</strong> <span class="in-stock">In Stock</span></p>
                        </div>
                    </div>
                </div>
            `;
            
            // Initialize quantity selector
            initializeQuantityControls(contentContainer, productId, modal);
            
        } catch (error) {
            console.error('Error displaying product data:', error);
            contentContainer.innerHTML = `
                <div class="error-container">
                    <p class="error-message">Unable to load product details. Please try again later.</p>
                    <button class="btn-primary" onclick="document.getElementById('quickViewModal').classList.remove('active')">Close</button>
                </div>
            `;
        }
    }, 700);
}

/**
 * Initialize quantity controls in the quick view modal
 * @param {Element} container - The container element
 * @param {string} productId - The product ID
 * @param {Element} modal - The modal element
 */
function initializeQuantityControls(container, productId, modal) {
    const qtyInput = container.querySelector('.quantity-selector input');
    const minusBtn = container.querySelector('.qty-btn.minus');
    const plusBtn = container.querySelector('.qty-btn.plus');
    
    // Ensure input only accepts numbers
    qtyInput.addEventListener('input', function() {
        let value = parseInt(this.value);
        if (isNaN(value) || value < 1) {
            this.value = 1;
        } else if (value > 10) {
            this.value = 10;
        }
    });
    
    // Minus button functionality
    minusBtn.addEventListener('click', () => {
        const currentValue = parseInt(qtyInput.value);
        if (currentValue > 1) {
            qtyInput.value = currentValue - 1;
        }
    });
    
    // Plus button functionality
    plusBtn.addEventListener('click', () => {
        const currentValue = parseInt(qtyInput.value);
        if (currentValue < 10) {
            qtyInput.value = currentValue + 1;
        }
    });
    
    // Add to cart button
    const addToCartBtn = container.querySelector('.add-to-cart-btn');
    addToCartBtn.addEventListener('click', () => {
        const quantity = parseInt(qtyInput.value);
        addToCart(productId, quantity);
        modal.classList.remove('active');
    });
}

/**
 * Add product to cart with animation
 * @param {string} productId - The ID of the product to add
 * @param {number} quantity - The quantity to add (default: 1)
 */
function addToCart(productId, quantity = 1) {
    // Find the product card
    const productCard = document.querySelector(`.product-card[data-product-id="${productId}"]`) || 
                        document.querySelector(`.btn-add-to-cart[data-product-id="${productId}"]`).closest('.product-card');
    
    if (!productCard) return;
    
    // Get product info
    const productName = productCard.querySelector('.product-name').textContent;
    const productImage = productCard.querySelector('.product-image img').src;
    
    // Create flying image effect
    const flyingImg = document.createElement('img');
    flyingImg.src = productImage;
    flyingImg.className = 'flying-image';
    
    // Position at the product card
    const rect = productCard.getBoundingClientRect();
    flyingImg.style.width = '100px';
    flyingImg.style.height = '100px';
    flyingImg.style.position = 'fixed';
    flyingImg.style.top = `${rect.top + rect.height/2 - 50}px`;
    flyingImg.style.left = `${rect.left + rect.width/2 - 50}px`;
    flyingImg.style.opacity = '1';
    flyingImg.style.borderRadius = '50%';
    flyingImg.style.objectFit = 'cover';
    flyingImg.style.zIndex = '9999';
    flyingImg.style.boxShadow = '0 5px 20px rgba(0,0,0,0.2)';
    flyingImg.style.transition = 'all 1s cubic-bezier(0.19, 1, 0.22, 1)';
    
    document.body.appendChild(flyingImg);
    
    // Get cart icon position
    const cartIcon = document.querySelector('.cart-icon');
    const cartRect = cartIcon.getBoundingClientRect();
    
    // After a small delay, animate the image to cart
    setTimeout(() => {
        flyingImg.style.top = `${cartRect.top + cartRect.height/2 - 20}px`;
        flyingImg.style.left = `${cartRect.left + cartRect.width/2 - 20}px`;
        flyingImg.style.width = '40px';
        flyingImg.style.height = '40px';
        flyingImg.style.opacity = '0.5';
    }, 100);
    
    // Remove the flying image after animation completes
    setTimeout(() => {
        document.body.removeChild(flyingImg);
        
        // Animate cart icon
        cartIcon.classList.add('bounce');
        setTimeout(() => {
            cartIcon.classList.remove('bounce');
        }, 500);
        
        // Show success message
        showNotification(`${productName} added to cart!`);
    }, 1000);
    
    console.log(`Added ${quantity} of product ID ${productId} to cart`);
}

/**
 * Show a temporary notification message
 * @param {string} message - The message to display
 */
function showNotification(message) {
    // Create notification element if it doesn't exist
    let notification = document.getElementById('cart-notification');
    
    if (!notification) {
        notification = document.createElement('div');
        notification.id = 'cart-notification';
        notification.className = 'cart-notification';
        document.body.appendChild(notification);
    }
    
    // Set message and show notification
    notification.textContent = message;
    notification.classList.add('active');
    
    // Hide notification after delay
    setTimeout(() => {
        notification.classList.remove('active');
    }, 3000);
}
