<?php

namespace app\Livewire\Tables;

use Livewire\Component;
use app\Models\Purchase;
use App\Livewire\Tables\Concerns\HasSafeSorting;
use Livewire\WithPagination;

class PurchaseTable extends Component
{
    use WithPagination, HasSafeSorting;

    public $perPage = 5;

    public $search = '';

    public $sortField = 'purchase_no';

    public $sortAsc = false;

    protected array $sortableFields = ['purchase_no', 'supplier_id', 'total_amount', 'created_at'];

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

    public function render()
    {
        return view('livewire.tables.purchase-table', [
            'purchases' => Purchase::where("user_id",auth()->id())
                ->with(['location', 'productLocation'])
                ->with('supplier')
                ->search($this->search)
                ->orderBy($this->safeSortField(), $this->sortAsc ? 'asc' : 'desc')
                ->paginate($this->perPage)
        ]);
    }
}
