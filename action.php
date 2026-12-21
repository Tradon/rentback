<?php
// ============================================================
// action.php – Solana Action (Blink) für .sns-Zahlungen
// Leitet an den lokalen Dienst (127.0.0.1:8799/action) weiter
// ============================================================
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, Content-Encoding, Accept-Encoding');
header('X-Action-Version: 2.1');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') { http_response_code(204); exit; }

$q = $_SERVER['QUERY_STRING'] ?? '';
$ziel = 'http://127.0.0.1:8799/action' . ($q !== '' ? '?' . $q : '');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $body = (string)file_get_contents('php://input');
    $ctx = stream_context_create(['http' => [
        'method' => 'POST', 'timeout' => 25,
        'header' => "Content-Type: application/json\r\n",
        'content' => $body,
    ]]);
    $aus = @file_get_contents($ziel, false, $ctx);
    if ($aus === false) { http_response_code(502); echo json_encode(['error' => 'Dienst nicht erreichbar']); exit; }
    echo $aus;
    exit;
}

$aus = @file_get_contents($ziel, false, stream_context_create(['http' => ['timeout' => 25]]));
if ($aus === false) { http_response_code(502); echo json_encode(['error' => 'Dienst nicht erreichbar']); exit; }
$aus = str_replace('"href":"/action?', '"href":"https://rentback.sprys.de/action.php?', $aus);
echo $aus;
