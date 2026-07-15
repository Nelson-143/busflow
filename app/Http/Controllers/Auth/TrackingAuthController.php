<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\TrackingOtp;
use App\Models\Waybill;
use App\Models\ShipmentOrder;
use App\Services\SmsService;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class TrackingAuthController extends Controller
{
    private const PUBLIC_TRACKING_RETENTION_DAYS = 21;

    /**
     * Show the tracking form.
     */
    public function showForm(Request $request, ?string $identifier = null)
    {
        $tenant = null;

        return view('auth.track', compact('tenant', 'identifier'));
    }

    /**
     * Request OTP for tracking access.
     */
    public function requestOtp(Request $request)
    {
        $request->validate([
            'identifier' => ['required', 'string'],
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $identifier = $request->identifier;
        $phone = $this->normalizePhone($request->phone);

        if (!$phone) {
            return back()->withErrors(['phone' => 'Enter a valid phone number.'])->withInput();
        }

        $this->ensureOtpRequestIsNotLimited($request, $identifier, $phone);

        // Find which type of tracking this is
        $waybill = Waybill::where('tracking_number', $identifier)
            ->orWhere('barcode', $identifier)
            ->first();

        $shipmentOrder = null;
        if (!$waybill) {
            $shipmentOrder = ShipmentOrder::where('order_number', $identifier)->first();
        }

        if (!$waybill && !$shipmentOrder) {
            // Don't reveal that the tracking number doesn't exist (security)
            $this->hitOtpRequestLimit($request, $identifier, $phone);
            return back()->with('message', 'If your tracking number is valid, an OTP has been sent to your phone.');
        }

        if (($waybill && $this->waybillPublicTrackingExpired($waybill))
            || ($shipmentOrder && $this->shipmentPublicTrackingExpired($shipmentOrder))) {
            $this->hitOtpRequestLimit($request, $identifier, $phone);
            return back()->with('message', 'Public tracking for this shipment is no longer available.');
        }

        // Verify phone matches (for waybill, check shipper or consignee)
        $isAuthorized = false;
        $trackingId = null;
        $trackingType = null;

        if ($waybill) {
            $trackingId = $waybill->id;
            $trackingType = 'waybill';
            $isAuthorized = in_array($phone, [
                $this->normalizePhone($waybill->shipper_phone),
                $this->normalizePhone($waybill->consignee_phone),
            ], true);
        } elseif ($shipmentOrder) {
            $trackingId = $shipmentOrder->id;
            $trackingType = 'shipment';
            $customer = $shipmentOrder->customer;
            $isAuthorized = $customer && $this->normalizePhone($customer->phone) === $phone;
        }

        if (!$isAuthorized) {
            // Rate limiting - don't reveal authorization status
            $this->hitOtpRequestLimit($request, $identifier, $phone);
            return back()->with('message', 'If your tracking number is valid, an OTP has been sent to your phone.');
        }

        $this->hitOtpRequestLimit($request, $identifier, $phone, 60);

        // Generate OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Send SMS via Africa's Talking
        if (!$this->sendSms($phone, 'Your '.config('brand.name')." tracking OTP is: {$otp}. Valid for 10 minutes.", [
            'tracking_type' => $trackingType,
            'waybill_id' => $trackingType === 'waybill' ? $trackingId : null,
            'shipment_order_id' => $trackingType === 'shipment' ? $trackingId : null,
        ])) {
            return back()
                ->withErrors(['error' => 'SMS could not be sent. Please check the SMS settings and try again.'])
                ->withInput();
        }

        // Store OTP only after the provider accepts the message.
        TrackingOtp::create([
            'id' => (string) Str::uuid(),
            'phone' => $phone,
            'tracking_id' => $trackingId,
            'tracking_type' => $trackingType,
            'otp_code' => $otp,
            'expires_at' => Carbon::now()->addMinutes(10),
            'is_used' => false,
        ]);

        // Store phone in session for verification
        session(['tracking_phone' => $phone, 'tracking_id' => $trackingId, 'tracking_type' => $trackingType]);

        return redirect()->route('tracking.verify.form')
            ->with('message', 'OTP sent to your phone. Please enter it below.');
    }

    /**
     * Show OTP verification form.
     */
    public function showVerifyForm()
    {
        if (!session('tracking_phone')) {
            return redirect()->route('tracking.form');
        }

        return view('auth.track-verify');
    }

    /**
     * Verify OTP and show tracking page.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $phone = session('tracking_phone');
        $trackingId = session('tracking_id');
        $trackingType = session('tracking_type');

        if (!$phone || !$trackingId) {
            return redirect()->route('tracking.form')->withErrors(['error' => 'Session expired. Please try again.']);
        }

        $this->ensureOtpVerifyIsNotLimited($request, $phone, $trackingId);

        $otpRecord = TrackingOtp::where('phone', $phone)
            ->where('tracking_id', $trackingId)
            ->where('tracking_type', $trackingType)
            ->where('otp_code', $request->otp)
            ->where('expires_at', '>', Carbon::now())
            ->where('is_used', false)
            ->first();

        if (!$otpRecord) {
            $this->hitOtpVerifyLimit($request, $phone, $trackingId);
            return back()->withErrors(['error' => 'Invalid or expired OTP. Please request a new one.']);
        }

        // Mark OTP as used
        $otpRecord->update(['is_used' => true]);
        RateLimiter::clear($this->otpVerifyKey($request, $phone, $trackingId));

        session([
            'tracking_verified_id' => $trackingId,
            'tracking_verified_type' => $trackingType,
        ]);
        session()->forget(['tracking_phone', 'tracking_id', 'tracking_type']);

        // Redirect to tracking page
        if ($trackingType === 'waybill') {
            $waybill = Waybill::find($trackingId);
            abort_if(!$waybill || $this->waybillPublicTrackingExpired($waybill), 404);

            return redirect()->route('tracking.waybill', ['tracking_number' => $waybill->tracking_number]);
        } else {
            $shipmentOrder = ShipmentOrder::find($trackingId);
            abort_if(!$shipmentOrder || $this->shipmentPublicTrackingExpired($shipmentOrder), 404);

            return redirect()->route('tracking.shipment', ['order_number' => $shipmentOrder->order_number]);
        }
    }

    /**
     * Show waybill tracking page (no auth required after OTP).
     */
    public function showWaybill($trackingNumber)
    {
        $waybill = Waybill::with(['tenant', 'trip', 'trip.vehicle', 'trip.driver'])
            ->where('tracking_number', $trackingNumber)
            ->firstOrFail();

        abort_if($this->waybillPublicTrackingExpired($waybill), 404);

        abort_unless(
            session('tracking_verified_type') === 'waybill'
            && session('tracking_verified_id') === $waybill->id,
            403
        );

        $tenant = $waybill->tenant;
        $trackingSettings = $this->publicTrackingSettings($tenant);
        $trackingUrl = url("/track/{$waybill->tracking_number}");

        // Get tracking timeline
        $timeline = $this->buildTrackingTimeline($waybill);

        return view('tracking.waybill', compact('waybill', 'tenant', 'timeline', 'trackingUrl', 'trackingSettings'));
    }

    /**
     * Show shipment order tracking page.
     */
    public function showShipment($orderNumber)
    {
        $shipmentOrder = ShipmentOrder::with(['tenant', 'customer', 'trips.vehicle', 'trips.driver', 'trips.gpsLogs' => fn ($query) => $query->latest('recorded_at')->limit(3)])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        abort_if($this->shipmentPublicTrackingExpired($shipmentOrder), 404);

        abort_unless(
            session('tracking_verified_type') === 'shipment'
            && session('tracking_verified_id') === $shipmentOrder->id,
            403
        );

        $tenant = $shipmentOrder->tenant;
        $trackingSettings = $this->publicTrackingSettings($tenant);
        $timeline = $this->buildShipmentTimeline($shipmentOrder);

        return view('tracking.shipment', compact('shipmentOrder', 'tenant', 'timeline', 'trackingSettings'));
    }

    /**
     * Build tracking timeline for waybill.
     */
    private function buildTrackingTimeline($waybill)
    {
        $timeline = [];

        $statuses = [
            'received' => ['label' => 'Received at office', 'icon' => 'package', 'time' => $waybill->received_at],
            'dispatched' => ['label' => 'Dispatched', 'icon' => 'truck', 'time' => $waybill->dispatched_at],
            'in_transit' => ['label' => 'In transit', 'icon' => 'road', 'time' => $waybill->in_transit_at],
            'arrived' => ['label' => 'Arrived at destination', 'icon' => 'location', 'time' => $waybill->arrived_at],
            'out_for_delivery' => ['label' => 'Out for delivery', 'icon' => 'delivery', 'time' => $waybill->out_for_delivery_at],
            'delivered' => ['label' => 'Delivered', 'icon' => 'check', 'time' => $waybill->delivered_at],
        ];

        foreach ($statuses as $key => $status) {
            if ($status['time']) {
                $timeline[] = [
                    'status' => $key,
                    'label' => $status['label'],
                    'icon' => $status['icon'],
                    'time' => $status['time'],
                    'completed' => true,
                ];
            }
        }

        // If not delivered, show current status as pending
        if ($waybill->status !== 'delivered') {
            $currentStatus = [
                'label' => ucfirst(str_replace('_', ' ', $waybill->status)),
                'icon' => $this->getStatusIcon($waybill->status),
                'time' => null,
                'completed' => false,
            ];
            $timeline[] = $currentStatus;
        }

        return $timeline;
    }

    private function getStatusIcon($status)
    {
        return match($status) {
            'received' => 'package',
            'dispatched' => 'truck',
            'in_transit' => 'road',
            'arrived' => 'location',
            'out_for_delivery' => 'delivery',
            'delivered' => 'check',
            default => 'pending',
        };
    }

    private function buildShipmentTimeline($shipmentOrder)
    {
        $timeline = [];

        foreach ($shipmentOrder->trips->sortBy('trip_sequence') as $trip) {
            $timeline[] = [
                'trip_number' => $trip->trip_number,
                'vehicle' => $trip->vehicle->registration_number ?? 'N/A',
                'driver' => $trip->driver->name ?? 'N/A',
                'origin' => $trip->origin_location,
                'destination' => $trip->destination_location,
                'status' => $trip->status,
                'status_label' => $trip->status_label,
                'status_badge' => $trip->status_badge,
                'departure' => $trip->actual_departure,
                'arrival' => $trip->actual_arrival,
                'planned_arrival' => $trip->planned_arrival,
                'current_location_lat' => $trip->current_location_lat,
                'current_location_lng' => $trip->current_location_lng,
                'last_gps_update_at' => $trip->last_gps_update_at,
            ];
        }

        return $timeline;
    }

    private function sendSms($phone, $message, array $context = []): bool
    {
        return app(SmsService::class)->send($phone, $message, $context + ['purpose' => 'tracking_otp']);
    }

    private function publicTrackingSettings($tenant): array
    {
        return array_merge([
            'show_status' => true,
            'show_region' => true,
            'show_eta' => true,
            'show_progress' => true,
            'show_timeline' => true,
            'show_company_contact' => true,
            'show_vehicle_registration' => false,
            'show_driver_name' => false,
            'show_last_update' => false,
        ], $tenant?->settings['public_tracking'] ?? []);
    }

    private function waybillPublicTrackingExpired(Waybill $waybill): bool
    {
        $closedAt = match ($waybill->status) {
            'delivered' => $waybill->delivered_at,
            'returned' => $waybill->returned_at,
            'abandoned' => $waybill->abandoned_at,
            default => null,
        };

        return $closedAt && $closedAt->lte(now()->subDays(self::PUBLIC_TRACKING_RETENTION_DAYS));
    }

    private function shipmentPublicTrackingExpired(ShipmentOrder $shipmentOrder): bool
    {
        $shipmentOrder->loadMissing('trips');

        if ($shipmentOrder->trips->isEmpty()) {
            return false;
        }

        $closedStatuses = ['delivered', 'completed', 'cancelled'];
        $allTripsClosed = $shipmentOrder->trips->every(
            fn ($trip) => in_array($trip->status, $closedStatuses, true)
        );

        if (!$allTripsClosed) {
            return false;
        }

        $closedAt = $shipmentOrder->trips->reduce(function ($latest, $trip) {
            $date = $trip->actual_arrival ?: $trip->updated_at;

            if (!$date) {
                return $latest;
            }

            return !$latest || $date->gt($latest) ? $date : $latest;
        });

        return $closedAt && $closedAt->lte(now()->subDays(self::PUBLIC_TRACKING_RETENTION_DAYS));
    }

    private function normalizePhone(?string $phone): ?string
    {
        return app(SmsService::class)->normalizePhone($phone);
    }

    private function ensureOtpRequestIsNotLimited(Request $request, string $identifier, string $phone): void
    {
        $key = $this->otpRequestKey($request, $identifier, $phone);

        if (! RateLimiter::tooManyAttempts($key, 5)) {
            return;
        }

        event(new Lockout($request));
        $seconds = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'error' => 'Too many tracking attempts. Please try again in '.ceil($seconds / 60).' minutes.',
        ]);
    }

    private function hitOtpRequestLimit(Request $request, string $identifier, string $phone, int $decaySeconds = 900): void
    {
        RateLimiter::hit($this->otpRequestKey($request, $identifier, $phone), $decaySeconds);
        RateLimiter::hit('tracking-otp-ip|'.$request->ip(), $decaySeconds);
    }

    private function otpRequestKey(Request $request, string $identifier, string $phone): string
    {
        return Str::lower('tracking-otp|'.$identifier.'|'.$phone.'|'.$request->ip());
    }

    private function ensureOtpVerifyIsNotLimited(Request $request, string $phone, string $trackingId): void
    {
        $key = $this->otpVerifyKey($request, $phone, $trackingId);

        if (! RateLimiter::tooManyAttempts($key, 5)) {
            return;
        }

        event(new Lockout($request));
        $seconds = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'error' => 'Too many incorrect OTP attempts. Please request a new code in '.ceil($seconds / 60).' minutes.',
        ]);
    }

    private function hitOtpVerifyLimit(Request $request, string $phone, string $trackingId): void
    {
        RateLimiter::hit($this->otpVerifyKey($request, $phone, $trackingId), 900);
    }

    private function otpVerifyKey(Request $request, string $phone, string $trackingId): string
    {
        return Str::lower('tracking-verify|'.$trackingId.'|'.$phone.'|'.$request->ip());
    }
}
