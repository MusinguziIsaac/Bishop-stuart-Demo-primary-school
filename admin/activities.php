<?php
$adminPageTitle = 'Activities';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/admin_header.php';

$db = new DatabaseClient(true);
$flash = ''; $flashType = 'success';

// Handle form actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = sanitize($_POST['action'] ?? '');

    if ($action === 'delete') {
        $res = $db->delete('activities', 'id=eq.' . urlencode(sanitize($_POST['act_id'] ?? '')));
        $flash = in_array($res['status'], [200,204]) ? 'Activity deleted.' : 'Delete failed.';
        $flashType = in_array($res['status'], [200,204]) ? 'success' : 'error';

    } elseif (in_array($action, ['create', 'update'])) {
        $data = [
            'title'       => sanitize($_POST['title']       ?? ''),
            'description' => sanitize($_POST['description'] ?? ''),
            'category'    => sanitize($_POST['category']    ?? 'general'),
            'date'        => sanitize($_POST['date']        ?? '') ?: null,
            'is_active'   => isset($_POST['is_active']),
            'updated_at'  => date('c'),
        ];

        // Optional image upload
        if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $val = validateUpload($_FILES['image'], ALLOWED_IMAGE_TYPES);
            if ($val['valid']) {
                $fname  = generateFileName($_FILES['image']['name']);
                $lpath  = __DIR__ . '/../uploads/gallery/' . $fname;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $lpath)) {
                    $sRes = $db->uploadFile('activities', $fname, $lpath, $val['mime']);
                    $data['image_url'] = $sRes['url'] ?? '/uploads/gallery/' . $fname;
                }
            }
        }

        if ($action === 'create') {
            $res = $db->insert('activities', $data);
            $flash = in_array($res['status'], [200,201]) ? 'Activity created!' : 'Create failed.';
        } else {
            $id  = sanitize($_POST['act_id'] ?? '');
            $res = $db->update('activities', $data, 'id=eq.' . urlencode($id));
            $flash = in_array($res['status'], [200,204]) ? 'Activity updated!' : 'Update failed.';
        }
        $flashType = str_contains($flash, 'failed') ? 'error' : 'success';
    }
}

$result     = $db->select('activities', '*', 'order=created_at.desc');
$activities = $result['data'] ?? [];

// Edit mode
$editActivity = null;
if (!empty($_GET['edit'])) {
    $er = $db->select('activities', '*', 'id=eq.' . urlencode(sanitize($_GET['edit'])));
    $editActivity = $er['data'][0] ?? null;
}
$showForm = isset($_GET['action']) && $_GET['action'] === 'new' || $editActivity;
?>

