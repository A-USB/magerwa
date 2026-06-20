<?php
require_once __DIR__ . '/../bootstrap.php';
requireLogin();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $chassis   = trim($_POST['chassis_number'] ?? '');
    $company   = trim($_POST['manufacture_company'] ?? '');
    $year      = (int)($_POST['manufacture_year'] ?? 0);
    $price     = trim($_POST['price'] ?? '');
    $model     = trim($_POST['model_name'] ?? '');

    if (!$chassis) $errors[] = 'Chassis number is required.';
    if (!$company) $errors[] = 'Manufacture company is required.';
    if ($year < 1900 || $year > (int)date('Y') + 1) $errors[] = 'Enter a valid manufacture year.';
    if (!is_numeric($price) || (float)$price <= 0) $errors[] = 'Enter a valid price.';
    if (!$model)   $errors[] = 'Model name is required.';

    if (empty($errors)) {
        $db  = getDB();
        $chk = $db->prepare('SELECT id FROM vehicles WHERE chassis_number = ? LIMIT 1');
        $chk->execute([$chassis]);
        if ($chk->fetch()) {
            $errors[] = 'A vehicle with this chassis number already exists.';
        } else {
            $db->prepare(
                'INSERT INTO vehicles (chassis_number, manufacture_company, manufacture_year, price, model_name) VALUES (?,?,?,?,?)'
            )->execute([$chassis, $company, $year, (float)$price, $model]);
            flashMessage('success', "Vehicle \"$model\" added successfully.");
            header('Location: ' . BASE . '/vehicles/index.php');
            exit;
        }
    }
}

$currentYear = (int)date('Y');
$pageTitle   = 'Add Vehicle';
$activePage  = 'vehicles';
require_once ROOT . '/includes/header.php';
?>

<div class="mb-3">
    <a href="<?= BASE ?>/vehicles/index.php" class="text-decoration-none text-muted small">
        <i class="fas fa-arrow-left me-1"></i>Back to Vehicles
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card table-card">
            <div class="card-header py-3 px-4">
                <i class="fas fa-car me-2 text-muted"></i>Register New Vehicle
            </div>
            <div class="card-body p-4">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $e): ?>
                                <li><?= h($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" novalidate>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Chassis Number <span class="text-danger">*</span></label>
                        <input type="text" name="chassis_number" class="form-control text-uppercase"
                               placeholder="e.g. 1HGCM82633A123456"
                               value="<?= h($_POST['chassis_number'] ?? '') ?>" required>
                        <div class="form-text">Vehicle Identification Number (VIN) — must be unique.</div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Model Name <span class="text-danger">*</span></label>
                            <input type="text" name="model_name" class="form-control"
                                   placeholder="e.g. Corolla, Land Cruiser"
                                   value="<?= h($_POST['model_name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Manufacture Company <span class="text-danger">*</span></label>
                            <input type="text" name="manufacture_company" class="form-control"
                                   placeholder="e.g. Toyota, Mercedes-Benz"
                                   value="<?= h($_POST['manufacture_company'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Manufacture Year <span class="text-danger">*</span></label>
                            <input type="number" name="manufacture_year" class="form-control"
                                   min="1900" max="<?= $currentYear + 1 ?>"
                                   placeholder="<?= $currentYear ?>"
                                   value="<?= h($_POST['manufacture_year'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Price (RWF) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted">RWF</span>
                                <input type="number" name="price" class="form-control"
                                       min="1" step="1" placeholder="e.g. 15000000"
                                       value="<?= h($_POST['price'] ?? '') ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-magerwa px-4">
                            <i class="fas fa-save me-2"></i>Save Vehicle
                        </button>
                        <a href="<?= BASE ?>/vehicles/index.php" class="btn btn-outline-secondary px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT . '/includes/footer.php'; ?>
