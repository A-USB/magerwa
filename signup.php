<?php
require_once __DIR__ . '/bootstrap.php';

if (isLoggedIn()) {
    header('Location: ' . BASE . '/dashboard.php');
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $names       = trim($_POST['names'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $phone       = trim($_POST['phone'] ?? '');
    $national_id = trim($_POST['national_id'] ?? '');
    $password    = $_POST['password'] ?? '';
    $confirm     = $_POST['confirm_password'] ?? '';

    if (!$names)       $errors[] = 'Full names are required.';
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if (!$phone)       $errors[] = 'Phone number is required.';
    if (!$national_id) $errors[] = 'National ID is required.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        $db = getDB();

        $chk = $db->prepare('SELECT id FROM admins WHERE email = ? OR national_id = ? LIMIT 1');
        $chk->execute([$email, $national_id]);
        if ($chk->fetch()) {
            $errors[] = 'An admin with this email or National ID already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $ins  = $db->prepare(
                'INSERT INTO admins (names, email, phone, national_id, password) VALUES (?, ?, ?, ?, ?)'
            );
            $ins->execute([$names, $email, $phone, $national_id, $hash]);
            $success = 'Account created successfully! You can now log in.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign Up &mdash; MAGERWA VTS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family:'Segoe UI',system-ui,sans-serif; }
        .auth-wrapper {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d2137 0%, #0b5a37 100%);
            display: flex; align-items: center; justify-content: center;
            padding: 20px;
        }
        .auth-card { border:none;border-radius:16px;box-shadow:0 20px 60px rgba(0,0,0,.3);width:100%;max-width:500px; }
        .auth-logo {
            width:60px;height:60px;background:#1e8449;border-radius:16px;
            display:flex;align-items:center;justify-content:center;
            font-size:1.4rem;color:#fff;margin:0 auto 12px;
        }
        .form-control:focus { border-color:#1e8449; box-shadow:0 0 0 .2rem rgba(30,132,73,.2); }
        .btn-magerwa { background:#1e8449;color:#fff;border:none;padding:10px; }
        .btn-magerwa:hover { background:#196f3d;color:#fff; }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card card">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="auth-logo"><i class="fas fa-user-shield"></i></div>
                <h4 class="fw-bold text-dark mb-1">Create Admin Account</h4>
                <p class="text-muted small">MAGERWA Vehicle Tracking System</p>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success d-flex align-items-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    <div><?= htmlspecialchars($success) ?> <a href="<?= BASE ?>/login.php" class="fw-semibold">Log in now &rarr;</a></div>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errors as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Full Names <span class="text-danger">*</span></label>
                        <input type="text" name="names" class="form-control"
                               placeholder="e.g. Jean Pierre HABIMANA"
                               value="<?= htmlspecialchars($_POST['names'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control"
                               placeholder="email@example.com"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Phone Number <span class="text-danger">*</span></label>
                        <input type="tel" name="phone" class="form-control"
                               placeholder="+250 7XX XXX XXX"
                               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small">National ID <span class="text-danger">*</span></label>
                        <input type="text" name="national_id" class="form-control"
                               placeholder="16-digit National ID number"
                               value="<?= htmlspecialchars($_POST['national_id'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Min. 8 characters" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" name="confirm_password" class="form-control"
                               placeholder="Re-enter password" required>
                    </div>
                    <div class="col-12 mt-2">
                        <button type="submit" class="btn btn-magerwa w-100 rounded-3 fw-semibold">
                            <i class="fas fa-user-plus me-2"></i>Create Account
                        </button>
                    </div>
                </div>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                Already have an account?
                <a href="<?= BASE ?>/login.php" class="text-decoration-none fw-semibold" style="color:#1e8449;">Sign In</a>
            </p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
