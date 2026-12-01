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
* `npm run build` baut `template.css` und `critical.css`
* `npm run watch` baut bei Änderungen an der SCSS neu

`assets/js/template.js` wird nicht gebaut, Joomla lädt die Datei direkt.

### SCSS
Die SCSS nutzt das Sass-Modulsystem (`@use`, kein `@import`).
Ein neues Partial wird in `assets/scss/screen.scss` per `@use` eingebunden und holt sich die Mixins, die es braucht, selbst:

```scss
@use '../mixins/critical' as *;
@use '../mixins/breakpoints' as *;
```

`critical.scss` und `template.scss` bauen beide `screen.scss`.
Was in `@include critical(true) { … }` steht, landet nur in `critical.css` (wird inline in den `<head>` geschrieben),
was in `@include critical(false) { … }` steht, nur in `template.css`. Regeln außerhalb landen in beiden Dateien.

## Deployment
Die GitHub Action `.github/workflows/deploy.yml` baut bei jedem Pull Request die Assets (ohne Deploy).
Bei jedem Push auf `main` wird gebaut und `src/templates/joomladach2023/` per rsync mit `--delete` auf den Server übertragen.
Dateien im Template-Ordner auf dem Server, die nicht im Repository sind, werden dabei gelöscht.

Über "Run workflow" lässt sich die Action auch von Hand starten. Standard ist ein Probelauf (`dry_run`),
der nur im Log zeigt, was rsync ändern bzw. löschen würde. Ein echter Deploy per Hand ist nur von `main` aus möglich.

Module (`src/modules`), Plugins (`src/plugins`) und `src/media` werden nicht automatisch deployt.

Dependabot (`.github/dependabot.yml`) schlägt monatlich Updates für npm und die GitHub Actions vor.
Auch diese PRs gehen beim Merge sofort live.
