<x-filament-panels::page>
    <style>
        .ga-toolbar { display:flex; flex-wrap:wrap; align-items:flex-end; gap:1rem; }
        .ga-field { display:flex; flex-direction:column; gap:.375rem; min-width:12rem; }
        .ga-field > .ga-label { font-size:.75rem; font-weight:600; letter-spacing:.03em; text-transform:uppercase; color:var(--gray-500, #6b7280); }
        .ga-grid { display:grid; gap:1.5rem; grid-template-columns:1fr; }
        @media (min-width:1024px) {
            .ga-grid--2 { grid-template-columns:1fr 1fr; }
            .ga-grid--charts { grid-template-columns:2fr 1fr; }
        }
    </style>

    {{-- Filter toolbar: site switcher + date range (native Filament inputs) --}}
    <x-filament::section>
        <div class="ga-toolbar">
            @if (count($this->getSiteOptions()) > 1)
                <label class="ga-field">
                    <span class="ga-label">Site</span>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="site">
                            @foreach ($this->getSiteOptions() as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </label>
            @endif

            <label class="ga-field">
                <span class="ga-label">Range</span>
                <x-filament::input.wrapper>
                    <x-filament::input.select wire:model.live="range">
                        @foreach ($this->getRangeOptions() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </label>

            @if ($range === 'custom')
                <label class="ga-field">
                    <span class="ga-label">From</span>
                    <x-filament::input.wrapper>
                        <x-filament::input type="date" wire:model.live="customFrom" />
                    </x-filament::input.wrapper>
                </label>
                <label class="ga-field">
                    <span class="ga-label">To</span>
                    <x-filament::input.wrapper>
                        <x-filament::input type="date" wire:model.live="customTo" />
                    </x-filament::input.wrapper>
                </label>
            @endif
        </div>
    </x-filament::section>

    @php($props = $this->widgetProps())

    {{-- Summary tiles --}}
    @livewire(
        \SolutionForest\FilamentGoAccess\Filament\Widgets\SummaryStatsWidget::class,
        $props,
        key($this->widgetKey('summary'))
    )

    {{-- Charts: two per row --}}
    <div class="ga-grid ga-grid--charts">
        @livewire(
            \SolutionForest\FilamentGoAccess\Filament\Widgets\VisitorsChartWidget::class,
            $props,
            key($this->widgetKey('visitors'))
        )
        @livewire(
            \SolutionForest\FilamentGoAccess\Filament\Widgets\StatusCodesChartWidget::class,
            $props,
            key($this->widgetKey('status'))
        )
    </div>

    {{-- Tables: two per row --}}
    <div class="ga-grid ga-grid--2">
        @foreach ([
            \SolutionForest\FilamentGoAccess\Filament\Widgets\TopRequestsWidget::class => 'requests',
            \SolutionForest\FilamentGoAccess\Filament\Widgets\NotFoundWidget::class => 'notfound',
            \SolutionForest\FilamentGoAccess\Filament\Widgets\TopHostsWidget::class => 'hosts',
            \SolutionForest\FilamentGoAccess\Filament\Widgets\ReferrersWidget::class => 'referrers',
            \SolutionForest\FilamentGoAccess\Filament\Widgets\BrowsersWidget::class => 'browsers',
            \SolutionForest\FilamentGoAccess\Filament\Widgets\OperatingSystemsWidget::class => 'os',
        ] as $widget => $slug)
            @livewire($widget, $props, key($this->widgetKey($slug)))
        @endforeach
    </div>
</x-filament-panels::page>
