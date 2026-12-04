<?php

declare(strict_types=1);

namespace Charter3\Charter3\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Charter3\Charter3\Charter3
 */
class Charter3 extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Charter3\Charter3\Charter3::class;
    }
}
