=== MGD Giveaway ===
Contributors: michaelgahndesign
Tags: download, forms, ebook, pdf, shortcode
Requires at least: 6.0
Tested up to: 6.5
Requires PHP: 7.4
Stable tag: 2.5.5
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

MGD Giveaway erstellt einfache Download-Formulare für Gratis-eBooks und PDFs.

== Description ==

Mit MGD Giveaway können im WordPress-Backend Formulare angelegt, Felder ergänzt und Dateien aus der Mediathek als Download hinterlegt werden. Das Formular wird per Shortcode eingebunden. Nach erfolgreicher Anmeldung wird der Download-Button direkt anstelle des Formulars angezeigt. Download-Links werden maskiert ausgegeben und über eine geschützte Kopie ausgeliefert. Optional kann Double-Opt-In aktiviert werden.

Anmeldungen werden in der Mail-Liste gespeichert und können als CSV importiert oder exportiert werden. Neue Anmeldungen werden an die in den Einstellungen hinterlegte Empfängeradresse gesendet. Ein Log-Reiter protokolliert wichtige Aktionen und bietet Suche, Filter, Export, Speicheranzeige und Leeren-Funktion.

Der Formular-Editor enthält einen modernen Builder mit Tabs, Element-Palette, Formular-Canvas, Drag & Drop Feldkarten, Feld-Inspector, Datenschutz-Element und integriertem Spam-Schutz mit Honeypot und Zeitprüfung.

Unter „Weitere Plugins“ ist auch bei alleiniger Installation dieselbe gemeinsame MGD-Plugin-Kollektion erreichbar: sieben Karten mit eigenen Icons und Hintergrundmotiven, Suche, Kategorien und lokalen Detailansichten. Weitere aktive MGD-Plugins teilen diese Ansicht. Eine Installation wird nur nach bewusstem Klick und mit der entsprechenden WordPress-Berechtigung gestartet; heruntergeladene Plugins werden nicht automatisch aktiviert.

== Externe Dienste in dieser GitHub-Ausgabe ==

Die Plugin-Kollektion liest öffentliche Metadaten von https://theme.michael-gahn.de/api/catalog/plugins.json und öffentliche Release-Daten der festgelegten GitHub-Repositories. Diese Abfragen erfolgen im Verwaltungsbereich, nicht beim Besuch einer Formularseite. Der jeweilige Dienst erhält die Server-IP und technische HTTP-Anfragedaten. Formularinhalte, Kontakte und Zugangsdaten werden darüber nicht übertragen. Bilder, Icons und die Darstellung der Kollektion liegen im Plugin; ein lokaler Ersatzstand bleibt bei einer nicht erreichbaren Katalogquelle nutzbar.

GitHub wird auch bei der nativen Updateprüfung kontaktiert. Pakete werden erst nach einer ausdrücklich ausgelösten Installation bzw. Aktualisierung heruntergeladen. Plattform: https://theme.michael-gahn.de – Projektinformationen: https://github.com/MichaelGahnDESIGN/MGD_Giveaway_WP-Plugin – GitHub-Datenschutz: https://docs.github.com/de/site-policy/privacy-policies/github-general-privacy-statement

Eine spätere WordPress.org-Ausgabe wird getrennt vorbereitet und enthält weder den externen Installer noch den GitHub-Updater dieser Ausgabe.

== Installation ==

1. Plugin-Ordner `mgd-giveaway` nach `wp-content/plugins/` kopieren oder ZIP hochladen.
2. Plugin aktivieren.
3. Unter `MGD Giveaway` ein Formular erstellen.
4. Shortcode wie `[mgd_giveaway id="123"]` in eine Seite einfügen.

== Changelog ==

= 2.5.5 =
* Neuer Baukasten 1.25.0: Ist der Lizenzserver nicht erreichbar, bleibt Pro jetzt 7 Tage an. Klarere Hinweise im Lizenzmenü.

= 2.5.4 =
* Neues Design für MGD Tools: Menü mit Gruppen, übersichtliche Lizenz-Seite. "Pro buchen" nur ohne Pro, sonst "Konto verwalten" (Baukasten 1.24.0).

= 2.5.3 =
* Neuer Kasten „MGD Tools“ unter Dashboard > Aktualisierungen (nach Updates suchen, Seite im Lizenzsystem eintragen).

