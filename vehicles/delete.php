<?php
require_once __DIR__ . '/../bootstrap.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE . '/vehicles/index.php');
    exit;
}

$id = max(0, (int)($_POST['id'] ?? 0));

if ($id <= 0) {
    flashMessage('error', 'Invalid vehicle selected.');
    header('Location: ' . BASE . '/vehicles/index.php');
    exit;
}

$db = getDB();
$stmt = $db->prepare('SELECT model_name, chassis_number FROM vehicles WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$vehicle = $stmt->fetch();

if (!$vehicle) {
    flashMessage('error', 'Vehicle was not found.');
    header('Location: ' . BASE . '/vehicles/index.php');
    exit;
}

$db->prepare('DELETE FROM vehicles WHERE id = ?')->execute([$id]);
flashMessage('success', 'Vehicle "' . $vehicle['model_name'] . '" deleted successfully.');

header('Location: ' . BASE . '/vehicles/index.php');
exit;
