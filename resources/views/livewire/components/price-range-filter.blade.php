<div class="mb-3">
    <div class="form-floating">
        <div class="form-control" style="height: auto; min-height: 50px; padding: 8px 12px;">
            <div class="d-flex justify-content-between align-items-center w-100">
                <span></span>
                <div class="d-flex align-items-center gap-1">
                    <span class="text-primary fw-semibold">{{ $currency }}{{ number_format($selectedMin, 0) }}</span>
                    <span class="text-secondary">—</span>
                    <span class="text-primary fw-semibold">{{ $currency }}{{ number_format($selectedMax, 0) }}</span>
                </div>
            </div>

            <div wire:ignore class="mt-1">
                <div id="price-range-{{ $name }}" class="price-range-slider"></div>
            </div>
        </div>
        <label for="{{ $name }}">{{ $label }}</label>
    </div>
</div>

@push("styles")
<style>
    .price-range-slider .noUi-target {
        height: 4px;
        border: none;
        background: #e9ecef;
        border-radius: 10px;
        box-shadow: none;
        margin: 0 8px;
    }

    .price-range-slider .noUi-connect {
        background: var(--tblr-primary);
    }

    .price-range-slider .noUi-handle {
        width: 18px;
        height: 18px;
        top: -7px;
        border-radius: 50%;
        background: #fff;
        border: 2px solid var(--tblr-primary);
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        cursor: pointer;
        right: -9px;
        position: absolute;
    }

    .price-range-slider .noUi-handle:before,
    .price-range-slider .noUi-handle:after {
        display: none;
    }

    .price-range-slider .noUi-handle:hover {
        transform: scale(1.15);
    }

    .price-range-slider .noUi-handle:active {
        transform: scale(1.25);
    }

    /* Tooltip styles */
    .noUi-tooltip-hover {
        position: absolute;
        background: var(--tblr-primary);
        color: #fff;
        font-size: 10px;
        font-weight: 600;
        padding: 3px 6px;
        border-radius: 4px;
        white-space: nowrap;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        margin-bottom: 8px;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.2s ease;
        z-index: 1000;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        line-height: 1;
    }

    .noUi-tooltip-hover:after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border-width: 4px 4px 0 4px;
        border-style: solid;
        border-color: var(--tblr-primary) transparent transparent transparent;
    }

    .price-range-slider .noUi-handle:hover .noUi-tooltip-hover {
        opacity: 1;
    }

    /* Dark mode support */
    [data-bs-theme="dark"] .price-range-slider .noUi-target {
        background: rgba(255, 255, 255, 0.1);
    }

    [data-bs-theme="dark"] .price-range-slider .noUi-handle {
        background: var(--tblr-dark);
        border-color: var(--tblr-primary);
    }

    [data-bs-theme="dark"] .noUi-tooltip-hover {
        background: var(--tblr-primary);
    }

    [data-bs-theme="dark"] .noUi-tooltip-hover:after {
        border-color: var(--tblr-primary) transparent transparent transparent;
    }
</style>
@endpush

@push("scripts")
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slider = document.getElementById('price-range-{{ $name }}');
        if (!slider) return;

        noUiSlider.create(slider, {
            start: [{{ $selectedMin }}, {{ $selectedMax }}],
            connect: true,
            step: {{ $step }},
            behaviour: 'tap-drag',
            range: {
                'min': {{ $min }},
                'max': {{ $max }}
            },
            format: {
                to: value => Math.round(value),
                from: value => Number(value)
            }
        });

        let updatingFromLivewire = false;

        // Add tooltips to handles
        const addTooltips = () => {
            const handles = slider.querySelectorAll('.noUi-handle');
            handles.forEach((handle) => {
                if (!handle.querySelector('.noUi-tooltip-hover')) {
                    const tooltip = document.createElement('div');
                    tooltip.classList.add('noUi-tooltip-hover');
                    handle.appendChild(tooltip);
                }
            });
        };

        // Add tooltips after a short delay
        setTimeout(addTooltips, 50);

        slider.noUiSlider.on('update', function(values) {
            if (updatingFromLivewire) return;

            const minVal = parseInt(values[0]);
            const maxVal = parseInt(values[1]);

            const container = slider.closest('.form-control');
            if (container) {
                const priceElements = container.querySelectorAll('.text-primary.fw-semibold');
                if (priceElements.length >= 2) {
                    priceElements[0].textContent = '{{ $currency }}' + minVal.toLocaleString();
                    priceElements[1].textContent = '{{ $currency }}' + maxVal.toLocaleString();
                }
            }

            // Update tooltips
            const handles = slider.querySelectorAll('.noUi-handle');
            if (handles.length >= 2) {
                if (!handles[0].querySelector('.noUi-tooltip-hover')) {
                    addTooltips();
                }

                const tooltip0 = handles[0].querySelector('.noUi-tooltip-hover');
                const tooltip1 = handles[1].querySelector('.noUi-tooltip-hover');

                if (tooltip0) {
                    tooltip0.textContent = '{{ $currency }}' + minVal.toLocaleString();
                }
                if (tooltip1) {
                    tooltip1.textContent = '{{ $currency }}' + maxVal.toLocaleString();
                }
            }
        });

        slider.noUiSlider.on('end', function(values) {
            @this.set('selectedMin', parseInt(values[0]));
            @this.set('selectedMax', parseInt(values[1]));
        });

        // Listen for Livewire events - FIXED: Livewire v3 uses $on instead of on
        Livewire.on('priceRangeChanged', (min, max) => {
            if (!slider.noUiSlider) return;
            updatingFromLivewire = true;

            const current = slider.noUiSlider.get();
            if (parseInt(current[0]) !== parseInt(min) ||
                parseInt(current[1]) !== parseInt(max)) {
                slider.noUiSlider.set([min, max]);
            }

            setTimeout(() => updatingFromLivewire = false, 100);
        });

        Livewire.on('clearPriceRange', () => {
            if (!slider.noUiSlider) return;
            updatingFromLivewire = true;
            slider.noUiSlider.set([{{ $min }}, {{ $max }}]);
            setTimeout(() => updatingFromLivewire = false, 100);
        });
    });
</script>
@endpush
