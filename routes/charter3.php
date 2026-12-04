<?php

declare(strict_types=1);

use Charter3\Charter3\Http\Controllers\AssetController;
use Illuminate\Support\Facades\Route;

Route::get('charter3/charter3.js', AssetController::class)->name('charter3.assets.script');
