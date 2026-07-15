<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BooksController extends Controller
{
    private const SYNC_TABLES = [
        'invoices' => 'Invoices',
        'waybills' => 'Waybill invoices',
        'payments' => 'Payments',
        'expenses' => 'Expenses',
        'workshop_purchase_orders' => 'Purchase orders',
    ];

    public function index(): View
    {
        return $this->renderBooks('overview');
    }

    public function syncIndex(): View
    {
        return $this->renderBooks('sync');
    }

    public function connect(): RedirectResponse
    {
        $this->authorizeBooksAccess('manage_zoho_books');

        abort_unless($this->planAllowsZoho(), 403, 'Zoho Books is available from Flow Scale and above.');
        abort_unless((bool) data_get($this->settings(), 'enabled'), 422, 'Enable Zoho Books in company settings first.');
        abort_unless(filled(config('services.zoho.client_id')), 422, 'Zoho client ID is missing from the environment.');

        $state = Str::random(40);
        session(['zoho_oauth_state' => $state]);

        $query = http_build_query([
            'scope' => 'ZohoBooks.fullaccess.all',
            'client_id' => config('services.zoho.client_id'),
            'response_type' => 'code',
            'access_type' => 'offline',
            'redirect_uri' => $this->redirectUri(),
            'state' => $state,
            'prompt' => 'consent',
        ]);

        return redirect()->away(rtrim((string) config('services.zoho.accounts_url'), '/').'/oauth/v2/auth?'.$query);
    }

    public function callback(Request $request): RedirectResponse
    {
        $this->authorizeBooksAccess('manage_zoho_books');

        $sessionState = (string) session('zoho_oauth_state');
        $requestState = (string) $request->query('state');

        abort_unless(filled($sessionState) && filled($requestState) && hash_equals($sessionState, $requestState), 403);
        session()->forget('zoho_oauth_state');

        if ($request->filled('error')) {
            return redirect()->route('books.index')->withErrors(['zoho' => 'Zoho authorization was not completed: '.$request->query('error')]);
        }

        $code = (string) $request->query('code');
        abort_unless(filled($code), 422, 'Zoho did not return an authorization code.');
        abort_unless(filled(config('services.zoho.client_secret')), 422, 'Zoho client secret is missing from the environment.');

        $response = Http::timeout(20)->connectTimeout(8)->asForm()->post(rtrim((string) config('services.zoho.accounts_url'), '/').'/oauth/v2/token', [
            'grant_type' => 'authorization_code',
            'client_id' => config('services.zoho.client_id'),
            'client_secret' => config('services.zoho.client_secret'),
            'redirect_uri' => $this->redirectUri(),
            'code' => $code,
        ]);

        $tenant = auth()->user()->tenant;
        $settings = $tenant->settings ?? [];
        $zoho = $settings['zoho_books'] ?? [];

        if (!$response->successful()) {
            $zoho = array_merge($zoho, [
                'oauth_status' => 'token_exchange_failed',
                'sync_error' => Str::limit($response->body(), 500),
            ]);

            $settings['zoho_books'] = $zoho;
            $tenant->settings = $settings;
            $tenant->save();

            return redirect()->route('books.index')->withErrors(['zoho' => 'Zoho connected page returned, but token exchange failed. Check client secret and redirect URI.']);
        }

        $payload = $response->json();
        $zoho = array_merge($zoho, [
            'enabled' => true,
            'oauth_status' => 'connected',
            'connected_at' => now()->toISOString(),
            'sync_error' => null,
            'token_expires_at' => now()->addSeconds((int) ($payload['expires_in'] ?? 3600))->toISOString(),
        ]);

        if (filled($payload['access_token'] ?? null)) {
            $zoho['access_token'] = Crypt::encryptString($payload['access_token']);
        }

        if (filled($payload['refresh_token'] ?? null)) {
            $zoho['refresh_token'] = Crypt::encryptString($payload['refresh_token']);
        }

        $settings['zoho_books'] = $zoho;
        $tenant->settings = $settings;
        $tenant->save();

        return redirect()->route('books.index')->with('success', 'Zoho Books account connected.');
    }

    private function renderBooks(string $mode): View
    {
        $tenant = auth()->user()->tenant;
        $this->authorizeBooksAccess('view_books_module');

        $settings = $this->settings();
        $organizationId = data_get($settings, 'organization_id');

        return view('company.books.index', [
            'mode' => $mode,
            'settings' => $settings,
            'planEnabled' => $this->planAllowsZoho(),
            'syncRows' => $this->syncRows($tenant->id),
            'lastSync' => data_get($settings, 'last_sync_at'),
            'lastSyncSummary' => data_get($settings, 'last_sync_summary', []),
            'redirectUri' => $this->redirectUri(),
            'zohoUrl' => filled($organizationId)
                ? rtrim((string) config('services.zoho.books_url'), '/').'/app#/organizations/'.$organizationId
                : (string) config('services.zoho.books_url'),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $this->authorizeBooksAccess('manage_zoho_books');

        abort_unless($this->planAllowsZoho(), 403, 'Zoho Books is available from Flow Scale and above.');

        $data = $request->validate([
            'enabled' => ['nullable', 'boolean'],
            'organization_id' => ['nullable', 'string', 'max:120'],
            'income_account' => ['nullable', 'string', 'max:120'],
            'expense_account' => ['nullable', 'string', 'max:120'],
            'tax_mapping' => ['nullable', 'string', 'max:500'],
            'sync_mode' => ['required', 'in:manual,automatic'],
        ]);

        $tenant = auth()->user()->tenant;
        $settings = $tenant->settings ?? [];
        $existing = $settings['zoho_books'] ?? [];

        $settings['zoho_books'] = array_merge($existing, [
            'enabled' => (bool) ($data['enabled'] ?? false),
            'organization_id' => trim((string) ($data['organization_id'] ?? '')),
            'income_account' => trim((string) ($data['income_account'] ?? '')),
            'expense_account' => trim((string) ($data['expense_account'] ?? '')),
            'tax_mapping' => trim((string) ($data['tax_mapping'] ?? '')),
            'sync_mode' => 'manual',
        ]);

        $tenant->settings = $settings;
        $tenant->save();

        return back()->with('success', 'Zoho Books settings saved.');
    }

    public function sync(Request $request): RedirectResponse
    {
        $this->authorizeBooksAccess('sync_records_to_zoho');

        abort_unless($this->planAllowsZoho(), 403, 'Zoho Books is available from Flow Scale and above.');
        abort_unless((bool) data_get($this->settings(), 'enabled'), 422, 'Enable Zoho Books in company settings first.');
        abort_unless(filled(data_get($this->settings(), 'organization_id')), 422, 'Add the Zoho organization ID in company settings first.');

        $tenant = auth()->user()->tenant;
        $summary = [];
        $accessToken = $this->zohoAccessToken($tenant);
        $organizationId = (string) data_get($this->settings(), 'organization_id');

        $this->clearUnsupportedZohoSyncStates((string) $tenant->id);

        foreach (self::SYNC_TABLES as $table => $label) {
            if (!$this->tableCanSync($table)) {
                $summary[$table] = ['label' => $label, 'synced' => 0, 'failed' => 0, 'skipped' => true];
                continue;
            }

            $rows = $this->syncableRecordsQuery($table, (string) $tenant->id)
                ->where(function ($query) {
                    $query->whereNull('zoho_id')
                        ->orWhereNull('zoho_sync_status')
                        ->orWhereIn('zoho_sync_status', ['pending', 'ready', 'error']);
                })
                ->limit(25)
                ->get();

            $synced = 0;
            $failed = 0;

            foreach ($rows as $row) {
                try {
                    $zohoId = $this->syncRecordToZoho($table, $row, $tenant, $organizationId, $accessToken);

                    $this->markZohoSynced($table, (string) $row->id, (string) $tenant->id, $zohoId);
                    $synced++;
                } catch (\Throwable $exception) {
                    $this->markZohoError($table, (string) $row->id, (string) $tenant->id, $exception->getMessage());
                    $failed++;
                }
            }

            $summary[$table] = ['label' => $label, 'synced' => $synced, 'failed' => $failed, 'skipped' => false];
        }

        $settings = $tenant->fresh()->settings ?? [];
        $settings['zoho_books'] = array_merge($settings['zoho_books'] ?? [], [
            'last_sync_at' => now()->toISOString(),
            'last_sync_summary' => $summary,
        ]);
        $tenant->settings = $settings;
        $tenant->save();

        return redirect()->route('books.sync.index')->with('success', 'Zoho sync completed. Check the queue for synced records or errors.');
    }

    private function syncRows(string $tenantId): array
    {
        return collect(self::SYNC_TABLES)
            ->map(function (string $label, string $table) use ($tenantId) {
                if (!$this->tableCanSync($table)) {
                    return [
                        'table' => $table,
                        'label' => $label,
                        'pending' => 0,
                        'ready' => 0,
                        'synced' => 0,
                        'errors' => 0,
                        'available' => false,
                    ];
                }

                $base = $this->syncableRecordsQuery($table, $tenantId);

                return [
                    'table' => $table,
                    'label' => $label,
                    'pending' => (clone $base)->where(fn ($query) => $query->whereNull('zoho_sync_status')->orWhere('zoho_sync_status', 'pending'))->count(),
                    'ready' => (clone $base)->where('zoho_sync_status', 'ready')->count(),
                    'synced' => (clone $base)->where('zoho_sync_status', 'synced')->count(),
                    'errors' => (clone $base)->where('zoho_sync_status', 'error')->count(),
                    'available' => true,
                ];
            })
            ->values()
            ->all();
    }

    private function syncableRecordsQuery(string $table, string $tenantId)
    {
        $query = DB::table($table)->where('tenant_id', $tenantId);

        if ($table === 'payments') {
            $query->whereNull('subscription_plan_id')
                ->where(function ($query) {
                    $query->where('payment_type', 'invoice')->orWhereNull('payment_type');
                })
                ->whereIn('status', ['completed', 'paid', 'verified']);
        }

        if ($table === 'expenses' && Schema::hasColumn('expenses', 'status')) {
            $query->whereIn('status', ['approved', 'reimbursed', 'paid', 'completed']);
        }

        if ($table === 'waybills' && Schema::hasColumn('waybills', 'amount')) {
            $query->where('amount', '>', 0);
        }

        if ($table === 'workshop_purchase_orders' && Schema::hasColumn('workshop_purchase_orders', 'status')) {
            $query->whereIn('status', ['approved', 'sent', 'partially_received', 'received']);
        }

        return $query;
    }

    private function clearUnsupportedZohoSyncStates(string $tenantId): void
    {
        if (Schema::hasTable('payments')) {
            DB::table('payments')
                ->where('tenant_id', $tenantId)
                ->whereNotNull('subscription_plan_id')
                ->whereIn('zoho_sync_status', ['pending', 'ready', 'error'])
                ->update([
                    'zoho_sync_status' => null,
                    'sync_error' => null,
                    'last_synced_at' => null,
                ]);
        }

        if (Schema::hasTable('workshop_purchase_orders')) {
            DB::table('workshop_purchase_orders')
                ->where('tenant_id', $tenantId)
                ->where('zoho_sync_status', 'error')
                ->where(function ($query) {
                    $query->where('sync_error', 'like', 'Zoho purchase order sync needs%')
                        ->orWhere('sync_error', 'like', 'Zoho purchase order sync is skipped%');
                })
                ->update([
                    'zoho_sync_status' => null,
                    'sync_error' => null,
                    'last_synced_at' => null,
                ]);
        }
    }

    private function syncRecordToZoho(string $table, object $row, $tenant, string $organizationId, string $accessToken): string
    {
        return match ($table) {
            'invoices' => $this->syncInvoice($row, $tenant, $organizationId, $accessToken),
            'waybills' => $this->syncWaybillInvoice($row, $tenant, $organizationId, $accessToken),
            'payments' => $this->syncPayment($row, $tenant, $organizationId, $accessToken),
            'expenses' => $this->syncExpense($row, $tenant, $organizationId, $accessToken),
            'workshop_purchase_orders' => $this->syncPurchaseOrder($row, $tenant, $organizationId, $accessToken),
            default => throw new \RuntimeException('Unsupported Zoho sync table.'),
        };
    }

    private function syncInvoice(object $invoice, $tenant, string $organizationId, string $accessToken): string
    {
        $customer = $invoice->customer_id
            ? DB::table('customers')->where('tenant_id', $tenant->id)->where('id', $invoice->customer_id)->first()
            : null;

        $contactId = $this->zohoContactId($tenant, $organizationId, $accessToken, [
            'key' => $customer ? 'customer:'.$customer->id : 'invoice:'.$invoice->id,
            'name' => $customer->name ?? 'TruckFlow Customer',
            'email' => $customer->email ?? null,
            'phone' => $customer->phone ?? null,
            'address' => $customer->address ?? null,
            'type' => 'customer',
        ]);

        $amount = max(0, (float) ($invoice->subtotal ?: $invoice->total_amount));
        $taxAmount = max(0, (float) $invoice->tax_amount);

        $payload = [
            'customer_id' => $contactId,
            'date' => $this->zohoDate($invoice->issue_date ?? $invoice->created_at),
            'due_date' => $this->zohoDate($invoice->due_date ?? $invoice->issue_date ?? $invoice->created_at),
            'reference_number' => (string) ($invoice->invoice_number ?: $invoice->id),
            'line_items' => [[
                'name' => 'TruckFlow transport service',
                'description' => 'TruckFlow invoice '.$invoice->invoice_number,
                'rate' => $amount,
                'quantity' => 1,
            ]],
        ];

        if ($taxAmount > 0) {
            $payload['notes'] = 'Tax recorded in TruckFlow: '.$invoice->currency.' '.number_format($taxAmount, 2).'. Map Zoho tax rules in settings for tax-native sync.';
        }

        $response = $this->zohoPost('invoices', $organizationId, $accessToken, $payload);

        $zohoId = (string) data_get($response, 'invoice.invoice_id');

        if (!filled($zohoId)) {
            throw new \RuntimeException('Zoho did not return an invoice ID.');
        }

        return $zohoId;
    }

    private function syncWaybillInvoice(object $waybill, $tenant, string $organizationId, string $accessToken): string
    {
        $contactId = $this->zohoContactId($tenant, $organizationId, $accessToken, [
            'key' => $waybill->customer_id ? 'customer:'.$waybill->customer_id : 'waybill:'.$waybill->id,
            'name' => $waybill->shipper_name ?: $waybill->consignee_name ?: 'Walk-in Customer',
            'email' => $waybill->shipper_email ?? null,
            'phone' => $waybill->shipper_phone ?? null,
            'address' => $waybill->origin_location ?? null,
            'type' => 'customer',
        ]);

        $description = collect([
            $waybill->tracking_number ? 'Tracking '.$waybill->tracking_number : null,
            trim(($waybill->origin_location ?: '').' to '.($waybill->destination_location ?: '')) ?: null,
            $waybill->package_name ?: $waybill->package_description,
        ])->filter()->implode(' | ');

        $payload = [
            'customer_id' => $contactId,
            'date' => $this->zohoDate($waybill->received_at ?? $waybill->created_at),
            'reference_number' => (string) ($waybill->tracking_number ?: $waybill->id),
            'line_items' => [[
                'name' => 'Waybill transport service',
                'description' => $description ?: 'Waybill transport service',
                'rate' => max(0, (float) $waybill->amount),
                'quantity' => 1,
            ]],
        ];

        $response = $this->zohoPost('invoices', $organizationId, $accessToken, $payload);

        $zohoId = (string) data_get($response, 'invoice.invoice_id');

        if (!filled($zohoId)) {
            throw new \RuntimeException('Zoho did not return a waybill invoice ID.');
        }

        return $zohoId;
    }

    private function syncPayment(object $payment, $tenant, string $organizationId, string $accessToken): string
    {
        if (!$payment->invoice_id) {
            throw new \RuntimeException('Only invoice-linked payments can be synced to Zoho customer payments.');
        }

        $invoice = DB::table('invoices')
            ->where('tenant_id', $tenant->id)
            ->where('id', $payment->invoice_id)
            ->first();

        if (!$invoice || !$invoice->zoho_id) {
            throw new \RuntimeException('Sync the related invoice to Zoho before syncing this payment.');
        }

        $customer = $invoice->customer_id
            ? DB::table('customers')->where('tenant_id', $tenant->id)->where('id', $invoice->customer_id)->first()
            : null;

        $contactId = $this->zohoContactId($tenant, $organizationId, $accessToken, [
            'key' => $customer ? 'customer:'.$customer->id : 'invoice:'.$invoice->id,
            'name' => $customer->name ?? 'TruckFlow Customer',
            'email' => $customer->email ?? null,
            'phone' => $customer->phone ?? null,
            'address' => $customer->address ?? null,
            'type' => 'customer',
        ]);

        $payload = [
            'customer_id' => $contactId,
            'payment_mode' => (string) ($payment->method ?: 'cash'),
            'amount' => (float) $payment->amount,
            'date' => $this->zohoDate($payment->paid_at ?? $payment->created_at),
            'reference_number' => (string) ($payment->transaction_reference ?: $payment->id),
            'invoices' => [[
                'invoice_id' => $invoice->zoho_id,
                'amount_applied' => (float) $payment->amount,
            ]],
        ];

        $response = $this->zohoPost('customerpayments', $organizationId, $accessToken, $payload);

        $zohoId = (string) (data_get($response, 'payment.payment_id') ?: data_get($response, 'customerpayment.payment_id'));

        if (!filled($zohoId)) {
            throw new \RuntimeException('Zoho did not return a payment ID.');
        }

        return $zohoId;
    }

    private function syncExpense(object $expense, $tenant, string $organizationId, string $accessToken): string
    {
        $accountId = (string) data_get($this->settings(), 'expense_account');

        if (!filled($accountId)) {
            throw new \RuntimeException('Set the Zoho expense account ID in company settings before syncing expenses.');
        }

        $payload = [
            'account_id' => $accountId,
            'date' => $this->zohoDate($expense->expense_date ?? $expense->created_at),
            'amount' => (float) $expense->amount,
            'description' => trim(($expense->category ?: 'Expense').' '.($expense->description ?: '')),
            'reference_number' => (string) ($expense->receipt_number ?: $expense->id),
            'notes' => $expense->supplier_name ? 'Supplier: '.$expense->supplier_name : null,
        ];

        $response = $this->zohoPost('expenses', $organizationId, $accessToken, array_filter($payload, fn ($value) => $value !== null && $value !== ''));

        $zohoId = (string) data_get($response, 'expense.expense_id');

        if (!filled($zohoId)) {
            throw new \RuntimeException('Zoho did not return an expense ID.');
        }

        return $zohoId;
    }

    private function syncPurchaseOrder(object $purchaseOrder, $tenant, string $organizationId, string $accessToken): string
    {
        $supplier = $purchaseOrder->workshop_supplier_id && Schema::hasTable('workshop_suppliers')
            ? DB::table('workshop_suppliers')
                ->where('tenant_id', $tenant->id)
                ->where('id', $purchaseOrder->workshop_supplier_id)
                ->first()
            : null;

        $vendorId = $this->zohoContactId($tenant, $organizationId, $accessToken, [
            'key' => $supplier ? 'vendor:'.$supplier->id : 'vendor:name:'.Str::lower((string) $purchaseOrder->supplier_name),
            'name' => $supplier->name ?? $purchaseOrder->supplier_name ?? 'Workshop Supplier',
            'email' => $supplier->email ?? null,
            'phone' => $supplier->phone ?? $purchaseOrder->supplier_contact ?? null,
            'address' => $supplier->address ?? $purchaseOrder->supplier_address ?? null,
            'type' => 'vendor',
        ]);

        $items = DB::table('workshop_purchase_order_items')
            ->where('tenant_id', $tenant->id)
            ->where('workshop_purchase_order_id', $purchaseOrder->id)
            ->get();

        $lineItems = $items->map(function ($item) use ($tenant, $organizationId, $accessToken) {
            $quantity = max(1, (float) $item->quantity_ordered);
            $rate = (float) ($item->unit_cost ?: ($item->total_cost / max(1, $quantity)));
            $itemId = $this->zohoPurchaseItemId($tenant, $organizationId, $accessToken, $item, $rate);

            return array_filter([
                'item_id' => $itemId,
                'name' => (string) ($item->item_name ?: $item->part_number ?: 'Workshop item'),
                'description' => trim(collect([$item->part_number, $item->notes])->filter()->implode(' | ')),
                'quantity' => $quantity,
                'rate' => $rate,
            ], fn ($value) => $value !== null && $value !== '');
        })->values()->all();

        if (empty($lineItems)) {
            $lineItems = [[
                'item_id' => $this->zohoFallbackPurchaseItemId($tenant, $organizationId, $accessToken),
                'name' => 'Workshop purchase',
                'description' => (string) ($purchaseOrder->notes ?: $purchaseOrder->po_number),
                'quantity' => 1,
                'rate' => max(0, (float) $purchaseOrder->subtotal ?: (float) $purchaseOrder->total_amount),
            ]];
        }

        $payload = array_filter([
            'vendor_id' => $vendorId,
            'date' => $this->zohoDate($purchaseOrder->created_at),
            'delivery_date' => $purchaseOrder->expected_delivery_date ? $this->zohoDate($purchaseOrder->expected_delivery_date) : null,
            'reference_number' => (string) ($purchaseOrder->po_number ?: $purchaseOrder->id),
            'line_items' => $lineItems,
            'notes' => $purchaseOrder->notes,
            'terms' => $purchaseOrder->terms,
        ], fn ($value) => $value !== null && $value !== '');

        if ((float) $purchaseOrder->tax_amount > 0) {
            $payload['notes'] = trim(($payload['notes'] ?? '')."\nTax recorded in TruckFlow: ".number_format((float) $purchaseOrder->tax_amount, 2).'. Map Zoho tax rules in settings for tax-native PO sync.');
        }

        $response = $this->zohoPost('purchaseorders', $organizationId, $accessToken, $payload);
        $zohoId = (string) (data_get($response, 'purchaseorder.purchaseorder_id') ?: data_get($response, 'purchase_order.purchaseorder_id'));

        if (!filled($zohoId)) {
            throw new \RuntimeException('Zoho did not return a purchase order ID.');
        }

        return $zohoId;
    }

    private function zohoPurchaseItemId($tenant, string $organizationId, string $accessToken, object $item, float $rate): string
    {
        $name = trim((string) ($item->item_name ?: $item->part_number ?: 'Workshop item'));
        $key = $item->spare_part_id ? 'part:'.$item->spare_part_id : 'po_item:'.Str::slug($name);

        return $this->zohoItemId($tenant, $organizationId, $accessToken, $key, $name, $rate, $item->part_number ?? null);
    }

    private function zohoFallbackPurchaseItemId($tenant, string $organizationId, string $accessToken): string
    {
        return $this->zohoItemId($tenant, $organizationId, $accessToken, 'workshop_purchase', 'TruckFlow workshop purchase', 0, null);
    }

    private function zohoItemId($tenant, string $organizationId, string $accessToken, string $key, string $name, float $rate, ?string $sku): string
    {
        $settings = $tenant->fresh()->settings ?? [];
        $zoho = $settings['zoho_books'] ?? [];
        $map = $zoho['item_map'] ?? [];

        if (filled($map[$key] ?? null)) {
            return (string) $map[$key];
        }

        $itemName = trim($name) ?: 'TruckFlow workshop item';
        $existing = $this->zohoFindPurchaseItem($organizationId, $accessToken, $itemName);

        if ($existing) {
            $map[$key] = $existing;
            $zoho['item_map'] = $map;
            $settings['zoho_books'] = $zoho;
            $tenant->settings = $settings;
            $tenant->save();

            return $existing;
        }

        $payload = array_filter([
            'name' => 'TF Purchase - '.$itemName,
            'sku' => $sku ? Str::limit((string) $sku, 90, '') : null,
            'rate' => 0,
            'purchase_rate' => max(0, $rate),
            'item_type' => 'purchases',
            'product_type' => 'goods',
            'description' => 'Created from TruckFlow workshop purchase order sync.',
        ], fn ($value) => $value !== null && $value !== '');

        $response = $this->zohoPost('items', $organizationId, $accessToken, $payload);
        $itemId = (string) data_get($response, 'item.item_id');

        if (!filled($itemId)) {
            throw new \RuntimeException('Zoho did not return an item ID for purchase item '.$itemName.'.');
        }

        $map[$key] = $itemId;
        $zoho['item_map'] = $map;
        $settings['zoho_books'] = $zoho;
        $tenant->settings = $settings;
        $tenant->save();

        return $itemId;
    }

    private function zohoFindPurchaseItem(string $organizationId, string $accessToken, string $name): ?string
    {
        $response = Http::timeout(20)->connectTimeout(8)
            ->withHeaders($this->zohoAuthHeaders($accessToken))
            ->acceptJson()
            ->get($this->zohoApiUrl('items', $organizationId), ['search_text' => $name]);

        if (!$response->successful()) {
            return null;
        }

        $items = collect(data_get($response->json(), 'items', []));
        $match = $items->first(function ($item) {
            $itemType = $item['item_type'] ?? null;

            return in_array($itemType, ['purchases', 'sales_and_purchases'], true);
        });

        return (string) data_get($match, 'item_id') ?: null;
    }

    private function zohoContactId($tenant, string $organizationId, string $accessToken, array $contact): string
    {
        $settings = $tenant->fresh()->settings ?? [];
        $zoho = $settings['zoho_books'] ?? [];
        $map = $zoho['contact_map'] ?? [];
        $key = (string) $contact['key'];

        if (filled($map[$key] ?? null)) {
            return (string) $map[$key];
        }

        $existing = $this->zohoFindContact($organizationId, $accessToken, (string) $contact['name'], (string) ($contact['type'] ?? 'customer'));

        if ($existing) {
            $map[$key] = $existing;
            $zoho['contact_map'] = $map;
            $settings['zoho_books'] = $zoho;
            $tenant->settings = $settings;
            $tenant->save();

            return $existing;
        }

        $payload = array_filter([
            'contact_name' => (string) $contact['name'],
            'company_name' => (string) $contact['name'],
            'contact_type' => $contact['type'] ?? 'customer',
            'email' => $contact['email'] ?? null,
            'phone' => $contact['phone'] ?? null,
            'billing_address' => filled($contact['address'] ?? null) ? ['address' => $contact['address']] : null,
        ], fn ($value) => $value !== null && $value !== '');

        $response = $this->zohoPost('contacts', $organizationId, $accessToken, $payload);
        $contactId = (string) data_get($response, 'contact.contact_id');

        if (!filled($contactId)) {
            throw new \RuntimeException('Zoho did not return a contact ID.');
        }

        $map[$key] = $contactId;
        $zoho['contact_map'] = $map;
        $settings['zoho_books'] = $zoho;
        $tenant->settings = $settings;
        $tenant->save();

        return $contactId;
    }

    private function zohoFindContact(string $organizationId, string $accessToken, string $name, string $type): ?string
    {
        $response = Http::timeout(20)->connectTimeout(8)
            ->withHeaders($this->zohoAuthHeaders($accessToken))
            ->acceptJson()
            ->get($this->zohoApiUrl('contacts', $organizationId), ['search_text' => $name]);

        if (!$response->successful()) {
            return null;
        }

        $contacts = collect(data_get($response->json(), 'contacts', []));
        $match = $contacts->first(function ($contact) use ($type) {
            $contactType = $contact['contact_type'] ?? null;

            return !$contactType || $contactType === $type;
        });

        return (string) data_get($match, 'contact_id') ?: null;
    }

    private function zohoPost(string $resource, string $organizationId, string $accessToken, array $payload): array
    {
        $response = Http::timeout(20)->connectTimeout(8)
            ->withHeaders($this->zohoAuthHeaders($accessToken))
            ->acceptJson()
            ->asJson()
            ->post($this->zohoApiUrl($resource, $organizationId), $payload);

        $json = $response->json() ?? [];

        if (!$response->successful() || (int) data_get($json, 'code', 0) !== 0) {
            $message = data_get($json, 'message') ?: $response->body();
            throw new \RuntimeException(Str::limit((string) $message, 700));
        }

        return $json;
    }

    private function zohoApiUrl(string $resource, string $organizationId): string
    {
        return rtrim((string) config('services.zoho.books_api_url', 'https://www.zohoapis.com/books/v3'), '/')
            .'/'.ltrim($resource, '/')
            .'?organization_id='.urlencode($organizationId);
    }

    private function zohoAuthHeaders(string $accessToken): array
    {
        return ['Authorization' => 'Zoho-oauthtoken '.$accessToken];
    }

    private function zohoAccessToken($tenant): string
    {
        $settings = $tenant->settings ?? [];
        $zoho = $settings['zoho_books'] ?? [];
        $accessToken = filled($zoho['access_token'] ?? null) ? Crypt::decryptString($zoho['access_token']) : null;
        $expiresAt = filled($zoho['token_expires_at'] ?? null) ? Carbon::parse($zoho['token_expires_at']) : null;

        if (filled($accessToken) && $expiresAt && $expiresAt->isFuture()) {
            return $accessToken;
        }

        $refreshToken = filled($zoho['refresh_token'] ?? null) ? Crypt::decryptString($zoho['refresh_token']) : null;

        if (!filled($refreshToken)) {
            throw new \RuntimeException('Zoho refresh token is missing. Reconnect Zoho Books.');
        }

        $response = Http::timeout(20)->connectTimeout(8)->asForm()->post(rtrim((string) config('services.zoho.accounts_url'), '/').'/oauth/v2/token', [
            'grant_type' => 'refresh_token',
            'client_id' => config('services.zoho.client_id'),
            'client_secret' => config('services.zoho.client_secret'),
            'refresh_token' => $refreshToken,
        ]);

        if (!$response->successful() || !filled($response->json('access_token'))) {
            throw new \RuntimeException('Could not refresh Zoho access token. Reconnect Zoho Books.');
        }

        $accessToken = $response->json('access_token');
        $zoho['access_token'] = Crypt::encryptString($accessToken);
        $zoho['token_expires_at'] = now()->addSeconds((int) ($response->json('expires_in') ?? 3600))->toISOString();
        $settings['zoho_books'] = $zoho;
        $tenant->settings = $settings;
        $tenant->save();

        return $accessToken;
    }

    private function markZohoSynced(string $table, string $id, string $tenantId, string $zohoId): void
    {
        $updates = [
            'zoho_id' => $zohoId,
            'zoho_sync_status' => 'synced',
            'sync_error' => null,
            'last_synced_at' => now(),
        ];

        if (Schema::hasColumn($table, 'updated_at')) {
            $updates['updated_at'] = now();
        }

        DB::table($table)->where('tenant_id', $tenantId)->where('id', $id)->update($updates);
    }

    private function markZohoError(string $table, string $id, string $tenantId, string $message): void
    {
        $updates = [
            'zoho_sync_status' => 'error',
            'sync_error' => Str::limit($message, 1000),
            'last_synced_at' => now(),
        ];

        if (Schema::hasColumn($table, 'updated_at')) {
            $updates['updated_at'] = now();
        }

        DB::table($table)->where('tenant_id', $tenantId)->where('id', $id)->update($updates);
    }

    private function zohoDate($value): string
    {
        return $value ? Carbon::parse($value)->toDateString() : now()->toDateString();
    }

    private function tableCanSync(string $table): bool
    {
        return Schema::hasTable($table)
            && Schema::hasColumn($table, 'tenant_id')
            && Schema::hasColumn($table, 'zoho_sync_status')
            && Schema::hasColumn($table, 'last_synced_at')
            && Schema::hasColumn($table, 'sync_error');
    }

    private function settings(): array
    {
        return auth()->user()->tenant?->settings['zoho_books'] ?? [];
    }

    private function redirectUri(): string
    {
        return (string) (config('services.zoho.redirect_uri') ?: route('books.zoho.callback'));
    }

    private function planAllowsZoho(): bool
    {
        $tenant = auth()->user()->tenant;
        $plan = Str::of((string) $tenant?->subscription_plan)->lower()->replace([' ', '-'], '_')->toString();

        return in_array($plan, ['flow_scale', 'flow_core', 'flow_custom', 'scale', 'core', 'custom'], true)
            || str_contains($plan, 'scale')
            || str_contains($plan, 'core')
            || str_contains($plan, 'custom')
            || filled($tenant?->custom_plan_name);
    }

    private function authorizeBooksAccess(string $permission): void
    {
        $user = auth()->user();
        $ownerRole = in_array($user?->role, ['company_admin', 'owner', 'company_owner', 'admin'], true);

        abort_unless(
            $ownerRole
                || $user?->hasPermission('access_owner_workspace')
                || $user?->hasAnyPermission([$permission, 'manage_zoho_books', 'view_books_module', 'sync_records_to_zoho']),
            403
        );
    }
}
