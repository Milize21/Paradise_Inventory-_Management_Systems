<x-app-layout title="Pilih Divisi">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-foreground leading-tight">
            {{ __('Pilih Divisi') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach (\App\Models\Division::where('is_active', true)
                    ->when(! auth()->user()->isAdmin(), fn ($q) => $q->where('id', auth()->user()->division_id))
                    ->withCount('products')->orderBy('name')->get() as $division)
                    <a
                        href="{{ route('divisions.show', $division) }}"
                        class="group block rounded-lg border border-input bg-background p-6 hover:border-primary hover:shadow-md transition"
                    >
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-foreground group-hover:text-primary">
                                    {{ $division->name }}
                                </h3>
                                <p class="mt-1 text-sm text-muted-foreground">
                                    {{ $division->products_count }} {{ __('barang') }}
                                </p>
                            </div>
                            <x-heroicon-o-chevron-right class="w-5 h-5 text-muted-foreground group-hover:text-primary" />
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
