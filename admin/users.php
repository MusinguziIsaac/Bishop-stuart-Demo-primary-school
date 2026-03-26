<?php
$adminPageTitle = 'Manage Users';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/admin_header.php';

$db = new DatabaseClient(true);
$flash = ''; $flashType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_role') {
    $uid  = sanitize($_POST['user_id'] ?? '');
    $role = sanitize($_POST['role']    ?? 'parent');
    
    if ($uid && in_array($role, ['admin', 'parent'])) {
        // Prevent removing own admin rights from the UI as a safety measure
        if ($uid === $_SESSION['user_id'] && $role !== 'admin') {
            $flash = 'You cannot demote your own account.';
            $flashType = 'error';
        } else {
            $res = $db->update('profiles', ['role' => $role], 'id=eq.' . urlencode($uid));
            $flash = in_array($res['status'], [200,204]) ? "User role updated to '$role'." : 'Update failed.';
            $flashType = in_array($res['status'], [200,204]) ? 'success' : 'error';
        }
    }
}

$result = $db->select('profiles', '*', 'order=created_at.desc');
$users  = $result['data'] ?? [];
?>

<div class="admin-content">
    <?php if ($flash): ?>
        <div class="admin-alert admin-alert-<?= $flashType ?>"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>
    
    <div style="margin-bottom:24px;background:var(--admin-white);padding:16px 20px;border-radius:12px;border-left:4px solid var(--admin-sidebar);box-shadow:0 1px 4px rgba(0,0,0,.06);">
        <h4 style="margin-bottom:6px;font-size:.95rem;"><i class="fas fa-info-circle" style="color:var(--admin-accent)"></i> Role Management</h4>
        <p style="font-size:.85rem;color:var(--admin-text-muted);line-height:1.5;">Administrators have full access to the dashboard. Parents can only view their application portal. Changes take effect immediately.</p>
    </div>

    <div class="table-card">
        <div class="table-header">
            <h3><i class="fas fa-users" style="color:var(--admin-accent)"></i> User Accounts (<?= count($users) ?>)</h3>
            <input type="text" class="search-input" id="tableSearch" placeholder="🔍 Search users...">
        </div>
        <div style="overflow-x:auto;">
            <table class="admin-table">
                <thead><tr><th>User Info</th><th>Phone</th><th>Joined</th><th>Current Role</th><th>Change Role</th></tr></thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr><td colspan="5" style="text-align:center;padding:40px;color:var(--admin-text-muted);">No users found.</td></tr>
                    <?php else: foreach ($users as $u): ?>
                        <tr style="<?= $u['id'] === $_SESSION['user_id'] ? 'background:#f8fafc;' : '' ?>">
                            <td>
                                <div style="font-weight:600;display:flex;align-items:center;gap:8px;">
                                    <?= htmlspecialchars($u['full_name']) ?>
                                    <?php if ($u['id'] === $_SESSION['user_id']): ?>
                                        <span style="font-size:.65rem;background:var(--admin-sidebar);color:#fff;padding:2px 6px;border-radius:4px;">YOU</span>
                                    <?php endif; ?>
                                </div>
                                <div style="font-size:.8rem;color:var(--admin-text-muted);"><?= htmlspecialchars(empty($u['phone']) ? 'Email auth user' : 'Profile ID: '.substr($u['id'],0,8)) ?></div>
                            </td>
                            <td style="color:var(--admin-text-muted);font-size:.88rem;"><?= htmlspecialchars($u['phone'] ?: '—') ?></td>
                            <td style="font-size:.85rem;"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <span class="badge" style="background:<?= $u['role'] === 'admin' ? 'var(--admin-sidebar)' : 'var(--admin-bg)' ?>;color:<?= $u['role'] === 'admin' ? '#fff' : 'var(--admin-text)' ?>;border:1px solid var(--admin-border);">
                                    <?= ucfirst($u['role']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                                    <form method="POST" style="display:inline-flex;align-items:center;gap:8px;">
                                        <input type="hidden" name="action" value="update_role">
                                        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                        <select name="role" style="padding:4px 8px;border:1px solid var(--admin-border);border-radius:6px;font-size:.8rem;background:var(--admin-bg);">
                                            <option value="parent" <?= $u['role']==='parent'?'selected':'' ?>>Parent</option>
                                            <option value="admin"  <?= $u['role']==='admin'?'selected':'' ?>>Admin</option>
                                        </select>
                                        <button type="submit" class="btn-action btn-edit" style="padding:4px 8px;"><i class="fas fa-save"></i> Save</button>
                                    </form>
                                <?php else: ?>
                                    <span style="font-size:.8rem;color:var(--admin-text-muted);">Cannot edit self</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
