<?php
require_once __DIR__ . '/includes/layout.php';
$user = require_login();
$db   = db();
$msg  = '';
$err  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password']     ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $st = $db->prepare('SELECT password_hash FROM ' . DB_PREFIX . 'users WHERE id = ?');
    $st->bind_param('i', $user['id']);
    $st->execute();
    $row = $st->get_result()->fetch_assoc();

    if (!password_verify($current, $row['password_hash'])) {
        $err = 'Das aktuelle Passwort ist falsch.';
    } elseif (strlen($new) < 8) {
        $err = 'Das neue Passwort muss mindestens 8 Zeichen lang sein.';
    } elseif ($new !== $confirm) {
        $err = 'Die Passwörter stimmen nicht überein.';
    } else {
        $hash = password_hash($new, PASSWORD_BCRYPT);
        $st2  = $db->prepare('UPDATE ' . DB_PREFIX . 'users SET password_hash = ? WHERE id = ?');
        $st2->bind_param('si', $hash, $user['id']);
        $st2->execute();
        $msg = 'Passwort erfolgreich geändert.';
    }
}

page_header('Mein Profil');
?>
<h1>Mein Profil</h1>

<div class="card" style="max-width:440px">
  <h2>Passwort ändern</h2>
  <?php if ($msg): ?><div class="alert alert-success"><?= h($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="alert alert-error"><?= h($err) ?></div><?php endif; ?>

  <form method="post">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

    <div class="form-group">
      <label>Aktuelles Passwort</label>
      <input type="password" name="current_password" required autofocus>
    </div>
    <div class="form-group">
      <label>Neues Passwort <span style="color:#888;font-size:.8rem">(min. 8 Zeichen)</span></label>
      <input type="password" name="new_password" required minlength="8">
    </div>
    <div class="form-group">
      <label>Neues Passwort bestätigen</label>
      <input type="password" name="confirm_password" required minlength="8">
    </div>

    <button type="submit" class="btn btn-primary">Passwort ändern</button>
  </form>
</div>

<div class="card" style="max-width:440px;margin-top:0">
  <h2>Kontodaten</h2>
  <table>
    <tr><th style="width:120px">Name</th><td><?= h($user['name']) ?></td></tr>
    <tr><th>E-Mail</th><td><?= h($user['email']) ?></td></tr>
    <tr><th>Rolle</th><td><?= h($user['role']) ?></td></tr>
  </table>
</div>
<?php page_footer(); ?>
