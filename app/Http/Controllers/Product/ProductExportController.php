<?php

namespace app\Http\Controllers\Product;

use app\Http\Controllers\Controller;
use app\Models\Product;
use app\Models\Category;
use app\Models\Supplier;
use app\Models\Unit;
use Exception;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ProductExportController extends Controller
{
    public function index()
    {
        return view('products.export');
    }

    public function export(Request $request)
    {
        $request->validate([
            'format' => 'required|in:xlsx,xls,csv',
            'columns' => 'array',
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        $accountId = auth()->user()->account_id;

        // Build query with filters
        $query = Product::where('account_id', $accountId)
            ->with(['category', 'supplier', 'unit']);

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->supplier_id) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $products = $query->get();

        // Define available columns
        $availableColumns = [
            'name' => 'Product Name',
            'code' => 'Product Code',
            'category' => 'Category',
            'supplier' => 'Supplier',
            'unit' => 'Unit',
            'quantity' => 'Current Stock',
            'buying_price' => 'Buying Price',
            'selling_price' => 'Selling Price',
            'quantity_alert' => 'Stock Alert',
            'tax' => 'Tax (%)',
            'tax_type' => 'Tax Type',
            'notes' => 'Notes',
            'created_at' => 'Date Created',
            'expire_date' => 'Expiry Date',
        ];

        // Get selected columns or all
        $selectedColumns = $request->columns ?: array_keys($availableColumns);

        // Create spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set title
        $sheet->setTitle('Products Export');

        // Add headers
        $colIndex = 'A';
        foreach ($selectedColumns as $column) {
            if (isset($availableColumns[$column])) {
                $sheet->setCellValue($colIndex . '1', $availableColumns[$column]);
                $sheet->getStyle($colIndex . '1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '4B5563']
                    ],
                    'font' => ['color' => ['rgb' => 'FFFFFF']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                ]);
                $colIndex++;
            }
        }

        // Add data rows
        $rowIndex = 2;
        foreach ($products as $product) {
            $colIndex = 'A';
            foreach ($selectedColumns as $column) {
                $value = '';
                switch ($column) {
                    case 'name':
                        $value = $product->name;
                        break;
                    case 'code':
                        $value = $product->code;
                        break;
                    case 'category':
                        $value = $product->category ? $product->category->name : '';
                        break;
                    case 'supplier':
                        $value = $product->supplier ? $product->supplier->name : '';
                        break;
                    case 'unit':
                        $value = $product->unit ? $product->unit->name : '';
                        break;
                    case 'quantity':
                        $value = $product->quantity;
                        break;
                    case 'buying_price':
                        $value = $product->buying_price;
                        break;
                    case 'selling_price':
                        $value = $product->selling_price;
                        break;
                    case 'quantity_alert':
                        $value = $product->quantity_alert;
                        break;
                    case 'tax':
                        $value = $product->tax;
                        break;
                    case 'tax_type':
                        $value = $product->tax_type;
                        break;
                    case 'notes':
                        $value = $product->notes;
                        break;
                    case 'created_at':
                        $value = $product->created_at ? $product->created_at->format('Y-m-d H:i:s') : '';
                        break;
                    case 'expire_date':
                        $value = $product->expire_date ? $product->expire_date->format('Y-m-d') : '';
                        break;
                }
                $sheet->setCellValue($colIndex . $rowIndex, $value);
                $colIndex++;
            }
            $rowIndex++;
        }

        // Auto-size columns
        foreach (range('A', $colIndex) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Create writer based on format
        $filename = 'products_export_' . date('Y-m-d_His');

        try {
            ob_end_clean();

            if ($request->format === 'xlsx') {
                $writer = new Xlsx($spreadsheet);
                $filename .= '.xlsx';
                header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            } elseif ($request->format === 'xls') {
                $writer = new Xls($spreadsheet);
                $filename .= '.xls';
                header('Content-Type: application/vnd.ms-excel');
            } else {
                // CSV
                $writer = new Xlsx($spreadsheet);
                $filename .= '.csv';
                header('Content-Type: text/csv');
            }

            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            $writer->save('php://output');
            exit();

        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Product Import Template');

        // Add headers with examples
        $headers = [
            'A1' => 'Product Name *',
            'B1' => 'Category',
            'C1' => 'Supplier',
            'D1' => 'Unit',
            'E1' => 'Product Code',
            'F1' => 'Quantity',
            'G1' => 'Buying Price *',
            'H1' => 'Selling Price *',
            'I1' => 'Stock Alert',
            'J1' => 'Tax (%)',
            'K1' => 'Tax Type',
            'L1' => 'Location',
            'M1' => 'Location Quantity',
            'N1' => 'Notes',
            'O1' => 'Expiry Date',
        ];

        foreach ($headers as $cell => $header) {
            $sheet->setCellValue($cell, $header);
        }

        // Style headers
        $sheet->getStyle('A1:O1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 11],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4B5563']
            ],
            'font' => ['color' => ['rgb' => 'FFFFFF']]
        ]);

        // Add example row
        $examples = [
            'A2' => 'Example Product',
            'B2' => 'Electronics',
            'C2' => 'Tech Supplier',
            'D2' => 'Piece',
            'E2' => 'PRD-001',
            'F2' => '100',
            'G2' => '50.00',
            'H2' => '75.00',
            'I2' => '10',
            'J2' => '18',
            'K2' => 'inclusive',
            'L2' => 'Main Warehouse',
            'M2' => '100',
            'N2' => 'Sample product notes',
            'O2' => '2025-12-31',
        ];

        foreach ($examples as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        // Style example row
        $sheet->getStyle('A2:O2')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('F3F4F6');

        // Auto-size columns
        foreach (range('A', 'O') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'product_import_template.xlsx';

        try {
            ob_end_clean();
            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            $writer->save('php://output');
            exit();
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to generate template: ' . $e->getMessage());
        }
    }
}
