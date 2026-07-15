<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Departure;
use App\Models\OperatorStorefront;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OperatorBookingController extends Controller
{
    public function show(Request $request, string $slug): View
    {
        $storefront = OperatorStorefront::with('tenant')->where('slug', $slug)->firstOrFail();
        abort_unless($storefront->is_published || auth()->user()?->tenant_id === $storefront->tenant_id, 404);

        $printSettings = $storefront->tenant->settings['print'] ?? [];
        $storefront->display_name = $storefront->tenant->name;
        $storefront->logo_url = $storefront->tenant->logo_url;
        $storefront->support_phone = $storefront->tenant->phone;
        $storefront->support_email = $storefront->tenant->email;
        $storefront->primary_color = $printSettings['accent_color'] ?? $storefront->primary_color;
        $storefront->accent_color = $printSettings['accent_color'] ?? $storefront->accent_color;

        $branches = Branch::where('tenant_id', $storefront->tenant_id)->where('is_active', true)->orderBy('name')->get();
        $departures = collect();
        if ($request->filled(['from', 'to', 'date'])) {
            $departures = Departure::with(['transportRoute.originBranch', 'transportRoute.destinationBranch', 'busProfile.vehicle'])
                ->withCount(['seats as available_seats_count' => fn ($q) => $q->where('status', 'available')])
                ->where('tenant_id', $storefront->tenant_id)->where('status', 'open_for_booking')
                ->whereDate('service_date', $request->date)
                ->whereHas('transportRoute', fn ($q) => $q->where('origin_branch_id', $request->from)->where('destination_branch_id', $request->to))
                ->orderBy('scheduled_departure_at')->get();
        }

        return view('operator.booking.show', compact('storefront', 'branches', 'departures'));
    }
}
