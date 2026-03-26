<?php
$adminPageTitle = 'Announcements';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/admin_header.php';

$db = new DatabaseClient(true);
$flash = ''; $flashType = 'success';

// Handle form actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = sanitize($_POST['action'] ?? '');

    if ($action === 'delete') {
        $res = $db->delete('announcements', 'id=eq.' . urlencode(sanitize($_POST['ann_id'] ?? '')));
        $flash = in_array($res['status'], [200,204]) ? 'Announcement deleted.' : 'Delete failed.';
        $flashType = in_array($res['status'], [200,204]) ? 'success' : 'error';
    } elseif (in_array($action, ['create', 'update'])) {
        $data = [
            'title'        => sanitize($_POST['title']       ?? ''),
            'content'      => sanitize($_POST['content']     ?? ''),
            'category'     => sanitize($_POST['category']    ?? 'general'),
            'is_published' => isset($_POST['is_published']),
            'updated_at'   => date('c'),
            'author_id'    => $_SESSION['user_id'] ?? null
        ];

        if ($action === 'create') {
            $res = $db->insert('announcements', $data);
            $flash = in_array($res['status'], [200,201]) ? 'Announcement published!' : 'Publish failed.';
        } else {
            $id  = sanitize($_POST['ann_id'] ?? '');
            $res = $db->update('announcements', $data, 'id=eq.' . urlencode($id));
            $flash = in_array($res['status'], [200,204]) ? 'Announcement updated!' : 'Update failed.';
        }
        $flashType = str_contains($flash, 'failed') ? 'error' : 'success';
    }
}

$result        = $db->select('announcements', '*', 'order=created_at.desc');
$announcements = $result['data'] ?? [];

// Edit mode
$editAnn = null;
if (!empty($_GET['edit'])) {
    $er = $db->select('announcements', '*', 'id=eq.' . urlencode(sanitize($_GET['edit'])));
    $editAnn = $er['data'][0] ?? null;
}
$showForm = isset($_GET['action']) && $_GET['action'] === 'new' || $editAnn;
?>

<div class="admin-content">
    <?php if ($flash): ?>
        <div class="admin-alert admin-alert-<?= $flashType ?>"><i class="fas fa-<?= $flashType==='success'?'check':'times' ?>-circle"></i> <?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
        <p style="color:var(--admin-text-muted);font-size:.88rem;">Manage news and announcements displayed on the homepage.</p>
        <?php if (!$showForm): ?>
            <a href="?action=new" class="btn-admin btn-admin-primary"><i class="fas fa-plus"></i> New Announcement</a>
        <?php endif; ?>
    </div>

    <?php if ($showForm): ?>
        <div style="margin-bottom:16px;"><a href="/admin/announcements.php" class="btn-admin btn-admin-outline"><i class="fas fa-arrow-left"></i> Back to List</a></div>
        <div class="admin-form-card" style="max-width:680px;">
            <h3 style="font-weight:700;margin-bottom:20px;">
                <i class="fas fa-<?= $editAnn ? 'edit' : 'bullhorn' ?>" style="color:var(--admin-accent)"></i>
                <?= $editAnn ? 'Edit Announcement' : 'Publish Announcement' ?>
            </h3>
            <form method="POST">
                <input type="hidden" name="action"  value="<?= $editAnn ? 'update' : 'create' ?>">
                <?php if ($editAnn): ?>
                    <input type="hidden" name="ann_id" value="<?= htmlspecialchars($editAnn['id']) ?>">
                <?php endif; ?>
                <div class="admin-form-grid">
                    <div class="admin-form-group">
                        <label>Title *</label>
                        <input type="text" name="title" required value="<?= htmlspecialchars($editAnn['title'] ?? '') ?>" placeholder="e.g. End of Term 1 2026">
                    </div>
                    <div class="admin-form-group">
                        <label>Category *</label>
                        <select name="category">
                            <?php foreach (['news'=>'News','events'=>'Events','academic'=>'Academic','general'=>'General'] as $k=>$l): ?>
                                <option value="<?= $k ?>" <?= ($editAnn['category'] ?? '') === $k ? 'selected' : '' ?>><?= $l ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="admin-form-group">
                    <label>Content *</label>
                    <textarea name="content" rows="6" required placeholder="Announcement details..."><?= htmlspecialchars($editAnn['content'] ?? '') ?></textarea>
                </div>
                <div class="admin-form-group" style="display:flex;align-items:center;gap:10px;">
                    <input type="checkbox" name="is_published" id="isActive" style="width:auto;" <?= ($editAnn['is_published'] ?? true) ? 'checked' : '' ?>>
                    <label for="isActive" style="margin:0;font-size:.88rem;">Publish to homepage</label>
                </div>
                <div style="display:flex;gap:12px;margin-top:20px;">
                    <button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-save"></i> <?= $editAnn ? 'Update' : 'Publish' ?> Announcement</button>
                    <a href="/admin/announcements.php" class="btn-admin btn-admin-outline">Cancel</a>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="table-card">
            <div class="table-header">
                <h3><i class="fas fa-bullhorn" style="color:var(--admin-accent)"></i> All Announcements</h3>
                <input type="text" class="search-input" id="tableSearch" placeholder="🔍 Search...">
            </div>
            <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead><tr><th>Title &amp; Content</th><th>Category</th><th>Posted On</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php if (empty($announcements)): ?>
                            <tr><td colspan="5" style="text-align:center;padding:40px;color:var(--admin-text-muted);">No announcements yet.</td></tr>
                        <?php else: foreach ($announcements as $a): ?>
                            <tr>
                                <td>
                                    <div style="font-weight:600;margin-bottom:4px;"><?= htmlspecialchars($a['title']) ?></div>
                                    <div style="font-size:.8rem;color:var(--admin-text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:300px;"><?= htmlspecialchars(strip_tags($a['content'])) ?></div>
                                </td>
                                <td>
                                    <?php
                                    $tColors = ['general'=>'blue','academic'=>'green','events'=>'gold','news'=>'red'];
                                    $col = $tColors[$a['category']] ?? 'gray';
                                    ?>
                                    <span class="badge" style="background:var(--admin-bg);color:var(--admin-text);border:1px solid var(--admin-border);"><i class="fas fa-circle" style="color:var(--admin-<?= $col ?>);font-size:.5rem;"></i> <?= ucfirst($a['category']) ?></span>
                                </td>
                                <td style="font-size:.85rem;"><?= date('d M Y', strtotime($a['created_at'])) ?></td>
                                <td><span style="font-size:.8rem;font-weight:600;color:<?= $a['is_published'] ? 'var(--admin-success)' : 'var(--admin-text-muted)' ?>">
                                    <?= $a['is_published'] ? 'Published' : 'Draft' ?></span></td>
                                <td style="white-space:nowrap;">
                                    <a href="?edit=<?= $a['id'] ?>" class="btn-action btn-edit"><i class="fas fa-edit"></i></a>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this announcement?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="ann_id" value="<?= $a['id'] ?>">
                                        <button type="submit" class="btn-action btn-delete"><i class="fas fa-trash"></i></button>
                                    </form>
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
