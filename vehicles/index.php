<?php
require_once __DIR__ . '/../bootstrap.php';
requireLogin();

$db      = getDB();
$perPage = 10;
$page    = max(1, (int)($_GET['page'] ?? 1));
$search  = trim($_GET['search'] ?? '');

$where  = $search ? 'WHERE chassis_number LIKE ? OR model_name LIKE ? OR manufacture_company LIKE ?' : '';
$params = $search ? ["%$search%", "%$search%", "%$search%"] : [];

$cntStmt = $db->prepare("SELECT COUNT(*) FROM vehicles $where");
$cntStmt->execute($params);
$total = (int)$cntStmt->fetchColumn();

$pag = paginate($total, $perPage, $page);

$stmt = $db->prepare("SELECT * FROM vehicles $where ORDER BY created_at DESC LIMIT {$pag['per_page']} OFFSET {$pag['offset']}");
$stmt->execute($params);
$vehicles = $stmt->fetchAll();

$pageTitle  = 'Vehicles';
$activePage = 'vehicles';
require_once ROOT . '/includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold mb-0">Vehicle Records</h5>
        <small class="text-muted"><?= number_format($total) ?> vehicle(s) in the system</small>
    </div>
    <a href="<?= BASE ?>/vehicles/create.php" class="btn btn-magerwa">
        <i class="fas fa-plus-circle me-2"></i>Add Vehicle
    </a>
</div>

<div class="card table-card">
    <div class="card-header py-3 px-4">
        <form method="GET" class="d-flex gap-2" style="max-width:400px;">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Search chassis, model, company…" value="<?= h($search) ?>">
            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
            <?php if ($search): ?>
                <a href="<?= BASE ?>/vehicles/index.php" class="btn btn-sm btn-outline-danger"><i class="fas fa-times"></i></a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Chassis Number</th>
                        <th>Model</th>
                        <th>Manufacturer</th>
                        <th>Year</th>
                        <th>Price (RWF)</th>
                        <th>Added</th>
                        <th class="pe-4 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($vehicles)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="fas fa-car fa-2x mb-2 d-block text-light"></i>
                                No vehicles found<?= $search ? ' for "' . h($search) . '"' : '' ?>.
                                <a href="<?= BASE ?>/vehicles/create.php">Add the first one</a>.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($vehicles as $i => $v): ?>
                            <tr>
                                <td class="ps-4 text-muted small"><?= $pag['offset'] + $i + 1 ?></td>
                                <td><code class="small"><?= h($v['chassis_number']) ?></code></td>
                                <td>
                                    <div class="fw-semibold small"><?= h($v['model_name']) ?></div>
                                </td>
                                <td class="small"><?= h($v['manufacture_company']) ?></td>
                                <td class="small"><?= h((string)$v['manufacture_year']) ?></td>
                                <td class="small fw-semibold"><?= number_format((float)$v['price'], 0) ?></td>
                                <td class="small text-muted"><?= date('d M Y', strtotime($v['created_at'])) ?></td>
                                <td class="pe-4 text-center">
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Vehicle actions">
                                        <a href="<?= BASE ?>/linkage/create.php?vehicle_id=<?= $v['id'] ?>"
                                           class="btn btn-outline-success" title="Register this vehicle">
                                            <i class="fas fa-link"></i>
                                        </a>
                                        <a href="<?= BASE ?>/vehicles/edit.php?id=<?= $v['id'] ?>"
                                           class="btn btn-outline-primary" title="Edit vehicle">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <form method="POST" action="<?= BASE ?>/vehicles/delete.php" class="d-inline"
                                              onsubmit="return confirm('Delete this vehicle? Linked registrations will also be removed.');">
                                            <input type="hidden" name="id" value="<?= $v['id'] ?>">
                                            <button type="submit" class="btn btn-outline-danger" title="Delete vehicle">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($pag['total_pages'] > 1): ?>
        <div class="card-footer bg-white d-flex align-items-center justify-content-between flex-wrap gap-2 py-3 px-4">
            <small class="text-muted">
                Showing <?= $pag['offset'] + 1 ?>–<?= min($pag['offset'] + $pag['per_page'], $total) ?> of <?= number_format($total) ?>
            </small>
            <?= paginationLinks($pag, '/vehicles/index.php' . ($search ? '?search=' . urlencode($search) : '')) ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once ROOT . '/includes/footer.php'; ?>
