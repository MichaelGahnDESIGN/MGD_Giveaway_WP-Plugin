<!-- MGD-HEADER -->
<p align="center"><a href="https://Michael-Gahn.de"><img src="assets/mgd-logo.png" alt="Michael Gahn DESIGN" width="48"></a></p>

<p align="center"><img src="assets/banner.svg" alt="MGD Giveaway" width="100%"></p>

<p align="center">
  <img alt="Lizenz" src="https://img.shields.io/github/license/MichaelGahnDESIGN/MGD_Giveaway_WP-Plugin?label=Lizenz">
  <img alt="Sprache" src="https://img.shields.io/badge/Sprache-PHP-2f6fed">
  <a href="https://Michael-Gahn.de"><img alt="by Michael Gahn DESIGN" src="https://img.shields.io/badge/by-Michael%20Gahn%20DESIGN-cd1616"></a>
</p>
<!-- /MGD-HEADER -->

# MGD Giveaway

Copyright (c) 2026 Michael Gahn DESIGN - https://Michael-Gahn.de

[![License: GPL-2.0-or-later](https://img.shields.io/badge/License-GPL--2.0--or--later-blue.svg)](LICENSE)
[![WordPress: ab 6.0](https://img.shields.io/badge/WordPress-ab%206.0-21759B.svg)](#)
[![PHP: ab 7.4](https://img.shields.io/badge/PHP-ab%207.4-777BB4.svg)](#)

Ein WordPress-Plugin von Michael Gahn DESIGN zum Erstellen von Formularen, die nach Anmeldung einen Download-Link für Gratis-eBooks oder PDFs bereitstellen.

## Das Problem

Wer ein Gratis-eBook oder PDF gegen Anmeldung anbieten möchte, braucht dafür sonst mehrere Bausteine: ein Formular-Plugin, einen Schutz gegen das direkte Verlinken der Datei und meist einen externen Dienst für die Mail-Liste. MGD Giveaway bündelt Formular-Builder, maskierten Download und lokale Mail-Liste in einem Plugin. Formular- und Kontaktdaten bleiben auf dem eigenen WordPress-Server. Schriften, Icons und Skripte werden lokal ausgeliefert.

## Gemeinsame MGD-Plugin-Kollektion ab 0.0.38

Unter **MGD Giveaway → Weitere Plugins** erscheint dieselbe gemeinsame Empfehlungsseite wie in den anderen MGD-Plugins. Sie ist vollständig in diesem Paket enthalten und funktioniert auch ohne ein weiteres MGD-Plugin: sieben Karten mit eigenen Icons und Hintergrundbildern, Suche, Kategorien und Details. Mehrere aktive MGD-Plugins teilen die Seite; es wird kein fremder PHP- oder JavaScript-Code nachgeladen.

Die öffentliche Liste kommt aus `theme.michael-gahn.de`; GitHub liefert geprüfte Release-Metadaten. Bei Ausfall bleibt ein lokaler Ersatzstand nutzbar. Abfragen finden im Verwaltungsbereich statt und übertragen keine Formularinhalte oder Kontakte. Dienstanbieter erhalten die Server-IP und technische HTTP-Anfragedaten. Installationen und Updates erfordern einen bewussten Klick und passende WordPress-Rechte; installierte Empfehlungen werden nicht automatisch aktiviert. [Einzelheiten und Rückfall](docs/PLUGIN-KOLLEKTION.md).

## Installation

> [!NOTE]
> **👤 FÜR ENTWICKLER**
>
> 1. Für die Erstinstallation `mgd-giveaway.zip` aus dem [aktuellen GitHub-Release](https://github.com/MichaelGahnDESIGN/MGD_Giveaway_WP-Plugin/releases) in WordPress hochladen (oder den Ordner `mgd-giveaway` direkt nach `wp-content/plugins/` kopieren). Ältere ZIPs unter `dist/` sind nur historische Pakete.
> 2. Plugin im WordPress-Backend aktivieren.
> 3. Unter `MGD Giveaway` ein neues Formular anlegen.
> 4. Eine Datei aus der WordPress-Mediathek als Download hinterlegen.
> 5. Den angezeigten Shortcode in eine Seite oder einen Beitrag einfügen.

Anforderungen laut Plugin-Header (`mgd-giveaway/mgd-giveaway.php`) und `readme.txt`:

| Anforderung | Wert |
| --- | --- |
| WordPress | ab Version 6.0 (getestet bis 6.5) |
| PHP | ab Version 7.4 |
| Lizenz | GPL-2.0-or-later |

## Wo finde ich was? (ab 2.1.1)

Giveaway hat kein eigenes Hauptmenü mehr. Alles steht unter **MGD Tools › Giveaway**. Oben auf der Seite sind Reiter: Dashboard, Neues Formular, Mail-Liste, Logs, E-Mail und Credits. Updates und „Weitere Plugins“ findest du direkt unter **MGD Tools**.

Neu in 2.5.5: Ist der Lizenzserver nicht erreichbar, bleibt Pro jetzt 7 Tage an. Danach läuft das Plugin mit den Free-Funktionen weiter. Klarere Hinweise im Lizenzmenü.

Neu in 2.5.4: MGD Tools hat ein neues Design (Menü mit Gruppen, übersichtliche Lizenz-Seite). "Pro buchen" siehst du nur noch ohne Pro, sonst gibt es "Konto verwalten".

Neu in 2.5.3: Unter Dashboard > Aktualisierungen gibt es jetzt den Kasten **MGD Tools**. Dort suchst du mit einem Klick nach neuen MGD-Versionen.

Neu in 2.5.2: Oben auf der Giveaway-Seite kannst du zwischen **Automatisch, Hell und Dunkel** wählen. Die Farben sind jetzt Schwarz, Weiß und Rot. Die Anmeldung im Formular funktioniert wieder zuverlässig.

Spam-Schutz: Höchstens 30 Anmeldungen je Internet-Adresse in 10 Minuten und 3 je E-Mail-Adresse pro Stunde. Trage im Formular unter **E-Mail** deinen eigenen Markennamen und deine Fußzeile (Impressum) ein.

Neu in 2.1.3: Unter **MGD Tools** kannst du jedes MGD-Plugin mit einem Klick **aktivieren oder deaktivieren**. Bei jedem Plugin steht, ob eine **Lizenz** aktiv ist (z. B. „Gratis“ oder „Pro“).

## Erste Schritte

Ab Version `0.0.35` zeigt WordPress neue, reguläre GitHub-Releases unter **Plugins → Aktualisierungen** an. Die Installation erfolgt durch WordPress nach Freigabe durch eine berechtigte Person; das Plugin überschreibt sich nicht selbst. Für bereits installierte Versionen bis `0.0.34` ist **einmalig** ein Update per ZIP nötig, weil deren Code noch keine GitHub-Updatequelle kennt. Vorher Website und Datenbank sichern. Der Release-Kanal ist öffentlich; eine private Installation oder geheime GitHub-Zugangsdaten werden nicht unterstützt.

Das Formular wird über einen Shortcode mit der jeweiligen Formular-ID eingebunden:

```text
[mgd_giveaway id="123"]
```

Nach erfolgreicher Anmeldung zeigt das Plugin den Download-Button direkt anstelle des Formulars an — es gibt keine separate Erfolgsseite.

> [!WARNING]
> **⚠️ FALLSTRICK** — Seiten-Caching kann das Absenden des Formulars beeinflussen. Laut `readme.txt`-Changelog (Version 2.3.0 und 0.0.26) wurde das Absenden bereits „cache-toleranter" gemacht, inklusive JavaScript-Fallback und sichtbarer Fehlermeldung. Trotzdem gehört „Absenden auf gecachten Frontend-Seiten" laut `Dokumentation/Deployment.md` weiterhin zu den Punkten, die vor einem produktiven Release manuell geprüft werden sollen.

## Die wichtigsten Funktionen

| Funktion | Beschreibung |
| --- | --- |
| Formular-Builder | Tabs, Element-Palette, Canvas, Drag & Drop und Feld-Inspector; Feldtypen: Text, E-Mail, Zahl, Datum, Checkbox, Textarea, Datenschutz |
| Maskierte Downloads | Download-Link als Plugin-Link statt direktem Mediathek-Pfad, geschützte Kopie im Upload-Verzeichnis |
| DSGVO-Werkzeuge | Einzelner Kontakt-Export und -Löschung, Datenschutz-Element mit Popup, optionales Double-Opt-In |
| Mail-Liste | Suche, CSV-Import (bis 2 MB / 5000 Zeilen), CSV-Export mit Schutz vor Formel-Injection |
| Log-Reiter | Suche, Level-Filter, CSV-Export, Speicheranzeige, Leeren-Button |
| E-Mail-Versand | Über WordPress/PHP-Mail oder SMTP, eigenes E-Mail-Design pro Formular, E-Mail-Vorschau im Backend |

> [!NOTE]
> **👤 FÜR ENTWICKLER** — Für den SMTP-Versand empfiehlt der Sicherheitsbericht (`Dokumentation/security_best_practices_report.md`) dedizierte SMTP-Zugangsdaten mit minimalen Rechten statt Hauptkonto-Passwörtern. Das SMTP-Passwort wird in den WordPress-Optionen (Datenbank) gespeichert.

## Datenschutz

- Das Plugin selbst setzt keine Tracker und lädt keine fremden Skripte im Frontend.
- Formulardaten und E-Mail-Adressen bleiben in deiner eigenen WordPress-Datenbank.
- Die Update-Prüfung und „Installation melden“ laufen über theme.michael-gahn.de. Was dabei gesendet wird und wie du es abschaltest, steht unter MGD Tools.
- Details zu maskierten Downloads und DSGVO-Werkzeugen: Wiki-Seite „Datenschutz-und-Sicherheit“.

## Grenzen

- Bereits bekannte, direkte Upload-URLs aus der WordPress-Mediathek werden durch die maskierte, geschützte Kopie **nicht rückwirkend ungültig**. Wer eine solche URL schon kennt, kann die Datei weiterhin direkt aufrufen; dafür muss die originale Mediathek-Datei zusätzlich entfernt oder serverseitig blockiert werden.
- Der letzte dokumentierte Sicherheitsreview (`Dokumentation/security_best_practices_report.md`, Prüfdatum 2026-04-29, geprüfte Version 2.3.0) konnte keinen vollständigen WordPress-Runtime-Test durchführen, da keine WordPress-Testinstallation, kein WP-CLI, kein Docker und kein lokaler MySQL-Server verfügbar waren.
- Formularanmeldungen liegen lokal in der WordPress-Datenbank; für die Absicherung ist der Betreiber der Website selbst verantwortlich (Backups, Zugriffsschutz, Serverhärtung).

> [!WARNING]
> **⚠️ FALLSTRICK** — Das Plugin speichert Formularanmeldungen lokal in der WordPress-Datenbank. E-Mail-Adressen und Formulardaten können personenbezogene Daten sein. Vor produktiver Nutzung müssen Datenschutzerklärung, Einwilligungstexte, Speicherfristen und E-Mail-Prozesse für Deutschland/EU rechtlich geprüft werden.

## Wiki

| Seite | Inhalt |
|---|---|
| [Home](https://github.com/MichaelGahnDESIGN/MGD_Giveaway_WP-Plugin/wiki) | Überblick, Funktionen, Anforderungen |
| [Schnellstart](https://github.com/MichaelGahnDESIGN/MGD_Giveaway_WP-Plugin/wiki/Schnellstart) | Plugin installieren und erstes Formular anlegen |
| [Formular-Builder](https://github.com/MichaelGahnDESIGN/MGD_Giveaway_WP-Plugin/wiki/Formular-Builder) | Feldtypen, Tabs und Spam-Schutz |
| [Mail-Liste-und-Log](https://github.com/MichaelGahnDESIGN/MGD_Giveaway_WP-Plugin/wiki/Mail-Liste-und-Log) | Anmeldungen, CSV-Import/Export, Log-Reiter |
| [Datenschutz-und-Sicherheit](https://github.com/MichaelGahnDESIGN/MGD_Giveaway_WP-Plugin/wiki/Datenschutz-und-Sicherheit) | DSGVO, maskierte Downloads, geprüfte Restrisiken, Lizenzen |
| [Fehlerbehebung](https://github.com/MichaelGahnDESIGN/MGD_Giveaway_WP-Plugin/wiki/Fehlerbehebung) | Bekannte Einschränkungen und was vor einem Live-Release zu prüfen ist |

## Kosten und Lizenzen

Die erste Version nutzt nur kostenlose, kommerziell nutzbare Komponenten:

- WordPress, GPL-2.0-or-later
- PHP, PHP License
- PHPMailer, LGPL-2.1-only, über WordPress
- Dashicons, GPL-2.0-or-later, über WordPress

## Version

Aktuelle Quellversion: `0.0.35` (ein GitHub-Release ist erst nach erfolgreicher Veröffentlichung verfügbar)

---

## Plugin-Icon – Version 2.3.0

Eigenes lokales Icon in der WordPress-Pluginliste. Die Grafik ist im Release-Paket enthalten; keine externen Bilddienste und keine neuen gespeicherten Daten. Vorhandene Funktionen und Einstellungen bleiben unverändert.

## 0.0.37 – Plugin-Verwaltung

Separate Update-Prüfung, Plugin-Links und ergänzte lokale Details. [Anleitung](docs/WORDPRESS-VERWALTUNG.md).

<!-- MGD-RELATED:START -->
## Skill-Empfehlungen

## Verwandte MGD Projekte

<details><summary>Alle MGD-Skills und Werkzeuge anzeigen</summary>

| Projekt | Befehl | Wofür |
|---|---|---|
| [MGD_Todo_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Todo_SKILL) | `/todo` | Aufgabenliste in einer HTML-Datei, dazu /board, /wissen, /fragenkatalog, /prozesse |
| [MGD_DEV_SKILL](https://github.com/MichaelGahnDESIGN/MGD_DEV_SKILL) | `/dev` | Release, Sync, Backup, Cleanup, Tests und Wissensdokumentation |
| [MGD_Autopilot_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Autopilot_SKILL) | `/autopilot` | Projektziele sicher unbeaufsichtigt abarbeiten |
| [MGD_Backup_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Backup_SKILL) | `/backup` | Backups lokal, NAS und Cloud mit Prüfsummen |
| [MGD_AI-Thread](https://github.com/MichaelGahnDESIGN/MGD_AI-Thread) | `/thread` | Ehrliche Übergabe, bevor das Kontextfenster voll ist |
| [MGD_ProjectClean_SKILL](https://github.com/MichaelGahnDESIGN/MGD_ProjectClean_SKILL) | `/projectclean` | Abschluss und Aufräumen: Version, Tests, Commit, Doku, Backup |
| [MGD_Living-Documentation](https://github.com/MichaelGahnDESIGN/MGD_Living-Documentation) | `/doku` | Lebendige Dokumentation: keine Entscheidung geht verloren |
| [MGD_BugReport_SKILL](https://github.com/MichaelGahnDESIGN/MGD_BugReport_SKILL) | `/bugreport` | Handbuch für Bug-Reports, Feedback und QA in Apps |
| [MGD_AI-PlayTest_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-PlayTest_SKILL) | `/playtest` | Test aus Nutzerperspektive für KI-gebaute Funktionen |
| [MGD_AI-Testaccount_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-Testaccount_SKILL) | `/testaccount` | Testkonten per Plus-Adresse mit klaren Sicherheitsregeln |
| [MGD_Software-Updater_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Software-Updater_SKILL) | `/software-updater` | Update-Systeme planen und umsetzen |
| [MGD_Divi5-Dev_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Divi5-Dev_SKILL) | `/divi` | WordPress und Divi 5: Animationen, Plugins, Child-Themes |
| [MGD_JTL-OPC_SKILL](https://github.com/MichaelGahnDESIGN/MGD_JTL-OPC_SKILL) | `/jtl-opc` | JTL-Shop-5-Seiten im OnPage Composer automatisch befüllen |
| [MGD-SEO](https://github.com/MichaelGahnDESIGN/MGD-SEO) | `/seo` | SEO-Skill mit lokalem Prüfkern |
| [MGD-Motion-Graphics-Video-Skill](https://github.com/MichaelGahnDESIGN/MGD-Motion-Graphics-Video-Skill) | `/mgd-video` | Reels, YouTube, Werbefilme und Animationen |
| [MGD-Foundry-VTT_Skill](https://github.com/MichaelGahnDESIGN/MGD-Foundry-VTT_Skill) | `/vttl-notizbuch` | Foundry VTT und D&D-Notizbücher |
| [MGD_AI-Basic-Projektordner_TOOL](https://github.com/MichaelGahnDESIGN/MGD_AI-Basic-Projektordner_TOOL) | `Vorlage` | Projektordner für ChatGPT Codex, Cowork und Claude Code |
| [MGD_Docker_Projektbuilder](https://github.com/MichaelGahnDESIGN/MGD_Docker_Projektbuilder) | `Generator` | Docker-Plattform-Gerüste aus sechs Fragen |
| [MGD_Claude-Codex_MCP](https://github.com/MichaelGahnDESIGN/MGD_Claude-Codex_MCP) | `MCP` | Lokales MCP für Aufgaben, Chat und Übergaben zwischen KI-Agenten |

</details>

Mit `/skill-update` (im Todo-Skill) holst du alle lokal installierten MGD-Skills auf den neuesten Stand.
<!-- MGD-RELATED:END -->

Alle MGD-Plugins für WordPress, Shopware, JTL und Shopify findest du im Katalog: [theme.michael-gahn.de/plugins](https://theme.michael-gahn.de/plugins).

<!-- MGD-USAGE-SUPPORT:START -->
> [!CAUTION]
> **Nutzung auf eigene Gefahr**
>
> Die Nutzung dieses Projekts erfolgt auf eigene Verantwortung. Prüfe Funktionen, Anleitungen und Ergebnisse für deinen konkreten Einsatzzweck und sichere betroffene Daten vor Änderungen. Tests und Beispiele können nicht alle Systemumgebungen und Anwendungsfälle abdecken.

> [!TIP]
> **Support durch Michael Gahn DESIGN**
>
> Unterstützung bei Einrichtung, individuellen Anpassungen und Fehleranalyse erhältst du bei [Michael Gahn DESIGN](https://michael-gahn.de/kontakt/) oder per E-Mail an [Anfrage@Michael-Gahn.de](mailto:Anfrage@Michael-Gahn.de). Der Support kann kostenpflichtig sein; Umfang und Kosten werden vorab abgestimmt.
<!-- MGD-USAGE-SUPPORT:END -->

<!-- MGD-LEGAL -->
---

## Lizenz

Dieses Plugin steht unter der [GPL-2.0-or-later](https://www.gnu.org/licenses/gpl-2.0.html). Den vollständigen Text enthält die Datei [LICENSE](LICENSE).

## Impressum

**Angaben gemäß § 5 DDG (Digitale-Dienste-Gesetz)**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de

Umsatzsteuer-Identifikationsnummer gemäß § 27 a Umsatzsteuergesetz:  
Ust-ID: DE288143343

Wir sind zur Teilnahme an einem Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle weder verpflichtet noch bereit.

**Redaktionell verantwortlich:**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de
<!-- /MGD-LEGAL -->


## Lizenzvertrag und Dienste (Entwurf)

Lizenz: GPL-2.0-or-later, siehe `LICENSE`. Hinweise zu Marke, Namensnennung und dem offiziellen Update-Service: `MGD-HINWEISE.md`. Updates und Support gibt es optional über ein Konto auf https://theme.michael-gahn.de (Bedingungen: /nutzungsbedingungen, ab Veröffentlichung). Ohne Konto läuft das Produkt weiter.

_Entwurf, anwaltlich zu prüfen._
