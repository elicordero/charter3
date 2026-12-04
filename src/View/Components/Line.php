<?php

declare(strict_types=1);

namespace Charter3\Charter3\View\Components;

class Line extends Chart
{
    protected function defaultType(): string
    {
        return 'line';
    }
}
