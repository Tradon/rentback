<?php
// ============================================================
// rentback.sprys.de – API
// Liest leere Token-Konten (SPL + Token-2022) über Helius
// Der RPC-Schlüssel bleibt auf dem Server.
// ============================================================
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require __DIR__ . '/config.php';       // Werte siehe config.sample.php

$KEY_DATEI = RB_KEY_FILE;
$TREASURY  = RB_TREASURY;
$GEBUEHR   = RB_FEE;
$LIMIT     = RB_LIMIT_PRO_STUNDE;

/** SQLite-Verbindung mit WAL und Wartezeit (verhindert "database is locked") */
function rb_db(): PDO {
    $db = new PDO('sqlite:' . RB_DB);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('PRAGMA journal_mode = WAL');
    $db->exec('PRAGMA busy_timeout = 4000');
    return $db;
}

function rpc(string $key, string $methode, array $params) {
    $url = 'https://mainnet.helius-rpc.com/?api-key=' . urlencode($key);
    $body = json_encode(['jsonrpc' => '2.0', 'id' => 1, 'method' => $methode, 'params' => $params]);
    $ctx = stream_context_create(['http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/json\r\n",
        'content' => $body,
        'timeout' => 25,
        'ignore_errors' => true,
    ]]);
    $roh = @file_get_contents($url, false, $ctx);
    if ($roh === false) { return null; }
    $d = json_decode($roh, true);
    return is_array($d) ? $d : null;
}

$aktion = (string)($_POST['aktion'] ?? $_GET['aktion'] ?? 'info');

/* ---------- Nutzungszähler (Tradon, 07.12.2026) ----------
   Zählt Abfragen je Tag und IP, damit wir das Helius-Kontingent im Blick behalten. */
try {
    $zdb = rb_db();
    $zdb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $zdb->exec('CREATE TABLE IF NOT EXISTS aufrufe (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        ts INTEGER NOT NULL,
        ip TEXT NOT NULL,
        aktion TEXT NOT NULL)');
    $zdb->exec('CREATE INDEX IF NOT EXISTS idx_aufrufe_ts ON aufrufe (ts)');
    $sp = array_map(fn($r) => $r['name'], $zdb->query('PRAGMA table_info(aufrufe)')->fetchAll(PDO::FETCH_ASSOC));
    if (!in_array('anzahl', $sp, true)) { $zdb->exec('ALTER TABLE aufrufe ADD COLUMN anzahl INTEGER'); }
    if (!in_array('lamports', $sp, true)) { $zdb->exec('ALTER TABLE aufrufe ADD COLUMN lamports INTEGER'); }
    if (in_array($aktion, ['rpc', 'melden'], true)) {
        $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '?');
        $zdb->prepare('INSERT INTO aufrufe (ts, ip, aktion) VALUES (?,?,?)')
            ->execute([time(), $ip, $aktion]);
        // gelegentlich aufräumen (älter als 30 Tage)
        if (random_int(1, 200) === 1) {
            $zdb->prepare('DELETE FROM aufrufe WHERE ts < ?')->execute([time() - 30 * 86400]);
        }
    }
} catch (Exception $e) { /* Zähler darf den Dienst nie stören */ }


if ($aktion === 'info') {
    echo json_encode(['ok' => true, 'treasury' => $TREASURY, 'gebuehr' => $GEBUEHR]);
    exit;
}

