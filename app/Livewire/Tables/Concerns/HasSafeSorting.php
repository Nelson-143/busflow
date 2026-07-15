<?php

namespace App\Livewire\Tables\Concerns;

trait HasSafeSorting
{
    protected function canSortBy(string $field): bool
    {
        return in_array($field, $this->sortableFields ?? [], true);
    }

    protected function safeSortField(): string
    {
        if ($this->canSortBy((string) $this->sortField)) {
            return (string) $this->sortField;
        }

        $this->sortField = $this->sortableFields[0] ?? 'id';

        return (string) $this->sortField;
    }
}
