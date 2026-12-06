(() => {
    'use strict';

    if (window.Charter3) {
        window.Charter3.refresh();

        return;
    }

    const RADIAL_TYPES = ['doughnut', 'pie', 'polarArea'];
    const POINT_TYPES = ['scatter', 'bubble'];
    const FALLBACK_PALETTE = [
        '#2563eb',
        '#8b5cf6',
        '#10b981',
        '#f59e0b',
        '#ef4444',
        '#06b6d4',
        '#d946ef',
        '#84cc16',
    ];

    const instances = new WeakMap();
    const known = new Set();

    let probe;
    let frame;
    let themeDark = null;
    let themeObserver;
    let domObserver;
    let livewireRegistered = false;
    let warnedAboutChartJs = false;

    function isDark() {
        return document.documentElement.classList.contains('dark');
    }

    function css(name, fallback) {
        const value = getComputedStyle(document.documentElement).getPropertyValue(name).trim();

        return value || fallback;
    }

    function resolveColor(value, depth = 0) {
        if (typeof value !== 'string' || depth > 8) {
            return value;
        }

        const match = /^var\(\s*(--[\w-]+)\s*(?:,\s*([\s\S]+))?\)$/.exec(value.trim());

        if (!match) {
            return value.trim();
        }

        const computed = getComputedStyle(document.documentElement).getPropertyValue(match[1]).trim();

        if (computed) {
            return resolveColor(computed, depth + 1);
        }

        return match[2] ? resolveColor(match[2].trim(), depth + 1) : '';
    }

    function withAlpha(value, alpha) {
        const color = resolveColor(value);

        if (!color) {
            return `rgba(37, 99, 235, ${alpha})`;
        }

        const hex = /^#([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(color);

        if (hex) {
            let digits = hex[1];

            if (digits.length === 3) {
                digits = digits.split('').map((digit) => digit + digit).join('');
            }

            const number = parseInt(digits, 16);

            return `rgba(${(number >> 16) & 255}, ${(number >> 8) & 255}, ${number & 255}, ${alpha})`;
        }

        if (/^rgba?\(/i.test(color)) {
            const channels = color.match(/[\d.]+/g);

            if (channels && channels.length >= 3) {
                return `rgba(${channels[0]}, ${channels[1]}, ${channels[2]}, ${alpha})`;
            }
        }

        try {
            probe = probe || document.createElement('canvas').getContext('2d');
            probe.fillStyle = '#010203';
            probe.fillStyle = color;

            if (probe.fillStyle === '#010203') {
                return color;
            }

            probe.clearRect(0, 0, 1, 1);
            probe.fillRect(0, 0, 1, 1);

            const [red, green, blue] = probe.getImageData(0, 0, 1, 1).data;

            return `rgba(${red}, ${green}, ${blue}, ${alpha})`;
        } catch (error) {
            return color;
        }
    }

    function buildTheme(wrapper) {
        const dark = isDark();
        const styles = getComputedStyle(wrapper);

        return {
            dark,
            font: styles.fontFamily || 'Inter, ui-sans-serif, system-ui, sans-serif',
            text: resolveColor(dark ? css('--color-white', '#ffffff') : css('--color-zinc-800', '#27272a')),
            muted: resolveColor(dark ? css('--color-zinc-400', '#a1a1aa') : css('--color-zinc-500', '#71717a')),
            surface: dark ? resolveColor(css('--color-zinc-900', '#18181b')) : '#ffffff',
            grid: dark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(24, 24, 27, 0.07)',
            tooltip: dark ? '#18181b' : '#ffffff',
            tooltipBorder: dark ? 'rgba(255, 255, 255, 0.12)' : 'rgba(24, 24, 27, 0.10)',
        };
    }

    function paletteFor(config) {
        const configured = Array.isArray(config.palette) ? config.palette : [];
        const colors = configured.map((color) => resolveColor(color)).filter(Boolean);

        return colors.length ? colors : FALLBACK_PALETTE;
    }

    function merge(base, override) {
        if (!override || typeof override !== 'object' || Array.isArray(override)) {
            return base;
        }

        const result = { ...base };

        Object.keys(override).forEach((key) => {
            const value = override[key];
            const current = result[key];

            result[key] = value
                && typeof value === 'object'
                && !Array.isArray(value)
                && current
                && typeof current === 'object'
                && !Array.isArray(current)
                ? merge(current, value)
                : value;
        });

        return result;
    }

    function baseOptions(config, theme) {
        const type = config.type;
        const radial = RADIAL_TYPES.includes(type);
        const radar = type === 'radar';
        const polar = type === 'polarArea';
        const point = POINT_TYPES.includes(type);
        const bar = type === 'bar';

        const options = {
            responsive: config.responsive !== false,
            maintainAspectRatio: config.maintainAspectRatio === true,
            animation: { duration: 400 },
            interaction: {
                mode: radial || point ? 'nearest' : 'index',
                intersect: polar || point,
            },
            layout: { padding: { top: 4, right: 4, bottom: 0, left: 4 } },
            plugins: {
                legend: {
                    display: config.legend !== false,
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        boxWidth: 8,
                        boxHeight: 8,
                        padding: 16,
                        color: theme.muted,
                        font: { family: theme.font, size: 12 },
                    },
                },
                tooltip: {
                    backgroundColor: theme.tooltip,
                    titleColor: theme.text,
                    bodyColor: theme.text,
                    borderColor: theme.tooltipBorder,
                    borderWidth: 1,
                    padding: 12,
                    cornerRadius: 8,
                    boxPadding: 4,
                    usePointStyle: true,
                    titleFont: { family: theme.font, size: 12, weight: '500' },
                    bodyFont: { family: theme.font, size: 12 },
                },
            },
        };

        if (type === 'doughnut') {
            options.cutout = '68%';
        }

        if (radar || polar) {
            options.scales = {
                r: {
                    angleLines: { color: theme.grid },
                    grid: { color: theme.grid },
                    pointLabels: { color: theme.text, font: { family: theme.font, size: 12 } },
                    ticks: { color: theme.muted, backdropColor: 'transparent', font: { family: theme.font, size: 11 } },
                },
            };
        } else if (!radial) {
            options.scales = {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: {
                        color: theme.muted,
                        font: { family: theme.font, size: 12 },
                        maxRotation: 0,
                        autoSkipPadding: 16,
                    },
                },
                y: {
                    beginAtZero: bar,
                    grid: { color: theme.grid, drawTicks: false },
                    border: { display: false },
                    ticks: {
                        color: theme.muted,
                        padding: 8,
                        font: { family: theme.font, size: 12 },
                    },
                },
            };
        }

        return options;
    }

    function normalizeData(config, theme) {
        const type = config.type;
        const source = config.data && typeof config.data === 'object' && !Array.isArray(config.data)
            ? config.data
            : {};
        const datasets = Array.isArray(source.datasets) ? source.datasets : [];
        const radial = RADIAL_TYPES.includes(type);
        const lineLike = type === 'line' || type === 'radar';
        const pointLike = POINT_TYPES.includes(type);
        const bar = type === 'bar';
        const colors = paletteFor(config);
        const area = type === 'line' && datasets.some((dataset) => dataset && dataset.fill);

        const data = { ...source };

        if (Array.isArray(source.labels)) {
            data.labels = source.labels.slice();
        }

        data.datasets = datasets.map((dataset, index) => {
            if (!dataset || typeof dataset !== 'object') {
                return dataset;
            }

            const prepared = { ...dataset };
            const color = colors[index % colors.length];

            if (radial) {
                const offset = index * 2;
                const slices = colors.map((_, sliceIndex) => colors[(sliceIndex + offset) % colors.length]);

                prepared.backgroundColor = prepared.backgroundColor || slices;
                prepared.borderColor = prepared.borderColor || theme.surface;
                prepared.borderWidth = prepared.borderWidth ?? 0;
                prepared.spacing = prepared.spacing ?? 2;
                prepared.hoverOffset = prepared.hoverOffset ?? 4;

                return prepared;
            }

            if (bar) {
                prepared.backgroundColor = prepared.backgroundColor || color;
                prepared.borderColor = prepared.borderColor || color;
                prepared.borderRadius = prepared.borderRadius ?? 6;
                prepared.borderSkipped = prepared.borderSkipped ?? false;
                prepared.maxBarThickness = prepared.maxBarThickness ?? 48;

                return prepared;
            }

            if (pointLike) {
                prepared.backgroundColor = prepared.backgroundColor || color;
                prepared.borderColor = prepared.borderColor || color;

                return prepared;
            }

            if (lineLike) {
                const filled = area ? prepared.fill !== false : prepared.fill === true;

                prepared.borderColor = prepared.borderColor || color;
                prepared.borderWidth = prepared.borderWidth ?? 2;
                prepared.backgroundColor = prepared.backgroundColor
                    || (filled ? withAlpha(color, 0.16) : color);

                if (type === 'line') {
                    prepared.tension = prepared.tension ?? 0.35;
                }

                prepared.pointRadius = prepared.pointRadius ?? 0;
                prepared.pointHoverRadius = prepared.pointHoverRadius ?? 4;
                prepared.pointBackgroundColor = prepared.pointBackgroundColor || color;
                prepared.pointBorderColor = prepared.pointBorderColor || color;
            }

            return prepared;
        });

        return data;
    }

    function decodeConfig(value) {
        const binary = atob(value);
        const bytes = Uint8Array.from(binary, (character) => character.charCodeAt(0));

        return new TextDecoder().decode(bytes);
    }

    function parseConfig(wrapper) {
        const raw = wrapper.getAttribute('data-charter3-config');

        if (!raw) {
            return null;
        }

        try {
            return { raw, config: JSON.parse(decodeConfig(raw)) };
        } catch (error) {
            console.warn('[Charter3] Invalid chart configuration.', error, wrapper);

            return null;
        }
    }

    function warnIfChartJsIsMissing() {
        if (window.Chart || warnedAboutChartJs) {
            return false;
        }

        warnedAboutChartJs = true;
        console.warn('[Charter3] Chart.js is not loaded. Add <x-charter3::scripts /> to your layout.');

        return true;
    }

    function hydrate(wrapper) {
        if (!wrapper.isConnected) {
            return;
        }

        const canvas = wrapper.querySelector('[data-charter3-canvas]');
        const parsed = parseConfig(wrapper);

        if (!canvas || !parsed || warnIfChartJsIsMissing()) {
            return;
        }

        const { raw, config } = parsed;
        const theme = buildTheme(wrapper);
        const type = typeof config.type === 'string' && config.type !== '' ? config.type : 'line';
        const signature = `${raw}|${theme.dark}`;
        const existing = instances.get(wrapper);

        // Livewire morphs remove attributes missing from the server markup, including the
        // canvas size Chart.js writes. resize() + draw() restores the bitmap and transform.
        const reusable = existing
            && existing.canvas === canvas
            && existing.type === type
            && existing.theme === theme.dark;

        if (reusable && (!canvas.hasAttribute('width') || !canvas.hasAttribute('height'))) {
            existing.chart.resize();
            existing.chart.draw();
        }

        if (reusable && canvas.hasAttribute('width') && canvas.hasAttribute('height')) {
            if (existing.signature === signature) {
                return;
            }

            const data = normalizeData(config, theme);
            const options = merge(baseOptions(config, theme), config.options);

            existing.chart.data = data;
            existing.chart.options = options;
            existing.chart.update();
            existing.signature = signature;

            return;
        }

        if (existing) {
            destroy(wrapper);
        }

        const data = normalizeData(config, theme);
        const options = merge(baseOptions(config, theme), config.options);
        const chart = new window.Chart(canvas.getContext('2d'), { type, data, options });

        instances.set(wrapper, { chart, canvas, type, signature, theme: theme.dark });
        known.add(wrapper);
    }

    function destroy(wrapper) {
        const existing = instances.get(wrapper);

        if (existing) {
            try {
                existing.chart.destroy();
            } catch (error) {
                // The canvas may already have been detached by Livewire.
            }

            instances.delete(wrapper);
        }

        known.delete(wrapper);
    }

    function refresh() {
        document.querySelectorAll('[data-charter3-chart]').forEach(hydrate);

        known.forEach((wrapper) => {
            if (!wrapper.isConnected) {
                destroy(wrapper);
            }
        });
    }

    function schedule() {
        if (frame) {
            return;
        }

        frame = requestAnimationFrame(() => {
            frame = null;
            refresh();
        });
    }

    function observeDom() {
        if (domObserver) {
            return;
        }

        domObserver = new MutationObserver((mutations) => {
            const relevant = mutations.some((mutation) => {
                if (mutation.type === 'childList' || mutation.type === 'attributes') {
                    return true;
                }

                return mutation.target.parentElement
                    && mutation.target.parentElement.closest
                    && mutation.target.parentElement.closest('[data-charter3-chart]');
            });

            if (relevant) {
                schedule();
            }
        });

        domObserver.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['data-charter3-config', 'width', 'height'],
            childList: true,
            characterData: true,
            subtree: true,
        });
    }

    function observeTheme() {
        if (themeObserver) {
            return;
        }

        themeObserver = new MutationObserver(() => {
            if (isDark() !== themeDark) {
                themeDark = isDark();
                schedule();
            }
        });

        themeObserver.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['class'],
        });
    }

    function registerLivewire() {
        if (livewireRegistered || !window.Livewire) {
            return;
        }

        livewireRegistered = true;

        ['morphed', 'morph.removed'].forEach((hook) => {
            try {
                window.Livewire.hook(hook, schedule);
            } catch (error) {
                // Livewire is not installed or the hook is unavailable.
            }
        });

        document.addEventListener('livewire:navigated', () => {
            themeDark = isDark();
            schedule();
        });
    }

    function start() {
        themeDark = isDark();
        refresh();
        registerLivewire();
        observeDom();
        observeTheme();

        if (!window.Chart) {
            window.addEventListener('load', refresh, { once: true });
        }
    }

    function getInstance(element) {
        const wrapper = element && element.closest
            ? element.closest('[data-charter3-chart]')
            : null;
        const instance = wrapper ? instances.get(wrapper) : null;

        return instance ? instance.chart : null;
    }

    window.Charter3 = {
        init: refresh,
        refresh,
        destroy,
        getInstance,
    };

    document.addEventListener('livewire:init', registerLivewire);

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start, { once: true });
    } else {
        start();
    }
})();