if ($aktion === 'konten') {
    /* Bremse: höchstens 10 Konten-Abfragen pro IP und Stunde (Tradon, 07.12.2026) */
    try {
        $bdb = rb_db();
        $bdb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '?');
        $seit = time() - 3600;
        $st = $bdb->prepare('SELECT COUNT(*) FROM aufrufe WHERE ip = ? AND aktion = ? AND ts >= ?');
        $st->execute([$ip, 'konten', $seit]);
        if ((int)$st->fetchColumn() >= $LIMIT) {
            http_response_code(429);
            echo json_encode(['ok' => false,
                'fehler' => 'Zu viele Abfragen in der letzten Stunde. Bitte später noch einmal versuchen.']);
            exit;
        }
    } catch (Exception $e) { /* Bremse darf nicht blockieren, wenn die Tabelle fehlt */ }

    $wallet = trim((string)($_POST['wallet'] ?? ''));
    if (!preg_match('/^[1-9A-HJ-NP-Za-km-z]{32,44}$/', $wallet)) {
        echo json_encode(['ok' => false, 'fehler' => 'Ungültige Wallet-Adresse.']);
        exit;
    }
    $key = trim((string)@file_get_contents($KEY_DATEI));
    if ($key === '') {
        echo json_encode(['ok' => false, 'fehler' => 'RPC-Schlüssel fehlt auf dem Server.']);
        exit;
    }

    $programme = [
        'TokenkegQfeZyiNwAJbNbGKPFXCWuBvf9Ss623VQ5DA' => 'SPL',
        'TokenzQdBNbLqP5VEhdkAS6EPFLC1PHnBqCXEpPxuEb' => 'Token-2022',
    ];

    $leer = [];
    $gefuellt = [];
    $gesamt = 0;
    $anzahl = 0;
    foreach ($programme as $pid => $label) {
        // Helius kennt "getParsedTokenAccountsByOwner" nicht (Method not found) –
        // deshalb der Standardaufruf mit jsonParsed (Jin, 06.12.2026)
        $r = rpc($key, 'getTokenAccountsByOwner', [$wallet, ['programId' => $pid], ['encoding' => 'jsonParsed']]);
        if (!$r || !isset($r['result']['value'])) { continue; }
        foreach ($r['result']['value'] as $konto) {
            $anzahl++;
            $info = $konto['account']['data']['parsed']['info'] ?? null;
            if (!$info) { continue; }
            $menge = (float)($info['tokenAmount']['uiAmount'] ?? 0);
            $zustand = (string)($info['state'] ?? 'initialized');
            $lamports = (int)($konto['account']['lamports'] ?? 0);
            if ($menge > 0 || $zustand === 'frozen') {
                if ($menge > 0 && $zustand !== 'frozen'
                    && (int)($info['tokenAmount']['decimals'] ?? 0) > 0) {   // NFTs (decimals 0) stehen auf der NFT-Seite
                    $gefuellt[] = [
                        'pubkey' => $konto['pubkey'],
                        'mint' => (string)$info['mint'],
                        'lamports' => $lamports,
                        'programm' => $pid,
                        'standard' => $label,
                        'menge' => $menge,
                        'roh' => (string)($info['tokenAmount']['amount'] ?? '0'),
                        'decimals' => (int)($info['tokenAmount']['decimals'] ?? 0),
                    ];
                }
                continue;
            }
            $leer[] = [
                'pubkey'    => $konto['pubkey'],
                'mint'      => (string)$info['mint'],
                'lamports'  => $lamports,
                'programm'  => $pid,
                'standard'  => $label,
            ];
            $gesamt += $lamports;
        }
    }

    // ---- Namen/Symbole der gefüllten Konten holen (DAS getAssetBatch) ----
    if (!empty($gefuellt)) {
        $ids = array_values(array_unique(array_column($gefuellt, 'mint')));
        $batches = [];
        foreach (array_chunk($ids, 100) as $teil) {
            $r2 = rpc($key, 'getAssetBatch', ['ids' => $teil]);
            foreach (($r2['result'] ?? []) as $it) {
                $md = $it['content']['metadata'] ?? [];
                $batches[(string)$it['id']] = [
                    'name' => (string)($md['name'] ?? ''),
                    'symbol' => (string)($md['symbol'] ?? ''),
                ];
            }
        }
        // Bekannte Werte-Token markieren (grün in der Oberfläche) – nicht verbrennen!
        $wertvoll_mints = [
            'EPjFWdd5AufqSSqeM2qN1xzybapC8G4wEGGkZwyTDt1v',   // USDC
            'Es9vMFrzaCERmJfrF4H2FYD4KCoNkY11McCe8BenwNYB',   // USDT
            'So11111111111111111111111111111111111111112',    // Wrapped SOL
            '6p6xgHyF7AeE6TZkSmFsko444wqoP15icUSqi2jfGiPN',   // TRUMP
            'J1toso1uCk3RLmjorhTtrVwY9HJ7X8V9yYac6Y7kGCPn',   // JitoSOL
            'mSoLzYCxHdYgdzU16g5QSh3i5K3z3KZK7ytfqcJm7So',    // mSOL
            'bSo13r4TkiE4KumL71LsHTPpL2euBYLFx6h9HP3piy1',    // bSOL
            'cbbtcf3aa214zXHbiAZQwf4122FBYbraNdFqgw4iMij',    // cbBTC
        ];
        foreach ($gefuellt as &$g) {
            $info = $batches[$g['mint']] ?? null;
            $g['name'] = $info['name'] ?? '';
            $g['symbol'] = $info['symbol'] ?? '';
            $g['wertvoll'] = in_array($g['mint'], $wertvoll_mints, true);
        }
        unset($g);
    }

    // ---- Überschuss (Excess Rent) bestimmen ----
    // Seit SIMD-0437 ist die Mindestmiete gesunken; alte Konten halten mehr, als nötig ist.
    // Abheben geht nur bei Token-2022 (WithdrawExcessLamports), klassische SPL nur beim Schließen.
    $ueberschuss = [];
    if ($leer) {
        $alle_konten = [];
        foreach ($leer as $k) { $alle_konten[] = $k; }
        // Zusätzlich Konten mit Guthaben prüfen (nur deren Überschuss ist interessant)
        foreach ($programme as $pid2 => $label2) {
            $r2 = rpc($key, 'getTokenAccountsByOwner', [$wallet, ['programId' => $pid2], ['encoding' => 'jsonParsed']]);
            if (!$r2 || !isset($r2['result']['value'])) { continue; }
            foreach ($r2['result']['value'] as $konto) {
                $info = $konto['account']['data']['parsed']['info'] ?? null;
                if (!$info) { continue; }
                $menge = (float)($info['tokenAmount']['uiAmount'] ?? 0);
                if ($menge <= 0) { continue; }               // leere Konten sind oben schon erfasst
                $alle_konten[] = [
                    'pubkey' => $konto['pubkey'], 'mint' => (string)$info['mint'],
                    'lamports' => (int)$konto['account']['lamports'],
                    'programm' => $pid2, 'standard' => $label2, 'menge' => $menge,
                ];
            }
        }

        // Kontogroessen holen (Stapel von 100)
        $groessen = [];
        foreach (array_chunk(array_column($alle_konten, 'pubkey'), 100) as $stapel) {
            $ant = rpc($key, 'getMultipleAccounts', [$stapel, ['encoding' => 'base64']]);
            if (!$ant || !isset($ant['result']['value'])) { continue; }
            foreach ($ant['result']['value'] as $i => $acc) {
                if ($acc && isset($acc['data'][0])) { $groessen[$stapel[$i]] = intdiv(strlen((string)$acc['data'][0]) * 3, 4); }
            }
        }

        // Mindestmiete je Groesse (mit kleinem Datei-Cache)
        $cache_datei = (dirname(RB_DB) . '/cache/rent_min.json');
        $miete = is_readable($cache_datei) ? (json_decode((string)@file_get_contents($cache_datei), true) ?: []) : [];
        foreach (array_unique(array_values($groessen)) as $g) {
            if (isset($miete[$g])) { continue; }
            $rm = rpc($key, 'getMinimumBalanceForRentExemption', [$g]);
            if ($rm && isset($rm['result'])) { $miete[$g] = (int)$rm['result']; }
        }
        @mkdir(dirname($cache_datei), 0775, true);
        @file_put_contents($cache_datei, json_encode($miete), LOCK_EX);

        foreach ($alle_konten as $k) {
            $g = $groessen[$k['pubkey']] ?? null;
            if ($g === null || !isset($miete[$g])) { continue; }
            $ueber = $k['lamports'] - $miete[$g];
            if ($ueber > 5000 && $k['standard'] === 'Token-2022') {
                $k['ueberschuss'] = $ueber;
                $k['menge'] = $k['menge'] ?? 0;
                $ueberschuss[] = $k;
            }
        }
        usort($ueberschuss, fn($a, $b) => $b['ueberschuss'] <=> $a['ueberschuss']);
    }

    usort($leer, fn($a, $b) => $b['lamports'] <=> $a['lamports']);

    try {
        $zdb2 = rb_db();
        $zdb2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $zdb2->prepare('INSERT INTO aufrufe (ts, ip, aktion, anzahl, lamports) VALUES (?,?,?,?,?)')
             ->execute([time(), (string)($_SERVER['REMOTE_ADDR'] ?? '?'), 'konten', count($leer), $gesamt]);
    } catch (Exception $e) { /* egal */ }

    echo json_encode([
        'ok'        => true,
        'konten'    => $leer,
        'anzahl'    => count($leer),
        'geprueft'  => $anzahl,
        'lamports'  => $gesamt,
        'sol'       => $gesamt / 1e9,
        'gefuellt' => $gefuellt,
        'ueberschuss' => $ueberschuss,
        'ueberschuss_summe' => array_sum(array_column($ueberschuss, 'ueberschuss')),
        'treasury'  => $TREASURY,
        'gebuehr'   => $GEBUEHR,
    ]);
    exit;
}


