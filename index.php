<?php
$pageTitle = 'Bishop Stuart Demonstration Primary School | Mbarara, Uganda';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';

// Fetch announcements & testimonials from database
$db = new DatabaseClient();
$newsResult = $db->select('announcements', '*', 'is_published=eq.true&order=created_at.desc&limit=3');
$testiResult = $db->select('testimonials', '*', 'is_active=eq.true&limit=3');
$news = $newsResult['data'] ?? [];
$testimonials = $testiResult['data'] ?? [];
?>

<!-- ===== HERO ===== -->
<section class="hero" id="home">
    <div class="hero-bg"></div>
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-star"></i> Est. 1957 · Mbarara, Western Uganda
            </div>
            <h1>We know the way, We <span>show</span> the way, we go the way.</h1>
            <p>Bishop Stuart Demonstration Primary School provides world-class primary education rooted in Christian values, academic rigor, and holistic child development.</p>
            <div class="hero-actions">
                <a href="/admissions.php" class="btn btn-gold"><i class="fas fa-pen-to-square"></i> Apply Now</a>
                <a href="/about.php"      class="btn btn-outline"><i class="fas fa-play-circle"></i> Learn More</a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="number counter" data-target="1200" data-suffix="+">1200+</div>
                    <div class="label">Students Enrolled</div>
                </div>
                <div class="hero-stat">
                    <div class="number counter" data-target="60" data-suffix="+">60+</div>
                    <div class="label">Qualified Teachers</div>
                </div>
                <div class="hero-stat">
                    <div class="number counter" data-target="67" data-suffix=" Yrs">67 Yrs</div>
                    <div class="label">Of Excellence</div>
                </div>
                <div class="hero-stat">
                    <div class="number counter" data-target="98" data-suffix="%">98%</div>
                    <div class="label">Pass Rate (2025)</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== QUICK LINKS ===== -->
<section style="background:var(--blue-dark);padding:28px 0;">
    <div class="container">
        <div style="display:flex;justify-content:center;flex-wrap:wrap;gap:12px;">
            <?php
            $quickLinks = [
                ['icon'=>'fas fa-file-alt',      'label'=>'Apply Online',     'url'=>'/admissions.php'],
                ['icon'=>'fas fa-calendar-alt',   'label'=>'School Calendar',  'url'=>'/activities.php'],
                ['icon'=>'fas fa-images',          'label'=>'Photo Gallery',   'url'=>'/gallery.php'],
                ['icon'=>'fas fa-download',        'label'=>'Download Forms',  'url'=>'/assets/docs/admission_form.pdf'],
                ['icon'=>'fas fa-phone-alt',       'label'=>'Contact Us',      'url'=>'/contact.php'],
                ['icon'=>'fas fa-user-shield',     'label'=>'Parent Portal',   'url'=>'/auth/login.php'],
            ];
            foreach ($quickLinks as $ql): ?>
                <a href="<?= $ql['url'] ?>" style="display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.1);color:#fff;padding:10px 20px;border-radius:50px;font-size:.88rem;font-weight:600;transition:var(--transition);"
                   onmouseover="this.style.background='rgba(245,158,11,.3)';this.style.color='#f59e0b'"
                   onmouseout="this.style.background='rgba(255,255,255,.1)';this.style.color='#fff'">
                    <i class="<?= $ql['icon'] ?>"></i> <?= $ql['label'] ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== ABOUT SCHOOL ===== -->
