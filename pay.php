<?php
// ============================================================
// pay.php – Zahlungslink für .sns-Namen (rentback.sprys.de)
// Löst einen .sns-Namen auf und baut einen Solana-Pay-Link
// Heinrich / Tradon, 21.12.2026
// ============================================================
declare(strict_types=1);
require __DIR__ . '/layout.php';
rb_seite_start('zahlung', 'Zahlungslink für .sns-Namen',
  'Zahlungslinks für .sns-Namen: Name auflösen, QR-Code und Link für Phantom, Solflare und andere Wallets erzeugen.');
?>
  <h1 class="gold-titel">Zahlungslink</h1>
  <p class="lead">Gib einen .sns-Namen ein – wir lösen ihn auf die richtige Wallet auf und bauen
     einen Link, der in jeder Wallet funktioniert (auch dort, wo der Name beim Senden noch nicht
     aufgelöst wird).</p>

  <div style="text-align:left">
    <div class="zeile" style="border:0;padding:0;display:block">
      <label for="sns-name" class="klein" style="display:block;margin-bottom:6px">.sns-Name</label>
      <input id="sns-name" type="text" placeholder="rentback.sprys.sns" value="rentback.sprys.sns"
             style="width:100%;max-width:420px;padding:12px 14px;border-radius:12px;
                    border:1px solid rgba(255,255,255,.18);background:rgba(255,255,255,.05);
                    color:#e8eaf2;font-size:.92rem;font-family:ui-monospace,Menlo,monospace">
    </div>
    <div class="zeile" style="border:0;padding:0;margin-top:12px;display:block">
      <label for="sns-betrag" class="klein" style="display:block;margin-bottom:6px">Betrag in SOL (optional)</label>
      <input id="sns-betrag" type="text" inputmode="decimal" placeholder="0,05"
             style="width:140px;padding:12px 14px;border-radius:12px;
                    border:1px solid rgba(255,255,255,.18);background:rgba(255,255,255,.05);
                    color:#e8eaf2;font-size:.92rem">
    </div>
    <p style="margin-top:16px">
      <button class="btn" id="sns-aufloesen">Link erzeugen</button>
    </p>
  </div>

  <div style="text-align:left;margin-top:26px">
    <h2 style="font-size:.95rem">Was ist ein .sns-Name?</h2>
    <p class="klein" style="line-height:1.65">
      Ein <strong>.sns-Name</strong> ist eine menschenlesbare Adresse im Solana-Netz – etwa
      <span class="mono">sprys.sns</span> oder <span class="mono">rentback.sprys.sns</span>.
      Statt einer langen Wallet-Adresse wie <span class="mono">2k45g7sX…3BaA</span> kann man den Namen
      in Wallets und Börsen angeben; er zeigt auf die dahinterliegende Wallet.
      Die Namen gehören zum Solana Name Service (SNS) und sind einmalig käuflich – keine Miete.
    </p>
    <p class="klein" style="line-height:1.65">
      Viele Wallets lösen Namen beim Senden inzwischen auf, manche (noch) nicht. Dieser Link umgeht das:
      hier wird der Name auf dem Server aufgelöst und die fertige Zahlung mit der richtigen Wallet
      übergeben – funktioniert deshalb in jeder Wallet.
    </p>
  </div>

  <div id="pay-ergebnis" hidden>
    <hr>
    <div style="text-align:left">
      <div class="zeile"><span class="k">Name</span><span class="v mono" id="pay-name">–</span></div>
      <div class="zeile"><span class="k">Wallet</span><span class="v mono" id="pay-adresse">–</span></div>
    </div>
    <div id="pay-qr" style="margin:18px auto;display:inline-block;background:#fff;padding:10px;border-radius:12px"></div>
    <p>
      <a class="btn" id="pay-open" href="#" style="text-decoration:none;display:inline-block;color:#fff">In Wallet öffnen</a>
      <button class="btn zweit" id="pay-copy" type="button" style="margin-left:8px">Link kopieren</button>
    </p>
    <p class="klein" id="pay-open-hinweis" hidden style="margin-top:8px">
      Der „In Wallet öffnen"-Knopf funktioniert nur auf dem Handy oder in der Wallet-App.
      Am Rechner: QR-Code scannen oder den Link kopieren.
    </p>
    <p class="klein" id="pay-link" style="word-break:break-all;margin-top:10px"></p>

  </div>
  <div class="meldung" id="sns-status"></div>

