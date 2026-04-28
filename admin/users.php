<?php
require_once __DIR__ . '/../includes/layout.php';
require_login(['admin']);
$db = db(); $p = DB_PREFIX;
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'role') {
        $id   = (int)$_POST['id'];
        $role = $_POST['role'];
        if (in_array($role, ['admin','organisator','lehrer'], true)) {
            $st = $db->prepare("UPDATE {$p}users SET role=? WHERE id=?");
            $st->bind_param('si', $role, $id);
            $st->execute();
            $msg = 'Rolle geändert.';
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        $db->query("DELETE FROM {$p}users WHERE id=$id");
        $msg = 'Benutzer gelöscht.';
    } elseif ($action === 'verify') {
        $id = (int)$_POST['id'];
        $db->query("UPDATE {$p}users SET email_verified=1 WHERE id=$id");
        $msg = 'E-Mail manuell bestätigt.';
    }
}

$users = $db->query("SELECT * FROM {$p}users ORDER BY role, name")->fetch_all(MYSQLI_ASSOC);

page_header('Benutzerverwaltung');
?>
<h1>Benutzerverwaltung</h1>
<?php if ($msg): ?><div class="alert alert-success"><?= h($msg) ?></div><?php endif; ?>

<div class="card">
  <table>
    <thead><tr><th>Name</th><th>E-Mail</th><th>Rolle</th><th>Bestätigt</th><th>Aktionen</th></tr></thead>
    <tbody>
    <?php foreach ($users as $u): ?>
    <tr>
      <td><?= h($u['name']) ?></td>
      <td><?= h($u['email']) ?></td>
      <td>
        <form method="post" style="display:flex;gap:6px;align-items:center">
          <input type="hidden" name="csrf"   value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="role">
          <input type="hidden" name="id"     value="<?= $u['id'] ?>">
          <select name="role" onchange="this.form.submit()">
            <?php foreach (['admin','organisator','lehrer'] as $r): ?>
              <option <?= $u['role']===$r?'selected':'' ?>><?= $r ?></option>
            <?php endforeach; ?>
          </select>
        </form>
      </td>
      <td><?= $u['email_verified'] ? '<span style="color:green">✓</span>' : '<span style="color:#c00">✗</span>' ?></td>
      <td style="display:flex;gap:6px;flex-wrap:wrap">
        <?php if (!$u['email_verified']): ?>
        <form method="post" style="display:inline">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="verify">
          <input type="hidden" name="id" value="<?= $u['id'] ?>">
          <button class="btn btn-secondary btn-sm" type="submit">Bestätigen</button>
        </form>
        <?php endif; ?>
        <form method="post" style="display:inline" onsubmit="return confirm('Benutzer löschen?')">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $u['id'] ?>">
          <button class="btn btn-danger btn-sm" type="submit">Löschen</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php page_footer(); ?>
