<?php
// ============================================================
// rentback.sprys.de – Leere Token-Konten schließen und SOL zurückholen
// Optik nach der KeyHelp-Startseite (goldenes S, zentriert, Animation)
// ============================================================
declare(strict_types=1);
?>
<?php require __DIR__ . '/layout.php';
rb_seite_start('rechner', 'SOL zurückholen – leere Token-Konten schließen',
  'Leere Token-Konten in deiner Solana-Wallet schließen und die hinterlegte Speichermiete zurückholen. Transparent, ohne Verwahrung deiner Coins.');
?>
  <span class="badge">Speichermiete</span>
  <div class="logo">S</div>
  <h1>Hol dir dein <span class="gold">SOL</span> zurück</h1>
  <p class="subtitle">
    Jede Token-Art in deiner Wallet braucht ein eigenes Konto – dafür hinterlegt Solana rund 0,00204 SOL.
    Ist das Konto leer, liegt das Geld fest. Hier siehst du, wie viel bei dir steckt.
  </p>

  <div class="status-pill grau" id="status-pill"><span class="dot"></span><span id="pill-text">Wallet nicht verbunden</span></div>

  <p style="margin-top:20px">
    <button class="btn" id="verbinden">Wallet verbinden</button>
    <button class="btn zweit" id="andere-wallet" style="margin-left:8px" hidden>andere Wallet</button>
  </p>
  <p class="klein" style="margin:10px 0 0;font-size:.78rem">
    Getestet mit Phantom und Solflare – Solflare zeigt SNS-Namen und Sammlungen derzeit vollständiger.
  </p>

  <div style="margin-top:18px">
    <p class="klein" style="margin-bottom:8px">Nur schauen, ohne Wallet zu verbinden – Adresse einfügen:</p>
    <p class="klein" style="margin-bottom:8px;font-size:.76rem;color:#7c86a8">Hinweis: Für die Vorschau sind 10 Abfragen pro Stunde möglich – das schützt das Kontingent unseres RPC-Anbieters. Zum Einsammeln ist keine weitere Abfrage nötig.</p>
    <input id="pruef-adresse" type="text" placeholder="Solana-Adresse (z. B. 7xKX…)"
           style="width:100%;max-width:420px;padding:12px 14px;border-radius:12px;
                  border:1px solid rgba(255,255,255,.18);background:rgba(255,255,255,.05);
                  color:#e8eaf2;font-size:.9rem;font-family:ui-monospace,Menlo,monospace">
    <button class="btn zweit" id="pruefen-fremd" style="margin-top:10px">Vorschau anzeigen</button>
    <span class="klein" id="vorschau-hinweis" style="margin-left:8px"></span>
  </div>

  <div id="ergebnis" hidden>
    <hr>
    <h2>Ergebnis</h2>
    <div class="zeile"><span class="k">geprüfte Token-Konten</span><span class="v" id="geprueft">–</span></div>
    <div class="zeile"><span class="k">leer und schließbar</span><span class="v" id="anzahl">–</span></div>
    <div class="zeile"><span class="k">rückholbar</span><span class="gross" id="summe">–</span></div>
    <div class="zeile"><span class="k">Servicegebühr (<span id="prozent">10</span> %)</span><span class="v" id="gebuehr">–</span></div>
    <div class="zeile"><span class="k">du erhältst etwa</span><span class="v" id="netto">–</span></div>

    <div class="liste" id="liste"></div>

    <p style="margin-top:18px">
      <button class="btn" id="einsammeln" disabled>SOL einsammeln</button>
      <button class="btn zweit" id="neu" style="margin-left:8px">aktualisieren</button>
    </p>

    <div id="burn-box" hidden style="margin-top:18px">
      <h2 style="text-align:left">Konten mit Guthaben (Fake-Coins)</h2>
      <p class="klein" style="text-align:left">Konten, auf denen noch Token liegen. Zum Schließen muss das Guthaben
         vorher <strong>verbrannt</strong> werden – das ist endgültig. Bitte nur anklicken, was wirklich Müll ist.</p>
      <div class="liste" style="max-height:200px">
        <table id="burn-tabelle">
          <thead><tr><th></th><th>Token</th><th style="text-align:right">Menge</th><th style="text-align:right">Kaution</th></tr></thead>
          <tbody></tbody>
        </table>
      </div>
      <p style="margin-top:12px">
        <button class="btn zweit" id="burn-auswahl" type="button" disabled>Ausgewählte verbrennen &amp; schließen</button>
      </p>
      <p class="klein" id="burn-hinweis" hidden>In der Vorschau sind die Häkchen gesperrt – zum Verbrennen bitte oben die Wallet verbinden.</p>
      <p class="klein" style="margin-top:8px;text-align:left">
        Namen und Symbole lassen sich kopieren – entscheidend ist die <strong>Mint-Adresse</strong>.
        Grün markiert sind bekannte Werte-Token (z. B. USDC, TRUMP): nicht verbrennen.
      </p>
    </div>

    <div id="ueberschuss-box" hidden style="margin-top:18px">
      <h2 style="text-align:left">Konten mit Überschuss (Token-2022)</h2>
      <p class="klein" style="text-align:left">Seit September 2026 ist die Mindestmiete gesunken. Ältere
         Token-2022-Konten halten mehr SOL, als nötig – der Überschuss lässt sich abheben, ohne das
         Konto zu schließen.</p>
      <div class="zeile"><span class="k">Konten mit Überschuss</span><span class="v" id="ueb-anzahl">–</span></div>
      <div class="zeile"><span class="k">Überschuss gesamt</span><span class="gross" id="ueb-summe">–</span></div>
      <p style="margin-top:12px">
        <button class="btn zweit" id="ueberschuss-abheben" disabled>Überschuss abheben</button>
      </p>
    </div>

    <div class="meldung" id="status"></div>
  </div>

  <div id="stats-box" hidden>
    <hr>
    <h2>Bisher zurückgeholt</h2>
    <div class="zeile"><span class="k">Wallets</span><span class="v" id="st-wallets">–</span></div>
    <div class="zeile"><span class="k">geschlossene Konten</span><span class="v" id="st-konten">–</span></div>
    <div class="zeile"><span class="k">für Nutzer freigeworden</span><span class="gross" id="st-sol">–</span></div>
  </div>

