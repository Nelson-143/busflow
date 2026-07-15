<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\TeamMemberProfile;
use App\Models\Branch;
use App\Models\BusProfile;
use App\Models\BusSchedule;
use App\Models\Departure;
use App\Models\OperatorStorefront;
use App\Models\TicketTemplate;
use App\Models\TransportRoute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PrintTemplateController extends Controller
{
    public function edit(): View
    {
        $tenant = auth()->user()->tenant;
        $storefront = OperatorStorefront::firstOrCreate(
            ['tenant_id' => $tenant->id],
            ['slug' => $this->availableStorefrontSlug($tenant->slug ?: $tenant->name), 'display_name' => $tenant->name]
        );
        $ticketTemplate = TicketTemplate::firstOrCreate(
            ['tenant_id' => $tenant->id],
            ['name' => 'Default passenger ticket', 'field_mapping' => []]
        );

        return view('company.print-settings.edit', [
            'tenant' => $tenant,
            'print' => $this->settings(),
            'finance' => $this->financeSettings(),
            'documents' => $this->documentSettings(),
            'unclaimedPolicy' => $this->unclaimedPolicy(),
            'savedRoutes' => $this->savedRoutes(),
            'operatingStations' => $this->operatingStations(),
            'operatingStationSettings' => $this->operatingStationSettings(),
            'expensePolicy' => $this->expensePolicy(),
            'expenseCategories' => auth()->user()->tenant?->settings['expense_categories'] ?? [],
            'maintenanceChecklists' => $this->maintenanceChecklists(),
            'timezoneOptions' => $this->timezoneOptions(),
            'publicTracking' => $this->publicTrackingSettings(),
            'procurement' => $this->procurementSettings(),
            'zohoBooks' => $this->zohoBooksSettings(),
            'approvalRoleOptions' => $this->approvalRoleOptions(),
            'storefront' => $storefront,
            'ticketTemplate' => $ticketTemplate,
            'ticketFields' => TicketTemplate::FIELDS,
            'busflowServiceClasses' => $this->busflowOptions('service_classes'),
            'busflowAmenities' => $this->busflowOptions('amenities'),
            'bookingReadiness' => [
                'Branches' => Branch::where('tenant_id', $tenant->id)->exists(),
                'Passenger routes' => TransportRoute::where('tenant_id', $tenant->id)->where('is_active', true)->exists(),
                'Configured buses' => BusProfile::where('tenant_id', $tenant->id)->where('is_active', true)->exists(),
                'Recurring schedules' => BusSchedule::where('tenant_id', $tenant->id)->where('is_active', true)->exists(),
                'Bookable departures' => Departure::where('tenant_id', $tenant->id)->where('status', 'open_for_booking')->where('scheduled_departure_at', '>', now())->exists(),
                'Ticket template' => filled($ticketTemplate->sample_path),
            ],
        ]);
    }

    private function availableStorefrontSlug(string $value): string
    {
        $base = Str::slug($value) ?: 'operator';
        $slug = $base;
        $suffix = 2;
        while (OperatorStorefront::where('slug', $slug)->exists()) $slug = $base.'-'.$suffix++;
        return $slug;
    }

    public function updateBusflowOptions(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'service_classes' => ['required', 'string', 'max:3000'],
            'amenities' => ['nullable', 'string', 'max:5000'],
        ]);

        $serviceClasses = $this->parseBusflowOptions($data['service_classes']);
        if ($serviceClasses === []) {
            return back()->withErrors(['service_classes' => 'Add at least one service class.'])->withInput();
        }

        $tenant = auth()->user()->tenant;
        $settings = $tenant->settings ?? [];
        $settings['busflow']['service_classes'] = $serviceClasses;
        $settings['busflow']['amenities'] = $this->parseBusflowOptions($data['amenities'] ?? '');
        $tenant->settings = $settings;
        $tenant->save();

        return redirect()->route('owner.settings.index', ['section' => 'operations'])
            ->with('success', 'Bus service classes and amenities updated.');
    }

    private function busflowOptions(string $key): array
    {
        $defaults = $key === 'service_classes'
            ? ['standard' => 'Standard', 'semi_luxury' => 'Semi Luxury', 'luxury' => 'Luxury', 'vip' => 'VIP']
            : ['ac' => 'Air conditioning', 'wifi' => 'Wi-Fi', 'usb' => 'USB charging', 'toilet' => 'Toilet', 'refreshments' => 'Refreshments'];

        return auth()->user()->tenant?->settings['busflow'][$key] ?? $defaults;
    }

    private function parseBusflowOptions(string $value): array
    {
        $options = [];
        foreach (preg_split('/\R/', $value) ?: [] as $line) {
            $line = trim($line);
            if ($line === '') continue;
            [$suppliedKey, $label] = array_pad(array_map('trim', explode('|', $line, 2)), 2, null);
            if ($label === null) {
                $label = $suppliedKey;
                $suppliedKey = Str::slug($label, '_');
            }
            $key = Str::limit(Str::slug($suppliedKey, '_'), 50, '');
            if ($key !== '' && $label !== '') $options[$key] = Str::limit($label, 80, '');
        }

        return $options;
    }

    public function update(Request $request): RedirectResponse
    {
        $tenant = auth()->user()->tenant;
        $data = $request->validate([
            'brand_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:80'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'tax_id' => ['nullable', 'string', 'max:120'],
            'invoice_terms' => ['nullable', 'string'],
            'grn_terms' => ['nullable', 'string'],
            'footer_note' => ['nullable', 'string'],
            'accent_color' => ['required', 'string', 'max:20'],
            'thermal_width' => ['required', 'integer', 'in:58,80'],
            'show_logo' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'max:2048', 'dimensions:min_width=120,min_height=120,max_width=1600,max_height=1600'],
        ]);

        $settings = $tenant->settings ?? [];
        $print = array_merge($this->settings(), collect($data)->except('logo')->all());
        $print['show_logo'] = $request->boolean('show_logo');

        if ($request->hasFile('logo')) {
            if (!empty($settings['print']['logo_url'])) {
                Storage::disk('public')->delete($settings['print']['logo_url']);
            }
            $print['logo_url'] = $request->file('logo')->store('tenant-print-logos', 'public');
            $tenant->logo_url = $print['logo_url'];
        }

        $settings['print'] = $print;
        $tenant->name = $print['brand_name'] ?: $tenant->name;
        $tenant->phone = $print['phone'] ?: $tenant->phone;
        $tenant->email = $print['email'] ?: $tenant->email;
        $tenant->address = $print['address'] ?: $tenant->address;
        $tenant->tax_id = $print['tax_id'] ?: $tenant->tax_id;
        $tenant->settings = $settings;
        $tenant->save();

        return back()->with('success', 'Company identity and document settings saved.');
    }

    public function updateFinance(Request $request): RedirectResponse
    {
        $tenant = auth()->user()->tenant;
        $data = $request->validate([
            'currency' => ['required', 'string', 'in:TZS,KES,UGX,USD,EUR'],
            'currency_enabled' => ['nullable', 'boolean'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'timezone' => ['required', 'string', 'in:'.implode(',', array_keys($this->timezoneOptions()))],
            'expense_policy' => ['nullable', 'array'],
            'expense_policy.*.method' => ['required_with:expense_policy', 'string', 'in:cash,advance,partner_station,fuel_card,company_account,purchase_order,workshop'],
            'expense_policy.*.approval' => ['required_with:expense_policy', 'string', 'in:dispatcher,owner,accountant'],
            'expense_policy.*.approval_flow_enabled' => ['nullable', 'boolean'],
            'expense_policy.*.approval_flow' => ['nullable', 'array'],
            'expense_policy.*.approval_flow.*' => ['nullable', 'string', 'max:120'],
            'expense_policy.*.receipt_required' => ['nullable', 'boolean'],
            'expense_policy.*.partner_stations' => ['nullable', 'string'],
            'expense_categories' => ['nullable', 'array'],
            'expense_categories.*.label' => ['nullable', 'string', 'max:120'],
            'expense_categories.*.method' => ['nullable', 'string', 'in:cash,advance,partner_station,fuel_card,company_account,purchase_order,workshop'],
            'expense_categories.*.approval' => ['nullable', 'string', 'in:dispatcher,owner,accountant'],
            'expense_categories.*.approval_flow_enabled' => ['nullable', 'boolean'],
            'expense_categories.*.approval_flow' => ['nullable', 'array'],
            'expense_categories.*.approval_flow.*' => ['nullable', 'string', 'max:120'],
            'expense_categories.*.receipt_required' => ['nullable', 'boolean'],
            'po_approval_required' => ['nullable', 'boolean'],
            'po_approval_flow' => ['nullable', 'array'],
            'po_approval_flow.*' => ['nullable', 'string', 'max:120'],
        ]);

        $settings = $tenant->settings ?? [];
        $settings['expense_categories'] = $this->normalizeExpenseCategories($request->input('expense_categories', []));
        $settings['currency'] = $data['currency'];
        $settings['finance'] = [
            'currency' => $data['currency'],
            'currency_enabled' => $request->boolean('currency_enabled'),
            'tax_rate' => (float) $data['tax_rate'],
        ];
        $settings['procurement'] = [
            'po_approval_required' => $request->boolean('po_approval_required'),
            'po_approval_flow' => $this->normalizeApprovalFlow($request->input('po_approval_flow', ['company_admin'])),
        ];
        $settings['timezone'] = $data['timezone'];
        $settings['expense_policy'] = $this->normalizeExpensePolicy($request->input('expense_policy', []), $settings['expense_categories']);
        $tenant->settings = $settings;
        $tenant->save();

        if (auth()->user()?->account) {
            auth()->user()->account->update([
                'currency' => $data['currency'],
                'is_currency_active' => $request->boolean('currency_enabled'),
                'tax_rate' => (float) $data['tax_rate'],
            ]);
        }

        return back()->with('success', 'Finance defaults saved.');
    }

    public function updatePublicTracking(Request $request): RedirectResponse
    {
        $tenant = auth()->user()->tenant;
        $settings = $tenant->settings ?? [];

        $settings['public_tracking'] = [
            'show_status' => $request->boolean('show_status'),
            'show_region' => $request->boolean('show_region'),
            'show_eta' => $request->boolean('show_eta'),
            'show_progress' => $request->boolean('show_progress'),
            'show_timeline' => $request->boolean('show_timeline'),
            'show_company_contact' => $request->boolean('show_company_contact'),
            'show_vehicle_registration' => $request->boolean('show_vehicle_registration'),
            'show_driver_name' => $request->boolean('show_driver_name'),
            'show_last_update' => $request->boolean('show_last_update'),
        ];

        $tenant->settings = $settings;
        $tenant->save();

        return back()->with('success', 'Public tracking visibility saved.');
    }

    public function updateUnclaimedPolicy(Request $request): RedirectResponse
    {
        $tenant = auth()->user()->tenant;
        $data = $request->validate([
            'first_reminder_days' => ['required', 'integer', 'min:0', 'max:365'],
            'second_reminder_days' => ['required', 'integer', 'min:0', 'max:365'],
            'mark_unclaimed_days' => ['required', 'integer', 'min:0', 'max:365'],
            'storage_fees_enabled' => ['nullable', 'boolean'],
            'storage_fee_start_days' => ['required', 'integer', 'min:0', 'max:365'],
            'storage_fee_amount' => ['required', 'numeric', 'min:0'],
            'return_initiated_days' => ['required', 'integer', 'min:0', 'max:365'],
            'abandoned_days' => ['required', 'integer', 'min:0', 'max:730'],
            'notify_shipper_days' => ['required', 'integer', 'min:0', 'max:365'],
        ]);

        $data['storage_fees_enabled'] = $request->boolean('storage_fees_enabled');

        if (!$data['storage_fees_enabled']) {
            $data['storage_fee_amount'] = 0;
        }

        $settings = $tenant->settings ?? [];
        $settings['unclaimed_policy'] = array_merge($this->unclaimedPolicy(), $data);
        $tenant->settings = $settings;
        $tenant->save();

        return back()->with('success', 'Unclaimed package policy saved.');
    }

    public function updateOperatingStations(Request $request): RedirectResponse
    {
        $tenant = auth()->user()->tenant;
        $data = $request->validate([
            'stations' => ['nullable', 'array'],
            'stations.*.name' => ['nullable', 'string', 'max:120'],
            'stations.*.code' => ['nullable', 'string', 'max:30'],
            'stations.*.city' => ['nullable', 'string', 'max:120'],
            'stations.*.phone' => ['nullable', 'string', 'max:80'],
            'stations.*.is_active' => ['nullable', 'boolean'],
            'use_for_workshop' => ['nullable', 'boolean'],
        ]);

        $stations = collect($data['stations'] ?? [])
            ->filter(fn ($station) => filled($station['name'] ?? null))
            ->map(function ($station) {
                $name = Str::of($station['name'])->squish()->toString();
                $code = Str::upper(Str::of($station['code'] ?: Str::substr($name, 0, 6))->squish()->replace(' ', '')->toString());

                return [
                    'key' => Str::slug($name, '_'),
                    'name' => $name,
                    'code' => $code,
                    'city' => Str::of($station['city'] ?? '')->squish()->toString(),
                    'phone' => Str::of($station['phone'] ?? '')->squish()->toString(),
                    'is_active' => (bool) ($station['is_active'] ?? true),
                ];
            })
            ->unique('key')
            ->values()
            ->all();

        $settings = $tenant->settings ?? [];
        $settings['operating_stations'] = $stations;
        $settings['operating_station_settings'] = array_merge($this->operatingStationSettings(), [
            'use_for_workshop' => $request->boolean('use_for_workshop'),
        ]);
        $tenant->settings = $settings;
        $tenant->save();

        return back()->with('success', 'Operating stations saved.');
    }

    public function updateRoutes(Request $request): RedirectResponse
    {
        $tenant = auth()->user()->tenant;
        $data = $request->validate([
            'routes' => ['nullable', 'array'],
            'routes.*.name' => ['nullable', 'string', 'max:120'],
            'routes.*.origin' => ['nullable', 'string', 'max:255'],
            'routes.*.destination' => ['nullable', 'string', 'max:255'],
            'routes.*.stops' => ['nullable'],
            'routes.*.distance_km' => ['nullable', 'numeric', 'min:0'],
        ]);

        $routes = collect($data['routes'] ?? [])
            ->filter(fn ($route) => filled($route['origin'] ?? null) && filled($route['destination'] ?? null))
            ->map(function ($route) {
                $origin = trim($route['origin']);
                $destination = trim($route['destination']);

                return [
                    'name' => $route['name'] ?: trim($origin.' to '.$destination),
                    'origin' => $origin,
                    'destination' => $destination,
                    'stops' => $this->normalizeRouteStops($route['stops'] ?? null, $origin, $destination),
                    'distance_km' => filled($route['distance_km'] ?? null) ? (float) $route['distance_km'] : null,
                ];
            })
            ->values()
            ->all();

        $settings = $tenant->settings ?? [];
        $settings['routes'] = $routes;
        $tenant->settings = $settings;
        $tenant->save();

        return back()->with('success', 'Company routes saved.');
    }

    public function updateMaintenanceChecklists(Request $request): RedirectResponse
    {
        $tenant = auth()->user()->tenant;
        $data = $request->validate([
            'checklists' => ['nullable', 'array'],
            'checklists.*.name' => ['nullable', 'string', 'max:120'],
            'checklists.*.description' => ['nullable', 'string', 'max:255'],
            'checklists.*.items' => ['nullable', 'string'],
        ]);

        $checklists = collect($data['checklists'] ?? [])
            ->filter(fn ($template) => filled($template['name'] ?? null) && filled($template['items'] ?? null))
            ->map(function ($template) {
                $name = Str::of($template['name'])->squish()->toString();
                $items = collect(preg_split('/\r\n|\r|\n/', (string) $template['items']))
                    ->map(fn ($item) => Str::of($item)->squish()->toString())
                    ->filter()
                    ->unique(fn ($item) => Str::lower($item))
                    ->values()
                    ->all();

                return [
                    'key' => Str::slug($name, '_'),
                    'name' => $name,
                    'description' => Str::of($template['description'] ?? '')->squish()->toString(),
                    'items' => $items,
                ];
            })
            ->filter(fn ($template) => count($template['items']) > 0)
            ->values()
            ->all();

        $settings = $tenant->settings ?? [];
        $settings['maintenance_checklists'] = $checklists ?: $this->defaultMaintenanceChecklists();
        $tenant->settings = $settings;
        $tenant->save();

        return back()->with('success', 'Maintenance checklist templates saved.');
    }

    public function preview(?string $document = 'invoice'): View
    {
        return view('company.print-settings.preview', [
            'tenant' => auth()->user()->tenant,
            'print' => $this->settings(),
            'documentType' => $document ?: 'invoice',
            'documents' => $this->documentSettings(),
        ]);
    }

    public function requestTenantReset(): RedirectResponse
    {
        $user = auth()->user();
        $tenant = $user->tenant;
        $token = Str::random(64);

        DB::table('tenant_reset_requests')->insert([
            'id' => (string) Str::uuid(),
            'tenant_id' => $tenant->id,
            'requested_by' => $user->id,
            'token_hash' => hash('sha256', $token),
            'expires_at' => now()->addHours(2),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Mail::raw(
            "A fresh start was requested for {$tenant->name}.\n\n"
            ."This will delete operational records for this tenant, but keep users, company settings, and subscription records.\n\n"
            ."Confirm within 2 hours:\n".route('owner.settings.tenant-reset.confirm', ['token' => $token])."\n\n"
            ."If you did not request this, ignore this email.",
            fn ($message) => $message->to($user->email)->subject('Confirm TruckFlow tenant fresh start')
        );

        return back()->with('success', 'Confirmation email sent. Open the link in your email to start fresh.');
    }

    public function confirmTenantReset(string $token): RedirectResponse
    {
        $tenant = auth()->user()->tenant;

        $resetRequest = DB::table('tenant_reset_requests')
            ->where('tenant_id', $tenant->id)
            ->where('token_hash', hash('sha256', $token))
            ->whereNull('confirmed_at')
            ->where('expires_at', '>', now())
            ->first();

        abort_unless($resetRequest, 404);

        DB::transaction(function () use ($tenant, $resetRequest) {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');

            try {
                if (Schema::hasTable('payments') && Schema::hasColumn('payments', 'tenant_id') && Schema::hasColumn('payments', 'payment_type')) {
                    $paymentQuery = DB::table('payments')->where('tenant_id', $tenant->id);
                    $paymentQuery->where(fn ($query) => $query->where('payment_type', '!=', 'subscription')->orWhereNull('payment_type'))->delete();
                }

                foreach ($this->tenantResetTables() as $table) {
                    if (Schema::hasTable($table) && Schema::hasColumn($table, 'tenant_id')) {
                        DB::table($table)->where('tenant_id', $tenant->id)->delete();
                    }
                }
            } finally {
                DB::statement('SET FOREIGN_KEY_CHECKS=1');
            }

            DB::table('tenant_reset_requests')->where('id', $resetRequest->id)->update([
                'confirmed_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('owner.settings.index')->with('success', 'Tenant operational data cleared. Users, company settings, and subscription records were kept.');
    }

    private function settings(): array
    {
        $tenant = auth()->user()->tenant;

        return array_merge([
            'brand_name' => $tenant->name,
            'phone' => null,
            'email' => null,
            'address' => $tenant->address,
            'tax_id' => $tenant->tax_id,
            'invoice_terms' => 'Payment is due by the date shown on this invoice.',
            'grn_terms' => "Goods are received subject to inspection. Keep this note for tracking, claims, and pickup verification.",
            'footer_note' => 'Thank you for choosing TruckFlow.',
            'accent_color' => '#7ed957',
            'thermal_width' => 80,
            'show_logo' => true,
            'logo_url' => $tenant->logo_url,
        ], $tenant->settings['print'] ?? []);
    }

    private function tenantResetTables(): array
    {
        return [
            'activity_log',
            'ai_decisions',
            'branch_inventories',
            'branches',
            'consignments',
            'customers',
            'customs_shipments',
            'drivers',
            'driver_documents',
            'driver_vehicle_assignments',
            'expenses',
            'geofences',
            'gps_logs',
            'invoices',
            'maintenance_logs',
            'maintenance_part_requests',
            'manifest_shipment_orders',
            'notifications',
            'parcel_manifest_waybills',
            'parcel_manifests',
            'proof_of_deliveries',
            'rate_cards',
            'shipment_documents',
            'shipment_order_status_histories',
            'shipment_orders',
            'spare_parts',
            'team_member_events',
            'team_member_profiles',
            'tracking_events',
            'tracking_otps',
            'trip_exception_reports',
            'trip_stops',
            'trips',
            'vehicle_documents',
            'vehicles',
            'warehouse_items',
            'warehouse_movements',
            'waybills',
            'workshop_request_items',
            'workshop_requests',
        ];
    }

    private function unclaimedPolicy(): array
    {
        $tenant = auth()->user()->tenant;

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
        ], $tenant->settings['unclaimed_policy'] ?? []);
    }

    private function financeSettings(): array
    {
        $tenant = auth()->user()->tenant;
        $account = auth()->user()?->account;

        return array_merge([
            'currency' => $tenant->settings['currency'] ?? $account?->currency ?? 'TZS',
            'currency_enabled' => $account?->is_currency_active ?? true,
            'tax_rate' => $account?->tax_rate ?? 0,
            'timezone' => $tenant->settings['timezone'] ?? 'Africa/Dar_es_Salaam',
        ], $tenant->settings['finance'] ?? []);
    }

    private function publicTrackingSettings(): array
    {
        $tenant = auth()->user()->tenant;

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
        ], $tenant->settings['public_tracking'] ?? []);
    }

    private function timezoneOptions(): array
    {
        return [
            'Africa/Dar_es_Salaam' => 'East Africa Time - Tanzania',
            'Africa/Nairobi' => 'East Africa Time - Kenya',
            'Africa/Kampala' => 'East Africa Time - Uganda',
            'Africa/Kigali' => 'Central Africa Time - Rwanda',
            'Africa/Addis_Ababa' => 'East Africa Time - Ethiopia',
            'Africa/Juba' => 'Central Africa Time - South Sudan',
            'UTC' => 'UTC',
        ];
    }

    private function procurementSettings(): array
    {
        $tenant = auth()->user()->tenant;

        return array_merge([
            'po_approval_required' => false,
            'po_approval_flow' => ['company_admin'],
        ], $tenant->settings['procurement'] ?? []);
    }

    private function approvalRoleOptions(): array
    {
        $tenant = auth()->user()->tenant;
        $settings = $tenant?->settings ?? [];

        $base = [
            'company_admin' => 'Manager / company admin',
            'owner' => 'Owner',
            'dispatcher' => 'Dispatcher',
            'front_desk_clerk' => 'Front desk clerk',
            'accountant' => 'Accountant',
            'warehouse_manager' => 'Warehouse manager',
            'mechanic' => 'Mechanic',
            'customs_agent' => 'Customs agent',
        ];

        $custom = TeamMemberProfile::with('user:id,tenant_id,role,name')
            ->where('tenant_id', auth()->user()->tenant_id)
            ->get()
            ->mapWithKeys(function ($profile) {
                $name = trim((string) data_get($profile->role_settings, 'access_profile_name'));

                if ($name === '') {
                    return [];
                }

                $autoName = trim(Str::headline((string) $profile->user?->role).' access - '.(string) $profile->user?->name);
                if ($autoName !== 'Access -' && strcasecmp($name, $autoName) === 0) {
                    return [];
                }

                return [Str::slug($name, '_') => $name.' (custom role)'];
            })
            ->all();

        $saved = collect($settings['procurement']['po_approval_flow'] ?? [])
            ->merge(collect($settings['expense_policy'] ?? [])->flatMap(fn ($policy) => $policy['approval_flow'] ?? []))
            ->merge(collect($settings['expense_categories'] ?? [])->flatMap(fn ($category) => $category['approval_flow'] ?? []))
            ->map(fn ($step) => Str::slug((string) $step, '_'))
            ->filter()
            ->unique()
            ->reject(fn ($step) => isset($base[$step]) || isset($custom[$step]))
            ->mapWithKeys(fn ($step) => [$step => Str::headline($step).' (saved custom role)'])
            ->all();

        return $base + $custom + $saved;
    }

    private function normalizeApprovalFlow($flow): array
    {
        return collect(is_array($flow) ? $flow : [$flow])
            ->map(fn ($step) => Str::slug((string) $step, '_'))
            ->filter()
            ->unique()
            ->values()
            ->whenEmpty(fn ($collection) => $collection->push('company_admin'))
            ->all();
    }

    private function expensePolicy(): array
    {
        $tenant = auth()->user()->tenant;

        return $this->mergeExpensePolicy($tenant->settings['expense_policy'] ?? []);
    }

    private function normalizeExpensePolicy(array $policy, array $customCategories = []): array
    {
        return collect($this->mergeExpensePolicy($policy))
            ->map(function (array $item, string $category) {
                $stations = $item['partner_stations'] ?? [];
                if (is_string($stations)) {
                    $stations = preg_split('/\r\n|\r|\n/', $stations);
                }

                return [
                    'label' => $item['label'] ?? $this->defaultExpensePolicy()[$category]['label'] ?? ucwords(str_replace('_', ' ', $category)),
                    'method' => $item['method'],
                    'approval' => $item['approval'],
                    'approval_flow_enabled' => (bool) ($item['approval_flow_enabled'] ?? false),
                    'approval_flow' => $this->normalizeApprovalFlow($item['approval_flow'] ?? [$item['approval']]),
                    'receipt_required' => (bool) ($item['receipt_required'] ?? false),
                    'partner_stations' => collect($stations)->map(fn ($station) => trim((string) $station))->filter()->values()->all(),
                ];
            })
            ->merge(collect($customCategories)->mapWithKeys(function (array $category) use ($policy) {
                $key = $category['key'];
                $item = array_merge($category, $policy[$key] ?? []);
                $stations = $item['partner_stations'] ?? [];
                if (is_string($stations)) {
                    $stations = preg_split('/\r\n|\r|\n/', $stations);
                }

                return [$key => [
                    'label' => $item['label'],
                    'method' => $item['method'],
                    'approval' => $item['approval'],
                    'approval_flow_enabled' => (bool) ($item['approval_flow_enabled'] ?? false),
                    'approval_flow' => $this->normalizeApprovalFlow($item['approval_flow'] ?? [$item['approval']]),
                    'receipt_required' => (bool) ($item['receipt_required'] ?? false),
                    'partner_stations' => collect($stations)->map(fn ($station) => trim((string) $station))->filter()->values()->all(),
                ]];
            }))
            ->all();
    }

    private function mergeExpensePolicy(array $policy): array
    {
        $customCategories = collect(auth()->user()->tenant?->settings['expense_categories'] ?? [])
            ->mapWithKeys(fn ($category) => [$category['key'] => $category])
            ->all();

        return collect($this->defaultExpensePolicy() + $customCategories)
            ->map(fn (array $defaults, string $category) => array_merge($defaults, $policy[$category] ?? []))
            ->all();
    }

    private function normalizeExpenseCategories(array $categories): array
    {
        return collect($categories)
            ->filter(fn ($category) => filled($category['label'] ?? null))
            ->map(function ($category) {
                $label = trim($category['label']);

                return [
                    'key' => Str::slug($label, '_'),
                    'label' => $label,
                    'method' => $category['method'] ?? 'cash',
                    'approval' => $category['approval'] ?? 'dispatcher',
                    'approval_flow_enabled' => (bool) ($category['approval_flow_enabled'] ?? false),
                    'approval_flow' => $this->normalizeApprovalFlow($category['approval_flow'] ?? [$category['approval'] ?? 'dispatcher']),
                    'receipt_required' => (bool) ($category['receipt_required'] ?? false),
                    'partner_stations' => [],
                ];
            })
            ->unique('key')
            ->values()
            ->all();
    }

    private function defaultExpensePolicy(): array
    {
        return Expense::defaultExpensePolicy();
    }

    private function documentSettings(): array
    {
        $print = $this->settings();

        return [
            'invoice' => [
                'name' => 'Invoice',
                'description' => 'Full PDF invoice for enterprise and finance work.',
                'terms' => $print['invoice_terms'],
            ],
            'thermal' => [
                'name' => 'Thermal receipt',
                'description' => 'Counter receipt for small printers.',
                'terms' => $print['footer_note'],
            ],
            'grn' => [
                'name' => 'Goods Received Note',
                'description' => 'Proof that cargo was received at the counter.',
                'terms' => $print['grn_terms'],
            ],
            'label' => [
                'name' => 'Package Label',
                'description' => 'Barcode label attached to goods for loading, scanning, and release.',
                'terms' => 'Barcode label for parcel handling.',
            ],
        ];
    }

    private function savedRoutes(): array
    {
        return auth()->user()->tenant?->settings['routes'] ?? [];
    }

    private function operatingStations(): array
    {
        return auth()->user()->tenant?->settings['operating_stations'] ?? [];
    }

    private function operatingStationSettings(): array
    {
        return array_merge([
            'use_for_workshop' => false,
        ], auth()->user()->tenant?->settings['operating_station_settings'] ?? []);
    }

    private function zohoBooksSettings(): array
    {
        return array_merge([
            'enabled' => false,
            'organization_id' => '',
            'income_account' => '',
            'expense_account' => '',
            'tax_mapping' => '',
            'sync_mode' => 'manual',
        ], auth()->user()->tenant?->settings['zoho_books'] ?? []);
    }

    private function maintenanceChecklists(): array
    {
        return auth()->user()->tenant?->settings['maintenance_checklists'] ?? $this->defaultMaintenanceChecklists();
    }

    private function defaultMaintenanceChecklists(): array
    {
        return [
            [
                'key' => 'truck_tractor_inspection',
                'name' => 'Truck Tractor Inspection',
                'description' => 'Default heavy vehicle service checklist.',
                'items' => ['Engine', 'Brakes', 'Suspension', 'Electrical', 'Tyres', 'Air system', 'Steering', 'Body', 'Lights', 'Fluids'],
            ],
            [
                'key' => 'minor_service',
                'name' => 'Minor Service Checklist',
                'description' => 'Quick service and safety review.',
                'items' => ['Oil level', 'Coolant', 'Brake fluid', 'Lights', 'Tyres', 'Battery', 'Wipers', 'Safety equipment'],
            ],
        ];
    }

    private function normalizeRouteStops($stops, string $origin, string $destination): array
    {
        if (is_string($stops)) {
            $stops = preg_split('/\r\n|\r|\n/', $stops);
        }

        $blocked = collect([$origin, $destination])
            ->map(fn ($location) => Str::of((string) $location)->lower()->squish()->toString())
            ->filter()
            ->all();

        return collect($stops ?? [])
            ->map(fn ($stop) => trim((string) $stop))
            ->filter()
            ->reject(fn ($stop) => in_array(Str::of($stop)->lower()->squish()->toString(), $blocked, true))
            ->unique(fn ($stop) => Str::of($stop)->lower()->squish()->toString())
            ->values()
            ->all();
    }
}
