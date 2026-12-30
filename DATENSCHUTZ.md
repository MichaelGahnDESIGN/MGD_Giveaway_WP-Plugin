# Datenschutz: MGD Giveaway für WordPress

**Entwurf, bitte anwaltlich prüfen lassen.**

Stand: Code vom 13.12.2026 (eingebauter MGD-Baukasten 1.37.0).
Hier steht nur, was im Programmcode zu sehen ist. Was die Server der Gegenseite mit den Daten machen, ist nicht geprüft.

Kurze Hinweise stehen schon in der [README, Abschnitt "Datenschutz"](README.md#datenschutz). Diese Datei ergänzt sie.

## 1. Kurz gesagt

- Das Plugin sammelt Anmeldungen über Formulare (zum Beispiel für einen Download) und speichert sie in deiner Datenbank.
- Es setzt keine Cookies und lädt keine fremden Skripte.
- Es gibt **keine automatische Löschfrist**. Du musst selbst löschen.
- Verwaltung: Der eingebaute Baukasten verbindet sich mit `theme.michael-gahn.de`. Automatische Updates sind **ab Werk aus**, erst nach dem Einschalten meldet sich das Plugin dort an.

## 2. Welche Daten verarbeitet werden

Beim Absenden eines Formulars:

- alle Felder, die du im Formular angelegt hast, und die E-Mail-Adresse
- ein Prüfwert (Hash) der IP-Adresse, nicht die IP selbst
- die Browser-Kennung (User-Agent)
- Status (wartet / bestätigt), Zeitpunkte, Anzahl der Downloads
- die Adresse der Seite, auf der das Formular stand

Gegen Missbrauch zählt das Plugin Versuche je IP (10 Minuten) und je E-Mail (1 Stunde), nur als Prüfwert.
Erfolgsmeldung und Download-Link werden 15 Minuten zwischengespeichert.

**E-Mails:** Bestätigung (Double-Opt-in, wenn du es einschaltest), Download-Link und eine Benachrichtigung an dich mit allen Formulardaten. Versand über WordPress oder über den SMTP-Server, den du einträgst. Dieser Anbieter bekommt die Mails samt Inhalt.

**Links in E-Mails:** Der Bestätigungslink enthält die E-Mail-Adresse in lesbar umwandelbarer Form (signiert, aber nicht verschlüsselt). Sie kann dadurch in Server-Protokollen stehen. Er gilt 14 Tage, der Download-Link 30 Tage.

**Datenschutz-Fenster im Formular:** Trägst du dort eine Adresse ein, die keine Seite deiner Website ist, lädt der Browser des Besuchers sie schon beim Laden der Seite (in einem eingebetteten Rahmen).

**Import:** Du kannst eigene Adresslisten (CSV) einlesen. Du brauchst dafür eine Rechtsgrundlage.

## 3. Was gespeichert wird

| Ort | Inhalt | Beim Löschen des Plugins |
|---|---|---|
| Tabelle `..._mgd_giveaway_submissions` | Anmeldungen (siehe Abschnitt 2) | wird gelöscht |
| Tabelle `..._mgd_giveaway_logs` | Ereignisse, teils **mit E-Mail-Adresse** | wird gelöscht |
| Beitragstyp `mgd_giveaway_form` | Formulare und Einstellungen | wird gelöscht |
| Optionen `mgd_giveaway_settings`, `mgd_giveaway_version` | Absender, Empfänger, SMTP-Zugang falls eingetragen | wird gelöscht |
| Ordner `uploads/mgd-giveaway-protected` | Kopien der Download-Dateien | bleibt stehen |
| Zwischenspeicher | Zähler, Erfolgsmeldung | laufen von selbst ab |

**Auskunft und Löschung:** Im Verwaltungsbereich kannst du je Kontakt exportieren und löschen. Achtung: Das Löschen schreibt die E-Mail-Adresse noch einmal in das Protokoll. Das Protokoll kannst du getrennt leeren.
Eine Anbindung an die WordPress-Werkzeuge "Personenbezogene Daten exportieren/löschen" wurde nicht gefunden.

## 4. Eingebauter MGD-Baukasten (gilt für die Verwaltung)

### 4.1 Verbindungen

Bei jeder Verbindung sieht die Gegenseite technisch die IP-Adresse deines Webservers.

| Wann | Ziel | Was wird gesendet |
|---|---|---|
| Automatische Updates, nur wenn du sie einschaltest. Beim Einschalten, dann höchstens einmal am Tag im Verwaltungsbereich, außerdem bei der Update-Suche | `https://theme.michael-gahn.de/api/v1/updates/mgd-giveaway-wordpress.json` | zufällige Installations-ID, Plattform (`wordpress`), Domain der Website, Plugin-Version, nach der ersten Meldung ein Installations-Schlüssel, Kennung `MGDInstallClient` |
| Klick auf „Jetzt prüfen“ (geht auch mit ausgeschaltetem Schalter) oder Ausfall des Dienstes | `https://theme.michael-gahn.de/plugin-updates/mgd-giveaway-wordpress.json` | keine Angaben zur Website, nur die Kennung des Programms |
| Automatische Updates ausschalten oder Plugin löschen | `https://theme.michael-gahn.de/api/v1/installs` | Löschauftrag mit Produktname, Installations-ID und Schlüssel |
| Update installieren | `https://theme.michael-gahn.de/download/paket/…`, ersatzweise `github.com` (Release-Datei, ggf. Weiterleitung zum GitHub-Dateiserver) | theme.michael-gahn.de: nur eine neutrale Kennung. GitHub: Standard-Kennung von WordPress (enthält üblicherweise WordPress-Version und Adresse der Website) |
| Liste "Weitere Plugins" (MGD Tools, Zwischenspeicher 15 Minuten) | `https://theme.michael-gahn.de/api/v1/recommendations/wordpress.json` | keine Angaben zur Website, nur Kennung `MGDKit` mit Plattform |
| Bilder zur Liste | `https://theme.michael-gahn.de/uploads/catalog/` | Dein Server holt die Bilder und speichert Kopien. Der Browser lädt nur diese Kopien. Standard-Kennung von WordPress |
| Klick auf "Installieren" in der Liste | `https://theme.michael-gahn.de/api/v1/updates/<produkt>.json`, danach `github.com` | Standard-Kennung von WordPress |
| Konto-Status. Nur wenn schon ein Installations-Schlüssel da ist, beim Öffnen von MGD Tools bzw. der Update-Seite | `https://theme.michael-gahn.de/api/connect/status` | Produktname, Installations-ID, Schlüssel |
| Konto verbinden oder trennen (nur auf Klick) | `https://theme.michael-gahn.de/api/connect/...`, danach öffnet sich `theme.michael-gahn.de/app/verbinden` im Browser | Produktname, Installations-ID, Schlüssel, Einmal-Code. Zum Nachweis der Domain ruft die Gegenseite kurz deine Website auf |

Formulardaten werden dabei nicht gesendet.
Automatische Updates schaltest du unter MGD Tools ein und aus. Ab Werk sind sie aus, auch wenn früher „Automatische Updates“ an war.
Laut Kommentar im Code werden Einträge auf dem Server nach 12 Monaten ohne Meldung gelöscht (nicht geprüft).

### 4.2 Speicherung in deiner WordPress-Datenbank

| Ort | Inhalt | Beim Löschen des Plugins |
|---|---|---|
| `mgd_install_mgd_giveaway_wordpress` | Schalter, Installations-ID, Schlüssel, Zeit der letzten Meldung | wird gelöscht |
| `mgd_kit_upd_ok_...`, `mgd_kit_upd_fail_...`, `mgd_kit_ver_...`, `mgd_kit_cleanup_...`, `mgd_kit_rec_...` | Zeitpunkte, Versionsstand, Zwischenspeicher der Plugin-Liste | wird gelöscht |
| kurzlebige Zwischenspeicher (Transients) | Update-Daten, Hinweise, Konto-Status (10 Minuten), Prüfwort (5 Minuten) | laufen von selbst ab |
| `mgd_tools_accent`, `mgd_tools_colors`, `mgd_tools_license`, `mgd_tools_moved_seen` | gemeinsame Einstellungen aller MGD-Plugins | bleibt stehen |
| Benutzer-Felder `mgd_tools_colors_recent`, `mgd_tools_notice_hidden` | zuletzt benutzte Farben, Zeitpunkt "Hinweis ausgeblendet" | bleibt stehen |
| Ordner `uploads/mgd-kit-catalog` | Kopien der Katalog-Bilder | bleibt stehen (alte Bilder werden nach 14 Tagen aufgeräumt) |

## 5. Cookies und Browser-Speicher

- Website-Besucher: keine durch dieses Plugin.
- Nur im Verwaltungsbereich: `localStorage` mit dem Eintrag `mgd-mode` (helle oder dunkle Ansicht), als Ersatz auch `mgd-color` (Farbwahl).

## 6. Nicht geprüft

- Speicherdauer und Verwendung der Daten auf `theme.michael-gahn.de` und bei GitHub.
- Ob ein Vertrag zur Auftragsverarbeitung nötig ist (auch mit deinem Mail-Anbieter).

## 7. Textbaustein für deine Datenschutzerklärung

> **Anmeldeformular und Download**
> Verantwortlich: [Name und Anschrift]
> Wenn du unser Formular absendest, speichern wir deine Angaben (insbesondere die E-Mail-Adresse), den Zeitpunkt, deine Browser-Kennung, einen Prüfwert deiner IP-Adresse und die Seite, auf der du das Formular ausgefüllt hast, um dir den gewünschten Inhalt bereitzustellen und Missbrauch zu verhindern. Wir senden dir dazu E-Mails [ggf. mit Bestätigungslink]. E-Mail-Versand über: [Anbieter]. Wir speichern deine Daten [Speicherdauer festlegen]. Du kannst deine Einwilligung jederzeit widerrufen und die Löschung verlangen.
> Rechtsgrundlage: [bitte prüfen lassen, zum Beispiel Art. 6 Abs. 1 Buchst. a und f DSGVO].
