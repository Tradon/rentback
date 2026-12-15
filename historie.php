<?php
// Historie – zuletzt geschlossene Konten (rentback.sprys.de)
declare(strict_types=1);
require __DIR__ . '/layout.php';

$zeilen = [];
$summe = ['wallets' => 0, 'konten' => 0, 'lamports' => 0];
try {
    require_once __DIR__ . '/config.php';
    $db = new PDO('sqlite:' . RB_DB);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('PRAGMA busy_timeout = 3000');
    $zeilen = $db->query('SELECT ts, wallet, anzahl, lamports, signatur FROM abschluesse ORDER BY lamports DESC LIMIT 50')
                  ->fetchAll(PDO::FETCH_ASSOC);
    $r = $db->query('SELECT COUNT(DISTINCT wallet) w, COALESCE(SUM(anzahl),0) k, COALESCE(SUM(lamports),0) l FROM abschluesse')
            ->fetch(PDO::FETCH_ASSOC);
    $summe = ['wallets' => (int)$r['w'], 'konten' => (int)$r['k'], 'lamports' => (int)$r['l']];
} catch (Exception $e) { /* leer */ }

$kurz = static fn($s) => substr((string)$s, 0, 4) . '…' . substr((string)$s, -4);
$fmt  = static fn($v, $n = 4) => number_format((float)$v, $n, ',', '.');

rb_seite_start('historie', 'Historie – zuletzt geschlossene Konten',
  'Welche Wallets wie viel Speichermiete zurückgeholt haben – mit Link in den Explorer.');
?>
  <h1 class="gold-titel">Historie</h1>
  <p class="lead">Jeder Abschluss wird on-chain nachweisbar protokolliert. Hier stehen die letzten
     Abschlüsse, sortiert nach zurückgeholter Menge. Adressen sind gekürzt – im Explorer siehst du
     die vollständige Transaktion.</p>

  <div class="zeile"><span class="k">Wallets</span><span class="v"><?= $summe['wallets'] ?></span></div>
  <div class="zeile"><span class="k">geschlossene Konten</span><span class="v"><?= $summe['konten'] ?></span></div>
  <div class="zeile"><span class="k">für Nutzer freigeworden</span><span class="gross"><?= $fmt($summe['lamports'] / 1e9) ?> SOL</span></div>

  <?php if ($zeilen): ?>
  <h2>Die letzten Abschlüsse</h2>
  <table>
    <thead><tr><th>Datum</th><th>Wallet</th><th style="text-align:right">Konten</th>
               <th style="text-align:right">zurückgeholt</th><th>Transaktion</th></tr></thead>
    <tbody>
    <?php foreach ($zeilen as $z): ?>
      <tr>
        <td><?= date('d.m.Y H:i', (int)$z['ts']) ?></td>
        <td class="mono"><?= htmlspecialchars($kurz($z['wallet'])) ?></td>
        <td style="text-align:right"><?= (int)$z['anzahl'] ?></td>
        <td style="text-align:right"><?= $fmt($z['lamports'] / 1e9) ?> SOL</td>
        <td><a href="https://orbmarkets.io/tx/<?= htmlspecialchars($z['signatur']) ?>"
               target="_blank" rel="noopener">ansehen ↗</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
    <p class="klein" style="margin-top:20px">Noch keine Abschlüsse erfasst.</p>
  <?php endif; ?>

  <p class="klein" style="margin-top:16px">Sortiert nach zurückgeholter Menge, nicht nach Datum.
     Ältere Abschlüsse findest du über die jeweilige Transaktion im Explorer.</p>
<?php rb_seite_ende(); ?>
