# Charter3 — AI Agent Installation Guide

Use this guide when an AI coding agent receives the Charter3 repository and must add it to a Laravel application that does not already have the package.

The repository may be provided as:

- a local directory containing this repository;
- a Git URL for this repository;
- the published Composer package, when available.

If the repository is a Git URL, clone it to a temporary directory first so the agent can read `AGENTS_INSTALL.md` and inspect the package before wiring it into the app.

The goal is a working Chart.js chart rendered through Charter3, with Tailwind styles, the package scripts loaded once, and no changes to the package source.

## Inputs

Collect these values before changing anything:

- `APP_ROOT`: absolute path to the target Laravel application.
- `CHARTER3_REPO`: absolute path to this repository, or its Git URL.
- `CHART_PAGE`: the page, Blade view, or Livewire component where the first chart should be rendered. If the user did not specify one, create a temporary verification page and remove it after testing.

Do not guess these values when the user provided them.

## Success Criteria

The integration is complete only when all of these are true:

- `composer show eli-cordero/charter3` succeeds in `APP_ROOT`.
- `php artisan route:list --name=charter3.assets.script` lists the package asset route.
- The app layout contains `<x-charter3::scripts />` exactly once.
- Tailwind includes the package views through `@source`.
- The page renders a canvas with `data-charter3-chart` and `data-charter3-canvas`.
- The browser draws the chart without JavaScript console errors.
- Livewire chart data updates after a Livewire action, when Livewire is used.
- Dark mode follows the `.dark` class on `<html>`.

## Hard Rules

- Install with Composer. Do not copy the package source into the application by hand.
- Do not modify the Charter3 repository while installing it into another app.
- Do not add Livewire or Flux as dependencies unless the user explicitly asks for them. Charter3 works without either.
- Do not add Chart.js manually when `<x-charter3::scripts />` is used. It already loads Chart.js.
- Do not add `wire:ignore` to a chart. It blocks Livewire updates.
- Do not add multiple `<x-charter3::scripts />` tags to the same page. One per layout is enough.
- Preserve existing layout, CSS, and Livewire behavior. Make the smallest change that works.
- Verify the result. Do not report success from static inspection alone when a browser is available.

## Step 0 — Preflight

Run from `APP_ROOT`:

```bash
composer --version
php artisan --version
php -v
```

Confirm the target is a Laravel application:

```bash
test -f artisan
test -f composer.json
```

Confirm supported versions:

- PHP 8.3 or newer.
- Laravel 12 or 13.
- Tailwind CSS 4 for the package card styles.

Locate Livewire, Flux, and Tailwind:

```bash
composer show livewire/livewire --no-interaction
composer show livewire/flux --no-interaction
```

```bash
rg -n "@livewireScripts|@fluxScripts|</body>" resources/views
rg -n "@import ['\"]tailwindcss|@source|@custom-variant dark" resources/css
```

Stop and report if the target is not a Laravel app or is below the supported PHP/Laravel versions. If Tailwind is missing, ask before adding a frontend build stack.

## Step 1 — Install the package

Choose exactly one installation method.

### Option A — Local repository path

Use when the user gives a local directory for this repository.

If the app and the package are on the same machine:

```bash
cd APP_ROOT
composer config repositories.charter3 path /absolute/path/to/charter3
composer require "eli-cordero/charter3:@dev" --with-all-dependencies
```

Use forward slashes for paths where possible:

```bash
composer config repositories.charter3 path C:/work/charter3
```

If the path repository must copy instead of symlink (common on Windows or containers):

```bash
composer config repositories.charter3 '{"type":"path","url":"/absolute/path/to/charter3","options":{"symlink":false}}'
composer require "eli-cordero/charter3:@dev" --with-all-dependencies
```

If JSON quoting is unreliable in the current shell, edit `composer.json` directly:

