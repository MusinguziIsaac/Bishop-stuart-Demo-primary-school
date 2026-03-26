<?php
/**
 * Admin Shared Header + Sidebar
 * Included by all admin pages
 */
require_once __DIR__ . '/../../config/session.php';
requireAdmin();
$adminName = $_SESSION['user_name'] ?? 'Administrator';
$adminInitial = strtoupper(substr($adminName, 0, 1));
$currentPage = basename($_SERVER['PHP_SELF'], '.php');

// Fetch counts for badges
require_once __DIR__ . '/../../config/database.php';
$db = new DatabaseClient(true);
$pendingCount = 0;
$unreadMsg    = 0;
$pendingRes = $db->select('applications', 'id', 'status=eq.pending');
$msgRes     = $db->select('messages',     'id', 'is_read=eq.false');
if (!empty($pendingRes['data'])) $pendingCount = count($pendingRes['data']);
if (!empty($msgRes['data']))     $unreadMsg    = count($msgRes['data']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title><?= $adminPageTitle ?? 'Admin' ?> | Bishop Stuart Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/admin/assets/css/admin.css">
    <link rel="icon" type="image/png" href="/assets/images/logo.png">
</head>
<body>

<!-- Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-logo">
        <img src="/assets/images/logo.png" alt="Logo">
        <div class="sidebar-logo-text">
            <div class="name">Bishop Stuart</div>
            <div class="sub">Admin Dashboard</div>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="sidebar-section">Main</div>
        <a href="/admin/index.php" class="sidebar-link <?= $currentPage === 'index' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>

        <div class="sidebar-section">Admissions</div>
        <a href="/admin/applications.php" class="sidebar-link <?= $currentPage === 'applications' ? 'active' : '' ?>">
            <i class="fas fa-file-alt"></i> Applications
            <?php if ($pendingCount > 0): ?>
                <span class="badge"><?= $pendingCount ?></span>
            <?php endif; ?>
        </a>

        <div class="sidebar-section">Content</div>
        <a href="/admin/gallery.php" class="sidebar-link <?= $currentPage === 'gallery' ? 'active' : '' ?>">
            <i class="fas fa-images"></i> Photo Gallery
        </a>
        <a href="/admin/activities.php" class="sidebar-link <?= $currentPage === 'activities' ? 'active' : '' ?>">
            <i class="fas fa-star"></i> Activities
        </a>
        <a href="/admin/announcements.php" class="sidebar-link <?= $currentPage === 'announcements' ? 'active' : '' ?>">
            <i class="fas fa-bullhorn"></i> Announcements
        </a>

        <div class="sidebar-section">Communication</div>
        <a href="/admin/messages.php" class="sidebar-link <?= $currentPage === 'messages' ? 'active' : '' ?>">
            <i class="fas fa-envelope"></i> Messages
            <?php if ($unreadMsg > 0): ?>
                <span class="badge"><?= $unreadMsg ?></span>
            <?php endif; ?>
        </a>
        <a href="/admin/newsletters.php" class="sidebar-link <?= $currentPage === 'newsletters' ? 'active' : '' ?>">
            <i class="fas fa-paper-plane"></i> Subscribers
        </a>

        <div class="sidebar-section">Users</div>
        <a href="/admin/users.php" class="sidebar-link <?= $currentPage === 'users' ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Manage Users
        </a>
    </nav>
    <div class="sidebar-footer">
        <a href="/index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View School Site</a>
        <a href="/auth/logout.php" style="color:#fca5a5;margin-top:4px;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</aside>

<!-- Main Wrapper -->
<div class="admin-main">
    <!-- Top Bar -->
    <header class="admin-topbar">
        <div class="topbar-left">
            <button class="sidebar-toggle" id="sidebarToggle" onclick="document.getElementById('adminSidebar').classList.toggle('open')">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <h1><?= $adminPageTitle ?? 'Dashboard' ?></h1>
            </div>
        </div>
        <div class="topbar-right">
            <a href="/admin/messages.php" class="topbar-btn" style="position:relative;">
                <i class="fas fa-bell"></i>
                <?php if ($unreadMsg > 0): ?>
                    <span style="position:absolute;top:-4px;right:-4px;background:red;color:#fff;width:16px;height:16px;border-radius:50%;font-size:.65rem;display:grid;place-items:center;font-weight:700;"><?= $unreadMsg ?></span>
                <?php endif; ?>
            </a>
            <div class="topbar-user">
                <div class="topbar-avatar"><?= $adminInitial ?></div>
                <div class="topbar-user-info">
                    <div class="name"><?= htmlspecialchars($adminName) ?></div>
                    <div class="role">Administrator</div>
                </div>
            </div>
        </div>
    </header>

    <!-- Content starts in each page after this include -->
