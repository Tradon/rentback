# Changelog

Alle nennenswerten Änderungen an rentback.

## v1.6.0 – 23.12.2026

- **Token mit Guthaben („Fake-Coins")**: eigene Tabelle unter den leeren Konten – Name, Symbol
  (Helius DAS), Menge, Mint, Kaution. Bekannte Werte-Token (USDC, USDT, TRUMP, wSOL …) grün markiert.
- **Verbrennen & Schließen**: ausgewählte Token werden verbrannt und ihr Konto in derselben
  Transaktion geschlossen (max. 8 je Transaktion). Gebühr wie beim Einsammeln: **10 % der zurückgeholten
  Kaution**, in derselben Transaktion. Verbrannte Konten erscheinen in der Historie.
- Zusammenfassung nach dem Verbrennen: Liste der Token/Mengen und der zurückgeholte Betrag.
- Gebühren- und FAQ-Seite ergänzt: Gebühr beim Verbrennen; nicht verbrennbar sind Token mit
  „permanent delegate", eingefrorene Konten und NFTs aus Sammlungen.
- **NFT-Seite** (`nfts.php`): normale NFTs mit Kaution, Sammlungsschutz, Zählung von cNFTs.
- Startseite: Ergebnis → leere Konten → Schaltflächen → Guthaben-Konten → Überschuss.
- `robots.txt`: Datenschutzseite wieder für Suchmaschinen freigegeben.
- Link-Vorschaubild (`og-image.png`) und Open-Graph-Angaben.

## v1.5.0 – 21.12.2026

- Zahlungsseite akzeptiert jetzt auch **Wallet-Adressen** (nicht nur .sns-Namen) –
  damit ein allgemeiner Solana-Zahlungslink-Generator.
- Dunkle Wallet-Auswahl (Phantom/Solflare), „Mit Wallet zahlen" auf Mobilgeräten ohne
  Erweiterung ausgeblendet.

## v1.4.0 – 21.12.2026

- **„Mit Wallet zahlen"** auf der Zahlungsseite: Betrag wählen, Wallet verbindet sich und signiert die
  Überweisung direkt im Browser (Desktop-Erweiterung und Wallet-Browser).
- Betrag-Schnellwahl (0,01 / 0,05 / 0,1 / 0,5 SOL).
- „In Wallet öffnen" nur noch auf Mobilgeräten sichtbar; am Rechner Hinweis auf QR/Link.

## v1.3.0 – 21.12.2026

- **Solana Action (Blink)** für .sns-Zahlungen: `action.php` (GET = Metadaten, POST = Transaktion),
  `actions.json`, Anbindung an den lokalen Dienst (Port 8799).
- „In Wallet öffnen"-Knopf nur noch auf Mobilgeräten sichtbar (Desktop: QR/Link).
- Blink-Link auf der Zahlungsseite.

## v1.2.0 – 21.12.2026

- **Zahlungslink** (`/pay.php`): `.sns`-Namen auflösen, QR-Code und Solana-Pay-Link erzeugen –
  funktioniert auch in Wallets, die `.sns` beim Senden nicht auflösen.
- Neuer Reiter **Zahlung**.
- Auflösung über lokalen Dienst (`sns-resolve`, Port 8799) mit Helius-RPC; PHP-API-Aktion `resolve`.
- Sitemap um `/pay.php` erweitert.

## v1.1.0 – 15.12.2026

- **Überschuss abheben (Excess Rent)** für Token-2022-Konten (`WithdrawExcessLamports`, seit SIMD-0437).
  Klassische SPL-Konten: Überschuss nur über das Schließen.
- SEO: `robots.txt`, `sitemap.xml`, Canonical, JSON-LD (`WebApplication`, `BreadcrumbList`).
- GitHub: Discussions + Issues aktiviert; Namen im Code vereinheitlicht (Tradon).

## v1.0.0 – 06.12.2026

- Erste Fassung: leere Token-Konten (SPL + Token-2022) finden und schließen.
- Vorschau ohne Wallet-Verbindung, Verbindung per Phantom/Solflare/Android(MWA).
- Servicegebühr 10 % nur bei Erfolg, in derselben Transaktion.
- Statistik, öffentliche Historie, Sicherheits-, Gebühren- und FAQ-Seite, Datenschutz.
- Ratenbegrenzung: 10 Konten-Abfragen pro IP und Stunde.
