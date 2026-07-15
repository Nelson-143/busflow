<?php

namespace App\Livewire;

use App\Models\Customer;
use App\Models\Waybill;
use App\Models\WaybillStatusHistory;
use App\Services\SmsService;
use App\Support\TenantReference;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;

class FrontDeskWaybillCreate extends Component
{
    public ?string $customer_id = null;
    public string $service_type = 'regular';
    public string $payment_method = 'cash';
    public ?string $payment_reference = null;
    public ?string $shipper_name = null;
    public ?string $shipper_phone = null;
    public ?string $shipper_email = null;
    public ?string $consignee_name = null;
    public ?string $consignee_phone = null;
    public ?string $origin_location = null;
    public ?string $destination_location = null;
    public ?string $package_name = null;
    public ?string $package_description = null;
    public ?float $weight_kg = null;
    public ?float $length_cm = null;
    public ?float $width_cm = null;
    public ?float $height_cm = null;
    public int $pieces = 1;
    public ?float $declared_value = 0;
    public ?float $amount = null;
    public bool $is_fragile = false;
    public ?string $notes = null;
    public ?string $selected_route = null;
    public ?string $selected_delivery_stop = null;
    public array $route_stop_options = [];
    public ?string $selected_route_stops = null;
    public string $print_after_save = 'receipt';
    public ?array $lastWaybill = null;

    public function updatedSelectedRoute($value): void
    {
        $route = collect($this->routeOptions())->get((int) $value);

        if (!$route) {
            $this->selected_route_stops = null;
            $this->selected_delivery_stop = null;
            $this->route_stop_options = [];
            return;
        }

        $this->origin_location = $route['origin'] ?? null;
        $stops = $route['stops'] ?? [];
        if (is_string($stops)) {
            $stops = preg_split('/\r\n|\r|\n/', $stops);
        }

        $stops = collect($stops)->map(fn ($stop) => trim((string) $stop))->filter()->values()->all();
        $this->route_stop_options = collect($stops)
            ->push($route['destination'] ?? null)
            ->filter()
            ->unique(fn ($stop) => strtolower($stop))
            ->values()
            ->all();
        $this->selected_delivery_stop = $route['destination'] ?? null;
        $this->destination_location = $this->selected_delivery_stop;
        $this->selected_route_stops = count($stops) ? 'Route stops: '.implode(' -> ', $stops) : 'Direct route with no saved intermediate stops.';
    }

    public function updatedSelectedDeliveryStop($value): void
    {
        if (filled($value)) {
            $this->destination_location = $value;
        }
    }

