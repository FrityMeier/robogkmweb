<?php
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/mailer.php';
session_start_safe();
if (current_user()) { header('Location: ' . APP_URL . '/admin/'); exit; }

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim($_POST['email'] ?? '');
    $name  = trim($_POST['name']  ?? '');
    $pass  = $_POST['password']   ?? '';
    $pass2 = $_POST['password2']  ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Ungültige E-Mail-Adresse.';
    } elseif (strlen($name) < 2) {
        $error = 'Bitte gib deinen Namen ein.';
    } elseif (strlen($pass) < 8) {
        $error = 'Passwort muss mindestens 8 Zeichen haben.';
    } elseif ($pass !== $pass2) {
        $error = 'Passwörter stimmen nicht überein.';
    } else {
        $db    = db();
        $check = $db->prepare('SELECT id FROM ' . DB_PREFIX . 'users WHERE email = ?');
        $check->bind_param('s', $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = 'Diese E-Mail-Adresse ist bereits registriert.';
        } else {
            $token = bin2hex(random_bytes(32));
            $hash  = password_hash($pass, PASSWORD_BCRYPT);
            $st    = $db->prepare('INSERT INTO ' . DB_PREFIX . 'users (email, name, password_hash, verify_token) VALUES (?,?,?,?)');
            $st->bind_param('ssss', $email, $name, $hash, $token);
            $st->execute();

            $link = APP_URL . '/verify.php?token=' . $token;
            $body = "<p>Hallo {$name},</p>
                     <p>bitte bestätige deine E-Mail-Adresse:</p>
                     <p><a href='{$link}'>{$link}</a></p>
                     <p>Der Link ist 24 Stunden gültig.</p>";
            send_mail($email, 'RoboGKMWeb – E-Mail bestätigen', $body);
            $success = 'Registrierung erfolgreich! Bitte prüfe deine E-Mails.';
        }
    }
}

page_header('Registrieren');
?>
<h1>Registrieren</h1>
<div class="card" style="max-width:440px">
  <?php if ($error):   ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert alert-success"><?= h($success) ?></div><?php endif; ?>
  <?php if (!$success): ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <div class="form-group"><label>Name</label>
      <input name="name" required value="<?= h($_POST['name'] ?? '') ?>"></div>
    <div class="form-group"><label>E-Mail</label>
      <input type="email" name="email" required value="<?= h($_POST['email'] ?? '') ?>"></div>
    <div class="form-group"><label>Passwort (min. 8 Zeichen)</label>
      <input type="password" name="password" required></div>
    <div class="form-group"><label>Passwort wiederholen</label>
      <input type="password" name="password2" required></div>
    <button class="btn btn-primary" type="submit">Registrieren</button>
    <a href="<?= APP_URL ?>/login.php" class="btn btn-secondary" style="margin-left:8px">Zurück</a>
  </form>
  <?php endif; ?>
</div>
<?php page_footer(); ?>
