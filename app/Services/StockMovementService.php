<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StockMovementService
{
    /**
     * Catat barang masuk/keluar dan update stok produk dalam satu transaksi.
     *
     * @throws InvalidArgumentException jika stok tidak cukup untuk barang keluar
     */
    public function record(
        Product $product,
        string $type,
        int $quantity,
        string $movementDate,
        ?string $notes = null,
        ?string $proofImage = null,
        ?int $userId = null,
    ): StockMovement {
        if (! in_array($type, [StockMovement::TYPE_IN, StockMovement::TYPE_OUT], true)) {
            throw new InvalidArgumentException('Jenis pergerakan tidak dikenal.');
        }

        if ($quantity < 1) {
            throw new InvalidArgumentException('Jumlah minimal 1.');
        }

        return DB::transaction(function () use ($product, $type, $quantity, $movementDate, $notes, $proofImage, $userId) {
            // Kunci baris produk agar stok konsisten saat input bersamaan
            $product = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();

            if ($type === StockMovement::TYPE_OUT && $product->quantity < $quantity) {
                throw new InvalidArgumentException("Stok tidak cukup. Sisa stok: {$product->quantity}.");
            }

            $movement = StockMovement::create([
                'product_id' => $product->id,
                'type' => $type,
                'quantity' => $quantity,
                'movement_date' => $movementDate,
                'notes' => $notes,
                'proof_image' => $proofImage,
                'user_id' => $userId,
            ]);

            $type === StockMovement::TYPE_IN
                ? $product->increment('quantity', $quantity)
                : $product->decrement('quantity', $quantity);

            return $movement;
        });
    }
}
