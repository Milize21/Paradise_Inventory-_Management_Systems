<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;

class TrashController extends Controller
{
    /**
     * Recycle Bin (Admin): daftar barang yang terhapus, bisa dipulihkan.
     */
    public function index()
    {
        $products = Product::onlyTrashed()
            ->with(['company', 'division', 'category'])
            ->latest('deleted_at')
            ->paginate(25);

        return view('trash.index', compact('products'));
    }

    public function restore(int $id): RedirectResponse
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();

        return back()->with('status', "Barang \"{$product->name}\" berhasil dipulihkan.");
    }
}
