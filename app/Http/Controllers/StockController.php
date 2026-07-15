<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Location;
use App\Models\ProductLocation;
use App\Models\ProductTransferLog;
use App\Models\DamagedProduct;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class StockController extends Controller
{
    /**
     * Rollback a transfer (delete stock-transfers row):
     * - add qty back to from_location
     * - subtract qty from to_location
     */
    public function destroy($id)
    {
        $accountId = auth()->user()->account_id;

        $transfer = ProductTransferLog::where('account_id', $accountId)
            ->where('id', $id)
            ->firstOrFail();

        DB::transaction(function () use ($transfer, $accountId) {
            $product = Product::where('account_id', $accountId)->findOrFail($transfer->product_id);

            // rollback
            $fromLocation = ProductLocation::firstOrCreate([
                'product_id' => $product->id,
                'location_id' => $transfer->from_location_id,
                'account_id' => $accountId,
            ], ['quantity' => 0]);

            $toLocation = ProductLocation::firstOrCreate([
                'product_id' => $product->id,
                'location_id' => $transfer->to_location_id,
                'account_id' => $accountId,
            ], ['quantity' => 0]);

            $fromLocation->increment('quantity', $transfer->quantity);
            $toLocation->decrement('quantity', $transfer->quantity);

            $fromLocation->save();
            $toLocation->save();

            $transfer->delete();

            app(StockService::class)->syncProductTotal($product, $accountId);
        });

        return redirect()->back()->with('success', 'Stock transfer deleted and stock rolled back successfully.');
    }

public function transfer()
    {
        $accountId = auth()->user()->account_id;
        $products = Product::where('account_id', $accountId)
            ->with(['productLocations' => function($q) use ($accountId) {
                $q->where('account_id', $accountId);
            }, 'productLocations.location'])
            ->get();

        $locations = Location::where('account_id', $accountId)->get();
        $stockTransfers = ProductTransferLog::where('account_id', $accountId)
            ->with('product', 'fromLocation', 'toLocation')
            ->orderByDesc('id')
            ->get();

        Log::info('Fetched Products: ', $products->toArray());
        Log::info('Fetched Stock Transfers: ', $stockTransfers->toArray());

        return view('stock.transfer', compact('products', 'locations', 'stockTransfers'));
    }

    public function transferStock(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'from_location_id' => 'required|exists:locations,id',
            'to_location_id' => 'required|exists:locations,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $accountId = auth()->user()->account_id;
        $data['account_id'] = $accountId;

        $fromProductLocation = ProductLocation::where('product_id', $data['product_id'])
            ->where('location_id', $data['from_location_id'])
            ->where('account_id', $accountId)
            ->firstOrFail();

        if ($fromProductLocation->quantity < $data['quantity']) {
            return redirect()->back()->withErrors(['quantity' => 'Insufficient quantity in the from location.']);
        }

        DB::transaction(function () use ($data, $accountId, $fromProductLocation) {
            $fromProductLocation->quantity -= $data['quantity'];
            $fromProductLocation->save();

            $toProductLocation = ProductLocation::firstOrNew([
                'product_id' => $data['product_id'],
                'location_id' => $data['to_location_id'],
                'account_id' => $accountId,
            ]);
            $toProductLocation->quantity += $data['quantity'];
            $toProductLocation->save();

            ProductTransferLog::create($data);

            $product = Product::find($data['product_id']);


            if ($product) {
                app(StockService::class)->syncProductTotal($product, $accountId);
            }


        });

        return redirect()->back()->with('success', 'Stock transfer recorded successfully.');
    }

    public function showDamagedForm()
    {
        $accountId = auth()->user()->account_id;
        $products = Product::where('account_id', $accountId)
            ->with(['productLocations' => function($q) use ($accountId) {
                $q->where('account_id', $accountId);
            }, 'productLocations.location'])
            ->get();

        $locations = Location::where('account_id', $accountId)->get();

        foreach ($products as $product) {
            $totalDamagedQuantity = DamagedProduct::where('product_id', $product->id)
                ->where('account_id', $accountId)
                ->sum('quantity');

            foreach ($product->productLocations as $pl) {
                $pl->available_quantity = $pl->quantity;
            }

            $product->total_available = $product->productLocations->sum('quantity');
            $product->total_damaged = $totalDamagedQuantity;
            $product->remaining_quantity = $product->total_available - $totalDamagedQuantity;
        }

        $damagedProducts = DamagedProduct::where('account_id', $accountId)
            ->with('product', 'location')
            ->get();

        return view('stock.damaged', compact('products', 'damagedProducts', 'locations'));
    }

    /**
     * Rollback and delete a damaged record.
     * When deleting a damage entry we add quantity back to its selected location.
     */
    public function destroyDamaged($id)
    {
        $accountId = auth()->user()->account_id;

        $damaged = DamagedProduct::where('account_id', $accountId)
            ->where('id', $id)
            ->firstOrFail();

        DB::transaction(function () use ($damaged, $accountId) {
            $product = Product::where('account_id', $accountId)->findOrFail($damaged->product_id);

            $productLocation = ProductLocation::firstOrCreate([
                'product_id' => $product->id,
                'location_id' => $damaged->location_id,
                'account_id' => $accountId,
            ], ['quantity' => 0]);

            $productLocation->increment('quantity', $damaged->quantity);
            $productLocation->save();

            $damaged->delete();

            app(StockService::class)->syncProductTotal($product, $accountId);
        });

        return redirect()->back()->with('success', 'Damaged record deleted and stock rolled back successfully.');
    }

    public function recordDamaged(Request $request)
    {
        $data = $request->validate([

            'product_id' => 'required|exists:products,id',
            'location_id' => 'required|exists:locations,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string',
        ]);

        $accountId = auth()->user()->account_id;
        $data['account_id'] = $accountId;

        $productLocation = ProductLocation::where('product_id', $data['product_id'])
            ->where('location_id', $data['location_id'])
            ->where('account_id', $accountId)
            ->firstOrFail();

        if ($productLocation->quantity < $data['quantity']) {
            return redirect()->back()->withErrors(['quantity' => 'Not enough quantity in the selected location to record this damage.']);
        }

        DB::transaction(function () use ($data, $accountId) {
            $product = Product::where('account_id', $accountId)->findOrFail($data['product_id']);

            // decrease stock only from the selected location (location_id in this request)
            app(StockService::class)->decrease($product, $data['quantity'], $accountId, $data['location_id']);
            DamagedProduct::create($data);
        });


        return redirect()->back()->with('success', 'Damaged product recorded successfully.');
    }
}
