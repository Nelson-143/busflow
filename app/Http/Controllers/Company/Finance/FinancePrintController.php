<?php

namespace App\Http\Controllers\Company\Finance;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Invoice;
use Illuminate\View\View;

class FinancePrintController extends Controller
{
    public function invoice(Invoice $invoice, string $mode = 'full'): View
    {
        $this->ensureTenant($invoice->tenant_id);
        $invoice->load(['customer', 'shipmentOrder.trips.vehicle', 'shipmentOrder.trips.driver', 'payments']);

        return view($mode === 'thermal' ? 'company.finance.print.invoice-thermal' : 'company.finance.print.invoice-full', [
            'invoice' => $invoice,
            'tenant' => auth()->user()->tenant,
            'print' => $this->printSettings(),
        ]);
    }

    public function expense(Expense $expense, string $mode = 'thermal'): View
    {
        $expense = Expense::with(['tenant', 'driver', 'vehicle', 'trip.vehicle', 'trip.driver', 'approvedBy'])
            ->where('tenant_id', auth()->user()->tenant_id)
            ->findOrFail($expense->id);

        return view($mode === 'full' ? 'company.finance.print.expense-full' : 'company.finance.print.expense-thermal', [
            'expense' => $expense,
            'tenant' => auth()->user()->tenant,
            'print' => $this->printSettings(),
        ]);
    }

    private function printSettings(): array
    {
        $tenant = auth()->user()->tenant;

        return array_merge([
            'brand_name' => $tenant->name,
            'phone' => null,
            'email' => null,
            'address' => $tenant->address,
            'tax_id' => $tenant->tax_id,
            'invoice_terms' => 'Payment is due by the date shown on this invoice.',
            'footer_note' => 'Thank you for choosing TruckFlow.',
            'accent_color' => '#7ed957',
            'thermal_width' => 80,
            'show_logo' => true,
            'logo_url' => $tenant->logo_url,
        ], $tenant->settings['print'] ?? []);
    }

    private function ensureTenant(string $tenantId): void
    {
        abort_unless($tenantId === auth()->user()->tenant_id, 404);
    }
}