    public function save(): void
    {
        $data = $this->validate([
            'customer_id' => ['nullable', Rule::exists('customers', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'service_type' => ['required', Rule::in(['regular', 'express', 'same_day'])],
            'payment_method' => ['required', Rule::in(['cash', 'mobile_money', 'card', 'credit_account'])],
            'payment_reference' => ['nullable', 'string', 'max:120'],
            'shipper_name' => ['required', 'string', 'max:255'],
            'shipper_phone' => ['required', 'string', 'max:50'],
            'shipper_email' => ['nullable', 'email', 'max:255'],
            'consignee_name' => ['required', 'string', 'max:255'],
            'consignee_phone' => ['required', 'string', 'max:50'],
            'origin_location' => ['required', 'string'],
            'destination_location' => ['required', 'string'],
            'package_name' => ['required', 'string', 'max:255'],
            'package_description' => ['nullable', 'string'],
            'weight_kg' => ['required', 'numeric', 'min:0.1'],
            'length_cm' => ['nullable', 'numeric', 'min:0'],
            'width_cm' => ['nullable', 'numeric', 'min:0'],
            'height_cm' => ['nullable', 'numeric', 'min:0'],
            'pieces' => ['required', 'integer', 'min:1'],
            'declared_value' => ['nullable', 'numeric', 'min:0'],
            'amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['customer_id'] = filled($data['customer_id'] ?? null) ? $data['customer_id'] : null;
        $data['is_fragile'] = $this->is_fragile;

        $waybill = Waybill::create($data + [
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'tracking_number' => $this->nextTrackingNumber($data['origin_location'], $data['destination_location']),
            'barcode' => 'TFB'.TenantReference::code($this->tenantId()).now()->format('YmdHis').random_int(100, 999),
            'collection_otp' => $this->collectionOtp(),
            'collection_otp_expires_at' => now()->addDays(14),
            'currency' => $this->tenantCurrency(),
            'payment_status' => $data['payment_method'] === 'credit_account' ? 'credit' : 'paid',
            'status' => 'received',
            'received_at' => now(),
            'created_by' => auth()->id(),
        ]);

        $this->sendWaybillNotifications($waybill);
        $this->recordStatus($waybill, null, 'received', 'Waybill created at front desk.');

        $this->lastWaybill = [
            'tracking_number' => $waybill->tracking_number,
            'show_url' => route('front-desk.waybills.show', $waybill),
            'receipt_url' => route('front-desk.waybills.print', [$waybill, 'receipt']),
            'label_url' => route('front-desk.waybills.print', [$waybill, 'label']),
            'grn_url' => route('front-desk.waybills.print', [$waybill, 'grn']),
        ];

        if (in_array($this->print_after_save, ['receipt', 'label', 'grn'], true)) {
            $this->dispatch('open-print-window', url: $this->lastWaybill[$this->print_after_save.'_url']);
        }

        $this->resetCounterFields();
        session()->flash('success', 'Waybill created. Ready for the next customer.');
    }

    public function render()
    {
        return view('livewire.front-desk-waybill-create', [
            'customers' => Customer::where('tenant_id', $this->tenantId())->orderBy('name')->get(),
            'routeOptions' => $this->routeOptions(),
        ]);
    }

    private function resetCounterFields(): void
    {
        $this->reset([
            'customer_id',
            'payment_reference',
            'shipper_name',
            'shipper_phone',
            'shipper_email',
            'consignee_name',
            'consignee_phone',
            'origin_location',
            'destination_location',
            'package_name',
            'package_description',
            'weight_kg',
            'length_cm',
            'width_cm',
            'height_cm',
            'declared_value',
            'amount',
            'notes',
            'selected_route',
            'selected_delivery_stop',
            'route_stop_options',
            'selected_route_stops',
            'is_fragile',
        ]);

        $this->pieces = 1;
    }

    private function tenantId(): string
    {
        abort_unless(auth()->user()?->tenant_id, 403);

        return auth()->user()->tenant_id;
    }

    private function tenantCurrency(): string
    {
        return (string) (auth()->user()->tenant?->settings['currency'] ?? 'TZS');
    }

    private function routeOptions(): array
    {
        return auth()->user()->tenant?->settings['routes'] ?? [];
    }

    private function nextTrackingNumber(string $origin, string $destination): string
    {
        $from = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $origin) ?: 'ORG', 0, 3));
        $to = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $destination) ?: 'DST', 0, 3));

        $sequence = Waybill::where('tenant_id', $this->tenantId())->whereDate('created_at', today())->count() + 1;

        return $from.'-'.$to.'-'.now()->format('ymd').'-'.TenantReference::code($this->tenantId()).'-'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }

    private function collectionOtp(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    private function sendWaybillNotifications(Waybill $waybill): void
    {
        $trackingUrl = route('tracking.form', ['identifier' => $waybill->tracking_number]);

        foreach ([
            ['phone' => $waybill->shipper_phone, 'message' => "Your package {$waybill->tracking_number} has been received. Track it here: {$trackingUrl}"],
            ['phone' => $waybill->consignee_phone, 'message' => "{$waybill->shipper_name} has sent you a package. Tracking: {$waybill->tracking_number}. Track it here: {$trackingUrl}"],
        ] as $message) {
            app(SmsService::class)->send((string) $message['phone'], $message['message'], ['purpose' => 'waybill_tracking', 'waybill_id' => $waybill->id]);
        }
    }

    private function recordStatus(Waybill $waybill, ?string $fromStatus, string $toStatus, ?string $notes = null): void
    {
        WaybillStatusHistory::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'waybill_id' => $waybill->id,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'notes' => $notes,
            'changed_by' => auth()->id(),
        ]);
    }
}
