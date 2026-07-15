<?php

namespace App\Http\Controllers\Purchase;

use App\Enums\PurchaseStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Purchase\StorePurchaseRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseDetails;
use App\Models\Supplier;
use App\Services\StockService;
use Carbon\Carbon;
use Exception;
use Haruncpi\LaravelIdGenerator\IdGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class PurchaseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $purchases = Purchase::with(['supplier'])
            ->where('user_id', auth()->id())
            ->where('account_id', auth()->user()->account_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('purchases.index', compact('purchases'));
    }

    public function approvedPurchases()
    {
        $purchases = Purchase::with(['supplier'])
            ->where('user_id', auth()->id())
            ->where('account_id', auth()->user()->account_id)
            ->where('status', PurchaseStatus::APPROVED->value)
            ->orderBy('approved_at', 'desc')
            ->get();

        return view('purchases.approved', compact('purchases'));
    }

    public function pendingPurchases()
    {
        $purchases = Purchase::with(['supplier'])
            ->where('user_id', auth()->id())
            ->where('account_id', auth()->user()->account_id)
            ->where('status', PurchaseStatus::PENDING->value)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('purchases.pending', compact('purchases'));
    }

    public function show($uuid)
    {
        $purchase = Purchase::with([
            'supplier',
            'details' => function($query) {
                $query->with(['product' => function($q) {
                    $q->with(['category', 'unit', 'productLocations.location']);
                }]);
            },
            'user',
            'approvedBy'
        ])
        ->where('uuid', $uuid)
        ->where('account_id', auth()->user()->account_id)
        ->firstOrFail();

        return view('purchases.show', compact('purchase'));
    }

    public function edit($uuid)
    {
        $purchase = Purchase::with(['supplier', 'details.product'])
            ->where('uuid', $uuid)
            ->where('account_id', auth()->user()->account_id)
            ->firstOrFail();

        if ($purchase->status == PurchaseStatus::APPROVED->value) {
            return redirect()->route('purchases.index')->with('error', 'Cannot edit an approved purchase.');
        }

        $suppliers = Supplier::where('account_id', auth()->user()->account_id)->get();
        $products = Product::with(['category', 'unit', 'productLocations.location'])
            ->where('account_id', auth()->user()->account_id)
            ->get();

        return view('purchases.edit', compact('purchase', 'suppliers', 'products'));
    }

    public function create()
    {
        $suppliers = Supplier::where('account_id', auth()->user()->account_id)->get();
        $products = Product::with(['category', 'unit', 'productLocations.location'])
            ->where('account_id', auth()->user()->account_id)
            ->get();

        return view('purchases.create', compact('suppliers', 'products'));
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'date' => 'required|date',
        'supplier_id' => 'required|exists:suppliers,id',
        'products' => 'required|array|min:1',
        'products.*.id' => 'required|exists:products,id',
        'products.*.quantity' => 'required|integer|min:1',
        'products.*.unitcost' => 'required|numeric|min:0',
        'tax_rate' => 'required|numeric|min:0|max:100',
    ]);

    $purchaseNumber = $this->generatePurchaseNumber();
    $totalAmount = 0;

    foreach ($validated['products'] as $product) {
        $totalAmount += $product['quantity'] * $product['unitcost'];
    }

    $taxAmount = $totalAmount * ($validated['tax_rate'] / 100);
    $totalAmountWithTaxes = $totalAmount + $taxAmount;

    DB::beginTransaction();
    try {
        $purchaseData = [
            'supplier_id' => $validated['supplier_id'],
            'date' => $validated['date'],
            'total_amount' => $totalAmountWithTaxes,
            'created_by' => auth()->id(),
            'purchase_no' => $purchaseNumber,
            'uuid' => Str::uuid(),
            'user_id' => auth()->id(),
            'account_id' => auth()->user()->account_id,
            'status' => PurchaseStatus::PENDING, // Use enum directly
        ];

        if (Schema::hasColumn('purchases', 'taxes')) {
            $purchaseData['taxes'] = $taxAmount;
        }

        $purchase = Purchase::create($purchaseData);

        foreach ($validated['products'] as $productData) {
            PurchaseDetails::create([
                'purchase_id' => $purchase->id,
                'product_id' => $productData['id'],
                'quantity' => $productData['quantity'],
                'unitcost' => $productData['unitcost'],
                'total' => $productData['quantity'] * $productData['unitcost'],
                'account_id' => auth()->user()->account_id,
            ]);
        }

        DB::commit();

        return redirect()->route('purchases.index')->with('success', 'Purchase created successfully! Awaiting approval.');

    } catch (Exception $e) {
        DB::rollBack();
        Log::error('Purchase creation failed', ['error' => $e->getMessage()]);
        return redirect()->back()->with('error', 'Failed to create purchase: ' . $e->getMessage())->withInput();
    }
}
    private function generatePurchaseNumber()
    {
        return IdGenerator::generate([
            'table' => 'purchases',
            'field' => 'purchase_no',
            'length' => 10,
            'prefix' => 'PUR-' . date('Ym') . '-'
        ]);
    }

    public function update(StorePurchaseRequest $request, $uuid)
    {
        $purchase = Purchase::with(['details'])
            ->where('uuid', $uuid)
            ->where('account_id', auth()->user()->account_id)
            ->firstOrFail();

        if ($purchase->status == PurchaseStatus::APPROVED->value) {
            return redirect()->route('purchases.index')->with('error', 'Cannot update an approved purchase.');
        }

        DB::beginTransaction();
        try {
            // Delete old purchase details (no stock to revert since not approved yet)
            $purchase->details()->delete();
            $totalAmount = 0;

            if ($request->has('products') && is_array($request->products)) {
                foreach ($request->products as $productData) {
                    if (isset($productData['id'], $productData['quantity'], $productData['unitcost'])) {
                        $productTotal = $productData['quantity'] * $productData['unitcost'];
                        $totalAmount += $productTotal;

                        PurchaseDetails::create([
                            'purchase_id' => $purchase->id,
                            'product_id' => $productData['id'],
                            'quantity' => $productData['quantity'],
                            'unitcost' => $productData['unitcost'],
                            'total' => $productTotal,
                            'account_id' => auth()->user()->account_id,
                        ]);
                    }
                }
            }

            $taxAmount = $totalAmount * ($request->tax_rate / 100);
            $totalAmountWithTaxes = $totalAmount + $taxAmount;

            $updateData = [
                'supplier_id' => $request->supplier_id,
                'date' => $request->date,
                'total_amount' => $totalAmountWithTaxes,
                'updated_by' => auth()->id(),
            ];

            if (Schema::hasColumn('purchases', 'taxes')) {
                $updateData['taxes'] = $taxAmount;
            }

            $purchase->update($updateData);

            DB::commit();

            return redirect()->route('purchases.index')->with('success', 'Purchase updated successfully.');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Purchase update failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return back()->withErrors(['error' => 'Error updating purchase: ' . $e->getMessage()]);
        }
    }

