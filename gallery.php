
<?php $page_title = 'Gallery'; ?>
<?php include 'includes/header.php'; ?>

<main>
    <section class="section">
        <h2 class="section-title">Photography Gallery</h2>
        <p style="text-align: center; font-size: 1.1rem; max-width: 700px; margin: 0 auto 3rem; color: var(--text-light);">
            Explore our collection of stunning photographs capturing Scotland's breathtaking landscapes, 
            precious moments, and the beauty of life's special occasions.
        </p>

        <!-- Gallery Grid -->
        <div class="gallery">
            <div class="gallery-item">
                <img src="photos/img1.jpg" alt="Scottish Highland Landscape" onerror="handleImageError(this)">
            </div>
            <div class="gallery-item">
                <img src="photos/img2.jpg" alt="Professional Portrait Photography" onerror="handleImageError(this)">
            </div>
            <div class="gallery-item">
                <img src="photos/img3.jpg" alt="Nature and Wildlife Photography" onerror="handleImageError(this)">
            </div>
            <div class="gallery-item">
                <img src="photos/img4.jpg" alt="Wedding Photography Moments" onerror="handleImageError(this)">
            </div>
            <div class="gallery-item">
                <img src="photos/img5.jpeg" alt="Landscape Photography" onerror="handleImageError(this)">
            </div>
            <div class="gallery-item">
                <img src="photos/img6.jpg" alt="Professional Photography Session" onerror="handleImageError(this)">
            </div>
            <div class="gallery-item">
                <img src="photos/img7.jpg" alt="Scenic Photography" onerror="handleImageError(this)">
            </div>
            <div class="gallery-item">
                <img src="photos/img8.jpg" alt="Wildlife Photography" onerror="handleImageError(this)">
            </div>
            <div class="gallery-item">
                <img src="photos/img9.jpg" alt="Event Photography" onerror="handleImageError(this)">
            </div>
            <div class="gallery-item">
                <img src="photos/img10.jpg" alt="Portrait Session" onerror="handleImageError(this)">
            </div>
        </div>

        <div style="text-align: center; margin-top: 4rem;">
            <h3 style="margin-bottom: 1rem;">Interested in Working Together?</h3>
            <p style="color: var(--text-light); margin-bottom: 2rem; font-size: 1.1rem;">
                These images represent a fraction of our portfolio. Let's create something beautiful together.
            </p>
            <a href="contact.php" class="cta-button">Book a Session Now</a>
            <a href="pricing.php" class="cta-button" style="margin-left: 1rem; background-color: white; border: 2px solid var(--primary-color); color: var(--primary-color);">View Pricing</a>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>



