<?php
// ============================================================
// nfts.php – NFTs einer Wallet prüfen und (optional) verbrennen
// rentback.sprys.de – Tradon, 22.12.2026
// ============================================================
declare(strict_types=1);
require __DIR__ . '/layout.php';
rb_seite_start('nfts', 'NFTs aufräumen – lohnt sich das Verbrennen?',
  'Zeigt NFTs einer Wallet mit ihrer Kaution und rechnet aus, ob sich das Verbrennen lohnt.');
?>
  <h1 class="gold-titel">NFTs</h1>
  <p class="lead">Zeigt alle NFTs einer Wallet, ihre Kaution und was nach dem Verbrennen zurückkommt.
     Achtung: Verbrennen ist endgültig.</p>

  <div style="text-align:left">
    <label for="nft-wallet" class="klein" style="display:block;margin-bottom:6px">Wallet-Adresse</label>
    <input id="nft-wallet" type="text" placeholder="z. B. 2k45…3BaA"
           style="width:100%;max-width:420px;padding:12px 14px;border-radius:12px;
                  border:1px solid rgba(255,255,255,.18);background:rgba(255,255,255,.05);
                  color:#e8eaf2;font-size:.9rem;font-family:ui-monospace,Menlo,monospace">
    <p style="margin-top:14px">
      <button class="btn" id="nft-pruefen" type="button">NFTs prüfen</button>
      <button class="btn zweit" id="nft-verbinden" type="button" style="margin-left:8px">Wallet verbinden</button>
    </p>
  </div>

  <div id="nft-ergebnis" hidden>
    <hr>
    <div class="zeile"><span class="k">NFTs gefunden</span><span class="v" id="nft-anzahl">–</span></div>
    <div class="zeile"><span class="k">Kaution gesamt</span><span class="v" id="nft-summe">–</span></div>
    <p class="klein" id="cnft-hinweis" hidden style="margin-top:8px"></p>

    <div class="liste" style="max-height:320px">
      <table id="nft-tabelle">
        <thead><tr><th></th><th>NFT</th><th>Hinweis</th>
          <th style="text-align:right">Kaution</th></tr></thead>
        <tbody></tbody>
      </table>
    </div>

    <p class="klein" id="nft-rechnung" style="margin-top:12px"></p>
    <p style="margin-top:12px">
      <button class="btn" id="nft-brennen" type="button" disabled>Ausgewählte verbrennen</button>
    </p>
    <p class="klein" style="color:#ffb2b2">
      Verbrennen ist <strong>endgültig</strong>: Das NFT verschwindet aus deiner Wallet und kann nicht
      wiederhergestellt werden. Zurück kommt nur die Kaution des Token-Kontos (ca. 0,0015–0,0020 SOL);
      die Kaution für Mint und Metadaten bleibt dauerhaft gesperrt.
    </p>
  </div>
  <div class="meldung" id="nft-status"></div>

<script type="module">
import { transact } from 'https://esm.sh/@solana-mobile/mobile-wallet-adapter-protocol-web3js@2';
const IST_ANDROID = /Android/i.test(navigator.userAgent);
const MWA_IDENTITAET = { name: 'rentback.sprys.de', uri: 'https://rentback.sprys.de' };
let mwaAktiv = false;

async function mwaVerbinden() {
  return await transact(async (wallet) => {
    const auth = await wallet.authorize({ cluster: 'mainnet-beta', identity: MWA_IDENTITAET });
    const b = auth.accounts[0].address;
    const bytes = Uint8Array.from(atob(b), (c) => c.charCodeAt(0));
    const { PublicKey } = await import('https://esm.sh/@solana/web3.js@1.95.3');
    return new PublicKey(bytes).toString();
  });
}
async function mwaSignieren(tx) {
  return await transact(async (wallet) => {
    await wallet.authorize({ cluster: 'mainnet-beta', identity: MWA_IDENTITAET });
    const [fertig] = await wallet.signTransactions({ transactions: [tx] });
    return fertig;
  });
}
const statusEl = document.getElementById('nft-status');
let nftDaten = null;
let wallet = null;

function zeige(t, k) { statusEl.textContent = t; statusEl.className = 'meldung ' + (k || ''); }
function sol(l) { return (l / 1e9).toFixed(6).replace('.', ',') + ' SOL'; }

