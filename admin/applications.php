<?php
$adminPageTitle = 'Applications';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/admin_header.php';

$db     = new DatabaseClient(true);
$flash  = '';
$flashType = 'success';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $appId  = sanitize($_POST['app_id']    ?? '');
    $status = sanitize($_POST['status']    ?? '');
    $notes  = sanitize($_POST['admin_notes'] ?? '');
    $allowed = ['approved','rejected','pending','waitlisted'];

    if ($appId && in_array($status, $allowed)) {
        $res = $db->update('applications', [
            'status'       => $status,
            'admin_notes'  => $notes,
            'updated_at'   => date('c'),
        ], 'id=eq.' . urlencode($appId));

        $flash     = in_array($res['status'], [200,204]) ? "Application status updated to '$status'." : 'Update failed. Please try again.';
        $flashType = in_array($res['status'], [200,204]) ? 'success' : 'error';
    }
}

// Filters
$filterStatus = sanitize($_GET['filter'] ?? 'all');
$filterQuery  = $filterStatus !== 'all' ? 'status=eq.' . urlencode($filterStatus) . '&' : '';
$result = $db->select('applications', '*', $filterQuery . 'order=created_at.desc');
$apps   = $result['data'] ?? [];

// View single application
$viewApp = null;
if (!empty($_GET['id'])) {
    $singleRes = $db->select('applications', '*', 'id=eq.' . urlencode(sanitize($_GET['id'])));
    $viewApp   = $singleRes['data'][0] ?? null;
}

$counts = [];
foreach (['pending','approved','rejected','waitlisted'] as $s) {
    $cRes = $db->select('applications', 'id', 'status=eq.' . $s);
    $counts[$s] = count($cRes['data'] ?? []);
}
?>

