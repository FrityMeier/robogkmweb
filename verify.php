<?php
require_once __DIR__ . '/includes/layout.php';

$ok = false;
$token = trim($_GET['token'] ?? '');
if ($token) {
    $db = db();
    $st = $db->prepare('UPDATE ' . DB_PREFIX . 'users SET email_verified=1, verify_token=NULL WHERE verify_token=? AND email_verified=0');
    $st->bind_param('s', $token);
    $st->execute();
    $ok = $st->affected_rows > 0;
}

page_header('E-Mail bestätigen');
?>
<h1>E-Mail bestätigen</h1>
<div class="card" style="max-width:420px">
  <?php if ($ok): ?>
    <div class="alert alert-success">E-Mail-Adresse bestätigt! Du kannst dich jetzt anmelden.</div>
    <a href="<?= APP_URL ?>/login.php" class="btn btn-primary">Zur Anmeldung</a>
  <?php else: ?>
    <div class="alert alert-error">Ungültiger oder abgelaufener Link.</div>
    <a href="<?= APP_URL ?>/register.php" class="btn btn-secondary">Erneut registrieren</a>
  <?php endif; ?>
</div>
<?php page_footer(); ?>
