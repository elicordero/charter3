---
name: charter3-development
description: >
  Render Chart.js charts in Laravel and Livewire 4 applications with the Charter3 package.
license: MIT
metadata:
  author: Eli Cordero
---

# Charter3

Use this skill when a Laravel application needs Chart.js charts with Livewire 4 compatibility and Flux-style UI.

## Primary Goal

- apply the `eli-cordero/charter3` package's Blade components in the smallest correct way

## Workflow

### 1. Inspect the Laravel app context

- confirm the app is a Laravel project with Tailwind CSS 4
- check whether Livewire 4 and Flux UI are installed
- locate the main layout that renders `@livewireScripts`

### 2. Install and load assets

- run `composer require eli-cordero/charter3`
- if the package is only available from a repository, use a path or VCS repository instead:
  `composer config repositories.charter3 path /path/to/charter3` then
  `composer require "eli-cordero/charter3:@dev"`; see the repository's `AGENTS_INSTALL.md` for the full flow
- add `<x-charter3::scripts />` once in the layout, after `@livewireScripts`
- add `@source '../../vendor/eli-cordero/charter3/resources/views';` to `resources/css/app.css`
- add `@custom-variant dark (&:where(.dark, .dark *));` when it is missing
- run the application's asset build (`npm run build` or `npm run dev`)

### 3. Apply the package's public API

Use the dedicated component for the chart type:

```blade
<x-charter3::line
    title="Monthly revenue"
    description="Revenue across the first half of the year."
    :data="[
        'labels' => ['Jan', 'Feb', 'Mar'],
        'datasets' => [
            ['label' => 'Revenue', 'data' => [1200, 1900, 1500]],
        ],
    ]"
/>
```

Available components: `line`, `area`, `bar`, `doughnut`, `pie`. Use `<x-charter3::chart type="radar">` for any other Chart.js type.

### 4. Keep charts reactive in Livewire

- pass Livewire state through `:data="$chart"`
- mutate the property in a Livewire action; Charter3 updates the existing Chart.js instance
- do not add `wire:ignore` to chart components

## Rules, References, and Templates

- load `<x-charter3::scripts />` once per layout; it includes Chart.js from the configured CDN
- set `charter3.chartjs.url` to `null` only when the app already loads Chart.js
- options must be JSON-serializable; JavaScript callback options are not supported from PHP
- charts follow the `dark` class on `<html>` and the Flux accent token automatically
- publish configuration with `php artisan vendor:publish --tag="charter3-config"`
- Chart.js data structure: https://www.chartjs.org/docs/latest/general/data-structures.html
- Chart.js options: https://www.chartjs.org/docs/latest/general/options.html

## Examples

A Livewire dashboard chart:

```php
public array $chart = [
    'labels' => ['Jan', 'Feb', 'Mar'],
    'datasets' => [['label' => 'Orders', 'data' => [42, 31, 58]]],
];
```

```blade
<x-charter3::bar :data="$chart" :options="['plugins' => ['legend' => ['display' => false]]]" />
```

## Anti-patterns

- do not manually instantiate Chart.js canvases when the package component covers the use case
- do not wrap the chart in `wire:ignore`; it blocks reactive updates
- do not pass closures or PHP objects in `data` or `options`