<script type="module">
import { PublicKey, Transaction, SystemProgram, TransactionInstruction } from 'https://esm.sh/@solana/web3.js@1.95.3';
import { createCloseAccountInstruction, createBurnInstruction } from 'https://esm.sh/@solana/spl-token@0.4.9';
import { transact } from 'https://esm.sh/@solana-mobile/mobile-wallet-adapter-protocol-web3js@2';

/* Wallet-Anbieter: Phantom, Solflare oder generisch (Tradon, 11.12.2026) */
const IST_ANDROID = /Android/i.test(navigator.userAgent);
let mwaAktiv = false;   // true, wenn über den Android-Adapter verbunden
const MWA_IDENTITAET = { name: 'rentback.sprys.de', uri: 'https://rentback.sprys.de' };

/** Über den Mobile Wallet Adapter verbinden (nur Android, ohne Extension) */
async function mwaVerbinden() {
  return await transact(async (wallet) => {
    const auth = await wallet.authorize({ cluster: 'mainnet-beta', identity: MWA_IDENTITAET });
    const konto = auth.accounts[0].address;                 // base64 der 32 Byte
    const bytes = Uint8Array.from(atob(konto), (c) => c.charCodeAt(0));
    return new PublicKey(bytes).toString();
  });
}

/** Transaktion über MWA signieren und senden */
async function mwaSignieren(tx) {
  const signiert = await transact(async (wallet) => {
    await wallet.authorize({ cluster: 'mainnet-beta', identity: MWA_IDENTITAET });
    const [fertig] = await wallet.signTransactions({ transactions: [tx] });
    return fertig;
  });
  return signiert;
}