/* .sns-Namen auflösen (über Node-Helfer mit Helius-RPC, server-seitig) */
if ($aktion === 'resolve') {
    $name = strtolower(trim((string)($_POST['name'] ?? $_GET['name'] ?? '')));
    if (!preg_match('/^[a-z0-9][a-z0-9.-]*\.(sns|sol)$/', $name)) {
        echo json_encode(['ok' => false, 'fehler' => 'Ungültiger .sns-Name.']);
        exit;
    }
    // Auflösung über den lokalen Node-Dienst (shell_exec ist im PHP-FPM gesperrt)
    $ctx = stream_context_create(['http' => ['timeout' => 20]]);
    $aus = @file_get_contents('http://127.0.0.1:8799/resolve?name=' . rawurlencode($name), false, $ctx);
    $d = json_decode((string)$aus, true);
    if (!is_array($d)) {
        echo json_encode(['ok' => false, 'fehler' => 'Auflösung fehlgeschlagen.']);
        exit;
    }
    echo json_encode($d);
    exit;
}


/* NFTs einer Wallet auflisten (Helius DAS) – mit Token-Konto und Kaution */
if ($aktion === 'nfts') {
    $wallet = trim((string)($_POST['wallet'] ?? $_GET['wallet'] ?? ''));
    if (!preg_match('/^[1-9A-HJ-NP-Za-km-z]{32,44}$/', $wallet)) {
        echo json_encode(['ok' => false, 'fehler' => 'Ungültige Wallet-Adresse.']);
        exit;
    }
    $key = trim((string)@file_get_contents($KEY_DATEI));

    // Token-Konten der Wallet (für Kaution und ATA-Adresse je Mint)
    $konten = [];
    foreach (['TokenkegQfeZyiNwAJbNbGKPFXCWuBvf9Ss623VQ5DA' => 'SPL',
              'TokenzQdBNbLqP5VEhdkAS6EPFLC1PHnBqCXEpPxuEb' => 'Token-2022'] as $pid => $label) {
        $r = rpc($key, 'getTokenAccountsByOwner', [$wallet, ['programId' => $pid], ['encoding' => 'jsonParsed']]);
        foreach (($r['result']['value'] ?? []) as $k) {
            $info = $k['account']['data']['parsed']['info'] ?? null;
            if (!$info) { continue; }
            $konten[(string)$info['mint']] = [
                'ata' => (string)$k['pubkey'], 'lamports' => (int)$k['account']['lamports'],
                'programm' => $pid, 'standard' => $label,
                'menge' => (float)($info['tokenAmount']['uiAmount'] ?? 0),
                'decimals' => (int)($info['tokenAmount']['decimals'] ?? 0),
            ];
        }
    }

    $r = rpc($key, 'getAssetsByOwner', ['ownerAddress' => $wallet, 'page' => 1, 'limit' => 200]);
    if (!$r || !isset($r['result']['items'])) {
        echo json_encode(['ok' => false, 'fehler' => 'NFT-Liste nicht abrufbar.']);
        exit;
    }

    $nfts = [];
    $cnfts = 0;
    $cnft_liste = [];
    foreach ($r['result']['items'] as $it) {
        $iface = (string)($it['interface'] ?? '');
        if (!in_array($iface, ['V1_NFT', 'ProgrammableNFT'], true)) { continue; }
        if (!empty($it['compression']['compressed'])) {
            $cnfts++;
            if (count($cnft_liste) < 30) {
                $comp = $it['compression'];
                $pr = rpc($key, 'getAssetProof', ['id' => (string)$it['id']]);
                $p = $pr['result'] ?? null;
                if ($p && isset($p['proof']) && is_array($p['proof'])) {
                    $cnft_liste[] = [
                        'id' => (string)$it['id'],
                        'name' => (string)($it['content']['metadata']['name'] ?? ''),
                        'tree' => (string)($comp['tree'] ?? ''),
                        'leaf_id' => (int)($comp['leaf_id'] ?? 0),
                        'data_hash' => (string)($comp['data_hash'] ?? ''),
                        'creator_hash' => (string)($comp['creator_hash'] ?? ''),
                        'owner' => (string)($it['ownership']['owner'] ?? ''),
                        'root' => (string)($p['root'] ?? ''),
                        'node_index' => (int)($p['node_index'] ?? 0),
                        'proof' => $p['proof'],
                    ];
                }
            }
            continue;
        }
        $mint = (string)$it['id'];
        $k = $konten[$mint] ?? null;
        $meta = $it['content']['metadata'] ?? [];
        $coll = null; $verifiziert = false;
        foreach (($it['grouping'] ?? []) as $g) {
            if (($g['group_key'] ?? '') === 'collection') { $coll = (string)$g['group_value']; }
        }
        // Collection-Verifizierung über creators/royalty lässt sich hier nicht sicher sagen ->
        // verified nur, wenn grouping vorhanden ist und der Collection-Mint in unserem Besitz? nein:
        // wir setzen verified = true nur bei vorhandener grouping (Mitglied einer Collection).
        $verifiziert = $coll !== null;
        $bild = '';
        foreach (($it['content']['links'] ?? []) as $lk => $lv) { if ($lk === 'image') { $bild = (string)$lv; } }
        $nfts[] = [
            'mint' => $mint,
            'name' => (string)($meta['name'] ?? ''),
            'bild' => $bild,
            'collection' => $coll,
            'in_collection' => $verifiziert,
            'ist_sammlung' => in_array($mint, ['CirYMCugsed1dfZYHfr8xAXbeCiAqCDxh7dZnkE8F5LZ',
                                                'Bvo5LNZkbmRnNYLpuuSsnA6nR1pUyTSAswyLYCYmMKrg'], true),
            'ata' => $k['ata'] ?? null,
            'lamports' => $k['lamports'] ?? 0,
            'programm' => $k['programm'] ?? null,
            'standard' => $k['standard'] ?? null,
        ];
    }
    usort($nfts, fn($a, $b) => $b['lamports'] <=> $a['lamports']);

    echo json_encode([
        'ok' => true,
        'nfts' => $nfts,
        'anzahl' => count($nfts),
        'cnfts' => $cnfts,
        'cnft_liste' => $cnft_liste,
        'kaution_summe' => array_sum(array_column($nfts, 'lamports')),
    ]);
    exit;
}