<div class="admin-content">
    <?php if ($flash): ?>
        <div class="admin-alert admin-alert-<?= $flashType ?>"><i class="fas fa-<?= $flashType==='success'?'check':'times' ?>-circle"></i> <?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
        <div>
            <p style="color:var(--admin-text-muted);font-size:.88rem;"><?= count($activities) ?> activities configured</p>
        </div>
        <?php if (!$showForm): ?>
            <a href="?action=new" class="btn-admin btn-admin-primary"><i class="fas fa-plus"></i> Add Activity</a>
        <?php endif; ?>
    </div>

    <?php if ($showForm): ?>
        <!-- Create / Edit Form -->
        <div style="margin-bottom:16px;"><a href="/admin/activities.php" class="btn-admin btn-admin-outline"><i class="fas fa-arrow-left"></i> Back to List</a></div>
        <div class="admin-form-card" style="max-width:680px;">
            <h3 style="font-weight:700;margin-bottom:20px;">
                <i class="fas fa-<?= $editActivity ? 'edit' : 'plus' ?>" style="color:var(--admin-accent)"></i>
                <?= $editActivity ? 'Edit Activity' : 'New Activity' ?>
            </h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action"  value="<?= $editActivity ? 'update' : 'create' ?>">
                <?php if ($editActivity): ?>
                    <input type="hidden" name="act_id" value="<?= htmlspecialchars($editActivity['id']) ?>">
                <?php endif; ?>
                <div class="admin-form-grid">
                    <div class="admin-form-group">
                        <label>Title *</label>
                        <input type="text" name="title" required value="<?= htmlspecialchars($editActivity['title'] ?? '') ?>">
                    </div>
                    <div class="admin-form-group">
                        <label>Category *</label>
                        <select name="category">
                            <?php foreach (['sports'=>'Sports','clubs'=>'Clubs','events'=>'Events','academics'=>'Academics'] as $k=>$l): ?>
                                <option value="<?= $k ?>" <?= ($editActivity['category'] ?? '') === $k ? 'selected' : '' ?>><?= $l ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="admin-form-group">
                    <label>Description *</label>
                    <textarea name="description" rows="4" required><?= htmlspecialchars($editActivity['description'] ?? '') ?></textarea>
                </div>
                <div class="admin-form-grid">
                    <div class="admin-form-group">
                        <label>Date (optional)</label>
                        <input type="date" name="date" value="<?= htmlspecialchars($editActivity['date'] ?? '') ?>">
                    </div>
                    <div class="admin-form-group">
                        <label>Activity Image (optional)</label>
                        <input type="file" name="image" accept="image/*">
                        <?php if (!empty($editActivity['image_url'])): ?>
                            <div style="font-size:.75rem;color:var(--admin-text-muted);margin-top:4px;">Current image set. Upload new to replace.</div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="admin-form-group" style="display:flex;align-items:center;gap:10px;">
                    <input type="checkbox" name="is_active" id="isActive" style="width:auto;" <?= ($editActivity['is_active'] ?? true) ? 'checked' : '' ?>>
                    <label for="isActive" style="margin:0;font-size:.88rem;">Show on public website</label>
                </div>
                <div style="display:flex;gap:12px;margin-top:20px;">
                    <button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-save"></i> <?= $editActivity ? 'Update' : 'Create' ?> Activity</button>
                    <a href="/admin/activities.php" class="btn-admin btn-admin-outline">Cancel</a>
                </div>
            </form>
        </div>

    <?php else: ?>
        <!-- Activities Table -->
        <div class="table-card">
            <div class="table-header">
                <h3><i class="fas fa-star" style="color:var(--admin-accent)"></i> All Activities</h3>
                <input type="text" class="search-input" id="tableSearch" placeholder="🔍 Search...">
            </div>
            <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead><tr><th>Title</th><th>Category</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php if (empty($activities)): ?>
                            <tr><td colspan="5" style="text-align:center;padding:40px;color:var(--admin-text-muted);">No activities yet. <a href="?action=new">Add one.</a></td></tr>
                        <?php else: foreach ($activities as $a): ?>
                            <tr>
                                <td style="font-weight:600;"><?= htmlspecialchars($a['title']) ?></td>
                                <td><span class="badge badge-<?= $a['category'] === 'sports' ? 'approved' : ($a['category'] === 'events' ? 'pending' : 'waitlisted') ?>"><?= ucfirst($a['category']) ?></span></td>
                                <td style="font-size:.82rem;"><?= !empty($a['date']) ? date('d M Y', strtotime($a['date'])) : '—' ?></td>
                                <td><span style="font-size:.8rem;font-weight:600;color:<?= $a['is_active'] ? 'var(--admin-success)' : 'var(--admin-danger)' ?>">
                                    <i class="fas fa-circle" style="font-size:.5rem;vertical-align:middle;"></i> <?= $a['is_active'] ? 'Active' : 'Hidden' ?></span>
                                </td>
                                <td style="white-space:nowrap;">
                                    <a href="?edit=<?= $a['id'] ?>" class="btn-action btn-edit"><i class="fas fa-edit"></i> Edit</a>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this activity?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="act_id" value="<?= $a['id'] ?>">
                                        <button type="submit" class="btn-action btn-delete"><i class="fas fa-trash"></i> Delete</button>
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
