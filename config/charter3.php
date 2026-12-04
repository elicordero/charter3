<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Chart.js
    |--------------------------------------------------------------------------
    |
    | The package loads Chart.js from this URL. Set it to null if your
    | application already loads Chart.js, then include your own script
    | before the <x-charter3::scripts /> component.
    |
    */

    'chartjs' => [
        'url' => 'https://cdn.jsdelivr.net/npm/chart.js@4.6.2/dist/chart.umd.min.js',
        'integrity' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Default chart height
    |--------------------------------------------------------------------------
    */

    'height' => '20rem',

    /*
    |--------------------------------------------------------------------------
    | Palette
    |--------------------------------------------------------------------------
    |
    | Colors may be any CSS color or CSS custom property. The first color uses
    | Flux's accent token when available, so charts follow the app theme.
    |
    */

    'palette' => [
        'var(--color-accent, #2563eb)',
        'var(--color-violet-500, #8b5cf6)',
        'var(--color-emerald-500, #10b981)',
        'var(--color-amber-500, #f59e0b)',
        'var(--color-rose-500, #ef4444)',
        'var(--color-cyan-500, #06b6d4)',
        'var(--color-fuchsia-500, #d946ef)',
        'var(--color-lime-500, #84cc16)',
    ],

];
