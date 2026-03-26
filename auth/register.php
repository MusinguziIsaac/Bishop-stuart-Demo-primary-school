<?php
$pageTitle = 'Register | Bishop Stuart Demonstration Primary School';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

if (isLoggedIn()) { header('Location: /user/dashboard.php'); exit; }

$error  = '';
$csrf   = generateCSRF();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Security token expired.';
    } else {
        $name     = sanitize($_POST['full_name'] ?? '');
        $email    = sanitize($_POST['email']     ?? '');
        $phone    = sanitize($_POST['phone']     ?? '');
        $password = $_POST['password']  ?? '';
        $confirm  = $_POST['confirm']   ?? '';

        if (!$name || !$email || !$password) {
            $error = 'All fields are required.';
        } elseif (!validateEmail($email)) {
            $error = 'Invalid email address.';
        } elseif (strlen($password) < 8) {
            $error = 'Password must be at least 8 characters.';
        } elseif ($password !== $confirm) {
            $error = 'Passwords do not match.';
        } else {
            $db     = new DatabaseClient();
            $result = $db->signUp($email, $password, ['full_name' => $name, 'role' => 'parent']);

            if (in_array($result['status'], [200, 201]) && !empty($result['data']['id'])) {
                // Update phone in profile
                $db2 = new DatabaseClient(true);
                $db2->update('profiles', ['phone' => $phone], 'id=eq.' . urlencode($result['data']['id']));
                setFlash('success', 'Account created! Please check your email to verify, then log in.');
                header('Location: /auth/login.php');
                exit;
            } else {
                $error = $result['data']['msg'] ?? ($result['data']['error_description'] ?? 'Registration failed. Email may already be in use.');
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="icon" type="image/png" href="/assets/images/logo.png">
</head>
<body>
<div class="auth-page">
    <div class="auth-card" style="max-width:500px;">
        <div class="auth-logo">
            <img src="/assets/images/logo.png" alt="School Logo">
            <h2>Create Parent Account</h2>
            <p>Register to track your child's admission application</p>
        </div>

        <?php if ($error): ?>
            <div class="flash-message flash-error" style="position:static;margin-bottom:20px;animation:none;">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <div class="form-group">
                <label>Full Name <span class="required">*</span></label>
                <input type="text" name="full_name" placeholder="Your full name" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required autofocus>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Email Address <span class="required">*</span></label>
                    <input type="email" name="email" placeholder="email@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" placeholder="+256 7XX XXX XXX" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Password <span class="required">*</span></label>
                    <input type="password" name="password" placeholder="Min. 8 characters" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password <span class="required">*</span></label>
                    <input type="password" name="confirm" placeholder="Repeat password" required>
                </div>
            </div>
            <div style="background:var(--blue-pale);border-radius:var(--radius-sm);padding:12px;font-size:.82rem;color:var(--blue-dark);margin-bottom:16px;">
                <i class="fas fa-info-circle"></i> A verification email will be sent to your address. Please check your inbox after registering.
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>

        <div style="text-align:center;margin-top:20px;font-size:.9rem;color:var(--gray-600);">
            Already have an account? <a href="/auth/login.php" style="color:var(--blue-mid);font-weight:600;">Sign in</a>
        </div>
        <div style="text-align:center;margin-top:10px;">
            <a href="/index.php" style="font-size:.85rem;color:var(--gray-400);display:inline-flex;align-items:center;gap:5px;">
                <i class="fas fa-arrow-left"></i> Back to School Website
            </a>
        </div>
    </div>
</div>
</body>
</html>
