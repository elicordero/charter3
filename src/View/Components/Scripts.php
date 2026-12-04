<?php

declare(strict_types=1);

namespace Charter3\Charter3\View\Components;

use Charter3\Charter3\Charter3;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Scripts extends Component
{
    public function render(): View
    {
        $chartJsUrl = config('charter3.chartjs.url');
        $integrity = config('charter3.chartjs.integrity');

        $factory = app(Factory::class);

        /** @var view-string $view */
        $view = 'charter3::components.scripts';

        return $factory->make($view, [
            'chartJsUrl' => is_string($chartJsUrl) && $chartJsUrl !== '' ? $chartJsUrl : null,
            'chartJsIntegrity' => is_string($integrity) && $integrity !== '' ? $integrity : null,
            'charter3ScriptUrl' => app(Charter3::class)->scriptUrl(),
        ]);
    }
}
