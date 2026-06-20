<?php
require_once __DIR__ . '/bootstrap.php';
requireLogin();

$db = getDB();

$totalClients  = (int)$db->query('SELECT COUNT(*) FROM clients')->fetchColumn();
$totalVehicles = (int)$db->query('SELECT COUNT(*) FROM vehicles')->fetchColumn();
$totalLinked   = (int)$db->query('SELECT COUNT(*) FROM vehicle_registrations')->fetchColumn();
$totalAdmins   = (int)$db->query('SELECT COUNT(*) FROM admins')->fetchColumn();

$recentRegs = $db->query(
    'SELECT vr.plate_number, vr.linked_at, v.model_name, v.manufacture_company, c.names AS client_name
     FROM vehicle_registrations vr
     JOIN vehicles v ON v.id = vr.vehicle_id
     JOIN clients  c ON c.id = vr.client_id
     ORDER BY vr.linked_at DESC
     LIMIT 5'
)->fetchAll();

$pageTitle  = 'Dashboard';
$activePage = 'dashboard';
require_once ROOT . '/includes/header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#e8f5e9;">
                    <i class="fas fa-users" style="color:#1e8449;"></i>
                </div>
                <div>
                    <div class="fs-3 fw-bold lh-1"><?= number_format($totalClients) ?></div>
                    <div class="text-muted small mt-1">Total Clients</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#e3f2fd;">
                    <i class="fas fa-car" style="color:#1565c0;"></i>
                </div>
                <div>
                    <div class="fs-3 fw-bold lh-1"><?= number_format($totalVehicles) ?></div>
                    <div class="text-muted small mt-1">Total Vehicles</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#fff3e0;">
                    <i class="fas fa-link" style="color:#e65100;"></i>
                </div>
                <div>
                    <div class="fs-3 fw-bold lh-1"><?= number_format($totalLinked) ?></div>
                    <div class="text-muted small mt-1">Registrations</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#f3e5f5;">
                    <i class="fas fa-user-shield" style="color:#6a1b9a;"></i>
                </div>
                <div>
                    <div class="fs-3 fw-bold lh-1"><?= number_format($totalAdmins) ?></div>
                    <div class="text-muted small mt-1">Admins</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card table-card">
            <div class="card-header d-flex align-items-center justify-content-between py-3 px-4">
                <span><i class="fas fa-clock me-2 text-muted"></i>Recent Registrations</span>
                <a href="<?= BASE ?>/linkage/index.php" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Plate Number</th>
                                <th>Vehicle</th>
                                <th>Client</th>
                                <th class="pe-4">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentRegs)): ?>
                                <tr><td colspan="4" class="text-center text-muted py-4">No registrations yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($recentRegs as $r): ?>
                                    <tr>
                                        <td class="ps-4"><span class="badge-plate"><?= h($r['plate_number']) ?></span></td>
                                        <td>
                                            <div class="fw-semibold small"><?= h($r['model_name']) ?></div>
                                            <div class="text-muted" style="font-size:.75rem;"><?= h($r['manufacture_company']) ?></div>
                                        </td>
                                        <td class="small"><?= h($r['client_name']) ?></td>
                                        <td class="text-muted small pe-4"><?= date('d M Y', strtotime($r['linked_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card table-card h-100">
            <div class="card-header py-3 px-4">
                <i class="fas fa-bolt me-2 text-muted"></i>Quick Actions
            </div>
            <div class="card-body d-flex flex-column gap-2 p-3">
                <a href="<?= BASE ?>/clients/create.php" class="btn btn-outline-success d-flex align-items-center gap-2">
                    <i class="fas fa-user-plus"></i> Register New Client
                </a>
                <a href="<?= BASE ?>/vehicles/create.php" class="btn btn-outline-primary d-flex align-items-center gap-2">
                    <i class="fas fa-plus-circle"></i> Add New Vehicle
                </a>
                <a href="<?= BASE ?>/linkage/create.php" class="btn btn-magerwa d-flex align-items-center gap-2">
                    <i class="fas fa-file-contract"></i> Create Registration
                </a>
                <hr class="my-1">
                <a href="<?= BASE ?>/clients/index.php" class="btn btn-light d-flex align-items-center gap-2 text-start">
                    <i class="fas fa-list text-muted"></i> View All Clients
                </a>
                <a href="<?= BASE ?>/vehicles/index.php" class="btn btn-light d-flex align-items-center gap-2 text-start">
                    <i class="fas fa-list text-muted"></i> View All Vehicles
                </a>
                <a href="<?= BASE ?>/linkage/index.php" class="btn btn-light d-flex align-items-center gap-2 text-start">
                    <i class="fas fa-list text-muted"></i> View All Registrations
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT . '/includes/footer.php'; ?>
