<?php
// FAQ – rentback.sprys.de
declare(strict_types=1);
require __DIR__ . '/layout.php';
rb_seite_start('faq', 'Häufige Fragen',
  'Antworten zu Speichermiete, Sicherheit, Gebühren und Ablauf.');
?>
  <h1 class="gold-titel">Häufige Fragen</h1>

  <details class="faq">
    <summary>Was ist Speichermiete („Rent")?</summary>
    <p>Wer auf Solana ein Token-Konto anlegt, muss dafür Speicherplatz auf der Blockchain bezahlen.
     Diese Kaution – rund 0,00204 SOL pro Konto – bekommt man zurück, wenn das Konto geschlossen wird.
     Bei leeren Konten liegt das Geld oft jahrelang fest.</p>
  </details>

  <details class="faq">
    <summary>Warum habe ich so viele leere Konten?</summary>
    <p>Jede Token-Art, die du je erhalten hast – gekauft, geschenkt, als Spam-NFT – hat ein eigenes Konto
     erzeugt. Verkaufst du die Token, bleibt das Konto leer zurück.</p>
  </details>

  <details class="faq">
    <summary>Kann das meinen Coins schaden?</summary>
    <p>Nein. Geschlossen werden ausschließlich Konten mit Guthaben null. Wir können keine Token
     übertragen und keine Coins von dir abbuchen.</p>
  </details>

  <details class="faq">
    <summary>Was passiert mit meinen Token?</summary>
    <p>Nichts. Nur leere Konten werden geschlossen. Konten mit Guthaben werden im Scan nicht einmal
     angeboten.</p>
  </details>

  <details class="faq">
    <summary>Warum 10 %?</summary>
    <p>Weil es einfach ist: ein Satz, nur bei Erfolg, ohne Staffelung. Vor dem Signieren siehst du
     den genauen Betrag.</p>
  </details>

  <details class="faq">
    <summary>Muss ich meine Seed-Phrase eingeben?</summary>
    <p>Nie. Du verbindest deine Wallet oder fügst eine Adresse für die Vorschau ein. Seed-Phrase oder
     privater Schlüssel werden an keiner Stelle abgefragt.</p>
  </details>

  <details class="faq">
    <summary>Was kostet der Scan?</summary>
    <p>Nichts. Er ist nur lesend und kann keine Transaktion auslösen. Für die Vorschau sind zehn
     Abfragen pro Stunde möglich – das schützt das Kontingent unseres RPC-Anbieters.</p>
  </details>

  <details class="faq">
    <summary>Kann ich jedes Token verbrennen?</summary>
    <p>Nein. Manche Token lassen sich nicht vernichten: Konten mit einer <strong>permanenten
     Bevollmächtigung</strong> („permanent delegate") oder eingefrorene Konten lehnt das Programm ab.
     In dem Fall bleibt das Konto bestehen und die Kaution bleibt gebunden. NFTs, die zu einer Sammlung
     gehören, sind bei uns grundsätzlich gesperrt.</p>
  </details>

  <details class="faq">
    <summary>Kostet das Verbrennen etwas?</summary>
    <p>Ja, wie beim Einsammeln: 10 % der zurückgeholten Kaution, als Überweisung in derselben
     Transaktion. Dazu kommt die Netzwerkgebühr der Blockchain (wenige Tausendstel SOL).</p>
  </details>

  <details class="faq">
    <summary>Was ist der Zahlungslink?</summary>
    <p>Mit dem <a href="/pay.php">Zahlungslink</a> wird aus einem .sns-Namen oder einer Wallet-Adresse
     ein fertiger Zahlungslink mit QR-Code. Das ist praktisch, wenn die Wallet den Namen beim Senden
     nicht auflöst – der Link enthält die aufgelöste Adresse und funktioniert deshalb überall.</p>
  </details>

  <details class="faq">
    <summary>Kann ich damit auch ohne .sns-Namen zahlen lassen?</summary>
    <p>Ja. Gib einfach eine Wallet-Adresse ein – daraus entsteht derselbe Link mit QR-Code.
     Der Dienst ist kostenlos und ohne Anmeldung nutzbar.</p>
  </details>

  <details class="faq">
    <summary>Wie lange dauert das Schließen?</summary>
    <p>Bei bis zu 15 Konten pro Transaktion: wenige Sekunden. Bei sehr vielen Konten bestätigst du
     mehrere Transaktionen nacheinander.</p>
  </details>

<script>
/* Nur ein Klappmenü gleichzeitig offen (Tradon, 11.12.2026) */
document.querySelectorAll('details.faq').forEach((d) => {
  d.addEventListener('toggle', () => {
    if (d.open) {
      document.querySelectorAll('details.faq').forEach((a) => { if (a !== d) { a.open = false; } });
    }
  });
});
</script>
<?php rb_seite_ende(); ?>
