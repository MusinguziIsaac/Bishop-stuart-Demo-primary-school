<?php
require_once __DIR__ . '/../config/session.php';
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Bishop Stuart Demonstration Primary School - We know the way, We show the way, we go the way. Mbarara, Western Uganda.">
    <meta name="keywords" content="Bishop Stuart, Primary School, Mbarara, Uganda, Education, Admissions">
    <meta name="author" content="Bishop Stuart Demonstration Primary School">
    <meta property="og:title" content="Bishop Stuart Demonstration Primary School">
    <meta property="og:description" content="We know the way, We show the way, we go the way.">
    <meta property="og:image" content="/assets/images/hero-banner.png">
    <title><?php echo $pageTitle ?? 'Bishop Stuart Demonstration Primary School'; ?></title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="/assets/css/style.css">
    <?php if (isset($extraCSS)): ?>
        <?php foreach ($extraCSS as $css): ?>
            <link rel="stylesheet" href="<?= $css ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/assets/images/logo.png">
</head>
<body>
<!-- Flash Messages -->
<?php if ($flash): ?>
<div class="flash-message flash-<?= htmlspecialchars($flash['type']) ?>" id="flashMsg">
    <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'error' ? 'exclamation-circle' : 'info-circle') ?>"></i>
    <?= htmlspecialchars($flash['message']) ?>
    <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
</div>
<?php endif; ?>

<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="top-bar-left">
            <span><i class="fas fa-phone"></i> +256 485 420555</span>
            <span><i class="fas fa-envelope"></i> info@bishopstuart.ac.ug</span>
        </div>
        <div class="top-bar-right">
            <span><i class="fas fa-map-marker-alt"></i> Bishop Stuart Hill, Mbarara, Uganda</span>
            <?php if (isLoggedIn()): ?>
                <a href="/user/dashboard.php"><i class="fas fa-user-circle"></i> My Portal</a>
                <a href="/auth/logout.php" class="btn-sm">Logout</a>
            <?php else: ?>
                <a href="/auth/login.php">Login</a>
                <a href="/auth/register.php" class="btn-sm btn-gold">Parent Portal</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Navigation -->
<nav class="navbar" id="mainNav">
    <div class="container">
        <a href="/index.php" class="navbar-brand">
            <img src="/assets/images/logo.png" alt="Bishop Stuart Logo">
            <div class="brand-text">
                <span class="brand-name">Bishop Stuart</span>
                <span class="brand-sub">Demonstration Primary School</span>
            </div>
        </a>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
            <span></span><span></span><span></span>
        </button>
        <ul class="nav-menu" id="navMenu">
            <li><a href="/index.php" class="<?= (basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '') ?>">Home</a></li>
            <li class="has-dropdown">
                <a href="/about.php">About <i class="fas fa-chevron-down"></i></a>
                <ul class="dropdown">
                    <li><a href="/about.php#history">Our History</a></li>
                    <li><a href="/about.php#vision">Vision & Mission</a></li>
                    <li><a href="/about.php#values">Core Values</a></li>
                    <li><a href="/about.php#staff">Our Staff</a></li>
                </ul>
            </li>
            <li class="has-dropdown">
                <a href="/admissions.php">Admissions <i class="fas fa-chevron-down"></i></a>
                <ul class="dropdown">
                    <li><a href="/admissions.php">Apply Online</a></li>
                    <li><a href="/admissions.php#requirements">Requirements</a></li>
                    <li><a href="/admissions.php#fees">Fee Structure</a></li>
                    <li><a href="/assets/docs/admission_form.php" target="_blank">Download Form</a></li>
                </ul>
            </li>
            <li><a href="/activities.php">Activities</a></li>
            <li><a href="/gallery.php">Gallery</a></li>
            <li><a href="/contact.php">Contact</a></li>
        </ul>
        <a href="/admissions.php" class="nav-cta">Apply Now <i class="fas fa-arrow-right"></i></a>
    </div>
</nav>
