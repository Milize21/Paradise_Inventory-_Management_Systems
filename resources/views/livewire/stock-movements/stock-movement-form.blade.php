<x-modal name="stock-movement-modal" :title="''" maxWidth="md">
    <div class="p-6">
        <div class="mb-6 space-y-1.5 border-b border-gray-200 pb-4">
            <h3 class="text-lg font-semibold leading-none tracking-tight text-foreground">
                {{ $type === 'in' ? 'Catat Barang Masuk' : 'Catat Barang Keluar' }}
            </h3>
            @if ($product)
                <p class="text-sm text-muted-foreground">
                    {{ $product->name }} — sisa stok saat ini: <b>{{ $product->quantity }}</b>
                </p>
            @endif
        </div>

        <form wire:submit="save" class="space-y-4">
            <x-form-input
                name="quantity"
                label="Jumlah"
                type="number"
                wire:model="quantity"
                min="1"
                required
            />

            <x-form-input
                name="movement_date"
                label="Tanggal"
                type="date"
                wire:model="movement_date"
                required
            />

            <div class="space-y-2">
                <x-input-label for="notes" value="Keterangan (opsional)" />
                <textarea
                    id="notes"
                    wire:model="notes"
                    rows="2"
                    class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                    placeholder="mis. dipakai event kantor, kiriman vendor..."
                ></textarea>
                <x-input-error :messages="$errors->get('notes')" />
            </div>

            <div class="space-y-2">
                <x-input-label for="proof" value="Foto bukti (opsional)" />
                <x-photo-input id="proof" wire:model="proof" />
                <div wire:loading wire:target="proof" class="text-xs text-muted-foreground">Mengunggah…</div>
                @if ($proof)
                    <img src="{{ $proof->temporaryUrl() }}" alt="Preview" class="h-20 rounded-md border border-border object-contain" />
                @endif
                <x-input-error :messages="$errors->get('proof')" />
            </div>

            <div class="mt-6 flex justify-end gap-3 border-t border-gray-200 pt-4">
                <x-secondary-button type="button" x-on:click="$dispatch('close-modal', { name: 'stock-movement-modal' })">
                    Batal
                </x-secondary-button>
                <x-primary-button type="submit" wire:loading.attr="disabled" wire:target="save,proof">
                    <x-heroicon-o-check class="w-4 h-4 mr-2" />
                    Simpan
                </x-primary-button>
            </div>
        </form>
    </div>
</x-modal>
