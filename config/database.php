<?php
declare(strict_types=1);

// ============================================================
// MAGERWA VTS – Database Configuration (MySQL / XAMPP)
// Edit the four constants below to match your MySQL setup.
// ============================================================
define('DB_HOST', 'localhost');   // XAMPP default
define('DB_PORT', '3306');
define('DB_NAME', 'magerwa_vts'); // must match your setup.sql database name
define('DB_USER', 'root');        // XAMPP default user
define('DB_PASS', '');            // XAMPP default password (blank)

function getDB(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    try {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            DB_HOST, DB_PORT, DB_NAME
        );
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        if (defined('JSON_API') && JSON_API) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'DB error: ' . $e->getMessage()]);
            exit;
        }
        die('<div style="font-family:sans-serif;padding:40px;color:#c0392b;background:#fdf0ef;
             border:1px solid #e74c3c;border-radius:8px;margin:40px auto;max-width:600px">
            <h3>&#9888; Database Connection Error</h3>
            <p>' . htmlspecialchars($e->getMessage()) . '</p>
            <p>Make sure XAMPP MySQL is running and you have run <code>setup.sql</code> in phpMyAdmin.</p>
        </div>');
    }

    return $pdo;
}
