<?php

namespace App\Http\Controllers\Order;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Order\OrderStoreRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Product;
use App\Models\ProductLocation;
use App\Models\ShelfProduct;
use App\Models\User;
use App\Models\Debt;
use App\Models\Payment;
use App\Mail\StockAlert;
use App\Services\StockService;
use Carbon\Carbon;
use Gloudemans\Shoppingcart\Facades\Cart;
use Haruncpi\LaravelIdGenerator\IdGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index()
    {

        $accountId = auth()->user()->account_id; // Get the account_id of the logged-in user

        $orders = Order::query()
            ->where('account_id', $accountId) // Filter by account_id
            ->count();

        return view('orders.index', [
            'orders' => $orders
        ]);
    }

    public function create()
    {
        $userId = auth()->id();
        $accountId = auth()->user()->account_id; // Get the account_id of the logged-in user

        $products = Product::query()
            ->where('account_id', $accountId) // Filter by account_id
            ->with(['category', 'unit'])
            ->get();

        $customers = Customer::where('user_id', $userId)
            ->where('account_id', $accountId) // Filter by account_id
            ->get(['id', 'name']);

        $carts = Cart::content();

        return view('orders.create', [
            'products' => $products,
            'customers' => $customers,
            'carts' => $carts,
        ]);
    }

    public function store(Request $request)
    {
        Log::info('OrderController@store started', [
            'user_id' => auth()->id(),
            'payment_type' => $request->input('payment_type'),
            'active_tab' => $request->input('active_tab'),
        ]);

        $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'payment_type' => 'required|in:HandCash,Cheque,Due',
            'pay' => 'required|numeric|min:0',
            'active_tab' => 'required|integer|between:1,5',
        ]);

        $pendingOrder = session('pending_order');
        Log::info('Pending order from session', ['pending_order' => $pendingOrder]);

        if (!$pendingOrder || empty($pendingOrder['cart'])) {
            Log::warning('No pending order data found in session');
            return redirect()->route('pos.index')->with('error', 'No order data found. Please start over.');
        }

        $cartInstance = 'customer' . $pendingOrder['active_tab'];
        Cart::instance($cartInstance)->destroy();
        foreach ($pendingOrder['cart'] as $item) {
            Cart::instance($cartInstance)->add($item);
        }
        Log::info('Cart re-populated', ['cart_content' => Cart::instance($cartInstance)->content()->toArray()]);

        foreach (Cart::instance($cartInstance)->content() as $item) {
            $product = Product::find($item->id);
            if ($product && $item->qty > $product->quantity) {
                Cart::instance($cartInstance)->destroy();
                Log::warning('Stock check failed', ['product_id' => $item->id, 'name' => $product->name]);
                return redirect()->route('pos.index')->with('error', 'Product "' . $product->name . '" is out of stock!');
            }
        }

        DB::beginTransaction();
        try {
            $userId = auth()->id();
            $accountId = auth()->user()->account_id;

            // Use VAT from session (calculated in CreateOrder)
            $subTotal = $pendingOrder['sub_total'];
            $vat = $pendingOrder['vat']; // 2,880, not Cart::tax()
            $total = $pendingOrder['total'];

            Log::info('Order totals', [
                'sub_total' => $subTotal,
                'vat' => $vat,
                'total' => $total,
            ]);

            $order = Order::create([
                'customer_id' => $request->customer_id ?: null,
                'payment_type' => $request->payment_type,
                'pay' => $request->pay,
                'order_date' => Carbon::now()->format('Y-m-d'),
                'order_status' => $request->payment_type === 'Due' ? OrderStatus::PENDING->value : OrderStatus::COMPLETED->value,
                'total_products' => Cart::instance($cartInstance)->count(),
                'sub_total' => $subTotal,
                'vat' => $vat,
                'total' => $total,
                'invoice_no' => IdGenerator::generate([
                    'table' => 'orders',
                    'field' => 'invoice_no',
                    'length' => 10,
                    'prefix' => 'INV-'
                ]),
                'due' => $total - $request->pay,
                'user_id' => $userId,
                'account_id' => $accountId,
                'uuid' => Str::uuid(),
            ]);

            Log::info('Order created', ['order_id' => $order->id]);

            $stockService = app(StockService::class);

            foreach (Cart::instance($cartInstance)->content() as $item) {
                $product = Product::find($item->id);
                $locationId = null;
                $stockReduced = false;

                if ($product) {
                    $productLocation = $stockService->decrease($product, $item->qty, $accountId);
                    $locationId = $productLocation->location_id;
                    $stockReduced = true;
                }

                OrderDetails::create([
                    'order_id' => $order->id,
                    'product_id' => $product ? $product->id : null,
                    'location_id' => $locationId,
                    'name' => $item->name,
                    'quantity' => $item->qty,
                    'unitcost' => $item->price,
                    'total' => $item->subtotal,
                    'stock_reduced' => $stockReduced,
                    'account_id' => $accountId,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }

            Cart::instance($cartInstance)->destroy();
            session()->forget('pending_order');
            Log::info('Cart and session cleared');

            DB::commit();
            Log::info('Transaction committed');

            return redirect()
                ->route('orders.index')
                ->with('success', 'Order has been created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating order', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->route('pos.index')->with('error', 'Error creating order: ' . $e->getMessage());
        }
    }
    // Update storeDebt similarly
   public function storeDebt(Request $request)
{
    Log::info('OrderController@storeDebt started', [
        'user_id' => auth()->id(),
        'active_tab' => $request->input('active_tab'),
    ]);

    $request->validate([
        'customer_id' => 'nullable|exists:customers,id',
        'active_tab' => 'required|integer|between:1,5',
        'payment_type' => 'required|in:Due',
        'customer_set' => 'required|string',
        'due_date' => 'required|date',
        'amount' => 'required|numeric|min:0',
    ]);

    $pendingOrder = session('pending_order');
    if (!$pendingOrder || empty($pendingOrder['cart'])) {
        Log::warning('No pending order data found in session');
        return redirect()->route('pos.index')->with('error', 'No order data found.');
    }

    $cartInstance = 'customer' . $pendingOrder['active_tab'];
    Cart::instance($cartInstance)->destroy();
    foreach ($pendingOrder['cart'] as $item) {
        Cart::instance($cartInstance)->add($item);
    }

    DB::beginTransaction();
    try {
        $userId = auth()->id();
        $accountId = auth()->user()->account_id;

        $order = Order::create([
            'customer_id' => $request->customer_id ?: null,
            'payment_type' => $request->payment_type,
            'pay' => 0,
            'order_date' => Carbon::now()->format('Y-m-d'),
            'order_status' => OrderStatus::PENDING->value,
            'total_products' => Cart::instance($cartInstance)->count(),
            'sub_total' => Cart::instance($cartInstance)->subtotalFloat(),
            'vat' => Cart::instance($cartInstance)->taxFloat(),
            'total' => Cart::instance($cartInstance)->totalFloat(),
            'invoice_no' => IdGenerator::generate([
                'table' => 'orders',
                'field' => 'invoice_no',
                'length' => 10,
                'prefix' => 'INV-'
            ]),
            'due' => $request->amount,
            'user_id' => $userId,
            'account_id' => $accountId,
            'uuid' => Str::uuid(),
        ]);

        $stockService = app(StockService::class);

        foreach (Cart::instance($cartInstance)->content() as $item) {
            $product = Product::find($item->id);
            $locationId = null;
            $stockReduced = false;

            if ($product) {
                $productLocation = $stockService->decrease($product, $item->qty, $accountId);
                $locationId = $productLocation->location_id;
                $stockReduced = true;
            }

            OrderDetails::create([
                'order_id' => $order->id,
                'product_id' => $product ? $product->id : null,
                'location_id' => $locationId,
                'name' => $item->name,
                'quantity' => $item->qty,
                'unitcost' => $item->price,
                'total' => $item->subtotal,
                'stock_reduced' => $stockReduced,
                'account_id' => $accountId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        // UPDATE THIS PART - Add order_id to the Debt creation
        Debt::create([
            'customer_id' => $request->customer_id,
            'order_id' => $order->id, // ADD THIS LINE - links debt to order
            'customer_set' => $request->customer_set,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'account_id' => $accountId,
        ]);

        Cart::instance($cartInstance)->destroy();
        session()->forget('pending_order');

        DB::commit();

        return redirect()->route('orders.index')->with('success', 'Debt created successfully!');
    } catch (\Exception $e) {
        DB::rollBack();
        Cart::instance($cartInstance)->destroy();
        Log::error('Error creating debt', ['message' => $e->getMessage()]);
        return redirect()->route('pos.index')->with('error', 'Error creating debt: ' . $e->getMessage());
    }
}

public function show($uuid)
    {

        $accountId = auth()->user()->account_id; // Get the account_id of the logged-in user

        $order = Order::where('uuid', $uuid)

            ->where('account_id', $accountId) // Filter by account_id
            ->firstOrFail();

        $order->loadMissing(['customer', 'details']);

        return view('orders.show', [
            'order' => $order
        ]);
    }

    public function update($uuid, Request $request)
    {
        $accountId = auth()->user()->account_id;

        $order = Order::where('uuid', $uuid)
            ->where('account_id', $accountId)
            ->firstOrFail();

        $request->validate([
            'payment_type' => 'required|in:HandCash,Cheque,Due',
            'pay' => 'required|numeric|min:0',
        ]);

        // Update order with payment details
        $order->update([
            'order_status' => $request->payment_type === 'Due' ? OrderStatus::PENDING->value : OrderStatus::COMPLETED->value,
            'payment_type' => $request->payment_type,
            'pay' => $request->pay,
            'due' => $order->total - $request->pay,
        ]);

        if ($request->payment_type !== 'Due') {
            foreach ($order->details as $detail) {
                $this->reduceDetailStock($detail, $accountId);
            }
        }

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order has been updated successfully!');
    }

    public function destroy($uuid)
    {
        $accountId = auth()->user()->account_id;

        $order = Order::where('uuid', $uuid)
            ->where('account_id', $accountId)
            ->with('details')
            ->firstOrFail();

        DB::beginTransaction();
        try {
            $isCompleted = $order->order_status instanceof OrderStatus
                ? $order->order_status === OrderStatus::COMPLETED
                : (int) $order->order_status === OrderStatus::COMPLETED->value;
            $restoredStock = false;

            // Completed/reduced orders have reduced stock. Older rows may have stock_reduced=false,
            // so completed orders are restored even when that flag was not set correctly.
            foreach ($order->details as $detail) {
                $shouldRestore = $detail->stock_reduced || $isCompleted;

                if (!$shouldRestore || (!$detail->product_id && !$detail->shelf_product_id)) {
                    if ($detail->product_id) {
                        $product = Product::find($detail->product_id);
                        if ($product) {
                            app(StockService::class)->syncProductTotal($product, $accountId);
                        }
                    }
                    continue;
                }

                if ($detail->shelf_product_id) {
                    $updated = ShelfProduct::where('account_id', $accountId)
                        ->where('id', $detail->shelf_product_id)
                        ->increment('quantity', $detail->quantity);

                    $restoredStock = $restoredStock || (bool) $updated;
                    continue;
                }

                $product = Product::find($detail->product_id);
                if (!$product) {
                    continue;
                }

                app(StockService::class)->increase($product, $detail->quantity, $accountId, $detail->location_id);
                $restoredStock = true;
            }

            Debt::where('order_id', $order->id)
                ->where('account_id', $accountId)
                ->each(function (Debt $debt) {
                    $debt->payments()->delete();
                    $debt->delete();
                });

            // Delete order details and order
            $order->details()->delete();
            $order->delete();

            DB::commit();

            return redirect()
                ->route('orders.index')
                ->with('success', 'Order deleted successfully!' . ($restoredStock ? ' Stock has been restored.' : ($isCompleted ? ' Stock totals have been synced.' : '')));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting order', ['message' => $e->getMessage()]);
            return redirect()
                ->route('orders.index')
                ->with('error', 'Error deleting order: ' . $e->getMessage());
        }
    }

    public function downloadInvoice($uuid)
    {

        $accountId = auth()->user()->account_id; // Get the account_id of the logged-in user

        $order = Order::with(['customer', 'details'])
            ->where('uuid', $uuid)

            ->where('account_id', $accountId) // Filter by account_id
            ->firstOrFail();

        return view('orders.print-invoice', [
            'order' => $order,
        ]);
    }

    public function cancel(Order $order)
    {
        $order->update([
            'order_status' => 2
        ]);
        $orders = Order::where('user_id',auth()->id())->count();

        return redirect()
            ->route('orders.index', [
                'orders' => $orders
            ])
            ->with('success', 'Order has been canceled!');
    }


    public function setActiveCustomer(Request $request)
    {
        $request->validate([
            'active_customer' => 'required|integer|min:0|max:4'
        ]);

        session(['active_customer' => $request->active_customer]);

        return response()->json(['success' => true]);
    }

    public function updateCartItem(Request $request, $rowId)
    {
        $qty = $request->input('qty');
        // Update cart logic
        return response()->json(['cartContent' => view('partials.cart-content', compact('cart'))->render()]);
    }

    public function deleteCartItem(Request $request)
    {
        $rowId = $request->input('rowId');
        // Delete cart item logic
        return response()->json(['success' => true, 'cartContent' => view('partials.cart-content', compact('cart'))->render()]);
    }

    public function showOrder($orderId)
    {

        $accountId = auth()->user()->account_id; // Get the account_id of the logged-in user

        // Fetch the order with its related customer and items
        $order = Order::with(['customer', 'details'])
            ->where('uuid', $orderId)

            ->where('account_id', $accountId) // Filter by account_id
            ->firstOrFail();

        return view('orders.show', compact('order'));
    }



public function approve($uuid)
{
    // Find the order by UUID
    $order = Order::where('uuid', $uuid)->firstOrFail();

    // Check if this order has an associated debt that is not fully paid
    $debt = Debt::where('order_id', $order->id)->first();

    // If debt exists and is not fully paid, prevent approval
    if ($debt && $debt->amount_paid < $debt->amount) {
        $remaining = $debt->amount - $debt->amount_paid;
        return redirect()
            ->route('orders.index')
            ->with('error', 'Cannot approve this order. The associated debt of ' . number_format($remaining, 2) . ' is still unpaid. Please process the debt payment first.');
    }

    // If no debt exists (regular order) OR debt is fully paid, proceed with approval
    DB::beginTransaction();
    try {
        // Update the order status to COMPLETE
        $order->update([
            'order_status' => OrderStatus::COMPLETED->value,
            'pay' => $order->total,
            'due' => 0,
        ]);

        // Only reduce stock if not already done (check if stock was already reduced)
        $stockAlreadyReduced = $order->details()->where('stock_reduced', true)->exists();

        if (!$stockAlreadyReduced) {
            foreach ($order->details as $detail) {
                $this->reduceDetailStock($detail, auth()->user()->account_id);
            }
        }

        DB::commit();

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order approved successfully!');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error approving order', ['error' => $e->getMessage()]);
        return redirect()
            ->route('orders.index')
            ->with('error', 'Error approving order: ' . $e->getMessage());
    }
}

public function markAsPaid($uuid)
{
    $accountId = auth()->user()->account_id;

    $order = Order::where('uuid', $uuid)
        ->where('account_id', $accountId)
        ->firstOrFail();

    // Only update if order is not already completed
    if ($order->order_status !== OrderStatus::COMPLETED->value) {
        DB::beginTransaction();
        try {
            // Update order
            $order->update([
                'order_status' => OrderStatus::COMPLETED->value,
                'pay' => $order->total,
                'due' => 0,
                'payment_type' => 'HandCash', // or whatever payment type
            ]);

            // Check if there's an associated debt
            $debt = Debt::where('order_id', $order->id)->first();
            if ($debt && $debt->amount_paid < $debt->amount) {
                // Record remaining payment in debt
                $remainingPayment = $debt->amount - $debt->amount_paid;

                $payment = new Payment();
                $payment->debt_id = $debt->id;
                $payment->amount_paid = $remainingPayment;
                $payment->paid_at = now();
                $payment->account_id = $accountId;
                $payment->save();

                $debt->amount_paid = $debt->amount;
                $debt->paid_at = now();
                $debt->save();
            }

            // Reduce stock if needed
            foreach ($order->details as $detail) {
                $this->reduceDetailStock($detail, $accountId);
            }

            DB::commit();

            return redirect()
                ->route('orders.show', $order->uuid)
                ->with('success', 'Order marked as paid successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error marking order as paid', ['error' => $e->getMessage()]);
            return redirect()
                ->route('orders.show', $order->uuid)
                ->with('error', 'Error marking order as paid: ' . $e->getMessage());
        }
    }

    return redirect()
        ->route('orders.show', $order->uuid)
        ->with('info', 'Order is already completed.');
}

    private function reduceDetailStock(OrderDetails $detail, int $accountId): void
    {
        if ($detail->stock_reduced) {
            return;
        }

        if ($detail->shelf_product_id) {
            ShelfProduct::where('account_id', $accountId)
                ->where('id', $detail->shelf_product_id)
                ->decrement('quantity', $detail->quantity);

            $detail->update(['stock_reduced' => true]);
            return;
        }

        if (!$detail->product_id) {
            return;
        }

        $product = Product::find($detail->product_id);
        if (!$product) {
            return;
        }

        $productLocation = app(StockService::class)->decrease($product, $detail->quantity, $accountId, $detail->location_id);

        $detail->update([
            'location_id' => $productLocation->location_id,
            'stock_reduced' => true,
        ]);
    }



}
