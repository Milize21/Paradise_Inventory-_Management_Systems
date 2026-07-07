<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinanceReportController;

Route::middleware(['auth', 'verified'])->group(function () {
    // =========================================================================
    // Dashboard & Profile
    // =========================================================================
    Route::get('/', function () {
        return redirect()->route('divisions.index');
    });
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::view('profile', 'profile.index')->name('profile.index');

    // =========================================================================
    // Divisions (landing setelah login)
    // =========================================================================
    Route::view('divisions', 'divisions.index')->name('divisions.index');
    Route::get('divisions/{division:slug}', function (\App\Models\Division $division) {
        // Staf hanya boleh membuka divisinya sendiri; divisi Admin bebas
        $user = request()->user();
        abort_unless($user->isAdmin() || $user->division_id === $division->id, 403, 'Kamu hanya bisa mengakses divisi ' . ($user->division->name ?? '-') . '.');

        return view('divisions.show', compact('division'));
    })->name('divisions.show');

    // =========================================================================
    // Master Data
    // =========================================================================
    Route::prefix('master')->group(function () {
        // Customers & Suppliers dinonaktifkan — sistem murni pendataan barang
        // Route::view('customers', 'customers.index')->name('customers.index');
        // Route::view('suppliers', 'suppliers.index')->name('suppliers.index');
        Route::view('categories', 'categories.index')->name('categories.index');
        Route::view('units', 'units.index')->name('units.index');
        Route::view('products', 'products.index')->name('products.index');
    });

    // =========================================================================
    // Riwayat Barang Masuk / Keluar
    // =========================================================================
    Route::view('movements', 'stock-movements.index')->name('movements.index');

    // =========================================================================
    // Transactions (DINONAKTIFKAN — sistem murni pendataan barang, tanpa jual-beli.
    // Kode controller/view tetap ada; buka komentar kalau suatu saat dibutuhkan.)
    // =========================================================================

    // Route::resource('purchases', PurchaseController::class);
    // Route::prefix('purchases/{purchase}')->name('purchases.')->controller(PurchaseController::class)->group(function () {
    //     Route::patch('ordered', 'markOrdered')->name('mark-ordered');
    //     Route::patch('received', 'markReceived')->name('mark-received');
    //     Route::patch('paid', 'markPaid')->name('mark-paid');
    //     Route::patch('cancel', 'cancel')->name('cancel');
    //     Route::patch('restore-draft', 'restoreToDraft')->name('restore-draft');
    // });
    //
    // Route::resource('sales', SalesController::class)->except(['edit', 'update']);
    // Route::prefix('sales/{sale}')->name('sales.')->controller(SalesController::class)->group(function () {
    //     Route::get('print', 'print')->name('print');
    //     Route::patch('complete', 'complete')->name('complete');
    //     Route::patch('restore', 'restore')->name('restore');
    // });

    // =========================================================================
    // Finance
    // =========================================================================
    // Finance dinonaktifkan — sistem murni pendataan barang
    // Route::prefix('finance')->name('finance.')->group(function () {
    //     Route::view('categories', 'finance-categories.index')->name('categories.index');
    //     Route::view('transactions', 'finance-transactions.index')->name('transactions.index');
    //     Route::get('transactions/print/{printId}', [FinanceReportController::class, 'print'])->name('transactions.print');
    // });

    // =========================================================================
    // Settings & Users
    // =========================================================================
    Route::view('users', 'users.index')->middleware('admin')->name('users.index');
    Route::view('settings', 'settings.index')->middleware('admin')->name('settings.index');

    // Recycle Bin (Admin): pulihkan barang yang terhapus
    Route::middleware('admin')->group(function () {
        Route::get('trash', [\App\Http\Controllers\TrashController::class, 'index'])->name('trash.index');
        Route::patch('trash/{id}/restore', [\App\Http\Controllers\TrashController::class, 'restore'])->name('trash.restore');
    });

    // =========================================================================
    // Internal APIs (AJAX)
    // =========================================================================
    Route::prefix('ajax')->name('ajax.')->group(function () {
        Route::post('products', [\App\Http\Controllers\Api\ProductController::class, 'search'])->name('products.search');
        Route::post('suppliers', [\App\Http\Controllers\Api\SupplierController::class, 'search'])->name('suppliers.search');
        Route::post('customers', [\App\Http\Controllers\Api\CustomerController::class, 'search'])->name('customers.search');
        Route::post('customers/store', [\App\Http\Controllers\Api\CustomerController::class, 'store'])->name('customers.store');
        Route::post('categories', [\App\Http\Controllers\Api\CategoryController::class, 'search'])->name('categories.search');
        Route::post('units', [\App\Http\Controllers\Api\UnitController::class, 'search'])->name('units.search');
        Route::post('users', [\App\Http\Controllers\Api\UserController::class, 'search'])->name('users.search');
        Route::post('finance-categories', [\App\Http\Controllers\Api\FinanceCategoryController::class, 'search'])->name('finance-categories.search');
    });
});

require __DIR__.'/auth.php';
