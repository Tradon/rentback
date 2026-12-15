<?php
// Sicherheit – rentback.sprys.de
declare(strict_types=1);
require __DIR__ . '/layout.php';
rb_seite_start('sicherheit', 'Sicherheit – was wir können und was nicht',
  'Wie rentback.sprys.de arbeitet: keine Verwahrung, keine Schlüssel, nur leere Konten schließen.');
?>
  <h1 class="gold-titel">Sicherheit</h1>
  <p class="lead">Kurz gesagt: Wir können nichts von deiner Wallet abbuchen. Jede Transaktion wird von dir
     geprüft und signiert – und sie enthält ausschließlich Anweisungen zum Schließen leerer Konten.</p>

  <h2>Die wichtigsten Punkte</h2>
  <div class="zeile"><span class="k">Private Schlüssel oder Seed-Phrase</span><span class="v">werden nie abgefragt</span></div>
  <div class="zeile"><span class="k">Verwahrung deiner Coins</span><span class="v">keine</span></div>
  <div class="zeile"><span class="k">Scan</span><span class="v">nur lesend</span></div>
  <div class="zeile"><span class="k">Gelder bewegen sich</span><span class="v">erst nach deiner Signatur</span></div>
  <div class="zeile"><span class="k">Gebühr</span><span class="v">nur bei Erfolg, vorher sichtbar</span></div>

  <h2>Zwei Arten, SOL zurückzuholen</h2>
  <p><strong>1. Leere Konten schließen</strong> – die Kaution (rund 0,00149 SOL je Konto) fließt
     vollständig an dich zurück.</p>
  <p><strong>2. Überschuss abheben („Excess Rent")</strong> – seit September 2026 ist die Mindestmiete
     gesunken. Ältere Token-2022-Konten halten deshalb mehr SOL, als sie brauchen; der Überschuss lässt
     sich abheben, <em>ohne</em> das Konto zu schließen. Bei klassischen SPL-Konten gibt es diese
     Anweisung nicht – dort kommt der Überschuss nur beim Schließen zurück.</p>

  <h2>Was die Transaktion enthält</h2>
  <ul>
    <li>Für jedes leere Konto eine Anweisung „Konto schließen" – die Kaution geht an <strong>dich</strong>.</li>
    <li>Eine Überweisung der Servicegebühr an unsere Adresse – als letzte Anweisung, in derselben Transaktion.</li>
    <li>Sonst nichts. Keine Vollmachten, keine Freigaben für spätere Abbuchungen.</li>
  </ul>

  <h2>Woran du dich vor dem Signieren festhalten kannst</h2>
  <p>Phantom zeigt dir vor der Bestätigung die genaue Veränderung deines Kontostands. Wenn dort etwas
     anderes steht als „du bekommst SOL", brich ab. Ein seriöses Werkzeug braucht keine Vollmacht über
     deine Coins.</p>


  <h2>Quelltext offen</h2>
  <p>Der vollständige Code dieser Seite ist öffentlich: <a href="https://github.com/Tradon/rentback"
     target="_blank" rel="noopener">github.com/Tradon/rentback</a>. Dort lässt sich prüfen, dass
     ausschließlich leere Konten geschlossen werden und die Gebühr als einfache Überweisung in derselben
     Transaktion steckt. Wer will, kann es selbst betreiben – die Lizenz erlaubt es (MIT).</p>
  <h2>Unsere Adressen (zum Abgleichen)</h2>
  <div class="zeile"><span class="k">Gebühren-Wallet</span><span class="v mono">2k45g7sX7PMWn4CTGuh52bDN3snq2iWUMRY6tgSs3BaA</span></div>
  <div class="zeile"><span class="k">Name in der Wallet-Welt</span><span class="v mono">rentback.sprys.sns</span></div>
  <div class="zeile"><span class="k">Diese Seite</span><span class="v">rentback.sprys.de</span></div>
  <p class="klein" style="margin-top:12px">Jede andere Adresse, die sich als „rentback" ausgibt, ist es nicht.
     Wir schreiben niemanden direkt an und fordern keine Signaturen per Nachricht.</p>
<?php rb_seite_ende(); ?>
