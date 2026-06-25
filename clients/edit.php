<?php
require_once __DIR__ . '/../bootstrap.php';
requireLogin();

$db = getDB();
$id = max(0, (int)($_GET['id'] ?? $_POST['id'] ?? 0));

if ($id <= 0) {
    flashMessage('error', 'Invalid client selected.');
    header('Location: ' . BASE . '/clients/index.php');
    exit;
}

$stmt = $db->prepare('SELECT * FROM clients WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$client = $stmt->fetch();

if (!$client) {
    flashMessage('error', 'Client was not found.');
    header('Location: ' . BASE . '/clients/index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $names       = trim($_POST['names'] ?? '');
    $national_id = trim($_POST['national_id'] ?? '');
    $telephone   = trim($_POST['telephone'] ?? '');
    $address     = trim($_POST['address'] ?? '');

    if (!$names)       $errors[] = 'Full names are required.';
    if (!$national_id) $errors[] = 'National ID is required.';
    if (!$telephone)   $errors[] = 'Telephone number is required.';
    if (!$address)     $errors[] = 'Address is required.';

    if (empty($errors)) {
        $chk = $db->prepare('SELECT id FROM clients WHERE national_id = ? AND id <> ? LIMIT 1');
        $chk->execute([$national_id, $id]);

        if ($chk->fetch()) {
            $errors[] = 'A different client already uses this National ID.';
        } else {
            $db->prepare('UPDATE clients SET names = ?, national_id = ?, telephone = ?, address = ? WHERE id = ?')
               ->execute([$names, $national_id, $telephone, $address, $id]);

            flashMessage('success', "Client \"$names\" updated successfully.");
            header('Location: ' . BASE . '/clients/index.php');
            exit;
        }
    }

    $client = [
        'id'          => $id,
        'names'       => $names,
        'national_id' => $national_id,
        'telephone'   => $telephone,
        'address'     => $address,
    ] + $client;
}

$pageTitle  = 'Edit Client';
$activePage = 'clients';
require_once ROOT . '/includes/header.php';
?>

<div class="mb-3">
    <a href="<?= BASE ?>/clients/index.php" class="text-decoration-none text-muted small">
        <i class="fas fa-arrow-left me-1"></i>Back to Clients
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card table-card">
            <div class="card-header py-3 px-4">
                <i class="fas fa-user-pen me-2 text-muted"></i>Edit Client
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
                    <input type="hidden" name="id" value="<?= h((string)$client['id']) ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Full Names <span class="text-danger">*</span></label>
                        <input type="text" name="names" class="form-control"
                               value="<?= h($client['names']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">National ID <span class="text-danger">*</span></label>
                        <input type="text" name="national_id" class="form-control"
                               value="<?= h($client['national_id']) ?>" required>
                        <div class="form-text">Must be unique across all clients.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Telephone Number <span class="text-danger">*</span></label>
                        <input type="tel" name="telephone" class="form-control"
                               value="<?= h($client['telephone']) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Address <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control" rows="3" required><?= h($client['address']) ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-magerwa px-4">
                            <i class="fas fa-save me-2"></i>Update Client
                        </button>
                        <a href="<?= BASE ?>/clients/index.php" class="btn btn-outline-secondary px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT . '/includes/footer.php'; ?>
