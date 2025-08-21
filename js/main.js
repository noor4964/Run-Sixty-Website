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
        navMenu.classList.toggle('active');
        mobileMenuBtn.classList.toggle('active');
    });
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
    const header = document.querySelector('.site-header');
    const announcement = document.querySelector('.announcement-bar');
    
    if (!nav || !slider) return;
    
    // Get the offset position of the navbar
    const sliderHeight = slider.offsetHeight;
    const headerHeight = header ? header.offsetHeight : 0;
    const announcementHeight = announcement ? announcement.offsetHeight : 0;
    
    // When the user scrolls the page, execute the sticky function
    window.addEventListener('scroll', function() {
        const scrollY = window.scrollY || window.pageYOffset;
        
        // Add the sticky class to the navbar when you reach its scroll position
        if (scrollY > sliderHeight - headerHeight) {
            nav.classList.add('sticky');
            document.body.style.paddingTop = nav.offsetHeight + 'px';
        } else {
            // Remove the sticky class when you leave the scroll position
            nav.classList.remove('sticky');
            document.body.style.paddingTop = '0';
        }
    });
}