<script type="module">
import qrcode from 'https://esm.sh/qrcode-generator@2.0.4';
const statusEl = document.getElementById('sns-status');
const btn = document.getElementById('sns-aufloesen');

function zeige(t, k) { statusEl.textContent = t; statusEl.className = 'meldung ' + (k || ''); }

btn.addEventListener('click', async () => {
  const name = document.getElementById('sns-name').value.trim().toLowerCase();
  const betrag = document.getElementById('sns-betrag').value.trim().replace(',', '.');
  if (!/^[a-z0-9][a-z0-9.-]*\.(sns|sol)$/.test(name)) {
    zeige('Bitte einen Namen wie rentback.sprys.sns eingeben.', 'fehler');
    return;
  }
  btn.disabled = true;
  zeige('Name wird aufgelöst …');
  try {
    const antwort = await fetch('api.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({ aktion: 'resolve', name }),
    }).then((r) => r.json());
    if (!antwort.ok) { throw new Error(antwort.fehler || 'Name nicht gefunden'); }
    const adresse = antwort.adresse;

    let uri = 'solana:' + adresse;
    const params = [];
    if (betrag && !isNaN(Number(betrag)) && Number(betrag) > 0) { params.push('amount=' + Number(betrag)); }
    params.push('label=' + encodeURIComponent('rentback.sprys.de'));
    params.push('message=' + encodeURIComponent('Zahlung an ' + name));
    uri += '?' + params.join('&');

    document.getElementById('pay-name').textContent = name;
    document.getElementById('pay-adresse').textContent = adresse;
    document.getElementById('pay-open').href = uri;
    document.getElementById('pay-link').textContent = uri;


    const qr = qrcode(0, 'M');
    qr.addData(uri);
    qr.make();
    document.getElementById('pay-qr').innerHTML = qr.createSvgTag({ cellSize: 4, margin: 0 });

    document.getElementById('pay-ergebnis').hidden = false;

    // solana:-Links öffnen nur auf dem Handy bzw. in Wallet-Browsern.
    // Am Rechner: QR scannen oder Link kopieren – Button ausblenden.
    const istMobil = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
    const openBtn = document.getElementById('pay-open');
    const hinweis = document.getElementById('pay-open-hinweis');
    if (!istMobil) {
      openBtn.style.display = 'none';
      if (hinweis) { hinweis.hidden = false; }
    } else {
      openBtn.style.display = '';
      if (hinweis) { hinweis.hidden = true; }
    }
    zeige('');
  } catch (e) {
    zeige('❌ Name konnte nicht aufgelöst werden: ' + (e.message || e), 'fehler');
  } finally {
    btn.disabled = false;
  }
});

document.getElementById('pay-copy').addEventListener('click', async () => {
  try {
    await navigator.clipboard.writeText(document.getElementById('pay-link').textContent);
    zeige('Link kopiert.', 'ok');
  } catch (e) { zeige('Kopieren nicht möglich.', 'fehler'); }
});

/* Direkter Aufruf über Parameter: pay.php?name=rentback.sprys.sns&amount=0.05 */
(function () {
  const q = new URLSearchParams(location.search);
  if (!q.get('name')) { return; }
  document.getElementById('sns-name').value = q.get('name');
  if (q.get('amount')) { document.getElementById('sns-betrag').value = q.get('amount'); }
  document.getElementById('sns-aufloesen').click();
})();
</script>
<?php rb_seite_ende(); ?>
