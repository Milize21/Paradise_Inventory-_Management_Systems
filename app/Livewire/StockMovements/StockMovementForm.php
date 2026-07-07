<?php

namespace App\Livewire\StockMovements;

use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockMovementService;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class StockMovementForm extends Component
{
    use WithFileUploads;

    public ?Product $product = null;
    public string $type = StockMovement::TYPE_IN;

    public int $quantity = 1;
    public string $movement_date = '';
    public string $notes = '';
    public $proof = null; // upload foto bukti (opsional)

    public function rules(): array
    {
        return [
            'quantity' => ['required', 'integer', 'min:1'],
            'movement_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
            // 10 MB: foto langsung dari kamera HP umumnya 3-10 MB
            'proof' => ['nullable', 'image', 'max:10240'],
        ];
    }

    #[On('record-movement')]
    public function open(Product $product, string $type): void
    {
        $user = auth()->user();
        if (! $user->isAdmin() && $product->division_id !== $user->division_id) {
            $this->dispatch('toast', message: 'Kamu hanya bisa mencatat barang divisi sendiri.', type: 'error');

            return;
        }

        $this->reset(['quantity', 'notes', 'proof']);
        $this->resetValidation();
        $this->product = $product;
        $this->type = $type === StockMovement::TYPE_OUT ? StockMovement::TYPE_OUT : StockMovement::TYPE_IN;
        $this->movement_date = now()->toDateString();

        $this->dispatch('open-modal', name: 'stock-movement-modal');
    }

    public function save(StockMovementService $service): void
    {
        if (! $this->product) {
            return;
        }

        $this->validate();

        try {
            $proofPath = $this->proof
                ? $this->proof->store('movement-proofs', 'public')
                : null;

            $service->record(
                product: $this->product,
                type: $this->type,
                quantity: $this->quantity,
                movementDate: $this->movement_date,
                notes: $this->notes ?: null,
                proofImage: $proofPath,
                userId: auth()->id(),
            );

            $this->dispatch('close-modal', name: 'stock-movement-modal');
            $this->dispatch('pg:eventRefresh-product-table');
            $this->dispatch('pg:eventRefresh-stock-movement-table');
            $this->dispatch('toast', message: $this->type === StockMovement::TYPE_IN ? 'Barang masuk tercatat.' : 'Barang keluar tercatat.', type: 'success');
        } catch (\InvalidArgumentException $e) {
            $this->dispatch('toast', message: $e->getMessage(), type: 'error');
        } catch (\Throwable $e) {
            report($e);
            $this->dispatch('toast', message: 'Terjadi kesalahan saat menyimpan.', type: 'error');
        }
    }

    public function render()
    {
        return view('livewire.stock-movements.stock-movement-form');
    }
}
