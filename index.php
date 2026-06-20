<?php
require_once __DIR__ . '/bootstrap.php';
if (isLoggedIn()) {
    header('Location: ' . BASE . '/dashboard.php');
} else {
    header('Location: ' . BASE . '/login.php');
}
exit;
