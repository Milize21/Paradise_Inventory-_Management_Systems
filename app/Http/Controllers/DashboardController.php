<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Company;
use App\Models\Division;
use App\Models\Product;
use App\Models\StockMovement;

class DashboardController extends Controller
{
    /**
     * Dashboard ringkasan pendataan barang.
     * Staf non-Admin hanya melihat data divisinya sendiri.
     */
    public function index()
    {
        $user = request()->user();
        $divisionId = $user->isAdmin() ? null : $user->division_id;

        $scopedProducts = Product::query()
            ->when($divisionId, fn ($q) => $q->where('division_id', $divisionId));

        $stats = [
            'total_products' => (clone $scopedProducts)->count(),
            'total_stock' => (clone $scopedProducts)->sum('quantity'),
            'empty_stock' => (clone $scopedProducts)->where('quantity', '<=', 0)->count(),
            'movements_30d' => StockMovement::where('movement_date', '>=', now()->subDays(30)->toDateString())
                ->when($divisionId, fn ($q) => $q->whereHas('product', fn ($p) => $p->where('division_id', $divisionId)))
                ->selectRaw("SUM(type = 'in') as total_in, SUM(type = 'out') as total_out")
                ->first(),
        ];

        $byDivision = $user->isAdmin()
            ? Division::where('is_active', true)
                ->withCount('products')
                ->withSum('products as stock_sum', 'quantity')
                ->orderBy('name')
                ->get()
            : collect();

        $byCompany = Company::where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->when($divisionId, fn ($p) => $p->where('division_id', $divisionId))])
            ->withSum(['products as stock_sum' => fn ($q) => $q->when($divisionId, fn ($p) => $p->where('division_id', $divisionId))], 'quantity')
            ->orderBy('name')
            ->get();

        $recentMovements = StockMovement::with(['product', 'user'])
            ->when($divisionId, fn ($q) => $q->whereHas('product', fn ($p) => $p->where('division_id', $divisionId)))
            ->latest('movement_date')->latest('id')
            ->limit(10)
            ->get();

        // Chart: sisa stok per barang (15 terbanyak). Tampilkan satuan asli tiap barang;
        // sengaja TIDAK menjumlah lintas satuan (roll + box tidak bisa dijumlah).
        $stockPerProduct = (clone $scopedProducts)
            ->with('unit:id,name,symbol')
            ->orderByDesc('quantity')
            ->limit(15)
            ->get(['id', 'name', 'quantity', 'unit_id']);

        // Chart: jumlah JENIS barang per kategori (bukan jumlah unit — hindari campur satuan).
        $byCategory = Category::query()
            ->withCount(['products' => fn ($q) => $q->when($divisionId, fn ($p) => $p->where('division_id', $divisionId))])
            ->orderByDesc('products_count')
            ->get(['id', 'name'])
            ->filter(fn ($c) => $c->products_count > 0)
            ->values();

        // Sorotan: barang yang stoknya habis (0) di divisi ini.
        $emptyStockProducts = (clone $scopedProducts)
            ->with('unit:id,name,symbol')
            ->where('quantity', '<=', 0)
            ->orderBy('name')
            ->get(['id', 'name', 'quantity', 'unit_id']);

        return view('dashboard', compact(
            'stats', 'byDivision', 'byCompany', 'recentMovements',
            'stockPerProduct', 'byCategory', 'emptyStockProducts'
        ));
    }
}
