<?php

namespace App\Http\Controllers\Company\Owner;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\MaintenanceLog;
use App\Models\SparePart;
use App\Models\SparePartMovement;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehiclePart;
use App\Models\WorkshopRequest;
use App\Models\WorkshopRequestItem;
use App\Models\WorkshopPurchaseOrder;
use App\Models\WorkshopPurchaseOrderItem;
use App\Models\WorkshopSupplier;
use App\Support\ApprovalFlow;
use App\Support\TenantReference;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WorkshopController extends Controller
{
    public function index(Request $request): View
    {
        $tenantId = $this->tenantId();
        $parts = SparePart::where('tenant_id', $tenantId)
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->category))
            ->when($request->boolean('low_stock'), fn ($query) => $query->whereColumn('current_stock', '<=', 'reorder_level'))
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('part_number', 'like', '%'.$request->search.'%')
                    ->orWhere('brand', 'like', '%'.$request->search.'%');
            }))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('company.owner.workshop.index', [
            'parts' => $parts,
            'lowStock' => SparePart::where('tenant_id', $tenantId)->whereColumn('current_stock', '<=', 'reorder_level')->orderBy('current_stock')->limit(8)->get(),
            'allParts' => SparePart::where('tenant_id', $tenantId)->orderBy('name')->get(),
            'requests' => WorkshopRequest::with(['items.part', 'vehicle', 'maintenanceLog'])->where('tenant_id', $tenantId)->latest()->limit(10)->get(),
            'purchaseOrders' => WorkshopPurchaseOrder::with(['items.part', 'workshopRequest.vehicle'])->where('tenant_id', $tenantId)->latest()->limit(12)->get(),
            'suppliers' => WorkshopSupplier::where('tenant_id', $tenantId)->where('is_active', true)->orderBy('name')->get(),
            'procurement' => $this->procurementSettings(),
            'movements' => SparePartMovement::with(['part', 'vehicle', 'maintenanceLog', 'workshopRequest'])->where('tenant_id', $tenantId)->latest()->limit(12)->get(),
            'vehicles' => Vehicle::where('tenant_id', $tenantId)->where('status', '!=', 'retired')->orderBy('registration_number')->get(),
            'maintenanceLogs' => MaintenanceLog::with('vehicle')->where('tenant_id', $tenantId)->whereIn('status', ['scheduled', 'in_progress'])->latest('scheduled_at')->limit(50)->get(),
            'mechanics' => User::where('tenant_id', $tenantId)->where('role', 'mechanic')->where('is_active', true)->orderBy('name')->get(),
            'categories' => ['filter', 'brake_pad', 'bearing', 'tyre', 'oil', 'electrical', 'battery', 'body', 'engine', 'other'],
            'workshopUsesOperationLocation' => $this->workshopUsesOperationLocation(),
            'operationLocations' => $this->operationLocations(),
            'defaultOperationLocation' => $this->defaultOperationLocation(),
        ]);
    }

    public function storePart(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'part_number' => ['required', 'string', 'max:100', Rule::unique('spare_parts')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in($this->categories())],
            'brand' => ['nullable', 'string', 'max:100'],
            'compatible_vehicles' => ['nullable', 'string'],
            'current_stock' => ['required', 'integer', 'min:0'],
            'reorder_level' => ['required', 'integer', 'min:0'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'supplier_name' => ['nullable', 'string', 'max:255'],
            'supplier_contact' => ['nullable', 'string', 'max:80'],
        ]);

        $data['compatible_vehicles'] = filled($data['compatible_vehicles'] ?? null) ? array_values(array_filter(array_map('trim', explode(',', $data['compatible_vehicles'])))) : null;

        SparePart::create($data + [
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Spare part added to workshop inventory.');
    }

    public function purchase(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'spare_part_id' => ['required', Rule::exists('spare_parts', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'vehicle_id' => ['nullable', Rule::exists('vehicles', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'maintenance_log_id' => ['nullable', Rule::exists('maintenance_logs', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'reference_number' => ['nullable', 'string', 'max:120'],
            'duplicate_override_reason' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'operation_location' => ['nullable', 'string', 'max:120'],
        ]);
        $data['operation_location'] = $this->validatedOperationLocation($request);

        $part = SparePart::where('tenant_id', $this->tenantId())->findOrFail($data['spare_part_id']);
        $duplicates = $this->recentDuplicatePurchases($part, $data['vehicle_id'] ?? null);
        if ($duplicates->isNotEmpty() && blank($data['duplicate_override_reason'] ?? null)) {
            return back()->withInput()->with('duplicate_warning', [
                'part' => $part->name,
                'count' => $duplicates->count(),
                'message' => 'Recent purchase exists for this part'.(($data['vehicle_id'] ?? null) ? ' and vehicle' : '').'. Add an override reason to continue.',
            ]);
        }

        DB::transaction(function () use ($part, $data) {
            $quantity = (int) $data['quantity'];
            $unitCost = (float) $data['unit_cost'];
            $part->increment('current_stock', $quantity);
            $part->update([
                'unit_cost' => $unitCost,
                'last_purchase_date' => now()->toDateString(),
                'last_purchase_cost' => $unitCost,
            ]);

            SparePartMovement::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'spare_part_id' => $part->id,
                'vehicle_id' => $data['vehicle_id'] ?? null,
                'maintenance_log_id' => $data['maintenance_log_id'] ?? null,
                'movement_type' => 'purchase',
                'quantity' => $quantity,
                'unit_cost' => $unitCost,
                'total_cost' => $quantity * $unitCost,
                'reference_number' => $data['reference_number'] ?? null,
                'duplicate_override_reason' => $data['duplicate_override_reason'] ?? null,
                'operation_location' => $data['operation_location'],
                'performed_by' => auth()->id(),
                'notes' => $data['notes'] ?? null,
            ]);

            Expense::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'trip_id' => null,
                'driver_id' => null,
                'vehicle_id' => $data['vehicle_id'] ?? null,
                'maintenance_log_id' => $data['maintenance_log_id'] ?? null,
                'workshop_request_id' => null,
                'category' => $part->category === 'tyre' ? 'tyres' : 'repair',
                'amount' => $quantity * $unitCost,
                'currency' => auth()->user()->tenant?->settings['currency'] ?? 'TZS',
                'description' => trim('Workshop purchase: '.$part->name."\n".($data['notes'] ?? '')),
                'receipt_number' => $data['reference_number'] ?? null,
                'supplier_name' => $part->supplier_name,
                'expense_date' => now()->toDateString(),
                'status' => 'approved',
                'source_role' => auth()->user()?->role ?? 'company_admin',
                'created_by' => auth()->id(),
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            if (!empty($data['maintenance_log_id'])) {
                WorkshopRequest::where('tenant_id', $this->tenantId())
                    ->where('source_type', 'maintenance_schedule')
                    ->where('source_id', $data['maintenance_log_id'])
                    ->whereIn('status', ['purchasing', 'approved'])
                    ->update([
                        'status' => 'purchased',
                        'purchased_by' => auth()->id(),
                        'purchased_at' => now(),
                    ]);
            }
        });

        return back()->with('success', 'Purchase recorded and spare part stock updated.');
    }

    public function storePurchaseOrder(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'workshop_request_id' => ['nullable', Rule::exists('workshop_requests', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'workshop_supplier_id' => ['nullable', Rule::exists('workshop_suppliers', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'supplier_name' => ['required', 'string', 'max:255'],
            'supplier_contact' => ['nullable', 'string', 'max:120'],
            'supplier_address' => ['nullable', 'string', 'max:255'],
            'expected_delivery_date' => ['nullable', 'date'],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'terms' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.spare_part_id' => ['nullable', Rule::exists('spare_parts', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'items.*.item_name' => ['nullable', 'string', 'max:255'],
            'items.*.part_number' => ['nullable', 'string', 'max:100'],
            'items.*.category' => ['nullable', Rule::in($this->categories())],
            'items.*.quantity_ordered' => ['required', 'integer', 'min:1'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0'],
            'items.*.notes' => ['nullable', 'string'],
            'operation_location' => ['nullable', 'string', 'max:120'],
        ]);
        $data['operation_location'] = $this->validatedOperationLocation($request);

        foreach ($data['items'] as $line) {
            if (empty($line['spare_part_id']) && blank($line['item_name'] ?? null)) {
                return back()->withInput()->withErrors(['items' => 'Each purchase order line needs a catalog part or a custom item name.']);
            }
        }

        DB::transaction(function () use ($data) {
            $approvalRequired = $this->poApprovalRequired();
            $approvalFlow = ApprovalFlow::normalize($this->procurementSettings()['po_approval_flow'] ?? ['company_admin']);
            $supplier = $this->resolveSupplier($data);
            $order = WorkshopPurchaseOrder::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'po_number' => $approvalRequired ? null : $this->nextPurchaseOrderNumber(),
                'workshop_request_id' => $data['workshop_request_id'] ?? null,
                'workshop_supplier_id' => $supplier->id,
                'supplier_name' => $supplier->name,
                'supplier_contact' => $supplier->contact,
                'supplier_address' => $supplier->address,
                'operation_location' => $data['operation_location'] ?: $this->operationLocationFromWorkshopRequest($data['workshop_request_id'] ?? null),
                'expected_delivery_date' => $data['expected_delivery_date'] ?? null,
                'status' => $approvalRequired ? 'requested' : 'approved',
                'tax_rate' => $data['tax_rate'] ?? 0,
                'terms' => $data['terms'] ?? null,
                'notes' => $data['notes'] ?? null,
                'approval_flow' => $approvalRequired ? $approvalFlow : [],
                'approval_step' => 0,
                'approval_history' => [],
                'created_by' => auth()->id(),
                'approved_by' => $approvalRequired ? null : auth()->id(),
                'approved_at' => $approvalRequired ? null : now(),
            ]);

            $subtotal = $this->syncPurchaseOrderItems($order, $data['items'], $supplier);

            $taxRate = (float) ($data['tax_rate'] ?? 0);
            $taxAmount = round($subtotal * ($taxRate / 100), 2);

            $order->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $subtotal + $taxAmount,
            ]);

            if (!empty($data['workshop_request_id'])) {
                WorkshopRequest::where('tenant_id', $this->tenantId())
                    ->where('id', $data['workshop_request_id'])
                    ->update(['status' => 'purchasing']);
            }
        });

        return back()->with('success', $this->poApprovalRequired()
            ? 'Purchase order request created. Approve it before sending to supplier.'
            : 'Purchase order created and ready to print or receive.');
    }

    public function approvePurchaseOrder(WorkshopPurchaseOrder $purchaseOrder): RedirectResponse
    {
        $this->ensurePurchaseOrder($purchaseOrder);

        if ($purchaseOrder->status === 'requested') {
            abort_unless(ApprovalFlow::canApprove($purchaseOrder, auth()->user()), 403, 'This purchase order is waiting for '.$purchaseOrder->current_approval_step_label.'.');

            $complete = ApprovalFlow::advance($purchaseOrder, auth()->user());

            if ($complete) {
                $purchaseOrder->forceFill([
                    'po_number' => $purchaseOrder->po_number ?: $this->nextPurchaseOrderNumber(),
                    'status' => 'approved',
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ])->save();

                return back()->with('success', 'Purchase order fully approved and ready to print or send.');
            }

            $purchaseOrder->save();

            return back()->with('success', 'Approval recorded. Next step: '.$purchaseOrder->fresh()->current_approval_step_label.'.');
        }

        return back()->with('success', 'Purchase order approved and ready to print or send.');
    }

    public function updatePurchaseOrder(Request $request, WorkshopPurchaseOrder $purchaseOrder): RedirectResponse
    {
        $this->ensurePurchaseOrder($purchaseOrder);
        abort_if($purchaseOrder->items()->where('quantity_received', '>', 0)->exists(), 422, 'Received purchase orders cannot be edited. Create a new PO or adjust stock with a controlled movement.');

        $data = $request->validate([
            'workshop_supplier_id' => ['nullable', Rule::exists('workshop_suppliers', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'supplier_name' => ['required', 'string', 'max:255'],
            'supplier_contact' => ['nullable', 'string', 'max:120'],
            'supplier_address' => ['nullable', 'string', 'max:255'],
            'expected_delivery_date' => ['nullable', 'date'],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'terms' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.spare_part_id' => ['nullable', Rule::exists('spare_parts', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'items.*.item_name' => ['nullable', 'string', 'max:255'],
            'items.*.part_number' => ['nullable', 'string', 'max:100'],
            'items.*.category' => ['nullable', Rule::in($this->categories())],
            'items.*.quantity_ordered' => ['required', 'integer', 'min:1'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0'],
            'items.*.notes' => ['nullable', 'string'],
            'operation_location' => ['nullable', 'string', 'max:120'],
        ]);
        $data['operation_location'] = $this->validatedOperationLocation($request);

        foreach ($data['items'] as $line) {
            if (empty($line['spare_part_id']) && blank($line['item_name'] ?? null)) {
                return back()->withInput()->withErrors(['items' => 'Each purchase order line needs a catalog part or a custom item name.']);
            }
        }

        DB::transaction(function () use ($purchaseOrder, $data) {
            $supplier = $this->resolveSupplier($data);
            $purchaseOrder->items()->delete();

            $subtotal = $this->syncPurchaseOrderItems($purchaseOrder, $data['items'], $supplier);
            $taxRate = (float) ($data['tax_rate'] ?? 0);
            $taxAmount = round($subtotal * ($taxRate / 100), 2);

            $purchaseOrder->update([
                'workshop_supplier_id' => $supplier->id,
                'supplier_name' => $supplier->name,
                'supplier_contact' => $supplier->contact,
                'supplier_address' => $supplier->address,
                'operation_location' => $data['operation_location'],
                'expected_delivery_date' => $data['expected_delivery_date'] ?? null,
                'tax_rate' => $taxRate,
                'tax_amount' => $taxAmount,
                'subtotal' => $subtotal,
                'total_amount' => $subtotal + $taxAmount,
                'terms' => $data['terms'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);
        });

        return back()->with('success', 'Purchase order updated.');
    }

    public function cancelPurchaseOrder(WorkshopPurchaseOrder $purchaseOrder): RedirectResponse
    {
        $this->ensurePurchaseOrder($purchaseOrder);
        abort_if($purchaseOrder->items()->where('quantity_received', '>', 0)->exists(), 422, 'Received purchase orders cannot be cancelled.');

        $purchaseOrder->update(['status' => 'cancelled']);

        return back()->with('success', 'Purchase order cancelled.');
    }

    public function destroyPurchaseOrder(WorkshopPurchaseOrder $purchaseOrder): RedirectResponse
    {
        $this->ensurePurchaseOrder($purchaseOrder);
        abort_if($purchaseOrder->items()->where('quantity_received', '>', 0)->exists(), 422, 'Received purchase orders cannot be deleted.');

        $purchaseOrder->delete();

        return back()->with('success', 'Purchase order deleted.');
    }

    public function receivePurchaseOrder(Request $request, WorkshopPurchaseOrder $purchaseOrder): RedirectResponse
    {
        $this->ensurePurchaseOrder($purchaseOrder);
        abort_if(!in_array($purchaseOrder->status, ['approved', 'sent', 'partially_received'], true), 422, 'Only approved purchase orders can receive goods.');

        $data = $request->validate([
            'received' => ['required', 'array'],
            'received.*' => ['nullable', 'integer', 'min:0'],
            'reference_number' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($purchaseOrder, $data) {
            $purchaseOrder->load('items.part', 'workshopRequest.items');

            foreach ($purchaseOrder->items as $item) {
                $quantity = min((int) ($data['received'][$item->id] ?? 0), $item->pending_quantity);
                if ($quantity <= 0 || ! $item->part) {
                    continue;
                }

                $item->part->increment('current_stock', $quantity);
                $item->part->update([
                    'unit_cost' => $item->unit_cost,
                    'last_purchase_date' => now()->toDateString(),
                    'last_purchase_cost' => $item->unit_cost,
                ]);

                $item->increment('quantity_received', $quantity);

                SparePartMovement::create([
                    'id' => (string) Str::uuid(),
                    'tenant_id' => $this->tenantId(),
                    'spare_part_id' => $item->part->id,
                    'workshop_request_id' => $purchaseOrder->workshop_request_id,
                    'movement_type' => 'purchase',
                    'quantity' => $quantity,
                    'unit_cost' => $item->unit_cost,
                    'total_cost' => $quantity * (float) $item->unit_cost,
                    'reference_number' => $data['reference_number'] ?? $purchaseOrder->po_number,
                    'operation_location' => $purchaseOrder->operation_location,
                    'performed_by' => auth()->id(),
                    'notes' => trim('Goods received from PO '.($purchaseOrder->po_number ?: 'pending')."\n".($data['notes'] ?? '')),
                ]);

                if ($purchaseOrder->workshop_request_id) {
                    $requestItem = WorkshopRequestItem::where('tenant_id', $this->tenantId())
                        ->where('workshop_request_id', $purchaseOrder->workshop_request_id)
                        ->where('spare_part_id', $item->spare_part_id)
                        ->first();

                    if ($requestItem) {
                        $requestItem->increment('quantity_purchased', $quantity, ['status' => 'purchased']);
                    }
                }
            }

            $purchaseOrder->refresh();
            $purchaseOrder->load('items');
            $fullyReceived = $purchaseOrder->items->every(fn ($item) => $item->quantity_received >= $item->quantity_ordered);
            $partiallyReceived = $purchaseOrder->items->contains(fn ($item) => $item->quantity_received > 0);

            $purchaseOrder->update([
                'status' => $fullyReceived ? 'received' : ($partiallyReceived ? 'partially_received' : $purchaseOrder->status),
                'received_by' => $partiallyReceived ? auth()->id() : $purchaseOrder->received_by,
                'received_at' => $partiallyReceived ? now() : $purchaseOrder->received_at,
            ]);

            if ($purchaseOrder->workshop_request_id && $partiallyReceived) {
                $purchaseOrder->workshopRequest?->items()->update(['status' => $fullyReceived ? 'purchased' : 'purchase_required']);
                $purchaseOrder->workshopRequest?->update([
                    'status' => $fullyReceived ? 'purchased' : 'purchasing',
                    'purchased_by' => auth()->id(),
                    'purchased_at' => now(),
                ]);
            }
        });

        return back()->with('success', 'Goods received and inventory updated.');
    }

    public function printPurchaseOrder(WorkshopPurchaseOrder $purchaseOrder): View
    {
        $this->ensurePurchaseOrder($purchaseOrder);
        abort_if($this->poApprovalRequired() && $purchaseOrder->status === 'requested', 422, 'This purchase order must be approved before printing.');

        return view('company.owner.workshop.purchase-order-print', [
            'purchaseOrder' => $purchaseOrder->loadMissing(['items.part', 'creator', 'approver', 'receiver', 'workshopRequest.vehicle', 'supplier']),
            'tenant' => auth()->user()->tenant,
            'print' => $this->printSettings(),
        ]);
    }

    public function requestPart(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'maintenance_log_id' => ['nullable', Rule::exists('maintenance_logs', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'vehicle_id' => ['required', Rule::exists('vehicles', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'spare_part_id' => ['required', Rule::exists('spare_parts', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'quantity_requested' => ['required', 'integer', 'min:1'],
            'urgency' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'description' => ['nullable', 'string'],
            'operation_location' => ['nullable', 'string', 'max:120'],
        ]);
        $data['operation_location'] = $this->validatedOperationLocation($request) ?: $this->operationLocationFromMaintenance($data['maintenance_log_id'] ?? null);

        DB::transaction(function () use ($data) {
            $workshopRequest = WorkshopRequest::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'request_number' => $this->nextRequestNumber(),
                'vehicle_id' => $data['vehicle_id'],
                'source_type' => filled($data['maintenance_log_id'] ?? null) ? 'maintenance_schedule' : 'manual',
                'source_id' => $data['maintenance_log_id'] ?? null,
                'operation_location' => $data['operation_location'],
                'urgency' => $data['urgency'],
                'status' => 'pending',
                'description' => $data['description'] ?? null,
                'requested_by' => auth()->id(),
            ]);

            WorkshopRequestItem::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'workshop_request_id' => $workshopRequest->id,
                'spare_part_id' => $data['spare_part_id'],
                'quantity_requested' => $data['quantity_requested'],
                'status' => 'pending',
            ]);
        });

        return back()->with('success', 'Workshop request created and linked to the vehicle.');
    }

    public function approveRequest(Request $request, WorkshopRequest $workshopRequest): RedirectResponse
    {
        $this->ensureRequest($workshopRequest);
        abort_unless($workshopRequest->status === 'pending', 422, 'Only pending part requests can be approved.');

        $data = $request->validate([
            'quantity_approved' => ['required', 'integer', 'min:1'],
            'approval_notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($workshopRequest, $data) {
            $workshopRequest->load('items.part');
            $workshopRequest->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'approval_notes' => $data['approval_notes'] ?? null,
            ]);

            foreach ($workshopRequest->items as $item) {
                $approved = min((int) $data['quantity_approved'], (int) $item->quantity_requested);
                $available = $item->part->available_stock;
                $status = $available >= $approved ? 'approved' : 'purchase_required';
                $item->update([
                    'quantity_approved' => $approved,
                    'unit_cost' => $item->part->unit_cost,
                    'total_cost' => $approved * (float) $item->part->unit_cost,
                    'status' => $status,
                ]);

                if ($status === 'approved') {
                    $item->part->increment('reserved_stock', $approved);
                    SparePartMovement::create([
                        'id' => (string) Str::uuid(),
                        'tenant_id' => $this->tenantId(),
                        'spare_part_id' => $item->spare_part_id,
                        'vehicle_id' => $workshopRequest->vehicle_id,
                        'maintenance_log_id' => $workshopRequest->source_type === 'maintenance_schedule' ? $workshopRequest->source_id : null,
                        'workshop_request_id' => $workshopRequest->id,
                        'workshop_request_item_id' => $item->id,
                        'operation_location' => $workshopRequest->operation_location,
                        'movement_type' => 'reserve',
                        'quantity' => $approved,
                        'unit_cost' => $item->part->unit_cost,
                        'total_cost' => $approved * (float) $item->part->unit_cost,
                        'performed_by' => auth()->id(),
                        'notes' => 'Stock reserved for workshop request '.$workshopRequest->request_number.'.',
                    ]);
                } else {
                    $workshopRequest->update(['status' => 'purchasing']);
                }
            }
        });

        return back()->with('success', 'Part request approved.');
    }

    public function rejectRequest(Request $request, WorkshopRequest $workshopRequest): RedirectResponse
    {
        $this->ensureRequest($workshopRequest);
        abort_unless($workshopRequest->status === 'pending', 422, 'Only pending part requests can be rejected.');

        $data = $request->validate(['approval_notes' => ['required', 'string']]);
        $workshopRequest->update(['status' => 'rejected', 'approval_notes' => $data['approval_notes'], 'approved_by' => auth()->id(), 'approved_at' => now()]);
        $workshopRequest->items()->update(['status' => 'cancelled']);

        return back()->with('success', 'Part request rejected with notes.');
    }

    public function install(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'workshop_request_item_id' => ['required', Rule::exists('workshop_request_items', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'quantity' => ['required', 'integer', 'min:1'],
            'installation_odometer' => ['nullable', 'numeric', 'min:0'],
            'installed_by' => ['nullable', Rule::exists('users', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId())->where('role', 'mechanic'))],
            'notes' => ['nullable', 'string'],
            'operation_location' => ['nullable', 'string', 'max:120'],
        ]);

        $requestItem = WorkshopRequestItem::with(['part', 'workshopRequest'])
            ->where('tenant_id', $this->tenantId())
            ->findOrFail($data['workshop_request_item_id']);
        abort_unless(in_array($requestItem->status, ['approved', 'purchased'], true), 422, 'This part request must be approved or received before installation.');

        $installable = max(0, (int) ($requestItem->quantity_purchased ?: $requestItem->quantity_approved) - (int) $requestItem->quantity_installed);
        abort_if((int) $data['quantity'] > $installable, 422, 'The install quantity is higher than the approved or received quantity.');

        $data['spare_part_id'] = $requestItem->spare_part_id;
        $data['vehicle_id'] = $requestItem->workshopRequest->vehicle_id;
        $data['maintenance_log_id'] = $requestItem->workshopRequest->source_type === 'maintenance_schedule' ? $requestItem->workshopRequest->source_id : null;
        $data['workshop_request_id'] = $requestItem->workshop_request_id;
        $data['operation_location'] = $this->validatedOperationLocation($request) ?: $requestItem->workshopRequest->operation_location;

        $part = $requestItem->part;
        abort_if($part->current_stock < (int) $data['quantity'], 422, 'Not enough stock available for this installation.');

        DB::transaction(function () use ($part, $data) {
            $quantity = (int) $data['quantity'];
            $total = $quantity * (float) $part->unit_cost;
            $part->decrement('current_stock', $quantity);
            if (!empty($data['workshop_request_item_id'])) {
                $reservedToRelease = min($quantity, (int) $part->reserved_stock);
                if ($reservedToRelease > 0) {
                    $part->decrement('reserved_stock', $reservedToRelease);
                }
            }

            $movement = SparePartMovement::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'spare_part_id' => $part->id,
                'vehicle_id' => $data['vehicle_id'],
                'maintenance_log_id' => $data['maintenance_log_id'] ?? null,
                'workshop_request_id' => $data['workshop_request_id'] ?? null,
                'workshop_request_item_id' => $data['workshop_request_item_id'] ?? null,
                'operation_location' => $data['operation_location'],
                'movement_type' => 'install',
                'quantity' => $quantity,
                'unit_cost' => $part->unit_cost,
                'total_cost' => $total,
                'performed_by' => auth()->id(),
                'notes' => $data['notes'] ?? null,
            ]);

            VehiclePart::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'spare_part_id' => $part->id,
                'vehicle_id' => $data['vehicle_id'],
                'maintenance_log_id' => $data['maintenance_log_id'] ?? null,
                'workshop_request_id' => $data['workshop_request_id'] ?? null,
                'spare_part_movement_id' => $movement->id,
                'quantity' => $quantity,
                'installation_date' => now()->toDateString(),
                'installation_odometer' => $data['installation_odometer'] ?? null,
                'installed_by' => $data['installed_by'] ?? auth()->id(),
                'cost_allocated' => $total,
                'status' => 'active',
            ]);

            if (!empty($data['maintenance_log_id'])) {
                $maintenance = MaintenanceLog::where('tenant_id', $this->tenantId())->find($data['maintenance_log_id']);
                if ($maintenance) {
                    $partsCost = (float) $maintenance->parts_cost + $total;
                    $maintenance->update([
                        'parts_cost' => $partsCost,
                        'total_cost' => (float) $maintenance->labor_cost + $partsCost,
                    ]);
                }
            }

            if (!empty($data['workshop_request_item_id'])) {
                $requestItem = WorkshopRequestItem::where('tenant_id', $this->tenantId())
                    ->where('id', $data['workshop_request_item_id'])
                    ->first();

                if ($requestItem) {
                    $targetQuantity = (int) ($requestItem->quantity_purchased ?: $requestItem->quantity_approved);
                    $newInstalledQuantity = (int) $requestItem->quantity_installed + $quantity;
                    $requestItem->update([
                        'quantity_installed' => $newInstalledQuantity,
                        'status' => $newInstalledQuantity >= $targetQuantity ? 'installed' : $requestItem->status,
                    ]);
                }
            }

            if (!empty($data['workshop_request_id'])) {
                $workshopRequest = WorkshopRequest::where('tenant_id', $this->tenantId())->with('items')->find($data['workshop_request_id']);
                if ($workshopRequest) {
                    $workshopRequest->update([
                        'status' => $workshopRequest->items->every(fn ($item) => $item->status === 'installed') ? 'installed' : 'approved',
                        'installed_by' => $data['installed_by'] ?? auth()->id(),
                        'installed_at' => now(),
                        'installation_odometer' => $data['installation_odometer'] ?? null,
                        'total_parts_cost' => (float) $workshopRequest->total_parts_cost + $total,
                        'total_cost' => (float) $workshopRequest->total_cost + $total,
                    ]);
                }
            }
        });

        return back()->with('success', 'Part installed, stock deducted, and vehicle history updated.');
    }

    private function recentDuplicatePurchases(SparePart $part, ?string $vehicleId)
    {
        return SparePartMovement::where('tenant_id', $this->tenantId())
            ->where('spare_part_id', $part->id)
            ->where('movement_type', 'purchase')
            ->where('created_at', '>=', now()->subDays($vehicleId ? 30 : 7))
            ->when($vehicleId, fn ($query) => $query->where('vehicle_id', $vehicleId))
            ->latest()
            ->get();
    }

    private function categories(): array
    {
        return ['filter', 'brake_pad', 'bearing', 'tyre', 'oil', 'electrical', 'battery', 'body', 'engine', 'other'];
    }

    private function tenantId(): string
    {
        abort_unless(auth()->user()?->tenant_id, 403);
        return auth()->user()->tenant_id;
    }

    private function workshopUsesOperationLocation(): bool
    {
        $settings = auth()->user()->tenant?->settings['operating_station_settings'] ?? [];

        return (bool) ($settings['use_for_workshop'] ?? false) && $this->operationLocations()->isNotEmpty();
    }

    private function operationLocations()
    {
        return collect(auth()->user()->tenant?->settings['operating_stations'] ?? [])
            ->filter(fn ($station) => ($station['is_active'] ?? true) && filled($station['name'] ?? null))
            ->pluck('name')
            ->values();
    }

    private function defaultOperationLocation(): ?string
    {
        $profileLocation = auth()->user()->teamProfile?->work_location;

        if (filled($profileLocation) && $this->operationLocations()->contains($profileLocation)) {
            return $profileLocation;
        }

        return $this->operationLocations()->first();
    }

    private function validatedOperationLocation(Request $request): ?string
    {
        if (! $this->workshopUsesOperationLocation()) {
            return null;
        }

        if (! $request->has('operation_location')) {
            return null;
        }

        $location = trim((string) $request->input('operation_location'));

        if ($location === '') {
            return $this->defaultOperationLocation();
        }

        abort_unless($this->operationLocations()->contains($location), 422, 'Select a valid operation location.');

        return $location;
    }

    private function operationLocationFromMaintenance(?string $maintenanceLogId): ?string
    {
        if (! $maintenanceLogId) {
            return null;
        }

        return MaintenanceLog::where('tenant_id', $this->tenantId())
            ->where('id', $maintenanceLogId)
            ->value('operation_location');
    }

    private function operationLocationFromWorkshopRequest(?string $workshopRequestId): ?string
    {
        if (! $workshopRequestId) {
            return null;
        }

        return WorkshopRequest::where('tenant_id', $this->tenantId())
            ->where('id', $workshopRequestId)
            ->value('operation_location');
    }

    private function procurementSettings(): array
    {
        return array_merge([
            'po_approval_required' => false,
        ], auth()->user()->tenant?->settings['procurement'] ?? []);
    }

    private function printSettings(): array
    {
        $tenant = auth()->user()->tenant;

        return array_merge([
            'brand_name' => $tenant?->name ?? config('app.name'),
            'phone' => $tenant?->phone,
            'email' => $tenant?->email,
            'address' => $tenant?->address,
            'tax_id' => $tenant?->tax_id,
            'logo_url' => $tenant?->logo_url,
            'show_logo' => true,
            'accent_color' => '#7ed957',
            'footer_note' => 'TruckFlow powered by romansofts.',
        ], $tenant?->settings['print'] ?? []);
    }

    private function poApprovalRequired(): bool
    {
        return (bool) ($this->procurementSettings()['po_approval_required'] ?? false);
    }

    private function resolveSupplier(array $data): WorkshopSupplier
    {
        $supplier = !empty($data['workshop_supplier_id'])
            ? WorkshopSupplier::where('tenant_id', $this->tenantId())->find($data['workshop_supplier_id'])
            : null;

        if (!$supplier) {
            $supplier = WorkshopSupplier::firstOrNew([
                'tenant_id' => $this->tenantId(),
                'name' => trim($data['supplier_name']),
            ]);

            if (!$supplier->exists) {
                $supplier->id = (string) Str::uuid();
                $supplier->created_by = auth()->id();
            }
        }

        $supplier->fill([
            'contact' => $data['supplier_contact'] ?? $supplier->contact,
            'phone' => $data['supplier_contact'] ?? $supplier->phone,
            'address' => $data['supplier_address'] ?? $supplier->address,
            'is_active' => true,
        ]);
        $supplier->save();

        return $supplier;
    }

    private function createCustomPartFromPoLine(array $line, WorkshopSupplier $supplier): SparePart
    {
        $name = Str::of($line['item_name'])->squish()->toString();
        $partNumber = filled($line['part_number'] ?? null)
            ? Str::of($line['part_number'])->upper()->squish()->toString()
            : $this->nextCustomPartNumber($name);

        $existingPart = SparePart::where('tenant_id', $this->tenantId())
            ->where('part_number', $partNumber)
            ->first();

        if ($existingPart) {
            return $existingPart;
        }

        return SparePart::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'part_number' => $partNumber,
            'name' => $name,
            'category' => $line['category'] ?? 'other',
            'current_stock' => 0,
            'reserved_stock' => 0,
            'reorder_level' => 1,
            'unit_cost' => $line['unit_cost'] ?? 0,
            'supplier_name' => $supplier->name,
            'supplier_contact' => $supplier->contact,
            'created_by' => auth()->id(),
        ]);
    }

    private function syncPurchaseOrderItems(WorkshopPurchaseOrder $order, array $items, WorkshopSupplier $supplier): float
    {
        $subtotal = 0;

        foreach ($items as $line) {
            $part = !empty($line['spare_part_id'])
                ? SparePart::where('tenant_id', $this->tenantId())->find($line['spare_part_id'])
                : $this->createCustomPartFromPoLine($line, $supplier);
            $quantity = (int) $line['quantity_ordered'];
            $unitCost = (float) $line['unit_cost'];
            $total = $quantity * $unitCost;
            $subtotal += $total;

            WorkshopPurchaseOrderItem::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'workshop_purchase_order_id' => $order->id,
                'spare_part_id' => $part?->id,
                'item_name' => $part?->name ?: trim($line['item_name'] ?? ''),
                'part_number' => $part?->part_number,
                'quantity_ordered' => $quantity,
                'unit_cost' => $unitCost,
                'total_cost' => $total,
                'notes' => $line['notes'] ?? null,
            ]);
        }

        return $subtotal;
    }

    private function nextCustomPartNumber(string $name): string
    {
        $base = Str::of($name)->upper()->replaceMatches('/[^A-Z0-9]+/', '-')->trim('-')->limit(14, '')->toString() ?: 'PART';
        $number = SparePart::where('tenant_id', $this->tenantId())->withTrashed()->count() + 1;

        do {
            $partNumber = $base.'-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT);
            $number++;
        } while (SparePart::where('tenant_id', $this->tenantId())->withTrashed()->where('part_number', $partNumber)->exists());

        return $partNumber;
    }

    private function nextRequestNumber(): string
    {
        return TenantReference::make('WR', WorkshopRequest::where('tenant_id', $this->tenantId())->whereDate('created_at', today())->count() + 1, $this->tenantId());
    }

    private function nextPurchaseOrderNumber(): string
    {
        return TenantReference::make('PO', WorkshopPurchaseOrder::where('tenant_id', $this->tenantId())->whereDate('created_at', today())->count() + 1, $this->tenantId());
    }

    private function ensureRequest(WorkshopRequest $workshopRequest): void
    {
        abort_unless($workshopRequest->tenant_id === $this->tenantId(), 404);
    }

    private function ensurePurchaseOrder(WorkshopPurchaseOrder $purchaseOrder): void
    {
        abort_unless($purchaseOrder->tenant_id === $this->tenantId(), 404);
    }
}
