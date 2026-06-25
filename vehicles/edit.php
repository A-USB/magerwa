<?php
require_once __DIR__ . '/../bootstrap.php';
requireLogin();

$db = getDB();
$id = max(0, (int)($_GET['id'] ?? $_POST['id'] ?? 0));

if ($id <= 0) {
    flashMessage('error', 'Invalid vehicle selected.');
    header('Location: ' . BASE . '/vehicles/index.php');
    exit;
}

$stmt = $db->prepare('SELECT * FROM vehicles WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$vehicle = $stmt->fetch();

if (!$vehicle) {
    flashMessage('error', 'Vehicle was not found.');
    header('Location: ' . BASE . '/vehicles/index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $chassis = strtoupper(trim($_POST['chassis_number'] ?? ''));
    $company = trim($_POST['manufacture_company'] ?? '');
    $year    = (int)($_POST['manufacture_year'] ?? 0);
    $price   = trim($_POST['price'] ?? '');
    $model   = trim($_POST['model_name'] ?? '');

    if (!$chassis) $errors[] = 'Chassis number is required.';
    if (!$company) $errors[] = 'Manufacture company is required.';
    if ($year < 1900 || $year > (int)date('Y') + 1) $errors[] = 'Enter a valid manufacture year.';
    if (!is_numeric($price) || (float)$price <= 0) $errors[] = 'Enter a valid price.';
    if (!$model)   $errors[] = 'Model name is required.';

    if (empty($errors)) {
        $chk = $db->prepare('SELECT id FROM vehicles WHERE chassis_number = ? AND id <> ? LIMIT 1');
        $chk->execute([$chassis, $id]);

        if ($chk->fetch()) {
            $errors[] = 'A different vehicle already uses this chassis number.';
        } else {
            $db->prepare(
                'UPDATE vehicles SET chassis_number = ?, manufacture_company = ?, manufacture_year = ?, price = ?, model_name = ? WHERE id = ?'
            )->execute([$chassis, $company, $year, (float)$price, $model, $id]);

            flashMessage('success', "Vehicle \"$model\" updated successfully.");
            header('Location: ' . BASE . '/vehicles/index.php');
            exit;
        }
    }

    $vehicle = [
        'id'                  => $id,
        'chassis_number'      => $chassis,
        'manufacture_company' => $company,
        'manufacture_year'    => $year,
        'price'               => $price,
        'model_name'          => $model,
    ] + $vehicle;
}

$currentYear = (int)date('Y');
$pageTitle   = 'Edit Vehicle';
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
                <i class="fas fa-car-side me-2 text-muted"></i>Edit Vehicle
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
                    <input type="hidden" name="id" value="<?= h((string)$vehicle['id']) ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Chassis Number <span class="text-danger">*</span></label>
                        <input type="text" name="chassis_number" class="form-control text-uppercase"
                               value="<?= h($vehicle['chassis_number']) ?>" required>
                        <div class="form-text">Vehicle Identification Number (VIN) must be unique.</div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Model Name <span class="text-danger">*</span></label>
                            <input type="text" name="model_name" class="form-control"
                                   value="<?= h($vehicle['model_name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Manufacture Company <span class="text-danger">*</span></label>
                            <input type="text" name="manufacture_company" class="form-control"
                                   value="<?= h($vehicle['manufacture_company']) ?>" required>
                        </div>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Manufacture Year <span class="text-danger">*</span></label>
                            <input type="number" name="manufacture_year" class="form-control"
                                   min="1900" max="<?= $currentYear + 1 ?>"
                                   value="<?= h((string)$vehicle['manufacture_year']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Price (RWF) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted">RWF</span>
                                <input type="number" name="price" class="form-control"
                                       min="1" step="1" value="<?= h((string)(float)$vehicle['price']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-magerwa px-4">
                            <i class="fas fa-save me-2"></i>Update Vehicle
                        </button>
                        <a href="<?= BASE ?>/vehicles/index.php" class="btn btn-outline-secondary px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT . '/includes/footer.php'; ?>
