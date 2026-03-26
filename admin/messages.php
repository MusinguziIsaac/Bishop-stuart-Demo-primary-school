<?php
$adminPageTitle = 'Messages';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/admin_header.php';

$db = new DatabaseClient(true);
$flash = ''; $flashType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $msgId  = sanitize($_POST['msg_id'] ?? '');

    if ($action === 'mark_read' && $msgId) {
        $db->update('messages', ['is_read' => true], 'id=eq.' . urlencode($msgId));
    } elseif ($action === 'delete' && $msgId) {
        $res = $db->delete('messages', 'id=eq.' . urlencode($msgId));
        $flash = in_array($res['status'], [200,204]) ? 'Message deleted.' : 'Delete failed.';
        $flashType = in_array($res['status'], [200,204]) ? 'success' : 'error';
    }
}

$filterValue = sanitize($_GET['filter'] ?? 'all');
$filterQuery = $filterValue === 'unread' ? 'is_read=eq.false&' : '';
$result      = $db->select('messages', '*', $filterQuery . 'order=created_at.desc');
$messages    = $result['data'] ?? [];

$viewMsg = null;
if (!empty($_GET['id'])) {
    $vr = $db->select('messages', '*', 'id=eq.' . urlencode(sanitize($_GET['id'])));
    $viewMsg = $vr['data'][0] ?? null;
    if ($viewMsg && !$viewMsg['is_read']) {
        // Auto mark as read when viewed
        $db->update('messages', ['is_read' => true], 'id=eq.' . urlencode($viewMsg['id']));
        $viewMsg['is_read'] = true; // update local state
    }
}
?>

<div class="admin-content">
    <?php if ($flash): ?>
        <div class="admin-alert admin-alert-<?= $flashType ?>"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <?php if ($viewMsg): ?>
        <div style="margin-bottom:16px;"><a href="/admin/messages.php" class="btn-admin btn-admin-outline"><i class="fas fa-arrow-left"></i> Back to Messages</a></div>
        <div class="admin-form-card" style="max-width:800px;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:24px;border-bottom:1px solid var(--admin-border);padding-bottom:16px;">
                <div>
                    <h2 style="font-size:1.4rem;font-weight:700;margin-bottom:6px;"><?= htmlspecialchars($viewMsg['subject']) ?></h2>
                    <div style="display:flex;gap:16px;color:var(--admin-text-muted);font-size:.88rem;">
                        <span><i class="fas fa-user" style="color:var(--admin-accent)"></i> <?= htmlspecialchars($viewMsg['name']) ?></span>
                        <span><i class="fas fa-envelope" style="color:var(--admin-sidebar)"></i> <a href="mailto:<?= htmlspecialchars($viewMsg['email']) ?>" style="color:inherit;"><?= htmlspecialchars($viewMsg['email']) ?></a></span>
                        <?php if (!empty($viewMsg['phone'])): ?>
                            <span><i class="fas fa-phone" style="color:var(--admin-sidebar)"></i> <?= htmlspecialchars($viewMsg['phone']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:.82rem;color:var(--admin-text-muted);margin-bottom:8px;"><?= date('l, d M Y - H:i', strtotime($viewMsg['created_at'])) ?></div>
                    <form method="POST" onsubmit="return confirm('Delete this message?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="msg_id" value="<?= htmlspecialchars($viewMsg['id']) ?>">
                        <button class="btn-admin btn-admin-danger" style="padding:6px 12px;font-size:.8rem;"><i class="fas fa-trash"></i> Delete</button>
                    </form>
                </div>
            </div>
            <div style="font-size:1.05rem;line-height:1.7;color:var(--admin-text);white-space:pre-wrap;"><?= htmlspecialchars($viewMsg['message']) ?></div>
            
            <div style="margin-top:40px;padding-top:20px;border-top:1px solid var(--admin-border);">
                <a href="mailto:<?= htmlspecialchars($viewMsg['email']) ?>?subject=Re: <?= urlencode($viewMsg['subject']) ?>" class="btn-admin btn-admin-primary">
                    <i class="fas fa-reply"></i> Reply via Email
                </a>
            </div>
        </div>

    <?php else: ?>
        <div style="display:flex;gap:12px;margin-bottom:24px;">
            <a href="?filter=all" class="btn-admin <?= $filterValue==='all'?'btn-admin-primary':'btn-admin-outline' ?>">All Messages</a>
            <a href="?filter=unread" class="btn-admin <?= $filterValue==='unread'?'btn-admin-primary':'btn-admin-outline' ?>">Unread</a>
        </div>

        <div class="table-card">
            <div class="table-header">
                <h3><i class="fas fa-inbox" style="color:var(--admin-accent)"></i> Inbox</h3>
            </div>
            <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead><tr><th>Sender</th><th>Subject / Snippet</th><th>Date</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php if (empty($messages)): ?>
                            <tr><td colspan="4" style="text-align:center;padding:40px;color:var(--admin-text-muted);">Inbox is empty.</td></tr>
                        <?php else: foreach ($messages as $m): ?>
                            <tr style="<?= !$m['is_read'] ? 'background:#fefce8;font-weight:600;' : '' ?>">
                                <td>
                                    <div style="color:var(--admin-text);"><?= htmlspecialchars($m['name']) ?></div>
                                    <div style="font-size:.8rem;color:var(--admin-text-muted);font-weight:400;"><?= htmlspecialchars($m['email']) ?></div>
                                </td>
                                <td>
                                    <div style="margin-bottom:4px;color:var(--admin-sidebar);"><?= htmlspecialchars($m['subject']) ?></div>
                                    <div style="font-size:.8rem;color:var(--admin-text-muted);font-weight:400;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:300px;"><?= htmlspecialchars($m['message']) ?></div>
                                </td>
                                <td style="font-size:.82rem;font-weight:400;"><?= date('d M, H:i', strtotime($m['created_at'])) ?></td>
                                <td style="white-space:nowrap;font-weight:400;">
                                    <a href="?id=<?= $m['id'] ?>" class="btn-action <?= !$m['is_read'] ? 'btn-edit' : 'btn-view' ?>">
                                        <?= !$m['is_read'] ? '<i class="fas fa-envelope-open-text"></i> Read' : '<i class="fas fa-eye"></i> View' ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
