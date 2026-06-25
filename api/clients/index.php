<?php
declare(strict_types=1);
define('JSON_API', true);
require_once __DIR__ . '/../../bootstrap.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
requireLoginApi();

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $page    = max(1, (int)($_GET['page'] ?? 1));
    $perPage = min(100, max(1, (int)($_GET['per_page'] ?? 10)));
    $search  = trim($_GET['search'] ?? '');

    $where  = $search ? 'WHERE names LIKE ? OR national_id LIKE ? OR telephone LIKE ?' : '';
    $params = $search ? ["%$search%", "%$search%", "%$search%"] : [];

    $cntStmt = $db->prepare("SELECT COUNT(*) FROM clients $where");
    $cntStmt->execute($params);
    $total = (int)$cntStmt->fetchColumn();
    $pag   = paginate($total, $perPage, $page);

    $stmt = $db->prepare("SELECT * FROM clients $where ORDER BY created_at DESC LIMIT {$pag['per_page']} OFFSET {$pag['offset']}");
    $stmt->execute($params);

    jsonResponse([
        'success'    => true,
        'data'       => $stmt->fetchAll(),
        'pagination' => $pag,
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body        = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $names       = trim($body['names'] ?? '');
    $national_id = trim($body['national_id'] ?? '');
    $telephone   = trim($body['telephone'] ?? '');
    $address     = trim($body['address'] ?? '');

    $errs = [];
    if (!$names)       $errs[] = 'names is required.';
    if (!$national_id) $errs[] = 'national_id is required.';
    if (!$telephone)   $errs[] = 'telephone is required.';
    if (!$address)     $errs[] = 'address is required.';

    if (!empty($errs)) { jsonResponse(['success' => false, 'errors' => $errs], 422); }

    $chk = $db->prepare('SELECT id FROM clients WHERE national_id = ? LIMIT 1');
    $chk->execute([$national_id]);
    if ($chk->fetch()) {
        jsonResponse(['success' => false, 'error' => 'Client with this National ID already exists.'], 409);
    }

    $db->prepare('INSERT INTO clients (names, national_id, telephone, address) VALUES (?,?,?,?)')
       ->execute([$names, $national_id, $telephone, $address]);
    $id = (int)$db->lastInsertId();

    jsonResponse([
        'success' => true,
        'message' => 'Client registered successfully.',
        'data'    => ['id' => $id, 'names' => $names, 'national_id' => $national_id, 'telephone' => $telephone, 'address' => $address],
    ], 201);
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT' || $_SERVER['REQUEST_METHOD'] === 'PATCH') {
    $body        = json_decode(file_get_contents('php://input'), true) ?? [];
    $id          = max(0, (int)($body['id'] ?? $_GET['id'] ?? 0));
    $names       = trim($body['names'] ?? '');
    $national_id = trim($body['national_id'] ?? '');
    $telephone   = trim($body['telephone'] ?? '');
    $address     = trim($body['address'] ?? '');

    $errs = [];
    if ($id <= 0)       $errs[] = 'id is required.';
    if (!$names)        $errs[] = 'names is required.';
    if (!$national_id)  $errs[] = 'national_id is required.';
    if (!$telephone)    $errs[] = 'telephone is required.';
    if (!$address)      $errs[] = 'address is required.';

    if (!empty($errs)) { jsonResponse(['success' => false, 'errors' => $errs], 422); }

    $exists = $db->prepare('SELECT id FROM clients WHERE id = ? LIMIT 1');
    $exists->execute([$id]);
    if (!$exists->fetch()) {
        jsonResponse(['success' => false, 'error' => 'Client not found.'], 404);
    }

    $chk = $db->prepare('SELECT id FROM clients WHERE national_id = ? AND id <> ? LIMIT 1');
    $chk->execute([$national_id, $id]);
    if ($chk->fetch()) {
        jsonResponse(['success' => false, 'error' => 'A different client already uses this National ID.'], 409);
    }

    $db->prepare('UPDATE clients SET names = ?, national_id = ?, telephone = ?, address = ? WHERE id = ?')
       ->execute([$names, $national_id, $telephone, $address, $id]);

    jsonResponse([
        'success' => true,
        'message' => 'Client updated successfully.',
        'data'    => ['id' => $id, 'names' => $names, 'national_id' => $national_id, 'telephone' => $telephone, 'address' => $address],
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $body = json_decode(file_get_contents('php://input'), true) ?? [];
    $id   = max(0, (int)($body['id'] ?? $_GET['id'] ?? 0));

    if ($id <= 0) {
        jsonResponse(['success' => false, 'error' => 'id is required.'], 422);
    }

    $stmt = $db->prepare('SELECT names FROM clients WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $client = $stmt->fetch();

    if (!$client) {
        jsonResponse(['success' => false, 'error' => 'Client not found.'], 404);
    }

    $db->prepare('DELETE FROM clients WHERE id = ?')->execute([$id]);

    jsonResponse([
        'success' => true,
        'message' => 'Client deleted successfully.',
        'data'    => ['id' => $id, 'names' => $client['names']],
    ]);
}

jsonResponse(['success' => false, 'error' => 'Method not allowed.'], 405);