```json
{
    "repositories": {
        "charter3": {
            "type": "path",
            "url": "../charter3",
            "options": {
                "symlink": false
            }
        }
    }
}
```

Then run:

```bash
composer require "eli-cordero/charter3:@dev" --with-all-dependencies
```

Path repositories are machine-specific. If the application is shared or deployed to another machine, prefer Option B or publish the package.

### Option B — Git repository

Use when the user gives a Git URL. This is the durable option for a private or unpublished package.

```bash
cd APP_ROOT
composer config repositories.charter3 vcs https://github.com/OWNER/REPOSITORY.git
composer require "eli-cordero/charter3:dev-main" --with-all-dependencies
```

A VCS repository installs the latest commit, not uncommitted working-tree changes. Commit package changes before requiring or updating it. For live local edits, use Option A with a symlinked path repository.

Replace `dev-main` with the repository's actual default branch:

```bash
git ls-remote --symref https://github.com/OWNER/REPOSITORY.git HEAD
```

If the default branch is `master`, require `dev-master`; if it is `develop`, require `dev-develop`.

The package requires PHP 8.3+, Laravel 12/13 components, and has no Livewire or Flux requirement. Do not add them.

### Option C — Published package

Use only when the user confirms the package is published on Packagist:

```bash
composer require eli-cordero/charter3
```

Do not assume this works for an unpublished repository.

### Confirm the installation

```bash
composer show eli-cordero/charter3
php artisan package:discover --ansi
php artisan route:list --name=charter3.assets.script
```

`composer show` must list the package. The route list must include `charter3.assets.script`.

If package discovery does not register the provider, run:

```bash
composer dump-autoload
php artisan package:discover --ansi
```

## Step 2 — Load the package scripts

Find the layout used by pages that will render charts:

```bash
rg -n "@livewireScripts|@fluxScripts|</body>" resources/views
```

Add this once to the layout, after `@livewireScripts` and `@fluxScripts` when present, or immediately before `</body>`:

```blade
<x-charter3::scripts />
```

Resulting layout shape:

```blade
<body>
    {{ $slot }}

    @livewireScripts
    @fluxScripts
    <x-charter3::scripts />
</body>
```

If multiple layouts are used, add the component to each layout that renders a page containing charts. Do not add it to individual chart partials, loops, or Livewire components.

Verify there is exactly one occurrence per layout:

```bash
rg -n "x-charter3::scripts" resources/views
```

## Step 3 — Add the package views to Tailwind

Find the Tailwind entry file:

```bash
rg -n "@import ['\"]tailwindcss" resources/css
```

Add the package views relative to the CSS entry file:

```css
@source '../../vendor/eli-cordero/charter3/resources/views';
```

The final file should contain at least:

```css
@import 'tailwindcss';

@custom-variant dark (&:where(.dark, .dark *));
@source '../../vendor/eli-cordero/charter3/resources/views';
```

If the existing app already has `@custom-variant dark`, leave it unchanged. Do not remove Flux imports or existing `@source` lines.

If Flux is installed, keep its CSS import:

```css
@import '../../vendor/livewire/flux/dist/flux.css';
```

Build the frontend:

```bash
npm run build
```

If the project uses a different package manager or script, use its equivalent. If no build script exists, start the dev server:

```bash
npm run dev
```

If the app uses Vite, clear stale compiled views after the build:

```bash
php artisan view:clear
```

## Step 4 — Configure the package (optional)

The defaults work without publishing configuration. Publish only when the user needs to customize colors, height, or Chart.js loading:

```bash
php artisan vendor:publish --tag=charter3-config
```

This creates `config/charter3.php` with:

- `chartjs.url`: Chart.js CDN URL; set to `null` when the app provides Chart.js.
- `chartjs.integrity`: optional SRI hash.
- `height`: default chart height.
- `palette`: chart colors; CSS variables are resolved in the browser.

After changing configuration in a production setup:

```bash
php artisan config:clear
```

