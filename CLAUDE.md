# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

The Joomla template (`joomladach2023`) and a few small custom extensions for the Joomla.DACH website (joomla.de / joomla.at / joomla.ch, run by J and Beyond e.V.). Joomla 4/5 style: namespaced extensions with `services/provider.php`. UI text and code comments are mostly German.

## Commands

Node 24 (`.nvmrc`). gulp is a local devDependency, not global.

```bash
npm ci
npm run build     # build template.css and critical.css
npm run watch     # rebuild on SCSS changes
npx gulp parse-template-scss | parse-critical-scss   # single task
```

There are no tests, no linter and no PHP tooling configured (`npm test` is the default stub). `php -l <file>` is the only quick check for PHP overrides.

Build output (`assets/css/template.css`, `assets/css/critical.css`) is gitignored. It is produced by CI on deploy, so never commit it. There is no JS build: `assets/js/template.js` is loaded as is.

## Deployment

`.github/workflows/deploy.yml`: pull requests only build. Every push to `main` runs `npm ci && npm run build`, checks that `critical.css` and `template.css` exist and are non-empty, and rsyncs **only** `src/templates/joomladach2023/` to the live server with `--delete`. Merging to `main` therefore goes live right away. Anything in the template folder that isn't in the repo gets removed on the server. A manual run (`workflow_dispatch`) defaults to `dry_run` (rsync `--dry-run`); a real manual deploy is only allowed from `main`. Actions are pinned to commit SHAs. Dependabot (`.github/dependabot.yml`) opens monthly update PRs for npm and Actions; merging one deploys it too.

The modules in `src/modules/`, the plugins in `src/plugins/` and `src/media/` are **not** deployed by CI. They have to be installed/updated in Joomla by hand.

## Template architecture (`src/templates/joomladach2023/`)

- `index.php` loads `assets/css/template.css` and `assets/js/template.js` through the WebAssetManager. `critical.css` is **inlined** into `<head>` via `file_get_contents`, so the page breaks if it hasn't been built.
- The menu item's page class suffix becomes the `<body>` class. A page class that contains `hidecomponent` suppresses the component output.
- Module positions are defined in `templateDetails.xml`. Hreflang alternates for .de/.at/.ch are hard-coded in `index.php`.

### Critical vs. non-critical CSS split

Both `critical.scss` and `template.scss` `@use` the same `screen.scss`. The `critical()` mixin in `mixins/_critical.scss` decides which build each rule lands in:

- `@include critical(true) { … }` (or `critical()`): only in `critical.css` (inlined, above-the-fold)
- `@include critical(false) { … }`: only in `template.css`
- Rules **outside** any `critical()` block are emitted into **both** files.

The SCSS uses the Sass module system (`@use`, no `@import`). `template.scss` loads `@use 'mixins/critical' with ($critical-css-only: false)` as its first line and also uses `print.scss`; `critical.scss` relies on the default (`true`). A new partial must be `@use`d in `screen.scss` (components/, views/) and pulls in what it needs itself: `@use '../mixins/critical' as *;`, `@use '../mixins/breakpoints' as *;`, and `@use '../variables' as *;` only if it needs `$colors`, `$fs` or `$fws`. Breakpoint mixins (`sm`, `md`, `lg`, `xl`, `xxl`, plus `max-*` and `rwd($px)`) and the `$screen-*` variables are in `mixins/_breakpoints.scss`. Colors and sizes are CSS custom properties (`--jdach-*`, `--size-*`, `--space-*`) in `variables.scss`. Put a rule's own declarations before its nested rules/includes (newer Sass emits later ones in source order).

### Overrides and layouts

- `html/com_content/...`: alternative article/category layouts (interview, landing, serviceprovider, youtubevideo, videoblog, serviceproviderdirectory, advent). Category layouts that need menu options have a matching `.xml` next to the `.php`.
- `html/layouts/joomla/...` overrides core layouts. `html/layouts/joomladach/...` holds custom shared layouts, rendered with `LayoutHelper::render('joomladach.…')`.
- **Advent calendar:** `html/layouts/joomladach/advent/doors.php` renders all 24 doors and is used by both `html/mod_articles/advent*.php` and `html/com_content/category/advent.php`. Articles are published on a schedule, and the door number comes from the custom field `adventdate`. `html/com_content/article/default.php` switches to the `advent` article layout when that field is present, so a door can't be read before its date.

## Custom extensions (`src/modules`, `src/plugins`)

- Modules (`mod_accordion`, `mod_boxes`, `mod_imagetext`, `mod_jdachhero`, `mod_tabs`, `mod_testimonial`) use namespace `JoomlaDACH\Module\<Name>` and an empty `AbstractModuleDispatcher`. All content comes from subform params in the module XML and is rendered in `tmpl/default.php`. Their styles live in the template's SCSS components, not in the module. `mod_tabs` JS is in `src/media/mod_tabs/js/`.
- Plugins use namespace `JoomlaDACH\Plugin\<Group>\<Name>`, except `kickvlog`, which is `Kicktemp\Plugin\System\Kickvlog`:
  - `content/loadrandommodule` renders a random module from a position.
  - `system/articlelatesturl` injects a tag filter into category list params.
  - `system/dynamicversion` replaces `{dynamicversion <major> [version|date]}` in the rendered HTML with the current Joomla release for that major version (`onAfterRender`, cached release info).
  - `system/kickvlog` fetches YouTube video data for the video blog (`onAjaxYoutubeJSON`).