function walletAnbieter() {
  if (window.phantom?.solana?.isPhantom) { return window.phantom.solana; }
  if (window.solflare?.isSolflare) { return window.solflare; }
  if (window.solana) { return window.solana; }
  return null;
}

const verbindenBtn = document.getElementById('verbinden');
const statusEl = document.getElementById('status');
const pill = document.getElementById('status-pill');
const pillText = document.getElementById('pill-text');
let wallet = null;
let daten = null;
let walletVorhanden = null;
let datenWallet = null;   // für welche Adresse liegen die Daten vor
let nftDatenKonten = null; // Konten mit Guthaben (für die Gebührenberechnung)

function zeige(text, klasse) {
  statusEl.textContent = text;
  statusEl.style.whiteSpace = 'pre-line';
  statusEl.className = 'meldung ' + (klasse || '');
}
function sol(lamports) { return (lamports / 1e9).toFixed(6).replace('.', ',') + ' SOL'; }

async function api(aktion, extra = {}) {
  const body = new URLSearchParams({ aktion, ...extra });
  const r = await fetch('api.php', { method: 'POST', body });
  return r.json();
}

async function rpcAufruf(methode, params) {
  const body = new URLSearchParams({ aktion: 'rpc', methode, params: JSON.stringify(params) });
  const r = await fetch('api.php', { method: 'POST', body });
  const d = await r.json();
  if (!d.ok) throw new Error(d.fehler || 'RPC-Fehler');
  if (d.antwort.error) throw new Error(d.antwort.error.message || 'RPC-Fehler');
  return d.antwort.result;
}

async function warteAufBestaetigung(sig) {
  for (let i = 0; i < 30; i++) {
    const r = await rpcAufruf('getSignatureStatuses', [[sig], { searchTransactionHistory: true }]);
    const st = r.value?.[0];
    if (st?.confirmationStatus === 'confirmed' || st?.confirmationStatus === 'finalized') { return true; }
    if (st?.err) { throw new Error('Transaktion fehlgeschlagen: ' + JSON.stringify(st.err)); }
    await new Promise((res) => setTimeout(res, 2000));
  }
  throw new Error('Bestätigung hat zu lange gedauert – bitte im Explorer prüfen.');
}

const andereBtn = document.getElementById('andere-wallet');

/* Wenn in Phantom die Wallet gewechselt wird, sofort neu prüfen */
(function () {
  const provider = walletAnbieter();
  if (!provider || typeof provider.on !== 'function') { return; }
  provider.on('accountChanged', async (publicKey) => {
    if (!publicKey) { return; }              // abgemeldet – nichts tun
    wallet = publicKey.toString();
    pillText.textContent = wallet.slice(0, 4) + '…' + wallet.slice(-4) + ' verbunden';
    pill.classList.remove('grau');
    verbindenBtn.disabled = true;
    andereBtn.hidden = false;
    await pruefen();
  });
})();

verbindenBtn.addEventListener('click', async () => {
  const provider = walletAnbieter();

  /* Android ohne Extension: Mobile Wallet Adapter (springt in Solflare/Phantom) */
  if (!provider && IST_ANDROID) {
    try {
      pillText.textContent = 'Wallet wird geöffnet …';
      wallet = await mwaVerbinden();
      mwaAktiv = true;
      pillText.textContent = wallet.slice(0, 4) + '…' + wallet.slice(-4) + ' verbunden';
      pill.classList.remove('grau');
      verbindenBtn.disabled = true;
      andereBtn.hidden = false;
      await pruefen();
    } catch (e) {
      pillText.textContent = 'Fehler: ' + (e && e.message ? e.message : String(e));
      pill.classList.remove('grau');
      pill.style.color = '#ff9c9c';
    }
    return;
  }

  if (!provider) {
    pillText.textContent = 'Keine Wallet gefunden – bitte Phantom oder Solflare installieren';
    pill.classList.remove('grau');
    pill.style.color = '#ff9c9c';
    return;
  }
  try {
    await provider.connect();
    wallet = provider.publicKey.toString();
    pillText.textContent = wallet.slice(0, 4) + '…' + wallet.slice(-4) + ' verbunden';
    pill.classList.remove('grau');
    verbindenBtn.disabled = true;
    andereBtn.hidden = false;
    await pruefen();
  } catch (e) {
    pillText.textContent = 'Verbindung abgebrochen';
  }
});

