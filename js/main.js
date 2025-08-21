/**
 * Main JavaScript file for Run Sixty3 Website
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
    
    // Advanced UI enhancements
    initAdvancedEffects();
    
    // Smooth scrolling for all internal links
    initSmoothScrolling();
    
    // Performance optimization - lazy loading
    initLazyLoading();
    
    // Enhanced user interaction feedback
    initInteractionFeedback();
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
    const body = document.body;
    
    if (!mobileMenuBtn || !navMenu) return;
    
    // Create mobile overlay
    const overlay = document.createElement('div');
    overlay.className = 'mobile-overlay';
    body.appendChild(overlay);
    
    // Toggle mobile menu
    function toggleMobileMenu() {
        const isActive = navMenu.classList.contains('active');
        
        if (isActive) {
            navMenu.classList.remove('active');
            mobileMenuBtn.classList.remove('active');
            overlay.classList.remove('active');
            body.style.overflow = 'auto';
        } else {
            navMenu.classList.add('active');
            mobileMenuBtn.classList.add('active');
            overlay.classList.add('active');
            body.style.overflow = 'hidden';
        }
    }
    
    // Event listeners
    mobileMenuBtn.addEventListener('click', toggleMobileMenu);
    overlay.addEventListener('click', toggleMobileMenu);
    
    // Close menu when clicking on nav links
    const navLinks = navMenu.querySelectorAll('a');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (navMenu.classList.contains('active')) {
                toggleMobileMenu();
            }
        });
    });
    
    // Enhanced mobile menu button animation
    mobileMenuBtn.innerHTML = `
        <span class="menu-line"></span>
        <span class="menu-line"></span>
        <span class="menu-line"></span>
    `;
    
    // Add CSS for mobile menu button animation
    const style = document.createElement('style');
    style.textContent = `
        .mobile-menu-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1002;
            width: 30px;
            height: 30px;
            background: rgba(0,0,0,0.8);
            border-radius: 4px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .mobile-menu-btn:hover {
            background: rgba(0,0,0,0.9);
            transform: scale(1.1);
        }
        
        .menu-line {
            display: block;
            width: 18px;
            height: 2px;
            background: white;
            margin: 4px auto;
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            transform-origin: center;
        }
        
        .mobile-menu-btn.active .menu-line:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }
        
        .mobile-menu-btn.active .menu-line:nth-child(2) {
            opacity: 0;
        }
        
        .mobile-menu-btn.active .menu-line:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -6px);
        }
    `;
    document.head.appendChild(style);
}

/**
 * Initialize product hover effects
 */
