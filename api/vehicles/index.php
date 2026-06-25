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

    $where  = $search ? 'WHERE chassis_number LIKE ? OR model_name LIKE ? OR manufacture_company LIKE ?' : '';
    $params = $search ? ["%$search%", "%$search%", "%$search%"] : [];

    $cntStmt = $db->prepare("SELECT COUNT(*) FROM vehicles $where");
    $cntStmt->execute($params);
    $total = (int)$cntStmt->fetchColumn();
    $pag   = paginate($total, $perPage, $page);

    $stmt = $db->prepare("SELECT * FROM vehicles $where ORDER BY created_at DESC LIMIT {$pag['per_page']} OFFSET {$pag['offset']}");
    $stmt->execute($params);

    jsonResponse([
        'success'    => true,
        'data'       => $stmt->fetchAll(),
        'pagination' => $pag,
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body    = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $chassis = strtoupper(trim($body['chassis_number'] ?? ''));
    $company = trim($body['manufacture_company'] ?? '');
    $year    = (int)($body['manufacture_year'] ?? 0);
    $price   = $body['price'] ?? '';
    $model   = trim($body['model_name'] ?? '');

    $errs = [];
    if (!$chassis) $errs[] = 'chassis_number is required.';
    if (!$company) $errs[] = 'manufacture_company is required.';
    if ($year < 1900 || $year > (int)date('Y') + 1) $errs[] = 'manufacture_year must be a valid year.';
    if (!is_numeric($price) || (float)$price <= 0) $errs[] = 'price must be a positive number.';
    if (!$model)   $errs[] = 'model_name is required.';

    if (!empty($errs)) { jsonResponse(['success' => false, 'errors' => $errs], 422); }

    $chk = $db->prepare('SELECT id FROM vehicles WHERE chassis_number = ? LIMIT 1');
    $chk->execute([$chassis]);
    if ($chk->fetch()) {
        jsonResponse(['success' => false, 'error' => 'Vehicle with this chassis number already exists.'], 409);
    }

    $db->prepare('INSERT INTO vehicles (chassis_number, manufacture_company, manufacture_year, price, model_name) VALUES (?,?,?,?,?)')
       ->execute([$chassis, $company, $year, (float)$price, $model]);
    $id = (int)$db->lastInsertId();

    jsonResponse([
        'success' => true,
        'message' => 'Vehicle registered successfully.',
        'data'    => [
            'id'                  => $id,
            'chassis_number'      => $chassis,
            'manufacture_company' => $company,
            'manufacture_year'    => $year,
            'price'               => (float)$price,
            'model_name'          => $model,
        ],
    ], 201);
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT' || $_SERVER['REQUEST_METHOD'] === 'PATCH') {
    $body    = json_decode(file_get_contents('php://input'), true) ?? [];
    $id      = max(0, (int)($body['id'] ?? $_GET['id'] ?? 0));
    $chassis = strtoupper(trim($body['chassis_number'] ?? ''));
    $company = trim($body['manufacture_company'] ?? '');
    $year    = (int)($body['manufacture_year'] ?? 0);
    $price   = $body['price'] ?? '';
    $model   = trim($body['model_name'] ?? '');

    $errs = [];
    if ($id <= 0) $errs[] = 'id is required.';
    if (!$chassis) $errs[] = 'chassis_number is required.';
    if (!$company) $errs[] = 'manufacture_company is required.';
    if ($year < 1900 || $year > (int)date('Y') + 1) $errs[] = 'manufacture_year must be a valid year.';
    if (!is_numeric($price) || (float)$price <= 0) $errs[] = 'price must be a positive number.';
    if (!$model)   $errs[] = 'model_name is required.';

    if (!empty($errs)) { jsonResponse(['success' => false, 'errors' => $errs], 422); }

    $exists = $db->prepare('SELECT id FROM vehicles WHERE id = ? LIMIT 1');
    $exists->execute([$id]);
    if (!$exists->fetch()) {
        jsonResponse(['success' => false, 'error' => 'Vehicle not found.'], 404);
    }

    $chk = $db->prepare('SELECT id FROM vehicles WHERE chassis_number = ? AND id <> ? LIMIT 1');
    $chk->execute([$chassis, $id]);
    if ($chk->fetch()) {
        jsonResponse(['success' => false, 'error' => 'A different vehicle already uses this chassis number.'], 409);
    }

    $db->prepare(
        'UPDATE vehicles SET chassis_number = ?, manufacture_company = ?, manufacture_year = ?, price = ?, model_name = ? WHERE id = ?'
    )->execute([$chassis, $company, $year, (float)$price, $model, $id]);

    jsonResponse([
        'success' => true,
        'message' => 'Vehicle updated successfully.',
        'data'    => [
            'id'                  => $id,
            'chassis_number'      => $chassis,
            'manufacture_company' => $company,
            'manufacture_year'    => $year,
            'price'               => (float)$price,
            'model_name'          => $model,
        ],
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $body = json_decode(file_get_contents('php://input'), true) ?? [];
    $id   = max(0, (int)($body['id'] ?? $_GET['id'] ?? 0));

    if ($id <= 0) {
        jsonResponse(['success' => false, 'error' => 'id is required.'], 422);
    }

    $stmt = $db->prepare('SELECT model_name, chassis_number FROM vehicles WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $vehicle = $stmt->fetch();

    if (!$vehicle) {
        jsonResponse(['success' => false, 'error' => 'Vehicle not found.'], 404);
    }

    $db->prepare('DELETE FROM vehicles WHERE id = ?')->execute([$id]);

    jsonResponse([
        'success' => true,
        'message' => 'Vehicle deleted successfully.',
        'data'    => ['id' => $id, 'model_name' => $vehicle['model_name'], 'chassis_number' => $vehicle['chassis_number']],
    ]);
}

jsonResponse(['success' => false, 'error' => 'Method not allowed.'], 405);
