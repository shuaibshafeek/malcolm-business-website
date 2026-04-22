
<?php $page_title = 'Contact'; ?>
<?php include 'includes/header.php'; ?>

<main>
    <section class="section">
        <h2 class="section-title">Get in Touch</h2>
        
        <p style="text-align: center; font-size: 1.1rem; max-width: 700px; margin: 0 auto 3rem; color: var(--text-light);">
            Thank you for considering Malcolm Lismore Photography. We'd love to hear from you! 
            Whether you have questions about our services, need a quote, or want to book a session, 
            please get in touch. We aim to respond within 24 hours.
        </p>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; max-width: 1000px; margin: 0 auto;  align-items: start;">
            <!-- Contact Form -->
            <div>
                <h3 style="margin-bottom: 2rem; color: var(--accent-color);">Send us a Message</h3>
                <form class="form-container" style="max-width: 100%; margin: 0;">
                    <div class="form-group">
                        <label for="name">Your Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone">
                    </div>

                    <div class="form-group">
                        <label for="service">Service Type *</label>
                        <select id="service" name="service" style="width: 100%; padding: 0.75rem; border: 2px solid var(--border-color); border-radius: 6px; font-family: 'Montserrat', sans-serif;" required>
                            <option value="">-- Select a Service --</option>
                            <option value="wedding">Wedding Photography</option>
                            <option value="portrait">Portrait Session</option>
                            <option value="event">Event Photography</option>
                            <option value="landscape">Landscape & Wildlife</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="date">Preferred Date</label>
                        <input type="date" id="date" name="date">
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" required placeholder="Tell us more about your photography needs..."></textarea>
                    </div>

                    <button type="submit" class="form-submit">Send Message</button>
                </form>
            </div>

            <!-- Contact Information -->
            <div>
                <h3 style="margin-bottom: 2rem; color: var(--accent-color);">Contact Information</h3>
                
                <div style="background: var(--light-bg); padding: 2rem; border-radius: 8px; margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 1rem;"><i class="fas fa-phone" style="color: var(--secondary-color); margin-right: 0.5rem;"></i>Phone</h4>
                    <p style="margin: 0; color: var(--text-light);">
                        <a href="tel:+441234567890" style="color: var(--secondary-color);">+44 (0)123 456 7890</a>
                    </p>
                </div>

                <div style="background: var(--light-bg); padding: 2rem; border-radius: 8px; margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 1rem;"><i class="fas fa-envelope" style="color: var(--secondary-color); margin-right: 0.5rem;"></i>Email</h4>
                    <p style="margin: 0; color: var(--text-light);">
                        <a href="mailto:info@malcolmphoto.com" style="color: var(--secondary-color);">info@malcolmphoto.com</a>
                    </p>
                </div>

                <div style="background: var(--light-bg); padding: 2rem; border-radius: 8px; margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 1rem;"><i class="fas fa-map-marker-alt" style="color: var(--secondary-color); margin-right: 0.5rem;"></i>Location</h4>
                    <p style="margin: 0; color: var(--text-light);">
                        North West Coast<br>Scotland
                    </p>
                </div>

                <div style="background: var(--light-bg); padding: 2rem; border-radius: 8px; margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 1rem;"><i class="fas fa-clock" style="color: var(--secondary-color); margin-right: 0.5rem;"></i>Available Hours</h4>
                    <p style="margin: 0; color: var(--text-light);">
                        Monday - Friday: 9:00 AM - 6:00 PM<br>
                        Saturday - Sunday: By Appointment<br>
                        <br>
                        <small style="color: #999;">Response within 24 hours</small>
                    </p>
                </div>

                <div style="background: linear-gradient(135deg, var(--secondary-color), #d4a574); padding: 2rem; border-radius: 8px; color: var(--primary-color); text-align: center;">
                    <h4 style="margin-bottom: 1rem; color: var(--primary-color);">Follow Us</h4>
                    <div class="social-links" style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
                        <a href="#" style="width: auto; color: var(--primary-color); font-size: 1rem;">Facebook</a>
                        <a href="#" style="width: auto; color: var(--primary-color); font-size: 1rem;">Instagram</a>
                        <a href="#" style="width: auto; color: var(--primary-color); font-size: 1rem;">Twitter</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <section style="margin-top: 4rem; padding-top: 3rem; border-top: 2px solid var(--border-color);">
            <h3 style="text-align: center; margin-bottom: 3rem; color: var(--accent-color);">Frequently Asked Questions</h3>
            
            <div style="max-width: 700px; margin: 0 auto;">
                <details style="margin-bottom: 1.5rem; padding: 1.5rem; background: var(--light-bg); border-radius: 8px; cursor: pointer;">
                    <summary style="font-weight: 600; color: var(--accent-color);">What is your turnaround time for edited photos?</summary>
                    <p style="margin-top: 1rem; color: var(--text-light);">
                        Typically 2-3 weeks for standard projects. Rush editing is available for an additional 20% fee for 5-7 business day delivery.
                    </p>
                </details>

                <details style="margin-bottom: 1.5rem; padding: 1.5rem; background: var(--light-bg); border-radius: 8px; cursor: pointer;">
                    <summary style="font-weight: 600; color: var(--accent-color);">Do you offer payment plans?</summary>
                    <p style="margin-top: 1rem; color: var(--text-light);">
                        Yes! We offer flexible payment plans for larger packages. A 50% deposit is required to secure your date, with the remainder due before the shoot.
                    </p>
                </details>

                <details style="margin-bottom: 1.5rem; padding: 1.5rem; background: var(--light-bg); border-radius: 8px; cursor: pointer;">
                    <summary style="font-weight: 600; color: var(--accent-color);">Can we customize a package?</summary>
                    <p style="margin-top: 1rem; color: var(--text-light);">
                        Absolutely! Every client is unique. Contact us with your specific needs and we'll create a tailored package that fits your requirements and budget.
                    </p>
                </details>

                <details style="margin-bottom: 1.5rem; padding: 1.5rem; background: var(--light-bg); border-radius: 8px; cursor: pointer;">
                    <summary style="font-weight: 600; color: var(--accent-color);">What's included in the photography package?</summary>
                    <p style="margin-top: 1rem; color: var(--text-light);">
                        All packages include professional photography coverage, editing and retouching, high-resolution digital files, and online gallery access. Some packages include prints and albums.
                    </p>
                </details>

                <details style="margin-bottom: 1.5rem; padding: 1.5rem; background: var(--light-bg); border-radius: 8px; cursor: pointer;">
                    <summary style="font-weight: 600; color: var(--accent-color);">Do you travel for shoots?</summary>
                    <p style="margin-top: 1rem; color: var(--text-light);">
                        Yes, we travel throughout Scotland and beyond! Travel fees may apply depending on location. Contact us to discuss your specific shoot location.
                    </p>
                </details>
            </div>
        </section>
    </section>
</main>

<?php include 'includes/footer.php'; ?>


<form action="contact.php" method="post">



<h3> </h3>
<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'malcolm_db');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form data if submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Insert data into database
    $sql = "INSERT INTO inquiries (name, email, message) VALUES ('$name', '$email', '$message')";
    if ($conn->query($sql) === TRUE) {
        echo "Your response successfully updated.";     
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

<p style="text-align:center;";>Phone: +44 1234 567 890<br>
Email: info@malcolmlismore.com <br>   
Address: North West Coast, Scotland</p>


    </main>
</body>
</html>

