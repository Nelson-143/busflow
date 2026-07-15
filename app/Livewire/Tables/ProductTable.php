<?php

namespace App\Livewire\Tables;

use Livewire\Component;
use App\Models\Product;
use App\Livewire\Tables\Concerns\HasSafeSorting;
use Livewire\WithPagination;

class ProductTable extends Component
{
    use WithPagination, HasSafeSorting;

    public $perPage = 5;
    public $search = '';
    public $sortField = 'id';
    public $sortAsc = false;
    protected array $sortableFields = ['id', 'name', 'code', 'quantity', 'buying_price', 'selling_price', 'created_at'];

    public function sortBy($field): void
    {
        if (!$this->canSortBy((string) $field)) {
            return;
        }

        if($this->sortField === $field) {
            $this->sortAsc = !$this->sortAsc;
        } else {
            $this->sortAsc = true;
        }
        $this->sortField = $field;
    }

   public function render()
{
    return view('livewire.tables.product-table', [
        'products' => Product::query()
            ->where('account_id', auth()->user()->account_id)
            ->with([
                'category',
                'unit',
                'supplier',
                'productLocations.location',
            ])
            ->search($this->search)
            ->orderBy($this->safeSortField(), $this->sortAsc ? 'asc' : 'desc')
            ->paginate($this->perPage)
    ]);
}

}