async function api(aktion, extra = {}) {
  const r = await fetch('api.php', { method: 'POST', body: new URLSearchParams({ aktion, ...extra }) });
  return r.json();
}
async function rpcAufruf(methode, params) {
  const r = await fetch('api.php', { method: 'POST', body: new URLSearchParams({ aktion: 'rpc', methode, params: JSON.stringify(params) }) });
  const d = await r.json();
  if (!d.ok) throw new Error(d.fehler || 'RPC-Fehler');
  if (d.antwort.error) throw new Error(d.antwort.error.message || 'RPC-Fehler');
  return d.antwort.result;
}
async function warteAufBestaetigung(sig) {
  for (let i = 0; i < 30; i++) {
    const r = await rpcAufruf('getSignatureStatuses', [[sig], { searchTransactionHistory: false }]);
    const st = r.value?.[0];
    if (st?.confirmationStatus === 'confirmed' || st?.confirmationStatus === 'finalized') { return true; }
    if (st?.err) { throw new Error('Transaktion fehlgeschlagen'); }
    await new Promise((res) => setTimeout(res, 2000));
  }
  throw new Error('Bestätigung dauert zu lange');
}

document.getElementById('nft-verbinden').addEventListener('click', async () => {
  const provider = window.phantom?.solana || window.solflare || window.solana;
  if (!provider && IST_ANDROID) {
    try {
      zeige('Wallet wird geöffnet …');
      const adresse = await mwaVerbinden();
      mwaAktiv = true;
      document.getElementById('nft-wallet').value = adresse;
      await pruefen();
    } catch (e) { zeige('Verbindung abgebrochen: ' + (e.message || e), 'fehler'); }
    return;
  }
  if (!provider) { zeige('Keine Wallet gefunden – bitte Adresse eingeben oder im Wallet-Browser öffnen.', 'fehler'); return; }
  try {
    await provider.connect();
    document.getElementById('nft-wallet').value = provider.publicKey.toString();
    await pruefen();
  } catch (e) { zeige('Verbindung abgebrochen', 'fehler'); }
});

document.getElementById('nft-pruefen').addEventListener('click', pruefen);

async function pruefen() {
  const w = document.getElementById('nft-wallet').value.trim();
  if (!/^[1-9A-HJ-NP-Za-km-z]{32,44}$/.test(w)) { zeige('Bitte eine gültige Wallet-Adresse eingeben.', 'fehler'); return; }
  wallet = w;
  zeige('NFTs werden geladen …');
  const d = await api('nfts', { wallet: w });
  if (!d.ok) { zeige('❌ ' + d.fehler, 'fehler'); return; }
  nftDaten = d;

  document.getElementById('nft-ergebnis').hidden = false;
  document.getElementById('nft-anzahl').textContent = d.anzahl;
  document.getElementById('nft-summe').textContent = sol(d.kaution_summe);

  const cn = document.getElementById('cnft-hinweis');
  if (d.cnfts > 0) {
    cn.hidden = false;
    cn.innerHTML = `<strong>${d.cnfts} komprimierte NFTs (cNFTs)</strong> zusätzlich gefunden. ` +
      'Sie haben kein Token-Konto in deiner Wallet – die Speichermiete zahlt der Ersteller des Baums, nicht du. ' +
      'Es gibt also keine Kaution zum Zurückholen, und sie lassen sich nicht über dieses Werkzeug verbrennen.';
  } else {
    cn.hidden = true;
  }

  const tbody = document.querySelector('#nft-tabelle tbody');
  tbody.innerHTML = '';
  for (const n of d.nfts) {
    const tr = document.createElement('tr');
    const hinweis = n.ist_sammlung ? 'Sammlungs-NFT – nicht verbrennen'
      : (n.in_collection ? 'in Sammlung' : 'ohne Sammlung');
    const erlaubt = !n.ist_sammlung;
    tr.innerHTML = `<td><input type="checkbox" class="nft-wahl" data-mint="${n.mint}" ${erlaubt ? '' : 'disabled'}></td>
      <td>${(n.name || '').replace(/</g, '&lt;')}<div class="klein">${n.mint.slice(0,4)}…${n.mint.slice(-4)}</div></td>
      <td class="klein">${hinweis}</td>
      <td style="text-align:right">${sol(n.lamports)}</td>`;
    tbody.appendChild(tr);
  }
  document.getElementById('nft-brennen').disabled = true;
  document.querySelectorAll('.nft-wahl').forEach((c) => c.addEventListener('change', rechnen));
  rechnen();
  zeige('');
}