= 2.5.2 =
* Neues einheitliches Layout, Farben nur Schwarz, Weiß und Rot.
* Fehler behoben: Anmeldung im Formular mit JavaScript.
* Dunkler Modus und Handy-Ansicht verbessert.
* Anmeldung nur noch einmal gespeichert, Spam-Schutz, neutrale Vorgabetexte.

= 2.1.3 =
* MGD Tools: Plugins an- und abschalten, Lizenz je Plugin.

= 2.1.1 =
* Gemeinsame Verwaltung unter MGD Tools, einheitliche Darstellung, Icons.
* Giveaway hat kein eigenes Hauptmenü mehr, die Ansichten sind Reiter auf einer Seite.
* Neuer Farbwähler. Giveaway braucht jetzt PHP 8.1.

= 0.1.1 =
* Neue Ansicht Weitere Plugins mit Bildern, Kategorien, Suche und Installieren-Knopf.
* Die alte Seite Weitere Plugins ist entfernt.

= 0.1.0 =
* Neuer Update-Weg über theme.michael-gahn.de, neue Seite Info und Updates.
* Der Baukasten braucht PHP 8.1. Mit älterem PHP läuft der bisherige Update-Weg weiter.

= 0.0.39 =
* Icons und Hintergründe der Karten unter „Weitere Plugins" kommen jetzt aus theme.michael-gahn.de. Sie werden vom Server einmal geholt und lokal gespeichert, der Browser lädt nichts extern. Ohne Bild bleibt das mitgelieferte Motiv.
* Versionen werden ohne führendes „v" angezeigt.

= 0.0.38 =
* Gemeinsame MGD-Plugin-Kollektion mit sieben Karten, lokalen Icons, Hintergrundmotiven, Suche und Details vollständig im Release-Paket enthalten.
* Paketmanifest und automatische Prüfung verhindern fehlende Standardbilder im GitHub-Release.
* Keine Änderung an Formularen, Kontakten, Mailversand oder Datenbankstruktur.

= 0.0.37 =
* Manuellen MGD-Updateprüfknopf, Herstellerlinks und lokale Plugin-Details ergänzt.

= 0.0.36 =
* Lokales Plugin-Icon ergänzt.

= 0.0.35 =
* Öffentliche GitHub-Releases erscheinen als reguläre Updates im WordPress-Backend.
* Versionsgleichheit und installierbaren Plugin-Ordner beim Release-Bau abgesichert.

= 0.0.34 =
* E-Mail-Vorschau im Formular-Backend ergänzt.

= 0.0.33 =
* E-Mail-Design im Formular-Backend anpassbar gemacht.

= 0.0.32 =
* Bestätigungs- und Download-E-Mails als gebrandete HTML-E-Mails im Stil der Website gestaltet.

= 0.0.31 =
* Datenschutz-URL beim Speichern stabilisiert und Popup-Ausgabe strikt an die eingetragene URL gebunden.

= 0.0.30 =
* Rekursives Formular-Rendering im Datenschutz-Popup verhindert.

= 0.0.29 =
* Absenden-Button per Formular-ID fest mit dem Formular verknüpft, damit Submit auch bei Elementor-DOM-Korrekturen funktioniert.

= 0.0.28 =
* Absenden-Button mit Inline-Abstand und direktem Submit-Fallback abgesichert.

= 0.0.27 =
* Abstand über dem Absenden-Button vergrößert.

= 0.0.26 =
* Frontend-Absenden per JavaScript-Fallback robuster gemacht und sichtbare Fehlermeldung ergänzt.

= 0.0.25 =
* Formularspeicherung, Feldnamen, E-Mail-Validierung, Mail-Filter und Token-Gültigkeit robuster gemacht.

= 0.0.24 =
* Absenden ohne Mindestwartezeit erlaubt, Button-Design inline abgesichert und Farbfelder im Backend korrigiert.

= 0.0.23 =
* Frontend-Absenden cache-toleranter gemacht und Button-Farben robuster gegen Theme-Styles geschützt.

= 0.0.22 =
* Sichtbare deutsche Texte und Dokumentation auf UTF-8-Umlaute umgestellt.

= 0.0.21 =
* Mail-Liste um Ansehen-Button mit Popup für Nutzerdaten erweitert und JSON-Daten aus der Tabelle entfernt.

