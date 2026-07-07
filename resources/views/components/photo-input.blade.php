{{-- Input foto mobile-friendly: tombol kamera langsung + galeri/file manager.
     Dua input tersembunyi share wire:model yang sama — capture="environment"
     membuka kamera belakang langsung di HP; tanpa capture = galeri/file manager. --}}
@props(['id'])

<div class="flex flex-col sm:flex-row gap-2">
    <input
        type="file"
        accept="image/*"
        capture="environment"
        class="hidden"
        id="{{ $id }}_camera"
        {{ $attributes->whereStartsWith('wire:model') }}
    >
    <input
        type="file"
        accept="image/*"
        class="hidden"
        id="{{ $id }}"
        {{ $attributes->whereStartsWith('wire:model') }}
    >

    <button
        type="button"
        onclick="document.getElementById('{{ $id }}_camera').click()"
        class="inline-flex flex-1 min-h-[44px] items-center justify-center gap-2 rounded-md border border-input bg-background px-4 py-2 text-sm font-medium text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
    >
        <x-heroicon-o-camera class="w-5 h-5" />
        Ambil Foto
    </button>
    <button
        type="button"
        onclick="document.getElementById('{{ $id }}').click()"
        class="inline-flex flex-1 min-h-[44px] items-center justify-center gap-2 rounded-md border border-input bg-background px-4 py-2 text-sm font-medium text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
    >
        <x-heroicon-o-photo class="w-5 h-5" />
        Galeri / File
    </button>
</div>