function rechnen() {
  const gewaehlt = Array.from(document.querySelectorAll('.nft-wahl:checked')).map((c) => c.dataset.mint);
  if (!nftDaten) { return; }
  const summe = nftDaten.nfts.filter((n) => gewaehlt.includes(n.mint)).reduce((a, n) => a + n.lamports, 0);
  // Netzwerkgebühr: pro Transaktion 5000 Lamports; wir schicken bis zu 10 NFTs je Transaktion
  const tx = Math.ceil(gewaehlt.length / 10);
  const gebuehr = tx * 5000;
  document.getElementById('nft-rechnung').innerHTML = gewaehlt.length
    ? `Ausgewählt: <strong>${gewaehlt.length} NFT${gewaehlt.length === 1 ? '' : 's'}</strong><br>
       Kaution: <strong>${sol(summe)}</strong><br>
       Netzwerkgebühr ca.: <strong>${sol(gebuehr)}</strong> (${tx} Transaktion${tx === 1 ? '' : 'en'})<br>
       Bleibt übrig: <strong class="ok">${sol(Math.max(0, summe - gebuehr))}</strong>`
    : 'Keine NFTs ausgewählt – wähle, was verbrannt werden soll.';
  document.getElementById('nft-brennen').disabled = gewaehlt.length === 0;
}

document.getElementById('nft-brennen').addEventListener('click', async () => {
  const provider = window.phantom?.solana || window.solflare || window.solana;
  if (!provider && !mwaAktiv) { zeige('Zum Verbrennen muss die Wallet verbunden sein.', 'fehler'); return; }
  const gewaehlt = Array.from(document.querySelectorAll('.nft-wahl:checked')).map((c) => c.dataset.mint);
  if (!gewaehlt.length) { return; }
  if (!confirm(`Wirklich ${gewaehlt.length} NFT(s) endgültig verbrennen? Das lässt sich nicht rückgängig machen.`)) { return; }

  try {
    let user;
    if (mwaAktiv) {
      user = document.getElementById('nft-wallet').value.trim();
    } else {
      await provider.connect();
      user = provider.publicKey.toString();
    }
    if (user !== wallet) { zeige('Die verbundene Wallet passt nicht zur geprüften Adresse.', 'fehler'); return; }

    const { PublicKey, Transaction } = await import('https://esm.sh/@solana/web3.js@1.95.3');
    const { createBurnInstruction, createCloseAccountInstruction } = await import('https://esm.sh/@solana/spl-token@0.4.9');

    const liste = nftDaten.nfts.filter((n) => gewaehlt.includes(n.mint));
    for (let i = 0; i < liste.length; i += 10) {
      const gruppe = liste.slice(i, i + 10);
      const tx = new Transaction();
      for (const n of gruppe) {
        tx.add(createBurnInstruction(
          new PublicKey(n.ata), new PublicKey(n.mint), new PublicKey(user), 1,
          [new PublicKey(user)], new PublicKey(n.programm)
        ));
        tx.add(createCloseAccountInstruction(
          new PublicKey(n.ata), new PublicKey(user), new PublicKey(user), [], new PublicKey(n.programm)
        ));
      }
      tx.feePayer = new PublicKey(user);
      const bh = await rpcAufruf('getLatestBlockhash', [{ commitment: 'finalized' }]);
      tx.recentBlockhash = bh.value.blockhash;
      zeige('Bitte in der Wallet bestätigen …');
      const signiert = mwaAktiv ? await mwaSignieren(tx) : await provider.signTransaction(tx);
      const roh = signiert.serialize();
      let binaer = '';
      for (let j = 0; j < roh.length; j++) { binaer += String.fromCharCode(roh[j]); }
      const sig = await rpcAufruf('sendTransaction', [btoa(binaer), { encoding: 'base64', skipPreflight: true, maxRetries: 5 }]);
      await warteAufBestaetigung(sig);
    }
    zeige('✅ Verbrannt und Kaution zurückgeholt.', 'ok');
    await pruefen();
  } catch (e) {
    zeige('❌ ' + (e.message || e), 'fehler');
  }
});
/* Aufruf mit ?wallet=... lädt direkt */
(function () {
  const q = new URLSearchParams(location.search);
  if (!q.get('wallet')) { return; }
  document.getElementById('nft-wallet').value = q.get('wallet');
  document.getElementById('nft-pruefen').click();
})();
</script>
<?php rb_seite_ende(); ?>