andereBtn?.addEventListener('click', async () => {
  /* Android: über den Mobile Wallet Adapter neu verbinden */
  if (mwaAktiv) {
    try {
      pillText.textContent = 'Wallet wird geöffnet …';
      wallet = await mwaVerbinden();
      pillText.textContent = wallet.slice(0, 4) + '…' + wallet.slice(-4) + ' verbunden';
      pill.classList.remove('grau');
      await pruefen(true);
    } catch (e) {
      pillText.textContent = 'Fehler: ' + (e && e.message ? e.message : String(e));
    }
    return;
  }

  const provider = walletAnbieter();
  try {
    await provider.disconnect();
  } catch (e) { /* egal */ }
  try {
    await provider.connect();
    wallet = provider.publicKey.toString();
    pillText.textContent = wallet.slice(0, 4) + '…' + wallet.slice(-4) + ' verbunden';
    pill.classList.remove('grau');
    await pruefen();
  } catch (e) {
    pillText.textContent = 'Verbindung abgebrochen';
  }
});

async function pruefen(erzwingen = false) {
  zeige('Konten werden geprüft …');
  document.getElementById('einsammeln').disabled = true;
  const a = await api('konten', { wallet });
  if (!a.ok) { zeige('❌ ' + a.fehler, 'fehler'); return; }
  daten = a;
  datenWallet = wallet;

  document.getElementById('ergebnis').hidden = false;
  document.getElementById('geprueft').textContent = a.geprueft;
  document.getElementById('anzahl').textContent = a.anzahl;
  document.getElementById('summe').textContent = sol(a.lamports);
  document.getElementById('prozent').textContent = a.gebuehr;

  const gebuehr = Math.floor(a.lamports * a.gebuehr / 100);
  document.getElementById('gebuehr').textContent = sol(gebuehr);
  document.getElementById('netto').textContent = sol(a.lamports - gebuehr);

  const t = document.getElementById('liste');
  if (!a.anzahl) {
    t.innerHTML = '<table><tr><td style="padding:14px">Keine leeren Konten gefunden – hier ist alles aufgeräumt. 🎉</td></tr></table>';
  } else {
    let html = '<table><thead><tr><th>Token</th><th>Standard</th><th style="text-align:right">Kaution</th></tr></thead><tbody>';
    for (const k of a.konten) {
      html += `<tr><td class="mono">${k.mint.slice(0,4)}…${k.mint.slice(-4)}</td>
        <td>${k.standard}</td><td style="text-align:right">${sol(k.lamports)}</td></tr>`;
    }
    t.innerHTML = html + '</tbody></table>';
  }
  zeige('');
  fuelleBurnBox(a, false);

  fuelleUeberschuss(a);

  document.getElementById('einsammeln').disabled = false;
  document.getElementById('einsammeln').title = '';
  zeige('');
}

function fuelleUeberschuss(a) {
  const uebBox = document.getElementById('ueberschuss-box');
  if (uebBox) {
    const liste = a.ueberschuss || [];
    if (liste.length) {
      uebBox.hidden = false;
      document.getElementById('ueb-anzahl').textContent = liste.length;
      document.getElementById('ueb-summe').textContent = sol(a.ueberschuss_summe || 0);
      document.getElementById('ueberschuss-abheben').disabled = false;
    } else {
      uebBox.hidden = true;
    }
  }
}


document.getElementById('neu').addEventListener('click', () => { if (wallet) pruefen(true); });