/* RPC-Proxy: nur diese Methoden werden durchgelassen (Schlüssel bleibt auf dem Server) */
if ($aktion === 'rpc') {
    $methode = (string)($_POST['methode'] ?? '');
    $params  = json_decode((string)($_POST['params'] ?? '[]'), true);
    $erlaubt = ['getLatestBlockhash', 'sendTransaction', 'getSignatureStatuses', 'getFeeForMessage'];
    if (!in_array($methode, $erlaubt, true) || !is_array($params)) {
        echo json_encode(['ok' => false, 'fehler' => 'Nicht erlaubt.']);
        exit;
    }
    $key = trim((string)@file_get_contents($KEY_DATEI));
    $antwort = rpc($key, $methode, $params);
    if ($antwort === null) {
        echo json_encode(['ok' => false, 'fehler' => 'RPC nicht erreichbar.']);
        exit;
    }
    echo json_encode(['ok' => true, 'antwort' => $antwort]);
    exit;
}


/* ---------- Statistik ---------- */
$DB = RB_DB;
function statistik_db() {
    $db = new PDO('sqlite:' . $GLOBALS['DB']);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec("CREATE TABLE IF NOT EXISTS abschluesse (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        ts INTEGER NOT NULL,
        wallet TEXT NOT NULL,
        anzahl INTEGER NOT NULL,
        lamports INTEGER NOT NULL,
        signatur TEXT NOT NULL UNIQUE)");
    // Nachrüstung: Euro-Wert zum Zeitpunkt der Transaktion (Tradon, 07.12.2026)
    $spalten = array_map(fn($r) => $r['name'], $db->query('PRAGMA table_info(abschluesse)')->fetchAll(PDO::FETCH_ASSOC));
    if (!in_array('sol_kurs', $spalten, true)) {
        $db->exec('ALTER TABLE abschluesse ADD COLUMN sol_kurs REAL');
    }
    if (!in_array('euro', $spalten, true)) {
        $db->exec('ALTER TABLE abschluesse ADD COLUMN euro REAL');
    }
    return $db;
}

