/**
 * Main JavaScript file for HeadGear Website Clone
 */

document.addEventListener('DOMContentLoaded', function() {
    // Banner Slider functionality
    initSlider();
    
    // Mobile menu toggle
    initMobileMenu();
    
    // Product hover effects
    initProductHover();
    
    // Sticky navigation
    initStickyNav();
    
    // Dynamic header background based on banner image
    initDynamicHeaderBackground();
});

/**
 * Initialize the main banner slider
 */
function initSlider() {
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    
    if (!slides.length) return;
    
    let currentSlide = 0;
    
    // Set up automatic slideshow
    let slideInterval = setInterval(nextSlide, 5000);
    
    // Next slide function
    function nextSlide() {
        goToSlide((currentSlide + 1) % slides.length);
    }
    
    // Previous slide function
    function prevSlide() {
        goToSlide((currentSlide - 1 + slides.length) % slides.length);
    }
    
    // Go to specific slide
    function goToSlide(n) {
        // Remove active class from current slide and dot
        slides[currentSlide].classList.remove('active');
        dots[currentSlide].classList.remove('active');
        
        // Update current slide index
        currentSlide = n;
        
        // Add active class to new slide and dot
        slides[currentSlide].classList.add('active');
        dots[currentSlide].classList.add('active');
        // Update header background
        updateHeaderBackground(slides[currentSlide]);
    }
    
    // Event listeners for buttons and dots
    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            clearInterval(slideInterval);
            prevSlide();
            slideInterval = setInterval(nextSlide, 5000);
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            clearInterval(slideInterval);
            nextSlide();
            slideInterval = setInterval(nextSlide, 5000);
        });
    }
    
    // Add click event for each dot
    dots.forEach((dot, index) => {
        dot.addEventListener('click', function() {
            clearInterval(slideInterval);
            goToSlide(index);
            slideInterval = setInterval(nextSlide, 5000);
        });
    });

    // Initial header background from first active slide
    updateHeaderBackground(slides[currentSlide]);
}

/**
 * Initialize mobile menu functionality
 */
function initMobileMenu() {
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const navMenu = document.querySelector('.nav-menu');
    
    if (!mobileMenuBtn || !navMenu) return;
    
    mobileMenuBtn.addEventListener('click', function() {
        navMenu.style.display = navMenu.style.display === 'flex' ? 'none' : 'flex';
    });
    
    // Hide menu on window resize (if switching from mobile to desktop)
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            navMenu.style.display = '';
        }
    });
}

/**
 * Initialize product hover effects
 */
function initProductHover() {
    const productCards = document.querySelectorAll('.product-card');
    
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
    });
}

/**
 * Add to cart functionality
 */
function addToCart(productId) {
    // In a real implementation, this would send an AJAX request to a server
    console.log('Adding product to cart:', productId);
    
    // Show a confirmation message
    alert('Product added to cart!');
}

/**
 * Buy now functionality
 */
function buyNow(productId) {
    // In a real implementation, this would redirect to checkout page
    console.log('Buying product:', productId);
    
    // Redirect to checkout page
    // window.location.href = 'checkout.php';
    
    // For this demo, just show an alert
    alert('Redirecting to checkout...');
}

/**
 * Initialize dynamic background for the entire header based on current slide image
 */
function initDynamicHeaderBackground() {
    const activeSlide = document.querySelector('.slide.active');
    if (activeSlide) {
        updateHeaderBackground(activeSlide);
    }
}

/**
 * Compute average color from a slide's image and apply to the site-header background
 */
function updateHeaderBackground(slideEl) {
    const img = slideEl ? slideEl.querySelector('img') : null;
    const header = document.querySelector('.site-header');
    const headerActions = document.querySelector('.header-actions');
    if (!img || !header) return;

    // Ensure the image is loaded
    if (!img.complete) {
        img.addEventListener('load', () => {
            const colors = extractColorsFromImage(img);
            applyColorsToHeader(colors, header, headerActions);
        });
    } else {
        const colors = extractColorsFromImage(img);
        applyColorsToHeader(colors, header, headerActions);
    }
}

/**
 * Extract dominant and accent colors from an image
 */
function extractColorsFromImage(img) {
    try {
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        const sampleSize = 30; // downsample for speed
        canvas.width = sampleSize;
        canvas.height = sampleSize;

        // Draw the image scaled down
        ctx.drawImage(img, 0, 0, sampleSize, sampleSize);
        const imageData = ctx.getImageData(0, 0, sampleSize, sampleSize);
        const data = imageData.data;

        // Sample the dominant color from the whole image
        let rMain = 0, gMain = 0, bMain = 0, countMain = 0;
        // Sample the accent color from the top-right quadrant (often contains distinctive elements)
        let rAccent = 0, gAccent = 0, bAccent = 0, countAccent = 0;
        
        const xMid = Math.floor(sampleSize * 0.65);
        const yMid = Math.floor(sampleSize * 0.5);
        
        for (let y = 0; y < sampleSize; y++) {
            for (let x = 0; x < sampleSize; x++) {
                const idx = (y * sampleSize + x) * 4;
                const a = data[idx + 3];
                if (a < 125) continue; // Skip transparent pixels
                
                // Count for main color (all pixels)
                rMain += data[idx];
                gMain += data[idx + 1];
                bMain += data[idx + 2];
                countMain++;
                
                // Count for accent color (top-right quadrant)
                if (x >= xMid && y < yMid) {
                    rAccent += data[idx];
                    gAccent += data[idx + 1];
                    bAccent += data[idx + 2];
                    countAccent++;
                }
            }
        }
        
        // If we couldn't get accent color, use main color
        if (countAccent < 10) {
            rAccent = rMain;
            gAccent = gMain;
            bAccent = bMain;
            countAccent = countMain;
        }
        
        const mainColor = {
            r: Math.round(rMain / countMain),
            g: Math.round(gMain / countMain),
            b: Math.round(bMain / countMain)
        };
        
        const accentColor = {
            r: Math.round(rAccent / countAccent),
            g: Math.round(gAccent / countAccent),
            b: Math.round(bAccent / countAccent)
        };
        
        // Calculate brightness to adjust for dark/light images
        const brightness = (mainColor.r * 299 + mainColor.g * 587 + mainColor.b * 114) / 1000;
        
        return {
            main: mainColor,
            accent: accentColor,
            isDark: brightness < 128
        };
    } catch (e) {
        console.error('Error extracting colors:', e);
        return {
            main: { r: 30, g: 30, b: 30 },
            accent: { r: 255, g: 102, b: 0 },
            isDark: true
        };
    }
}

