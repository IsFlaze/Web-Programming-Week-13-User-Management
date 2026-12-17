<?php
require_once __DIR__ . '/auth.php';
require_role('admin');
$roleLabel = 'Administrator';
$greeting = 'Kelola ruang kerja dengan percaya diri.';
$initial = 'A';
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Dashboard Admin · Ruang Kerja</title><link rel="stylesheet" href="style.css"></head>
<body class="app-page">
    <aside class="sidebar">
        <a class="brand" href="halaman_admin.php"><span class="brand-mark">R</span> ruangkerja</a>
        <div class="side-label">WORKSPACE</div>
        <a class="nav-item active" href="halaman_admin.php"><span class="nav-icon">▦</span> Ringkasan</a>
        <div class="side-bottom"><div class="side-profile"><span class="avatar small"><?= e($initial) ?></span><div><strong><?= e($roleLabel) ?></strong><small><?= e((string) ($_SESSION['nama'] ?? '')) ?></small></div></div><a class="signout" href="logout.php">Keluar <span>↗</span></a></div>
    </aside>
    <main class="main-content">
        <header class="topbar"><div><span class="breadcrumb">Workspace <span>/</span> Dashboard</span><h1>Ringkasan</h1></div><div class="top-user"><span class="avatar"><?= e($initial) ?></span><div><strong><?= e((string) ($_SESSION['nama'] ?? '')) ?></strong><small><?= e($roleLabel) ?></small></div></div></header>
        <section class="welcome-card"><div><span class="eyebrow light">DASHBOARD ADMIN</span><h2>Halo, <?= e((string) ($_SESSION['nama'] ?? '')) ?> <span>✦</span></h2><p><?= e($greeting) ?></p></div><div class="welcome-art" aria-hidden="true"><span class="art-orbit"></span><span class="art-square">✳</span></div></section>
        <section class="section-head"><div><h2>Area kerja</h2><p>Pintasan sesuai peran dan tanggung jawabmu.</p></div><span class="role-chip admin-chip">● Admin</span></section>
        <section class="card-grid">
            <article class="work-card"><span class="card-icon violet">♙</span><span class="card-kicker">PENGATURAN</span><h3>Manajemen pengguna</h3><p>Peranmu dapat mengelola akses dan informasi pengguna.</p><span class="card-link">Area administrator <span>↗</span></span></article>
            <article class="work-card"><span class="card-icon mint">▤</span><span class="card-kicker">WORKSPACE</span><h3>Ringkasan sistem</h3><p>Kamu masuk sebagai administrator dengan akses penuh.</p><span class="card-link">Sesi aktif <span>✓</span></span></article>
            <article class="work-card soft-card"><span class="card-icon peach">✦</span><span class="card-kicker">AKUN SAYA</span><h3><?= e((string) ($_SESSION['username'] ?? '')) ?></h3><p>Akun yang sedang digunakan untuk mengakses portal.</p><span class="card-link">Role: Admin <span>→</span></span></article>
        </section>
        <footer class="app-footer">Ruang Kerja <span>·</span> Portal manajemen pengguna</footer>
    </main>
</body>
</html>
