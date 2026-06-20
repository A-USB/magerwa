<?php
require_once __DIR__ . '/../bootstrap.php';
requireLogin();

$db     = getDB();
$errors = [];

$clients  = $db->query('SELECT id, names, national_id FROM clients ORDER BY names ASC')->fetchAll();
$vehicles = $db->query(
    'SELECT v.id, v.model_name, v.manufacture_company, v.chassis_number, v.manufacture_year
     FROM vehicles v
     WHERE v.id NOT IN (SELECT vehicle_id FROM vehicle_registrations)
     ORDER BY v.model_name ASC'
)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicle_id  = (int)($_POST['vehicle_id'] ?? 0);
    $client_id   = (int)($_POST['client_id'] ?? 0);
    $plate       = strtoupper(trim($_POST['plate_number'] ?? ''));

    if (!$vehicle_id) $errors[] = 'Please select a vehicle.';
    if (!$client_id)  $errors[] = 'Please select a client.';
    if (!$plate)      $errors[] = 'Plate number is required.';
    if ($plate && !preg_match('/^[A-Z0-9\s\-]{3,15}$/', $plate)) {
        $errors[] = 'Plate number format is invalid (letters, digits, spaces, hyphens; 3–15 chars).';
    }

    if (empty($errors)) {
        $chk = $db->prepare('SELECT id FROM vehicle_registrations WHERE plate_number = ? OR vehicle_id = ? LIMIT 1');
        $chk->execute([$plate, $vehicle_id]);
        $existing = $chk->fetch();
        if ($existing) {
            $errors[] = 'This plate number or vehicle is already registered.';
        } else {
            $db->prepare(
                'INSERT INTO vehicle_registrations (vehicle_id, client_id, plate_number) VALUES (?, ?, ?)'
            )->execute([$vehicle_id, $client_id, $plate]);
            flashMessage('success', "Vehicle registered with plate <strong>$plate</strong> successfully.");
            header('Location: ' . BASE . '/linkage/index.php');
            exit;
        }
    }
}

$preselectedClient  = (int)($_GET['client_id'] ?? 0);
$preselectedVehicle = (int)($_GET['vehicle_id'] ?? 0);

$pageTitle  = 'New Registration';
$activePage = 'linkage';
require_once ROOT . '/includes/header.php';
?>

<div class="mb-3">
    <a href="<?= BASE ?>/linkage/index.php" class="text-decoration-none text-muted small">
        <i class="fas fa-arrow-left me-1"></i>Back to Registrations
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card table-card">
            <div class="card-header py-3 px-4">
                <i class="fas fa-file-contract me-2 text-muted"></i>Link Vehicle to Client
            </div>
            <div class="card-body p-4">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $e): ?>
                                <li><?= $e ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (empty($vehicles)): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        All vehicles are already registered. <a href="<?= BASE ?>/vehicles/create.php">Add a new vehicle</a> first.
                    </div>
                <?php elseif (empty($clients)): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        No clients found. <a href="<?= BASE ?>/clients/create.php">Register a client</a> first.
                    </div>
                <?php else: ?>
                    <form method="POST" novalidate>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Vehicle <span class="text-danger">*</span></label>
                            <select name="vehicle_id" class="form-select" required>
                                <option value="">— Select a vehicle —</option>
                                <?php foreach ($vehicles as $v): ?>
                                    <option value="<?= $v['id'] ?>"
                                        <?= ((int)($_POST['vehicle_id'] ?? $preselectedVehicle) === (int)$v['id']) ? 'selected' : '' ?>>
                                        <?= h($v['model_name']) ?> (<?= h($v['manufacture_company']) ?>, <?= h((string)$v['manufacture_year']) ?>)
                                        — <?= h($v['chassis_number']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Only unregistered vehicles are listed.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Client <span class="text-danger">*</span></label>
                            <select name="client_id" class="form-select" required>
                                <option value="">— Select a client —</option>
                                <?php foreach ($clients as $c): ?>
                                    <option value="<?= $c['id'] ?>"
                                        <?= ((int)($_POST['client_id'] ?? $preselectedClient) === (int)$c['id']) ? 'selected' : '' ?>>
                                        <?= h($c['names']) ?> — ID: <?= h($c['national_id']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold small">Plate Number <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light" style="font-size:.8rem;">
                                    <i class="fas fa-id-badge me-1 text-muted"></i>RW
                                </span>
                                <input type="text" name="plate_number" class="form-control text-uppercase fw-bold"
                                       placeholder="e.g. RAB 123 A"
                                       style="letter-spacing:2px;"
                                       value="<?= h($_POST['plate_number'] ?? '') ?>"
                                       maxlength="15" required>
                            </div>
                            <div class="form-text">Must be unique. Rwanda format: RAB 123 A</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-magerwa px-4">
                                <i class="fas fa-link me-2"></i>Register Vehicle
                            </button>
                            <a href="<?= BASE ?>/linkage/index.php" class="btn btn-outline-secondary px-4">Cancel</a>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT . '/includes/footer.php'; ?>