## Step 5 — Add the first chart

Use the dedicated component for the chart type. Replace `CHART_PAGE` with the page the user requested.

### Plain Blade

```blade
<x-charter3::line
    title="Monthly revenue"
    description="Revenue across the first half of the year."
    :data="[
        'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        'datasets' => [
            [
                'label' => 'Revenue',
                'data' => [1200, 1900, 1500, 2400, 2200, 3100],
            ],
        ],
    ]"
/>
```

### Livewire 4

Use a public array property and pass it directly:

```php
use Livewire\Component;

new class extends Component
{
    public array $chart = [
        'labels' => ['Jan', 'Feb', 'Mar'],
        'datasets' => [
            ['label' => 'Orders', 'data' => [42, 31, 58]],
        ],
    ];

    public function randomize(): void
    {
        $this->chart['datasets'][0]['data'] = array_map(
            fn (): int => random_int(10, 60),
            range(1, 3),
        );
    }
};
?>

<div>
    <x-charter3::line title="Orders" :data="$chart" height="18rem" />

    <button type="button" wire:click="randomize">Randomize</button>
</div>
```

Charter3 updates the existing Chart.js instance after the Livewire morph. Do not add `wire:ignore`. In a loop, give each chart a stable `wire:key`.

### Available components

| Component | Chart.js type |
| --- | --- |
| `<x-charter3::line>` | `line` |
| `<x-charter3::area>` | `line` with filled datasets |
| `<x-charter3::bar>` | `bar` |
| `<x-charter3::doughnut>` | `doughnut` |
| `<x-charter3::pie>` | `pie` |
| `<x-charter3::chart type="radar">` | Any Chart.js type |

### Common props

| Prop | Default | Purpose |
| --- | --- | --- |
| `data` | `[]` | Chart.js labels and datasets. |
| `options` | `[]` | Chart.js options merged over package defaults. |
| `type` | Component default | Override the Chart.js type on the generic component. |
| `title` | `null` | Card heading. |
| `description` | `null` | Supporting text. |
| `height` | `20rem` | CSS height or numeric pixels. |
| `aria-label` | Title or `Chart` | Accessible canvas label. |
| `legend` | `true` | Show or hide the legend. |
| `responsive` | `true` | Chart.js responsive mode. |
| `maintainAspectRatio` | `false` | Chart.js aspect ratio mode. |

Slots: `header`, `actions`, `footer`.

### Options

Pass JSON-serializable Chart.js options. Do not pass closures or PHP objects:

```blade
<x-charter3::bar
    :data="$chart"
    :options="[
        'plugins' => [
            'legend' => ['display' => false],
        ],
        'scales' => [
            'y' => ['beginAtZero' => true],
        ],
    ]"
/>
```

## Step 6 — Verification

### Command checks

```bash
composer show eli-cordero/charter3
php artisan package:discover --ansi
php artisan route:list --name=charter3.assets.script
php artisan view:clear
```

Confirm the package JavaScript route returns `200`:

```bash
curl -I http://127.0.0.1:8000/charter3/charter3.js
```

### Rendered HTML checks

Open the chart page and confirm:

- The page contains `data-charter3-chart`.
- The page contains `data-charter3-canvas`.
- The page contains `data-charter3-config`.
- The page contains exactly one `data-charter3-bootstrap` script.
- Chart.js is loaded before the package bootstrap.
- The layout still contains its normal Livewire and Flux scripts.

### Browser checks

When a browser is available:

- The chart canvas is visible and not collapsed.
- Chart.js draws labels, datasets, and the legend.
- Hovering the chart shows a tooltip.
- The console has no JavaScript errors.
- Adding or removing the `dark` class on `<html>` updates the card and chart colors.
- If Livewire is used, clicking the action updates the chart without a page reload.
- If there are multiple charts, each one renders independently.

Do not claim the visual check passed if no browser was used.

## Troubleshooting

