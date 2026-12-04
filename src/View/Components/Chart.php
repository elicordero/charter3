<?php

declare(strict_types=1);

namespace Charter3\Charter3\View\Components;

use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Chart extends Component
{
    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $options
     */
    public function __construct(
        public array $data = [],
        public array $options = [],
        public ?string $type = null,
        public ?string $title = null,
        public ?string $description = null,
        public string|int|null $height = null,
        public ?string $ariaLabel = null,
        public bool $legend = true,
        public bool $responsive = true,
        public bool $maintainAspectRatio = false,
    ) {}

    /**
     * The Chart.js chart type used when the component does not set one.
     */
    protected function defaultType(): string
    {
        return 'line';
    }

    public function render(): View
    {
        $type = $this->type ?: $this->defaultType();
        $data = $this->data;

        if ($type === 'area') {
            $type = 'line';

            $data['datasets'] = array_map(function (mixed $dataset): mixed {
                if (is_array($dataset) && ! array_key_exists('fill', $dataset)) {
                    $dataset['fill'] = true;
                }

                return $dataset;
            }, is_array($data['datasets'] ?? null) ? $data['datasets'] : []);
        }

        $palette = config('charter3.palette', []);
        $palette = is_array($palette) ? array_values(array_filter($palette, is_string(...))) : [];

        $config = [
            'type' => $type,
            'data' => $data,
            'options' => (object) $this->options,
            'palette' => $palette,
            'legend' => $this->legend,
            'responsive' => $this->responsive,
            'maintainAspectRatio' => $this->maintainAspectRatio,
        ];

        $factory = app(Factory::class);

        /** @var view-string $view */
        $view = 'charter3::components.chart';

        return $factory->make($view, [
            'configPayload' => base64_encode(json_encode(
                $config,
                JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT,
            )),
            'chartHeight' => $this->chartHeight(),
            'label' => $this->ariaLabel ?: $this->title ?: 'Chart',
        ]);
    }

    private function chartHeight(): string
    {
        $height = $this->height ?? config('charter3.height', '20rem');
        $height = is_scalar($height) ? (string) $height : '';

        if ($height === '') {
            return '20rem';
        }

        return is_numeric($height) ? $height.'px' : $height;
    }
}
