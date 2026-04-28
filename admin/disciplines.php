<?php
require_once __DIR__ . '/../includes/layout.php';
require_login(['admin','organisator']);
$db = db(); $p = DB_PREFIX;
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        if ($name) {
            $st = $db->prepare("INSERT INTO {$p}disciplines (name, description) VALUES (?,?)");
            $st->bind_param('ss', $name, $desc);
            $st->execute();
            $msg = 'Disziplin angelegt.';
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        $db->query("DELETE FROM {$p}disciplines WHERE id=$id");
        $msg = 'Disziplin gelöscht.';
    }
}

$disciplines = $db->query("SELECT * FROM {$p}disciplines ORDER BY name")->fetch_all(MYSQLI_ASSOC);

page_header('Disziplinen');
?>
<h1>Disziplinen</h1>
<?php if ($msg): ?><div class="alert alert-success"><?= h($msg) ?></div><?php endif; ?>

<div class="card">
  <h2>Disziplin hinzufügen</h2>
  <form method="post" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <input type="hidden" name="action" value="add">
    <div class="form-group" style="flex:1 1 180px"><label>Name</label><input name="name" required></div>
    <div class="form-group" style="flex:2 1 240px"><label>Beschreibung</label><input name="description"></div>
    <div><button class="btn btn-primary" type="submit">Hinzufügen</button></div>
  </form>
</div>

<div class="card">
  <h2>Alle Disziplinen</h2>
  <table>
    <thead><tr><th>Name</th><th>Beschreibung</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($disciplines as $d): ?>
    <tr>
      <td><?= h($d['name']) ?></td>
      <td><?= h($d['description'] ?? '') ?></td>
      <td>
        <form method="post" style="display:inline" onsubmit="return confirm('Disziplin löschen?')">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $d['id'] ?>">
          <button class="btn btn-danger btn-sm" type="submit">Löschen</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php page_footer(); ?>
