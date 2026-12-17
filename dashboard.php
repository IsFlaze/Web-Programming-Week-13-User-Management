<?php
require_once __DIR__ . '/auth.php';

if (empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

header('Location: ' . dashboard_for((string) ($_SESSION['level'] ?? '')));
exit;
