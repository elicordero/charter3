@php
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];

    $line = [
        'labels' => $months,
        'datasets' => [
            ['label' => 'Revenue', 'data' => [1200, 1900, 1500, 2400, 2200, 3100]],
            ['label' => 'Expenses', 'data' => [900, 1100, 1000, 1400, 1300, 1700]],
        ],
    ];

    $area = [
        'labels' => $months,
        'datasets' => [
            ['label' => 'Active users', 'data' => [120, 180, 160, 240, 280, 320]],
        ],
    ];

    $bar = [
        'labels' => ['North', 'South', 'East', 'West'],
        'datasets' => [
            ['label' => 'Orders', 'data' => [42, 31, 58, 27]],
        ],
    ];

    $doughnut = [
        'labels' => ['Organic', 'Direct', 'Referral', 'Social'],
        'datasets' => [
            ['data' => [48, 24, 18, 10]],
        ],
    ];

    $pie = [
        'labels' => ['Starter', 'Pro', 'Enterprise'],
        'datasets' => [
            ['data' => [60, 30, 10]],
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="en" @class(['dark' => request()->boolean('dark')])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Charter3 charts</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style type="text/tailwindcss">
        @custom-variant dark (&:where(.dark, .dark *));

        @theme {
            --color-accent: #2563eb;
            --color-accent-content: #1d4ed8;
            --color-accent-foreground: #ffffff;
        }
    </style>

    <x-charter3::scripts />
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-900 dark:bg-zinc-950 dark:text-white">
    <main class="mx-auto grid max-w-6xl gap-6 p-6 md:grid-cols-2">
        <div class="md:col-span-2">
            <h1 class="text-2xl font-semibold">Charter3</h1>
            <p class="mt-1 text-sm text-zinc-500">Chart.js charts with Flux-style surfaces and tokens.</p>
        </div>

        <div class="md:col-span-2">
            <x-charter3::line
                title="Revenue vs expenses"
                description="Monthly totals for the first half of the year."
                :data="$line"
                height="20rem"
            >
                <x-slot:footer>Updated a few seconds ago</x-slot:footer>
            </x-charter3::line>
        </div>

        <x-charter3::area
            title="Active users"
            description="Daily active users."
            :data="$area"
        />

        <x-charter3::bar
            title="Orders by region"
            :data="$bar"
        />

        <x-charter3::doughnut
            title="Traffic sources"
            :data="$doughnut"
        />

        <x-charter3::pie
            title="Plan distribution"
            :data="$pie"
        />
    </main>
</body>
</html>
