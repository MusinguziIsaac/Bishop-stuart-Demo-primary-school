<?php
$pageTitle = 'My Application Portal | Bishop Stuart';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
requireLogin('/auth/login.php');

$db     = new DatabaseClient(true);
$apps   = $db->select('applications', '*', 'user_id=eq.' . urlencode($_SESSION['user_id']) . '&order=created_at.desc');
$myApps = $apps['data'] ?? [];

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <h1><i class="fas fa-user-circle"></i> Parent Portal</h1>
        <p>Welcome back, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>. Track and review your child's application status below.</p>
        <div class="breadcrumb">
            <a href="/index.php">Home</a><i class="fas fa-chevron-right"></i><span>My Portal</span>
        </div>
    </div>
</section>

<section style="padding:60px 0;background:var(--gray-50);">
    <div class="container">

        <!-- Top bar -->
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;flex-wrap:wrap;gap:12px;">
            <h2 style="font-family:var(--font-heading);color:var(--blue-dark);font-size:1.5rem;">
                <i class="fas fa-file-alt" style="color:var(--gold)"></i> My Applications
                <span style="font-size:.85rem;color:var(--gray-500);font-weight:400;font-family:var(--font-body);margin-left:8px;">(<?= count($myApps) ?> total)</span>
            </h2>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="/assets/docs/admission_form.php" target="_blank" class="btn btn-outline">
                    <i class="fas fa-download"></i> Download Blank Form
                </a>
                <a href="/admissions.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> New Application
                </a>
            </div>
        </div>

        <?php if (empty($myApps)): ?>
            <div style="text-align:center;padding:60px;background:var(--white);border-radius:var(--radius-lg);box-shadow:var(--shadow-sm);">
                <i class="fas fa-folder-open" style="font-size:3rem;color:var(--gray-300);margin-bottom:16px;display:block;"></i>
                <h3 style="color:var(--gray-600);margin-bottom:8px;">No Applications Yet</h3>
                <p style="color:var(--gray-500);margin-bottom:20px;">You haven't submitted any applications. Apply now to join the Bishop Stuart family.</p>
                <a href="/admissions.php" class="btn btn-primary"><i class="fas fa-pen-to-square"></i> Apply Now</a>
            </div>
        <?php else: ?>
            <div style="display:grid;gap:16px;">
                <?php foreach ($myApps as $idx => $app):
                    $statusColors = [
                        'pending'    => ['bg'=>'#fef3c7','color'=>'#92400e','icon'=>'fas fa-clock'],
                        'approved'   => ['bg'=>'#d1fae5','color'=>'#065f46','icon'=>'fas fa-check-circle'],
                        'rejected'   => ['bg'=>'#fee2e2','color'=>'#991b1b','icon'=>'fas fa-times-circle'],
                        'waitlisted' => ['bg'=>'#dbeafe','color'=>'#1e40af','icon'=>'fas fa-hourglass-half'],
                    ];
                    $sc  = $statusColors[$app['status']] ?? $statusColors['pending'];
                    $mid = 'modal_' . $idx;
                ?>
                <div style="background:var(--white);border-radius:var(--radius-lg);box-shadow:var(--shadow-sm);border:1px solid var(--gray-200);padding:24px;">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;">
                        <div style="flex:1;min-width:200px;">
                            <h3 style="color:var(--blue-dark);font-size:1.1rem;margin-bottom:4px;">
                                <?= htmlspecialchars($app['student_first_name'] . ' ' . $app['student_last_name']) ?>
                            </h3>
                            <div style="font-size:.85rem;color:var(--gray-600);display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
                                <span><i class="fas fa-graduation-cap" style="color:var(--gold)"></i> <?= htmlspecialchars($app['class_applied']) ?></span>
                                <span><i class="fas fa-calendar" style="color:var(--gold)"></i> Applied: <?= date('d M Y', strtotime($app['created_at'])) ?></span>
                                <?php if (!empty($app['parent_email'])): ?>
                                <span><i class="fas fa-envelope" style="color:var(--gold)"></i> <?= htmlspecialchars($app['parent_email']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                            <div style="background:<?= $sc['bg'] ?>;color:<?= $sc['color'] ?>;padding:8px 18px;border-radius:50px;font-size:.82rem;font-weight:700;display:flex;align-items:center;gap:6px;">
                                <i class="<?= $sc['icon'] ?>"></i> <?= ucfirst($app['status']) ?>
                            </div>
                            <!-- View Details Button -->
                            <button onclick="openModal('<?= $mid ?>')"
                                style="background:var(--blue-pale);color:var(--blue-mid);border:1.5px solid var(--blue-light);padding:8px 16px;border-radius:var(--radius-sm);font-size:.82rem;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:6px;transition:all .2s;"
                                onmouseover="this.style.background='var(--blue-mid)';this.style.color='#fff';"
                                onmouseout="this.style.background='var(--blue-pale)';this.style.color='var(--blue-mid)';">
                                <i class="fas fa-eye"></i> View Full Application
                            </button>
                        </div>
                    </div>

                    <?php if (!empty($app['admin_notes']) && $app['status'] !== 'pending'): ?>
                    <div style="margin-top:14px;background:var(--gray-50);border-left:4px solid var(--blue-mid);padding:12px 16px;border-radius:0 var(--radius-sm) var(--radius-sm) 0;font-size:.88rem;color:var(--gray-700);">
                        <strong>Admin Note:</strong> <?= htmlspecialchars($app['admin_notes']) ?>
                    </div>
                    <?php endif; ?>

                    <?php if ($app['status'] === 'approved'): ?>
                    <div style="margin-top:14px;background:#d1fae5;border-radius:var(--radius-sm);padding:12px 16px;font-size:.88rem;color:#065f46;">
                        <i class="fas fa-check-circle"></i> <strong>Congratulations!</strong> Your child's application has been approved. Please visit the school to complete registration and pay fees. Bring this confirmation and original documents.
                    </div>
                    <?php endif; ?>
                </div>

                <!-- ====== APPLICATION DETAIL MODAL ====== -->
                <div id="<?= $mid ?>" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:9999;overflow-y:auto;padding:20px;" onclick="if(event.target===this)closeModal('<?= $mid ?>')">
                    <div style="background:#fff;max-width:760px;margin:0 auto;border-radius:16px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.3);">

                        <!-- Modal Header -->
                        <div style="background:var(--blue-dark);color:#fff;padding:20px 28px;display:flex;justify-content:space-between;align-items:center;">
                            <div>
                                <h3 style="font-size:1.15rem;margin-bottom:2px;"><i class="fas fa-file-alt" style="color:var(--gold)"></i> Application Detail</h3>
                                <p style="font-size:.82rem;opacity:.75;">Submitted on <?= date('d F Y \a\t H:i', strtotime($app['created_at'])) ?></p>
                            </div>
                            <div style="display:flex;gap:10px;align-items:center;">
                                <span style="background:<?= $sc['bg'] ?>;color:<?= $sc['color'] ?>;padding:5px 14px;border-radius:50px;font-size:.78rem;font-weight:700;">
                                    <i class="<?= $sc['icon'] ?>"></i> <?= ucfirst($app['status']) ?>
                                </span>
                                <button onclick="closeModal('<?= $mid ?>')" style="background:rgba(255,255,255,.15);color:#fff;border:none;width:34px;height:34px;border-radius:50%;cursor:pointer;font-size:1rem;display:flex;align-items:center;justify-content:center;">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Modal Body -->
                        <div style="padding:28px;font-size:.9rem;line-height:1.7;">

                            <!-- Print Button -->
                            <div style="text-align:right;margin-bottom:20px;">
                                <button onclick="printApplication('<?= $mid ?>')" style="background:var(--gold);color:var(--blue-dark);border:none;padding:8px 20px;border-radius:var(--radius-sm);font-weight:700;cursor:pointer;">
                                    <i class="fas fa-print"></i> Print Application
                                </button>
                            </div>

                            <!-- Student Info -->
                            <div style="background:var(--blue-pale);border-radius:var(--radius-md);padding:16px 20px;margin-bottom:20px;">
                                <h4 style="color:var(--blue-dark);font-size:.9rem;font-weight:700;margin-bottom:12px;display:flex;align-items:center;gap:8px;"><i class="fas fa-child" style="color:var(--gold)"></i> Student Information</h4>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                    <?php $fields = [
                                        'Full Name'    => $app['student_first_name'] . ' ' . $app['student_last_name'],
                                        'Date of Birth'=> !empty($app['date_of_birth']) ? date('d M Y', strtotime($app['date_of_birth'])) : '—',
                                        'Gender'       => ucfirst($app['gender'] ?? '—'),
                                        'Nationality'  => $app['nationality'] ?? '—',
                                        'Class Applied'=> $app['class_applied'],
                                    ];
                                    foreach ($fields as $label => $val): ?>
                                    <div>
                                        <div style="font-size:.75rem;color:var(--gray-500);font-weight:600;text-transform:uppercase;letter-spacing:.5px;"><?= $label ?></div>
                                        <div style="color:var(--blue-dark);font-weight:500;"><?= htmlspecialchars($val) ?></div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Parent Info -->
                            <div style="background:var(--gray-50);border-radius:var(--radius-md);padding:16px 20px;margin-bottom:20px;border:1px solid var(--gray-200);">
                                <h4 style="color:var(--blue-dark);font-size:.9rem;font-weight:700;margin-bottom:12px;display:flex;align-items:center;gap:8px;"><i class="fas fa-users" style="color:var(--gold)"></i> Parent / Guardian Information</h4>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                    <?php $pfields = [
                                        'Full Name'    => $app['parent_name'],
                                        'Relationship' => ucfirst($app['parent_relation'] ?? '—'),
                                        'Email'        => $app['parent_email'],
                                        'Phone'        => $app['parent_phone'],
                                        'Address'      => $app['parent_address'] ?? '—',
                                    ];
                                    foreach ($pfields as $label => $val): ?>
                                    <div>
                                        <div style="font-size:.75rem;color:var(--gray-500);font-weight:600;text-transform:uppercase;letter-spacing:.5px;"><?= $label ?></div>
                                        <div style="color:var(--blue-dark);font-weight:500;"><?= htmlspecialchars($val) ?></div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Previous School -->
                            <?php if (!empty($app['previous_school'])): ?>
                            <div style="background:var(--gray-50);border-radius:var(--radius-md);padding:16px 20px;margin-bottom:20px;border:1px solid var(--gray-200);">
                                <h4 style="color:var(--blue-dark);font-size:.9rem;font-weight:700;margin-bottom:12px;"><i class="fas fa-school" style="color:var(--gold)"></i> Previous School</h4>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                    <div>
                                        <div style="font-size:.75rem;color:var(--gray-500);font-weight:600;text-transform:uppercase;">School Name</div>
                                        <div style="color:var(--blue-dark);font-weight:500;"><?= htmlspecialchars($app['previous_school']) ?></div>
                                    </div>
                                    <div>
                                        <div style="font-size:.75rem;color:var(--gray-500);font-weight:600;text-transform:uppercase;">Last Class</div>
                                        <div style="color:var(--blue-dark);font-weight:500;"><?= htmlspecialchars($app['previous_class'] ?? '—') ?></div>
                                    </div>
                                    <?php if (!empty($app['reason_for_transfer'])): ?>
                                    <div style="grid-column:1/-1;">
                                        <div style="font-size:.75rem;color:var(--gray-500);font-weight:600;text-transform:uppercase;">Reason for Transfer</div>
                                        <div style="color:var(--blue-dark);font-weight:500;"><?= htmlspecialchars($app['reason_for_transfer']) ?></div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Documents -->
                            <div style="background:var(--gray-50);border-radius:var(--radius-md);padding:16px 20px;margin-bottom:20px;border:1px solid var(--gray-200);">
                                <h4 style="color:var(--blue-dark);font-size:.9rem;font-weight:700;margin-bottom:12px;"><i class="fas fa-paperclip" style="color:var(--gold)"></i> Uploaded Documents</h4>
                                <div style="display:flex;gap:16px;flex-wrap:wrap;">
                                    <div style="display:flex;align-items:center;gap:8px;background:#fff;padding:10px 16px;border-radius:var(--radius-sm);border:1px solid var(--gray-200);">
                                        <i class="fas fa-file-pdf" style="color:<?= !empty($app['birth_cert_url']) ? '#dc2626' : 'var(--gray-300)' ?>;font-size:1.3rem;"></i>
                                        <div>
                                            <div style="font-size:.78rem;font-weight:600;color:var(--blue-dark);">Birth Certificate</div>
                                            <?php if (!empty($app['birth_cert_url'])): ?>
                                                <a href="<?= htmlspecialchars($app['birth_cert_url']) ?>" target="_blank" style="font-size:.75rem;color:var(--blue-mid);">View file</a>
                                            <?php else: ?>
                                                <span style="font-size:.75rem;color:var(--gray-400);">Not uploaded</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div style="display:flex;align-items:center;gap:8px;background:#fff;padding:10px 16px;border-radius:var(--radius-sm);border:1px solid var(--gray-200);">
                                        <i class="fas fa-file-alt" style="color:<?= !empty($app['report_card_url']) ? '#2563eb' : 'var(--gray-300)' ?>;font-size:1.3rem;"></i>
                                        <div>
                                            <div style="font-size:.78rem;font-weight:600;color:var(--blue-dark);">Previous Report Card</div>
                                            <?php if (!empty($app['report_card_url'])): ?>
                                                <a href="<?= htmlspecialchars($app['report_card_url']) ?>" target="_blank" style="font-size:.75rem;color:var(--blue-mid);">View file</a>
                                            <?php else: ?>
                                                <span style="font-size:.75rem;color:var(--gray-400);">Not uploaded</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Admin Note -->
                            <?php if (!empty($app['admin_notes'])): ?>
                            <div style="background:#fef9c3;border-left:4px solid #eab308;padding:12px 16px;border-radius:0 var(--radius-sm) var(--radius-sm) 0;font-size:.88rem;color:#713f12;">
                                <strong><i class="fas fa-comment-dots"></i> Note from School Administration:</strong><br>
                                <?= htmlspecialchars($app['admin_notes']) ?>
                            </div>
                            <?php endif; ?>

                        </div><!-- /modal body -->

                        <!-- Modal Footer -->
                        <div style="padding:16px 28px;border-top:1px solid var(--gray-200);display:flex;justify-content:space-between;align-items:center;background:var(--gray-50);">
                            <span style="font-size:.8rem;color:var(--gray-500);">Application ID: #<?= $app['id'] ?></span>
                            <button onclick="closeModal('<?= $mid ?>')" style="background:var(--blue-dark);color:#fff;border:none;padding:10px 24px;border-radius:var(--radius-sm);font-weight:600;cursor:pointer;">
                                <i class="fas fa-times"></i> Close
                            </button>
                        </div>
                    </div>
                </div><!-- /modal -->

                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div style="margin-top:28px;text-align:center;">
            <a href="/auth/logout.php" class="btn btn-outline" style="color:var(--error);border-color:var(--error);">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>

    </div>
</section>

<script>
function openModal(id) {
    document.getElementById(id).style.display = 'block';
    document.body.style.overflow = 'hidden';
}
function closeModal(id) {
    document.getElementById(id).style.display = 'none';
    document.body.style.overflow = '';
}
function printApplication(id) {
    const modal = document.getElementById(id);
    const content = modal.querySelector('div > div').innerHTML;
    const win = window.open('', '_blank');
    win.document.write('<html><head><title>Application – Bishop Stuart</title><style>body{font-family:Arial,sans-serif;padding:20px;font-size:13px;}h3,h4{color:#003366;}button{display:none!important;}</style></head><body>' + content + '</body></html>');
    win.document.close();
    win.focus();
    win.print();
}
// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('[id^="modal_"]').forEach(m => {
            m.style.display = 'none';
        });
        document.body.style.overflow = '';
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
