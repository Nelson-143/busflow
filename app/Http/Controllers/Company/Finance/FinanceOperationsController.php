<?php

namespace App\Http\Controllers\Company\Finance;

use App\Http\Controllers\Controller;
use App\Models\DriverAdvance;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\MaintenanceLog;
use App\Models\Payment;
use App\Models\ShipmentOrder;
use App\Models\Trip;
use App\Models\Vehicle;
use App\Models\WorkshopRequest;
use App\Support\ApprovalFlow;
use App\Support\TenantReference;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FinanceOperationsController extends Controller
{
    private const ACCOUNTANT_EXPENSE_LIMIT = 500000;

    public function invoices(Request $request): View
    {
        $invoices = Invoice::with(['customer', 'shipmentOrder', 'payments'])
            ->where('tenant_id', $this->tenantId())
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('invoice_number', 'like', '%'.$request->search.'%')
                    ->orWhereHas('customer', fn ($customer) => $customer->where('name', 'like', '%'.$request->search.'%'));
            }))
            ->latest('issue_date')
            ->paginate(12)
            ->withQueryString();

        return view('company.finance.invoices.index', compact('invoices'));
    }

    public function quotations(Request $request): View
    {
        $quotations = ShipmentOrder::with(['customer', 'invoices'])
            ->where('tenant_id', $this->tenantId())
            ->where(function ($query) {
                $query->whereNotNull('quoted_amount')
                    ->orWhereNotNull('quote_sent_at')
                    ->orWhereIn('quote_status', ['pending', 'quoted', 'accepted', 'rejected']);
            })
            ->when($request->filled('status'), fn ($query) => $query->where('quote_status', $request->status))
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('order_number', 'like', '%'.$request->search.'%')
                    ->orWhereHas('customer', fn ($customer) => $customer->where('name', 'like', '%'.$request->search.'%'));
            }))
            ->latest('quote_sent_at')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('company.finance.quotations.index', [
            'quotations' => $quotations,
            'stats' => [
                'total' => ShipmentOrder::where('tenant_id', $this->tenantId())->whereNotNull('quoted_amount')->count(),
                'pending' => ShipmentOrder::where('tenant_id', $this->tenantId())->whereIn('quote_status', ['pending', 'quoted'])->whereNotNull('quoted_amount')->count(),
                'accepted' => ShipmentOrder::where('tenant_id', $this->tenantId())->where('quote_status', 'accepted')->count(),
                'converted' => ShipmentOrder::where('tenant_id', $this->tenantId())->whereHas('invoices')->count(),
            ],
        ]);
    }

    public function printQuotation(ShipmentOrder $shipment, string $document): View
    {
        abort_unless($shipment->tenant_id === $this->tenantId(), 404);
        abort_unless(in_array($document, ['quotation', 'proforma'], true), 404);
        $shipment->load('customer');

        return view('company.dispatcher.shipments.quote-print', [
            'shipment' => $shipment,
            'document' => $document,
            'print' => $this->printSettings(),
        ]);
    }

    public function createInvoice(): View
    {
        $shipments = ShipmentOrder::with('customer')
            ->where('tenant_id', $this->tenantId())
            ->whereDoesntHave('invoices')
            ->where(function ($query) {
                $query->where('quote_status', 'accepted')
                    ->orWhereNotNull('final_amount')
                    ->orWhereHas('trips', fn ($trip) => $trip->whereIn('status', ['delivered', 'completed']));
            })
            ->latest()
            ->get();

        return view('company.finance.invoices.create', [
            'shipments' => $shipments,
            'selectedShipmentId' => request('shipment_order_id'),
        ]);
    }

    public function storeInvoice(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'shipment_order_id' => ['required', Rule::exists('shipment_orders', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'issue_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:issue_date'],
            'subtotal' => ['nullable', 'numeric', 'min:0'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
        ]);
        $shipment = ShipmentOrder::with('customer')->where('tenant_id', $this->tenantId())->findOrFail($data['shipment_order_id']);
        $subtotal = (float) ($data['subtotal'] ?? $shipment->final_amount ?? $shipment->quoted_amount ?? 0);
        abort_unless($subtotal > 0, 422, 'Enter a subtotal or accept a quote before invoicing this shipment.');
        $tax = (float) ($data['tax_amount'] ?? 0);
        $invoice = Invoice::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'invoice_number' => $this->nextInvoiceNumber(),
            'shipment_order_id' => $shipment->id,
            'customer_id' => $shipment->customer_id,
            'issue_date' => $data['issue_date'],
            'due_date' => $data['due_date'],
            'subtotal' => $subtotal,
            'tax_amount' => $tax,
            'total_amount' => $subtotal + $tax,
            'currency' => $shipment->currency ?? 'TZS',
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('finance.invoices.show', $invoice)->with('success', 'Invoice drafted for accountant review.');
    }

    public function showInvoice(Invoice $invoice): View
    {
        $this->ensureInvoice($invoice);
        $invoice->load(['customer', 'shipmentOrder.trips', 'payments']);

        return view('company.finance.invoices.show', compact('invoice'));
    }

    public function sendInvoice(Invoice $invoice): RedirectResponse
    {
        $this->ensureInvoice($invoice);
        abort_if(in_array($invoice->status, ['paid', 'cancelled', 'written_off'], true), 422, 'This invoice cannot be sent.');
        $invoice->update(['status' => 'sent', 'sent_at' => now()]);

        return back()->with('success', 'Invoice marked as sent.');
    }

    public function payments(Request $request): View
    {
        $payments = Payment::with('invoice.customer')
            ->where('tenant_id', $this->tenantId())
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest('paid_at')
            ->paginate(12)
            ->withQueryString();

        $invoices = Invoice::with('customer')
            ->where('tenant_id', $this->tenantId())
            ->whereNotIn('status', ['paid', 'cancelled', 'written_off'])
            ->orderBy('due_date')
            ->get();

        return view('company.finance.payments.index', compact('payments', 'invoices'));
    }

    public function storePayment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'invoice_id' => ['required', Rule::exists('invoices', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'amount' => ['required', 'numeric', 'min:1'],
            'method' => ['required', Rule::in(['mpesa', 'tigopesa', 'airtel_money', 'bank_transfer', 'card', 'flutterwave', 'paystack', 'cash'])],
            'transaction_reference' => ['nullable', 'string', 'max:255'],
            'paid_at' => ['required', 'date'],
        ]);
        $invoice = Invoice::with('payments')->where('tenant_id', $this->tenantId())->findOrFail($data['invoice_id']);
        $payment = Payment::create($data + [
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'currency' => $invoice->currency,
            'status' => 'completed',
        ]);
        $invoice->load('payments');
        if ($invoice->balance_due <= 0) {
            $invoice->update(['status' => 'paid', 'payment_method' => $this->invoicePaymentMethod($payment->method), 'paid_at' => $payment->paid_at]);
            $invoice->shipmentOrder?->update(['payment_status' => 'paid']);
        } elseif ($invoice->status === 'draft') {
            $invoice->update(['status' => 'sent']);
            $invoice->shipmentOrder?->update(['payment_status' => 'partial']);
        }

        return back()->with('success', 'Payment recorded and invoice balance updated.');
    }

    public function expenses(Request $request): View
    {
        $expenses = Expense::with(['tenant', 'trip.vehicle', 'trip.driver', 'driver', 'vehicle', 'maintenanceLog', 'workshopRequest', 'approvedBy', 'createdBy'])
            ->where('tenant_id', $this->tenantId())
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('maintenance_log_id'), fn ($query) => $query->where('maintenance_log_id', $request->maintenance_log_id))
            ->latest('expense_date')
            ->paginate(12)
            ->withQueryString();

        return view('company.finance.expenses.index', array_merge([
            'expenses' => $expenses,
            'approvalLimit' => self::ACCOUNTANT_EXPENSE_LIMIT,
            'createRoute' => $this->expenseCreateRoute(),
        ], $this->expenseFormData()));
    }

    public function createExpense(): View
    {
        return view('company.finance.expenses.create', $this->expenseFormData());
    }

    private function expenseFormData(?Expense $expense = null): array
    {
        return [
            'expensePolicy' => $this->expensePolicy(),
            'vehicles' => Vehicle::where('tenant_id', $this->tenantId())->orderBy('registration_number')->get(),
            'trips' => Trip::with(['vehicle', 'driver'])
                ->where('tenant_id', $this->tenantId())
                ->where(function ($query) use ($expense) {
                    $query->active()
                        ->when($expense?->trip_id, fn ($query) => $query->orWhere('id', $expense->trip_id));
                })
                ->latest()
                ->limit(80)
                ->get(),
            'maintenanceLogs' => MaintenanceLog::with('vehicle')
                ->where('tenant_id', $this->tenantId())
                ->where(function ($query) use ($expense) {
                    $query->whereIn('status', ['scheduled', 'in_progress'])
                        ->when($expense?->maintenance_log_id, fn ($query) => $query->orWhere('id', $expense->maintenance_log_id));
                })
                ->latest('scheduled_at')
                ->limit(60)
                ->get(),
            'workshopRequests' => WorkshopRequest::with('vehicle')
                ->where('tenant_id', $this->tenantId())
                ->where(function ($query) use ($expense) {
                    $query->whereIn('status', ['pending', 'approved', 'purchasing', 'purchased'])
                        ->when($expense?->workshop_request_id, fn ($query) => $query->orWhere('id', $expense->workshop_request_id));
                })
                ->latest()
                ->limit(60)
                ->get(),
            'storeRoute' => $this->expenseStoreRoute(),
            'indexRoute' => $this->expenseIndexRoute(),
        ];
    }

    private function expenseStoreRoute(): string
    {
        return request()->routeIs('owner.*')
            ? route('owner.expenses.store')
            : (request()->routeIs('dispatcher.*') ? route('dispatcher.expenses.store') : route('finance.expenses.store'));
    }

    private function expenseCreateRoute(): string
    {
        return request()->routeIs('owner.*')
            ? route('owner.expenses.create')
            : (request()->routeIs('dispatcher.*') ? route('dispatcher.expenses.create') : route('finance.expenses.create'));
    }

    private function expenseEditRoute(Expense $expense): string
    {
        return request()->routeIs('owner.*')
            ? route('owner.expenses.edit', $expense)
            : (request()->routeIs('dispatcher.*') ? route('dispatcher.expenses.edit', $expense) : route('finance.expenses.edit', $expense));
    }

    private function expenseUpdateRoute(Expense $expense): string
    {
        return request()->routeIs('owner.*')
            ? route('owner.expenses.update', $expense)
            : (request()->routeIs('dispatcher.*') ? route('dispatcher.expenses.update', $expense) : route('finance.expenses.update', $expense));
    }

    private function expenseDestroyRoute(Expense $expense): string
    {
        return request()->routeIs('owner.*')
            ? route('owner.expenses.destroy', $expense)
            : (request()->routeIs('dispatcher.*') ? route('dispatcher.expenses.destroy', $expense) : route('finance.expenses.destroy', $expense));
    }

    private function expenseIndexRoute(): string
    {
        return request()->routeIs('owner.*')
            ? route('owner.expenses.index')
            : (request()->routeIs('dispatcher.*') ? route('dispatcher.expenses.index') : route('finance.expenses.index'));
    }

    public function showExpense(Expense $expense): View
    {
        $expense = Expense::with([
            'tenant',
            'createdBy',
            'approvedBy',
            'trip.vehicle',
            'trip.driver',
            'driver',
            'vehicle',
            'maintenanceLog.vehicle',
            'workshopRequest.vehicle',
        ])
            ->where('tenant_id', $this->tenantId())
            ->findOrFail($expense->id);

        return view('company.finance.expenses.show', [
            'expense' => $expense,
            'backRoute' => request()->routeIs('owner.*')
                ? route('owner.expenses.index')
                : (request()->routeIs('dispatcher.*') ? route('dispatcher.expenses.index') : route('finance.expenses.index')),
            'editRoute' => $this->expenseEditRoute($expense),
            'deleteRoute' => $this->expenseDestroyRoute($expense),
        ]);
    }

    public function editExpense(Expense $expense): View
    {
        $expense = $this->expenseForAction($expense);

        return view('company.finance.expenses.edit', array_merge(
            $this->expenseFormData($expense),
            [
                'expense' => $expense,
                'storeRoute' => $this->expenseUpdateRoute($expense),
                'indexRoute' => $this->expenseIndexRoute(),
            ]
        ));
    }

    public function storeExpense(Request $request): RedirectResponse
    {
        $expensePolicy = $this->expensePolicy();
        $data = $request->validate([
            'category' => ['required', Rule::in(array_merge(array_keys($expensePolicy), ['__new']))],
            'new_category_label' => ['nullable', 'required_if:category,__new', 'string', 'max:120'],
            'new_category_method' => ['nullable', 'required_if:category,__new', 'string', Rule::in(['cash', 'advance', 'partner_station', 'fuel_card', 'company_account', 'purchase_order', 'workshop'])],
            'new_category_approval' => ['nullable', 'required_if:category,__new', 'string', Rule::in(['dispatcher', 'owner', 'accountant'])],
            'new_category_receipt_required' => ['nullable', 'boolean'],
            'amount' => ['required', 'numeric', 'min:0'],
            'vehicle_id' => ['nullable', Rule::exists('vehicles', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'trip_id' => ['nullable', Rule::exists('trips', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'maintenance_log_id' => ['nullable', Rule::exists('maintenance_logs', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'workshop_request_id' => ['nullable', Rule::exists('workshop_requests', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'supplier_name' => ['nullable', 'string', 'max:255'],
            'receipt_number' => ['nullable', 'string', 'max:120'],
            'receipt_photo_url' => ['nullable', 'image', 'max:5120'],
            'expense_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
        ]);

        if ($data['category'] === '__new') {
            $data['category'] = $this->rememberExpenseCategory($data);
            $expensePolicy = $this->expensePolicy();
        }

        $policy = $expensePolicy[$data['category']];
        if (($policy['receipt_required'] ?? false) && blank($data['receipt_number'] ?? null) && ! $request->hasFile('receipt_photo_url')) {
            return back()->withErrors(['receipt_photo_url' => 'A receipt photo or receipt number is required by the company expense policy.'])->withInput();
        }

        $trip = filled($data['trip_id'] ?? null)
            ? Trip::where('tenant_id', $this->tenantId())->find($data['trip_id'])
            : null;

        if ($trip && in_array($trip->status, ['delivered', 'completed', 'cancelled'], true)) {
            return back()->withErrors(['trip_id' => 'Only active trips can be linked to a new expense. Leave trip empty for vehicle-only expenses.'])->withInput();
        }

        if ($trip && filled($data['vehicle_id'] ?? null) && $trip->vehicle_id !== $data['vehicle_id']) {
            return back()->withErrors(['trip_id' => 'The selected trip does not belong to the selected vehicle.'])->withInput();
        }

        $vehicleId = $data['vehicle_id'] ?? $trip?->vehicle_id;
        $customCategory = $policy['custom'] ?? false ? $policy['label'] : null;
        $category = $customCategory ? 'other' : $data['category'];
        $approvalFlow = ($policy['approval_flow_enabled'] ?? false)
            ? ApprovalFlow::normalize($policy['approval_flow'] ?? [$policy['approval'] ?? 'dispatcher'])
            : ApprovalFlow::normalize([$policy['approval'] ?? 'dispatcher']);
        $requiresOwner = in_array('owner', $approvalFlow, true) && auth()->user()?->role !== 'company_admin';
        $autoApproved = count($approvalFlow) === 1 && ApprovalFlow::userMatchesStep(auth()->user(), $approvalFlow[0]);
        $receiptPhoto = $request->hasFile('receipt_photo_url')
            ? 'storage/'.$request->file('receipt_photo_url')->store('company/expenses', 'public')
            : null;

        $expense = Expense::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'trip_id' => $data['trip_id'] ?? null,
            'driver_id' => $trip?->driver_id,
            'vehicle_id' => $vehicleId,
            'maintenance_log_id' => $data['maintenance_log_id'] ?? null,
            'workshop_request_id' => $data['workshop_request_id'] ?? null,
            'category' => $category,
            'custom_category' => $customCategory,
            'amount' => (float) $data['amount'],
            'currency' => auth()->user()->tenant?->settings['currency'] ?? 'TZS',
            'description' => $this->manualExpenseDescription($data, $policy),
            'receipt_photo_url' => $receiptPhoto,
            'receipt_number' => $data['receipt_number'] ?? null,
            'supplier_name' => $data['supplier_name'] ?? null,
            'expense_date' => $data['expense_date'] ?? now()->toDateString(),
            'status' => $autoApproved ? 'approved' : 'pending',
            'source_role' => auth()->user()?->role ?? 'staff',
            'created_by' => auth()->id(),
            'approved_by' => $autoApproved ? auth()->id() : null,
            'approved_at' => $autoApproved ? now() : null,
            'approval_flow' => $autoApproved ? [] : $approvalFlow,
            'approval_step' => 0,
            'approval_history' => [],
            'fraud_flag' => $requiresOwner,
            'fraud_reason' => $requiresOwner ? 'Owner approval required by company expense policy.' : null,
        ]);

        if ($expense->status === 'approved') {
            $this->syncMaintenanceExpenseCost($expense);
        }

        return back()->with('success', $autoApproved ? 'Expense recorded and approved.' : 'Expense recorded for approval.');
    }

    public function updateExpense(Request $request, Expense $expense): RedirectResponse
    {
        $expense = $this->expenseForAction($expense);
        abort_if($expense->status === 'reimbursed', 422, 'Reimbursed expenses are locked. Create an adjustment expense instead.');

        $expensePolicy = $this->expensePolicy();
        $data = $request->validate([
            'category' => ['required', Rule::in(array_merge(array_keys($expensePolicy), ['__new']))],
            'new_category_label' => ['nullable', 'required_if:category,__new', 'string', 'max:120'],
            'new_category_method' => ['nullable', 'required_if:category,__new', 'string', Rule::in(['cash', 'advance', 'partner_station', 'fuel_card', 'company_account', 'purchase_order', 'workshop'])],
            'new_category_approval' => ['nullable', 'required_if:category,__new', 'string', Rule::in(['dispatcher', 'owner', 'accountant'])],
            'new_category_receipt_required' => ['nullable', 'boolean'],
            'amount' => ['required', 'numeric', 'min:0'],
            'vehicle_id' => ['nullable', Rule::exists('vehicles', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'trip_id' => ['nullable', Rule::exists('trips', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'maintenance_log_id' => ['nullable', Rule::exists('maintenance_logs', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'workshop_request_id' => ['nullable', Rule::exists('workshop_requests', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'supplier_name' => ['nullable', 'string', 'max:255'],
            'receipt_number' => ['nullable', 'string', 'max:120'],
            'receipt_photo_url' => ['nullable', 'image', 'max:5120'],
            'expense_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
        ]);

        if ($data['category'] === '__new') {
            $data['category'] = $this->rememberExpenseCategory($data);
            $expensePolicy = $this->expensePolicy();
        }

        $policy = $expensePolicy[$data['category']];
        if (($policy['receipt_required'] ?? false) && blank($data['receipt_number'] ?? null) && ! $request->hasFile('receipt_photo_url') && blank($expense->receipt_photo_url)) {
            return back()->withErrors(['receipt_photo_url' => 'A receipt photo or receipt number is required by the company expense policy.'])->withInput();
        }

        $trip = filled($data['trip_id'] ?? null)
            ? Trip::where('tenant_id', $this->tenantId())->find($data['trip_id'])
            : null;

        if ($trip && $trip->id !== $expense->trip_id && in_array($trip->status, ['delivered', 'completed', 'cancelled'], true)) {
            return back()->withErrors(['trip_id' => 'Only active trips can be linked to an expense. Leave trip empty for vehicle-only expenses.'])->withInput();
        }

        if ($trip && filled($data['vehicle_id'] ?? null) && $trip->vehicle_id !== $data['vehicle_id']) {
            return back()->withErrors(['trip_id' => 'The selected trip does not belong to the selected vehicle.'])->withInput();
        }

        $receiptPhoto = $expense->receipt_photo_url;
        if ($request->hasFile('receipt_photo_url')) {
            $this->deleteExpenseReceipt($expense);
            $receiptPhoto = 'storage/'.$request->file('receipt_photo_url')->store('company/expenses', 'public');
        }

        $customCategory = $policy['custom'] ?? false ? $policy['label'] : null;
        $category = $customCategory ? 'other' : $data['category'];
        $approvalFlow = ($policy['approval_flow_enabled'] ?? false)
            ? ApprovalFlow::normalize($policy['approval_flow'] ?? [$policy['approval'] ?? 'dispatcher'])
            : ApprovalFlow::normalize([$policy['approval'] ?? 'dispatcher']);
        $vehicleId = $data['vehicle_id'] ?? $trip?->vehicle_id;

        $expense->update([
            'trip_id' => $data['trip_id'] ?? null,
            'driver_id' => $trip?->driver_id,
            'vehicle_id' => $vehicleId,
            'maintenance_log_id' => $data['maintenance_log_id'] ?? null,
            'workshop_request_id' => $data['workshop_request_id'] ?? null,
            'category' => $category,
            'custom_category' => $customCategory,
            'amount' => (float) $data['amount'],
            'description' => $this->manualExpenseDescription($data, $policy),
            'receipt_photo_url' => $receiptPhoto,
            'receipt_number' => $data['receipt_number'] ?? null,
            'supplier_name' => $data['supplier_name'] ?? null,
            'expense_date' => $data['expense_date'] ?? now()->toDateString(),
            'approval_flow' => $expense->status === 'pending' ? $approvalFlow : $expense->approval_flow,
        ]);

        if (in_array($expense->status, ['approved', 'reimbursed'], true)) {
            $this->syncMaintenanceExpenseCost($expense->fresh());
        }

        return redirect($this->expenseEditRoute($expense))->with('success', 'Expense updated.');
    }

    public function destroyExpense(Expense $expense): RedirectResponse
    {
        $expense = $this->expenseForAction($expense);
        abort_if($expense->status === 'reimbursed', 422, 'Reimbursed expenses are locked. Create an adjustment expense instead.');

        $this->deleteExpenseReceipt($expense);
        $expense->delete();

        return redirect($this->expenseIndexRoute())->with('success', 'Expense deleted.');
    }

    public function approveExpense(Expense $expense): RedirectResponse
    {
        $expense = $this->expenseForAction($expense);
        abort_if((float) $expense->amount > self::ACCOUNTANT_EXPENSE_LIMIT, 422, 'This expense exceeds the accountant approval limit. Escalate it to the owner.');
        $this->ensureExpenseReceiptCanApprove($expense);
        abort_unless(ApprovalFlow::canApprove($expense, auth()->user()), 403, 'This expense is waiting for '.$expense->current_approval_step_label.'.');

        $complete = ApprovalFlow::advance($expense, auth()->user());

        if ($complete) {
            $expense->forceFill(['status' => 'approved', 'approved_by' => auth()->id(), 'approved_at' => now(), 'fraud_flag' => false])->save();
            $this->syncMaintenanceExpenseCost($expense);

            return back()->with('success', 'Expense fully approved for reimbursement.');
        }

        $expense->save();

        return back()->with('success', 'Approval recorded. Next step: '.$expense->fresh()->current_approval_step_label.'.');
    }

    public function reimburseExpense(Expense $expense): RedirectResponse
    {
        $expense = $this->expenseForAction($expense);
        abort_unless($expense->status === 'approved', 422, 'Only approved expenses can be marked reimbursed.');
        $expense->update(['status' => 'reimbursed']);

        return back()->with('success', 'Expense marked as reimbursed.');
    }

    public function rejectExpense(Request $request, Expense $expense): RedirectResponse
    {
        $expense = $this->expenseForAction($expense);
        $data = $request->validate(['reason' => ['required', 'string']]);
        $expense->update(['status' => 'rejected', 'fraud_reason' => $data['reason']]);

        return back()->with('success', 'Expense rejected with accountant notes.');
    }

    public function escalateExpense(Request $request, Expense $expense): RedirectResponse
    {
        $expense = $this->expenseForAction($expense);
        $data = $request->validate(['recommendation' => ['required', 'string']]);
        $expense->update(['fraud_flag' => true, 'fraud_reason' => 'Owner review requested: '.$data['recommendation']]);

        return back()->with('success', 'Expense escalated for owner review.');
    }

    public function advances(): View
    {
        $advances = DriverAdvance::with(['driver', 'trip'])
            ->where('tenant_id', $this->tenantId())
            ->latest('issued_at')
            ->paginate(12);

        return view('company.finance.advances.index', compact('advances'));
    }

    public function reconcileAdvance(Request $request, DriverAdvance $advance): RedirectResponse
    {
        $this->ensureAdvance($advance);
        $data = $request->validate([
            'reconciled_amount' => ['required', 'numeric', 'min:0'],
            'balance_returned' => ['nullable', 'numeric', 'min:0'],
            'adjustment_reason' => ['nullable', 'string'],
        ]);
        $balanceReturned = (float) ($data['balance_returned'] ?? 0);
        $used = (float) $data['reconciled_amount'];
        $status = 'partially_used';
        if ($used + $balanceReturned >= (float) $advance->amount) {
            $status = 'fully_reconciled';
        }
        if ($used > (float) $advance->amount) {
            $status = 'over_spent';
        }
        $advance->update([
            'reconciled_amount' => $used,
            'balance_returned' => $balanceReturned,
            'adjustment_reason' => $data['adjustment_reason'] ?? null,
            'reconciled_at' => now(),
            'reconciled_by' => auth()->id(),
            'status' => $status,
        ]);

        return back()->with('success', 'Driver advance reconciled.');
    }

    public function reports(): View
    {
        return app(FinanceDashboardController::class)();
    }

    private function tenantId(): string
    {
        abort_unless(auth()->user()?->tenant_id, 403);
        return auth()->user()->tenant_id;
    }

    private function nextInvoiceNumber(): string
    {
        return TenantReference::make('INV', Invoice::where('tenant_id', $this->tenantId())->whereDate('created_at', today())->count() + 1, $this->tenantId());
    }

    private function invoicePaymentMethod(string $method): string
    {
        return match ($method) {
            'mpesa', 'tigopesa', 'airtel_money' => 'mobile_money',
            default => $method,
        };
    }

    private function ensureInvoice(Invoice $invoice): void
    {
        abort_unless($invoice->tenant_id === $this->tenantId(), 404);
    }

    private function printSettings(): array
    {
        $tenant = auth()->user()->tenant;

        return array_merge([
            'brand_name' => $tenant?->name ?? 'TruckFlow',
            'phone' => $tenant?->phone,
            'email' => $tenant?->email,
            'address' => $tenant?->address,
            'tax_id' => $tenant?->tax_id,
            'invoice_terms' => 'Thank you for choosing us.',
            'footer_note' => 'Powered by TruckFlow',
            'accent_color' => '#206bc4',
            'logo_url' => $tenant?->logo_url,
            'show_logo' => true,
        ], $tenant?->settings['print'] ?? []);
    }

    private function ensureExpense(Expense $expense): void
    {
        abort_unless($expense->tenant_id === $this->tenantId(), 404);
    }

    private function expenseForAction(Expense $expense): Expense
    {
        return Expense::with([
            'tenant',
            'createdBy',
            'approvedBy',
            'trip.vehicle',
            'trip.driver',
            'driver',
            'vehicle',
            'maintenanceLog.vehicle',
            'workshopRequest.vehicle',
        ])
            ->where('tenant_id', $this->tenantId())
            ->findOrFail($expense->id);
    }

    private function ensureExpenseReceiptCanApprove(Expense $expense): void
    {
        abort_if($expense->receipt_required && ! $expense->has_receipt, 422, 'A receipt is required before approving this expense.');
        abort_if($expense->duplicate_receipt_count > 0, 422, 'This receipt number appears on another expense. Escalate or reject it before approval.');
    }

    private function ensureAdvance(DriverAdvance $advance): void
    {
        abort_unless($advance->tenant_id === $this->tenantId(), 404);
    }

    private function expensePolicy(): array
    {
        $tenant = auth()->user()->tenant;
        $policy = $tenant?->settings['expense_policy'] ?? [];
        $customCategories = collect($tenant?->settings['expense_categories'] ?? [])
            ->mapWithKeys(fn ($category) => [$category['key'] => array_merge($category, ['custom' => true])])
            ->all();

        $categories = collect(Expense::defaultExpensePolicy() + $customCategories);

        if (auth()->user()?->role === 'dispatcher') {
            $categories = $categories->except(['insurance', 'road_license', 'permits']);
        }

        return $categories
            ->map(fn (array $defaults, string $category) => array_merge($defaults, $policy[$category] ?? []))
            ->all();
    }

    private function manualExpenseDescription(array $data, array $policy): ?string
    {
        return trim(implode("\n", array_filter([
            'Method: '.ucwords(str_replace('_', ' ', $policy['method'] ?? 'cash')),
            'Approval: '.ucfirst($policy['approval'] ?? 'dispatcher'),
            filled($data['supplier_name'] ?? null) ? 'Supplier: '.$data['supplier_name'] : null,
            $data['description'] ?? null,
        ]))) ?: null;
    }

    private function deleteExpenseReceipt(Expense $expense): void
    {
        if (! $expense->receipt_photo_url) {
            return;
        }

        $path = Str::after($expense->receipt_photo_url, 'storage/');
        if ($path !== $expense->receipt_photo_url) {
            Storage::disk('public')->delete($path);
        }
    }

    private function rememberExpenseCategory(array $data): string
    {
        $tenant = auth()->user()->tenant;
        $settings = $tenant->settings ?? [];
        $categories = collect($settings['expense_categories'] ?? []);
        $label = trim($data['new_category_label']);
        $key = Str::slug($label, '_');

        if (! $categories->contains('key', $key)) {
            $categories->push([
                'key' => $key,
                'label' => $label,
                'method' => $data['new_category_method'] ?? 'cash',
                'approval' => $data['new_category_approval'] ?? 'dispatcher',
                'receipt_required' => (bool) ($data['new_category_receipt_required'] ?? false),
                'partner_stations' => [],
                'custom' => true,
            ]);

            $settings['expense_categories'] = $categories->values()->all();
            $settings['expense_policy'][$key] = [
                'label' => $label,
                'method' => $data['new_category_method'] ?? 'cash',
                'approval' => $data['new_category_approval'] ?? 'dispatcher',
                'receipt_required' => (bool) ($data['new_category_receipt_required'] ?? false),
                'partner_stations' => [],
            ];
            $tenant->settings = $settings;
            $tenant->save();
        }

        return $key;
    }

    private function syncMaintenanceExpenseCost(Expense $expense): void
    {
        if (! $expense->maintenance_log_id || ! in_array($expense->category, ['repair', 'tyres', 'other'], true)) {
            return;
        }

        $maintenance = MaintenanceLog::where('tenant_id', $this->tenantId())->find($expense->maintenance_log_id);
        if (! $maintenance) {
            return;
        }

        $expenseTotal = (float) Expense::where('tenant_id', $this->tenantId())
            ->where('maintenance_log_id', $maintenance->id)
            ->where('status', 'approved')
            ->sum('amount');

        $maintenance->update([
            'estimated_cost' => max((float) $maintenance->estimated_cost, $expenseTotal),
            'total_cost' => max((float) $maintenance->total_cost, $expenseTotal),
        ]);
    }
}
