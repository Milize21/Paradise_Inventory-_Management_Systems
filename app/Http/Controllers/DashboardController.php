<?php

namespace App\Http\Controllers;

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

        return view('dashboard', compact('stats', 'byDivision', 'byCompany', 'recentMovements'));
    }
}
