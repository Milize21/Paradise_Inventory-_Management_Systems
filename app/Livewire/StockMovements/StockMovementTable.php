<?php

namespace App\Livewire\StockMovements;

use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\Traits\WithExport;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\Components\SetUp\Exportable;

final class StockMovementTable extends PowerGridComponent
{
    use WithExport;

    public string $tableName = 'stock-movement-table';
    public string $sortField = 'movement_date';
    public string $sortDirection = 'desc';

    public function boot(): void
    {
        config(['livewire-powergrid.filter' => 'outside']);
    }

    public function setUp(): array
    {
        return [
            PowerGrid::exportable('riwayat_barang_' . now()->format('Y_m_d'))
                ->type(Exportable::TYPE_XLS, Exportable::TYPE_CSV),

            PowerGrid::header()
                ->showSearchInput(),

            PowerGrid::footer()
                ->showPerPage(perPage: 10, perPageValues: [10, 25, 50, 100])
                ->showRecordCount(),
        ];
    }

    public function datasource(): Builder
    {
        $user = auth()->user();

        return StockMovement::query()
            ->with(['product.company', 'product.division', 'user'])
            // Staf non-Admin hanya melihat riwayat barang divisinya
            ->when($user && ! $user->isAdmin(), fn (Builder $query) => $query->whereHas(
                'product',
                fn (Builder $q) => $q->where('division_id', $user->division_id),
            ));
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('movement_date_formatted', fn (StockMovement $model) => $model->movement_date->format('d/m/Y'))
            ->add('product_name', fn (StockMovement $model) => $model->product?->name ?? '-')
            ->add('division_name', fn (StockMovement $model) => $model->product?->division?->name ?? '-')
            ->add('company_name', fn (StockMovement $model) => $model->product?->company?->name ?? '-')
            ->add('type_label', fn (StockMovement $model) => $model->type === StockMovement::TYPE_IN
                ? '<span class="inline-flex items-center rounded-full bg-green-100 text-green-700 px-2.5 py-0.5 text-xs font-medium">Masuk</span>'
                : '<span class="inline-flex items-center rounded-full bg-orange-100 text-orange-700 px-2.5 py-0.5 text-xs font-medium">Keluar</span>')
            ->add('type_export', fn (StockMovement $model) => $model->type === StockMovement::TYPE_IN ? 'Masuk' : 'Keluar')
            ->add('quantity')
            ->add('notes', fn (StockMovement $model) => $model->notes ?: '-')
            ->add('proof_label', fn (StockMovement $model) => $model->proof_image
                ? '<a href="' . asset('storage/' . $model->proof_image) . '" target="_blank" class="text-primary underline text-sm">Lihat</a>'
                : '-')
            ->add('user_name', fn (StockMovement $model) => $model->user?->name ?? '-');
    }

    public function columns(): array
    {
        return [
            Column::make('Tanggal', 'movement_date_formatted', 'movement_date')
                ->sortable(),

            Column::make('Barang', 'product_name')
                ->searchable(),

            Column::make('Divisi', 'division_name'),

            Column::make('Perusahaan', 'company_name'),

            Column::make('Jenis', 'type_label', 'type')
                ->sortable()
                ->bodyAttribute('text-center')
                ->visibleInExport(false),

            Column::make('Jenis', 'type_export', 'type')
                ->hidden()
                ->visibleInExport(true),

            Column::make('Jumlah', 'quantity')
                ->sortable()
                ->bodyAttribute('text-center'),

            Column::make('Keterangan', 'notes'),

            Column::make('Bukti', 'proof_label')
                ->bodyAttribute('text-center')
                ->visibleInExport(false),

            Column::make('Dicatat oleh', 'user_name'),
        ];
    }

    public function filters(): array
    {
        return [
            Filter::select('type_label', 'type')
                ->dataSource(collect([
                    ['value' => StockMovement::TYPE_IN, 'label' => 'Masuk'],
                    ['value' => StockMovement::TYPE_OUT, 'label' => 'Keluar'],
                ]))
                ->optionValue('value')
                ->optionLabel('label'),
        ];
    }
}
