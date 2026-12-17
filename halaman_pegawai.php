<?php
require_once __DIR__ . '/auth.php';
require_role('pegawai');
$roleLabel = 'Pegawai';
$initial = 'P';
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Dashboard Pegawai · Ruang Kerja</title><link rel="stylesheet" href="style.css"></head>
<body class="app-page">
    <aside class="sidebar">
        <a class="brand" href="halaman_pegawai.php"><span class="brand-mark">R</span> ruangkerja</a>
        <div class="side-label">WORKSPACE</div>
        <a class="nav-item active" href="halaman_pegawai.php"><span class="nav-icon">▦</span> Ringkasan</a>
        <div class="side-bottom"><div class="side-profile"><span class="avatar small"><?= e($initial) ?></span><div><strong><?= e($roleLabel) ?></strong><small><?= e((string) ($_SESSION['nama'] ?? '')) ?></small></div></div><a class="signout" href="logout.php">Keluar <span>↗</span></a></div>
    </aside>
    <main class="main-content">
        <header class="topbar"><div><span class="breadcrumb">Workspace <span>/</span> Dashboard</span><h1>Ringkasan</h1></div><div class="top-user"><span class="avatar"><?= e($initial) ?></span><div><strong><?= e((string) ($_SESSION['nama'] ?? '')) ?></strong><small><?= e($roleLabel) ?></small></div></div></header>
        <section class="welcome-card"><div><span class="eyebrow light">DASHBOARD PEGAWAI</span><h2>Halo, <?= e((string) ($_SESSION['nama'] ?? '')) ?> <span>✦</span></h2><p>Semoga harimu produktif. Semua pekerjaanmu dimulai di sini.</p></div><div class="welcome-art" aria-hidden="true"><span class="art-orbit"></span><span class="art-square">✳</span></div></section>
        <section class="section-head"><div><h2>Area kerja</h2><p>Ringkasan akun dan akses yang tersedia untukmu.</p></div><span class="role-chip staff-chip">● Pegawai</span></section>
        <section class="card-grid">
            <article class="work-card"><span class="card-icon violet">◷</span><span class="card-kicker">AKUN AKTIF</span><h3>Siap untuk bekerja</h3><p>Akunmu berhasil masuk dan sesi kerja sedang aktif.</p><span class="card-link">Status akun <span>✓</span></span></article>
            <article class="work-card"><span class="card-icon mint">♙</span><span class="card-kicker">PROFIL</span><h3><?= e((string) ($_SESSION['nama'] ?? '')) ?></h3><p>Username yang terdaftar: <?= e((string) ($_SESSION['username'] ?? '')) ?>.</p><span class="card-link">Profil pegawai <span>→</span></span></article>
            <article class="work-card soft-card"><span class="card-icon peach">✦</span><span class="card-kicker">AKSES</span><h3>Ruang pegawai</h3><p>Halaman dan informasi khusus pegawai ditampilkan di area ini.</p><span class="card-link">Role: Pegawai <span>→</span></span></article>
        </section>
        <footer class="app-footer">Ruang Kerja <span>·</span> Portal manajemen pengguna</footer>
    </main>
</body>
</html>
