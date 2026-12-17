<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function require_role(string $role): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }

    if (($_SESSION['level'] ?? '') !== $role) {
        header('Location: dashboard.php');
        exit;
    }
}

function dashboard_for(string $role): string
{
    return match ($role) {
        'admin' => 'halaman_admin.php',
        'pegawai' => 'halaman_pegawai.php',
        'pengurus' => 'halaman_pengurus.php',
        default => 'index.php',
    };
}
