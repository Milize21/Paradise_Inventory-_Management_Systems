<x-app-layout title="Recycle Bin">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-foreground leading-tight">
            {{ __('Recycle Bin') }}
            <span class="text-muted-foreground text-base font-normal">— barang terhapus, bisa dipulihkan</span>
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <div class="rounded-lg border border-input bg-background p-5">
                @if ($products->isEmpty())
                    <p class="text-sm text-muted-foreground">Recycle Bin kosong — tidak ada barang terhapus.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-muted-foreground border-b border-border">
                                    <th class="pb-2 font-medium">SKU</th>
                                    <th class="pb-2 font-medium">Nama Barang</th>
                                    <th class="pb-2 font-medium">Perusahaan</th>
                                    <th class="pb-2 font-medium">Divisi</th>
                                    <th class="pb-2 font-medium text-center">Sisa Stok</th>
                                    <th class="pb-2 font-medium">Dihapus Pada</th>
                                    <th class="pb-2 font-medium text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    <tr class="border-b border-border/50 last:border-0">
                                        <td class="py-2 font-mono text-xs">{{ $product->sku }}</td>
                                        <td class="py-2">{{ $product->name }}</td>
                                        <td class="py-2">{{ $product->company->name ?? '-' }}</td>
                                        <td class="py-2">{{ $product->division->name ?? '-' }}</td>
                                        <td class="py-2 text-center">{{ $product->quantity }}</td>
                                        <td class="py-2">{{ $product->deleted_at->format('d/m/Y H:i') }}</td>
                                        <td class="py-2 text-center">
                                            <form method="POST" action="{{ route('trash.restore', $product->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <x-primary-button type="submit">
                                                    <x-heroicon-o-arrow-uturn-left class="w-4 h-4 mr-2" />
                                                    Pulihkan
                                                </x-primary-button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
