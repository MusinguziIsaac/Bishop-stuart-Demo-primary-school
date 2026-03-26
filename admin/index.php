<?php
$adminPageTitle = 'Dashboard';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/admin_header.php';

$db = new DatabaseClient(true);

// Fetch stats
$appRes   = $db->select('applications',  'id,status', '');
$msgRes   = $db->select('messages',      'id,is_read', '');
$galRes   = $db->select('gallery',       'id', '');
$userRes  = $db->select('users',       'id,role', '');
$newsRes  = $db->select('newsletters',   'id', '');

$apps      = $appRes['data']  ?? [];
$messages  = $msgRes['data']  ?? [];
$gallery   = $galRes['data']  ?? [];
$users     = $userRes['data'] ?? [];
$subs      = $newsRes['data'] ?? [];

$totalApps   = count($apps);
$pending     = count(array_filter($apps,    fn($a) => $a['status'] === 'pending'));
$approved    = count(array_filter($apps,    fn($a) => $a['status'] === 'approved'));
$unreadMsgs  = count(array_filter($messages,fn($m) => !$m['is_read']));

// Recent applications
$recentAppsRes = $db->select('applications', '*', 'order=created_at.desc&limit=8');
$recentApps    = $recentAppsRes['data'] ?? [];

// Recent messages
$recentMsgRes = $db->select('messages', '*', 'order=created_at.desc&limit=5');
$recentMsgs   = $recentMsgRes['data'] ?? [];
?>

<div class="admin-content">
    <p class="page-subtitle">Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>. Here's a summary of the school portal.</p>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-file-alt"></i></div>
            <div class="stat-info">
                <div class="num"><?= $totalApps ?></div>
                <div class="lbl">Total Applications</div>
                <div class="change up"><i class="fas fa-arrow-up"></i> All time</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon gold"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <div class="num"><?= $pending ?></div>
                <div class="lbl">Pending Review</div>
                <div class="change" style="color:var(--admin-warning)"><i class="fas fa-exclamation-circle"></i> Awaiting action</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <div class="num"><?= $approved ?></div>
                <div class="lbl">Approved</div>
                <div class="change up"><i class="fas fa-arrow-up"></i> This cycle</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-envelope"></i></div>
            <div class="stat-info">
                <div class="num"><?= $unreadMsgs ?></div>
                <div class="lbl">Unread Messages</div>
                <div class="change" style="color:<?= $unreadMsgs > 0 ? 'var(--admin-danger)' : 'var(--admin-success)' ?>">
                    <?= $unreadMsgs > 0 ? '<i class="fas fa-bell"></i> Needs attention' : '<i class="fas fa-check"></i> All read' ?>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fas fa-images"></i></div>
            <div class="stat-info">
                <div class="num"><?= count($gallery) ?></div>
                <div class="lbl">Gallery Images</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-users"></i></div>
            <div class="stat-info">
                <div class="num"><?= count($users) ?></div>
                <div class="lbl">Registered Users</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:28px;">
        <?php foreach ([
            ['/admin/applications.php?filter=pending','fas fa-clipboard-list','Review Pending','blue'],
            ['/admin/gallery.php?action=upload','fas fa-upload','Upload Photos','gold'],
            ['/admin/announcements.php?action=new','fas fa-bullhorn','New Announcement','green'],
            ['/admin/activities.php?action=new','fas fa-star','Add Activity','purple'],
        ] as [$url,$icon,$label,$color]): ?>
            <a href="<?= $url ?>" class="btn-admin btn-admin-primary" style="<?= $color === 'gold' ? 'background:var(--admin-accent);color:var(--admin-sidebar)' : ($color === 'green' ? 'background:#065f46' : ($color === 'purple' ? 'background:#5b21b6' : '')) ?>">
                <i class="<?= $icon ?>"></i> <?= $label ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div style="display:grid;grid-template-columns:1.8fr 1fr;gap:24px;align-items:start;">
        <!-- Recent Applications -->
        <div class="table-card">
            <div class="table-header">
                <h3><i class="fas fa-file-alt" style="color:var(--admin-accent)"></i> Recent Applications</h3>
                <a href="/admin/applications.php" class="btn-admin btn-admin-outline" style="padding:7px 14px;font-size:.8rem;">View All</a>
            </div>
            <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead><tr>
                        <th>Student</th><th>Class</th><th>Date</th><th>Status</th><th>Action</th>
                    </tr></thead>
                    <tbody>
                        <?php if (empty($recentApps)): ?>
                            <tr><td colspan="5" style="text-align:center;color:var(--admin-text-muted);padding:30px;">No applications yet</td></tr>
                        <?php else: foreach ($recentApps as $app): ?>
                            <tr>
                                <td class="student-info">
                                    <div class="name"><?= htmlspecialchars($app['student_first_name'] . ' ' . $app['student_last_name']) ?></div>
                                    <div class="meta"><?= htmlspecialchars($app['parent_name'] ?? '') ?></div>
                                </td>
                                <td><?= htmlspecialchars($app['class_applied']) ?></td>
                                <td style="font-size:.8rem;"><?= date('d M Y', strtotime($app['created_at'])) ?></td>
                                <td><span class="badge badge-<?= $app['status'] ?>"><?= ucfirst($app['status']) ?></span></td>
                                <td><a href="/admin/applications.php?id=<?= $app['id'] ?>" class="btn-action btn-view"><i class="fas fa-eye"></i> View</a></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Messages -->
        <div class="table-card">
            <div class="table-header">
                <h3><i class="fas fa-envelope" style="color:var(--admin-accent)"></i> Messages</h3>
                <a href="/admin/messages.php" class="btn-admin btn-admin-outline" style="padding:7px 14px;font-size:.8rem;">View All</a>
            </div>
            <div>
                <?php if (empty($recentMsgs)): ?>
                    <div style="text-align:center;padding:30px;color:var(--admin-text-muted);">No messages yet</div>
                <?php else: foreach ($recentMsgs as $msg): ?>
                    <div style="padding:14px 18px;border-bottom:1px solid var(--admin-border);display:flex;gap:12px;align-items:flex-start;background:<?= !$msg['is_read'] ? '#fefce8' : 'transparent' ?>">
                        <div style="width:36px;height:36px;background:var(--admin-sidebar);color:#fff;border-radius:50%;display:grid;place-items:center;font-weight:700;flex-shrink:0;font-size:.85rem;">
                            <?= strtoupper(substr($msg['name'], 0, 1)) ?>
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-weight:600;font-size:.88rem;"><?= htmlspecialchars($msg['name']) ?></div>
                            <div style="font-size:.78rem;color:var(--admin-text-muted);"><?= htmlspecialchars(substr($msg['subject'], 0, 30)) ?></div>
                            <div style="font-size:.75rem;color:var(--admin-text-muted);margin-top:2px;"><?= date('d M H:i', strtotime($msg['created_at'])) ?></div>
                        </div>
                        <?php if (!$msg['is_read']): ?>
                            <div style="width:8px;height:8px;background:var(--admin-accent);border-radius:50%;flex-shrink:0;margin-top:4px;"></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
