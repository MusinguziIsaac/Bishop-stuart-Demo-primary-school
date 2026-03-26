<!-- Footer -->
<footer class="footer">
    <div class="footer-top">
        <div class="container">
            <div class="footer-grid">
                <!-- About School -->
                <div class="footer-col footer-about">
                    <img src="/assets/images/logo.png" alt="Bishop Stuart Logo" class="footer-logo">
                    <h3>Bishop Stuart Demonstration Primary School</h3>
                    <p>Nurturing excellence, discipline, and Christian values in every child. Building tomorrow's leaders today in the heart of Mbarara, Western Uganda.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <!-- Quick Links -->
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="/index.php"><i class="fas fa-angle-right"></i> Home</a></li>
                        <li><a href="/about.php"><i class="fas fa-angle-right"></i> About School</a></li>
                        <li><a href="/admissions.php"><i class="fas fa-angle-right"></i> Admissions</a></li>
                        <li><a href="/activities.php"><i class="fas fa-angle-right"></i> Activities</a></li>
                        <li><a href="/gallery.php"><i class="fas fa-angle-right"></i> Gallery</a></li>
                        <li><a href="/contact.php"><i class="fas fa-angle-right"></i> Contact Us</a></li>
                    </ul>
                </div>
                <!-- Contact Info -->
                <div class="footer-col">
                    <h4>Contact Information</h4>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Bishop Stuart Hill, P.O. Box 275<br>Mbarara, Western Uganda</span>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <span>+256 485 420555<br>+256 772 123456</span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span>info@bishopstuart.ac.ug<br>admissions@bishopstuart.ac.ug</span>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <span>Mon - Fri: 7:30 AM – 5:00 PM<br>Sat: 8:00 AM – 12:00 PM</span>
                        </li>
                    </ul>
                </div>
                <!-- Newsletter -->
                <div class="footer-col">
                    <h4>Newsletter</h4>
                    <p>Subscribe to receive school news, events, and announcements directly in your inbox.</p>
                    <form class="newsletter-form" id="newsletterForm">
                        <input type="text" name="name" placeholder="Your Name" required>
                        <input type="email" name="email" placeholder="Your Email Address" required>
                        <button type="submit" class="btn btn-gold">
                            <i class="fas fa-paper-plane"></i> Subscribe
                        </button>
                        <div class="newsletter-msg" id="newsletterMsg"></div>
                    </form>
                    <div class="footer-map">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.8134!2d30.6583!3d-0.6133!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sUganda+Martyrs+Cathedral+Mbarara!5e0!3m2!1sen!2sug!4v1680000000000!5m2!1sen!2sug"
                            width="100%" height="130" style="border:0;border-radius:8px;" allowfullscreen loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Bishop Stuart Demonstration Primary School. All Rights Reserved.</p>
            <p>Designed with <i class="fas fa-heart" style="color:#f59e0b"></i> in Uganda | <a href="/admin/index.php">Admin Panel</a></p>
        </div>
    </div>
</footer>

<!-- Back to Top -->
<button class="back-to-top" id="backToTop" aria-label="Back to top">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- Scripts -->
<script src="/assets/js/main.js"></script>
<?php if (isset($extraJS)): ?>
    <?php foreach ($extraJS as $js): ?>
        <script src="<?= $js ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
