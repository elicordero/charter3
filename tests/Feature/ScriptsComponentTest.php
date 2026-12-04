<?php

declare(strict_types=1);

it('renders chart.js and the package bootstrap', function () {
    config([
        'charter3.chartjs.url' => 'https://cdn.example.test/chart.js',
        'charter3.chartjs.integrity' => 'sha256-example',
    ]);

    $html = (string) $this->blade('<x-charter3::scripts />');

    expect($html)->toContain('https://cdn.example.test/chart.js')
        ->toContain('integrity="sha256-example"')
        ->toContain('crossorigin="anonymous"')
        ->toContain('data-charter3-chartjs')
        ->toContain('data-charter3-bootstrap')
        ->toContain('charter3/charter3.js');
});

it('renders the scripts only once', function () {
    $html = (string) $this->blade('<div><x-charter3::scripts /><x-charter3::scripts /></div>');

    expect(substr_count($html, 'data-charter3-chartjs'))->toBe(1)
        ->and(substr_count($html, 'data-charter3-bootstrap'))->toBe(1);
});

it('can skip chart.js when the application provides it', function () {
    config(['charter3.chartjs.url' => null]);

    $html = (string) $this->blade('<x-charter3::scripts />');

    expect($html)->not->toContain('data-charter3-chartjs')
        ->and($html)->toContain('data-charter3-bootstrap');
});
