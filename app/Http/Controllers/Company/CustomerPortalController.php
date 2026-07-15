<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Document;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\ShipmentOrder;
use App\Models\ShipmentOrderStatusHistory;
use App\Support\TenantReference;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerPortalController extends Controller
{
    public function dashboard(): View
    {
        $customer = $this->portalCustomer();

        return view('company.customer.dashboard', [
            'customer' => $customer,
            'shipments' => $customer->shipmentOrders()->with('trips')->latest()->limit(6)->get(),
            'invoices' => $customer->invoices()->with('payments')->latest('issue_date')->limit(5)->get(),
            'stats' => [
                'pending_quotes' => $customer->shipmentOrders()->whereIn('quote_status', ['pending', 'quoted'])->whereNotNull('quoted_amount')->count(),
                'active_shipments' => $customer->shipmentOrders()->whereHas('trips', fn ($query) => $query->whereNotIn('status', ['delivered', 'completed', 'cancelled']))->count(),
                'unpaid_invoices' => $customer->invoices()->whereNotIn('status', ['paid', 'cancelled', 'written_off'])->count(),
                'credit_available' => $customer->credit_available,
            ],
        ]);
    }

    public function shipments(): View
    {
        $customer = $this->portalCustomer();

        return view('company.customer.shipments.index', [
            'customer' => $customer,
            'shipments' => $customer->shipmentOrders()->with(['trips', 'invoices'])->latest()->paginate(12),
        ]);
    }

    public function createShipment(): View
    {
        $customer = $this->portalCustomer();
        abort_unless($customer->profile?->allow_self_booking, 403, 'Self-booking is not enabled for this customer account.');

        return view('company.customer.shipments.create', [
            'customer' => $customer,
            'routeOptions' => $this->routeOptions(),
        ]);
    }

    public function storeShipment(Request $request): RedirectResponse
    {
        $customer = $this->portalCustomer();
        abort_unless($customer->profile?->allow_self_booking, 403, 'Self-booking is not enabled for this customer account.');
        abort_if($customer->is_credit_on_hold, 422, 'This account is on credit hold. Contact finance before creating a new booking.');

        $data = $request->validate([
            'origin_location' => ['required', 'string'],
            'destination_location' => ['required', 'string'],
            'cargo_type' => ['required', Rule::in(['electronics', 'agriculture', 'construction', 'fuel', 'general', 'other'])],
            'custom_cargo_type' => ['nullable', 'required_if:cargo_type,other', 'string', 'max:100'],
            'cargo_description' => ['nullable', 'string'],
            'measurement_quantity' => ['nullable', 'numeric', 'min:0'],
            'measurement_unit' => ['nullable', Rule::in(['kg', 'tons', 'liters', 'cbm', 'pallets', 'pieces'])],
            'weight_kg' => ['nullable', 'numeric', 'min:0'],
            'volume_cbm' => ['nullable', 'numeric', 'min:0'],
            'container_type' => ['nullable', Rule::in(['20ft', '40ft', 'loose_cargo', 'tanker', 'other'])],
            'custom_container_type' => ['nullable', 'required_if:container_type,other', 'string', 'max:100'],
            'requested_pickup_date' => ['nullable', 'date'],
            'requested_delivery_date' => ['nullable', 'date', 'after_or_equal:requested_pickup_date'],
            'priority' => ['required', Rule::in(['normal', 'urgent', 'express'])],
            'notes' => ['nullable', 'string'],
            'documents.*' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,xls,xlsx,doc,docx', 'max:5120'],
        ]);

        $shipment = DB::transaction(function () use ($request, $customer, $data) {
            $this->applyCustomShipmentLabels($data);
            $this->normalizeShipmentMeasurement($data);
            unset($data['custom_cargo_type'], $data['custom_container_type']);

            $shipment = ShipmentOrder::create($data + [
                'id' => (string) Str::uuid(),
                'tenant_id' => $customer->tenant_id,
                'customer_id' => $customer->id,
                'order_number' => $this->nextOrderNumber($customer->tenant_id),
                'currency' => $this->tenantCurrency($customer->tenant_id),
                'payment_status' => 'pending',
                'quote_status' => 'pending',
                'created_by' => auth()->id(),
            ]);
            $this->shipmentHistory($shipment, 'booking_requested', 'Customer submitted a portal booking request.');

            if ($customer->profile?->allow_document_upload && $request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $path = $file->store('customer-documents', 'public');
                    Document::create([
                        'id' => (string) Str::uuid(),
                        'tenant_id' => $customer->tenant_id,
                        'entity_type' => 'shipment_order',
                        'entity_id' => $shipment->id,
                        'type' => 'other',
                        'file_url' => $path,
                        'file_name' => preg_replace('/[\x00-\x1F\x7F]/u', '', basename($file->getClientOriginalName())),
                        'file_size_bytes' => $file->getSize(),
                        'mime_type' => $file->getMimeType(),
                        'uploaded_by' => auth()->id(),
                        'status' => 'pending',
                    ]);
                }
            }

            return $shipment;
        });

        return redirect()->route('customer.shipments.show', $shipment)->with('success', 'Booking request sent. The dispatcher can now prepare a quote.');
    }

    public function showShipment(ShipmentOrder $shipment): View
    {
        $customer = $this->portalCustomer();
        abort_unless($shipment->customer_id === $customer->id && $shipment->tenant_id === $customer->tenant_id, 404);

        return view('company.customer.shipments.show', [
            'customer' => $customer,
            'shipment' => $shipment->load(['trips.vehicle', 'trips.driver', 'invoices.payments', 'statusHistory' => fn ($query) => $query->latest()]),
            'documents' => Document::where('tenant_id', $customer->tenant_id)->where('entity_type', 'shipment_order')->where('entity_id', $shipment->id)->latest()->get(),
        ]);
    }

    public function acceptQuote(ShipmentOrder $shipment): RedirectResponse
    {
        $customer = $this->portalCustomer();
        abort_unless($shipment->customer_id === $customer->id && $shipment->tenant_id === $customer->tenant_id, 404);
        abort_unless(in_array($shipment->quote_status, ['pending', 'quoted'], true) && $shipment->quoted_amount, 422, 'There is no active quote to accept.');
        abort_if($shipment->quote_expires_at && $shipment->quote_expires_at->isPast(), 422, 'This quote has expired. Ask the dispatcher for an updated quote.');

        $invoice = DB::transaction(function () use ($shipment) {
            $shipment->update([
                'quote_status' => 'accepted',
                'final_amount' => $shipment->quoted_amount,
                'quote_accepted_at' => now(),
            ]);

            $this->shipmentHistory($shipment, 'quote_accepted', 'Customer accepted the quote from the portal.');

            return $this->createInvoiceFromAcceptedShipment($shipment);
        });

        return redirect()->route('customer.shipments.show', $shipment)->with('success', 'Quote accepted. Invoice '.$invoice->invoice_number.' has been created.');
    }

    public function storePayment(Request $request, Invoice $invoice): RedirectResponse
    {
        $customer = $this->portalCustomer();
        abort_unless($invoice->tenant_id === $customer->tenant_id && $invoice->customer_id === $customer->id, 404);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'method' => ['required', Rule::in(['mpesa', 'tigopesa', 'airtel_money', 'bank_transfer', 'card', 'cash'])],
            'transaction_reference' => ['nullable', 'string', 'max:255'],
            'paid_at' => ['nullable', 'date'],
        ]);

        Payment::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $customer->tenant_id,
            'invoice_id' => $invoice->id,
            'amount' => $data['amount'],
            'currency' => $invoice->currency,
            'method' => $data['method'],
            'transaction_reference' => $data['transaction_reference'] ?? null,
            'status' => 'pending',
            'paid_at' => $data['paid_at'] ?? now(),
        ]);

        return back()->with('success', 'Payment submitted for finance confirmation.');
    }

    private function portalCustomer(): Customer
    {
        $user = auth()->user();
        abort_unless($user?->tenant_id, 403);

        $customer = Customer::with('profile')
            ->where('tenant_id', $user->tenant_id)
            ->where('portal_access', true)
            ->where('type', 'company')
            ->where(function ($query) use ($user) {
                $query->whereHas('profile', fn ($profile) => $profile->where('portal_user_id', $user->id))
                    ->orWhere('email', $user->email);
            })
            ->first();

        abort_unless($customer, 403, 'Customer portal access is not enabled for this account.');

        return $customer;
    }

    private function nextOrderNumber(string $tenantId): string
    {
        return TenantReference::make('SO', ShipmentOrder::where('tenant_id', $tenantId)->whereDate('created_at', today())->count() + 1, $tenantId);
    }

    private function nextInvoiceNumber(string $tenantId): string
    {
        return TenantReference::make('INV', Invoice::where('tenant_id', $tenantId)->whereDate('created_at', today())->count() + 1, $tenantId);
    }

    private function shipmentHistory(ShipmentOrder $shipment, string $status, ?string $notes = null): void
    {
        ShipmentOrderStatusHistory::create([
            'id' => (string) Str::uuid(),
            'shipment_order_id' => $shipment->id,
            'status' => $status,
            'source' => 'manual',
            'notes' => $notes,
        ]);
    }

    private function routeOptions(): array
    {
        return auth()->user()->tenant?->settings['routes'] ?? [];
    }

    private function tenantCurrency(?string $tenantId = null): string
    {
        $tenant = auth()->user()->tenant;

        if ($tenantId && (!$tenant || $tenant->id !== $tenantId)) {
            $tenant = \App\Models\Tenant::find($tenantId);
        }

        return (string) ($tenant?->settings['currency'] ?? 'TZS');
    }

    private function applyCustomShipmentLabels(array &$data): void
    {
        if (($data['cargo_type'] ?? null) === 'other' && filled($data['custom_cargo_type'] ?? null)) {
            $data['cargo_description'] = trim('Goods type: '.$data['custom_cargo_type']."\n".($data['cargo_description'] ?? ''));
            $data['cargo_type'] = 'general';
        }

        if (($data['container_type'] ?? null) === 'other' && filled($data['custom_container_type'] ?? null)) {
            $data['notes'] = trim('Load type: '.$data['custom_container_type']."\n".($data['notes'] ?? ''));
            $data['container_type'] = 'loose_cargo';
        }
    }

    private function normalizeShipmentMeasurement(array &$data): void
    {
        $unit = $data['measurement_unit'] ?? 'kg';
        $quantity = $data['measurement_quantity'] ?? $data['weight_kg'] ?? null;

        $data['measurement_unit'] = $unit;
        $data['measurement_quantity'] = $quantity;

        if ($quantity !== null && $unit === 'kg' && empty($data['weight_kg'])) {
            $data['weight_kg'] = $quantity;
        }

        if ($quantity !== null && $unit === 'tons' && empty($data['weight_kg'])) {
            $data['weight_kg'] = (float) $quantity * 1000;
        }
    }

    private function createInvoiceFromAcceptedShipment(ShipmentOrder $shipment): Invoice
    {
        $existing = $shipment->invoices()->first();

        if ($existing) {
            return $existing;
        }

        $subtotal = (float) ($shipment->quote_breakdown['subtotal'] ?? $shipment->quoted_amount ?? 0);
        $tax = (float) ($shipment->quote_breakdown['tax_amount'] ?? 0);

        return Invoice::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $shipment->tenant_id,
            'invoice_number' => $this->nextInvoiceNumber($shipment->tenant_id),
            'shipment_order_id' => $shipment->id,
            'customer_id' => $shipment->customer_id,
            'issue_date' => today(),
            'due_date' => today()->addDays((int) ($shipment->customer?->payment_terms_days ?? 30)),
            'subtotal' => $subtotal,
            'tax_amount' => $tax,
            'total_amount' => $subtotal + $tax,
            'currency' => $shipment->currency ?? 'TZS',
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);
    }
}
