<x-filament-panels::page>
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Selamat datang, {{ auth()->user()->name }}!</h2>
        <p class="text-gray-600">Nama: {{ auth()->user()->name }}</p>
        <p class="text-gray-600">Role: {{ auth()->user()->getRoleNames()->first() ?? 'Tidak ada role' }}</p>
    </div>

    @if (method_exists($this, 'filtersForm'))
        {{ $this->filtersForm }}
    @endif

    <x-filament-widgets::widgets
        :columns="$this->getColumns()"
        :data="
            [
                ...(property_exists($this, 'filters') ? ['filters' => $this->filters] : []),
                ...$this->getWidgetData(),
            ]
        "
        :widgets="$this->getVisibleWidgets()"
    />
</x-filament-panels::page>