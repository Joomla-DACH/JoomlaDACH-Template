# Joomla.DACH Projekt
Dieses Repository enthält das Template der Joomla.DACH Website.

## Nutzung in Joomla
### Template installieren
Template Ordner zippen und installieren, oder Ordner hochladen und "Discover"-Funktion nutzen.

### Modul-Positionen
* TO
* BE
* CONTINUED

## Ordner-Struktur und Aufbau


## Entwicklungs-Setup
Um das Template weiter zu entwickeln, ist es nötig die lokale Entwicklungsumgebung vorzubereiten.

### System-Voraussetzungen
* Git Client
* Node.js 24 (siehe `.nvmrc`, z.B. `nvm use`)
* IDE der Wahl

Gulp muss nicht global installiert werden, es kommt über die Projekt-Abhängigkeiten.

### Erste Schritte für die Vorbereitung
* Repository Clonen
* Mit der Kommandozeile in das Repository wechseln
* `npm ci` ausführen

### Assets bauen
* `npm run build` baut `template.css`, `critical.css` und `template.min.js`
* `npm run watch` baut bei Änderungen an SCSS oder `template.js` neu

## Deployment
Die GitHub Action `.github/workflows/deploy.yml` baut bei jedem Pull Request die Assets (ohne Deploy).
Bei jedem Push auf `main` wird gebaut und `src/templates/joomladach2023/` per rsync mit `--delete` auf den Server übertragen.
Dateien im Template-Ordner auf dem Server, die nicht im Repository sind, werden dabei gelöscht.

Über "Run workflow" lässt sich die Action auch von Hand starten. Standard ist ein Probelauf (`dry_run`),
der nur im Log zeigt, was rsync ändern bzw. löschen würde. Ein echter Deploy per Hand ist nur von `main` aus möglich.

Module (`src/modules`), Plugins (`src/plugins`) und `src/media` werden nicht automatisch deployt.
