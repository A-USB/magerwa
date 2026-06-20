<?php
declare(strict_types=1);

define('ROOT', __DIR__);

// Change '/magerwa' to match your XAMPP htdocs folder name
define('BASE', '/magerwa');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once ROOT . '/config/database.php';
require_once ROOT . '/includes/auth_guard.php';
require_once ROOT . '/includes/functions.php';
