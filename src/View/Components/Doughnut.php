<?php

declare(strict_types=1);

namespace Charter3\Charter3\View\Components;

class Doughnut extends Chart
{
    protected function defaultType(): string
    {
        return 'doughnut';
    }
}
