<?php
require_once __DIR__ . '/includes/layout.php';
$db = db();

$disciplines = $db->query('SELECT * FROM ' . DB_PREFIX . 'disciplines ORDER BY name')->fetch_all(MYSQLI_ASSOC);

page_header('Willkommen');
?>
<style>
.hero{display:flex;align-items:center;gap:40px;background:linear-gradient(135deg,#1a3a5c 0%,#2c5282 60%,#1a3a5c 100%);border-radius:16px;padding:48px 40px;margin-bottom:32px;color:#fff;overflow:hidden;position:relative}
.hero::after{content:'';position:absolute;right:-60px;bottom:-60px;width:260px;height:260px;background:rgba(255,255,255,.04);border-radius:50%}
.hero-text{flex:1;min-width:0}
.hero-text h1{font-size:2rem;font-weight:800;margin-bottom:12px;letter-spacing:-.5px;line-height:1.2}
.hero-text p{font-size:1.05rem;opacity:.88;line-height:1.6;max-width:480px}
.hero-text .hero-badges{display:flex;gap:10px;flex-wrap:wrap;margin-top:20px}
.hero-badge{background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);border-radius:20px;padding:5px 14px;font-size:.82rem;font-weight:600;letter-spacing:.3px}
.hero-robot{flex-shrink:0;display:flex;align-items:center;justify-content:center}
.section-header{display:flex;align-items:baseline;gap:12px;margin-bottom:20px;margin-top:8px}
.section-header h2{font-size:1.25rem;font-weight:700;color:#1a3a5c}
.section-header .section-tag{background:#e8f0fe;color:#1a3a5c;border:1px solid #b0c8f0;border-radius:12px;padding:2px 10px;font-size:.75rem;font-weight:700;letter-spacing:.4px;text-transform:uppercase}
.public-notice{background:#f0faf4;border:1px solid #b0dfc0;border-radius:8px;padding:12px 16px;margin-bottom:24px;font-size:.88rem;color:#1a6e30;display:flex;align-items:center;gap:10px}
.public-notice::before{content:'🌐';font-size:1rem}
@media(max-width:680px){.hero{flex-direction:column;padding:32px 20px;text-align:center}.hero-robot{order:-1}.hero-text .hero-badges{justify-content:center}}
</style>

<!-- Hero / Willkommensbereich -->
<div class="hero">
  <div class="hero-text">
    <h1>RoboCup Rescue<br>am GKM</h1>
    <p>Willkommen beim Roboterwettbewerb des Gymnasiums Korntal-Münchingen. Hier siehst du live die Punktestände, Teams und Ergebnisse aller Disziplinen.</p>
    <div class="hero-badges">
      <span class="hero-badge">Rescue Line</span>
      <span class="hero-badge">Rescue Maze</span>
      <span class="hero-badge">Live-Ergebnisse</span>
    </div>
  </div>
  <div class="hero-robot">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 310" width="160" height="248" aria-label="Roboter">
      <!-- Antenne -->
      <line x1="100" y1="28" x2="100" y2="52" stroke="#7ec8e3" stroke-width="4" stroke-linecap="round"/>
      <circle cx="100" cy="20" r="9" fill="#e74c3c"/>
      <circle cx="100" cy="20" r="4" fill="#ff8080"/>
      <!-- Kopf -->
      <rect x="55" y="52" width="90" height="72" rx="12" fill="#f8faff"/>
      <rect x="55" y="52" width="90" height="72" rx="12" fill="none" stroke="#7ec8e3" stroke-width="2"/>
      <!-- Augen -->
      <circle cx="80" cy="78" r="14" fill="#1a3a5c"/>
      <circle cx="120" cy="78" r="14" fill="#1a3a5c"/>
      <circle cx="80" cy="78" r="9" fill="#3498db"/>
      <circle cx="120" cy="78" r="9" fill="#3498db"/>
      <circle cx="83" cy="75" r="3.5" fill="#fff"/>
      <circle cx="123" cy="75" r="3.5" fill="#fff"/>
      <!-- Mund -->
      <rect x="74" y="105" width="52" height="11" rx="5.5" fill="#1a3a5c"/>
      <rect x="80" y="108" width="8" height="5" rx="2" fill="#7ec8e3"/>
      <rect x="92" y="108" width="8" height="5" rx="2" fill="#7ec8e3"/>
      <rect x="104" y="108" width="8" height="5" rx="2" fill="#7ec8e3"/>
      <!-- Hals -->
      <rect x="86" y="124" width="28" height="12" rx="4" fill="#cbd5e8"/>
      <!-- Körper -->
      <rect x="42" y="136" width="116" height="100" rx="12" fill="#f8faff" stroke="#7ec8e3" stroke-width="2"/>
      <!-- Brust-Panel -->
      <rect x="62" y="150" width="76" height="68" rx="7" fill="#1a3a5c"/>
      <!-- Lämpchen -->
      <circle cx="80" cy="167" r="7" fill="#e74c3c"/>
      <circle cx="80" cy="167" r="3.5" fill="#ff6060" opacity=".8"/>
      <circle cx="100" cy="167" r="7" fill="#2ecc71"/>
      <circle cx="100" cy="167" r="3.5" fill="#80ffa0" opacity=".8"/>
      <circle cx="120" cy="167" r="7" fill="#f39c12"/>
      <circle cx="120" cy="167" r="3.5" fill="#ffd080" opacity=".8"/>
      <!-- Balken -->
      <rect x="68" y="184" width="64" height="6" rx="3" fill="#3498db" opacity=".7"/>
      <rect x="68" y="195" width="44" height="6" rx="3" fill="#3498db" opacity=".45"/>
      <rect x="68" y="206" width="54" height="6" rx="3" fill="#3498db" opacity=".3"/>
      <!-- Arme -->
      <rect x="10" y="136" width="28" height="82" rx="12" fill="#f8faff" stroke="#7ec8e3" stroke-width="2"/>
      <rect x="162" y="136" width="28" height="82" rx="12" fill="#f8faff" stroke="#7ec8e3" stroke-width="2"/>
      <!-- Hände -->
      <circle cx="24" cy="228" r="13" fill="#f8faff" stroke="#7ec8e3" stroke-width="2"/>
      <circle cx="176" cy="228" r="13" fill="#f8faff" stroke="#7ec8e3" stroke-width="2"/>
      <!-- Beine -->
      <rect x="60" y="236" width="32" height="66" rx="10" fill="#f8faff" stroke="#7ec8e3" stroke-width="2"/>
      <rect x="108" y="236" width="32" height="66" rx="10" fill="#f8faff" stroke="#7ec8e3" stroke-width="2"/>
      <!-- Füße -->
      <rect x="52" y="292" width="48" height="16" rx="7" fill="#1a3a5c"/>
      <rect x="100" y="292" width="48" height="16" rx="7" fill="#1a3a5c"/>
    </svg>
  </div>
</div>

<!-- Öffentlicher Bereich: Ergebnisse -->
<div class="section-header">
  <h2>Aktuelle Ergebnisse</h2>
  <span class="section-tag">Öffentlich</span>
</div>
<div class="public-notice">
  Diese Ergebnisse sind öffentlich sichtbar – kein Login erforderlich.
</div>

<?php if (empty($disciplines)): ?>
  <div class="card"><p style="color:#888;font-size:.9rem">Es wurden noch keine Disziplinen angelegt.</p></div>
<?php endif; ?>

<?php foreach ($disciplines as $disc): ?>
<?php
$st = $db->prepare('
    SELECT t.name AS team, t.school,
           COUNT(r.id) AS runs,
           COALESCE(SUM(r.score), 0) AS total,
           COALESCE(MAX(r.score), 0) AS best
    FROM ' . DB_PREFIX . 'teams t
    LEFT JOIN ' . DB_PREFIX . 'results r ON r.team_id = t.id
    LEFT JOIN ' . DB_PREFIX . 'rounds  ro ON ro.id = r.round_id
    WHERE t.discipline_id = ?
    GROUP BY t.id
    ORDER BY total DESC, best DESC
');
$st->bind_param('i', $disc['id']);
$st->execute();
$teams = $st->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<div class="card">
  <h2><?= h($disc['name']) ?></h2>
  <?php if ($teams): ?>
  <table>
    <thead>
      <tr><th>#</th><th>Team</th><th>Schule</th><th>Läufe</th><th>Gesamtpunkte</th><th>Bestes Ergebnis</th></tr>
    </thead>
    <tbody>
    <?php foreach ($teams as $i => $t): ?>
      <tr>
        <td><?php if ($i === 0): ?><strong>🥇</strong><?php elseif ($i === 1): ?>🥈<?php elseif ($i === 2): ?>🥉<?php else: ?><?= $i + 1 ?><?php endif; ?></td>
        <td><strong><?= h($t['team']) ?></strong></td>
        <td><?= h($t['school'] ?? '–') ?></td>
        <td><?= $t['runs'] ?></td>
        <td><?= number_format($t['total'], 2) ?></td>
        <td><?= number_format($t['best'],  2) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
    <p style="color:#888;font-size:.9rem">Noch keine Teams in dieser Disziplin.</p>
  <?php endif; ?>
</div>
<?php endforeach; ?>
<?php page_footer(); ?>
