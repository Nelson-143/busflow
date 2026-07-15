<?php

namespace App\Livewire;

use App\Models\Location;
use App\Models\Product;
use App\Models\ProductLocation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class LocationSetup extends Component
{
    public array $locations = [];
    public $products;
    public array $productQuantities = [];
    public bool $isSetupComplete = false;
    public ?int $editingProductId = null;
    public array $removedLocationIds = [];

    public function mount()
    {
        $this->loadData();
    }

    protected function loadData(): void
    {
        $accountId = auth()->user()->account_id;

        $this->locations = Location::where('account_id', $accountId)
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get()
            ->map(fn ($location) => $this->formatLocation($location))
            ->toArray();

        if (empty($this->locations)) {
            $this->addLocation();
        }

        $this->products = Product::where('account_id', $accountId)
            ->with('productLocations')
            ->orderBy('name')
            ->get();

        $this->productQuantities = [];

        foreach ($this->products as $product) {
            $this->productQuantities[$product->id] = [];

            $savedQuantities = $product->productLocations
                ->pluck('quantity', 'location_id')
                ->toArray();

            $hasSavedLocations = count($savedQuantities) > 0;
            $defaultKey = $this->defaultLocationKey();

            foreach ($this->locations as $location) {
                $locationId = $location['id'];
                $locationKey = $location['key'];

                $this->productQuantities[$product->id][$locationKey] = $savedQuantities[$locationId]
                    ?? (!$hasSavedLocations && $locationKey === $defaultKey ? (float) $product->quantity : 0);
            }
        }

        $this->isSetupComplete = (bool) (auth()->user()->account->is_location_setup ?? false);
    }

    protected function formatLocation(Location $location): array
    {
        return [
            'id' => $location->id,
            'key' => (string) $location->id,
            'name' => $location->name,
            'is_default' => (bool) $location->is_default,
        ];
    }

    protected function defaultLocationKey(): ?string
    {
        $default = collect($this->locations)->firstWhere('is_default', true);

        return $default['key'] ?? ($this->locations[0]['key'] ?? null);
    }

    public function addLocation(): void
    {
        $key = 'new_' . str_replace('.', '', uniqid('', true));

        $this->locations[] = [
            'id' => null,
            'key' => $key,
            'name' => '',
            'is_default' => count($this->locations) === 0,
        ];

        if ($this->products) {
            foreach ($this->products as $product) {
                $this->productQuantities[$product->id][$key] = 0;
            }
        }
    }

    public function removeLocation(int $index): void
    {
        if (count($this->locations) <= 1 || !isset($this->locations[$index])) {
            return;
        }

        $removed = $this->locations[$index];

        if (!empty($removed['id'])) {
            $this->removedLocationIds[] = (int) $removed['id'];
        }

        unset($this->locations[$index]);
        $this->locations = array_values($this->locations);

        foreach ($this->productQuantities as $productId => $quantities) {
            unset($this->productQuantities[$productId][$removed['key']]);
        }

        if (!collect($this->locations)->contains('is_default', true)) {
            $this->locations[0]['is_default'] = true;
        }
    }

    public function setDefaultLocation(string $locationKey): void
    {
        foreach ($this->locations as $index => $location) {
            $this->locations[$index]['is_default'] = $location['key'] === $locationKey;
        }
    }

    public function editProduct(int $productId): void
    {
        $this->editingProductId = $productId;
    }

    public function cancelProductEdit(): void
    {
        $this->editingProductId = null;
        $this->loadData();
    }

    public function fillProductDefault(int $productId): void
    {
        $product = $this->products->firstWhere('id', $productId);
        $defaultKey = $this->defaultLocationKey();

        if (!$product || !$defaultKey) {
            return;
        }

        foreach ($this->locations as $location) {
            $this->productQuantities[$productId][$location['key']] = $location['key'] === $defaultKey
                ? (float) $product->quantity
                : 0;
        }
    }

    public function saveLocations(): void
    {
        $this->validate([
            'locations' => 'required|array|min:1',
            'locations.*.name' => 'required|string|max:255',
        ]);

        $accountId = auth()->user()->account_id;

        DB::transaction(function () use ($accountId) {
            if (!collect($this->locations)->contains('is_default', true)) {
                $this->locations[0]['is_default'] = true;
            }

            $defaultKey = $this->defaultLocationKey();
            $keyMap = [];

            foreach ($this->locations as $index => $location) {
                $locationModel = Location::updateOrCreate(
                    [
                        'id' => $location['id'],
                        'account_id' => $accountId,
                    ],
                    [
                        'name' => trim($location['name']),
                        'is_default' => $location['key'] === $defaultKey,
                    ]
                );

                $keyMap[$location['key']] = (string) $locationModel->id;
                $this->locations[$index] = $this->formatLocation($locationModel);
            }

            Location::where('account_id', $accountId)
                ->whereNotIn('id', collect($this->locations)->pluck('id')->filter()->all())
                ->update(['is_default' => false]);

            if (!empty($this->removedLocationIds)) {
                ProductLocation::where('account_id', $accountId)
                    ->whereIn('location_id', array_unique($this->removedLocationIds))
                    ->delete();

                Location::where('account_id', $accountId)
                    ->whereIn('id', array_unique($this->removedLocationIds))
                    ->delete();
            }

            foreach ($this->productQuantities as $productId => $quantities) {
                foreach ($quantities as $oldKey => $quantity) {
                    if (isset($keyMap[$oldKey])) {
                        $this->productQuantities[$productId][$keyMap[$oldKey]] = $quantity;
                        unset($this->productQuantities[$productId][$oldKey]);
                    }
                }
            }

            $this->seedMissingProductLocations($accountId);
            $this->syncProductTotals($accountId);
        });

        $this->removedLocationIds = [];
        auth()->user()->account->update(['is_location_setup' => true]);
        $this->isSetupComplete = true;
        $this->loadData();

        session()->flash('success', 'Locations saved. Product totals were refreshed from location stock.');
        Log::info('Locations saved', ['user_id' => auth()->id()]);
    }

    public function saveProductStock(int $productId): void
    {
        $this->validate([
            "productQuantities.$productId.*" => 'nullable|numeric|min:0',
        ]);

        $accountId = auth()->user()->account_id;
        $product = Product::where('account_id', $accountId)->findOrFail($productId);

        DB::transaction(function () use ($accountId, $product) {
            $total = 0;

            foreach ($this->locations as $location) {
                if (empty($location['id'])) {
                    continue;
                }

                $quantity = max(0, (float) ($this->productQuantities[$product->id][$location['key']] ?? 0));
                $total += $quantity;

                ProductLocation::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'location_id' => $location['id'],
                        'account_id' => $accountId,
                    ],
                    ['quantity' => $quantity]
                );
            }

            $product->update(['quantity' => $total]);
        });

        auth()->user()->account->update(['is_location_setup' => true]);
        $this->isSetupComplete = true;
        $this->editingProductId = null;
        $this->loadData();

        session()->flash('success', "{$product->name} stock saved. Product total now matches location total.");
        Log::info('Product location stock saved', ['user_id' => auth()->id(), 'product_id' => $product->id]);
    }

    protected function syncProductTotals(int $accountId): void
    {
        Product::where('account_id', $accountId)->each(function (Product $product) use ($accountId) {
            $total = ProductLocation::where('account_id', $accountId)
                ->where('product_id', $product->id)
                ->sum('quantity');

            $product->update(['quantity' => $total]);
        });
    }

    protected function seedMissingProductLocations(int $accountId): void
    {
        $default = collect($this->locations)->firstWhere('is_default', true) ?? ($this->locations[0] ?? null);

        if (!$default || empty($default['id'])) {
            return;
        }

        Product::where('account_id', $accountId)->each(function (Product $product) use ($accountId, $default) {
            $hasLocations = ProductLocation::where('account_id', $accountId)
                ->where('product_id', $product->id)
                ->exists();

            if ($hasLocations) {
                return;
            }

            ProductLocation::create([
                'product_id' => $product->id,
                'location_id' => $default['id'],
                'account_id' => $accountId,
                'quantity' => max(0, (float) ($this->productQuantities[$product->id][$default['key']] ?? $product->quantity)),
            ]);
        });
    }

    public function productLocationTotal(int $productId): float
    {
        return collect($this->productQuantities[$productId] ?? [])
            ->sum(fn ($quantity) => max(0, (float) $quantity));
    }

    public function render()
    {
        return view('livewire.location-setup', [
            'locations' => $this->locations,
            'products' => $this->products,
        ])->extends('layouts.tabler')->section('content');
    }
}
