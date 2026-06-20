<?php
require_once __DIR__ . '/../bootstrap.php';
requireLogin();

$db      = getDB();
$perPage = 10;
$page    = max(1, (int)($_GET['page'] ?? 1));
$search  = trim($_GET['search'] ?? '');

$where  = $search
    ? 'WHERE vr.plate_number LIKE ? OR v.model_name LIKE ? OR c.names LIKE ? OR v.chassis_number LIKE ?'
    : '';
$params = $search ? ["%$search%", "%$search%", "%$search%", "%$search%"] : [];

$cntSql = "SELECT COUNT(*) FROM vehicle_registrations vr
           JOIN vehicles v ON v.id = vr.vehicle_id
           JOIN clients  c ON c.id = vr.client_id $where";
$cntStmt = $db->prepare($cntSql);
$cntStmt->execute($params);
$total = (int)$cntStmt->fetchColumn();

$pag = paginate($total, $perPage, $page);

$sql = "SELECT vr.id, vr.plate_number, vr.linked_at,
               v.model_name, v.manufacture_company, v.manufacture_year, v.chassis_number,
               c.names AS client_name, c.national_id AS client_nid, c.telephone
        FROM vehicle_registrations vr
        JOIN vehicles v ON v.id = vr.vehicle_id
        JOIN clients  c ON c.id = vr.client_id
        $where
        ORDER BY vr.linked_at DESC
        LIMIT {$pag['per_page']} OFFSET {$pag['offset']}";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$regs = $stmt->fetchAll();

$pageTitle  = 'Vehicle Registrations';
$activePage = 'linkage';
require_once ROOT . '/includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold mb-0">Vehicle Registrations</h5>
        <small class="text-muted"><?= number_format($total) ?> registration(s) total</small>
    </div>
    <a href="<?= BASE ?>/linkage/create.php" class="btn btn-magerwa">
        <i class="fas fa-file-contract me-2"></i>New Registration
    </a>
</div>

<div class="card table-card">
    <div class="card-header py-3 px-4">
        <form method="GET" class="d-flex gap-2" style="max-width:420px;">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Search plate, model, client…" value="<?= h($search) ?>">
            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
            <?php if ($search): ?>
                <a href="<?= BASE ?>/linkage/index.php" class="btn btn-sm btn-outline-danger"><i class="fas fa-times"></i></a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Plate Number</th>
                        <th>Vehicle</th>
                        <th>Chassis</th>
                        <th>Client</th>
                        <th>Client ID</th>
                        <th>Phone</th>
                        <th class="pe-4">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($regs)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="fas fa-link fa-2x mb-2 d-block text-light"></i>
                                No registrations found<?= $search ? ' for "' . h($search) . '"' : '' ?>.
                                <a href="<?= BASE ?>/linkage/create.php">Create the first one</a>.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($regs as $i => $r): ?>
                            <tr>
                                <td class="ps-4 text-muted small"><?= $pag['offset'] + $i + 1 ?></td>
                                <td><span class="badge-plate"><?= h($r['plate_number']) ?></span></td>
                                <td>
                                    <div class="fw-semibold small"><?= h($r['model_name']) ?></div>
                                    <div class="text-muted" style="font-size:.72rem;">
                                        <?= h($r['manufacture_company']) ?> &bull; <?= h((string)$r['manufacture_year']) ?>
                                    </div>
                                </td>
                                <td><code class="small"><?= h($r['chassis_number']) ?></code></td>
                                <td class="fw-semibold small"><?= h($r['client_name']) ?></td>
                                <td><code class="small"><?= h($r['client_nid']) ?></code></td>
                                <td class="small"><?= h($r['telephone']) ?></td>
                                <td class="small text-muted pe-4"><?= date('d M Y', strtotime($r['linked_at'])) ?></td>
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
            <?= paginationLinks($pag, '/linkage/index.php' . ($search ? '?search=' . urlencode($search) : '')) ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once ROOT . '/includes/footer.php'; ?>
