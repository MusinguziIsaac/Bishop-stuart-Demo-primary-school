<?php
$pageTitle = 'Admissions | Bishop Stuart Demonstration Primary School';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';
$csrf = generateCSRF();
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <h1><i class="fas fa-pen-to-square"></i> Online Admissions</h1>
        <p>Join the Bishop Stuart family — apply for admission for the 2026/2027 academic year.</p>
        <div class="breadcrumb">
            <a href="/index.php">Home</a><i class="fas fa-chevron-right"></i><span>Admissions</span>
        </div>
    </div>
</section>

<!-- Info Strip -->
<section id="requirements" style="background:var(--gold-light);padding:30px 0;border-bottom:3px solid var(--gold);">
    <div class="container">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;">
            <?php foreach ([
                ['icon'=>'fas fa-calendar-check','title'=>'Application Period','desc'=>'1st October – 30th November 2026'],
                ['icon'=>'fas fa-graduation-cap','title'=>'Classes Available','desc'=>'Primary 1 through Primary 7'],
                ['icon'=>'fas fa-file-alt','title'=>'Required Documents','desc'=>'Birth Certificate, Previous Report Card'],
                ['icon'=>'fas fa-phone-alt','title'=>'Enquiries','desc'=>'+256 485 420555 | admissions@bishopstuart.ac.ug'],
            ] as $info): ?>
                <div style="display:flex;align-items:flex-start;gap:14px;">
                    <div style="background:var(--gold);color:var(--blue-dark);width:44px;height:44px;border-radius:50%;display:grid;place-items:center;font-size:1rem;flex-shrink:0;"><i class="<?= $info['icon'] ?>"></i></div>
                    <div><h4 style="font-size:.9rem;color:var(--blue-dark);font-weight:700;margin-bottom:3px;"><?= $info['title'] ?></h4><p style="font-size:.83rem;color:var(--gray-700);"><?= $info['desc'] ?></p></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Fees Section -->
<section id="fees" style="padding:60px 0;background:var(--white);">
    <div class="container">
        <div class="section-header">
            <div class="tag">Fee Structure 2026</div>
            <h2>School Fees</h2>
            <p>Transparent, affordable fees for quality education.</p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px;max-width:900px;margin:0 auto;">
            <?php foreach ([
                ['class'=>'Primary 1 – 3','tuition'=>'UGX 320,000','lunch'=>'UGX 80,000','dev'=>'UGX 50,000'],
                ['class'=>'Primary 4 – 5','tuition'=>'UGX 380,000','lunch'=>'UGX 80,000','dev'=>'UGX 50,000'],
                ['class'=>'Primary 6 – 7','tuition'=>'UGX 450,000','lunch'=>'UGX 85,000','dev'=>'UGX 60,000'],
            ] as $fee): ?>
                <div class="card" style="text-align:center;">
                    <div style="background:var(--blue-pale);color:var(--blue-mid);padding:10px;border-radius:var(--radius-sm);font-weight:700;margin-bottom:16px;"><?= $fee['class'] ?></div>
                    <div style="font-size:.85rem;color:var(--gray-600);margin-bottom:8px;">Tuition: <strong style="color:var(--blue-dark);"><?= $fee['tuition'] ?></strong></div>
                    <div style="font-size:.85rem;color:var(--gray-600);margin-bottom:8px;">Lunch: <strong style="color:var(--blue-dark);"><?= $fee['lunch'] ?></strong></div>
                    <div style="font-size:.85rem;color:var(--gray-600);">Development: <strong style="color:var(--blue-dark);"><?= $fee['dev'] ?></strong></div>
                </div>
            <?php endforeach; ?>
        </div>
        <p style="text-align:center;font-size:.85rem;color:var(--gray-600);margin-top:20px;"><i class="fas fa-info-circle" style="color:var(--gold)"></i> Fees are per term. Additional charges may apply for transport and boarding.</p>
        <div style="text-align:center;margin-top:20px;">
            <a href="/assets/docs/admission_form.php" class="btn btn-gold" target="_blank"><i class="fas fa-download"></i> Download Admission Form (Print / PDF)</a>
        </div>
    </div>
</section>

