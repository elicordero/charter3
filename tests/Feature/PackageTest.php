<?php

declare(strict_types=1);

use Charter3\Charter3\Charter3;

it('merges the package configuration', function () {
    expect(config('charter3.height'))->toBe('20rem')
        ->and(config('charter3.chartjs.url'))->toBeString()
        ->and(config('charter3.palette'))->toBeArray()->not->toBeEmpty();
});

it('resolves the package singleton', function () {
    expect(app(Charter3::class))->toBe(app(Charter3::class));
});

it('builds a versioned script url', function () {
    $url = app(Charter3::class)->scriptUrl();

    expect($url)->toContain('charter3/charter3.js')
        ->and($url)->toContain('?v=');
});

it('serves the package javascript', function () {
    $response = $this->get(route('charter3.assets.script'));

    $response->assertOk()
        ->assertHeader('content-type', 'application/javascript; charset=UTF-8');

    expect($response->headers->get('cache-control'))
        ->toContain('max-age=31536000')
        ->toContain('immutable');
});

it('loads the package views', function () {
    expect(view()->exists('charter3::components.chart'))->toBeTrue()
        ->and(view()->exists('charter3::components.scripts'))->toBeTrue();
});
