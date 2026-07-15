<?php

namespace App\Livewire;

use App\Models\ParcelManifest;
use App\Models\Waybill;
use App\Models\WaybillStatusHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

class ManifestScanner extends Component
{
    public ParcelManifest $manifest;
    public string $trackingNumber = '';
    public ?string $message = null;
    public ?string $messageType = null;

    public function mount(ParcelManifest $manifest): void
    {
        abort_unless($manifest->tenant_id === $this->tenantId(), 404);
        $this->manifest = $manifest;
    }

    public function scan(): void
    {
        $code = trim($this->trackingNumber);
        $this->reset(['message', 'messageType']);

        if ($code === '') {
            $this->fail('Scan or type a tracking number or barcode.');
            return;
        }

        $this->manifest->refresh();

        if (in_array($this->manifest->status, ['closed', 'dispatched', 'cancelled'], true)) {
            $this->fail('This manifest is closed and cannot receive more parcels.');
            return;
        }

        $waybill = Waybill::where('tenant_id', $this->tenantId())
            ->where(fn ($query) => $query->where('tracking_number', $code)->orWhere('barcode', $code))
            ->first();

        if (! $waybill) {
            $this->fail('No waybill found for '.$code.'.');
            return;
        }

        if (in_array($waybill->status, ['dispatched', 'in_transit', 'delivered', 'cancelled'], true)) {
            $this->fail('This waybill is already beyond loading.');
            return;
        }

        if (! $this->sameRouteDirection($this->manifest->origin_location, $waybill->origin_location)
            || ! $this->sameRouteDirection($this->manifest->destination_location, $waybill->destination_location)) {
            $this->fail('Route mismatch: manifest is '.$this->manifest->origin_location.' to '.$this->manifest->destination_location.', waybill is '.$waybill->origin_location.' to '.$waybill->destination_location.'.');
            return;
        }

        $alreadyLoaded = $this->manifest->waybills()->where('waybills.id', $waybill->id)->exists();
        if ($alreadyLoaded) {
            $this->fail($waybill->tracking_number.' is already on this manifest.');
            $this->trackingNumber = '';
            return;
        }

        DB::transaction(function () use ($waybill) {
            $this->manifest->waybills()->syncWithoutDetaching([
                $waybill->id => [
                    'id' => (string) Str::uuid(),
                    'tenant_id' => $this->tenantId(),
                    'scanned_at' => now(),
                    'scanned_by' => auth()->id(),
                ],
            ]);

            $this->manifest->update(['status' => 'loading']);

            $fromStatus = $waybill->status;
            $waybill->update(['status' => 'manifested', 'manifested_at' => now()]);

            WaybillStatusHistory::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'waybill_id' => $waybill->id,
                'from_status' => $fromStatus,
                'to_status' => 'manifested',
                'notes' => 'Package scanned onto manifest '.$this->manifest->manifest_number.'.',
                'changed_by' => auth()->id(),
            ]);
        });

        $this->trackingNumber = '';
        $this->messageType = 'success';
        $this->message = $waybill->tracking_number.' loaded successfully.';
        $this->dispatch('manifest-scan-complete');
    }

    public function loadWaiting(string $waybillId): void
    {
        $waybill = Waybill::where('tenant_id', $this->tenantId())->findOrFail($waybillId);
        $this->trackingNumber = $waybill->barcode ?: $waybill->tracking_number;
        $this->scan();
    }

    public function render()
    {
        $this->manifest->load(['waybills' => fn ($query) => $query->latest()]);
        $loadedWaybillIds = $this->manifest->waybills->pluck('id')->all();
        $waitingWaybills = Waybill::where('tenant_id', $this->tenantId())
            ->where('status', 'received')
            ->where('origin_location', $this->manifest->origin_location)
            ->where('destination_location', $this->manifest->destination_location)
            ->when($loadedWaybillIds, fn ($query) => $query->whereNotIn('id', $loadedWaybillIds))
            ->latest()
            ->limit(8)
            ->get();

        return view('livewire.manifest-scanner', [
            'waybills' => $this->manifest->waybills,
            'totalWeight' => $this->manifest->waybills->sum(fn (Waybill $waybill) => (float) $waybill->weight_kg),
            'waitingWaybills' => $waitingWaybills,
            'waitingWaybillsCount' => Waybill::where('tenant_id', $this->tenantId())
                ->where('status', 'received')
                ->where('origin_location', $this->manifest->origin_location)
                ->where('destination_location', $this->manifest->destination_location)
                ->when($loadedWaybillIds, fn ($query) => $query->whereNotIn('id', $loadedWaybillIds))
                ->count(),
        ]);
    }

    private function fail(string $message): void
    {
        $this->messageType = 'danger';
        $this->message = $message;
        $this->dispatch('manifest-scan-failed');
    }

    private function tenantId(): string
    {
        abort_unless(auth()->user()?->tenant_id, 403);

        return auth()->user()->tenant_id;
    }

    private function sameRouteDirection(?string $first, ?string $second): bool
    {
        return trim(strtolower((string) $first)) === trim(strtolower((string) $second));
    }
}
