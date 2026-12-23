# rentback

**Leere Token-Konten auf Solana schließen und die hinterlegte Speichermiete zurückholen.**

Jedes Token-Konto auf Solana hinterlegt rund **0,00204 SOL** als Kaution (Rent). Wird das Konto leer,
bleibt das Geld liegen – oft jahrelang. Dieses Werkzeug findet solche Konten und schließt sie auf
Wunsch des Eigentümers. Die Kaution fließt zurück in die Wallet, eine Servicegebühr wird in
derselben Transaktion abgezogen.

Betrieben unter **https://rentback.sprys.de**

---

## Was dieses Werkzeug tut – und was nicht

| | |
|---|---|
| ✅ Liest Token-Konten (SPL und Token-2022) über RPC | ❌ Verwaltet keine Coins |
| ✅ Schließt **leere** Konten nach Signatur des Eigentümers | ❌ Kann keine Token übertragen |
| ✅ Verbrennt **ausgewählte** Token mit Guthaben (einzeln, nur nach Bestätigung) | ❌ Verbrennt nichts automatisch |
| ✅ Zeigt Betrag, Gebühr und Netto **vor** dem Signieren | ❌ Fragt niemals Seed-Phrase oder privaten Schlüssel ab |
| ✅ Protokolliert Abschlüsse nachvollziehbar (Transaktionssignatur) | ❌ Schließt keine Konten mit Guthaben |

Die Schließung erfolgt ausschließlich durch den Eigentümer: Das SPL-Token-Programm erlaubt das
Schließen nur der Autorität des Kontos. Es gibt keinen Weg, fremde Konten zu schließen.

---

## Aufbau

```
index.php        Startseite: Vorschau, Verbinden, Einsammeln
layout.php       gemeinsames Gerüst (Reiter, Karte, Fußzeile)
sicherheit.php   Sicherheitsseite
gebuehren.php    Gebühren und Beispielrechnung
faq.php          häufige Fragen (Klappmenüs)
historie.php     öffentliche Liste der Abschlüsse
nfts.php         NFTs mit Kaution, Sammlungsschutz, cNFT-Zählung
datenschutz.php  Datenschutzerklärung
api.php          Backend: RPC-Abfragen, Statistik, Ratenbegrenzung
config.sample.php  Vorlage für die Konfiguration
```

Der Browser baut die Transaktion mit `@solana/web3.js` und `@solana/spl-token`, signiert wird in der
Wallet (Phantom/Solflare als Extension oder über den Mobile Wallet Adapter auf Android).

---

## Einrichtung

1. **Dateien** ins Webverzeichnis kopieren.
2. `config.sample.php` → `config.php`, Werte anpassen:
   - `RB_DB` – Pfad zur SQLite-Datei (Verzeichnis muss beschreibbar sein)
   - `RB_KEY_FILE` – Datei mit einem **Helius-API-Key** (eine Zeile, Rechte 600)
   - `RB_TREASURY` – Wallet für die Servicegebühr
   - `RB_FEE` – Gebühr in Prozent
   - `RB_LIMIT_PRO_STUNDE` – Abfragegrenze je IP
3. Schreibrechte auf das Datenverzeichnis setzen.
4. Fertig – keine Build-Schritte, kein Node, keine Datenbankinstallation.

Ein kostenloser Helius-Tarif genügt für den Anfang (1 Mio. Credits/Monat).

---

## Sicherheit

- Der RPC-Schlüssel bleibt auf dem Server; der Browser ruft nur `api.php` auf.
- Die API erlaubt ausschließlich lesende Abfragen sowie das Senden bereits signierter Transaktionen
  (`sendTransaction`). Kein Zugriff auf Wallet-Daten.
- Ratenbegrenzung je IP verhindert, dass das RPC-Kontingent verbraucht wird.
- Die Historie zeigt gekürzte Wallet-Adressen, keine vollständigen.

---

## Lizenz

MIT – siehe [LICENSE](LICENSE). Der Code darf geprüft, kopiert und verändert werden. Genau das ist
bei Wallet-Werkzeugen der Sinn: nachvollziehbar statt Vertrauenssache.
