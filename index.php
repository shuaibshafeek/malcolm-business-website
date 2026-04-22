
<?php $page_title = 'Home'; ?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Malcolm Lismore Photography</h1>
        <p>Capturing Scotland's Beauty & Life's Most Precious Moments</p>
        <a href="gallery.php" class="cta-button">Explore Gallery</a>
        <a href="contact.php" class="cta-button cta-button-outline">Get in Touch</a>
    </div>
</section>

<main>
    <!-- Welcome Section -->
    <section class="section">
        <h2 class="section-title">Welcome to Our Studio</h2>
        <div class="container">
            <p style="text-align: center; font-size: 1.1rem; max-width: 800px; margin: 0 auto;">
                Specializing in capturing the raw beauty of Scotland's landscapes and the essence of your most cherished moments. 
                With over a decade of experience, Malcolm Lismore combines technical expertise with artistic vision to create timeless photographs.
            </p>
        </div>
    </section>

    <!-- Services Preview Section -->
    <section class="section">
        <h2 class="section-title">Our Services</h2>
        <div class="pricing-container">
            <div class="pricing-card">
                <h4 class="pricing-title"><i class="fas fa-ring"></i> Wedding Photography</h4>
                <p>Capture every moment of your special day with elegance and artistry.</p>
                <a href="pricing.php" class="cta-button" style="display: inline-block; font-size: 0.9rem;">Learn More</a>
            </div>
            <div class="pricing-card">
                <h4 class="pricing-title"><i class="fas fa-camera"></i> Portrait Sessions</h4>
                <p>Professional portraits that showcase your personality and character.</p>
                <a href="pricing.php" class="cta-button" style="display: inline-block; font-size: 0.9rem;">Learn More</a>
            </div>
            <div class="pricing-card">
                <h4 class="pricing-title"><i class="fas fa-images"></i> Landscapes & Wildlife</h4>
                <p>Breathtaking views of Scotland's natural wonders in stunning detail.</p>
                <a href="gallery.php" class="cta-button" style="display: inline-block; font-size: 0.9rem;">View Gallery</a>
            </div>
            <div class="pricing-card">
                <h4 class="pricing-title"><i class="fas fa-champagne-glasses"></i> Event Photography</h4>
                <p>Professional coverage for your corporate events and celebrations.</p>
                <a href="pricing.php" class="cta-button" style="display: inline-block; font-size: 0.9rem;">Learn More</a>
            </div>
        </div>
    </section>

    <!-- Featured Gallery Section -->
    <section class="section">
        <h2 class="section-title">Featured Gallery</h2>
        <div class="gallery">
            <div class="gallery-item"><img src="photos/img1.jpg" alt="Scottish Landscape Photography" onerror="handleImageError(this)"></div>
            <div class="gallery-item"><img src="photos/img2.jpg" alt="Professional Portrait" onerror="handleImageError(this)"></div>
            <div class="gallery-item"><img src="photos/img3.jpg" alt="Nature & Wildlife" onerror="handleImageError(this)"></div>
            <div class="gallery-item"><img src="photos/img4.jpg" alt="Wedding Photography" onerror="handleImageError(this)"></div>
            <div class="gallery-item"><img src="photos/img5.jpeg" alt="Landscape Photography" onerror="handleImageError(this)"></div>
            <div class="gallery-item"><img src="photos/img6.jpg" alt="Professional Shoot" onerror="handleImageError(this)"></div>
        </div>
        <div class="mt-4" style="text-align: center;">
            <a href="gallery.php" class="cta-button">View Full Gallery</a>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%); color: white; text-align: center; padding: 4rem 2rem; border-radius: 12px; margin-bottom: 2rem;">
        <h2 style="color: white;">Ready to Create Something Beautiful?</h2>
        <p style="color: #e0e0e0; font-size: 1.1rem; max-width: 600px; margin: 1.5rem auto;">
            Contact us today to discuss your photography needs and get a personalized quote.
        </p>
        <a href="contact.php" class="cta-button" style="background-color: var(--secondary-color); margin-top: 1rem;">Book Your Session</a>
    </section>
</main>

<?php include 'includes/footer.php'; ?>