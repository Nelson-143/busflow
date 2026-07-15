<?php

namespace App\Livewire\Tables;

use App\Models\Product;
use App\Livewire\Tables\Concerns\HasSafeSorting;
use Livewire\Component;
use Livewire\WithPagination;

class ProductByUnitTable extends Component
{
    use WithPagination, HasSafeSorting;

    public $perPage = 5;

    public $search = '';

    public $sortField = 'name';

    public $sortAsc = true;

    public $unit = null;

    protected array $sortableFields = ['name', 'code', 'quantity', 'selling_price', 'created_at'];

    public function sortBy($field): void
    {
        if (!$this->canSortBy((string) $field)) {
            return;
        }

        if($this->sortField === $field)
        {
            $this->sortAsc = ! $this->sortAsc;

        } else {
            $this->sortAsc = true;
        }

        $this->sortField = $field;
    }

    public function mount($unit)
    {
        $this->unit = $unit;
    }

    public function render()
    {
        return view('livewire.tables.product-by-unit-table', [
            'products' => Product::query()
            ->where('account_id', auth()->user()->account_id)
            ->where('unit_id', $this->unit->id)
                ->search($this->search)
                ->orderBy($this->safeSortField(), $this->sortAsc ? 'asc' : 'desc')
                ->paginate($this->perPage)
        ]);
    }
}
