<?php
$pageTitle = 'Contact Us | Bishop Stuart Demonstration Primary School';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';
$csrf = generateCSRF();
?>

<section class="page-hero">
    <div class="container">
        <h1><i class="fas fa-envelope"></i> Contact Us</h1>
        <p>We'd love to hear from you. Reach out with any questions, enquiries, or feedback.</p>
        <div class="breadcrumb">
            <a href="/index.php">Home</a><i class="fas fa-chevron-right"></i><span>Contact</span>
        </div>
    </div>
</section>

<section style="padding:70px 0;background:var(--gray-50);">
    <div class="container">
        <!-- Contact Cards -->
        <div class="contact-info-grid">
            <?php foreach ([
                ['icon'=>'fas fa-map-marker-alt','title'=>'Our Location', 'info'=>'Bishop Stuart Hill<br>P.O. Box 275, Mbarara<br>Western Uganda'],
                ['icon'=>'fas fa-phone',         'title'=>'Call Us',      'info'=>'+256 485 420555<br>+256 772 123456<br>Monday – Saturday'],
                ['icon'=>'fas fa-envelope',      'title'=>'Email Us',     'info'=>'info@bishopstuart.ac.ug<br>admissions@bishopstuart.ac.ug'],
                ['icon'=>'fas fa-clock',         'title'=>'Office Hours', 'info'=>'Mon – Fri: 7:30 AM – 5:00 PM<br>Saturday: 8:00 AM – 12:00 PM<br>Sunday: Closed'],
            ] as $c): ?>
                <div class="contact-info-card animate-on-scroll">
                    <div class="icon"><i class="<?= $c['icon'] ?>"></i></div>
                    <h4><?= $c['title'] ?></h4>
                    <p><?= $c['info'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Form + Map -->
        <div style="display:grid;grid-template-columns:1.2fr 1fr;gap:40px;align-items:start;">
            <!-- Contact Form -->
            <div class="form-container" style="max-width:100%;margin:0;">
                <h2 class="form-title"><i class="fas fa-paper-plane" style="color:var(--gold)"></i> Send Us a Message</h2>
                <p class="form-subtitle">Fill in the form and we'll respond within 2 working days.</p>

                <div id="contactSuccess" class="success-box" style="display:none;">
                    <i class="fas fa-check-circle"></i>
                    <h3>Message Sent Successfully!</h3>
                    <p>Thank you for reaching out. We will respond to your message within 2 working days.</p>
                </div>

                <div id="contactFormWrap">
                    <form id="contactForm" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Your Name <span class="required">*</span></label>
                                <input type="text" name="name" placeholder="John Tumusiime">
                                <div class="error-msg">Name is required.</div>
                            </div>
                            <div class="form-group">
                                <label>Email Address <span class="required">*</span></label>
                                <input type="email" name="email" placeholder="john@email.com">
                                <div class="error-msg">Valid email required.</div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" name="phone" placeholder="+256 7XX XXX XXX">
                            </div>
                            <div class="form-group">
                                <label>Subject <span class="required">*</span></label>
                                <select name="subject">
                                    <option value="">-- Select Subject --</option>
                                    <?php foreach (['Admissions Enquiry','Fees &amp; Payment','Academic Matters','Sports &amp; Activities','Complaint / Feedback','Other'] as $s): ?>
                                        <option value="<?= strip_tags($s) ?>"><?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="error-msg">Please select a subject.</div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Your Message <span class="required">*</span></label>
                            <textarea name="message" rows="5" placeholder="Write your message here..."></textarea>
                            <div class="error-msg">Message is required.</div>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>

            <!-- Map + Info -->
            <div>
                <div class="map-container" style="margin-bottom:24px;">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63834.80993527097!2d30.61867!3d-0.60724!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x19d9a4fe0c5f2555%3A0xf7bdfa4b1b2f3e1f!2sMbarara%2C%20Uganda!5e0!3m2!1sen!2sug!4v1680000000000!5m2!1sen!2sug"
                        width="100%" height="340" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <div class="card" style="background:var(--blue-dark);color:var(--white);border:none;">
                    <h3 style="color:var(--gold);margin-bottom:12px;"><i class="fas fa-directions"></i> Getting to Bishop Stuart</h3>
                    <p style="font-size:.88rem;opacity:.85;margin-bottom:12px;">We are located on Bishop Stuart Hill, off the Mbarara–Bushenyi Highway, approximately 3km from Mbarara City Centre.</p>
                    <ul style="font-size:.85rem;opacity:.8;padding-left:16px;line-height:2;">
                        <li>From Mbarara City: Take a boda-boda or taxi toward Bishop Stuart University</li>
                        <li>Look for the blue "Bishop Stuart Demo School" signpost</li>
                        <li>Free visitor parking available at the main gate</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
