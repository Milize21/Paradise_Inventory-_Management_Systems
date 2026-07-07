<x-app-layout title="Riwayat Barang">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-foreground leading-tight">
            {{ __('Riwayat Barang Masuk / Keluar') }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <livewire:stock-movements.stock-movement-table />
        </div>
    </div>
</x-app-layout>
