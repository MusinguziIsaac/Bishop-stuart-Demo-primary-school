<?php
$pageTitle = 'About Us | Bishop Stuart Demonstration Primary School';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <h1><i class="fas fa-school"></i> About Our School</h1>
        <p>Discover the history, values, and people behind Bishop Stuart Demonstration Primary School.</p>
        <div class="breadcrumb">
            <a href="/index.php">Home</a><i class="fas fa-chevron-right"></i><span>About</span>
        </div>
    </div>
</section>

<!-- History -->
<section class="about-section" id="history">
    <div class="container">
        <div class="section-header">
            <div class="tag">Our Story</div>
            <h2>A Legacy of Excellence Since 1957</h2>
            <p>Decades of service to education in Western Uganda.</p>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1.2fr;gap:60px;align-items:start;">
            <div class="animate-on-scroll">
                <img src="/assets/images/about-school.png" alt="School Building" style="border-radius:var(--radius-lg);box-shadow:var(--shadow-lg);">
                <div style="background:var(--blue-dark);color:var(--white);border-radius:var(--radius-md);padding:22px;margin-top:20px;">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;text-align:center;">
                        <?php foreach ([['1957','Year Founded'],['1200+','Students'],['60+','Teachers'],['98%','Pass Rate 2025']] as $s): ?>
                            <div><div style="font-family:var(--font-heading);font-size:1.8rem;font-weight:700;color:var(--gold);"><?= $s[0] ?></div><div style="font-size:.8rem;opacity:.75;"><?= $s[1] ?></div></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div>
                <p style="color:var(--gray-600);margin-bottom:16px;line-height:1.8;">Bishop Stuart Demonstration Primary School was founded in 1957 by the Church of Uganda under the historic Bishop Stuart University College (now Bishop Stuart University). Named after the pioneering Bishop Stuart who brought transformative education to Western Uganda, the school was established to serve as a model demonstration school for teacher trainees.</p>
                <p style="color:var(--gray-600);margin-bottom:24px;line-height:1.8;">Situated on the scenic hills of Mbarara, the school has grown from a small, mission institution into one of the finest primary schools in Western Uganda — producing generations of professionals, leaders, and community builders across the country and beyond.</p>
                <div class="timeline">
                    <?php foreach ([
                        ['1957','School Founded','Established as a demonstration school by the Church of Uganda to support teacher training in Mbarara.'],
                        ['1970','Expansion','New classroom blocks, staff quarters, and sports facilities were added to accommodate growing enrolment.'],
                        ['1985','Academic Recognition','Named one of the top primary schools in Western Uganda by the Ministry of Education.'],
                        ['2005','Infrastructure Upgrade','Major renovation of classrooms, library, ICT lab, and construction of the modern administration block.'],
                        ['2025','Continued Excellence','Achieved 98% PLE pass rate with 45 pupils attaining Division 1. Now serving 1,200+ pupils.'],
                    ] as $t): ?>
                        <div class="timeline-item">
                            <div class="year"><?= $t[0] ?></div>
                            <h3><?= $t[1] ?></h3>
                            <p><?= $t[2] ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision, Mission, Values -->
<section style="background:var(--gray-50);padding:80px 0;" id="vision">
    <div class="container">
        <div class="section-header">
            <div class="tag">Our Foundation</div>
            <h2>Vision, Mission &amp; Core Values</h2>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:30px;margin-bottom:50px;">
            <div class="card" style="border-left:5px solid var(--blue-mid);">
                <div style="font-size:2rem;margin-bottom:12px;">🎯</div>
                <h3 style="color:var(--blue-dark);font-size:1.1rem;margin-bottom:12px;">Our Vision</h3>
                <p style="font-style:italic;color:var(--gray-600);">"To be a centre of excellence in holistic primary education, producing pupils who are academically competent, morally upright, spiritually grounded, and ready to serve Uganda and the world."</p>
            </div>
            <div class="card" style="border-left:5px solid var(--gold);">
                <div style="font-size:2rem;margin-bottom:12px;">🚀</div>
                <h3 style="color:var(--blue-dark);font-size:1.1rem;margin-bottom:12px;">Our Mission</h3>
                <p style="color:var(--gray-600);">To provide quality, Christ-centred primary education through a committed and professional staff team, enabling every child to discover and fulfil their God-given potential within a safe, inclusive, and nurturing environment.</p>
            </div>
        </div>
        <div id="values" class="values-grid">
            <?php foreach ([
                ['icon'=>'fas fa-cross',         'title'=>'Christian Faith',   'desc'=>'We are rooted in Christian values, devotion, and ethical living as our guiding foundation.'],
                ['icon'=>'fas fa-medal',          'title'=>'Academic Excellence','desc'=>'We hold every pupil and teacher to the highest standards of learning and achievement.'],
                ['icon'=>'fas fa-shield-alt',     'title'=>'Integrity',         'desc'=>'Honesty, transparency, and moral uprightness in all that we do as a school community.'],
                ['icon'=>'fas fa-hands-helping',  'title'=>'Ubuntu / Community','desc'=>'"I am because we are." We celebrate community, belonging, and mutual care for one another.'],
                ['icon'=>'fas fa-user-check',     'title'=>'Responsibility',    'desc'=>'Every pupil, teacher, and parent is accountable for their role in the school community.'],
                ['icon'=>'fas fa-globe-africa',   'title'=>'African Pride',     'desc'=>'We celebrate Uganda\'s rich cultural heritage while preparing globally competitive citizens.'],
            ] as $v): ?>
                <div class="value-card animate-on-scroll">
                    <div class="icon"><i class="<?= $v['icon'] ?>"></i></div>
                    <h3><?= $v['title'] ?></h3>
                    <p><?= $v['desc'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Staff Overview -->
<section class="about-section" id="staff">
    <div class="container">
        <div class="section-header">
            <div class="tag">Our Team</div>
            <h2>Meet Our Dedicated Staff</h2>
            <p>Experienced, qualified, and passionate educators committed to every child's success.</p>
        </div>
        <div class="staff-grid">
            <?php foreach ([
                ['name'=>'Mr. David Mubiru',   'role'=>'Head Teacher',         'qual'=>'M.Ed, Makerere University'],
                ['name'=>'Ms. Grace Nakato',   'role'=>'Deputy Head Teacher',  'qual'=>'B.Ed (Primary), KIU'],
                ['name'=>'Mr. Peter Tumwine',  'role'=>'Senior Teacher, P.7',  'qual'=>'B.Ed, Mbarara University'],
                ['name'=>'Mrs. Alice Atwine',  'role'=>'Class Teacher, P.6',   'qual'=>'Dip.Ed, Shimba Teachers College'],
                ['name'=>'Mr. Samuel Baguma',  'role'=>'Sports Master',        'qual'=>'B.Sc Sport Science, MUBS'],
                ['name'=>'Ms. Jane Kyamugisha','role'=>'Music & Art Teacher',  'qual'=>'Dip.Music, Uganda Martyrs Univ.'],
                ['name'=>'Mr. Robert Byabato', 'role'=>'ICT Teacher',          'qual'=>'B.Sc Computer Science, MUST'],
                ['name'=>'Mrs. Esther Tibita', 'role'=>'Librarian',            'qual'=>'Dip.Library Studies, MUBS'],
            ] as $s): ?>
                <div class="staff-card animate-on-scroll">
                    <div class="staff-avatar"><i class="fas fa-user-tie"></i></div>
                    <div class="name"><?= $s['name'] ?></div>
                    <div class="role"><?= $s['role'] ?></div>
                    <div class="qualifications"><?= $s['qual'] ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
