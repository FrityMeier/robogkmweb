<?php
require_once __DIR__ . '/includes/layout.php';
session_start_safe();
if (current_user()) { header('Location: ' . APP_URL . '/admin/'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $error = login(trim($_POST['email'] ?? ''), $_POST['password'] ?? '');
    if (!$error) { header('Location: ' . APP_URL . '/admin/'); exit; }
}

page_header('Anmelden');
?>
<h1>Anmelden</h1>
<div class="card" style="max-width:420px">
  <?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <div class="form-group">
      <label>E-Mail</label>
      <input type="email" name="email" required autofocus value="<?= h($_POST['email'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label>Passwort</label>
      <input type="password" name="password" required>
    </div>
    <button class="btn btn-primary" type="submit">Anmelden</button>
    <a href="<?= APP_URL ?>/register.php" class="btn btn-secondary" style="margin-left:8px">Registrieren</a>
  </form>
</div>
<?php page_footer(); ?>
