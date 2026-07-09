<x-app-layout title="Dashboard">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-foreground leading-tight">
            {{ __('Dashboard') }}
            @unless (auth()->user()->isAdmin())
                <span class="text-muted-foreground text-base font-normal">— Divisi {{ auth()->user()->division->name ?? '-' }}</span>
            @endunless
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Kartu ringkasan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="rounded-lg border border-input bg-background p-5">
                    <p class="text-sm text-muted-foreground">Total Jenis Barang</p>
                    <p class="mt-1 text-3xl font-bold text-foreground">{{ number_format($stats['total_products'], 0, ',', '.') }}</p>
                </div>
                <div class="rounded-lg border border-input bg-background p-5">
                    <p class="text-sm text-muted-foreground">Total Stok</p>
                    <p class="mt-1 text-3xl font-bold text-foreground">{{ number_format($stats['total_stock'] ?? 0, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-lg border border-input bg-background p-5">
                    <p class="text-sm text-muted-foreground">Barang Stok Habis</p>
                    <p class="mt-1 text-3xl font-bold {{ $stats['empty_stock'] > 0 ? 'text-red-500' : 'text-foreground' }}">{{ number_format($stats['empty_stock'], 0, ',', '.') }}</p>
                </div>
                <div class="rounded-lg border border-input bg-background p-5">
                    <p class="text-sm text-muted-foreground">Pergerakan 30 Hari</p>
                    <p class="mt-1 text-lg font-bold">
                        <span class="text-green-600">{{ number_format($stats['movements_30d']->total_in ?? 0, 0, ',', '.') }} masuk</span>
                        <span class="text-muted-foreground">/</span>
                        <span class="text-orange-600">{{ number_format($stats['movements_30d']->total_out ?? 0, 0, ',', '.') }} keluar</span>
                    </p>
                </div>
            </div>

            <!-- Sorotan: stok habis -->
            @if ($emptyStockProducts->isNotEmpty())
                <div class="rounded-lg border border-red-200 bg-red-50 p-5">
                    <h3 class="font-semibold text-red-700 mb-3 flex items-center gap-2">
                        <x-heroicon-o-exclamation-triangle class="w-5 h-5" />
                        Barang Stok Habis ({{ number_format($emptyStockProducts->count(), 0, ',', '.') }})
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($emptyStockProducts as $product)
                            <span class="inline-flex items-center rounded-full bg-background border border-red-200 px-3 py-1 text-sm text-red-700">
                                {{ $product->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Chart: stok per barang & jumlah barang per kategori -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Sisa stok per barang -->
                <div class="rounded-lg border border-input bg-background p-5">
                    <div class="flex items-baseline justify-between mb-4">
                        <h3 class="font-semibold text-foreground">Sisa Stok per Barang</h3>
                        @if ($stats['total_products'] > $stockPerProduct->count())
                            <span class="text-xs text-muted-foreground">15 stok terbanyak dari {{ number_format($stats['total_products'], 0, ',', '.') }} barang</span>
                        @endif
                    </div>
                    @if ($stockPerProduct->isEmpty())
                        <p class="text-sm text-muted-foreground">Belum ada barang.</p>
                    @else
                        @php $maxQty = max(1, (int) $stockPerProduct->max('quantity')); @endphp
                        <div class="space-y-3">
                            @foreach ($stockPerProduct as $product)
                                <div>
                                    <div class="flex items-center justify-between text-sm mb-1 gap-2">
                                        <span class="text-foreground truncate">{{ $product->name }}</span>
                                        <span class="text-muted-foreground whitespace-nowrap font-medium">
                                            {{ number_format($product->quantity, 0, ',', '.') }} {{ $product->unit->symbol ?? $product->unit->name ?? '' }}
                                        </span>
                                    </div>
                                    <div class="h-2.5 w-full rounded-full bg-muted overflow-hidden">
                                        <div class="h-full rounded-full {{ $product->quantity <= 0 ? 'bg-red-500' : 'bg-primary' }}"
                                             style="width: {{ max(2, (int) round($product->quantity / $maxQty * 100)) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Jumlah jenis barang per kategori -->
                <div class="rounded-lg border border-input bg-background p-5">
                    <h3 class="font-semibold text-foreground mb-4">Jumlah Barang per Kategori</h3>
                    @if ($byCategory->isEmpty())
                        <p class="text-sm text-muted-foreground">Belum ada kategori berisi barang.</p>
                    @else
                        @php $maxCat = max(1, (int) $byCategory->max('products_count')); @endphp
                        <div class="space-y-3">
                            @foreach ($byCategory as $category)
                                <div>
                                    <div class="flex items-center justify-between text-sm mb-1 gap-2">
                                        <span class="text-foreground truncate">{{ $category->name }}</span>
                                        <span class="text-muted-foreground whitespace-nowrap font-medium">{{ number_format($category->products_count, 0, ',', '.') }} jenis</span>
                                    </div>
                                    <div class="h-2.5 w-full rounded-full bg-muted overflow-hidden">
                                        <div class="h-full rounded-full bg-primary"
                                             style="width: {{ max(2, (int) round($category->products_count / $maxCat * 100)) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @if ($byDivision->isNotEmpty())
                <!-- Rekap per Divisi (Admin) -->
                <div class="rounded-lg border border-input bg-background p-5">
                    <h3 class="font-semibold text-foreground mb-4">Rekap per Divisi</h3>
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-muted-foreground border-b border-border">
                                <th class="pb-2 font-medium">Divisi</th>
                                <th class="pb-2 font-medium text-center">Jenis Barang</th>
                                <th class="pb-2 font-medium text-center">Total Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($byDivision as $division)
                                <tr class="border-b border-border/50 last:border-0">
                                    <td class="py-2">
                                        <a href="{{ route('divisions.show', $division) }}" class="text-primary hover:underline">{{ $division->name }}</a>
                                    </td>
                                    <td class="py-2 text-center">{{ number_format($division->products_count, 0, ',', '.') }}</td>
                                    <td class="py-2 text-center">{{ number_format($division->stock_sum ?? 0, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

                <!-- Rekap per Perusahaan -->
                <div class="rounded-lg border border-input bg-background p-5 {{ $byDivision->isEmpty() ? 'lg:col-span-2' : '' }}">
                    <h3 class="font-semibold text-foreground mb-4">Rekap per Perusahaan</h3>
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-muted-foreground border-b border-border">
                                <th class="pb-2 font-medium">Perusahaan</th>
                                <th class="pb-2 font-medium text-center">Jenis Barang</th>
                                <th class="pb-2 font-medium text-center">Total Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($byCompany as $company)
                                <tr class="border-b border-border/50 last:border-0">
                                    <td class="py-2">
                                        <span class="inline-flex items-center gap-2">
                                            @if ($company->logo_path)
                                                <img src="{{ asset($company->logo_path) }}" alt="{{ $company->name }}" class="w-5 h-5 object-contain rounded-sm" />
                                            @endif
                                            {{ $company->name }}
                                        </span>
                                    </td>
                                    <td class="py-2 text-center">{{ number_format($company->products_count, 0, ',', '.') }}</td>
                                    <td class="py-2 text-center">{{ number_format($company->stock_sum ?? 0, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Aktivitas terakhir -->
            <div class="rounded-lg border border-input bg-background p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-foreground">Aktivitas Terakhir</h3>
                    <a href="{{ route('movements.index') }}" class="text-sm text-primary hover:underline">Lihat semua riwayat &rarr;</a>
                </div>
                @if ($recentMovements->isEmpty())
                    <p class="text-sm text-muted-foreground">Belum ada pergerakan barang.</p>
                @else
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-muted-foreground border-b border-border">
                                <th class="pb-2 font-medium">Tanggal</th>
                                <th class="pb-2 font-medium">Barang</th>
                                <th class="pb-2 font-medium text-center">Jenis</th>
                                <th class="pb-2 font-medium text-center">Jumlah</th>
                                <th class="pb-2 font-medium">Dicatat oleh</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentMovements as $movement)
                                <tr class="border-b border-border/50 last:border-0">
                                    <td class="py-2">{{ $movement->movement_date->format('d/m/Y') }}</td>
                                    <td class="py-2">{{ $movement->product->name ?? '-' }}</td>
                                    <td class="py-2 text-center">
                                        @if ($movement->type === \App\Models\StockMovement::TYPE_IN)
                                            <span class="inline-flex items-center rounded-full bg-green-100 text-green-700 px-2.5 py-0.5 text-xs font-medium">Masuk</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-orange-100 text-orange-700 px-2.5 py-0.5 text-xs font-medium">Keluar</span>
                                        @endif
                                    </td>
                                    <td class="py-2 text-center">{{ number_format($movement->quantity, 0, ',', '.') }}</td>
                                    <td class="py-2">{{ $movement->user->name ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
