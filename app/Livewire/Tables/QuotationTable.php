<?php

namespace app\Livewire\Tables;

use app\Models\Quotation;
use App\Livewire\Tables\Concerns\HasSafeSorting;
use Livewire\Component;
use Livewire\WithPagination;

class QuotationTable extends Component
{
    use WithPagination, HasSafeSorting;

    public $perPage = 5;

    public $search = '';

    public $sortField = 'reference';

    public $sortAsc = false;

    protected array $sortableFields = ['reference', 'customer_name', 'total_amount', 'status', 'created_at'];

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
        return view('livewire.tables.quotation-table', [
            'quotations' => Quotation::where("user_id",auth()->id())
                ->with(['quotationDetails', 'customer'])
                ->search($this->search)
                ->orderBy($this->safeSortField(), $this->sortAsc ? 'asc' : 'desc')
                ->paginate()
        ]);
    }
}
