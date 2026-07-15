<?php

namespace App\Http\Controllers\Company\FrontDesk;

use App\Http\Controllers\Controller;
use App\Models\StorageFeeTransaction;
use App\Models\UnclaimedPackageLog;
use App\Models\Waybill;
use App\Models\WaybillStatusHistory;
use App\Services\SmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UnclaimedPackageController extends Controller
{
    public function index(Request $request): View
    {
        $query = $this->baseWaybills()
            ->with(['storageFeeTransactions', 'unclaimedLogs' => fn ($logs) => $logs->limit(3)])
            ->whereIn('status', ['arrived', 'unclaimed', 'reminded', 'escalated', 'return_initiated', 'returned', 'abandoned'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('tracking_number', 'like', '%'.$request->search.'%')
                    ->orWhere('shipper_phone', 'like', '%'.$request->search.'%')
                    ->orWhere('consignee_phone', 'like', '%'.$request->search.'%')
                    ->orWhere('shipper_name', 'like', '%'.$request->search.'%')
                    ->orWhere('consignee_name', 'like', '%'.$request->search.'%');
            }));

        $waybills = $query->latest('arrived_at')->latest()->paginate(12)->withQueryString();
        $policy = $this->policy();

        return view('company.front-desk.unclaimed.index', [
            'waybills' => $waybills,
            'policy' => $policy,
            'summary' => [
                'unclaimed' => $this->baseWaybills()->whereIn('status', ['unclaimed', 'reminded', 'escalated'])->count(),
                'returning' => $this->baseWaybills()->where('status', 'return_initiated')->count(),
                'abandoned' => $this->baseWaybills()->where('status', 'abandoned')->count(),
                'pending_fees' => StorageFeeTransaction::where('tenant_id', $this->tenantId())->where('status', 'pending')->sum('amount'),
            ],
        ]);
    }

    public function markUnclaimed(Request $request, Waybill $waybill): RedirectResponse
    {
        $this->ensureWaybill($waybill);
        abort_unless(in_array($waybill->status, ['arrived', 'out_for_delivery', 'reminded', 'escalated'], true), 422, 'Only arrived packages can be marked unclaimed.');

        $data = $request->validate([
            'pickup_deadline_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $this->transition($waybill, 'unclaimed', [
            'unclaimed_at' => now(),
            'pickup_deadline_at' => $data['pickup_deadline_at'] ?? null,
        ], $data['notes'] ?? 'Package marked as unclaimed.');

        $this->logAction($waybill, 'marked_unclaimed', $data['notes'] ?? 'Package marked as unclaimed.');

        return back()->with('success', 'Package marked as unclaimed.');
    }

    public function remind(Request $request, Waybill $waybill): RedirectResponse
    {
        $this->ensureWaybill($waybill);
        abort_if(in_array($waybill->status, ['delivered', 'returned', 'abandoned', 'cancelled'], true), 422, 'Closed packages cannot be reminded.');

        $data = $request->validate([
            'recipient' => ['required', Rule::in(['consignee', 'shipper', 'both'])],
            'message' => ['nullable', 'string'],
        ]);

        $message = $data['message'] ?: "Package {$waybill->tracking_number} is awaiting pickup at {$waybill->destination_location}. Track: ".route('tracking.form', ['identifier' => $waybill->tracking_number]);
        $recipients = $this->recipients($waybill, $data['recipient']);

        foreach ($recipients as $recipient) {
            $sent = app(SmsService::class)->send((string) $recipient['phone'], $message, [
                'purpose' => 'manual_unclaimed_reminder',
                'waybill_id' => $waybill->id,
                'recipient' => $data['recipient'],
            ]);

            $this->logAction($waybill, 'manual_reminder', 'Reminder sent.', [
                'recipient_name' => $recipient['name'],
                'recipient_phone' => $recipient['phone'],
                'message' => $message,
                'meta' => ['sms_sent' => $sent],
            ]);
            Log::info('Unclaimed package reminder processed', [
                'phone' => $recipient['phone'],
                'waybill_id' => $waybill->id,
                'sms_sent' => $sent,
            ]);
        }

        if (in_array($waybill->status, ['arrived', 'unclaimed'], true)) {
            $this->transition($waybill, 'reminded', [], 'Manual pickup reminder sent.');
        }

        return back()->with('success', 'Reminder processed and SMS attempted.');
    }

    public function extendDeadline(Request $request, Waybill $waybill): RedirectResponse
    {
        $this->ensureWaybill($waybill);
        $data = $request->validate([
            'pickup_deadline_at' => ['required', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string'],
        ]);

        $waybill->update(['pickup_deadline_at' => $data['pickup_deadline_at']]);
        $this->logAction($waybill, 'deadline_extended', $data['notes'] ?? 'Pickup deadline extended.', [
            'meta' => ['pickup_deadline_at' => $data['pickup_deadline_at']],
        ]);

        return back()->with('success', 'Pickup deadline extended.');
    }

    public function applyStorageFee(Request $request, Waybill $waybill): RedirectResponse
    {
        $this->ensureWaybill($waybill);
        $policy = $this->policy();
        abort_unless($policy['storage_fees_enabled'], 422, 'Storage fees are disabled for this company.');

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0'],
            'days_charged' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        StorageFeeTransaction::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'waybill_id' => $waybill->id,
            'amount' => $data['amount'],
            'currency' => $waybill->currency,
            'days_charged' => $data['days_charged'] ?? 0,
            'status' => 'pending',
            'notes' => $data['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        $this->logAction($waybill, 'storage_fee_applied', $data['notes'] ?? 'Storage fee applied.', ['amount' => $data['amount']]);

        return back()->with('success', 'Storage fee added.');
    }

    public function waiveStorageFees(Request $request, Waybill $waybill): RedirectResponse
    {
        $this->ensureWaybill($waybill);
        $data = $request->validate(['notes' => ['nullable', 'string']]);

        $waybill->storageFeeTransactions()->where('status', 'pending')->update(['status' => 'waived', 'notes' => $data['notes'] ?? 'Waived']);
        $waybill->update(['storage_fee_waived' => true]);
        $this->logAction($waybill, 'storage_fee_waived', $data['notes'] ?? 'Storage fees waived.');

        return back()->with('success', 'Pending storage fees waived.');
    }

    public function initiateReturn(Request $request, Waybill $waybill): RedirectResponse
    {
        $this->ensureWaybill($waybill);
        $data = $request->validate(['notes' => ['nullable', 'string']]);

        $this->transition($waybill, 'return_initiated', ['return_initiated_at' => now()], $data['notes'] ?? 'Return to shipper initiated.');
        $this->logAction($waybill, 'return_initiated', $data['notes'] ?? 'Return to shipper initiated.');

        return back()->with('success', 'Return to shipper initiated.');
    }

    public function markReturned(Request $request, Waybill $waybill): RedirectResponse
    {
        $this->ensureWaybill($waybill);
        $data = $request->validate(['notes' => ['nullable', 'string']]);

        $this->transition($waybill, 'returned', ['returned_at' => now()], $data['notes'] ?? 'Package returned to shipper.');
        $this->logAction($waybill, 'returned', $data['notes'] ?? 'Package returned to shipper.');

        return back()->with('success', 'Package marked as returned.');
    }

    public function markAbandoned(Request $request, Waybill $waybill): RedirectResponse
    {
        $this->ensureWaybill($waybill);
        $data = $request->validate([
            'resolution' => ['required', Rule::in(['disposed', 'donated', 'written_off'])],
            'notes' => ['required', 'string'],
        ]);

        $this->transition($waybill, 'abandoned', ['abandoned_at' => now()], $data['notes']);
        $this->logAction($waybill, 'abandoned', $data['notes'], [
            'meta' => ['resolution' => $data['resolution']],
        ]);

        return back()->with('success', 'Package marked as abandoned.');
    }

    private function transition(Waybill $waybill, string $toStatus, array $attributes = [], ?string $notes = null): void
    {
        $fromStatus = $waybill->status;
        $waybill->update($attributes + ['status' => $toStatus]);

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

    private function logAction(Waybill $waybill, string $action, ?string $notes = null, array $extra = []): void
    {
        UnclaimedPackageLog::create(array_merge([
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'waybill_id' => $waybill->id,
            'action' => $action,
            'currency' => $waybill->currency,
            'notes' => $notes,
            'created_by' => auth()->id(),
        ], $extra));
    }

    private function recipients(Waybill $waybill, string $scope): array
    {
        $recipients = [
            'consignee' => ['name' => $waybill->consignee_name, 'phone' => $waybill->consignee_phone],
            'shipper' => ['name' => $waybill->shipper_name, 'phone' => $waybill->shipper_phone],
        ];

        return $scope === 'both' ? array_values($recipients) : [$recipients[$scope]];
    }

    private function policy(): array
    {
        $settings = auth()->user()->tenant?->settings['unclaimed_policy'] ?? [];

        return array_merge([
            'first_reminder_days' => 2,
            'second_reminder_days' => 5,
            'mark_unclaimed_days' => 7,
            'storage_fees_enabled' => false,
            'storage_fee_start_days' => 7,
            'storage_fee_amount' => 0,
            'return_initiated_days' => 21,
            'abandoned_days' => 60,
            'notify_shipper_days' => 14,
        ], $settings);
    }

    private function baseWaybills()
    {
        return Waybill::where('tenant_id', $this->tenantId());
    }

    private function tenantId(): string
    {
        abort_unless(auth()->user()?->tenant_id, 403);
        return auth()->user()->tenant_id;
    }

    private function ensureWaybill(Waybill $waybill): void
    {
        abort_unless($waybill->tenant_id === $this->tenantId(), 404);
    }
}