= 0.0.20 =
* Formular-Abstände im Frontend und in der Backend-Vorschau kompakter und konsistenter gestaltet.

= 0.0.19 =
* Absenden-Button und Download-Button textlich getrennt; Spam-Mindestzeit für bessere Bedienbarkeit reduziert.

= 0.0.18 =
* Datenschutz-Feld um eine eigene URL zur Datenschutzerklärung erweitert und Popup-Ausgabe darauf umgestellt.

= 0.0.17 =
* Feldreihenfolge beim Speichern stabilisiert, damit das im Inspector ausgewählte Feld nicht ans Ende rutscht.

= 0.0.16 =
* Frontend- und Backend-Vorschau-Styling angeglichen, damit Datenschutz-Link nicht wie der Download-Button gestylt wird.

= 0.0.15 =
* Backend-Vorschau mit eigenen Formular-Styles verbessert, damit Felder sauber untereinander angezeigt werden.

= 0.0.14 =
* Speichern-Buttons im Formular-Editor zu echten Submit-Buttons gemacht, damit Speichern auch ohne Admin-JavaScript funktioniert.

= 0.0.13 =
* Backend-Vorschau auf statische Ausgabe umgestellt, damit sie beim Speichern keinen Frontend-Submit auslösen kann.

= 0.0.12 =
* Speichern im Formular-Editor robuster gemacht, damit versteckte Tab-Felder den Submit nicht blockieren.

= 0.0.11 =
* Datenschutz-Element zeigt im Frontend einen Link zur Datenschutzerklärung.
* Datenschutzerklärung wird lokal in einem Popup aus der WordPress-Datenschutzseite angezeigt.

= 0.0.10 =
* Speichern-Feedback im Formular-Editor deutlicher gemacht und aktiven Tab nach dem Speichern beibehalten.
* Hilfetexte im Editor unter die zugehoerigen Felder gesetzt.

= 0.0.9 =
* Geschützte Download-Kopie mit Zugriffsschutz ergänzt.
* Optionales Double-Opt-In pro Formular ergänzt.
* Design-Einstellungen für Frontend-Formulare ergänzt.
* DSGVO-Werkzeuge für einzelnen Kontakt-Export und Kontakt-Löschung ergänzt.

= 0.0.8 =
* Download-Links werden über einen signierten Plugin-Link maskiert.
* Dateien werden vom Plugin ausgeliefert, ohne im Button oder in der E-Mail den direkten Mediathek-Pfad zu zeigen.

= 0.0.7 =
* Formular-Editor in übersichtliche Tabs für Felder, Formular, Download, E-Mail und Vorschau aufgeteilt.
* Builder-Ansicht verbreitert und Einstellungen aus dem Hauptscreen herausgenommen.

= 0.0.6 =
* Formular-Editor zu einem modernen Builder mit Element-Palette, Canvas und Feld-Inspector umgebaut.
* Felder können per Klick oder Drag & Drop aus der Palette hinzugefügt und im Canvas sortiert werden.

= 0.0.5 =
* Download-Erfolgsmeldung wird nach der Anmeldung inline anstelle des Formulars angezeigt.
* Weiterleitung zur separaten Erfolgsseite durch sicheren Ruecksprung zur Ursprungsseite ersetzt.

= 0.0.4 =
* Formular-Editor modernisiert: Feldkarten, Element-Palette und Drag & Drop Sortierung.
* Neues Datenschutz-Element ergänzt.
* Spam-Schutz mit Honeypot und Zeitprüfung ergänzt.

= 0.0.3 =
* Sicherheitsverbesserungen: CSV-Formel-Schutz beim Export, CSV-Größen- und Zeilenlimit beim Import, strengere E-Mail-Validierung.

= 0.0.2 =
* Mail-Liste mit CSV Import und Export ergänzt.
* Benachrichtigung neuer Anmeldungen an einstellbaren Empfänger ergänzt.
* Log-Reiter mit Suche, Filter, Export, Speicheranzeige und Leeren-Funktion ergänzt.
* Datenschutz-Hinweis zu lokalen Assets dokumentiert.

= 0.0.1 =
* Erste Version mit Formular-Editor, Shortcode, Download-Anzeige, SMTP/PHP-Mail-Einstellung und Credits.