<div class="admin-content">
    <?php if ($flash): ?>
        <div class="admin-alert admin-alert-<?= $flashType ?>"><i class="fas fa-<?= $flashType === 'success' ? 'check' : 'times' ?>-circle"></i> <?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <!-- Summary tabs -->
    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:24px;">
        <?php
        $filters = ['all'=>'All','pending'=>'Pending','approved'=>'Approved','rejected'=>'Rejected','waitlisted'=>'Waitlisted'];
        $colors  = ['pending'=>'#92400e','approved'=>'#065f46','rejected'=>'#991b1b','waitlisted'=>'#1e40af','all'=>'#1a3a6b'];
        foreach ($filters as $key => $label):
            $active = $filterStatus === $key;
            $count  = $key === 'all' ? array_sum($counts) : ($counts[$key] ?? 0);
        ?>
            <a href="?filter=<?= $key ?>" style="padding:10px 18px;border-radius:8px;font-size:.85rem;font-weight:600;text-decoration:none;border:2px solid <?= $active ? $colors[$key] : 'var(--admin-border)' ?>;background:<?= $active ? $colors[$key] : 'var(--admin-white)' ?>;color:<?= $active ? '#fff' : 'var(--admin-text-muted)' ?>;">
                <?= $label ?> <span style="background:rgba(255,255,255,.25);padding:1px 7px;border-radius:50px;font-size:.75rem;"><?= $count ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if ($viewApp): ?>
        <!-- Single Application Detail View -->
        <div style="margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;">
            <a href="/admin/applications.php" class="btn-admin btn-admin-outline"><i class="fas fa-arrow-left"></i> Back to List</a>
            <button onclick="printApplication('adminAppDetail')" class="btn-admin" style="background:var(--gold);color:var(--blue-dark);border:none;font-weight:700;">
                <i class="fas fa-print"></i> Print Application Details
            </button>
        </div>
        <div style="display:grid;grid-template-columns:1.5fr 1fr;gap:24px;">
            <div class="admin-form-card" id="adminAppDetail">
                <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:20px;color:var(--admin-sidebar);">
                    <i class="fas fa-user-graduate"></i> <?= htmlspecialchars($viewApp['student_first_name'] . ' ' . $viewApp['student_last_name']) ?>
                </h3>
                <?php
                $fields = [
                    'Student Details' => [
                        'First Name'   => $viewApp['student_first_name'],
                        'Last Name'    => $viewApp['student_last_name'],
                        'Date of Birth'=> $viewApp['date_of_birth'],
                        'Gender'       => ucfirst($viewApp['gender'] ?? ''),
                        'Class Applied'=> $viewApp['class_applied'],
                        'Nationality'  => $viewApp['nationality'],
                    ],
                    'Parent / Guardian' => [
                        'Name'         => $viewApp['parent_name'],
                        'Email'        => $viewApp['parent_email'],
                        'Phone'        => $viewApp['parent_phone'],
                        'Relationship' => ucfirst($viewApp['parent_relation'] ?? ''),
                        'Address'      => $viewApp['parent_address'],
                    ],
                    'Previous School' => [
                        'School Name'  => $viewApp['previous_school'] ?: 'N/A',
                        'Class Completed'=> $viewApp['previous_class'] ?: 'N/A',
                        'Reason'       => $viewApp['reason_for_transfer'] ?: 'N/A',
                    ],
                ];
                foreach ($fields as $section => $items): ?>
                    <div style="margin-bottom:20px;">
                        <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;font-weight:700;color:var(--admin-text-muted);margin-bottom:10px;padding-bottom:6px;border-bottom:1px solid var(--admin-border);"><?= $section ?></div>
                        <?php foreach ($items as $label => $value): ?>
                            <div style="display:flex;gap:12px;margin-bottom:8px;font-size:.88rem;">
                                <span style="width:140px;flex-shrink:0;color:var(--admin-text-muted);font-weight:500;"><?= $label ?>:</span>
                                <span style="color:var(--admin-text);font-weight:600;"><?= htmlspecialchars($value ?? 'Not provided') ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>

                <!-- Documents -->
                <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;font-weight:700;color:var(--admin-text-muted);margin-bottom:10px;padding-bottom:6px;border-bottom:1px solid var(--admin-border);">Documents</div>
                <div style="display:flex;gap:12px;">
                    <?php if (!empty($viewApp['birth_cert_url'])): ?>
                        <a href="<?= htmlspecialchars($viewApp['birth_cert_url']) ?>" target="_blank" class="btn-admin btn-admin-outline"><i class="fas fa-file"></i> Birth Certificate</a>
                    <?php else: ?><span style="font-size:.85rem;color:var(--admin-text-muted);">No birth cert uploaded</span><?php endif; ?>
                    <?php if (!empty($viewApp['report_card_url'])): ?>
                        <a href="<?= htmlspecialchars($viewApp['report_card_url']) ?>" target="_blank" class="btn-admin btn-admin-outline"><i class="fas fa-file-alt"></i> Report Card</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Status Update Panel -->
            <div>
                <div class="admin-form-card" style="margin-bottom:20px;">
                    <h4 style="font-weight:700;margin-bottom:6px;">Current Status</h4>
                    <span class="badge badge-<?= $viewApp['status'] ?>" style="font-size:.85rem;padding:6px 14px;"><?= ucfirst($viewApp['status']) ?></span>
                    <div style="font-size:.8rem;color:var(--admin-text-muted);margin-top:10px;">Applied: <?= date('d M Y, H:i', strtotime($viewApp['created_at'])) ?></div>
                </div>

                <div class="admin-form-card">
                    <h4 style="font-weight:700;margin-bottom:16px;"><i class="fas fa-edit" style="color:var(--admin-accent)"></i> Update Status</h4>
                    <form method="POST">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="app_id" value="<?= htmlspecialchars($viewApp['id']) ?>">
                        <div class="admin-form-group">
                            <label>New Status</label>
                            <select name="status">
                                <?php foreach (['pending','approved','rejected','waitlisted'] as $s): ?>
                                    <option value="<?= $s ?>" <?= $viewApp['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="admin-form-group">
                            <label>Admin Notes (visible to parent)</label>
                            <textarea name="admin_notes" rows="4" placeholder="Optional message to the parent..."><?= htmlspecialchars($viewApp['admin_notes'] ?? '') ?></textarea>
                        </div>
                        <div style="display:flex;gap:10px;">
                            <button type="submit" name="status" value="approved" class="btn-admin btn-admin-primary" style="flex:1;justify-content:center;background:#065f46;">
                                <i class="fas fa-check"></i> Approve
                            </button>
                            <button type="submit" name="status" value="rejected" class="btn-admin btn-admin-danger" style="flex:1;justify-content:center;">
                                <i class="fas fa-times"></i> Reject
                            </button>
                        </div>
                        <button type="submit" class="btn-admin btn-admin-outline" style="width:100%;justify-content:center;margin-top:10px;">
                            <i class="fas fa-save"></i> Save Notes Only
                        </button>
                    </form>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- Applications Table -->
        <div class="table-card">
            <div class="table-header">
                <h3><i class="fas fa-file-alt" style="color:var(--admin-accent)"></i> Applications (<?= count($apps) ?>)</h3>
                <div class="table-actions" style="display:flex;gap:12px;align-items:center;">
                    <a href="/assets/docs/admission_form.php" target="_blank" class="btn-admin btn-admin-outline"><i class="fas fa-download"></i> Blank Form</a>
                    <input type="text" class="search-input" id="tableSearch" placeholder="🔍 Search applications...">
                </div>
            </div>
            <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead><tr>
                        <th>Student</th><th>Class</th><th>Parent</th><th>Phone</th><th>Date</th><th>Status</th><th>Actions</th>
                    </tr></thead>
                    <tbody>
                        <?php if (empty($apps)): ?>
                            <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--admin-text-muted);">No applications found.</td></tr>
                        <?php else: foreach ($apps as $app): ?>
                            <tr>
                                <td class="student-info">
                                    <div class="name"><?= htmlspecialchars($app['student_first_name'] . ' ' . $app['student_last_name']) ?></div>
                                    <div class="meta"><?= htmlspecialchars($app['nationality'] ?? '') ?></div>
                                </td>
                                <td><?= htmlspecialchars($app['class_applied']) ?></td>
                                <td class="student-info">
                                    <div class="name"><?= htmlspecialchars($app['parent_name']) ?></div>
                                    <div class="meta"><?= htmlspecialchars($app['parent_email']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($app['parent_phone']) ?></td>
                                <td style="font-size:.8rem;"><?= date('d M Y', strtotime($app['created_at'])) ?></td>
                                <td><span class="badge badge-<?= $app['status'] ?>"><?= ucfirst($app['status']) ?></span></td>
                                <td style="white-space:nowrap;">
                                    <a href="?id=<?= $app['id'] ?>" class="btn-action btn-view"><i class="fas fa-eye"></i> View</a>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action"  value="update">
                                        <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                                        <?php if ($app['status'] !== 'approved'): ?>
                                            <button type="submit" name="status" value="approved" class="btn-action btn-approve" title="Approve"><i class="fas fa-check"></i></button>
                                        <?php endif; ?>
                                        <?php if ($app['status'] !== 'rejected'): ?>
                                            <button type="submit" name="status" value="rejected" class="btn-action btn-reject"
                                                    onclick="return confirm('Reject this application?')" title="Reject"><i class="fas fa-times"></i></button>
                                        <?php endif; ?>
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

<script>
function printApplication(elementId) {
    const content = document.getElementById(elementId).innerHTML;
    const win = window.open('', '_blank');
    win.document.write(`
        <html><head><title>Print Application</title>
        <style>
            body { font-family: Arial, sans-serif; padding: 30px; line-height: 1.6; color: #333; }
            h3 { color: #1a3a6b; border-bottom: 2px solid #1a3a6b; padding-bottom: 10px; }
            .section-title { font-size: 11px; text-transform: uppercase; font-weight: bold; color: #666; margin-top: 20px; margin-bottom: 10px; border-bottom: 1px solid #ccc; padding-bottom: 5px; }
            .item-row { display: flex; margin-bottom: 8px; font-size: 13px; }
            .item-label { width: 150px; font-weight: bold; color: #555; }
            .item-value { font-weight: normal; color: #000; }
            a { display: none !important; } /* Hide doc links in print */
        </style>
        </head><body>
    `);
    
    // Quick parser to match the style format of the admin screen into clean print rows
    const parser = new DOMParser();
    const doc = parser.parseFromString(content, 'text/html');
    
    const title = doc.querySelector('h3').textContent;
    win.document.write('<h3>' + title + '</h3>');
    
    const sections = doc.querySelectorAll('div > div[style*="text-transform:uppercase"]');
    sections.forEach(sec => {
        if(sec.textContent.includes('Documents')) return; // Skip documents div
        win.document.write('<div class="section-title">' + sec.textContent + '</div>');
        
        let sibling = sec.nextElementSibling;
        while(sibling && sibling.style.display === 'flex') {
            const label = sibling.querySelector('span:nth-child(1)').textContent;
            const val = sibling.querySelector('span:nth-child(2)').textContent;
            win.document.write('<div class="item-row"><div class="item-label">' + label + '</div><div class="item-value">' + val + '</div></div>');
            sibling = sibling.nextElementSibling;
        }
    });

    win.document.write('</body></html>');
    win.document.close();
    win.focus();
    setTimeout(() => { win.print(); }, 200);
}
</script>
