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
  <p class="lead">Gib einen .sns-Namen oder eine Wallet-Adresse ein – wir machen daraus einen Zahlungslink und bauen
     einen Link, der in jeder Wallet funktioniert (auch dort, wo der Name beim Senden noch nicht
     aufgelöst wird).</p>

  <div style="text-align:left">
    <div class="zeile" style="border:0;padding:0;display:block">
      <label for="sns-name" class="klein" style="display:block;margin-bottom:6px">.sns-Name oder Wallet-Adresse</label>
      <input id="sns-name" type="text" placeholder="rentback.sprys.sns oder 2k45…3BaA" value="rentback.sprys.sns"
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
    <div style="margin-top:10px">
      <span class="klein" style="display:block;margin-bottom:6px">Schnellwahl (SOL):</span>
      <button class="btn zweit" type="button" data-betrag="0.01" style="padding:8px 14px;margin-right:6px">0,01</button>
      <button class="btn zweit" type="button" data-betrag="0.05" style="padding:8px 14px;margin-right:6px">0,05</button>
      <button class="btn zweit" type="button" data-betrag="0.1" style="padding:8px 14px;margin-right:6px">0,1</button>
      <button class="btn zweit" type="button" data-betrag="0.5" style="padding:8px 14px">0,5</button>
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
      <select id="pay-wallet-wahl" class="dunkel-select" hidden></select>
      <button class="btn" id="pay-wallet" type="button">Mit Wallet zahlen</button>
      <a class="btn zweit" id="pay-open" href="#" style="text-decoration:none;display:inline-block;color:#fff">In Wallet öffnen</a>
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
  const eingabe = document.getElementById('sns-name').value.trim();
  const betrag = document.getElementById('sns-betrag').value.trim().replace(',', '.');
  const istName = /^[a-z0-9][a-z0-9.-]*\.(sns|sol)$/.test(eingabe.toLowerCase());
  const istAdresse = /^[1-9A-HJ-NP-Za-km-z]{32,44}$/.test(eingabe);
  if (!istName && !istAdresse) {
    zeige('Bitte einen .sns-Namen (z. B. rentback.sprys.sns) oder eine Wallet-Adresse eingeben.', 'fehler');
    return;
  }
  const name = istName ? eingabe.toLowerCase() : eingabe;
  btn.disabled = true;
  try {
    let adresse;
    if (istAdresse) {
      adresse = eingabe;
    } else {
      zeige('Name wird aufgelöst …');
      const antwort = await fetch('api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ aktion: 'resolve', name }),
      }).then((r) => r.json());
      if (!antwort.ok) { throw new Error(antwort.fehler || 'Name nicht gefunden'); }
      adresse = antwort.adresse;
    }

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

/* Betrag-Schnellwahl */
document.querySelectorAll('[data-betrag]').forEach((b) => {
  b.addEventListener('click', () => {
    document.getElementById('sns-betrag').value = b.dataset.betrag.replace('.', ',');
  });
});

/* RPC über die eigene API (Schlüssel bleibt auf dem Server) */
async function rpcAufruf(methode, params) {
  const body = new URLSearchParams({ aktion: 'rpc', methode, params: JSON.stringify(params) });
  const r = await fetch('api.php', { method: 'POST', body });
  const d = await r.json();
  if (!d.ok) throw new Error(d.fehler || 'RPC-Fehler');
  if (d.antwort.error) throw new Error(d.antwort.error.message || 'RPC-Fehler');
  return d.antwort.result;
}

/* Verfügbare Wallets erkennen und zur Wahl stellen */
function walletListe() {
  const liste = [];
  if (window.phantom?.solana) { liste.push(['Phantom', window.phantom.solana]); }
  if (window.solflare) { liste.push(['Solflare', window.solflare]); }
  if (window.solana && window.solana !== window.phantom?.solana) { liste.push(['Wallet', window.solana]); }
  return liste;
}
(function () {
  const wahl = document.getElementById('pay-wallet-wahl');
  const liste = walletListe();

  // Auf dem Handy (normaler Browser) gibt es keine Erweiterung – dort ist
  // "In Wallet öffnen" der richtige Weg. Den Wallet-Button deshalb ausblenden.
  const istMobil = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
  if (!liste.length && istMobil) {
    document.getElementById('pay-wallet').style.display = 'none';
    return;
  }
  if (liste.length < 2) { return; }
  liste.forEach(([name], i) => {
    const o = document.createElement('option');
    o.value = i; o.textContent = name;
    wahl.appendChild(o);
  });
  wahl.hidden = false;
})();

/* Mit verbundener Wallet zahlen (Desktop mit Erweiterung + Wallet-Browser) */
document.getElementById('pay-wallet').addEventListener('click', async () => {
  const liste = walletListe();
  const wahl = document.getElementById('pay-wallet-wahl');
  const provider = (liste.length && !wahl.hidden) ? liste[Number(wahl.value)][1] : (liste[0] ? liste[0][1] : null);
  if (!provider) {
    zeige('Keine Wallet gefunden – bitte Phantom oder Solflare installieren oder den Link auf dem Handy öffnen.', 'fehler');
    return;
  }
  const betrag = Number((document.getElementById('sns-betrag').value || '0').replace(',', '.'));
  if (!betrag || betrag <= 0) {
    zeige('Bitte zuerst einen Betrag in SOL eingeben.', 'fehler');
    return;
  }
  const adresseText = document.getElementById('pay-adresse').textContent.trim();
  if (!adresseText || adresseText === '–') {
    zeige('Bitte zuerst den Namen auflösen (Link erzeugen).', 'fehler');
    return;
  }
  try {
    zeige('Wallet wird geöffnet …');
    await provider.connect();
    const zahler = provider.publicKey.toString();

    const { PublicKey, Transaction, SystemProgram } = await import('https://esm.sh/@solana/web3.js@1.95.3');
    const tx = new Transaction().add(SystemProgram.transfer({
      fromPubkey: new PublicKey(zahler),
      toPubkey: new PublicKey(adresseText),
      lamports: Math.round(betrag * 1e9),
    }));
    const bh = await rpcAufruf('getLatestBlockhash', [{ commitment: 'finalized' }]);
    tx.feePayer = new PublicKey(zahler);
    tx.recentBlockhash = bh.value.blockhash;

    zeige('Bitte in der Wallet bestätigen …');
    const signiert = await provider.signTransaction(tx);
    const roh = signiert.serialize();
    let binaer = '';
    for (let i = 0; i < roh.length; i++) { binaer += String.fromCharCode(roh[i]); }
    const sig = await rpcAufruf('sendTransaction', [btoa(binaer), { encoding: 'base64', skipPreflight: true, maxRetries: 5 }]);
    zeige('✅ Zahlung gesendet: ' + sig.slice(0, 16) + '…', 'ok');
  } catch (e) {
    zeige('❌ ' + (e.message || e), 'fehler');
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
<style>
/* Dunkle Auswahl, damit das Aufklappmenü nicht weiß aufblitzt (Tradon, 21.12.2026) */
select.dunkel-select{color-scheme:dark;padding:12px 10px;border-radius:12px;
  background:rgba(255,255,255,.06);color:#e8eaf2;border:1px solid rgba(255,255,255,.18);margin-right:6px}
select.dunkel-select option{background:#1b2440;color:#e8eaf2}
select.dunkel-select:focus{outline:none;border-color:rgba(255,217,138,.45)}
</style>
<?php rb_seite_ende(); ?>
