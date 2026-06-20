<?php
declare(strict_types=1);

function requireLogin(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: ' . BASE . '/login.php');
        exit;
    }
}

function requireLoginApi(): void
{
    if (empty($_SESSION['admin_id'])) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Unauthorized. Please log in via POST /api/auth/login.php first.']);
        exit;
    }
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['admin_id']);
}

function currentAdmin(): array
{
    return [
        'id'    => $_SESSION['admin_id']    ?? null,
        'names' => $_SESSION['admin_names'] ?? '',
        'email' => $_SESSION['admin_email'] ?? '',
    ];
}
