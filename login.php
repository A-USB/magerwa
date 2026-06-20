<?php
require_once __DIR__ . '/bootstrap.php';

if (isLoggedIn()) {
    header('Location: ' . BASE . '/dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Email and password are required.';
    } else {
        $db   = getDB();
        $stmt = $db->prepare('SELECT id, names, email, password FROM admins WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']    = $admin['id'];
            $_SESSION['admin_names'] = $admin['names'];
            $_SESSION['admin_email'] = $admin['email'];
            header('Location: ' . BASE . '/dashboard.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login &mdash; MAGERWA VTS</title>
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
        .auth-card { border:none; border-radius:16px; box-shadow:0 20px 60px rgba(0,0,0,.3); width:100%; max-width:420px; }
        .auth-logo {
            width:64px;height:64px; background:#1e8449; border-radius:16px;
            display:flex;align-items:center;justify-content:center;
            font-size:1.6rem;color:#fff;margin:0 auto 16px;
        }
        .form-control:focus { border-color:#1e8449; box-shadow:0 0 0 .2rem rgba(30,132,73,.2); }
        .btn-magerwa { background:#1e8449;color:#fff;border:none;padding:10px; }
        .btn-magerwa:hover { background:#196f3d;color:#fff; }
        .divider { border-color:#dee2e6; }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card card">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="auth-logo"><i class="fas fa-warehouse"></i></div>
                <h4 class="fw-bold text-dark mb-1">MAGERWA VTS</h4>
                <p class="text-muted small">Vehicle Tracking Management System</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 py-2" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <div><?= htmlspecialchars($error) ?></div>
                </div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control border-start-0 ps-0"
                               placeholder="admin@magerwa.rw"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                        <input type="password" name="password" id="passwordInput"
                               class="form-control border-start-0 ps-0 border-end-0"
                               placeholder="Enter your password" required>
                        <button type="button" class="input-group-text bg-light" id="togglePwd">
                            <i class="fas fa-eye text-muted" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-magerwa w-100 rounded-3 fw-semibold">
                    <i class="fas fa-sign-in-alt me-2"></i>Sign In
                </button>
            </form>

            <hr class="my-4 divider">
            <p class="text-center text-muted small mb-0">
                No account yet?
                <a href="<?= BASE ?>/signup.php" class="text-decoration-none fw-semibold" style="color:#1e8449;">Create Admin Account</a>
            </p>
            <p class="text-center mt-3 mb-0">
                <small class="text-muted">Default: <code>admin@magerwa.rw</code> / <code>password</code></small>
            </p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('togglePwd').addEventListener('click', function() {
    const inp = document.getElementById('passwordInput');
    const ico = document.getElementById('eyeIcon');
    if (inp.type === 'password') { inp.type = 'text'; ico.classList.replace('fa-eye','fa-eye-slash'); }
    else { inp.type = 'password'; ico.classList.replace('fa-eye-slash','fa-eye'); }
});
</script>
</body>
</html>