/**
 * Apply extracted colors to the header and its elements
 */
function applyColorsToHeader(colors, header, headerActions) {
    const { main, accent, isDark } = colors;
    
    // Create a slightly darkened version of the main color for better contrast
    const darkenFactor = isDark ? 0.8 : 0.7; // Darken less if already dark
    const darkenedMain = {
        r: Math.round(main.r * darkenFactor),
        g: Math.round(main.g * darkenFactor),
        b: Math.round(main.b * darkenFactor)
    };
    
    // Apply main color to header with a gradient overlay for depth
    const gradientColor = `rgba(${darkenedMain.r}, ${darkenedMain.g}, ${darkenedMain.b}, 0.95)`;
    const baseColor = `rgba(${main.r}, ${main.g}, ${main.b}, 0.9)`;
    header.style.background = `linear-gradient(to bottom, ${gradientColor}, ${baseColor})`;
    
    // Apply a semi-transparent accent color to header-actions for contrast
    if (headerActions) {
        headerActions.style.backgroundColor = `rgba(${accent.r}, ${accent.g}, ${accent.b}, 0.35)`;
    }
    
    // Adjust text color based on background brightness
    const textColor = isDark ? 'white' : 'black';
    header.style.color = textColor;
    
    // Apply subtle text shadow for better readability
    const textShadowColor = isDark ? 'rgba(0,0,0,0.5)' : 'rgba(255,255,255,0.5)';
    header.style.textShadow = `0 1px 1px ${textShadowColor}`;
}

/**
 * Initialize dynamic background for header-actions based on current slide image
 * @deprecated Use initDynamicHeaderBackground instead
 */
function initHeaderActionsDynamicBg() {
    const activeSlide = document.querySelector('.slide.active');
    if (activeSlide) {
        updateHeaderBackground(activeSlide);
    }
}

/**
 * Compute average color from a slide's image and apply to .header-actions background
 * @deprecated Use updateHeaderBackground instead
 */
function updateHeaderActionsBgFromSlide(slideEl) {
    // Redirect to the new function for backward compatibility
    updateHeaderBackground(slideEl);
}

/**
 * Set contrasting icon color class based on background luminance
 * @param {HTMLElement} headerActions - The header actions container element
 * @param {number} r - Red component (0-255)
 * @param {number} g - Green component (0-255)
 * @param {number} b - Blue component (0-255)
 */
function setContrastingIconColor(headerActions, r, g, b) {
    if (!headerActions) return;
    
    // Calculate luminance
    const luminance = (0.299 * r + 0.587 * g + 0.114 * b);
    headerActions.classList.remove('header-actions--light', 'header-actions--dark');
    
    // Add appropriate class based on luminance
    if (luminance < 140) {
        headerActions.classList.add('header-actions--light');
    } else {
        headerActions.classList.add('header-actions--dark');
    }
}

/**
 * Initialize sticky navigation
 */
function initStickyNav() {
    const nav = document.querySelector('.main-nav');
    const slider = document.querySelector('.slider-container');
    const header = document.querySelector('.site-header');
    const announcement = document.querySelector('.announcement-bar');
    
    if (!nav || !slider) return;
    
    // Get the original height of the navigation
    const navHeight = nav.offsetHeight;
    let isSticky = false;
    
    // Calculate the total scroll threshold (slider + announcement + header height)
    // We're using getBoundingClientRect().bottom to get the exact position where the slider ends
    function getScrollThreshold() {
        return slider.getBoundingClientRect().bottom + window.scrollY;
    }
    
    // Create a placeholder element to prevent content jump
    const placeholder = document.createElement('div');
    placeholder.style.height = navHeight + 'px';
    placeholder.style.display = 'none';
    nav.parentNode.insertBefore(placeholder, nav.nextSibling);
    
    window.addEventListener('scroll', function() {
        const scrollThreshold = getScrollThreshold();
        
        if (window.scrollY >= scrollThreshold) {
            if (!isSticky) {
                // Show the placeholder to prevent content jump
                placeholder.style.display = 'block';
                nav.classList.add('sticky-nav');
                isSticky = true;
            }
        } else {
            if (isSticky) {
                // Hide the placeholder
                placeholder.style.display = 'none';
                nav.classList.remove('sticky-nav');
                isSticky = false;
            }
        }
    });
    
    // Update on window resize
    window.addEventListener('resize', function() {
        if (isSticky) {
            placeholder.style.height = navHeight + 'px';
        }
    });
}
