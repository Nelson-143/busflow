<?php

namespace App\Services;

use App\Models\Location;
use App\Models\Product;
use App\Models\ProductLocation;
use RuntimeException;

class StockService
{
    public function defaultLocation(int $accountId): Location
    {
        $location = Location::where('account_id', $accountId)
            ->orderByDesc('is_default')
            ->orderBy('id')
            ->first();

        if ($location) {
            return $location;
        }

        return Location::create([
            'name' => 'Main Store',
            'account_id' => $accountId,
            'is_default' => true,
        ]);
    }

    public function preferredLocationForProduct(Product $product, int $accountId, ?int $locationId = null): Location
    {
        if ($locationId) {
            $location = Location::where('account_id', $accountId)->find($locationId);

            if ($location) {
                return $location;
            }
        }

        $productLocation = ProductLocation::where('account_id', $accountId)
            ->where('product_id', $product->id)
            ->orderByDesc('quantity')
            ->orderBy('id')
            ->first();

        if ($productLocation && $productLocation->location) {
            return $productLocation->location;
        }

        return $this->defaultLocation($accountId);
    }

    public function increase(Product $product, float $quantity, int $accountId, ?int $locationId = null): ProductLocation
    {
        $location = $this->preferredLocationForProduct($product, $accountId, $locationId);

        $productLocation = ProductLocation::firstOrCreate(
            [
                'product_id' => $product->id,
                'location_id' => $location->id,
                'account_id' => $accountId,
            ],
            ['quantity' => 0]
        );

        $productLocation->increment('quantity', $quantity);
        $this->syncProductTotal($product, $accountId);

        return $productLocation->fresh();
    }

    public function decrease(Product $product, float $quantity, int $accountId, ?int $locationId = null): ProductLocation
    {
        $location = $this->preferredLocationForProduct($product, $accountId, $locationId);

        $productLocation = ProductLocation::where('product_id', $product->id)
            ->where('location_id', $location->id)
            ->where('account_id', $accountId)
            ->first();

        if (!$productLocation || $productLocation->quantity < $quantity) {
            throw new RuntimeException("Insufficient stock for {$product->name} in {$location->name}.");
        }

        $productLocation->decrement('quantity', $quantity);
        $this->syncProductTotal($product, $accountId);

        return $productLocation->fresh();
    }

    public function syncProductTotal(Product $product, int $accountId): void
    {
        $total = ProductLocation::where('product_id', $product->id)
            ->where('account_id', $accountId)
            ->sum('quantity');

        $product->update(['quantity' => $total]);
    }
}