function initProductHover() {
    const products = document.querySelectorAll('.product');
    
    products.forEach(product => {
        product.addEventListener('mouseenter', function() {
            this.classList.add('hover');
        });
        
        product.addEventListener('mouseleave', function() {
            this.classList.remove('hover');
        });
    });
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
 * Compute average color from a slide's image and apply to the slider-header elements
 */
function updateHeaderBackground(slideEl) {
    const img = slideEl ? slideEl.querySelector('img') : null;
    const sliderHeader = document.querySelector('.slider-header');
    const headerActions = document.querySelector('.slider-header .header-actions');
    
    if (!img || !sliderHeader) return;

    // Ensure the image is loaded
    if (!img.complete) {
        img.addEventListener('load', () => {
            const colors = extractColorsFromImage(img);
            applyColorsToSliderHeader(colors, sliderHeader, headerActions);
        });
    } else {
        const colors = extractColorsFromImage(img);
        applyColorsToSliderHeader(colors, sliderHeader, headerActions);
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
 * Apply extracted colors to the slider header and its elements
 */
function applyColorsToSliderHeader(colors, sliderHeader, headerActions) {
    const { main, accent, isDark } = colors;
    
    // Create a gradient based on the main color with transparency
    const gradientStart = `rgba(${main.r}, ${main.g}, ${main.b}, 0.8)`;
    const gradientEnd = `rgba(${main.r}, ${main.g}, ${main.b}, 0)`;
    
    // Apply gradient to slider header
    sliderHeader.style.background = `linear-gradient(to bottom, ${gradientStart} 0%, ${gradientEnd} 100%)`;
    
    // Apply a semi-transparent accent color to header-actions
    if (headerActions) {
        // Make background color more transparent but with the accent color
        const actionsBg = `rgba(${accent.r}, ${accent.g}, ${accent.b}, 0.4)`;
        headerActions.style.backgroundColor = actionsBg;
        
        // Add backdrop-filter for better text readability
        headerActions.style.backdropFilter = 'blur(5px)';
        
        // Set the right contrast for text
        const actionLinks = headerActions.querySelectorAll('a');
        const textColor = isDark ? 'rgba(255, 255, 255, 0.9)' : 'rgba(0, 0, 0, 0.8)';
        const textShadow = isDark ? '0 1px 2px rgba(0,0,0,0.5)' : '0 1px 2px rgba(255,255,255,0.5)';
        
        actionLinks.forEach(link => {
            link.style.color = textColor;
            link.style.textShadow = textShadow;
        });
    }
    
    // Add a filter to the logo for better visibility
    const logo = sliderHeader.querySelector('.logo img');
    if (logo) {
        const filterValue = isDark ? 'drop-shadow(0 2px 4px rgba(0,0,0,0.5))' : 'brightness(0.9) drop-shadow(0 2px 4px rgba(255,255,255,0.5))';
        logo.style.filter = filterValue;
    }
}

/**
 * Apply extracted colors to the header and its elements
 * @deprecated Use applyColorsToSliderHeader instead
 */
function applyColorsToHeader(colors, header, headerActions) {
    // Redirect to the new function if we have a slider header
    const sliderHeader = document.querySelector('.slider-header');
    if (sliderHeader) {
        return applyColorsToSliderHeader(colors, sliderHeader, headerActions);
    }
    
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
 * Initialize header-actions dynamic background (for backward compatibility)
 */
function initHeaderActionsDynamicBg() {
    // Redirect to the new function
    initDynamicHeaderBackground();
}

/**
 * Update header-actions background (for backward compatibility)
 */
function updateHeaderActionsBgFromSlide(slideEl) {
    // Redirect to the new function
    updateHeaderBackground(slideEl);
}

/**
 * Initialize sticky navigation
 */
function initStickyNav() {
    const nav = document.querySelector('.main-nav');
    const slider = document.querySelector('.slider-container');
    const announcement = document.querySelector('.announcement-bar');
    
    if (!nav || !slider) return;
    
    // Get the offset position of the navbar
    const sliderHeight = slider.offsetHeight;
    const announcementHeight = announcement ? announcement.offsetHeight : 0;
    
    // When the user scrolls the page, execute the sticky function
    window.addEventListener('scroll', function() {
        const scrollY = window.scrollY || window.pageYOffset;
        
        // Add the sticky class to the navbar when you reach its scroll position
        if (scrollY > sliderHeight) {
            nav.classList.add('sticky-nav');
            document.body.style.paddingTop = nav.offsetHeight + 'px';
        } else {
            // Remove the sticky class when you leave the scroll position
            nav.classList.remove('sticky-nav');
            document.body.style.paddingTop = '0';
        }
    });
}

/**
 * Initialize advanced UI effects
 */
function initAdvancedEffects() {
    // Parallax effect for slider
    initParallaxEffect();
    
    // Enhanced hover effects
    initEnhancedHoverEffects();
    
    // Loading animations
    initLoadingAnimations();
    
    // Mouse cursor effects
    initCursorEffects();
}

/**
 * Initialize parallax scrolling effect
 */
function initParallaxEffect() {
    const slider = document.querySelector('.slider-container');
    if (!slider) return;
    
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallax = slider.querySelector('.slide.active img');
        if (parallax) {
            const speed = 0.5;
            parallax.style.transform = `translateY(${scrolled * speed}px)`;
        }
    });
}

/**
 * Initialize enhanced hover effects
 */
function initEnhancedHoverEffects() {
    // Collection links tilt effect
    const collectionLinks = document.querySelectorAll('.collection-link, .featured-link');
    
    collectionLinks.forEach(link => {
        link.addEventListener('mouseenter', function(e) {
            this.style.transform = 'translateY(-8px) rotateY(5deg)';
        });
        
        link.addEventListener('mouseleave', function(e) {
            this.style.transform = 'translateY(0) rotateY(0)';
        });
        
        link.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = (y - centerY) / 10;
            const rotateY = (centerX - x) / 10;
            
            this.style.transform = `translateY(-8px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });
    });
}

/**
 * Initialize loading animations
 */
function initLoadingAnimations() {
    // Add fade-in animation to elements as they come into view
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe elements for animation
    const animatedElements = document.querySelectorAll('.collection-link, .featured-link, .product-item');
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
}

/**
 * Initialize cursor effects
 */
function initCursorEffects() {
    // Create custom cursor
    const cursor = document.createElement('div');
    cursor.className = 'custom-cursor';
    document.body.appendChild(cursor);
    
    // Track mouse movement
    document.addEventListener('mousemove', (e) => {
        cursor.style.left = e.clientX + 'px';
        cursor.style.top = e.clientY + 'px';
    });
    
    // Add hover effects for interactive elements
    const interactiveElements = document.querySelectorAll('a, button, .slider-btn, .dot');
    interactiveElements.forEach(el => {
        el.addEventListener('mouseenter', () => cursor.classList.add('cursor-hover'));
        el.addEventListener('mouseleave', () => cursor.classList.remove('cursor-hover'));
    });
}

/**
 * Initialize smooth scrolling
 */
function initSmoothScrolling() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const targetId = link.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

/**
 * Initialize lazy loading for images
 */
function initLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

/**
 * Initialize interaction feedback
 */
function initInteractionFeedback() {
    // Add ripple effect to buttons
    const buttons = document.querySelectorAll('button, .nav-menu a, .slider-btn');
    
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple');
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
}
