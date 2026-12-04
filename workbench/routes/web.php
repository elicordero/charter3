<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/charts', fn () => view()->file(__DIR__.'/../resources/views/charts.blade.php'))
    ->name('workbench.charts');
