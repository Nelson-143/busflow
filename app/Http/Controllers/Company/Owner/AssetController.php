<?php

namespace App\Http\Controllers\Company\Owner;

use App\Http\Controllers\Controller;
use App\Models\VehicleAsset;
use App\Models\VehicleAssetEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssetController extends Controller
{
    public function index(Request $request): View
    {
        $assets = VehicleAsset::with('vehicle')
            ->where('tenant_id', $this->tenantId())
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->category))
            ->when($request->filled('health'), function ($query) use ($request) {
                if ($request->health === 'flagged') {
                    $query->where('fraud_flag', true);
                } elseif ($request->health === 'replace') {
                    $query->where('condition', 'replace');
                } elseif ($request->health === 'active') {
                    $query->where('status', 'installed');
                }
            })
            ->latest()->paginate(15)->withQueryString();

        return view('company.owner.assets.index', compact('assets'));
    }

    public function show(VehicleAsset $asset): View
    {
        $this->ensureTenant($asset);
        $asset->load(['vehicle', 'events' => fn ($query) => $query->latest()]);

        return view('company.owner.assets.show', compact('asset'));
    }

    public function recordEvent(Request $request, VehicleAsset $asset): RedirectResponse
    {
        $this->ensureTenant($asset);
        $data = $request->validate([
            'event_type' => ['required', Rule::in(['inspected', 'rotated', 'failed', 'removed', 'replaced'])],
            'odometer_km' => ['required', 'numeric', 'min:0'],
            'measured_health_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'reason' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $distanceUsed = max(0, (float) $data['odometer_km'] - (float) ($asset->installed_odometer_km ?? 0));
        $premature = in_array($data['event_type'], ['failed', 'removed', 'replaced'], true)
            && $asset->expected_lifespan_km
            && $distanceUsed < ((float) $asset->expected_lifespan_km * .5);

        VehicleAssetEvent::create($data + [
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'vehicle_asset_id' => $asset->id,
            'created_by' => auth()->id(),
        ]);

        if (in_array($data['event_type'], ['failed', 'removed', 'replaced'], true)) {
            $asset->update([
                'status' => 'retired',
                'condition' => 'replace',
                'removed_at' => now()->toDateString(),
                'removed_odometer_km' => $data['odometer_km'],
                'failure_reason' => $data['reason'] ?? $data['event_type'],
                'failure_notes' => $data['notes'] ?? null,
                'fraud_flag' => $premature,
            ]);
            if ($data['event_type'] === 'failed') {
                $asset->vehicle->update([
                    'maintenance_lockout' => true,
                    'maintenance_lockout_reason' => $asset->name.' failed and requires inspection.',
                    'status' => 'maintenance',
                ]);
            }
        } elseif (isset($data['measured_health_percent'])) {
            $asset->update(['condition' => $data['measured_health_percent'] < 20 ? 'replace' : ($data['measured_health_percent'] < 50 ? 'fair' : 'good')]);
        }

        return back()->with('success', $premature ? 'Asset event recorded and flagged for premature failure review.' : 'Asset lifecycle event recorded.');
    }

    private function tenantId(): string
    {
        abort_unless(auth()->user()->tenant_id, 403);
        return auth()->user()->tenant_id;
    }

    private function ensureTenant(VehicleAsset $asset): void
    {
        abort_unless($asset->tenant_id === $this->tenantId(), 404);
    }
}
