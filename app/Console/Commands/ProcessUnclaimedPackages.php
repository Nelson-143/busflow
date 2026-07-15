<?php

namespace app\Console\Commands;

use App\Models\StorageFeeTransaction;
use App\Models\Tenant;
use App\Models\UnclaimedPackageLog;
use App\Models\Waybill;
use App\Models\WaybillStatusHistory;
use App\Services\SmsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProcessUnclaimedPackages extends Command
{
    protected $signature = 'truckflow:process-unclaimed-packages';
    protected $description = 'Process unclaimed package reminders, status transitions, and optional storage fees.';

    public function handle(): int
    {
        Tenant::query()->where('is_active', true)->chunkById(50, function ($tenants) {
            foreach ($tenants as $tenant) {
                $this->processTenant($tenant);
            }
        });

        return self::SUCCESS;
    }

    private function processTenant(Tenant $tenant): void
    {
        $policy = array_merge([
            'first_reminder_days' => 2,
            'second_reminder_days' => 5,
            'mark_unclaimed_days' => 7,
            'storage_fees_enabled' => false,
            'storage_fee_start_days' => 7,
            'storage_fee_amount' => 0,
            'return_initiated_days' => 21,
            'abandoned_days' => 60,
            'notify_shipper_days' => 14,
        ], $tenant->settings['unclaimed_policy'] ?? []);

        Waybill::where('tenant_id', $tenant->id)
            ->whereIn('status', ['arrived', 'unclaimed', 'reminded', 'escalated'])
            ->whereNotNull('arrived_at')
            ->get()
            ->each(function (Waybill $waybill) use ($policy) {
                $days = (int) $waybill->arrived_at->diffInDays(now());

                if ($days >= (int) $policy['mark_unclaimed_days'] && $waybill->status === 'arrived') {
                    $this->transition($waybill, 'unclaimed', 'Auto-marked unclaimed by policy.');
                    $this->log($waybill, 'marked_unclaimed', 'Auto-marked unclaimed by policy.');
                }

                if (in_array($days, [(int) $policy['first_reminder_days'], (int) $policy['second_reminder_days']], true)) {
                    $this->queueReminder($waybill, 'consignee');
                    $this->transition($waybill, 'reminded', 'Auto reminder SMS processed.');
                }

                if ($days >= (int) $policy['notify_shipper_days']) {
                    $this->queueReminder($waybill, 'shipper');
                }

                if ($days >= (int) $policy['return_initiated_days'] && $waybill->status !== 'return_initiated') {
                    $this->transition($waybill, 'return_initiated', 'Return initiated by unclaimed package policy.', ['return_initiated_at' => now()]);
                    $this->log($waybill, 'return_initiated', 'Return initiated by unclaimed package policy.');
                }

                if ($policy['storage_fees_enabled'] && (float) $policy['storage_fee_amount'] > 0 && $days >= (int) $policy['storage_fee_start_days'] && !$waybill->storage_fee_waived) {
                    $this->applyDailyFee($waybill, (float) $policy['storage_fee_amount']);
                }
            });
    }

    private function queueReminder(Waybill $waybill, string $recipient): void
    {
        $name = $recipient === 'shipper' ? $waybill->shipper_name : $waybill->consignee_name;
        $phone = $recipient === 'shipper' ? $waybill->shipper_phone : $waybill->consignee_phone;
        $message = "Package {$waybill->tracking_number} is awaiting action. Track: ".route('tracking.form', ['identifier' => $waybill->tracking_number]);

        $sent = app(SmsService::class)->send((string) $phone, $message, [
            'purpose' => 'auto_unclaimed_reminder',
            'waybill_id' => $waybill->id,
            'recipient' => $recipient,
        ]);

        $this->log($waybill, 'reminder_sent', "Reminder processed for {$name}.", [
            'recipient_name' => $name,
            'recipient_phone' => $phone,
            'message' => $message,
            'meta' => ['sms_sent' => $sent],
        ]);

        Log::info('Unclaimed package reminder processed', [
            'phone' => $phone,
            'waybill_id' => $waybill->id,
            'sms_sent' => $sent,
        ]);
    }

    private function applyDailyFee(Waybill $waybill, float $amount): void
    {
        $existsToday = $waybill->storageFeeTransactions()
            ->whereDate('created_at', today())
            ->where('status', 'pending')
            ->exists();

        if ($existsToday) {
            return;
        }

        StorageFeeTransaction::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $waybill->tenant_id,
            'waybill_id' => $waybill->id,
            'amount' => $amount,
            'currency' => $waybill->currency,
            'days_charged' => 1,
            'period_start' => today()->toDateString(),
            'period_end' => today()->toDateString(),
            'status' => 'pending',
            'notes' => 'Daily storage fee from unclaimed package policy.',
        ]);

        $this->log($waybill, 'storage_fee_applied', 'Daily storage fee applied.', ['amount' => $amount]);
    }

    private function transition(Waybill $waybill, string $toStatus, string $notes, array $attributes = []): void
    {
        if ($waybill->status === $toStatus) {
            return;
        }

        $fromStatus = $waybill->status;
        $waybill->update($attributes + ['status' => $toStatus]);

        WaybillStatusHistory::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $waybill->tenant_id,
            'waybill_id' => $waybill->id,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'notes' => $notes,
        ]);
    }

    private function log(Waybill $waybill, string $action, string $notes, array $extra = []): void
    {
        UnclaimedPackageLog::create(array_merge([
            'id' => (string) Str::uuid(),
            'tenant_id' => $waybill->tenant_id,
            'waybill_id' => $waybill->id,
            'action' => $action,
            'currency' => $waybill->currency,
            'notes' => $notes,
        ], $extra));
    }
}