/* Guthaben verbrennen und Konto schließen */
document.getElementById('burn-auswahl')?.addEventListener('click', async () => {
  if (!wallet) return;
  const provider = walletAnbieter();
  const gew = Array.from(document.querySelectorAll('.burn-wahl:checked'));
  if (!gew.length) return;
  const kurzerPlan = gew.map((c) => `• ${c.dataset.titel || 'Token'} — ${c.dataset.menge || '?'}`).join('\n');
  if (!confirm(`${gew.length} Konto/Konten verbrennen? Das Guthaben wird endgültig vernichtet:\n\n${kurzerPlan}\n`)) return;

  const btn = document.getElementById('burn-auswahl');
  btn.disabled = true;
  try {
    if (!mwaAktiv) {
      if (!provider) { throw new Error('Keine Wallet verbunden'); }
      if (!provider.publicKey) { await provider.connect(); }
      const verbunden = provider.publicKey ? provider.publicKey.toString() : null;
      if (verbunden !== wallet) {
        throw new Error('Die verbundene Wallet passt nicht zur geprüften Adresse');
      }
    }

    let erledigt = 0;
    let kautionSumme = 0;
    let gebuehrSumme = 0;
    const verbranntListe = [];
    for (let i = 0; i < gew.length; i += 8) {
      const gruppe = gew.slice(i, i + 8);
      const tx = new Transaction();
      let kaution = 0;
      for (const c of gruppe) {
        const k = (nftDatenKonten || []).find((x) => x.pubkey === c.dataset.pubkey);
        if (k) { kaution += k.lamports; }
        tx.add(createBurnInstruction(
          new PublicKey(c.dataset.pubkey), new PublicKey(c.dataset.mint),
          new PublicKey(wallet), BigInt(c.dataset.roh), [],
          new PublicKey(c.dataset.programm)));
        tx.add(createCloseAccountInstruction(
          new PublicKey(c.dataset.pubkey), new PublicKey(wallet), new PublicKey(wallet),
          [], new PublicKey(c.dataset.programm)));
      }
      // 10 % Servicegebühr der zurückgeholten Kaution (wie beim Einsammeln)
      const geb = Math.floor(kaution * (daten.gebuehr || 10) / 100);
      kautionSumme += kaution;
      gebuehrSumme += geb;
      if (geb > 0 && daten.treasury) {
        tx.add(SystemProgram.transfer({
          fromPubkey: new PublicKey(wallet),
          toPubkey: new PublicKey(daten.treasury),
          lamports: geb,
        }));
      }
      const bh = await rpcAufruf('getLatestBlockhash', [{ commitment: 'finalized' }]);
      tx.feePayer = new PublicKey(wallet);
      tx.recentBlockhash = bh.value.blockhash;
      const signiert = mwaAktiv ? await mwaSignieren(tx) : await provider.signTransaction(tx);
      const roh = signiert.serialize();
      let binaer = '';
      for (let j = 0; j < roh.length; j++) { binaer += String.fromCharCode(roh[j]); }
      const sig = await rpcAufruf('sendTransaction', [btoa(binaer), { encoding: 'base64', skipPreflight: false, maxRetries: 5 }]);
      zeige('⏳ Transaktion gesendet (' + sig.slice(0, 10) + '…), warte auf Bestätigung …', '');
      await warteAufBestaetigung(sig);

      // In die öffentliche Historie aufnehmen (wie beim Einsammeln)
      try {
        await api('melden', {
          wallet,
          anzahl: String(gruppe.length),
          lamports: String(kaution),
          signatur: sig,
        });
      } catch (e) { /* Statistik ist optional */ }

      erledigt += gruppe.length;
      for (const c of gruppe) {
        const zeile = `• ${c.dataset.titel || 'Token'} — ${c.dataset.menge || '?'}`;
        verbranntListe.push(zeile);
      }
    }
    verbranntListe.sort();
    const netto = Math.max(0, kautionSumme - gebuehrSumme);
    const bericht = '✅ ' + erledigt + ' Konten verbrannt und geschlossen\n'
      + '💰 zurück: ' + sol(netto) + ' (nach ' + (daten.gebuehr || 10) + ' % Gebühr = ' + sol(gebuehrSumme) + ')\n'
      + verbranntListe.join('\n');
    await pruefen(true);
    zeige(bericht, 'ok');
  } catch (e) {
    console.error('burn', e);
    const z = (e && e.stack) ? e.stack.split('\n').slice(1, 3).join(' ⏎ ') : '';
    zeige('❌ ' + (e.message || e) + (z ? ' — ' + z.slice(0, 160) : ''), 'fehler');
    btn.disabled = false;
  }
});

