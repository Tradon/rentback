<?php
// ============================================================
// layout.php – gemeinsames Gerüst für alle rentback-Seiten
// Reiterleiste, Karte, Fußzeile. Tradon, 11.12.2026
// ============================================================
declare(strict_types=1);

/** Reiter: key => [Beschriftung, Datei] */
$REITER = [
    'rechner'    => ['Rechner',    '/'],
    'nfts'       => ['NFTs',       '/nfts.php'],
    'zahlung'    => ['Zahlung',    '/pay.php'],
    'sicherheit' => ['Sicherheit', '/sicherheit.php'],
    'gebuehren'  => ['Gebühren',   '/gebuehren.php'],
    'faq'        => ['FAQ',        '/faq.php'],
    'historie'   => ['Historie',   '/historie.php'],
];

function rb_reiter(string $aktiv): void
{
    global $REITER;
    echo '<nav class="reiter">';
    foreach ($REITER as $key => [$label, $ziel]) {
        $klasse = $key === $aktiv ? ' class="aktiv"' : '';
        echo '<a href="' . htmlspecialchars($ziel, ENT_QUOTES) . '"' . $klasse . '>'
           . htmlspecialchars($label, ENT_QUOTES) . '</a>';
    }
    echo '</nav>';
}

function rb_seite_start(string $aktiv, string $titel, string $beschreibung = '', string $extra = ''): void
{
    ?><!DOCTYPE html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($titel, ENT_QUOTES) ?> | rentback.sprys.de</title>
<meta name="description" content="<?= htmlspecialchars($beschreibung, ENT_QUOTES) ?>">
<link rel="canonical" href="https://rentback.sprys.de<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/', ENT_QUOTES) ?>">
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png">
<link rel="icon" type="image/png" sizes="48x48" href="/favicon-48.png">
<link rel="icon" type="image/png" sizes="96x96" href="/favicon-96.png">
<link rel="icon" type="image/png" sizes="144x144" href="/favicon-144.png">
<link rel="icon" type="image/png" sizes="192x192" href="/favicon-192.png">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<meta name="theme-color" content="#141a2e">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Rentback">
<meta property="og:title" content="<?= htmlspecialchars($titel, ENT_QUOTES) ?> | rentback.sprys.de">
<meta property="og:description" content="<?= htmlspecialchars($beschreibung, ENT_QUOTES) ?>">
<meta property="og:url" content="https://rentback.sprys.de<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/', ENT_QUOTES) ?>">
<meta property="og:image" content="https://rentback.sprys.de/og-image.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="de_DE">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($titel, ENT_QUOTES) ?> | rentback.sprys.de">
<meta name="twitter:description" content="<?= htmlspecialchars($beschreibung, ENT_QUOTES) ?>">
<meta name="twitter:image" content="https://rentback.sprys.de/og-image.png">
<?php if ($aktiv === 'rechner'): ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "rentback – SOL zurückholen",
  "url": "https://rentback.sprys.de/",
  "applicationCategory": "FinanceApplication",
  "operatingSystem": "Web",
  "inLanguage": "de",
  "description": "Leere Token-Konten auf Solana schließen und die hinterlegte Speichermiete zurückholen. Kostenlose Vorschau, 10 % Gebühr nur bei Erfolg.",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "EUR",
    "description": "Vorschau kostenlos; 10 % der zurückgeholten Speichermiete bei Erfolg."
  }
}
</script>
<?php else: ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Start", "item": "https://rentback.sprys.de/" },
    { "@type": "ListItem", "position": 2, "name": "<?= htmlspecialchars($titel, ENT_QUOTES) ?>", "item": "https://rentback.sprys.de<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/', ENT_QUOTES) ?>" }
  ]
}
</script>
<?php endif; ?>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
  min-height:100vh;display:flex;align-items:center;justify-content:center;padding:28px 18px;
  background:radial-gradient(1200px 600px at 20% 10%,#1e2749 0%,#141a2e 45%,#0d1120 100%);color:#e8eaf2}
body::before{content:"";position:fixed;inset:0;pointer-events:none;
  background-image:radial-gradient(1px 1px at 15% 25%,rgba(255,255,255,.35) 50%,transparent 51%),
    radial-gradient(1px 1px at 75% 15%,rgba(255,255,255,.25) 50%,transparent 51%),
    radial-gradient(1.5px 1.5px at 85% 65%,rgba(255,255,255,.3) 50%,transparent 51%),
    radial-gradient(1px 1px at 35% 80%,rgba(255,255,255,.2) 50%,transparent 51%),
    radial-gradient(1px 1px at 55% 45%,rgba(255,255,255,.15) 50%,transparent 51%)}
.card{position:relative;max-width:720px;width:100%;
  border-radius:20px;background:linear-gradient(160deg,rgba(255,255,255,.07) 0%,rgba(255,255,255,.02) 100%);
  border:1px solid rgba(255,255,255,.12);
  box-shadow:0 0 60px rgba(99,102,241,.15),0 30px 60px rgba(0,0,0,.45),inset 0 1px 0 rgba(255,255,255,.08);
  backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);overflow:hidden;animation:fadeUp .8s ease-out both}

