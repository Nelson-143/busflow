<?php

namespace app\Http\Controllers\Product;

use app\Http\Controllers\Controller;
use app\Models\Product;
use app\Models\Category;
use app\Models\Unit;
use app\Models\Supplier;
use app\Models\Location;
use app\Models\ProductLocation;
use App\Services\StockService;
use Exception;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductImportController extends Controller
{
    public function create()
    {
        return view('products.import');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120'
        ]);

        try {
            $file = $request->file('file');
            $spreadsheet = IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            if (empty($rows) || count($rows) < 2) {
                return redirect()->back()->with('error', 'The file appears to be empty. Please check your file and try again.');
            }

            // Get headers (first row)
            $headers = array_shift($rows);

            // Get sample data (first 10 rows)
            $sampleData = array_slice($rows, 0, 10);

            // Store file path in session for later import
            $filePath = $file->store('temp_imports');
            session(['import_file_path' => $filePath]);
            session(['import_headers' => $headers]);

            // Get available columns for mapping
            $availableColumns = [
                'name' => 'Product Name *',
                'category_id' => 'Category',
                'supplier_id' => 'Supplier',
                'unit_id' => 'Unit',
                'code' => 'Product Code',
                'quantity' => 'Quantity',
                'buying_price' => 'Buying Price *',
                'selling_price' => 'Selling Price *',
                'quantity_alert' => 'Stock Alert',
                'tax' => 'Tax (%)',
                'tax_type' => 'Tax Type (1=Inclusive, 2=Exclusive, 3=Fixed)',
                'notes' => 'Notes',
                'expire_date' => 'Expiry Date',
                'location_id' => 'Location',
                'location_quantity' => 'Location Quantity'
            ];

            // Auto-detect column mappings
            $autoMappings = [];
            foreach ($availableColumns as $dbField => $label) {
                $cleanLabel = str_replace(' *', '', str_replace(' (1=Inclusive, 2=Exclusive, 3=Fixed)', '', $label));
                foreach ($headers as $index => $header) {
                    if (stripos($header, $cleanLabel) !== false ||
                        stripos($header, str_replace('_', ' ', $dbField)) !== false) {
                        $autoMappings[$dbField] = $header;
                        break;
                    }
                }
            }

            return view('products.import-preview', compact('headers', 'sampleData', 'availableColumns', 'autoMappings'));

        } catch (\Exception $e) {
            Log::error('File preview failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to read file: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'mappings' => 'required|array',
            'mappings.name' => 'required|string',
            'mappings.buying_price' => 'required|string',
            'mappings.selling_price' => 'required|string',
        ]);

        $filePath = session('import_file_path');
        if (!$filePath || !file_exists(storage_path('app/' . $filePath))) {
            return redirect()->route('products.import')->with('error', 'Import file not found. Please upload again.');
        }

        $spreadsheet = IOFactory::load(storage_path('app/' . $filePath));
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        // Remove headers
        array_shift($rows);

        $mappings = $request->mappings;
        $accountId = auth()->user()->account_id;
        $userId = auth()->id();

        $imported = 0;
        $skipped = 0;
        $errors = [];

        DB::beginTransaction();

        try {
            foreach ($rows as $rowIndex => $row) {
                try {
                    // Skip empty rows
                    if (empty(array_filter($row))) {
                        continue;
                    }

                    // Extract data based on mappings
                    $productData = [];
                    $locationId = null;
                    $locationQuantity = 0;

                    foreach ($mappings as $dbField => $csvColumn) {
                        if ($csvColumn && $csvColumn !== '') {
                            $columnIndex = array_search($csvColumn, session('import_headers', []));
                            if ($columnIndex !== false && isset($row[$columnIndex])) {
                                $value = trim($row[$columnIndex]);

                                if (empty($value) && $value !== '0') {
                                    continue;
                                }

                                switch ($dbField) {
                                    case 'location_id':
                                        $locationId = $this->resolveLocation($value, $accountId);
                                        break;
                                    case 'location_quantity':
                                        $locationQuantity = (int) $value;
                                        break;
                                    case 'category_id':
                                        $productData[$dbField] = $this->resolveCategory($value, $accountId, $userId);
                                        break;
                                    case 'supplier_id':
                                        $supplierId = $this->resolveSupplier($value, $accountId, $userId);
                                        if ($supplierId) {
                                            $productData[$dbField] = $supplierId;
                                        }
                                        break;
                                    case 'unit_id':
                                        $productData[$dbField] = $this->resolveUnit($value, $accountId, $userId);
                                        break;
                                    case 'expire_date':
                                        $productData[$dbField] = $this->parseDate($value);
                                        break;
                                    case 'tax_type':
                                        // Convert tax type to integer
                                        $productData[$dbField] = $this->resolveTaxType($value);
                                        break;
                                    case 'buying_price':
                                    case 'selling_price':
                                        $productData[$dbField] = (float) $value;
                                        break;
                                    case 'quantity':
                                    case 'quantity_alert':
                                        $productData[$dbField] = (int) $value;
                                        break;
                                    default:
                                        $productData[$dbField] = $value;
                                }
                            }
                        }
                    }

                    // Set default values for required fields if not provided
                    if (empty($productData['category_id'])) {
                        $defaultCategory = Category::firstOrCreate(
                            ['name' => 'Uncategorized', 'account_id' => $accountId],
                            [
                                'uuid' => Str::uuid(),
                                'user_id' => $userId,
                                'slug' => 'uncategorized'
                            ]
                        );
                        $productData['category_id'] = $defaultCategory->id;
                    }

                    if (empty($productData['unit_id'])) {
                        $defaultUnit = Unit::firstOrCreate(
                            ['name' => 'Piece', 'account_id' => $accountId],
                            [
                                'slug' => 'piece',
                                'user_id' => $userId
                            ]
                        );
                        $productData['unit_id'] = $defaultUnit->id;
                    }

                    // Validate required fields
                    if (empty($productData['name'])) {
                        $skipped++;
                        $errors[] = "Row " . ($rowIndex + 2) . ": Product name is required";
                        continue;
                    }

                    if (!isset($productData['buying_price']) || $productData['buying_price'] === '') {
                        $skipped++;
                        $errors[] = "Row " . ($rowIndex + 2) . ": Buying price is required";
                        continue;
                    }

                    if (!isset($productData['selling_price']) || $productData['selling_price'] === '') {
                        $skipped++;
                        $errors[] = "Row " . ($rowIndex + 2) . ": Selling price is required";
                        continue;
                    }

                    // Set defaults
                    $productData['uuid'] = Str::uuid();
                    $productData['user_id'] = $userId;
                    $productData['account_id'] = $accountId;
                    $productData['slug'] = Str::slug($productData['name']);
                    $productData['quantity'] = $productData['quantity'] ?? 0;
                    $productData['quantity_alert'] = $productData['quantity_alert'] ?? 10;
                    $productData['tax'] = $productData['tax'] ?? 0;
                    $productData['tax_type'] = $productData['tax_type'] ?? 1; // Default to 1 (Inclusive)
                    $productData['notes'] = $productData['notes'] ?? null;
                    $productData['expire_date'] = $productData['expire_date'] ?? null;

                    // Auto-generate code if not provided
                    if (empty($productData['code'])) {
                        $productData['code'] = $this->generateProductCode();
                    }

                    // Check if product already exists by code or name
                    $existingProduct = Product::where('account_id', $accountId)
                        ->where(function($query) use ($productData) {
                            $query->where('code', $productData['code'])
                                  ->orWhere('name', $productData['name']);
                        })
                        ->first();

                    if ($existingProduct) {
                        if ($request->update_existing == 'update') {
                            // Update existing product
                            $existingProduct->update($productData);
                            $product = $existingProduct;
                        } else {
                            $skipped++;
                            $errors[] = "Row " . ($rowIndex + 2) . ": Product '{$productData['name']}' already exists (Skipped)";
                            continue;
                        }
                    } else {
                        // Create new product
                        $product = Product::create($productData);
                    }

                    // Handle location stock
                    if ($locationId && $locationQuantity > 0) {
                        $existingLocation = ProductLocation::where('product_id', $product->id)
                            ->where('location_id', $locationId)
                            ->where('account_id', $accountId)
                            ->first();

                        if ($existingLocation) {
                            $existingLocation->update(['quantity' => $locationQuantity]);
                        } else {
                            ProductLocation::create([
                                'product_id' => $product->id,
                                'location_id' => $locationId,
                                'quantity' => $locationQuantity,
                                'account_id' => $accountId
                            ]);
                        }

                        app(StockService::class)->syncProductTotal($product, $accountId);
                    }

                    $imported++;

                } catch (Exception $e) {
                    $skipped++;
                    $errors[] = "Row " . ($rowIndex + 2) . ": " . $e->getMessage();
                    Log::error("Import error at row " . ($rowIndex + 2) . ": " . $e->getMessage());
                }
            }

            DB::commit();

            // Clean up temp file
            if (file_exists(storage_path('app/' . $filePath))) {
                unlink(storage_path('app/' . $filePath));
            }
            session()->forget(['import_file_path', 'import_headers']);

            $message = "Import completed! Imported: {$imported}, Skipped: {$skipped}";
            if (!empty($errors)) {
                $message .= " Errors: " . implode("; ", array_slice($errors, 0, 5));
                if (count($errors) > 5) {
                    $message .= " and " . (count($errors) - 5) . " more errors.";
                }
                return redirect()->route('products.index')->with('warning', $message);
            }

            return redirect()->route('products.index')->with('success', $message);

        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Import failed: " . $e->getMessage());
            return redirect()->route('products.import')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    private function resolveCategory($value, $accountId, $userId)
    {
        if (empty($value)) {
            $defaultCategory = Category::firstOrCreate(
                ['name' => 'Uncategorized', 'account_id' => $accountId],
                [
                    'uuid' => Str::uuid(),
                    'user_id' => $userId,
                    'slug' => 'uncategorized'
                ]
            );
            return $defaultCategory->id;
        }

        if (is_numeric($value)) {
            $category = Category::where('id', $value)
                ->where('account_id', $accountId)
                ->first();
            if ($category) return $category->id;
        }

        if (!empty($value)) {
            $category = Category::firstOrCreate(
                [
                    'name' => $value,
                    'account_id' => $accountId
                ],
                [
                    'uuid' => Str::uuid(),
                    'user_id' => $userId,
                    'slug' => Str::slug($value)
                ]
            );
            return $category->id;
        }

        $defaultCategory = Category::firstOrCreate(
            ['name' => 'Uncategorized', 'account_id' => $accountId],
            [
                'uuid' => Str::uuid(),
                'user_id' => $userId,
                'slug' => 'uncategorized'
            ]
        );
        return $defaultCategory->id;
    }

    private function resolveSupplier($value, $accountId, $userId)
    {
        if (empty($value)) {
            return null;
        }

        if (is_numeric($value)) {
            $supplier = Supplier::where('id', $value)
                ->where('account_id', $accountId)
                ->first();
            if ($supplier) return $supplier->id;
        }

        if (!empty($value)) {
            $supplier = Supplier::firstOrCreate(
                [
                    'name' => $value,
                    'account_id' => $accountId
                ],
                [
                    'uuid' => Str::uuid(),
                    'user_id' => $userId,
                    'email' => '', // Provide empty string as default
                    'phone' => '',
                    'address' => ''
                ]
            );
            return $supplier->id;
        }

        return null;
    }

    private function resolveUnit($value, $accountId, $userId)
    {
        if (empty($value)) {
            $defaultUnit = Unit::firstOrCreate(
                ['name' => 'Piece', 'account_id' => $accountId],
                [
                    'slug' => 'piece',
                    'user_id' => $userId
                ]
            );
            return $defaultUnit->id;
        }

        if (is_numeric($value)) {
            $unit = Unit::where('id', $value)
                ->where('account_id', $accountId)
                ->first();
            if ($unit) return $unit->id;
        }

        if (!empty($value)) {
            $unit = Unit::firstOrCreate(
                [
                    'name' => $value,
                    'account_id' => $accountId
                ],
                [
                    'slug' => Str::slug($value),
                    'user_id' => $userId
                ]
            );
            return $unit->id;
        }

        $defaultUnit = Unit::firstOrCreate(
            ['name' => 'Piece', 'account_id' => $accountId],
            [
                'slug' => 'piece',
                'user_id' => $userId
            ]
        );
        return $defaultUnit->id;
    }

    private function resolveLocation($value, $accountId)
    {
        if (empty($value)) {
            return null;
        }

        if (is_numeric($value)) {
            $location = Location::where('id', $value)
                ->where('account_id', $accountId)
                ->first();
            if ($location) return $location->id;
        }

        if (!empty($value)) {
            $location = Location::firstOrCreate(
                [
                    'name' => $value,
                    'account_id' => $accountId
                ]
            );
            return $location->id;
        }

        return null;
    }

    private function resolveTaxType($value)
    {
        // Convert string tax type to integer
        $value = strtolower(trim($value));

        if (is_numeric($value)) {
            $intValue = (int) $value;
            if ($intValue >= 1 && $intValue <= 3) {
                return $intValue;
            }
        }

        // Map string values to integers
        $mapping = [
            'inclusive' => 1,
            'exclusive' => 2,
            'fixed' => 3
        ];

        if (isset($mapping[$value])) {
            return $mapping[$value];
        }

        // Default to inclusive (1)
        return 1;
    }

    private function parseDate($value)
    {
        if (empty($value)) return null;

        // Check if it's Excel serial number
        if (is_numeric($value)) {
            try {
                return Date::excelToDateTimeObject($value)->format('Y-m-d');
            } catch (Exception $e) {
                return null;
            }
        }

        // Try to parse as date string
        try {
            return date('Y-m-d', strtotime($value));
        } catch (Exception $e) {
            return null;
        }
    }

    private function generateProductCode()
    {
        $prefix = 'PRD-';
        $lastProduct = Product::orderBy('id', 'desc')->first();
        $lastId = $lastProduct ? $lastProduct->id + 1 : 1;
        return $prefix . str_pad($lastId, 6, '0', STR_PAD_LEFT);
    }
}
