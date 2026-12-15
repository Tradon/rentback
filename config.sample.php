<?php
// ============================================================
// config.php – Einstellungen (Vorlage)
// Diese Datei kopieren nach config.php und Werte anpassen.
// config.php NICHT ins Repository legen.
// ============================================================

// SQLite-Datenbank für Statistik und Nutzungszähler
define('RB_DB', __DIR__ . '/data/rentback.sqlite');

// Datei mit dem Helius-API-Key (nur der Key, eine Zeile)
define('RB_KEY_FILE', __DIR__ . '/data/helius.key');

// Wallet, die die Servicegebühr erhält
define('RB_TREASURY', '2k45g7sX7PMWn4CTGuh52bDN3snq2iWUMRY6tgSs3BaA');

// Servicegebühr in Prozent
define('RB_FEE', 10);

// Maximale Konten-Abfragen pro IP und Stunde
define('RB_LIMIT_PRO_STUNDE', 10);
