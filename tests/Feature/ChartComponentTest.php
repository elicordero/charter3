<?php

declare(strict_types=1);

function charter3ConfigFrom(string $html): array
{
    preg_match('/data-charter3-config="([^"]+)"/', $html, $matches);

    expect($matches)->toHaveCount(2);

    $json = base64_decode($matches[1], true);

    expect($json)->toBeString();

    return json_decode((string) $json, true, flags: JSON_THROW_ON_ERROR);
}

it('renders a line chart by default', function () {
    $data = [
        'labels' => ['Jan', 'Feb'],
        'datasets' => [['label' => 'Revenue', 'data' => [12, 19]]],
    ];

    $html = (string) $this->blade('<x-charter3::chart :data="$data" />', ['data' => $data]);
    $config = charter3ConfigFrom($html);

    expect($config['type'])->toBe('line')
        ->and($config['data'])->toEqual($data)
        ->and($config['legend'])->toBeTrue()
        ->and($config['responsive'])->toBeTrue()
        ->and($config['maintainAspectRatio'])->toBeFalse()
        ->and($config['palette'])->toBeArray()->not->toBeEmpty();

    expect($html)->toContain('data-charter3-chart')
        ->toContain('data-charter3-canvas')
        ->toContain('role="img"')
        ->toContain('aria-label="Chart"')
        ->toContain('style="height: 20rem"')
        ->toContain('rounded-xl')
        ->toContain('dark:bg-white/10');
});

it('renders the packaged chart types', function (string $component, string $type) {
    $html = (string) $this->blade("<x-charter3::{$component} :data=\"\$data\" />", [
        'data' => ['labels' => ['A'], 'datasets' => [['data' => [1]]]],
    ]);

    expect(charter3ConfigFrom($html)['type'])->toBe($type);
})->with([
    ['line', 'line'],
    ['bar', 'bar'],
    ['doughnut', 'doughnut'],
    ['pie', 'pie'],
]);

it('renders area charts as filled line charts', function () {
    $html = (string) $this->blade('<x-charter3::area :data="$data" />', [
        'data' => [
            'labels' => ['A', 'B'],
            'datasets' => [
                ['data' => [1, 2]],
                ['data' => [3, 4], 'fill' => false],
            ],
        ],
    ]);

    $config = charter3ConfigFrom($html);

    expect($config['type'])->toBe('line')
        ->and($config['data']['datasets'][0]['fill'])->toBeTrue()
        ->and($config['data']['datasets'][1]['fill'])->toBeFalse();
});

it('allows overriding the chart type', function () {
    $html = (string) $this->blade('<x-charter3::chart type="radar" :data="$data" />', [
        'data' => ['labels' => ['A'], 'datasets' => [['data' => [1]]]],
    ]);

    expect(charter3ConfigFrom($html)['type'])->toBe('radar');
});

it('renders title, description, actions, and footer', function () {
    $html = (string) $this->blade(<<<'BLADE'
        <x-charter3::line :data="$data" title="Revenue" description="Monthly revenue">
            <x-slot:actions>
                <button type="button">Details</button>
            </x-slot:actions>
            <x-slot:footer>
                Updated five minutes ago
            </x-slot:footer>
        </x-charter3::line>
        BLADE, [
        'data' => ['labels' => ['A'], 'datasets' => [['data' => [1]]]],
    ]);

    expect($html)->toContain('Revenue')
        ->toContain('Monthly revenue')
        ->toContain('Details')
        ->toContain('Updated five minutes ago')
        ->toContain('aria-label="Revenue"')
        ->toContain('text-zinc-500')
        ->toContain('border-t');
});

it('supports custom heights, labels, and chart options', function () {
    $html = (string) $this->blade(<<<'BLADE'
        <x-charter3::line
            :data="$data"
            :options="['plugins' => ['legend' => ['display' => false]]]"
            :height="320"
            aria-label="Revenue over time"
            :legend="false"
            :responsive="false"
            :maintain-aspect-ratio="true"
            class="max-w-2xl"
        />
        BLADE, [
        'data' => ['labels' => ['A'], 'datasets' => [['data' => [1]]]],
    ]);

    $config = charter3ConfigFrom($html);

    expect($config['options'])->toEqual(['plugins' => ['legend' => ['display' => false]]])
        ->and($config['legend'])->toBeFalse()
        ->and($config['responsive'])->toBeFalse()
        ->and($config['maintainAspectRatio'])->toBeTrue();

    expect($html)->toContain('style="height: 320px"')
        ->toContain('aria-label="Revenue over time"')
        ->toContain('max-w-2xl')
        ->toContain('rounded-xl');
});

it('passes the configured palette to the chart', function () {
    config(['charter3.palette' => ['#111111', '#222222']]);

    $html = (string) $this->blade('<x-charter3::line :data="$data" />', [
        'data' => ['labels' => ['A'], 'datasets' => [['data' => [1]]]],
    ]);

    expect(charter3ConfigFrom($html)['palette'])->toBe(['#111111', '#222222']);
});

it('escapes chart data safely inside the configuration attribute', function () {
    $label = '</script><script>alert("xss")</script>&';

    $html = (string) $this->blade('<x-charter3::line :data="$data" />', [
        'data' => ['labels' => [$label], 'datasets' => [['data' => [1]]]],
    ]);

    expect($html)->not->toContain('</script>')
        ->not->toContain('<script>alert("xss")</script>')
        ->and(charter3ConfigFrom($html)['data']['labels'][0])->toBe($label);
});