/* Überschuss abheben – WithdrawExcessLamports (nur Token-2022, Anweisung 38) */
document.getElementById('ueberschuss-abheben')?.addEventListener('click', async () => {
  if (!daten || !wallet) return;
  const provider = walletAnbieter();
  const btn = document.getElementById('ueberschuss-abheben');
  btn.disabled = true;
  const liste = daten.ueberschuss || [];
  try {
    let erledigt = 0;
    for (let i = 0; i < liste.length; i += 15) {
      const gruppe = liste.slice(i, i + 15);
      const tx = new Transaction();
      for (const k of gruppe) {
        tx.add(new TransactionInstruction({
          programId: new PublicKey(k.programm),
          keys: [
            { pubkey: new PublicKey(k.pubkey), isSigner: false, isWritable: true },
            { pubkey: new PublicKey(wallet), isSigner: false, isWritable: true },
            { pubkey: new PublicKey(wallet), isSigner: true, isWritable: false },
          ],
          data: Buffer.from([38]),
        }));
      }
      const bh = await rpcAufruf('getLatestBlockhash', [{ commitment: 'finalized' }]);
      tx.feePayer = new PublicKey(wallet);
      tx.recentBlockhash = bh.value.blockhash;
      tx.lastValidBlockHeight = bh.value.lastValidBlockHeight;
      const signiert = mwaAktiv ? await mwaSignieren(tx) : await provider.signTransaction(tx);
      const roh = signiert.serialize();
      let binaer = '';
      for (let j = 0; j < roh.length; j++) { binaer += String.fromCharCode(roh[j]); }
      const sig = await rpcAufruf('sendTransaction', [btoa(binaer), { encoding: 'base64', skipPreflight: true, maxRetries: 5 }]);
      await warteAufBestaetigung(sig);
      erledigt += gruppe.length;
      zeige('✅ Überschuss von ' + erledigt + ' Konten abgehoben', 'ok');
    }
    zeige('🎉 Fertig – Überschuss abgehoben.', 'ok');
    await pruefen(true);
  } catch (e) {
    zeige('❌ ' + (e.message || e), 'fehler');
    btn.disabled = false;
  }
});

/* Vorschau ohne Verbindung: nur lesen */
document.getElementById('pruefen-fremd')?.addEventListener('click', async () => {
  const feld = document.getElementById('pruef-adresse');
  const hinweis = document.getElementById('vorschau-hinweis');
  const adresse = (feld.value || '').trim();
  if (!/^[1-9A-HJ-NP-Za-km-z]{32,44}$/.test(adresse)) {
    hinweis.textContent = 'Das sieht nicht nach einer Solana-Adresse aus.';
    return;
  }
  hinweis.textContent = 'wird geprüft …';
  const a = await api('konten', { wallet: adresse });
  if (!a.ok) { hinweis.textContent = a.fehler || 'Fehler'; return; }
  hinweis.textContent = '';

  walletVorhanden = wallet;
  wallet = null;               // kein Einsammeln möglich
  daten = a;
  datenWallet = adresse;       // Vorschau-Daten für später merken
  zeigeVorschau(a, adresse);
  wallet = walletVorhanden;
});

