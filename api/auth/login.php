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

$body     = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$email    = trim($body['email'] ?? '');
$password = $body['password'] ?? '';

if (!$email || !$password) {
    jsonResponse(['success' => false, 'error' => 'email and password are required.'], 422);
}

$db   = getDB();
$stmt = $db->prepare('SELECT id, names, email, phone, national_id, password FROM admins WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$admin = $stmt->fetch();

if (!$admin || !password_verify($password, $admin['password'])) {
    jsonResponse(['success' => false, 'error' => 'Invalid email or password.'], 401);
}

session_regenerate_id(true);
$_SESSION['admin_id']    = $admin['id'];
$_SESSION['admin_names'] = $admin['names'];
$_SESSION['admin_email'] = $admin['email'];

jsonResponse([
    'success' => true,
    'message' => 'Login successful.',
    'data'    => [
        'id'          => $admin['id'],
        'names'       => $admin['names'],
        'email'       => $admin['email'],
        'phone'       => $admin['phone'],
        'national_id' => $admin['national_id'],
    ],
]);
