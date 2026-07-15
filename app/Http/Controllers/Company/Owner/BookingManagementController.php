<?php

namespace App\Http\Controllers\Company\Owner;

use App\Http\Controllers\Controller;
use App\Models\Departure;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingManagementController extends Controller
{
    public function index(Request $request): View
    {
        $tenantId = auth()->user()->tenant_id;
        $departures = Departure::with(['transportRoute', 'busProfile.vehicle', 'seats'])
            ->where('tenant_id', $tenantId)
            ->whereIn('status', ['open_for_booking', 'assigned', 'ready', 'boarding'])
            ->when($request->filled('date'), fn ($q) => $q->whereDate('service_date', $request->date))
            ->when($request->filled('search'), fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('departure_number', 'like', '%'.$request->search.'%')
                    ->orWhereHas('transportRoute', fn ($route) => $route->where('name', 'like', '%'.$request->search.'%'));
            }))
            ->orderBy('scheduled_departure_at')->get();

        return view('company.owner.booking.index', compact('departures'));
    }
}
