<?php
$pageTitle = 'Activities | Bishop Stuart Demonstration Primary School';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';

$db = new DatabaseClient();
$result = $db->select('activities', '*', 'is_active=eq.true&order=created_at.desc');
$activities = $result['data'] ?? [];
?>

<section class="page-hero">
    <div class="container">
        <h1><i class="fas fa-star"></i> School Activities</h1>
        <p>Discover the rich co-curricular life at Bishop Stuart — shaping well-rounded, confident children.</p>
        <div class="breadcrumb">
            <a href="/index.php">Home</a><i class="fas fa-chevron-right"></i><span>Activities</span>
        </div>
    </div>
</section>

<section style="padding:70px 0;">
    <div class="container">
        <div class="filter-tabs">
            <button class="filter-tab active" data-activity="all">All Activities</button>
            <button class="filter-tab" data-activity="sports">⚽ Sports</button>
            <button class="filter-tab" data-activity="clubs">🎭 Clubs</button>
            <button class="filter-tab" data-activity="events">🌟 Events</button>
            <button class="filter-tab" data-activity="academics">📚 Academic</button>
        </div>

        <div class="cards-grid">
            <?php if (!empty($activities)):
                foreach ($activities as $a):
                    $icons = ['sports'=>'fas fa-futbol','clubs'=>'fas fa-users','events'=>'fas fa-calendar-star','academics'=>'fas fa-book-open'];
                    $icon = $icons[$a['category']] ?? 'fas fa-star';
                ?>
                    <div class="activity-card animate-on-scroll" data-category="<?= htmlspecialchars($a['category']) ?>">
                        <div class="activity-card-img">
                            <?php if (!empty($a['image_url'])): ?>
                                <img src="<?= htmlspecialchars($a['image_url']) ?>" alt="<?= htmlspecialchars($a['title']) ?>" loading="lazy">
                            <?php else: ?>
                                <i class="<?= $icon ?>"></i>
                            <?php endif; ?>
                        </div>
                        <div class="activity-card-body">
                            <span class="activity-badge badge-<?= htmlspecialchars($a['category']) ?>"><?= ucfirst($a['category']) ?></span>
                            <h3><?= htmlspecialchars($a['title']) ?></h3>
                            <p><?= htmlspecialchars($a['description']) ?></p>
                            <?php if (!empty($a['date'])): ?>
                                <div style="margin-top:10px;font-size:.8rem;color:var(--gray-500);"><i class="fas fa-calendar" style="color:var(--gold)"></i> <?= date('d M Y', strtotime($a['date'])) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach;
            else:
                $defaults = [
                    ['cat'=>'sports',   'title'=>'Football Club',       'desc'=>'Competing in Mbarara Primary Schools League. Training every Tuesday and Thursday afternoon on the main pitch.','icon'=>'fas fa-futbol'],
                    ['cat'=>'sports',   'title'=>'Netball Team',        'desc'=>'Our girls netball team has won the district championship three years running. Practices on Monday and Wednesday.','icon'=>'fas fa-circle'],
                    ['cat'=>'sports',   'title'=>'Athletics & Track',   'desc'=>'Track and field training preparing pupils for national primary schools athletics competitions held annually.','icon'=>'fas fa-running'],
                    ['cat'=>'clubs',    'title'=>'Science Club',        'desc'=>'Hands-on experiments, innovation challenges, and science fair participation. Open to Primary 4–7 pupils.','icon'=>'fas fa-microscope'],
                    ['cat'=>'clubs',    'title'=>'School Choir',        'desc'=>'Over 80 voices strong! Our choir performs at school events, church services, and regional competitions.','icon'=>'fas fa-music'],
                    ['cat'=>'clubs',    'title'=>'Debate Club',         'desc'=>'Developing oracy, critical thinking, and confidence through public speaking. Competes in district debates.','icon'=>'fas fa-comments'],
                    ['cat'=>'clubs',    'title'=>'Scouts & Guides',     'desc'=>'Character building, community service, and outdoor skills through the national scouting programme.','icon'=>'fas fa-compass'],
                    ['cat'=>'events',   'title'=>'Annual Sports Day',   'desc'=>'Whole-school athletics meet celebrated each term 2. Parents welcome. Games, relay races, and prize giving.','icon'=>'fas fa-trophy'],
                    ['cat'=>'events',   'title'=>'Prize Giving Day',    'desc'=>'End-of-year celebration recognizing academic excellence, sports awards, and leadership achievements.','icon'=>'fas fa-award'],
                    ['cat'=>'events',   'title'=>'Cultural Day',        'desc'=>'Pupils celebrate Uganda\'s rich cultural heritage through traditional music, dance, food, and costume display.','icon'=>'fas fa-globe-africa'],
                    ['cat'=>'academics','title'=>'Library Club',        'desc'=>'Encouraging a love for reading and research through guided library time, book reviews, and storytelling.','icon'=>'fas fa-book'],
                    ['cat'=>'academics','title'=>'Mathematics Olympiad','desc'=>'Competitive problem-solving for gifted mathematicians. District and national level competitions.','icon'=>'fas fa-calculator'],
                ];
                foreach ($defaults as $d): ?>
                    <div class="activity-card animate-on-scroll" data-category="<?= $d['cat'] ?>">
                        <div class="activity-card-img"><i class="<?= $d['icon'] ?>"></i></div>
                        <div class="activity-card-body">
                            <span class="activity-badge badge-<?= $d['cat'] ?>"><?= ucfirst($d['cat']) ?></span>
                            <h3><?= $d['title'] ?></h3>
                            <p><?= $d['desc'] ?></p>
                        </div>
                    </div>
                <?php endforeach;
            endif; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section style="background:var(--blue-pale);padding:60px 0;text-align:center;">
    <div class="container">
        <h2 style="font-family:var(--font-heading);color:var(--blue-dark);font-size:1.8rem;margin-bottom:12px;">Would You Like to Join Us?</h2>
        <p style="color:var(--gray-600);margin-bottom:28px;max-width:500px;margin-left:auto;margin-right:auto;">Give your child a well-rounded education. Apply for admission today.</p>
        <a href="/admissions.php" class="btn btn-primary"><i class="fas fa-pen-to-square"></i> Apply Now</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
