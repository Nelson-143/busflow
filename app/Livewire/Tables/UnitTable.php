<?php

namespace App\Livewire\Tables;

use App\Models\Unit;
use App\Livewire\Tables\Concerns\HasSafeSorting;
use Livewire\Component;
use Livewire\WithPagination;

class UnitTable extends Component
{
    use WithPagination, HasSafeSorting;

    public $perPage = 5;

    public $search = '';

    public $sortField = 'name';

    public $sortAsc = true;

    protected array $sortableFields = ['name', 'short_code', 'created_at'];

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
        return view('livewire.tables.unit-table', [
            'units' => Unit::query()
                ->where('account_id', auth()->user()->account_id)
                ->with('products')
                ->search($this->search)
                ->orderBy($this->safeSortField(), $this->sortAsc ? 'asc' : 'desc')
                ->paginate($this->perPage)
        ]);
    }
}
