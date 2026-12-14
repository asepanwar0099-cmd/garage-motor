<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/helpers.php';
if (!isset($_SESSION['user'])) {
    header('Location: ' . base_url('auth/login.php'));
    exit;
}
function require_role(array $roles): void {
    if (!in_array($_SESSION['user']['role'], $roles, true)) {
        http_response_code(403);
        exit('Akses ditolak');
    }
}