<section class="about-home" id="about">
    <div class="container">
        <div class="about-grid">
            <div class="about-image-wrap animate-on-scroll">
                <img src="/assets/images/about-school.png" alt="Students learning at Bishop Stuart Primary School">
                <div class="about-badge">
                    <div class="num">A+</div>
                    <div class="lbl">Academic Rating</div>
                </div>
            </div>
            <div class="about-text">
                <div class="tag" style="display:inline-block;background:var(--gold-light);color:var(--gold-dark);font-size:.8rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;padding:4px 14px;border-radius:50px;margin-bottom:12px;">About Our School</div>
                <h2>A Legacy of Learning Since 1957</h2>
                <p>Bishop Stuart Demonstration Primary School is one of the oldest and most prestigious primary schools in Western Uganda. Located on the scenic Bishop Stuart Hill in Mbarara, we offer a complete, nurturing education from Primary 1 through Primary 7.</p>
                <p>We combine strong academics with co-curricular activities, character formation, and community service — preparing children to thrive in Uganda and beyond.</p>
                <div class="about-features">
                    <?php
                    $features = [
                        ['icon'=>'fas fa-medal',      'title'=>'Academic Excellence', 'desc'=>'Consistently high PLE pass rates across all classes'],
                        ['icon'=>'fas fa-cross',       'title'=>'Christian Values',   'desc'=>'Faith-based education shaping moral character'],
                        ['icon'=>'fas fa-futbol',      'title'=>'Sports & Clubs',     'desc'=>'Active extra-curricular programme for all pupils'],
                        ['icon'=>'fas fa-shield-alt',  'title'=>'Safe Environment',   'desc'=>'Secure, child-friendly campus with proper supervision'],
                    ];
                    foreach ($features as $f): ?>
                        <div class="about-feature">
                            <div class="icon"><i class="<?= $f['icon'] ?>"></i></div>
                            <div><h4><?= $f['title'] ?></h4><p><?= $f['desc'] ?></p></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div style="margin-top:28px;display:flex;gap:14px;">
                    <a href="/about.php" class="btn btn-primary"><i class="fas fa-arrow-right"></i> Learn More</a>
                    <a href="/contact.php" class="btn btn-outline" style="color:var(--blue-mid);border-color:var(--blue-mid);">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== HIGHLIGHTS ===== -->