public function approve($uuid)
{
    $purchase = Purchase::with(['details' => function($query) {
            $query->with(['product']);
        }])
        ->where('uuid', $uuid)
        ->where('account_id', auth()->user()->account_id)
        ->firstOrFail();

    // Check if already approved using enum
    if ($purchase->status == PurchaseStatus::APPROVED) {
        return redirect()->route('purchases.index')->with('error', 'Purchase already approved.');
    }

    DB::beginTransaction();
    try {
        $stockService = app(StockService::class);

        // Update stock for all products in this purchase (ONLY ON APPROVAL)
        foreach ($purchase->details as $detail) {
            $product = Product::find($detail->product_id);
            if ($product) {
                $previousStock = $product->quantity;
                $productLocation = $stockService->increase($product, $detail->quantity, auth()->user()->account_id, $detail->location_id);
                $newQuantity = $product->fresh()->quantity;

                $product->update([
                    'buying_price' => $detail->unitcost,
                ]);

                // Update the detail with stock information
                $detail->update([
                    'location_id' => $productLocation->location_id,
                    'previous_stock' => $previousStock,
                    'current_stock' => $newQuantity,
                ]);
            }
        }

        // Update the status to approved using enum
        $purchase->update([
            'status' => PurchaseStatus::APPROVED,
            //'approved_at' => now(),
            //'approved_by' => auth()->id(),
        ]);

        DB::commit();

        return redirect()->route('purchases.index')->with('success', 'Purchase approved successfully! Stock has been updated.');

    } catch (Exception $e) {
        DB::rollBack();
        Log::error('Purchase approval failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
        return redirect()->back()->with('error', 'Failed to approve purchase: ' . $e->getMessage());
    }
}

    public function destroy($uuid)
    {
        $purchase = Purchase::with(['details.product'])
            ->where('uuid', $uuid)
            ->where('account_id', auth()->user()->account_id)
            ->firstOrFail();

        DB::beginTransaction();
        try {
            $isApproved = $purchase->status instanceof PurchaseStatus
                ? $purchase->status === PurchaseStatus::APPROVED
                : (int) $purchase->status === PurchaseStatus::APPROVED->value;

            // If approved, remove the stock that this purchase added before deleting it.
            if ($isApproved) {
                foreach ($purchase->details as $detail) {
                    $this->reverseApprovedPurchaseDetail($detail, auth()->user()->account_id);
                }
            }

            $purchase->details()->delete();
            $purchase->delete();
            DB::commit();

            return redirect()->route('purchases.index')
                ->with('success', 'Purchase deleted successfully!' . 
                    ($isApproved ? ' Stock has been adjusted.' : ''));

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Purchase deletion failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->back()->with('error', 'Failed to delete purchase: ' . $e->getMessage());
        }
    }

    public function purchaseReport()
    {
        return view('purchases.report');
    }

    private function reverseApprovedPurchaseDetail(PurchaseDetails $detail, int $accountId): void
    {
        $product = Product::find($detail->product_id);
        if (!$product) {
            return;
        }

        app(StockService::class)->decrease(
            $product,
            $detail->quantity,
            $accountId,
            $detail->location_id
        );

        app(StockService::class)->syncProductTotal($product->fresh(), $accountId);
    }

    public function getPurchaseReport(Request $request)
    {
        $query = Purchase::with([
            'supplier',
            'details' => function($q) {
                $q->with(['product' => function($pq) {
                    $pq->with(['category', 'unit', 'productLocations.location']);
                }]);
            }
        ])
        ->where('user_id', auth()->id())
        ->where('account_id', auth()->user()->account_id);

        if ($request->filled('from_date')) {
            $query->whereDate('date', '>=', Carbon::parse($request->from_date));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('date', '<=', Carbon::parse($request->to_date));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        $purchases = $query->orderBy('date', 'desc')->get();

        if ($request->ajax()) {
            return response()->json($purchases);
        }

        return view('purchases.report', compact('purchases'));
    }

    public function exportPurchaseReport(Request $request)
    {
        $query = Purchase::with(['supplier', 'details.product'])
            ->where('user_id', auth()->id())
            ->where('account_id', auth()->user()->account_id);

        if ($request->filled('from_date')) {
            $query->whereDate('date', '>=', Carbon::parse($request->from_date));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('date', '<=', Carbon::parse($request->to_date));
        }

        $purchases = $query->orderBy('date', 'desc')->get();

        $exportData = [];
        foreach ($purchases as $purchase) {
            foreach ($purchase->details as $detail) {
                $exportData[] = (object)[
                    'purchase_no' => $purchase->purchase_no,
                    'supplier_name' => $purchase->supplier->name,
                    'date' => $purchase->date,
                    'total_amount' => $purchase->total_amount,
                    'status' => PurchaseStatus::tryFrom($purchase->status)?->label(),
                    'product_name' => $detail->product->name,
                    'product_code' => $detail->product->code,
                    'quantity' => $detail->quantity,
                    'unit_cost' => $detail->unitcost,
                    'created_by' => $purchase->user->name ?? 'Unknown',
                ];
            }
        }

        return $this->exportExcel($exportData);
    }

    private function exportExcel($data)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = ['Purchase No', 'Supplier', 'Date', 'Total Amount', 'Status', 'Product', 'Product Code', 'Quantity', 'Unit Cost', 'Created By'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }

        $row = 2;
        foreach ($data as $item) {
            $sheet->setCellValue("A{$row}", $item->purchase_no);
            $sheet->setCellValue("B{$row}", $item->supplier_name);
            $sheet->setCellValue("C{$row}", $item->date);
            $sheet->setCellValue("D{$row}", $item->total_amount);
            $sheet->setCellValue("E{$row}", $item->status);
            $sheet->setCellValue("F{$row}", $item->product_name);
            $sheet->setCellValue("G{$row}", $item->product_code);
            $sheet->setCellValue("H{$row}", $item->quantity);
            $sheet->setCellValue("I{$row}", $item->unit_cost);
            $sheet->setCellValue("J{$row}", $item->created_by);
            $row++;
        }

        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xls($spreadsheet);
        $filename = "purchases_report_" . now()->format('Y-m-d_His') . ".xls";

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename);
    }

    public function getPurchasesBySupplier()
    {
        $data = Purchase::select('supplier_id', DB::raw('SUM(total_amount) as total_amount'))
            ->where('user_id', auth()->id())
            ->where('account_id', auth()->user()->account_id)
            ->where('status', PurchaseStatus::APPROVED->value)
            ->with(['supplier' => function($query) {
                $query->select('id', 'name');
            }])
            ->groupBy('supplier_id')
            ->get();

        $chartData = $data->map(function ($purchase) {
            return [
                'label' => $purchase->supplier?->name ?? 'Unknown',
                'value' => (float)$purchase->total_amount,
            ];
        });

        return response()->json($chartData);
    }

    public function getPurchaseStatistics()
    {
        $accountId = auth()->user()->account_id;

        $statistics = [
            'total_purchases' => Purchase::where('account_id', $accountId)->count(),
            'pending_purchases' => Purchase::where('account_id', $accountId)
                ->where('status', PurchaseStatus::PENDING->value)
                ->count(),
            'approved_purchases' => Purchase::where('account_id', $accountId)
                ->where('status', PurchaseStatus::APPROVED->value)
                ->count(),
            'total_amount' => Purchase::where('account_id', $accountId)
                ->where('status', PurchaseStatus::APPROVED->value)
                ->sum('total_amount'),
            'monthly_total' => Purchase::where('account_id', $accountId)
                ->where('status', PurchaseStatus::APPROVED->value)
                ->whereYear('date', Carbon::now()->year)
                ->whereMonth('date', Carbon::now()->month)
                ->sum('total_amount'),
        ];

        return response()->json($statistics);
    }
}