/* Füllt den Abschnitt "Konten mit Guthaben" – readonly=true in der Vorschau (ohne Verbindung) */
function fuelleBurnBox(a, readonly) {
  nftDatenKonten = a.gefuellt || [];
  const burnBox = document.getElementById('burn-box');
  if (!burnBox) { return; }
  const liste = a.gefuellt || [];
  const tbody = document.querySelector('#burn-tabelle tbody');
  tbody.innerHTML = '';
  if (!liste.length) { burnBox.hidden = true; return; }
  burnBox.hidden = false;
  for (const k of liste) {
    const tr = document.createElement('tr');
    const ticker = (k.symbol || '').trim();
    const name = (k.name || '').trim();
    const titel = name && ticker ? `${name} (${ticker})` : (name || ticker || (k.mint.slice(0,4) + '…' + k.mint.slice(-4)));
    tr.innerHTML = `<td><input type="checkbox" class="burn-wahl" data-pubkey="${k.pubkey}"
         data-mint="${k.mint}" data-roh="${k.roh}" data-programm="${k.programm}"
         data-titel="${titel.replace(/"/g, '&quot;').replace(/</g, '&lt;')}" data-menge="${String(k.menge).replace(/"/g, '')}" ${readonly ? 'disabled' : ''}></td>
      <td><strong style="${k.wertvoll ? 'color:#22c55e' : ''}">${titel.replace(/</g, '&lt;')}</strong>
        ${k.wertvoll ? '<span class="klein" style="color:#22c55e"> · Wert – nicht verbrennen</span>' : ''}
        <div class="klein mono">${k.mint.slice(0,4)}…${k.mint.slice(-4)} · ${k.standard}</div></td>
      <td style="text-align:right">${k.menge}${ticker ? ' ' + ticker.replace(/</g, '&lt;') : ''}</td>
      <td style="text-align:right">${sol(k.lamports)}</td>`;
    tbody.appendChild(tr);
  }
  document.querySelectorAll('.burn-wahl').forEach((c) => c.addEventListener('change', () => {
    document.getElementById('burn-auswahl').disabled =
      document.querySelectorAll('.burn-wahl:checked').length === 0;
  }));
  document.getElementById('burn-auswahl').disabled = true;
  const h = document.getElementById('burn-hinweis');
  if (h) { h.hidden = !readonly; }
}

function zeigeVorschau(a, adresse) {
  document.getElementById('ergebnis').hidden = false;
  document.getElementById('geprueft').textContent = a.geprueft;
  document.getElementById('anzahl').textContent = a.anzahl;
  document.getElementById('summe').textContent = sol(a.lamports);
  document.getElementById('prozent').textContent = a.gebuehr;
  const gebuehr = Math.floor(a.lamports * a.gebuehr / 100);
  document.getElementById('gebuehr').textContent = sol(gebuehr);
  document.getElementById('netto').textContent = sol(a.lamports - gebuehr);

  const t = document.getElementById('liste');
  if (!a.anzahl) {
    t.innerHTML = '<table><tr><td style="padding:14px">Keine leeren Konten gefunden – hier ist alles aufgeräumt. 🎉</td></tr></table>';
  } else {
    let html = '<table><thead><tr><th>Token</th><th>Standard</th><th style="text-align:right">Kaution</th></tr></thead><tbody>';
    for (const k of a.konten) {
      html += `<tr><td class="mono">${k.mint.slice(0,4)}…${k.mint.slice(-4)}</td>
        <td>${k.standard}</td><td style="text-align:right">${sol(k.lamports)}</td></tr>`;
    }
    t.innerHTML = html + '</tbody></table>';
  }
  document.getElementById('einsammeln').disabled = true;
  document.getElementById('einsammeln').title = 'Zum Einsammeln muss die Wallet verbunden sein';
  fuelleBurnBox(a, true);
  zeige('Vorschau für ' + adresse.slice(0, 4) + '…' + adresse.slice(-4) +
        ' – zum Einsammeln oben „Wallet verbinden" antippen.', '');
}