<!-- Application Form -->
<section class="form-section">
    <div class="container">
        <div id="successBox" class="success-box" style="display:none;max-width:600px;margin:0 auto;">
            <i class="fas fa-check-circle"></i>
            <h3>Application Submitted Successfully!</h3>
            <p>Thank you! Your application has been received and is currently under review. You will be contacted via the email or phone number provided within 5–7 working days. Your reference number has been sent to your email.</p>
            <a href="/index.php" class="btn btn-primary" style="margin-top:20px;"><i class="fas fa-home"></i> Back to Home</a>
        </div>

        <div id="admissionFormWrap">
            <div class="form-container">
                <h2 class="form-title"><i class="fas fa-user-graduate" style="color:var(--gold)"></i> Student Application Form</h2>
                <p class="form-subtitle">Complete all required fields (*). Ensure all information is accurate.</p>

                <form id="admissionForm" enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">

                    <!-- SECTION 1: Student Details -->
                    <div class="form-section-title"><i class="fas fa-child"></i> Student Information</div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>First Name <span class="required">*</span></label>
                            <input type="text" name="student_first_name" placeholder="e.g. Amara">
                            <div class="error-msg">First name is required.</div>
                        </div>
                        <div class="form-group">
                            <label>Last Name <span class="required">*</span></label>
                            <input type="text" name="student_last_name" placeholder="e.g. Tumusiime">
                            <div class="error-msg">Last name is required.</div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Date of Birth <span class="required">*</span></label>
                            <input type="date" name="date_of_birth" max="<?= date('Y-m-d', strtotime('-4 years')) ?>">
                            <div class="error-msg">Date of birth is required.</div>
                        </div>
                        <div class="form-group">
                            <label>Gender <span class="required">*</span></label>
                            <select name="gender">
                                <option value="">-- Select Gender --</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select>
                            <div class="error-msg">Please select gender.</div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Class Applying For <span class="required">*</span></label>
                            <select name="class_applied">
                                <option value="">-- Select Class --</option>
                                <?php foreach (['Primary 1','Primary 2','Primary 3','Primary 4','Primary 5','Primary 6','Primary 7'] as $c): ?>
                                    <option value="<?= $c ?>"><?= $c ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="error-msg">Please select a class.</div>
                        </div>
                        <div class="form-group">
                            <label>Nationality</label>
                            <input type="text" name="nationality" value="Ugandan">
                        </div>
                    </div>

                    <!-- SECTION 2: Parent/Guardian -->
                    <div class="form-section-title" style="margin-top:30px;"><i class="fas fa-users"></i> Parent / Guardian Information</div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name <span class="required">*</span></label>
                            <input type="text" name="parent_name" placeholder="Parent/Guardian full name">
                            <div class="error-msg">Parent name is required.</div>
                        </div>
                        <div class="form-group">
                            <label>Relationship <span class="required">*</span></label>
                            <select name="parent_relation">
                                <option value="">-- Select --</option>
                                <?php foreach (['Father','Mother','Guardian','Aunt','Uncle','Grandparent','Other'] as $r): ?>
                                    <option value="<?= strtolower($r) ?>"><?= $r ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="error-msg">Relationship is required.</div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email Address <span class="required">*</span></label>
                            <input type="email" name="parent_email" placeholder="example@email.com">
                            <div class="error-msg">Valid email is required.</div>
                        </div>
                        <div class="form-group">
                            <label>Phone Number <span class="required">*</span></label>
                            <input type="tel" name="parent_phone" placeholder="+256 7XX XXX XXX">
                            <div class="error-msg">Phone number is required.</div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Home Address</label>
                        <input type="text" name="parent_address" placeholder="e.g. Kakoba Division, Mbarara">
                    </div>

                    <!-- SECTION 3: Previous School -->
                    <div class="form-section-title" style="margin-top:30px;"><i class="fas fa-school"></i> Previous School (if applicable)</div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Previous School Name</label>
                            <input type="text" name="previous_school" placeholder="e.g. St. Mary's Primary School">
                        </div>
                        <div class="form-group">
                            <label>Class Completed</label>
                            <select name="previous_class">
                                <option value="">-- Select --</option>
                                <?php foreach (['None (New Entrant)','Nursery/Kindergarten','Primary 1','Primary 2','Primary 3','Primary 4','Primary 5','Primary 6'] as $c): ?>
                                    <option value="<?= $c ?>"><?= $c ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Reason for Transfer (if transferring)</label>
                        <textarea name="reason_for_transfer" placeholder="Brief reason for applying/transferring to Bishop Stuart..."></textarea>
                    </div>

                    <!-- SECTION 4: Documents -->
                    <div class="form-section-title" style="margin-top:30px;"><i class="fas fa-paperclip"></i> Upload Documents</div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Birth Certificate <span class="required">*</span></label>
                            <div class="file-upload" onclick="document.getElementById('birth_cert').click()">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Click to upload (PDF or image, max 5MB)</p>
                                <div class="file-name" id="birth_cert_name">No file chosen</div>
                                <input type="file" id="birth_cert" name="birth_cert" accept=".pdf,.jpg,.jpeg,.png" style="display:none"
                                       onchange="document.getElementById('birth_cert_name').textContent = this.files[0]?.name || 'No file chosen'">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Previous Report Card</label>
                            <div class="file-upload" onclick="document.getElementById('report_card').click()">
                                <i class="fas fa-file-pdf"></i>
                                <p>Click to upload (PDF or image, max 5MB)</p>
                                <div class="file-name" id="report_card_name">No file chosen</div>
                                <input type="file" id="report_card" name="report_card" accept=".pdf,.jpg,.jpeg,.png" style="display:none"
                                       onchange="document.getElementById('report_card_name').textContent = this.files[0]?.name || 'No file chosen'">
                            </div>
                        </div>
                    </div>

                    <div style="background:var(--blue-pale);border:1px solid var(--blue-light);border-radius:var(--radius-md);padding:16px;margin-bottom:24px;font-size:.85rem;color:var(--blue-dark);">
                        <i class="fas fa-info-circle" style="color:var(--blue-mid)"></i>
                        By submitting this form, you confirm that all provided information is accurate and authorize Bishop Stuart Demonstration Primary School to contact you regarding your application.
                    </div>

                    <button type="submit" class="btn btn-primary btn-submit" style="width:100%;justify-content:center;padding:16px;font-size:1rem;">
                        <i class="fas fa-paper-plane"></i> Submit Application
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