if ($aktion === 'melden') {
    $wallet = trim((string)($_POST['wallet'] ?? ''));
    $anzahl = (int)($_POST['anzahl'] ?? 0);
    $lamports = (int)($_POST['lamports'] ?? 0);
    $sig = trim((string)($_POST['signatur'] ?? ''));
    if (!preg_match('/^[1-9A-HJ-NP-Za-km-z]{32,44}$/', $wallet) || $anzahl <= 0 || $lamports <= 0
        || strlen($sig) < 60) {
        echo json_encode(['ok' => false, 'fehler' => 'Ungültige Meldung.']);
        exit;
    }
    // Prüfen: Transaktion existiert und unsere Gebühren-Wallet hat etwas bekommen
    $key = trim((string)@file_get_contents($KEY_DATEI));
    $tx = rpc($key, 'getTransaction', [$sig, ['encoding' => 'jsonParsed', 'maxSupportedTransactionVersion' => 0]]);
    if (!$tx || !isset($tx['result']['meta'])) {
        echo json_encode(['ok' => false, 'fehler' => 'Transaktion nicht gefunden.']);
        exit;
    }
    $r = $tx['result'];
    if (($r['meta']['err'] ?? null) !== null) {
        echo json_encode(['ok' => false, 'fehler' => 'Transaktion war fehlerhaft.']);
        exit;
    }
    $keys = array_map(fn($k) => is_array($k) ? $k['pubkey'] : $k, $r['transaction']['message']['accountKeys']);
    $i = array_search($TREASURY, $keys, true);
    $zufluss = 0;
    if ($i !== false) {
        $zufluss = (int)$r['meta']['postBalances'][$i] - (int)$r['meta']['preBalances'][$i];
    }
    if ($zufluss <= 0) {
        echo json_encode(['ok' => false, 'fehler' => 'Keine Gebühr in dieser Transaktion.']);
        exit;
    }
    // SOL-Kurs in Euro zum Zeitpunkt der Transaktion (für die Steuer)
    $kurs = null;
    $ctx = stream_context_create(['http' => ['timeout' => 8, 'header' => "User-Agent: rentback.sprys.de\r\nAccept: application/json\r\n"]]);
    $roh = @file_get_contents('https://api.coingecko.com/api/v3/simple/price?ids=solana&vs_currencies=eur', false, $ctx);
    if ($roh !== false) {
        $kd = json_decode($roh, true);
        if (isset($kd['solana']['eur'])) { $kurs = (float)$kd['solana']['eur']; }
    }
    $euro = $kurs !== null ? round(($lamports / 1e9) * $kurs * $GLOBALS['GEBUEHR'] / 100, 4) : null;

    try {
        $db = statistik_db();
        $st = $db->prepare('INSERT OR IGNORE INTO abschluesse (ts, wallet, anzahl, lamports, signatur, sol_kurs, euro) VALUES (?,?,?,?,?,?,?)');
        $st->execute([time(), $wallet, $anzahl, $lamports, $sig, $kurs, $euro]);
    } catch (Exception $e) {
        echo json_encode(['ok' => false, 'fehler' => 'Speichern fehlgeschlagen.']);
        exit;
    }
    echo json_encode(['ok' => true]);
    exit;
}

if ($aktion === 'stats') {
    try {
        $db = statistik_db();
        $r = $db->query('SELECT COUNT(DISTINCT wallet) AS wallets, COALESCE(SUM(anzahl),0) AS konten,
                                COALESCE(SUM(lamports),0) AS lamports FROM abschluesse')->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $r = ['wallets' => 0, 'konten' => 0, 'lamports' => 0];
    }
    echo json_encode(['ok' => true,
        'wallets' => (int)$r['wallets'],
        'konten'  => (int)$r['konten'],
        'sol'     => ((int)$r['lamports']) / 1e9]);
    exit;
}

echo json_encode(['ok' => false, 'fehler' => 'Unbekannte Aktion.']);
