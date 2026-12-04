@php
    $hasHeader = $title || $description || isset($header) || isset($actions);
@endphp

<div
    {{ $attributes->class([
        'charter3-chart relative w-full rounded-xl border border-zinc-200 bg-white text-zinc-800 shadow-xs',
        'dark:border-white/10 dark:bg-white/10 dark:text-white',
    ]) }}
    data-charter3-chart
    data-charter3-config="{{ $configPayload }}"
>
    @if ($hasHeader)
        <div class="flex items-start justify-between gap-4 px-6 pt-6">
            <div class="min-w-0">
                @isset($header)
                    {{ $header }}
                @else
                    @if ($title)
                        <h3 class="text-sm font-medium text-zinc-800 dark:text-white">{{ $title }}</h3>
                    @endif

                    @if ($description)
                        <p class="mt-1 text-sm text-zinc-500 dark:text-white/70">{{ $description }}</p>
                    @endif
                @endisset
            </div>

            @isset($actions)
                <div class="flex shrink-0 items-center gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif

    <div class="p-6">
        <div class="relative w-full" style="height: {{ $chartHeight }}">
            <canvas
                data-charter3-canvas
                role="img"
                aria-label="{{ $label }}"
                class="block h-full w-full"
            >{{ $label }}</canvas>
        </div>
    </div>

    @isset($footer)
        <div class="border-t border-zinc-200 px-6 py-4 dark:border-white/10">
            {{ $footer }}
        </div>
    @endisset
</div>
