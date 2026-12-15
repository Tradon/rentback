<?php
// ============================================================
// rentback.sprys.de/datenschutz – Datenschutzerklärung für den Dienst
// Heinrich, 07.12.2026
// ============================================================
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Datenschutz – rentback.sprys.de</title>
<meta name="robots" content="noindex,follow">
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
  background:radial-gradient(1200px 600px at 20% 10%,#1e2749 0%,#141a2e 45%,#0d1120 100%);
  color:#e8eaf2;min-height:100vh;padding:36px 20px}
.huelle{max-width:720px;margin:0 auto;background:linear-gradient(160deg,rgba(255,255,255,.07),rgba(255,255,255,.02));
  border:1px solid rgba(255,255,255,.12);border-radius:18px;padding:34px 30px;
  box-shadow:0 30px 60px rgba(0,0,0,.4)}
h1{font-size:1.4rem;margin-bottom:4px}
h2{font-size:1rem;margin:24px 0 8px;color:#ffd98a}
p,li{font-size:.92rem;line-height:1.7;color:#c2c9dd}
ul{margin:6px 0 0 20px}
a{color:#9db0ff}
.zurueck{display:inline-block;margin-bottom:18px;font-size:.85rem;color:#9aa3bf;text-decoration:none}
.stand{margin-top:26px;font-size:.78rem;color:#6f7896}
</style>
</head>
<body>
<div class="huelle">
  <a class="zurueck" href="/">← zurück zu rentback</a>
  <h1>Datenschutzerklärung</h1>
  <p>für den Dienst <strong>rentback.sprys.de</strong></p>

  <h2>1. Verantwortlicher</h2>
  <p>
    Heinrich Barth<br>
    Kontakt: <a href="https://sprys.de/impressum">Impressum auf sprys.de</a><br>
    E-Mail: <a href="mailto:impressum@sprys.de">impressum@sprys.de</a>
  </p>

  <h2>2. Was dieser Dienst tut</h2>
  <p>
    rentback.sprys.de zeigt dir leere Token-Konten deiner Solana-Wallet und hilft, diese zu schließen,
    damit die hinterlegte Speichermiete („Rent") an dich zurückfließt. Wir verwahren keine Coins und
    haben keinen Zugriff auf deine Wallet – jede Transaktion muss von dir selbst signiert werden.
  </p>

  <h2>3. Welche Daten verarbeitet werden</h2>
  <ul>
    <li><strong>Wallet-Adresse:</strong> wird an den Server geschickt, um die Token-Konten abzufragen.</li>
    <li><strong>Transaktionssignatur, Anzahl der Konten und Betrag:</strong> werden nach erfolgreichem
        Schließen gespeichert, um die Statistik auf der Startseite und die Abrechnung unserer
        Servicegebühr nachvollziehbar zu machen.</li>
    <li><strong>Server-Logfiles:</strong> IP-Adresse, Zeitpunkt, aufgerufene Datei, übertragene Datenmenge
        und Browserkennung – technisch notwendig für Betrieb und Sicherheit.</li>
    <li><strong>Zwischenspeicher im Browser:</strong> nur technische Einstellungen (z. B. gewählte
        Ansicht). Wir setzen keine Marketing- oder Analyse-Cookies ein.</li>
  </ul>

  <h2>4. Zwecke und Rechtsgrundlagen</h2>
  <p>
    Die Verarbeitung erfolgt zur Bereitstellung des Dienstes (Art. 6 Abs. 1 lit. b DSGVO), zur
    technischen Sicherheit und Fehleranalyse (Art. 6 Abs. 1 lit. f DSGVO – berechtigtes Interesse)
    sowie zur Erfüllung steuerlicher Aufbewahrungspflichten für die vereinnahmten Gebühren
    (Art. 6 Abs. 1 lit. c DSGVO).
  </p>

  <h2>5. Empfänger und Drittland</h2>
  <p>
    Die Abfragen der Blockchain laufen über den Dienstleister <strong>Helius</strong> (Helius Labs, USA)
    als RPC-Anbieter. Dabei wird die jeweilige Wallet-Adresse an diesen Anbieter übermittelt. Die
    Übermittlung in die USA stützt sich auf die Standardvertragsklauseln des Anbieters. Weitere
    Empfänger sind unser Hosting-Anbieter (Server in Deutschland) sowie – bei Zahlungen – die
    öffentliche Solana-Blockchain selbst, deren Daten weltweit einsehbar sind.
  </p>

  <h2>6. Speicherdauer</h2>
  <p>
    Die Einträge zu abgeschlossenen Transaktionen bewahren wir bis zum Ablauf der steuerlichen
    Aufbewahrungsfristen auf (in der Regel sechs bis zehn Jahre). Server-Logfiles werden nach
    spätestens 30 Tagen gelöscht oder anonymisiert.
  </p>

  <h2>7. Deine Rechte</h2>
  <p>
    Du hast das Recht auf Auskunft, Berichtigung, Löschung, Einschränkung der Verarbeitung,
    Datenübertragbarkeit und Widerspruch. Eine erteilte Einwilligung kannst du jederzeit widerrufen.
    Wende dich dazu an die oben genannte Kontaktadresse. Außerdem steht dir ein Beschwerderecht bei
    einer Datenschutz-Aufsichtsbehörde zu.
  </p>

  <h2>8. Keine automatisierte Entscheidungsfindung</h2>
  <p>
    Es findet keine automatisierte Entscheidungsfindung mit rechtlicher Wirkung statt. Die Anzeige
    leerer Konten ist eine technische Auswertung der öffentlichen Blockchain.
  </p>

  <h2>9. Hinweis zur Blockchain</h2>
  <p>
    Transaktionen auf der Solana-Blockchain sind öffentlich und dauerhaft einsehbar. Sie können
    nicht rückgängig gemacht oder gelöscht werden – das betrifft auch die Information, dass ein
    Konto geschlossen wurde.
  </p>

  <p class="stand">Stand: 07.12.2026</p>
</div>
</body>
</html>
