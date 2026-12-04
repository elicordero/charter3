<?php

declare(strict_types=1);

use Charter3\Charter3\Charter3;

it('resolves the singleton', function () {
    expect(app(Charter3::class))->toBeInstanceOf(Charter3::class);
});

it('returns the same instance from the container', function () {
    expect(app(Charter3::class))->toBe(app(Charter3::class));
});

it('merges the package config', function () {
    expect(config('charter3.placeholder'))->toBe('default');
});

it('loads the package translations', function () {
    expect(trans('charter3::messages.placeholder'))->toBe('Charter3 placeholder translation.');
});

it('loads the package views', function () {
    expect(view()->exists('charter3::placeholder'))->toBeTrue();
});

it('registers the artisan command', function () {
    $this->artisan('charter3:placeholder')
        ->expectsOutputToContain('Charter3 placeholder command executed.')
        ->assertSuccessful();
});
