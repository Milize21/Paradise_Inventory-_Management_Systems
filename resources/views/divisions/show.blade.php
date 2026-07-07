<x-app-layout :title="'Divisi ' . $division->name">
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('divisions.index') }}" class="text-muted-foreground hover:text-foreground" title="{{ __('Kembali ke Pilih Divisi') }}">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <h2 class="font-semibold text-xl text-foreground leading-tight">
                {{ __('Inventaris Divisi') }}: {{ $division->name }}
            </h2>
        </div>
    </x-slot>

    @php
        $companies = \App\Models\Company::where('is_active', true)->orderBy('name')->get(['id', 'name', 'logo_path']);
        $activeCompanyId = request()->integer('company') ?: null;
    @endphp

    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <!-- Filter Perusahaan (chips) -->
            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('divisions.show', $division) }}"
                    class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-sm font-medium transition-colors {{ $activeCompanyId === null ? 'border-primary bg-accent/50 text-accent-foreground' : 'border-input bg-background hover:bg-muted' }}"
                >
                    {{ __('Semua Perusahaan') }}
                </a>
                @foreach ($companies as $company)
                    <a
                        href="{{ route('divisions.show', [$division, 'company' => $company->id]) }}"
                        class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-sm font-medium transition-colors {{ $activeCompanyId === $company->id ? 'border-primary bg-accent/50 text-accent-foreground' : 'border-input bg-background hover:bg-muted' }}"
                    >
                        @if ($company->logo_path)
                            <img src="{{ asset($company->logo_path) }}" alt="{{ $company->name }}" class="w-5 h-5 object-contain rounded-sm" />
                        @endif
                        {{ $company->name }}
                    </a>
                @endforeach
            </div>

            <livewire:products.product-table :division-id="$division->id" :company-id="$activeCompanyId" />
        </div>
    </div>

    <livewire:products.product-form />
    <livewire:products.product-detail />
    <livewire:stock-movements.stock-movement-form />
</x-app-layout>