<section class="highlights">
    <div class="container">
        <div class="section-header">
            <div class="tag">Why Choose Us</div>
            <h2>Excellence in Every Dimension</h2>
            <p>We nurture the whole child — academic, spiritual, social, and physical development.</p>
        </div>
        <div class="cards-grid">
            <?php
            $highlights = [
                ['icon'=>'fas fa-book-open',     'color'=>'blue',  'title'=>'Academic Programme',   'desc'=>'Rigorous curriculum aligned with UNEB standards. P.7 pupils consistently achieve distinction grades.'],
                ['icon'=>'fas fa-pray',           'color'=>'gold',  'title'=>'Spiritual Formation',  'desc'=>'Daily devotions, scripture memory, and chapel services build godly character in every pupil.'],
                ['icon'=>'fas fa-running',        'color'=>'green', 'title'=>'Sports & Athletics',   'desc'=>'Football, netball, athletics, and swimming. We compete at district, regional, and national levels.'],
                ['icon'=>'fas fa-music',          'color'=>'blue',  'title'=>'Music, Drama & Art',   'desc'=>'A vibrant creative programme including choir, drama club, and visual arts exposure.'],
                ['icon'=>'fas fa-microscope',     'color'=>'gold',  'title'=>'Science & Technology', 'desc'=>'Hands-on science experiments and computer literacy lessons from Primary 3 onwards.'],
                ['icon'=>'fas fa-hands-helping',  'color'=>'green', 'title'=>'Community Service',    'desc'=>'Regular outreach and community projects teaching pupils empathy, leadership, and civic duty.'],
            ];
            foreach ($highlights as $h): ?>
                <div class="card animate-on-scroll">
                    <div class="card-icon <?= $h['color'] ?>"><i class="<?= $h['icon'] ?>"></i></div>
                    <h3><?= $h['title'] ?></h3>
                    <p><?= $h['desc'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== ANNOUNCEMENTS ===== -->
<section class="announcements">
    <div class="container">
        <div class="section-header">
            <div class="tag">Latest Updates</div>
            <h2>News &amp; Announcements</h2>
            <p>Stay informed with the latest news, events, and announcements from Bishop Stuart.</p>
        </div>
        <div class="news-grid">
            <?php if (!empty($news)):
                foreach ($news as $item): ?>
                    <div class="news-card animate-on-scroll">
                        <div class="news-card-img">
                            <?php if (!empty($item['image_url'])): ?>
                                <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                            <?php else: ?>
                                <i class="fas fa-newspaper"></i>
                            <?php endif; ?>
                            <span class="news-badge"><?= htmlspecialchars(ucfirst($item['category'])) ?></span>
                        </div>
                        <div class="news-body">
                            <div class="news-meta">
                                <span><i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($item['created_at'])) ?></span>
                            </div>
                            <h3><?= htmlspecialchars($item['title']) ?></h3>
                            <p><?= htmlspecialchars(substr($item['content'], 0, 120)) ?>...</p>
                        </div>
                    </div>
                <?php endforeach;
            else: ?>
                <!-- Default cards if no DB data -->
                <?php
                $defaultNews = [
                    ['category'=>'Academic',  'title'=>'Term 2 2026 Begins February 4th', 'content'=>'We welcome all pupils back for the new term. Classes resume on Monday. All pupils must report with full school uniform and required stationery.', 'date'=>'Jan 30, 2026'],
                    ['category'=>'Events',    'title'=>'Annual Sports Day – March 15th',  'content'=>'Registration for Sports Day is open. All pupils should confirm participation with class teachers. Parents are warmly invited to attend.', 'date'=>'Jan 25, 2026'],
                    ['category'=>'Academic',  'title'=>'P.7 Examination Results 2025',     'content'=>'We are proud to announce a 98% pass rate in the 2025 PLE examinations with 45 pupils achieving Division 1. Congratulations to all!', 'date'=>'Jan 10, 2026'],
                ];
                foreach ($defaultNews as $n): ?>
                    <div class="news-card animate-on-scroll">
                        <div class="news-card-img"><i class="fas fa-newspaper"></i>
                            <span class="news-badge"><?= $n['category'] ?></span>
                        </div>
                        <div class="news-body">
                            <div class="news-meta"><span><i class="fas fa-calendar"></i> <?= $n['date'] ?></span></div>
                            <h3><?= $n['title'] ?></h3>
                            <p><?= substr($n['content'], 0, 120) ?>...</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section class="testimonials">
    <div class="container">
        <div class="section-header">
            <div class="tag" style="background:rgba(245,158,11,.2);color:var(--gold)">Testimonials</div>
            <h2>What Parents Say</h2>
            <p>Hear from families who have experienced the Bishop Stuart difference.</p>
        </div>
        <div class="testimonials-slider">
            <?php if (!empty($testimonials)):
                foreach ($testimonials as $t): ?>
                    <div class="testimonial-card">
                        <div class="testimonial-stars">
                            <?php for ($i = 0; $i < (int)($t['rating'] ?? 5); $i++): ?><i class="fas fa-star"></i><?php endfor; ?>
                        </div>
                        <p class="testimonial-text">"<?= htmlspecialchars($t['content']) ?>"</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">
                                <?php if (!empty($t['image_url'])): ?>
                                    <img src="<?= htmlspecialchars($t['image_url']) ?>" alt="<?= htmlspecialchars($t['author_name']) ?>">
                                <?php else: ?><?= strtoupper(substr($t['author_name'], 0, 1)) ?><?php endif; ?>
                            </div>
                            <div class="testimonial-info">
                                <div class="name"><?= htmlspecialchars($t['author_name']) ?></div>
                                <div class="role"><?= htmlspecialchars($t['role']) ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach;
            else: ?>
                <?php foreach ([
                    ['name'=>'Mr. John Tumusiime','role'=>'Parent of P.6 Pupil','text'=>'Bishop Stuart has transformed my child. The discipline and academic standards are exceptional. We are very proud of our daughter\'s progress.'],
                    ['name'=>'Mrs. Abaasa Grace','role'=>'Parent of P.3 Pupil','text'=>'The teachers here are dedicated and caring. My son loves coming to school every day. The co-curricular activities are wonderful.'],
                    ['name'=>'Dr. Robert Byarugaba','role'=>'Community Member','text'=>'This school has been a pillar of excellence in Mbarara for decades. The values they instill in children are truly commendable.'],
                ] as $t): ?>
                    <div class="testimonial-card">
                        <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testimonial-text">"<?= $t['text'] ?>"</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar"><?= strtoupper(substr($t['name'], 0, 1)) ?></div>
                            <div class="testimonial-info">
                                <div class="name"><?= $t['name'] ?></div>
                                <div class="role"><?= $t['role'] ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===== NEWSLETTER ===== -->
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-inner">
            <div class="newsletter-text">
                <h2><i class="fas fa-envelope-open"></i> Stay Connected</h2>
                <p>Subscribe to our newsletter for school news, events, and important updates.</p>
            </div>
            <form class="newsletter-form" id="newsletterForm">
                <input type="text"  name="name"  placeholder="Your Full Name">
                <input type="email" name="email" placeholder="Your Email Address" required>
                <button type="submit" class="btn btn-gold"><i class="fas fa-paper-plane"></i> Subscribe</button>
                <div class="newsletter-msg" id="newsletterMsg"></div>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
