<?php
$pageTitle = 'Gallery | Bishop Stuart Demonstration Primary School';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';

$db = new DatabaseClient();
$result = $db->select('gallery', '*', 'order=created_at.desc');
$images = $result['data'] ?? [];
?>

<section class="page-hero">
    <div class="container">
        <h1><i class="fas fa-images"></i> Photo Gallery</h1>
        <p>Explore life at Bishop Stuart through our collection of moments and memories.</p>
        <div class="breadcrumb">
            <a href="/index.php">Home</a><i class="fas fa-chevron-right"></i><span>Gallery</span>
        </div>
    </div>
</section>

<section style="padding:70px 0;">
    <div class="container">
        <!-- Filter Tabs -->
        <div class="filter-tabs" style="margin-bottom:36px;">
            <?php foreach (['all'=>'All Photos','sports'=>'Sports','academics'=>'Academics','events'=>'Events','graduation'=>'Graduation','general'=>'General'] as $key => $label): ?>
                <button class="filter-tab <?= $key === 'all' ? 'active' : '' ?>" data-gallery="<?= $key ?>"><?= $label ?></button>
            <?php endforeach; ?>
        </div>

        <!-- Gallery Grid -->
        <div class="gallery-grid" id="galleryGrid">
            <?php if (!empty($images)):
                foreach ($images as $img): ?>
                    <div class="gallery-item animate-on-scroll" data-category="<?= htmlspecialchars($img['category']) ?>">
                        <img src="<?= htmlspecialchars($img['image_url']) ?>" alt="<?= htmlspecialchars($img['title']) ?>" loading="lazy">
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus"></i>
                            <p><?= htmlspecialchars($img['title']) ?></p>
                        </div>
                    </div>
                <?php endforeach;
            else: ?>
                <!-- Placeholder grid -->
                <?php
                $placeholders = [
                    ['cat'=>'sports',    'icon'=>'fas fa-futbol',      'label'=>'Football Training',    'bg'=>'#1e4d8c'],
                    ['cat'=>'academics', 'icon'=>'fas fa-book',        'label'=>'Classroom Session',   'bg'=>'#065f46'],
                    ['cat'=>'events',    'icon'=>'fas fa-trophy',      'label'=>'Prize Giving Day',    'bg'=>'#92400e'],
                    ['cat'=>'sports',    'icon'=>'fas fa-running',     'label'=>'Athletics Meet',      'bg'=>'#1a3a6b'],
                    ['cat'=>'general',   'icon'=>'fas fa-school',      'label'=>'School Campus',       'bg'=>'#5b21b6'],
                    ['cat'=>'academics', 'icon'=>'fas fa-microscope',  'label'=>'Science Lab',         'bg'=>'#065f46'],
                    ['cat'=>'events',    'icon'=>'fas fa-music',       'label'=>'Music Festival',      'bg'=>'#92400e'],
                    ['cat'=>'graduation','icon'=>'fas fa-graduation-cap','label'=>'Graduation 2025',  'bg'=>'#1e4d8c'],
                    ['cat'=>'sports',    'icon'=>'fas fa-basketball-ball','label'=>'Netball Team',   'bg'=>'#1a3a6b'],
                    ['cat'=>'general',   'icon'=>'fas fa-flag',        'label'=>'Assembly Morning',    'bg'=>'#5b21b6'],
                    ['cat'=>'academics', 'icon'=>'fas fa-paint-brush', 'label'=>'Art Exhibition',     'bg'=>'#065f46'],
                    ['cat'=>'events',    'icon'=>'fas fa-star',        'label'=>'Cultural Day 2025',  'bg'=>'#92400e'],
                ];
                foreach ($placeholders as $p): ?>
                    <div class="gallery-item animate-on-scroll" data-category="<?= $p['cat'] ?>" style="background:<?= $p['bg'] ?>;display:flex;align-items:center;justify-content:center;">
                        <div style="text-align:center;color:rgba(255,255,255,.7);">
                            <i class="<?= $p['icon'] ?>" style="font-size:3rem;margin-bottom:10px;display:block;"></i>
                            <span style="font-size:.9rem;"><?= $p['label'] ?></span>
                        </div>
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus"></i>
                            <p><?= $p['label'] ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true">
    <button class="lightbox-close" id="lightboxClose" aria-label="Close"><i class="fas fa-times"></i></button>
    <button class="lightbox-nav lightbox-prev" id="lightboxPrev" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
    <div style="text-align:center;">
        <img id="lightboxImg" src="" alt="Gallery Image" style="max-width:90vw;max-height:80vh;border-radius:12px;">
        <p id="lightboxCaption" style="color:rgba(255,255,255,.8);margin-top:12px;font-size:.9rem;"></p>
    </div>
    <button class="lightbox-nav lightbox-next" id="lightboxNext" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