/* Reiter: nur rechts und unten eine Kante, zentriert */
.reiter{display:flex;justify-content:center;flex-wrap:wrap;gap:0;padding:18px 20px 0}
.reiter a{display:block;padding:10px 20px;font-size:.85rem;font-weight:600;letter-spacing:.02em;
  color:#9aa3bf;text-decoration:none;border-right:1px solid rgba(255,255,255,.12);
  border-bottom:1px solid rgba(255,255,255,.12);border-radius:0 12px 0 0;
  transition:color .2s,background .2s;white-space:nowrap}
.reiter a:hover{color:#cfd6ee;background:rgba(255,255,255,.04)}
.reiter a.aktiv{color:#ffd98a;background:rgba(255,217,138,.05);border-bottom-color:rgba(255,217,138,.45)}

.innen{padding:26px 34px 34px}
.badge{display:inline-block;padding:6px 14px;margin-bottom:22px;font-size:.72rem;font-weight:600;
  letter-spacing:.12em;text-transform:uppercase;color:#c7c9ff;background:rgba(99,102,241,.14);
  border:1px solid rgba(99,102,241,.35);border-radius:999px}
.logo{width:64px;height:64px;margin:0 auto 20px;display:flex;align-items:center;justify-content:center;
  font-size:1.6rem;font-weight:700;color:#ffd98a;border-radius:18px;
  background:linear-gradient(145deg,#2b3358,#1a2138);border:1px solid rgba(255,217,138,.3);
  box-shadow:0 10px 30px rgba(0,0,0,.4),inset 0 1px 0 rgba(255,255,255,.1)}
h1{font-size:1.45rem;font-weight:600;text-align:center;margin-bottom:10px}
h1 .gold{color:#ffd98a}
h1.gold-titel{color:#ffd98a}
h2{font-size:1rem;font-weight:600;margin:26px 0 10px;color:#cfd6ee;text-align:left}
p{color:#9aa3bf;font-size:.9rem;line-height:1.65}
.innen p{text-align:left}
.subtitle{text-align:center}
.innen h2, .innen ul, .innen ol, .innen table{text-align:left}
ul,ol{margin:8px 0 0 20px;color:#9aa3bf;font-size:.9rem;line-height:1.7}
.lead{font-size:.95rem;line-height:1.7;margin-bottom:22px}
button{font:inherit;border:0;cursor:pointer;border-radius:12px;padding:13px 24px;font-weight:600}
.btn{background:linear-gradient(145deg,#4a5fa8,#6b7fd8);color:#fff}
.btn:hover{filter:brightness(1.07)}
.btn.zweit{background:rgba(255,255,255,.06);color:#cfd6ee;border:1px solid rgba(255,255,255,.16)}
button:disabled{opacity:.45;cursor:default}
.zeile{display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.07);font-size:.9rem;text-align:left}
.zeile:last-child{border-bottom:0}
.zeile .k{color:#98a2bd}
.zeile .v{font-variant-numeric:tabular-nums;color:#e8eaf2}
.gross{font-size:1.5rem;font-weight:700;color:#8ef0b8;font-variant-numeric:tabular-nums}
.klein{font-size:.8rem;color:#7c86a8;line-height:1.6}
.liste{max-height:240px;overflow:auto;margin-top:8px;border:1px solid rgba(255,255,255,.1);border-radius:12px}
.liste table{width:100%;border-collapse:collapse;font-size:.84rem}
.liste th{position:sticky;top:0;background:#1b2440;color:#98a2bd;font-weight:600;text-align:left;
  padding:8px 10px;font-size:.72rem;text-transform:uppercase;letter-spacing:.03em}
.liste td{padding:7px 10px;border-top:1px solid rgba(255,255,255,.06);font-variant-numeric:tabular-nums}
.mono{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;color:#c7cfe6}
.meldung{margin-top:14px;font-size:.88rem;min-height:1.2em;text-align:center}
.ok{color:#8ef0b8}
.fehler{color:#ff9c9c}
hr{border:none;height:1px;margin:26px 0 20px;background:linear-gradient(90deg,transparent,rgba(255,255,255,.14),transparent)}

/* FAQ-Klappmenüs */
details.faq{border-bottom:1px solid rgba(255,255,255,.08);padding:2px 0}
details.faq summary{cursor:pointer;list-style:none;padding:14px 30px 14px 4px;position:relative;
  font-size:.95rem;font-weight:600;color:#cfd6ee;transition:color .2s}
details.faq summary::-webkit-details-marker{display:none}
details.faq summary:hover{color:#ffd98a}
details.faq summary::after{content:"+";position:absolute;right:8px;top:50%;transform:translateY(-50%);
  color:#ffd98a;font-size:1.15rem;font-weight:400}
details.faq[open] summary{color:#ffd98a}
details.faq[open] summary::after{content:"–"}
details.faq:last-of-type{margin-bottom:12px}
details.faq p{padding:0 4px 16px;margin:0;color:#9aa3bf;font-size:.9rem;line-height:1.7}

footer{font-size:.72rem;color:#5d6684;line-height:1.7;text-align:center}
footer a{color:#7c86a8;text-decoration:none}
footer a:hover{color:#ffd98a}
a{color:#9db0ff}
table{width:100%;border-collapse:collapse;font-size:.86rem}
th{background:rgba(255,255,255,.04);color:#98a2bd;font-weight:600;text-align:left;padding:9px 10px;
  font-size:.72rem;text-transform:uppercase;letter-spacing:.03em}
td{padding:8px 10px;border-top:1px solid rgba(255,255,255,.07);font-variant-numeric:tabular-nums}
.status-pill{display:inline-flex;align-items:center;gap:8px;padding:8px 16px;font-size:.8rem;
  color:#a8e6c1;background:rgba(52,211,153,.08);border:1px solid rgba(52,211,153,.25);border-radius:999px}
.status-pill .dot{width:8px;height:8px;border-radius:50%;background:#34d399;
  box-shadow:0 0 10px rgba(52,211,153,.8);animation:pulse 2s ease-in-out infinite}
.status-pill.grau{color:#9aa3bf;background:rgba(255,255,255,.04);border-color:rgba(255,255,255,.12)}
.status-pill.grau .dot{background:#7c86a8;box-shadow:none;animation:none}
@keyframes fadeUp{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:translateY(0)}}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.55;transform:scale(.85)}}
@media(max-width:560px){.reiter{padding:12px 8px 0}.reiter a{padding:9px 12px;font-size:.78rem}
  .innen{padding:22px 20px 26px}}
</style>
<?= $extra ?>
</head>
<body>
<div class="card">
<?php rb_reiter($aktiv); ?>
<div class="innen">
<?php
}

function rb_seite_ende(): void
{
    ?>
  <hr>
  <footer>
    Wir verwahren keine Coins. Du signierst eine Transaktion, die ausschließlich leere Konten schließt –
    die Kaution geht an dich, unsere Gebühr wird vorher angezeigt und in derselben Transaktion abgezogen.<br>
    <a href="https://sprys.de">sprys.de</a> · rentback.sprys.de ·
    <a href="https://sprys.de/impressum" target="_blank" rel="noopener">Impressum</a> ·
    <a href="/datenschutz.php">Datenschutz</a> ·
    <a href="https://github.com/Tradon/rentback" target="_blank" rel="noopener">Quelltext (GitHub)</a>
  </footer>
</div>
</div>
</body>
</html>
<?php
}
