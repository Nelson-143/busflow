<?php

namespace App\Livewire;

use App\Models\Consignment;
use App\Models\Waybill;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class CounterCargoSearch extends Component
{
    public string $query = '';

    public function updatedQuery(): void
    {
        $this->query = trim($this->query);
    }

    public function clear(): void
    {
        $this->query = '';
    }

    public function render()
    {
        return view('livewire.counter-cargo-search', [
            'waybills' => $this->waybills(),
            'consignments' => $this->consignments(),
            'hasSearched' => mb_strlen($this->query) >= 2,
        ]);
    }

    private function waybills(): Collection
    {
        if (mb_strlen($this->query) < 2) {
            return new Collection();
        }

        $term = '%'.$this->query.'%';

        return Waybill::query()
            ->with(['manifests.vehicle', 'manifests.driver', 'trip.vehicle', 'trip.driver', 'proofOfDelivery', 'statusHistory'])
            ->where('tenant_id', $this->tenantId())
            ->where(function ($query) use ($term) {
                $query
                    ->where('tracking_number', 'like', $term)
                    ->orWhere('barcode', 'like', $term)
                    ->orWhere('collection_otp', 'like', $term)
                    ->orWhere('shipper_name', 'like', $term)
                    ->orWhere('shipper_phone', 'like', $term)
                    ->orWhere('consignee_name', 'like', $term)
                    ->orWhere('consignee_phone', 'like', $term)
                    ->orWhere('package_name', 'like', $term);
            })
            ->latest()
            ->limit(6)
            ->get();
    }

    private function consignments(): Collection
    {
        if (mb_strlen($this->query) < 2) {
            return new Collection();
        }

        $term = '%'.$this->query.'%';

        return Consignment::query()
            ->with(['trip.vehicle', 'trip.driver', 'waybill', 'shipmentOrder.customer', 'enterprise', 'pickupStop', 'dropoffStop'])
            ->where('tenant_id', $this->tenantId())
            ->whereNull('waybill_id')
            ->where(function ($query) use ($term) {
                $query
                    ->where('tracking_number', 'like', $term)
                    ->orWhere('consignment_number', 'like', $term)
                    ->orWhere('purchase_order_number', 'like', $term)
                    ->orWhere('individual_name', 'like', $term)
                    ->orWhere('individual_phone', 'like', $term)
                    ->orWhere('consignee_name', 'like', $term)
                    ->orWhere('consignee_phone', 'like', $term);
            })
            ->latest()
            ->limit(4)
            ->get();
    }

    private function tenantId(): ?string
    {
        return auth()->user()?->tenant_id;
    }
}
