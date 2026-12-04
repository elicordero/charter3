<div align="center">
    <h1>Charter3</h1>
    <p>Chart.js charts for Laravel, styled for Livewire 4 and Flux UI.</p>
</div>

<p align="center">
    <a href="https://packagist.org/packages/eli-cordero/charter3"><img src="https://img.shields.io/packagist/v/eli-cordero/charter3.svg?style=flat-square" alt="Packagist"></a>
    <a href="https://packagist.org/packages/eli-cordero/charter3"><img src="https://img.shields.io/packagist/php-v/eli-cordero/charter3.svg?style=flat-square" alt="PHP from Packagist"></a>
    <a href="https://packagist.org/packages/eli-cordero/charter3"><img src="https://badge.laravel.cloud/badge/eli-cordero/charter3?style=flat" alt="Laravel versions"></a>
    <a href="https://github.com/eli-cordero/charter3/actions"><img alt="GitHub Workflow Status (main)" src="https://img.shields.io/github/actions/workflow/status/eli-cordero/charter3/tests.yml?branch=main&label=Tests&style=flat-square"></a>
    <a href="https://packagist.org/packages/eli-cordero/charter3"><img src="https://img.shields.io/packagist/dt/eli-cordero/charter3.svg?style=flat-square" alt="Total Downloads"></a>
</p>

