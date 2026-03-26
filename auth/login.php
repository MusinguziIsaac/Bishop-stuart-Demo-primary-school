<?php
$pageTitle = 'Login | Bishop Stuart Demonstration Primary School';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? '/admin/index.php' : '/user/dashboard.php'));
    exit;
}

$error = '';
$csrf  = generateCSRF();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Security token expired. Please try again.';
    } else {
        $email    = sanitize($_POST['email']    ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            $error = 'Please enter your email and password.';
        } elseif (!validateEmail($email)) {
            $error = 'Please enter a valid email address.';
        } else {
            $db     = new DatabaseClient();
            $result = $db->signIn($email, $password);

            if ($result['status'] === 200 && !empty($result['data']['access_token'])) {
                $token  = $result['data']['access_token'];
                $userId = $result['data']['user']['id']        ?? '';
                $role   = $result['data']['user']['role']      ?? 'parent';
                $name   = $result['data']['user']['full_name'] ?? $email;

                $_SESSION['user_token'] = $token;
                $_SESSION['user_id']    = $userId;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name']  = $name;
                $_SESSION['user_role']  = $role;

                setFlash('success', 'Welcome back, ' . $name . '!');
                header('Location: ' . ($role === 'admin' ? '/admin/index.php' : '/user/dashboard.php'));
                exit;
            } else {
                $error = $result['data']['error_description'] ?? 'Invalid email or password.';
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
    <div class="auth-card">
        <div class="auth-logo">
            <img src="/assets/images/logo.png" alt="School Logo">
            <h2>Parent Portal Login</h2>
            <p>Sign in to track your child's application</p>
        </div>

        <?php if ($error): ?>
            <div class="flash-message flash-error" style="position:static;margin-bottom:20px;animation:none;">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="you@email.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <div style="position:relative;">
                    <input type="password" name="password" id="passwordInput" placeholder="Your password" required style="padding-right:44px;">
                    <button type="button" onclick="togglePass()" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--gray-400);">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;margin-top:8px;">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>

        <div style="text-align:center;margin-top:24px;font-size:.9rem;color:var(--gray-600);">
            Don't have an account? <a href="/auth/register.php" style="color:var(--blue-mid);font-weight:600;">Register here</a>
        </div>
        <div style="text-align:center;margin-top:10px;">
            <a href="/index.php" style="font-size:.85rem;color:var(--gray-400);display:inline-flex;align-items:center;gap:5px;">
                <i class="fas fa-arrow-left"></i> Back to School Website
            </a>
        </div>
    </div>
</div>
<script>
function togglePass() {
    const inp  = document.getElementById('passwordInput');
    const icon = document.getElementById('eyeIcon');
    const show = inp.type === 'password';
    inp.type   = show ? 'text' : 'password';
    icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
}
</script>
</body>
</html>
