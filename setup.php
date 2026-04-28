<?php
require_once __DIR__ . '/includes/db.php';
$db = db();
$p  = DB_PREFIX;

$tables = [
"CREATE TABLE IF NOT EXISTS {$p}users (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    email            VARCHAR(255) UNIQUE NOT NULL,
    name             VARCHAR(100) NOT NULL,
    password_hash    VARCHAR(255) NOT NULL,
    role             ENUM('admin','organisator','lehrer') NOT NULL DEFAULT 'lehrer',
    email_verified   TINYINT(1) NOT NULL DEFAULT 0,
    verify_token     VARCHAR(64),
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

"CREATE TABLE IF NOT EXISTS {$p}disciplines (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

"CREATE TABLE IF NOT EXISTS {$p}teams (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(100) NOT NULL,
    school          VARCHAR(200),
    discipline_id   INT,
    access_code     VARCHAR(60) UNIQUE NOT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (discipline_id) REFERENCES {$p}disciplines(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

"CREATE TABLE IF NOT EXISTS {$p}participants (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    team_id  INT NOT NULL,
    name     VARCHAR(100) NOT NULL,
    FOREIGN KEY (team_id) REFERENCES {$p}teams(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

"CREATE TABLE IF NOT EXISTS {$p}rounds (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    discipline_id   INT NOT NULL,
    name            VARCHAR(100) NOT NULL,
    scheduled_at    DATETIME,
    FOREIGN KEY (discipline_id) REFERENCES {$p}disciplines(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

"CREATE TABLE IF NOT EXISTS {$p}results (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    round_id    INT NOT NULL,
    team_id     INT NOT NULL,
    score       DECIMAL(10,2),
    notes       TEXT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_round_team (round_id, team_id),
    FOREIGN KEY (round_id) REFERENCES {$p}rounds(id) ON DELETE CASCADE,
    FOREIGN KEY (team_id)  REFERENCES {$p}teams(id)  ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
];

$errors = [];
foreach ($tables as $sql) {
    if (!$db->query($sql)) $errors[] = $db->error;
}

// Standard-Disziplinen einfügen
$db->query("INSERT IGNORE INTO {$p}disciplines (name, description) VALUES
    ('Rescue Line',  'Linienverfolgung mit Hindernissen'),
    ('Rescue Maze',  'Navigation durch ein Labyrinth'),
    ('Rescue Simulation', 'Simulierte Rettungsumgebung')");

// Admin-Account anlegen falls noch keiner existiert
$res = $db->query("SELECT COUNT(*) as n FROM {$p}users WHERE role='admin'");
if ($res->fetch_assoc()['n'] == 0) {
    $hash = password_hash('admin123', PASSWORD_BCRYPT);
    $db->query("INSERT INTO {$p}users (email, name, password_hash, role, email_verified)
                VALUES ('admin@schulehdm.de', 'Administrator', '$hash', 'admin', 1)");
}
?>
<!DOCTYPE html>
<html lang="de">
<head><meta charset="UTF-8"><title>Setup – RoboGKMWeb</title>
<style>body{font-family:system-ui;padding:30px;max-width:600px}
.ok{color:green}.err{color:red}pre{background:#f0f0f0;padding:10px;border-radius:4px}</style>
</head>
<body>
<h2>RoboGKMWeb – Datenbank-Setup</h2>
<?php if ($errors): ?>
  <p class="err">Fehler:</p>
  <?php foreach ($errors as $e): ?><pre><?= htmlspecialchars($e) ?></pre><?php endforeach; ?>
<?php else: ?>
  <p class="ok">✓ Alle Tabellen angelegt.</p>
  <p class="ok">✓ Standard-Disziplinen eingetragen.</p>
  <p class="ok">✓ Admin-Account: <strong>admin@schulehdm.de</strong> / Passwort: <strong>admin123</strong></p>
  <p style="margin-top:16px;color:#c00"><strong>Bitte setup.php danach löschen!</strong></p>
  <p><a href="/">Zur Startseite</a></p>
<?php endif; ?>
</body>
</html>
