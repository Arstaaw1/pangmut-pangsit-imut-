<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const ADMIN_USERNAME = 'owner';
const ADMIN_PASSWORD = 'pangmut2026';

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['pangmut_admin']) && $_SESSION['pangmut_admin'] === true;
}

function require_admin_session(): void
{
    if (!is_admin_logged_in()) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => 'Akses ditolak. Silakan login sebagai Owner/Kasir.']);
        exit;
    }
}
