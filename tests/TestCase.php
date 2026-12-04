<?php

declare(strict_types=1);

namespace Charter3\Charter3\Tests;

use Charter3\Charter3\Charter3ServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            Charter3ServiceProvider::class,
        ];
    }
}
