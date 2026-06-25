<?php
require_once __DIR__ . '/../bootstrap.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE . '/clients/index.php');
    exit;
}

$id = max(0, (int)($_POST['id'] ?? 0));

if ($id <= 0) {
    flashMessage('error', 'Invalid client selected.');
    header('Location: ' . BASE . '/clients/index.php');
    exit;
}

$db = getDB();
$stmt = $db->prepare('SELECT names FROM clients WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$client = $stmt->fetch();

if (!$client) {
    flashMessage('error', 'Client was not found.');
    header('Location: ' . BASE . '/clients/index.php');
    exit;
}

$db->prepare('DELETE FROM clients WHERE id = ?')->execute([$id]);
flashMessage('success', 'Client "' . $client['names'] . '" deleted successfully.');

header('Location: ' . BASE . '/clients/index.php');
exit;
