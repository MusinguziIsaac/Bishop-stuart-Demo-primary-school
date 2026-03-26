<?php
$adminPageTitle = 'Newsletter Subscribers';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/admin_header.php';

$db = new DatabaseClient(true);
$flash = ''; $flashType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = sanitize($_POST['sub_id'] ?? '');
    if ($id) {
        $res = $db->delete('newsletters', 'id=eq.' . urlencode($id));
        $flash = in_array($res['status'], [200,204]) ? 'Subscriber removed.' : 'Failed to remove.';
        $flashType = in_array($res['status'], [200,204]) ? 'success' : 'error';
    }
}

$result = $db->select('newsletters', '*', 'order=created_at.desc');
$subs   = $result['data'] ?? [];
?>

<div class="admin-content">
    <?php if ($flash): ?>
        <div class="admin-alert admin-alert-<?= $flashType ?>"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
        <p style="color:var(--admin-text-muted);font-size:.88rem;">Manage your mailing list subscribers.</p>
        <button onclick="copyAllEmails()" class="btn-admin btn-admin-primary"><i class="fas fa-copy"></i> Copy All Emails</button>
    </div>

    <div class="table-card">
        <div class="table-header">
            <h3><i class="fas fa-users" style="color:var(--admin-accent)"></i> Subscribers (<?= count($subs) ?>)</h3>
            <input type="text" class="search-input" id="tableSearch" placeholder="🔍 Search emails...">
        </div>
        <div style="overflow-x:auto;">
            <table class="admin-table" id="subsTable">
                <thead><tr><th>Email Address</th><th>Linked Name</th><th>Subscribed On</th><th>Action</th></tr></thead>
                <tbody>
                    <?php if (empty($subs)): ?>
                        <tr><td colspan="4" style="text-align:center;padding:40px;color:var(--admin-text-muted);">No subscribers yet.</td></tr>
                    <?php else: foreach ($subs as $s): ?>
                        <tr>
                            <td style="font-weight:600;" class="sub-email"><?= htmlspecialchars($s['email']) ?></td>
                            <td style="color:var(--admin-text-muted);"><?= htmlspecialchars($s['name'] ?: '—') ?></td>
                            <td style="font-size:.85rem;"><?= date('d M Y, H:i', strtotime($s['created_at'])) ?></td>
                            <td>
                                <form method="POST" onsubmit="return confirm('Remove subscriber?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="sub_id" value="<?= $s['id'] ?>">
                                    <button class="btn-action btn-delete"><i class="fas fa-trash"></i> Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function copyAllEmails() {
    const emails = Array.from(document.querySelectorAll('.sub-email')).map(el => el.textContent).join(', ');
    if (emails) {
        navigator.clipboard.writeText(emails).then(() => {
            alert('Emails copied to clipboard!');
        });
    } else {
        alert('No emails to copy.');
    }
}
</script>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