Charter3 wraps [Chart.js](https://www.chartjs.org/docs/latest/) in Blade components with the card surfaces, typography, borders, spacing, and zinc/accent tokens used by [Flux UI](https://fluxui.dev/docs/patterns). Charts re-render correctly inside Livewire 4 components, survive DOM morphs, follow dark mode, and need no Alpine or chart JavaScript in your application code.

## Requirements

- PHP 8.3 or newer
- Laravel 12 or 13
- Tailwind CSS 4
- Livewire 4 (optional, for reactive charts)
- Flux UI (optional; the default styling follows Flux's patterns and tokens)

## Installation

Install the package with Composer:

```bash
composer require eli-cordero/charter3
```

If the package is not published to Packagist yet, add a Composer `path` or `vcs` repository first. The [agent installation guide](AGENTS_INSTALL.md) includes exact commands for local checkouts and Git URLs.

Add the package scripts to your layout once, after Livewire's scripts:

```blade
<body>
    {{ $slot }}

    @livewireScripts
    <x-charter3::scripts />
</body>
```

The scripts component loads Chart.js from jsDelivr and the package bootstrap. It renders only once per page. If your application already loads Chart.js, set `charter3.chartjs.url` to `null` and load your own copy before `<x-charter3::scripts />`.

### Installing from this repository with an AI agent

If you are giving this repository to a coding agent instead of installing the published package, point it at [AGENTS_INSTALL.md](AGENTS_INSTALL.md). That guide contains repository-path and Git install commands, the exact layout and Tailwind changes, a Livewire example, verification checks, troubleshooting, and rollback steps.

### Tailwind CSS

Charter3 uses Tailwind utility classes. Add the package views to Tailwind's source detection in `resources/css/app.css`:

```css
@import 'tailwindcss';
@import '../../vendor/livewire/flux/dist/flux.css';

@custom-variant dark (&:where(.dark, .dark *));
@source '../../vendor/eli-cordero/charter3/resources/views';
```

The Flux import is only needed when Flux is installed. Charter3 itself does not require Flux. The `@custom-variant` line makes the package's `dark:` utilities follow the same `.dark` class that Flux's appearance script toggles.

You may publish the configuration file:

```bash
php artisan vendor:publish --tag="charter3-config"
```

Publishing the views is optional and turns the package's Blade files into application-owned files:

```bash
php artisan vendor:publish --tag="charter3-views"
```

## Usage

Charts accept the standard Chart.js [data](https://www.chartjs.org/docs/latest/general/data-structures.html) and [options](https://www.chartjs.org/docs/latest/general/options.html) arrays. Dataset colors are filled in automatically from the configured palette.

### Line chart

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

### Area chart

`area` is rendered by Chart.js as a line chart with its datasets filled by default. A dataset that explicitly sets `'fill' => false` is left unfilled.

```blade
<x-charter3::area
    title="Active users"
    :data="[
        'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
        'datasets' => [
            ['label' => 'Active users', 'data' => [120, 180, 160, 240, 280]],
        ],
    ]"
/>
```

### Bar chart

```blade
<x-charter3::bar
    title="Orders by region"
    :data="[
        'labels' => ['North', 'South', 'East', 'West'],
        'datasets' => [
            ['label' => 'Orders', 'data' => [42, 31, 58, 27]],
        ],
    ]"
/>
```

### Doughnut and pie charts

```blade
<x-charter3::doughnut
    title="Traffic sources"
    :data="[
        'labels' => ['Organic', 'Direct', 'Referral', 'Social'],
        'datasets' => [
            ['data' => [48, 24, 18, 10]],
        ],
    ]"
/>

<x-charter3::pie
    title="Plan distribution"
    :data="[
        'labels' => ['Starter', 'Pro', 'Enterprise'],
        'datasets' => [
            ['data' => [60, 30, 10]],
        ],
    ]"
/>
```

The doughnut chart uses a 68% cutout by default. Pass `:options="['cutout' => '55%']"` to change it.

### Available components

| Component | Chart.js type |
| --- | --- |
| `<x-charter3::line>` | `line` |
| `<x-charter3::area>` | `line` with filled datasets |
| `<x-charter3::bar>` | `bar` |
| `<x-charter3::doughnut>` | `doughnut` |
| `<x-charter3::pie>` | `pie` |
| `<x-charter3::chart type="...">` | Any Chart.js type, such as `radar`, `polarArea`, `scatter`, or `bubble` |

### Livewire 4

Use the components directly inside a Livewire component. When a property changes, Livewire sends the new chart configuration and Charter3 updates the existing Chart.js instance without a page reload.

```php
<?php

use Livewire\Component;

new class extends Component
{
    public array $chart = [
        'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        'datasets' => [
            ['label' => 'Revenue', 'data' => [12, 19, 15, 24, 22, 31]],
        ],
    ];

    public function randomize(): void
    {
        $this->chart['datasets'][0]['data'] = array_map(
            fn (): int => random_int(10, 40),
            range(1, 6),
        );
    }
};
?>

<div>
    <x-charter3::line title="Live revenue" :data="$chart" height="18rem" />

    <button type="button" wire:click="randomize">
        Randomize
    </button>
</div>
```

Charts do not use `wire:ignore`. They listen for Livewire morphs, `wire:navigate`, and DOM updates, so they also work in lazy-loaded components, modals, and conditionally rendered sections. When rendering charts in a loop, give each one a stable `wire:key` so Livewire can match the correct chart across renders.

### Options

Any JSON-serializable Chart.js option is passed through. Your options are merged over the package defaults, so you only specify what changes:

```blade
<x-charter3::bar
    :data="$chart"
    :options="[
        'plugins' => [
            'legend' => ['display' => false],
        ],
        'scales' => [
            'y' => [
                'beginAtZero' => true,
                'ticks' => ['stepSize' => 10],
            ],
        ],
    ]"
/>
```

Options that require JavaScript closures, such as tooltip callbacks, cannot be passed from PHP. Use the public `Charter3` JavaScript API for advanced integrations.

### Layout and slots

```blade
<x-charter3::line
    title="Revenue"
    description="Compared with the previous period."
    height="22rem"
    aria-label="Revenue compared with the previous period"
>
    <x-slot:actions>
        <flux:button size="sm" variant="ghost">Export</flux:button>
    </x-slot:actions>

    <x-slot:footer>
        Updated five minutes ago
    </x-slot:footer>
</x-charter3::line>
```

### Props

| Prop | Default | Description |
| --- | --- | --- |
| `data` | `[]` | Chart.js data object with `labels` and `datasets`. |
| `options` | `[]` | Chart.js options merged over the package defaults. |
| `type` | Component-specific | Overrides the Chart.js type on the generic component. |
| `title` | `null` | Card heading. |
| `description` | `null` | Supporting text below the heading. |
| `height` | `config('charter3.height')` | CSS height or a number of pixels, e.g. `'18rem'` or `320`. |
| `aria-label` | Title or `Chart` | Accessible label for the canvas. |
| `legend` | `true` | Shows or hides the Chart.js legend. |
| `responsive` | `true` | Chart.js responsive behavior. |
| `maintainAspectRatio` | `false` | Chart.js aspect ratio behavior. |

The `header`, `actions`, and `footer` slots are available for full control over the card layout.

## Theming

The default palette starts with Flux's accent token and then falls back to a set of Tailwind colors:

```php
'palette' => [
    'var(--color-accent, #2563eb)',
    'var(--color-violet-500, #8b5cf6)',
    'var(--color-emerald-500, #10b981)',
    // ...
],
```

Values may be any CSS color or custom property. The palette is resolved in the browser, so changing the accent color changes future chart renders without editing PHP.

Dark mode follows the `dark` class on the `<html>` element, as used by Flux's `@fluxAppearance`. The card, grid, ticks, legend, and tooltip colors update when the appearance changes.

To use your own colors, publish the configuration and replace the palette:

```php
'palette' => [
    '#0f766e',
    '#0ea5e9',
    '#f59e0b',
],
```

## Custom Chart.js

To pin a version or serve Chart.js yourself, disable the CDN URL and include your script before the package scripts:

```php
// config/charter3.php
'chartjs' => [
    'url' => null,
    'integrity' => null,
],
```

```blade
<script src="{{ asset('vendor/chart.js/chart.umd.min.js') }}" defer></script>
<x-charter3::scripts />
```

When you use a CDN, you may also set an SRI hash:

```php
'chartjs' => [
    'url' => 'https://cdn.jsdelivr.net/npm/chart.js@4.6.2/dist/chart.umd.min.js',
    'integrity' => 'sha256-...',
],
```

## JavaScript API

The package exposes a small global object for advanced use cases:

```js
Charter3.refresh();                 // Re-scan the page for charts.
Charter3.getInstance(element);      // Returns the Chart.js instance for a chart element.
Charter3.destroy(element);          // Destroys the chart attached to an element.
```

Livewire morphs and normal DOM changes are handled automatically. `refresh()` is useful after replacing chart markup outside Livewire.

## Accessibility

Each chart renders a canvas with `role="img"` and an accessible label. Set `title` or `aria-label` to describe what the chart shows. If the data is essential, pair the chart with a table or a textual summary; the canvas alone cannot convey the underlying values to assistive technology.

## Testing

```bash
composer test
```

The repository includes a Workbench demo covering every chart type:

```bash
composer serve
```

Then visit `/charts`. Append `?dark=1` to preview dark mode.

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Thank you for considering contributing to Charter3! Please review our [contributing guide](.github/CONTRIBUTING.md) to get started.

## Security Vulnerabilities

Please review [our security policy](.github/SECURITY.md) on how to report security vulnerabilities.

## Credits

- [Eli Cordero](https://github.com/eli-cordero)
- [Chart.js](https://www.chartjs.org/)
- [All Contributors](../../contributors)

## License

Charter3 is open-sourced software licensed under the [MIT license](LICENSE.md).
