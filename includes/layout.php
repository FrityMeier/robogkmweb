<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';

function page_header(string $title, bool $require_auth = false, array $roles = []): void {
    if ($require_auth) require_login($roles);
    $user = current_user();
    ?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?> – <?= APP_NAME ?></title>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:system-ui,sans-serif;background:#f4f4f4;color:#222;min-height:100vh}
nav{background:#1a3a5c;color:#fff;padding:0 20px;display:flex;align-items:center;gap:16px;height:52px}
nav a{color:#cde;text-decoration:none;font-size:.9rem}
nav a:hover{color:#fff}
nav .brand{font-weight:700;font-size:1.1rem;color:#fff;margin-right:auto}
.container{max-width:1100px;margin:24px auto;padding:0 16px}
.card{background:#fff;border:1px solid #ddd;border-radius:8px;padding:20px;margin-bottom:16px}
.card h2{font-size:1.1rem;margin-bottom:14px;border-bottom:1px solid #eee;padding-bottom:8px}
.btn{display:inline-block;padding:7px 16px;border-radius:5px;border:none;cursor:pointer;font-size:.9rem;text-decoration:none}
.btn-primary{background:#1a3a5c;color:#fff}.btn-primary:hover{background:#0f2540}
.btn-danger{background:#c00;color:#fff}.btn-danger:hover{background:#900}
.btn-secondary{background:#e0e0e0;color:#222}.btn-secondary:hover{background:#ccc}
.btn-sm{padding:4px 10px;font-size:.8rem}
input,select,textarea{width:100%;padding:7px 10px;border:1px solid #bbb;border-radius:4px;font-size:.95rem;margin-top:3px}
.form-group{margin-bottom:12px}
.form-group label{font-size:.85rem;color:#555;display:block}
.alert{padding:10px 14px;border-radius:4px;margin-bottom:14px;font-size:.9rem}
.alert-success{background:#e6f9ec;color:#1a6e30;border:1px solid #b0dfc0}
.alert-error{background:#fff0f0;color:#c00;border:1px solid #f5c0c0}
.alert-info{background:#e8f0fe;color:#1a3a5c;border:1px solid #b0c8f0}
table{width:100%;border-collapse:collapse;font-size:.9rem}
th{background:#f0f0f0;text-align:left;padding:8px 10px;border-bottom:2px solid #ddd}
td{padding:7px 10px;border-bottom:1px solid #eee}
tr:hover td{background:#fafafa}
.badge{display:inline-block;padding:2px 8px;border-radius:12px;font-size:.75rem;font-weight:600}
.badge-admin{background:#1a3a5c;color:#fff}
.badge-organisator{background:#6a4c9c;color:#fff}
.badge-lehrer{background:#2e7d32;color:#fff}
h1{font-size:1.4rem;margin-bottom:16px}
</style>
</head>
<body>
<nav>
  <a class="brand" href="<?= APP_URL ?>"><?= APP_NAME ?></a>
  <a href="<?= APP_URL ?>">Ergebnisse</a>
  <a href="<?= APP_URL ?>/student.php">Schüler-Login</a>
  <?php if ($user): ?>
    <a href="<?= APP_URL ?>/admin/">Verwaltung</a>
    <a href="<?= APP_URL ?>/profil.php"><?= h($user['name']) ?></a>
    <a href="<?= APP_URL ?>/logout.php">Abmelden</a>
  <?php else: ?>
    <a href="<?= APP_URL ?>/login.php">Anmelden</a>
  <?php endif; ?>
</nav>
<div class="container">
    <?php
}

function page_footer(): void {
    ?>
</div>
</body>
</html>
    <?php
}
