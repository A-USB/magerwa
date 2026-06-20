<?php
declare(strict_types=1);
define('JSON_API', true);
require_once __DIR__ . '/../../bootstrap.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
requireLoginApi();

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $page    = max(1, (int)($_GET['page'] ?? 1));
    $perPage = min(100, max(1, (int)($_GET['per_page'] ?? 10)));
    $search  = trim($_GET['search'] ?? '');

    $where  = $search
        ? 'WHERE vr.plate_number LIKE ? OR v.model_name LIKE ? OR c.names LIKE ?'
        : '';
    $params = $search ? ["%$search%", "%$search%", "%$search%"] : [];

    $cntSql = "SELECT COUNT(*) FROM vehicle_registrations vr
               JOIN vehicles v ON v.id = vr.vehicle_id
               JOIN clients  c ON c.id = vr.client_id $where";
    $cntStmt = $db->prepare($cntSql);
    $cntStmt->execute($params);
    $total = (int)$cntStmt->fetchColumn();
    $pag   = paginate($total, $perPage, $page);

    $sql = "SELECT vr.id, vr.plate_number, vr.linked_at,
                   v.id AS vehicle_id, v.chassis_number, v.model_name, v.manufacture_company, v.manufacture_year, v.price,
                   c.id AS client_id, c.names AS client_name, c.national_id AS client_nid, c.telephone, c.address
            FROM vehicle_registrations vr
            JOIN vehicles v ON v.id = vr.vehicle_id
            JOIN clients  c ON c.id = vr.client_id
            $where
            ORDER BY vr.linked_at DESC
            LIMIT {$pag['per_page']} OFFSET {$pag['offset']}";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);

    jsonResponse([
        'success'    => true,
        'data'       => $stmt->fetchAll(),
        'pagination' => $pag,
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body       = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $vehicle_id = (int)($body['vehicle_id'] ?? 0);
    $client_id  = (int)($body['client_id'] ?? 0);
    $plate      = strtoupper(trim($body['plate_number'] ?? ''));

    $errs = [];
    if (!$vehicle_id) $errs[] = 'vehicle_id is required.';
    if (!$client_id)  $errs[] = 'client_id is required.';
    if (!$plate)      $errs[] = 'plate_number is required.';
    if ($plate && !preg_match('/^[A-Z0-9\s\-]{3,15}$/', $plate)) {
        $errs[] = 'plate_number format invalid (letters, digits, spaces, hyphens; 3–15 chars).';
    }

    if (!empty($errs)) { jsonResponse(['success' => false, 'errors' => $errs], 422); }

    $vChk = $db->prepare('SELECT id FROM vehicles WHERE id = ? LIMIT 1');
    $vChk->execute([$vehicle_id]);
    if (!$vChk->fetch()) { jsonResponse(['success' => false, 'error' => 'Vehicle not found.'], 404); }

    $cChk = $db->prepare('SELECT id FROM clients WHERE id = ? LIMIT 1');
    $cChk->execute([$client_id]);
    if (!$cChk->fetch()) { jsonResponse(['success' => false, 'error' => 'Client not found.'], 404); }

    $chk = $db->prepare('SELECT id FROM vehicle_registrations WHERE plate_number = ? OR vehicle_id = ? LIMIT 1');
    $chk->execute([$plate, $vehicle_id]);
    if ($chk->fetch()) {
        jsonResponse(['success' => false, 'error' => 'Plate number or vehicle already registered.'], 409);
    }

    $db->prepare('INSERT INTO vehicle_registrations (vehicle_id, client_id, plate_number) VALUES (?,?,?)')
       ->execute([$vehicle_id, $client_id, $plate]);
    $id = (int)$db->lastInsertId();

    jsonResponse([
        'success' => true,
        'message' => 'Vehicle registered successfully.',
        'data'    => [
            'id'           => $id,
            'vehicle_id'   => $vehicle_id,
            'client_id'    => $client_id,
            'plate_number' => $plate,
        ],
    ], 201);
}

jsonResponse(['success' => false, 'error' => 'Method not allowed.'], 405);
