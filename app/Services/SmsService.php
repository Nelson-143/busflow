<?php

namespace App\Services;

use App\Models\ShipmentOrder;
use App\Models\Tenant;
use App\Models\Trip;
use App\Models\Waybill;
use App\Support\SubscriptionLifecycle;
use AfricasTalking\SDK\AfricasTalking;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public function send(string $phone, string $message, array $context = []): bool
    {
        $recipient = $this->normalizePhone($phone);

        if ($this->isBlockedBySubscription($context)) {
            Log::warning('SMS not sent because tenant subscription is suspended.', $context + ['phone' => $recipient ?: $phone]);
            return false;
        }

        if (!$recipient) {
            Log::warning('SMS not sent because phone number is empty or invalid.', $context + ['phone' => $phone]);
            return false;
        }

        $username = config('services.africastalking.username');
        $apiKey = config('services.africastalking.api_key');

        if (!$username || !$apiKey) {
            Log::warning('SMS not sent because Africa Talking credentials are missing.', $context + ['phone' => $recipient]);
            return false;
        }

        try {
            $sms = (new AfricasTalking($username, $apiKey))->sms();
            $options = [
                'to' => $recipient,
                'message' => $message,
                'enqueue' => (bool) config('services.africastalking.enqueue', true),
            ];

            if ($this->shouldUseSenderId($username)) {
                $options['from'] = config('services.africastalking.from');
            }

            $response = $sms->send($options);

            if (!$this->responseHasRecipient($response)) {
                Log::warning('SMS was not accepted by Africa Talking.', $context + [
                    'phone' => $recipient,
                    'message' => $this->responseMessage($response),
                    'response' => $response,
                ]);

                return false;
            }

            Log::info('SMS sent via Africa Talking.', $context + [
                'phone' => $recipient,
                'response' => $response,
            ]);

            return true;
        } catch (\Throwable $exception) {
            Log::warning('SMS could not be sent via Africa Talking.', $context + [
                'phone' => $recipient,
                'error' => $exception->getMessage(),
            ]);

            return false;
        }
    }

    public function normalizePhone(?string $phone): ?string
    {
        $phone = trim((string) $phone);

        if ($phone === '') {
            return null;
        }

        if (str_starts_with($phone, '+')) {
            return '+'.preg_replace('/\D+/', '', substr($phone, 1));
        }

        $digits = preg_replace('/\D+/', '', $phone);
        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '00')) {
            return '+'.substr($digits, 2);
        }

        $countryCode = (string) config('services.africastalking.default_country_code', '255');

        if (str_starts_with($digits, $countryCode)) {
            return '+'.$digits;
        }

        if (str_starts_with($digits, '0')) {
            return '+'.$countryCode.substr($digits, 1);
        }

        if (strlen($digits) === 9) {
            return '+'.$countryCode.$digits;
        }

        return '+'.$digits;
    }

    private function isBlockedBySubscription(array $context): bool
    {
        $tenant = $this->tenantFromContext($context);

        if (!$tenant) {
            return false;
        }

        $tenant = app(SubscriptionLifecycle::class)->refresh($tenant);

        return $tenant->subscription_status === 'suspended';
    }

    private function tenantFromContext(array $context): ?Tenant
    {
        if (!empty($context['tenant_id'])) {
            return Tenant::find($context['tenant_id']);
        }

        if (!empty($context['waybill_id'])) {
            return Waybill::with('tenant')->find($context['waybill_id'])?->tenant;
        }

        if (!empty($context['trip_id'])) {
            return Trip::with('tenant')->find($context['trip_id'])?->tenant;
        }

        if (!empty($context['shipment_order_id'])) {
            return ShipmentOrder::with('tenant')->find($context['shipment_order_id'])?->tenant;
        }

        return auth()->user()?->tenant;
    }

    private function shouldUseSenderId(string $username): bool
    {
        if (strtolower($username) === 'sandbox') {
            return false;
        }

        return filled(config('services.africastalking.from'));
    }

    private function responseHasRecipient(mixed $response): bool
    {
        $recipients = $this->responseValue($response, ['data', 'SMSMessageData', 'Recipients']);

        if (!is_iterable($recipients) || !is_countable($recipients) || count($recipients) === 0) {
            return false;
        }

        foreach ($recipients as $recipient) {
            $status = strtolower((string) $this->responseValue($recipient, ['status']));

            if ($status !== '' && !str_contains($status, 'fail')) {
                return true;
            }
        }

        return false;
    }

    private function responseMessage(mixed $response): ?string
    {
        $message = $this->responseValue($response, ['data', 'SMSMessageData', 'Message']);

        return is_scalar($message) ? (string) $message : null;
    }

    private function responseValue(mixed $value, array $path): mixed
    {
        foreach ($path as $key) {
            if (is_array($value)) {
                $value = $value[$key] ?? null;
            } elseif (is_object($value)) {
                $value = $value->{$key} ?? null;
            } else {
                return null;
            }
        }

        return $value;
    }
}