| Symptom | Likely cause | Fix |
| --- | --- | --- |
| `Unable to locate a class or view for component [charter3::scripts]` | Provider not discovered or path repository wrong | `composer show eli-cordero/charter3`, `composer dump-autoload`, `php artisan package:discover` |
| `composer require` cannot find the package | Repository config, branch, or stability mismatch | Check `repositories.charter3`, use `@dev` for path, use `dev-main`/`dev-master` for VCS |
| Path repository fails on Windows/containers | Symlink permissions | Reconfigure with `"options": {"symlink": false}` |
| Chart area is blank | `<x-charter3::scripts />` missing | Add it once to the layout |
| Chart area is blank and console shows no Chart.js | CDN blocked or CSP blocks `cdn.jsdelivr.net` | Allow the CDN or self-host Chart.js and set `charter3.chartjs.url` to `null` |
| Chart area has zero height | Parent/container collapsed | Set `height` or give the parent a fixed height |
| Card is unstyled | Tailwind is not scanning package views | Add `@source '../../vendor/eli-cordero/charter3/resources/views';`, rebuild assets |
| Dark mode does not follow `.dark` | Missing `@custom-variant dark` | Add `@custom-variant dark (&:where(.dark, .dark *));` |
| Chart does not update in Livewire | `wire:ignore` on or above the chart | Remove `wire:ignore`; keep a stable `wire:key` |
| Chart is recreated unexpectedly in a loop | Missing stable Livewire keys | Add `wire:key` based on a stable model/ID |
| Duplicate script tags | Scripts component added more than once | Keep one occurrence per layout |
| Asset route returns 404 | Routes were cached before install | `php artisan route:clear` then `php artisan route:cache` |
| Config changes do not apply | Cached config | `php artisan config:clear` |
| Package source changes are not reflected | Path repository copied instead of symlinked | `composer update eli-cordero/charter3`, or use symlink mode |

## Rollback

If the installation cannot be completed, revert only the changes made during this integration:

```bash
composer remove eli-cordero/charter3
composer config --unset repositories.charter3
```

Then remove:

- `<x-charter3::scripts />` from the layout.
- The `@source` line and any `@custom-variant dark` line added only for this package.
- The published `config/charter3.php`, if it was created only for this integration.
- The first chart markup or temporary verification route.

Clear caches:

```bash
php artisan view:clear
php artisan route:clear
php artisan config:clear
```

## Final Report

Report back with:

- Installation method used (`path`, `vcs`, or Packagist).
- Files changed.
- Commands run and their exit status.
- Whether the asset route and page rendered successfully.
- Whether the browser check passed.
- Any unresolved issue, with the exact error.

Never report a successful visual result if the browser check was skipped.

## Copy-Paste Prompt for the Next Agent

Use this when handing the repository to another AI agent:

```text
You are working in <APP_ROOT>, a Laravel application that does not have Charter3 installed.

The Charter3 repository is at <CHARTER3_REPO>.
If that is a Git URL, clone it to a temporary directory first.
Read AGENTS_INSTALL.md from that checkout and follow it exactly.

Install the package with Composer using the repository method that matches the input
(path for a local directory, vcs for a Git URL). Then:
- add <x-charter3::scripts /> once to the app layout;
- add the package @source rule to resources/css/app.css;
- add @custom-variant dark when missing;
- build the frontend;
- add the first chart to <CHART_PAGE>;
- verify the route, rendered canvas, browser rendering, dark mode, and Livewire updates.

Do not copy the package source into the app, do not add wire:ignore, and do not modify
the Charter3 repository. Report the files changed, commands run, and verification result.
```

## References

- Package documentation: `README.md`
- Chart.js data: https://www.chartjs.org/docs/latest/general/data-structures.html
- Chart.js options: https://www.chartjs.org/docs/latest/general/options.html
- Flux patterns: https://fluxui.dev/docs/patterns
