<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Customer;
use App\Models\ProductLocation;
use App\Models\ShelfProduct;
use App\Models\ShelfStockLog;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Debt;
use App\Enums\OrderStatus;
use App\Services\StockService;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateOrder extends Component
{
    public $products;
    public $shelfProducts;
    public $customers;
    public $activeTab = 1;
    public $purchaseDate;
    public $selectedCustomers = [];
    public $searchProduct = '';
    public $searchCustomer = '';
    public $customProductName;
    public $customProductQuantity;
    public $customProductPrice;
    public float $taxRate = 0;
    public $shelfQuantities = [];
    public $productView = 'all';
    public $cartQty = [];
    public $cartDiscounts = [];
    public $locationSelections = [];
    public $showLocationModal = false;
    public $currentProductId;
    public $currentShelfProductId;
    public $customLocationId;

    // Payment Modal
    public $showPaymentModal = false;
    public $paymentType = 'HandCash';
    public $amountPaid = 0;
    public $change = 0;
    public $dueDate = '';
    public $customerSet = 'Order Goods';

    // Inline Customer Creation
    public $showCreateCustomerModal = false;
    public $newCustomerName = '';
    public $newCustomerPhone = '';

    // Toast
    public $toastMessage = '';
    public $toastType = 'success';
    public $showToast = false;

    protected $listeners = [
        'closeAddProductModal' => 'resetCustomProductForm',
        'hideToast' => 'hideToastNotification',
        'refreshCustomers' => 'loadCustomers',
    ];

    public function mount()
    {
        $this->loadProducts();
        $this->loadCustomers();
        $this->purchaseDate = now()->format('Y-m-d');
        $this->taxRate = auth()->user()->account->tax_rate ?? 0;

        // Initialize selected customers for tabs
        for ($i = 1; $i <= 5; $i++) {
            $this->selectedCustomers[$i] = null;
        }

        $this->syncCartState();
    }

    private function syncCartState()
    {
        $currentCart = Cart::instance('customer' . $this->activeTab)->content();

        $this->cartQty = [];
        $this->cartDiscounts = [];
        $this->locationSelections = [];

        foreach ($currentCart as $item) {
            $this->cartQty[$item->rowId] = (float) $item->qty;
            $this->cartDiscounts[$item->rowId] = (float) $item->price;

            if (isset($item->options['location_id'])) {
                $this->locationSelections[$item->rowId] = $item->options['location_id'];
            }
        }
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
        $this->searchProduct = '';
        $this->searchCustomer = '';
        $this->syncCartState();
        $this->resetPaymentForm();
    }

    public function toggleProductView($view)
    {
        $this->productView = $view;
        $this->searchProduct = '';
        $this->loadProducts();
    }

    public function updatedSearchProduct()
    {
        $this->loadProducts();
    }

    public function loadProducts()
    {
        if ($this->productView === 'shelf') {
            $query = ShelfProduct::where('account_id', auth()->user()->account_id)
                ->with('product')
                ->whereHas('product');

            if (!empty($this->searchProduct)) {
                $query->whereHas('product', fn($q) => $q->where('name', 'like', '%' . $this->searchProduct . '%'));
            }

            $this->shelfProducts = $query->get();
            $this->products = $this->shelfProducts->pluck('product');
        } else {
            $query = Product::where('account_id', auth()->user()->account_id)
                ->with(['category', 'unit', 'productLocations', 'productLocations.location']);

            if (!empty($this->searchProduct)) {
                $query->where('name', 'like', '%' . $this->searchProduct . '%');
            }

            $this->products = $query->get();
            $this->shelfProducts = collect([]);
        }
    }

    public function addToShelf($productId)
    {
        $product = Product::find($productId);
        if (!$product) return;

        $shelfProduct = ShelfProduct::firstOrCreate(
            ['product_id' => $productId, 'account_id' => auth()->user()->account_id],
            ['unit_name' => 'Piece', 'unit_price' => $product->selling_price, 'conversion_factor' => 1, 'quantity' => 0]
        );

        ShelfStockLog::create([
            'shelf_product_id' => $shelfProduct->id,
            'quantity_change' => 0,
            'action' => 'add',
            'user_id' => auth()->id(),
            'account_id' => auth()->user()->account_id,
            'notes' => 'Added to shelf from POS',
        ]);

        $this->showToastMessage($product->name . ' added to shelf.', 'success');
        $this->loadProducts();
    }

    public function updateShelfStock($productId, $quantity)
    {
        if ($quantity < 0) {
            $this->showToastMessage('Quantity cannot be negative.', 'danger');
            return;
        }

        $shelfProduct = ShelfProduct::where('product_id', $productId)
            ->where('account_id', auth()->user()->account_id)
            ->first();

        if ($shelfProduct) {
            $old = $shelfProduct->quantity;
            $shelfProduct->update(['quantity' => $quantity]);

            ShelfStockLog::create([
                'shelf_product_id' => $shelfProduct->id,
                'quantity_change' => $quantity - $old,
                'action' => 'update',
                'user_id' => auth()->id(),
                'account_id' => auth()->user()->account_id,
            ]);

            $this->showToastMessage('Shelf stock updated successfully.', 'success');
            $this->loadProducts();
        }
    }

    public function addToCart($productId, $shelfProductId = null)
    {
        $product = Product::with('productLocations.location')->find($productId);
        if (!$product) {
            $this->showToastMessage('Product not found.', 'danger');
            return;
        }

        if ($this->productView === 'shelf' && $shelfProductId) {
            $shelf = ShelfProduct::find($shelfProductId);
            if (!$shelf || $shelf->quantity < 1) {
                $this->showToastMessage('Insufficient shelf stock.', 'danger');
                return;
            }
            $price = (float) $shelf->unit_price;
            $unitName = $shelf->unit_name;
            $conversion = $shelf->conversion_factor;
            $locationId = null;
        } else {
            $price = (float) $product->selling_price;
            $unitName = $product->unit?->name ?? 'Piece';
            $conversion = 1;

            if ($product->productLocations->sum('quantity') < 1) {
                $this->showToastMessage('Insufficient stock.', 'danger');
                return;
            }

            if ($product->productLocations->count() > 1) {
                $this->currentProductId = $productId;
                $this->currentShelfProductId = $shelfProductId;
                $this->showLocationModal = true;
                return;
            }

            $defaultLoc = $product->productLocations->first();
            $locationId = $defaultLoc?->location_id;
        }

        $tax = $price * ($this->taxRate / 100);
        $rowId = (string) Str::uuid();

        Cart::instance('customer' . $this->activeTab)->add([
            'id' => $product->id,
            'name' => $product->name . ' (' . $unitName . ')',
            'qty' => 1,
            'price' => $price,
            'weight' => 1,
            'options' => [
                'tax' => $tax,
                'shelf_product_id' => $shelfProductId,
                'conversion_factor' => $conversion,
                'location_id' => $locationId,
                'row_id' => $rowId,
            ],
        ]);

        $this->syncCartState();
        $this->showToastMessage('Added to cart!', 'success');
    }

    public function selectLocation()
    {
        $product = Product::with('productLocations.location')->find($this->currentProductId);
        if (!$product) {
            $this->showToastMessage('Product not found.', 'danger');
            $this->showLocationModal = false;
            return;
        }

        $selectedLocationId = $this->locationSelections[$this->currentProductId] ?? null;

        if (!$selectedLocationId) {
            $this->showToastMessage('Please select a location.', 'danger');
            return;
        }

        $productLocation = $product->productLocations->where('location_id', $selectedLocationId)->first();

        if (!$productLocation || $productLocation->quantity < 1) {
            $this->showToastMessage('Selected location has insufficient stock.', 'danger');
            return;
        }

        $price = (float) $product->selling_price;
        $unitName = $product->unit?->name ?? 'Piece';
        $tax = $price * ($this->taxRate / 100);
        $rowId = (string) Str::uuid();

        Cart::instance('customer' . $this->activeTab)->add([
            'id' => $product->id,
            'name' => $product->name . ' (' . $unitName . ')',
            'qty' => 1,
            'price' => $price,
            'weight' => 1,
            'options' => [
                'tax' => $tax,
                'shelf_product_id' => $this->currentShelfProductId,
                'conversion_factor' => 1,
                'location_id' => $selectedLocationId,
                'row_id' => $rowId,
            ],
        ]);

        $this->showLocationModal = false;
        $this->currentProductId = null;
        $this->currentShelfProductId = null;
        $this->syncCartState();
        $this->showToastMessage('Product added after location selection.', 'success');
    }

    public function removeFromCart($rowId)
    {
        Cart::instance('customer' . $this->activeTab)->remove($rowId);
        unset($this->cartQty[$rowId], $this->cartDiscounts[$rowId], $this->locationSelections[$rowId]);
        $this->syncCartState();
        $this->showToastMessage('Item removed from cart.', 'success');
    }

    public function updateCart($rowId, $qty)
    {
        $cartItem = Cart::instance('customer' . $this->activeTab)->get($rowId);
        if ($cartItem) {
            $newQty = (float) $qty;
            if ($newQty < 1) {
                $this->removeFromCart($rowId);
                return;
            }

            // Validate stock availability
            $productId = $cartItem->id;
            $shelfProductId = $cartItem->options->shelf_product_id;
            $locationId = $cartItem->options->location_id;

            if ($shelfProductId) {
                // For shelf products, check shelf stock
                $shelf = ShelfProduct::find($shelfProductId);
                if (!$shelf || $shelf->quantity < $newQty) {
                    $available = $shelf ? $shelf->quantity : 0;
                    $this->showToastMessage("Insufficient shelf stock. Available: {$available}, Requested: {$newQty}", 'danger');
                    $this->cartQty[$rowId] = (float) $cartItem->qty;
                    return;
                }
            } else {
                // For regular products, check location stock
                $product = Product::with('productLocations')->find($productId);
                if ($product) {
                    if ($locationId) {
                        // Check specific location stock
                        $productLocation = $product->productLocations->where('location_id', $locationId)->first();
                        if (!$productLocation || $productLocation->quantity < $newQty) {
                            $available = $productLocation ? $productLocation->quantity : 0;
                            $this->showToastMessage("Insufficient stock at selected location. Available: {$available}, Requested: {$newQty}", 'danger');
                            $this->cartQty[$rowId] = (float) $cartItem->qty;
                            return;
                        }
                    } else {
                        // Check total stock across all locations
                        $totalStock = $product->productLocations->sum('quantity');
                        if ($totalStock < $newQty) {
                            $this->showToastMessage("Insufficient stock. Total available: {$totalStock}, Requested: {$newQty}", 'danger');
                            $this->cartQty[$rowId] = (float) $cartItem->qty;
                            return;
                        }
                    }
                }
            }

            Cart::instance('customer' . $this->activeTab)->update($rowId, $newQty);
            $this->cartQty[$rowId] = $newQty;
            $this->showToastMessage('Cart updated!', 'success');
        }
    }

    public function updateDiscount($rowId, $discountPrice)
    {
        $cartItem = Cart::instance('customer' . $this->activeTab)->get($rowId);
        if ($cartItem) {
            $newPrice = (float) $discountPrice;
            $tax = $newPrice * ($this->taxRate / 100);
            Cart::instance('customer' . $this->activeTab)->update($rowId, [
                'price' => $newPrice,
                'options' => array_merge($cartItem->options->toArray(), ['tax' => $tax])
            ]);
            $this->cartDiscounts[$rowId] = $newPrice;
            $this->showToastMessage('Discount updated!', 'success');
        }
    }

    public function addCustomProduct()
    {
        $this->validate([
            'customProductName' => 'required|string|max:255',
            'customProductQuantity' => 'required|numeric|min:1',
            'customProductPrice' => 'required|numeric|min:0',
            'customLocationId' => 'required|exists:locations,id',
        ]);

        $tax = (float) $this->customProductPrice * ($this->taxRate / 100);
        $rowId = (string) Str::uuid();

        Cart::instance('customer' . $this->activeTab)->add([
            'id' => $rowId,
            'name' => $this->customProductName,
            'qty' => (float) $this->customProductQuantity,
            'price' => (float) $this->customProductPrice,
            'weight' => 1,
            'options' => [
                'tax' => $tax,
                'location_id' => $this->customLocationId,
                'is_custom' => true,
                'row_id' => $rowId,
            ],
        ]);

        $this->syncCartState();
        $this->resetCustomProductForm();
        $this->showToastMessage('Custom product added!', 'success');
        $this->dispatch('closeAddProductModal');
    }

    public function resetCustomProductForm()
    {
        $this->customProductName = '';
        $this->customProductQuantity = '';
        $this->customProductPrice = '';
        $this->customLocationId = '';
    }

    public function openPaymentModal()
    {
        if (empty($this->selectedCustomers[$this->activeTab])) {
            $this->showToastMessage('Please select a customer before checkout.', 'danger');
            return;
        }

        if (Cart::instance('customer' . $this->activeTab)->count() === 0) {
            $this->showToastMessage('Cart is empty!', 'danger');
            return;
        }

        if (!$this->validateCurrentCartStock()) {
            return;
        }

        $this->showPaymentModal = true;
        $this->paymentType = 'HandCash';
        $this->amountPaid = (float) $this->getCartTotal();
        $this->change = 0;
        $this->dueDate = now()->addDays(30)->format('Y-m-d');
    }

    private function getCartTotal()
    {
        $subtotal = (float) Cart::instance('customer' . $this->activeTab)->subtotalFloat();
        $tax = (float) Cart::instance('customer' . $this->activeTab)->content()->sum(fn($item) => (float) ($item->options['tax'] ?? 0) * (float) $item->qty);
        return $subtotal + $tax;
    }

    public function updatedAmountPaid($value)
    {
        // Ensure amountPaid is a float
        $this->amountPaid = (float) $value;
        $total = $this->getCartTotal();
        $this->change = max(0, $this->amountPaid - $total);
    }

    public function updatedPaymentType()
    {
        if ($this->paymentType === 'Due') {
            $this->amountPaid = 0;
            $this->change = 0;
        } else {
            $this->amountPaid = (float) $this->getCartTotal();
            $this->change = 0;
        }
    }

    public function processPayment()
    {
        $currentCart = Cart::instance('customer' . $this->activeTab)->content();

        if ($currentCart->isEmpty()) {
            $this->showToastMessage('Your cart is empty. Add products before checkout.', 'danger');
            $this->showPaymentModal = false;
            return;
        }

        if (empty($this->selectedCustomers[$this->activeTab])) {
            $this->showToastMessage('Please select a customer to continue.', 'danger');
            $this->showPaymentModal = false;
            return;
        }

        if (!$this->validateCurrentCartStock()) {
            $this->showPaymentModal = false;
            return;
        }

        if ($this->paymentType === 'Due') {
            $this->validate([
                'dueDate' => 'required|date|after_or_equal:today',
            ], [
                'dueDate.required' => 'Due date is required.',
                'dueDate.date' => 'Please select a valid date.',
                'dueDate.after_or_equal' => 'Due date cannot be in the past.',
            ]);

            $this->processDebtOrder();
        } else {
            $total = $this->getCartTotal();
            $this->validate([
                'amountPaid' => 'required|numeric|min:' . $total,
            ], [
                'amountPaid.required' => 'Amount paid is required.',
                'amountPaid.numeric' => 'Please enter a valid amount.',
                'amountPaid.min' => 'Amount paid must be at least ' . number_format($total, 2),
            ]);

            $this->processPaidOrder();
        }
    }

    private function validateCurrentCartStock(): bool
    {
        $currentCart = Cart::instance('customer' . $this->activeTab)->content();

        foreach ($currentCart as $item) {
            if (isset($item->options['is_custom'])) {
                continue;
            }

            $requestedQty = (float) $item->qty;
            $shelfProductId = $item->options['shelf_product_id'] ?? null;
            $locationId = $item->options['location_id'] ?? null;

            if ($shelfProductId) {
                $shelf = ShelfProduct::where('account_id', auth()->user()->account_id)
                    ->find($shelfProductId);
                $available = $shelf ? (float) $shelf->quantity : 0;

                if ($available < $requestedQty) {
                    $this->showToastMessage("Cannot checkout. '{$item->name}' has only {$available} on shelf, requested {$requestedQty}.", 'danger');
                    return false;
                }

                continue;
            }

            $product = Product::with('productLocations')
                ->where('account_id', auth()->user()->account_id)
                ->find($item->id);

            if (!$product) {
                $this->showToastMessage("Cannot checkout. '{$item->name}' is no longer available.", 'danger');
                return false;
            }

            if ($locationId) {
                $productLocation = $product->productLocations->where('location_id', $locationId)->first();
                $available = $productLocation ? (float) $productLocation->quantity : 0;

                if ($available < $requestedQty) {
                    $this->showToastMessage("Cannot checkout. '{$item->name}' has only {$available} in the selected location, requested {$requestedQty}.", 'danger');
                    return false;
                }

                continue;
            }

            $available = (float) $product->productLocations->sum('quantity');
            if ($available < $requestedQty) {
                $this->showToastMessage("Cannot checkout. '{$item->name}' has only {$available} in stock, requested {$requestedQty}.", 'danger');
                return false;
            }
        }

        return true;
    }

    private function processPaidOrder()
    {
        DB::beginTransaction();

        try {
            $currentCart = Cart::instance('customer' . $this->activeTab)->content();

            // Pre-validate all items before any database operations
            foreach ($currentCart as $index => $item) {
                if (!isset($item->options['is_custom'])) {
                    $productId = $item->id;
                    $shelfProductId = $item->options['shelf_product_id'] ?? null;
                    $locationId = $item->options['location_id'] ?? null;
                    $requestedQty = (float) $item->qty;

                    if ($shelfProductId) {
                        $shelf = ShelfProduct::find($shelfProductId);
                        if (!$shelf) {
                            throw new \Exception("Product not found in inventory. Please remove and re-add this item.");
                        }
                        if ($shelf->quantity < $requestedQty) {
                            $available = $shelf->quantity;
                            throw new \Exception("Item '{$item->name}' has insufficient stock. Available: {$available}, Requested: {$requestedQty}. Please adjust quantity.");
                        }
                    } else {
                        $product = Product::with('productLocations')->find($productId);
                        if (!$product) {
                            throw new \Exception("Product '{$item->name}' no longer exists. Please remove it from cart.");
                        }
                        if ($product->productLocations->sum('quantity') < $requestedQty) {
                            $totalStock = $product->productLocations->sum('quantity');
                            throw new \Exception("Item '{$item->name}' has insufficient stock. Total available: {$totalStock}, Requested: {$requestedQty}. Please adjust quantity.");
                        }
                        if ($locationId) {
                            $productLocation = $product->productLocations->where('location_id', $locationId)->first();
                            if (!$productLocation || $productLocation->quantity < $requestedQty) {
                                $available = $productLocation ? $productLocation->quantity : 0;
                                throw new \Exception("Item '{$item->name}' has insufficient stock at selected location. Available: {$available}, Requested: {$requestedQty}. Please adjust quantity or select different location.");
                            }
                        }
                    }
                }
            }

            $subTotal = (float) Cart::instance('customer' . $this->activeTab)->subtotalFloat();
            $vat = (float) $currentCart->sum(fn($item) => (float) ($item->options['tax'] ?? 0) * (float) $item->qty);
            $total = $subTotal + $vat;
            $change = max(0, (float) $this->amountPaid - $total);

            $orderStatus = OrderStatus::COMPLETED;
            $stockService = app(StockService::class);

            $order = Order::create([
                'uuid' => Str::uuid(),
                'user_id' => auth()->id(),
                'account_id' => auth()->user()->account_id,
                'customer_id' => $this->selectedCustomers[$this->activeTab],
                'order_date' => $this->purchaseDate,
                'payment_type' => $this->paymentType,
                'sub_total' => $subTotal,
                'vat' => $vat,
                'total' => $total,
                'order_status' => $orderStatus->value,
                'total_products' => $currentCart->count(),
                'pay' => (float) $this->amountPaid,
                'due' => 0,
                'invoice_no' => 'INV-' . time(),
            ]);

            foreach ($currentCart as $item) {
                $detailLocationId = $item->options['location_id'] ?? null;
                $shelfProductId = $item->options['shelf_product_id'] ?? null;
                $stockReduced = false;

                if (!isset($item->options['is_custom'])) {
                    if ($shelfProductId) {
                        $shelfProduct = ShelfProduct::find($shelfProductId);
                        if ($shelfProduct) {
                            $shelfProduct->decrement('quantity', (float) $item->qty);
                            $stockReduced = true;
                        }
                    } else {
                        $product = Product::find($item->id);
                        if ($product) {
                            $productLocation = $stockService->decrease(
                                $product,
                                (float) $item->qty,
                                auth()->user()->account_id,
                                $detailLocationId
                            );
                            $detailLocationId = $productLocation->location_id;
                            $stockReduced = true;
                        }
                    }
                }

                OrderDetails::create($this->buildOrderDetailData(
                    $order->id,
                    $item,
                    $detailLocationId,
                    $shelfProductId,
                    $stockReduced
                ));
            }

            DB::commit();

            Cart::instance('customer' . $this->activeTab)->destroy();
            $this->syncCartState();

            $this->showPaymentModal = false;
            $this->resetPaymentForm();

            $this->showToastMessage("Order #{$order->id} completed successfully! Change: " . number_format($change, 2), 'success');
            $this->loadProducts();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order creation failed: ' . $e->getMessage(), [
                'cart' => $currentCart->toArray(),
                'user_id' => auth()->id(),
            ]);
            $this->showToastMessage('Order failed: ' . $e->getMessage(), 'danger');
        }
    }

    private function processDebtOrder()
    {
        DB::beginTransaction();

        try {
            $currentCart = Cart::instance('customer' . $this->activeTab)->content();

            // Pre-validate all items before any database operations
            foreach ($currentCart as $index => $item) {
                if (!isset($item->options['is_custom'])) {
                    $productId = $item->id;
                    $shelfProductId = $item->options['shelf_product_id'] ?? null;
                    $locationId = $item->options['location_id'] ?? null;
                    $requestedQty = (float) $item->qty;

                    if ($shelfProductId) {
                        $shelf = ShelfProduct::find($shelfProductId);
                        if (!$shelf) {
                            throw new \Exception("Product not found in inventory. Please remove and re-add this item.");
                        }
                        if ($shelf->quantity < $requestedQty) {
                            $available = $shelf->quantity;
                            throw new \Exception("Item '{$item->name}' has insufficient stock. Available: {$available}, Requested: {$requestedQty}. Please adjust quantity.");
                        }
                    } else {
                        $product = Product::with('productLocations')->find($productId);
                        if (!$product) {
                            throw new \Exception("Product '{$item->name}' no longer exists. Please remove it from cart.");
                        }
                        if ($product->productLocations->sum('quantity') < $requestedQty) {
                            $totalStock = $product->productLocations->sum('quantity');
                            throw new \Exception("Item '{$item->name}' has insufficient stock. Total available: {$totalStock}, Requested: {$requestedQty}. Please adjust quantity.");
                        }
                        if ($locationId) {
                            $productLocation = $product->productLocations->where('location_id', $locationId)->first();
                            if (!$productLocation || $productLocation->quantity < $requestedQty) {
                                $available = $productLocation ? $productLocation->quantity : 0;
                                throw new \Exception("Item '{$item->name}' has insufficient stock at selected location. Available: {$available}, Requested: {$requestedQty}. Please adjust quantity or select different location.");
                            }
                        }
                    }
                }
            }

            $subTotal = (float) Cart::instance('customer' . $this->activeTab)->subtotalFloat();
            $vat = (float) $currentCart->sum(fn($item) => (float) ($item->options['tax'] ?? 0) * (float) $item->qty);
            $total = $subTotal + $vat;
            $dueDateDisplay = date('M d, Y', strtotime($this->dueDate));

            $orderStatus = OrderStatus::PENDING;

            $order = Order::create([
                'uuid' => Str::uuid(),
                'user_id' => auth()->id(),
                'account_id' => auth()->user()->account_id,
                'customer_id' => $this->selectedCustomers[$this->activeTab],
                'order_date' => $this->purchaseDate,
                'payment_type' => 'Due',
                'sub_total' => $subTotal,
                'vat' => $vat,
                'total' => $total,
                'order_status' => $orderStatus->value,
                'total_products' => $currentCart->count(),
                'pay' => 0,
                'due' => $total,
                'invoice_no' => 'INV-' . time(),
            ]);

            $stockService = app(StockService::class);

            foreach ($currentCart as $item) {
                $detailLocationId = $item->options['location_id'] ?? null;
                $shelfProductId = $item->options['shelf_product_id'] ?? null;
                $stockReduced = false;

                if (!isset($item->options['is_custom'])) {
                    if ($shelfProductId) {
                        $shelfProduct = ShelfProduct::find($shelfProductId);
                        if ($shelfProduct) {
                            $shelfProduct->decrement('quantity', (float) $item->qty);
                            $stockReduced = true;
                        }
                    } else {
                        $product = Product::find($item->id);
                        if ($product) {
                            $productLocation = $stockService->decrease(
                                $product,
                                (float) $item->qty,
                                auth()->user()->account_id,
                                $detailLocationId
                            );
                            $detailLocationId = $productLocation->location_id;
                            $stockReduced = true;
                        }
                    }
                }

                OrderDetails::create($this->buildOrderDetailData(
                    $order->id,
                    $item,
                    $detailLocationId,
                    $shelfProductId,
                    $stockReduced
                ));
            }

            Debt::create([
                'uuid' => Str::uuid(),
                'user_id' => auth()->id(),
                'account_id' => auth()->user()->account_id,
                'order_id' => $order->id,
                'customer_id' => $this->selectedCustomers[$this->activeTab],
                'customer_set' => $this->customerSet,
                'amount' => $total,
                'due_date' => $this->dueDate,
                'status' => 'pending',
            ]);

            DB::commit();

            Cart::instance('customer' . $this->activeTab)->destroy();
            $this->syncCartState();

            $this->showPaymentModal = false;
            $this->resetPaymentForm();

            $this->showToastMessage("Debt order #{$order->id} created successfully! Due date: {$dueDateDisplay}", 'success');
            $this->loadProducts();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Debt order creation failed: ' . $e->getMessage(), [
                'cart' => $currentCart->toArray(),
                'user_id' => auth()->id(),
            ]);
            $this->showToastMessage('Order failed: ' . $e->getMessage(), 'danger');
        }
    }

    private function resetPaymentForm()
    {
        $this->paymentType = 'HandCash';
        $this->amountPaid = 0;
        $this->change = 0;
        $this->dueDate = '';
        $this->customerSet = 'Order Goods';
    }

    private function buildOrderDetailData($orderId, $item, $locationId, $shelfProductId, bool $stockReduced): array
    {
        $columns = Schema::getColumnListing('order_details');
        $hasColumn = fn($column) => in_array($column, $columns, true);
        $lineTax = (float) ($item->options['tax'] ?? 0) * (float) $item->qty;
        $lineSubtotal = (float) $item->subtotal;

        $data = [
            'order_id' => $orderId,
            'product_id' => isset($item->options['is_custom']) ? null : $item->id,
            'quantity' => (float) $item->qty,
            'unitcost' => (float) $item->price,
            'total' => $lineSubtotal,
            'account_id' => auth()->user()->account_id,
        ];

        if ($hasColumn('location_id')) {
            $data['location_id'] = $locationId;
        }

        if ($hasColumn('shelf_product_id')) {
            $data['shelf_product_id'] = $shelfProductId;
        }

        if ($hasColumn('stock_reduced')) {
            $data['stock_reduced'] = $stockReduced;
        }

        if ($hasColumn('name')) {
            $data['name'] = $item->name;
        }

        if ($hasColumn('product_name')) {
            $data['product_name'] = $item->name;
        }

        if ($hasColumn('unit_price')) {
            $data['unit_price'] = (float) $item->price;
        }

        if ($hasColumn('subtotal')) {
            $data['subtotal'] = $lineSubtotal;
        }

        if ($hasColumn('tax')) {
            $data['tax'] = $lineTax;
        }

        return $data;
    }

    public function openCreateCustomerModal()
    {
        $this->resetValidation();
        $this->newCustomerName = '';
        $this->newCustomerPhone = '';
        $this->showCreateCustomerModal = true;
    }

    public function createCustomer()
    {
        $rules = [
            'newCustomerName' => 'required|string|max:255',
            'newCustomerPhone' => 'nullable|string|max:20',
        ];

        // Only enforce phone uniqueness if a phone number is provided
        if (!empty($this->newCustomerPhone)) {
            $rules['newCustomerPhone'] = 'nullable|string|max:20|unique:customers,phone';
        }

        $messages = [
            'newCustomerName.required' => 'Customer name is required.',
            'newCustomerPhone.unique' => 'This phone number is already registered to another customer.',
        ];

        $this->validate($rules, $messages);

        try {
            $customer = Customer::create([
                'uuid' => Str::uuid(),
                'user_id' => auth()->id(),
                'account_id' => auth()->user()->account_id,
                'name' => $this->newCustomerName,
                'phone' => $this->newCustomerPhone ?: null,
            ]);

            $this->loadCustomers();
            $this->selectedCustomers[$this->activeTab] = $customer->id;
            $this->showCreateCustomerModal = false;
            $this->newCustomerName = '';
            $this->newCustomerPhone = '';
            $this->showToastMessage('Customer created successfully.', 'success');
        } catch (\Exception $e) {
            Log::error('Customer creation failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            $this->showToastMessage('Failed to create customer: ' . $e->getMessage(), 'danger');
        }
    }

    private function loadCustomers()
    {
        $this->customers = Customer::where('account_id', auth()->user()->account_id)
            ->get()
            ->sortBy('name');
    }

    private function showToastMessage($message, $type = 'success')
    {
        // Clean up error messages to be user-friendly
        $userMessage = $this->formatErrorMessage($message);
        $this->toastMessage = $userMessage;
        $this->toastType = $type;
        $this->showToast = true;
        $this->dispatch('hideToast');
    }

    private function formatErrorMessage($error): string
    {
        // Map common SQL/technical errors to user-friendly messages
        $errorMap = [
            'SQLSTATE[23000]' => 'A record with this information already exists.',
            'Integrity constraint violation' => 'There was a data conflict. Please check your input.',
            'Row not found' => 'The requested item could not be found.',
            'BadMethodCallException' => 'An unexpected error occurred. Please try again.',
            'Undefined index' => 'Missing required information.',
            'Trying to get property' => 'Data unavailable.',
        ];

        $message = $error;

        foreach ($errorMap as $key => $friendly) {
            if (stripos($error, $key) !== false) {
                return $friendly;
            }
        }

        // For other errors, extract the core message but sanitize
        // Remove technical details like file paths, line numbers, stack traces
        $message = preg_replace('/\s+in\s+.*(?:\.php):\d+/', '', $error);
        $message = preg_replace('/\s+Stack\s+trace:.*/s', '', $message);
        $message = trim($message);

        // If message is too technical, fall back to generic
        if (strlen($message) > 150 || preg_match('/\$[a-zA-Z_]+->[a-zA-Z_]+/', $message)) {
            return 'Something went wrong. Please try again or contact support.';
        }

        return $message ?: 'An error occurred. Please try again.';
    }

    public function hideToastNotification()
    {
        $this->showToast = false;
    }

    public function render()
    {
        $filteredProducts = $this->products ?? collect([]);
        $filteredCustomers = $this->customers->filter(fn($c) =>
            empty($this->searchCustomer) || str_contains(strtolower($c->name), strtolower($this->searchCustomer))
        )->values();

        $locations = \App\Models\Location::where('account_id', auth()->user()->account_id)->get();
        $currentCart = Cart::instance('customer' . $this->activeTab)->content();

        return view('livewire.create-order', [
            'filteredProducts' => $filteredProducts,
            'shelfProducts' => $this->shelfProducts ?? collect([]),
            'filteredCustomers' => $filteredCustomers,
            'currentCart' => $currentCart,
            'taxRate' => $this->taxRate,
            'locations' => $locations,
        ])->extends('layouts.tabler')->section('content');
    }
}
