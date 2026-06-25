<?php
require_once __DIR__ . '/../bootstrap.php';
requireLogin();

$db      = getDB();
$perPage = 10;
$page    = max(1, (int)($_GET['page'] ?? 1));
$search  = trim($_GET['search'] ?? '');

$where  = $search ? 'WHERE names LIKE ? OR national_id LIKE ? OR telephone LIKE ?' : '';
$params = $search ? ["%$search%", "%$search%", "%$search%"] : [];

$total = (int)$db->prepare("SELECT COUNT(*) FROM clients $where")->execute($params) ? 0 : 0;
$cntStmt = $db->prepare("SELECT COUNT(*) FROM clients $where");
$cntStmt->execute($params);
$total = (int)$cntStmt->fetchColumn();

$pag  = paginate($total, $perPage, $page);

$stmt = $db->prepare("SELECT * FROM clients $where ORDER BY created_at DESC LIMIT {$pag['per_page']} OFFSET {$pag['offset']}");
$stmt->execute($params);
$clients = $stmt->fetchAll();

$pageTitle  = 'Clients';
$activePage = 'clients';
require_once ROOT . '/includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold mb-0">Client Records</h5>
        <small class="text-muted"><?= number_format($total) ?> client(s) registered</small>
    </div>
    <a href="<?= BASE ?>/clients/create.php" class="btn btn-magerwa">
        <i class="fas fa-user-plus me-2"></i>Add Client
    </a>
</div>

<div class="card table-card">
    <div class="card-header py-3 px-4">
        <form method="GET" class="d-flex gap-2" style="max-width:400px;">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Search by name, ID, phone…" value="<?= h($search) ?>">
            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
            <?php if ($search): ?>
                <a href="<?= BASE ?>/clients/index.php" class="btn btn-sm btn-outline-danger"><i class="fas fa-times"></i></a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Full Names</th>
                        <th>National ID</th>
                        <th>Telephone</th>
                        <th>Address</th>
                        <th>Registered</th>
                        <th class="pe-4 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($clients)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fas fa-users fa-2x mb-2 d-block text-light"></i>
                                No clients found<?= $search ? ' for "' . h($search) . '"' : '' ?>.
                                <a href="<?= BASE ?>/clients/create.php">Add the first one</a>.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($clients as $i => $c): ?>
                            <tr>
                                <td class="ps-4 text-muted small"><?= $pag['offset'] + $i + 1 ?></td>
                                <td>
                                    <div class="fw-semibold"><?= h($c['names']) ?></div>
                                </td>
                                <td><code class="small"><?= h($c['national_id']) ?></code></td>
                                <td class="small"><?= h($c['telephone']) ?></td>
                                <td class="small text-muted" style="max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= h($c['address']) ?></td>
                                <td class="small text-muted"><?= date('d M Y', strtotime($c['created_at'])) ?></td>
                                <td class="pe-4 text-center">
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Client actions">
                                        <a href="<?= BASE ?>/linkage/create.php?client_id=<?= $c['id'] ?>"
                                           class="btn btn-outline-success" title="Link a vehicle">
                                            <i class="fas fa-link"></i>
                                        </a>
                                        <a href="<?= BASE ?>/clients/edit.php?id=<?= $c['id'] ?>"
                                           class="btn btn-outline-primary" title="Edit client">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <form method="POST" action="<?= BASE ?>/clients/delete.php" class="d-inline"
                                              onsubmit="return confirm('Delete this client? Linked registrations will also be removed.');">
                                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                            <button type="submit" class="btn btn-outline-danger" title="Delete client">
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
            <?= paginationLinks($pag, '/clients/index.php' . ($search ? '?search=' . urlencode($search) : '')) ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once ROOT . '/includes/footer.php'; ?>
