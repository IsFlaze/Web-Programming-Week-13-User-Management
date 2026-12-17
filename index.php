<?php
require_once __DIR__ . '/auth.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
$loggedOut = isset($_GET['logout']);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Ruang Kerja</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
    <main class="login-layout">
        <section class="login-intro">
            <a class="brand" href="index.php"><span class="brand-mark">R</span> ruangkerja</a>
            <div class="intro-copy">
                <span class="eyebrow">PORTAL MANAJEMEN</span>
                <h1>Satu ruang,<br>untuk bekerja<br><span>lebih terarah.</span></h1>
                <p>Masuk ke portal untuk melanjutkan pekerjaan bersama tim.</p>
            </div>
            <div class="intro-footer"><span class="status-dot"></span> Portal internal · aman dan terhubung</div>
        </section>
        <section class="login-panel">
            <div class="form-wrap">
                <span class="eyebrow">SELAMAT DATANG KEMBALI</span>
                <h2>Masuk ke akun</h2>
                <p class="muted">Gunakan username dan password yang sudah terdaftar.</p>
                <?php if ($loggedOut): ?><div class="notice success" role="status">Kamu sudah keluar dengan aman.</div><?php endif; ?>
                <?php if ($error !== ''): ?><div class="notice error" role="alert"><?= e((string) $error) ?></div><?php endif; ?>
                <form action="cek_login.php" method="post" class="login-form">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" autocomplete="username" placeholder="Masukkan username" required autofocus>
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan password" required>
                    <button class="button" type="submit">Masuk ke portal <span aria-hidden="true">→</span></button>
                </form>
                <p class="login-hint">Akses diberikan sesuai peran akunmu.</p>
            </div>
            <footer class="panel-footer">© <?= date('Y') ?> Ruang Kerja <span>•</span> Manajemen pengguna</footer>
        </section>
    </main>
</body>
</html>