document.getElementById('einsammeln').addEventListener('click', async () => {
  if (!daten || !wallet) return;
  const provider = walletAnbieter();
  const btn = document.getElementById('einsammeln');
  btn.disabled = true;

  try {
    const MAX = 15;
    const gruppen = [];
    for (let i = 0; i < daten.konten.length; i += MAX) { gruppen.push(daten.konten.slice(i, i + MAX)); }

    let erledigt = 0, zurueck = 0;
    for (let g = 0; g < gruppen.length; g++) {
      const gruppe = gruppen[g];
      zeige(`Transaktion ${g + 1} von ${gruppen.length} – bitte in Phantom bestätigen …`);

      const tx = new Transaction();
      let summe = 0;
      for (const k of gruppe) {
        tx.add(createCloseAccountInstruction(
          new PublicKey(k.pubkey), new PublicKey(wallet), new PublicKey(wallet), [],
          new PublicKey(k.programm)
        ));
        summe += k.lamports;
      }
      const gebuehr = Math.floor(summe * daten.gebuehr / 100);
      if (gebuehr > 0) {
        tx.add(SystemProgram.transfer({
          fromPubkey: new PublicKey(wallet),
          toPubkey: new PublicKey(daten.treasury),
          lamports: gebuehr,
        }));
      }
      const bh = await rpcAufruf('getLatestBlockhash', [{ commitment: 'finalized' }]);
      tx.feePayer = new PublicKey(wallet);
      tx.recentBlockhash = bh.value.blockhash;
      tx.lastValidBlockHeight = bh.value.lastValidBlockHeight;

      const signiert = mwaAktiv ? await mwaSignieren(tx) : await provider.signTransaction(tx);
      const roh = signiert.serialize();
      let binaer = '';
      for (let i = 0; i < roh.length; i++) { binaer += String.fromCharCode(roh[i]); }

      let sig;
      try {
        sig = await rpcAufruf('sendTransaction', [btoa(binaer), {
          encoding: 'base64', skipPreflight: true, maxRetries: 5, preflightCommitment: 'confirmed'
        }]);
      } catch (err) {
        if (String(err).includes('Blockhash not found')) {
          sig = await rpcAufruf('sendTransaction', [btoa(binaer), {
            encoding: 'base64', skipPreflight: true, maxRetries: 5
          }]);
        } else { throw err; }
      }
      await warteAufBestaetigung(sig);

      try {
        await api('melden', { wallet, anzahl: String(gruppe.length), lamports: String(summe), signatur: sig });
      } catch (e) { /* Statistik optional */ }

      erledigt += gruppe.length;
      zurueck += summe;
      zeige(`✅ ${erledigt} Konten geschlossen – ${sol(zurueck)} zurückgeholt`, 'ok');
    }
    zeige(`🎉 Fertig: ${erledigt} Konten geschlossen, rund ${sol(zurueck)} zurückgeholt.`, 'ok');
    await pruefen();
  } catch (e) {
    zeige('❌ ' + (e.message || e), 'fehler');
    btn.disabled = false;
  }
});

/* Statistik */
(async () => {
  try {
    const st = await api('stats');
    if (st.ok && st.konten > 0) {
      document.getElementById('stats-box').hidden = false;
      document.getElementById('st-wallets').textContent = st.wallets;
      document.getElementById('st-konten').textContent = st.konten;
      document.getElementById('st-sol').textContent = (st.sol).toFixed(4).replace('.', ',') + ' SOL';
    }
  } catch (e) { /* still */ }
})();
/* Testaufruf: index.php?wallet=... startet die Vorschau automatisch */
(function () {
  const q = new URLSearchParams(location.search);
  if (!q.get('wallet')) { return; }
  document.getElementById('pruef-adresse').value = q.get('wallet');
  document.getElementById('pruefen-fremd').click();
})();
</script>
<?php rb_seite_ende(); ?>
