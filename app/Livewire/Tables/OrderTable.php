<?php

namespace app\Livewire\Tables;

use app\Models\Order;
use App\Livewire\Tables\Concerns\HasSafeSorting;
use Livewire\Component;
use Livewire\WithPagination;

class OrderTable extends Component
{
    use WithPagination, HasSafeSorting;

    public $perPage = 5;

    public $search = '';

    public $sortField = 'invoice_no';

    public $sortAsc = false;

    protected array $sortableFields = ['invoice_no', 'customer_id', 'total', 'created_at'];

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
        return view('livewire.tables.order-table', [
            'orders' => Order::query()
                ->where('account_id', auth()->user()->account_id)
                ->with(['customer', 'details'])
                ->search($this->search)
                ->orderBy($this->safeSortField(), $this->sortAsc ? 'asc' : 'desc')
                ->paginate($this->perPage)
        ]);
    }
}
