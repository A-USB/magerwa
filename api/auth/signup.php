<?php
declare(strict_types=1);
define('JSON_API', true);
require_once __DIR__ . '/../../bootstrap.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: POST, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'error' => 'Method not allowed. Use POST.'], 405);
}

$body = json_decode(file_get_contents('php://input'), true) ?? $_POST;

$names       = trim($body['names'] ?? '');
$email       = trim($body['email'] ?? '');
$phone       = trim($body['phone'] ?? '');
$national_id = trim($body['national_id'] ?? '');
$password    = $body['password'] ?? '';

$errs = [];
if (!$names)       $errs[] = 'names is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errs[] = 'A valid email is required.';
if (!$phone)       $errs[] = 'phone is required.';
if (!$national_id) $errs[] = 'national_id is required.';
if (strlen($password) < 8) $errs[] = 'password must be at least 8 characters.';

if (!empty($errs)) {
    jsonResponse(['success' => false, 'errors' => $errs], 422);
}

$db  = getDB();
$chk = $db->prepare('SELECT id FROM admins WHERE email = ? OR national_id = ? LIMIT 1');
$chk->execute([$email, $national_id]);
if ($chk->fetch()) {
    jsonResponse(['success' => false, 'error' => 'An admin with this email or National ID already exists.'], 409);
}

$hash = password_hash($password, PASSWORD_BCRYPT);
$ins  = $db->prepare('INSERT INTO admins (names, email, phone, national_id, password) VALUES (?,?,?,?,?)');
$ins->execute([$names, $email, $phone, $national_id, $hash]);
$id = (int)$db->lastInsertId();

jsonResponse([
    'success' => true,
    'message' => 'Admin account created successfully.',
    'data'    => ['id' => $id, 'names' => $names, 'email' => $email, 'phone' => $phone, 'national_id' => $national_id],
], 201);
