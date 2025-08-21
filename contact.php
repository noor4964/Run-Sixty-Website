<?php
// Include configuration file
require_once 'includes/config.php';

// Include header
include 'header.php';
?>

<div class="contact-container">
    <div class="contact-header">
        <h1 class="contact-title">Contact Us</h1>
    </div>
    
    <div class="contact-content">
        <div class="contact-form-container">
            <h2>Send Us a Message</h2>
            <form id="contact-form" class="contact-form" method="post" action="process-contact.php">
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Your Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone">
                </div>
                
                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Your Message</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="submit-btn">Send Message</button>
                </div>
            </form>
        </div>
        
        <div class="contact-info">
            <h2>Contact Information</h2>
            
            <div class="info-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <h3>Corporate Office</h3>
                    <p>Kuwaiti Moshjid Road, Dhali Bari, Bashundhara, Dhaka-1229</p>
                </div>
            </div>
            
            <div class="info-item">
                <i class="fas fa-phone"></i>
                <div>
                    <h3>Phone</h3>
                    <p><a href="tel:+8809613825800">09613-825800</a></p>
                </div>
            </div>
            
            <div class="info-item">
                <i class="fas fa-envelope"></i>
                <div>
                    <h3>Email</h3>
                    <p><a href="mailto:support@headgearbd.com">support@headgearbd.com</a></p>
                </div>
            </div>
            
            <div class="store-locations-mini">
                <h3>Our Stores</h3>
                
                <div class="store-mini">
                    <h4>Bashundhara City Outlet</h4>
                    <p>Shop No-38, Block C, Level 5, Bashundhara City Complex, Dhaka 1215</p>
                    <p>Fri & Sat: 11 AM – 9 PM | Sun–Thu: 11 AM – 8:30 PM</p>
                    <p>Off: Tuesday</p>
                    <p><a href="tel:+8801336046799">+880 13 3604 6799</a></p>
                </div>
                
                <div class="store-mini">
                    <h4>Jamuna Future Park Outlet</h4>
                    <p>Shop No 3A-023B, 3rd Floor, Zone A, West Court, Jamuna Future Park, Dhaka 1229</p>
                    <p>Thu–Sat: 11 AM – 10 PM | Sun–Tue: 11 AM – 9 PM</p>
                    <p>Off: Wednesday</p>
                    <p><a href="tel:+8801336046822">+880 1336 046822</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const contactForm = document.getElementById('contact-form');
        
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // In a real implementation, this would submit the form via AJAX
            // For this demo, just show a confirmation message
            alert('Thank you for your message! We will get back to you soon.');
            contactForm.reset();
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>
