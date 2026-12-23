<?php
// Gebühren – rentback.sprys.de
declare(strict_types=1);
require __DIR__ . '/layout.php';
rb_seite_start('gebuehren', 'Gebühren – wie viel kostet das Aufräumen?',
  '10 % der zurückgeholten Speichermiete, nur bei Erfolg. Scannen ist kostenlos.');
?>
  <h1 class="gold-titel">Gebühren</h1>
  <p class="lead">Scannen ist kostenlos. Wir berechnen <strong>10 % der zurückgeholten Speichermiete</strong> –
     und zwar nur, wenn tatsächlich Konten geschlossen wurden.</p>

  <h2>Beispiel: 34 leere Konten</h2>
  <div class="zeile"><span class="k">je Konto hinterlegte Kaution</span><span class="v">0,00203928 SOL</span></div>
  <div class="zeile"><span class="k">gesamte Rückholung</span><span class="v">0,06933552 SOL</span></div>
  <div class="zeile"><span class="k">Servicegebühr (10 %)</span><span class="v">0,00693355 SOL</span></div>
  <div class="zeile"><span class="k">du erhältst</span><span class="gross">0,06240197 SOL</span></div>

  <h2>Wie die Gebühr abgerechnet wird</h2>
  <ul>
    <li>Sie wird <strong>in derselben Transaktion</strong> abgezogen, die auch die Konten schließt.</li>
    <li>Vor dem Signieren siehst du den Betrag – in Phantom und auf unserer Seite.</li>
    <li>Bricht die Transaktion ab, fällt keine Gebühr an.</li>
    <li>Die Netzwerkgebühr der Blockchain (wenige Tausendstel SOL) zahlst du zusätzlich als Signierender.</li>
  </ul>

  <h2>Was kostet das Verbrennen von Token?</h2>
  <p>Auch dort fallen 10 % der zurückgeholten Kaution an – dieselbe Regel, dieselbe Transaktion.
     Nicht verbrennbar sind Token mit „permanent delegate", eingefrorene Konten und NFTs aus Sammlungen.</p>

  <h2>Was kostet das Abheben von Überschuss?</h2>
  <p>Derzeit nichts – die 10 % gelten nur für das Schließen leerer Konten. Das Abheben von Überschuss
     (nur Token-2022) ist kostenlos; es fallen lediglich die Netzwerkgebühren der Blockchain an.</p>

  <h2>Warum überhaupt eine Gebühr?</h2>
  <p>Der Dienst braucht einen RPC-Anbieter, einen Server und Pflege. Die Gebühr ist bewusst einfach:
     ein Satz, zehn Prozent, nur bei Erfolg – ohne Staffelungen und ohne Kleingedrucktes.</p>
<?php rb_seite_ende(); ?>
