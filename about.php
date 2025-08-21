<?php
// Include configuration file
require_once 'includes/config.php';

// Get all collections
$collections = getCollections();

// Include header
include 'header.php';
?>

<div class="about-container">
    <div class="about-header">
        <h1 class="about-title">About Us</h1>
    </div>
    
    <div class="about-content">
        <div class="about-image">
            <img src="images/about-us.jpg" alt="About Head Gear">
        </div>
        
        <div class="about-text">
            <h2>Our Story</h2>
            <p>Head Gear is Bangladesh's premium cap brand, established with a vision to provide high-quality, stylish headwear for fashion-conscious individuals. What started as a small passion project has now grown into a beloved brand with multiple retail locations across the country.</p>
            
            <h2>Our Mission</h2>
            <p>We are dedicated to building a culture, one cap at a time. Our mission is to offer unique, well-crafted caps that allow our customers to express their individuality through fashion. With over 500 unique designs, we strive to cater to diverse tastes and preferences.</p>
            
            <h2>Quality Commitment</h2>
            <p>At Head Gear, quality is our top priority. We use premium materials and maintain strict quality control to ensure that every cap that bears our name meets the highest standards. Our caps are not just accessories; they are statements of style and craftsmanship.</p>
            
            <h2>Innovation</h2>
            <p>We are constantly innovating and expanding our collection to stay ahead of fashion trends. From classic designs to bold, contemporary styles, our diverse range ensures that there's a Head Gear cap for every occasion and personality.</p>
            
            <h2>Our Stores</h2>
            <p>Visit our flagship stores located at Bashundhara City Shopping Mall and Jamuna Future Park, two of the country's biggest shopping destinations. Experience our full range of products and get personalized assistance from our knowledgeable staff.</p>
        </div>
    </div>
</div>

<?php
// Include footer
include 'footer.php';
?>
