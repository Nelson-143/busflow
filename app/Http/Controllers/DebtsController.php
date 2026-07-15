<?php

namespace app\Http\Controllers;

use Illuminate\Http\Request;
use app\Models\Debt;
use app\Models\Customer;
use app\Models\Payment; // Ensure you import the Payment model
use App\Models\Product;
use App\Models\ShelfProduct;
use App\Services\StockService;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DebtsController extends Controller
{
    // Fetch the account ID of the logged-in user
    protected function getAccountId()
    {
        return auth()->user()->account_id;
    }

    // Fetch and display all debts
    public function index()
    {
   $debts = Debt::where('account_id', $this->getAccountId())
    ->with('customer')
    ->get();

$customers = Customer::where('account_id', $this->getAccountId())->get();
        // Map debts to include additional data for the view
        $debtsData = $debts->map(function ($debt, $index) {
            return [
                'uuid' => $debt->uuid,
                'no' => $index + 1,
                'customer_name' => $debt->customer ? $debt->customer->name : 'Personal Debt',
               'customer_set' => $debt->customer_set,
                'created_date' => $debt->created_at->format('Y-m-d'),
                'debts_amount' => $debt->amount,
                'received_amount' => $debt->amount_paid,
                'balance_amount' => $debt->amount - $debt->amount_paid,
                'due_date' => Carbon::parse($debt->due_date)->format('Y-m-d'),
                'status' => $this->calculateStatus($debt),
            ];
        });

        // Calculate total current debts (unpaid or partially paid)
        $totalCurrentDebts = $debts->filter(function ($debt) {
            return $debt->amount_paid < $debt->amount; // Debts that are not fully paid
        })->count();

        // Calculate total value of debt (sum of all remaining balances)
        $totalValueOfDebt = $debts->sum(function ($debt) {
            return $debt->amount - $debt->amount_paid; // Remaining balance for each debt
        });

        // Calculate total paid debts
        $totalPaidDebts = $debts->filter(function ($debt) {
            return $debt->amount_paid >= $debt->amount; // Fully paid debts
        })->count();

        // Calculate total amount received
        $totalAmountReceived = $debts->sum('amount_paid'); // Sum of all payments received

        // Calculate overdue debts
        $overdueDebts = $debts->filter(function ($debt) {
            return Carbon::now()->isPast($debt->due_date) && $debt->amount_paid < $debt->amount; // Overdue debts
        })->count();

        // Calculate debts due soon (within the next 14 days)
        $debtsDueSoon = $debts->filter(function ($debt) {
            return Carbon::now()->diffInDays($debt->due_date) <= 14 && $debt->amount_paid < $debt->amount; // Debts due soon
        })->count();

        // Pass all data to the view
        return view('debts.index', compact('debts', 'debtsData', 'customers', 'totalCurrentDebts', 'totalValueOfDebt', 'totalPaidDebts', 'totalAmountReceived', 'overdueDebts', 'debtsDueSoon',));
    }

    // Adding of new debts handler
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id', // Allow null for personal debts
            'customer_set' => 'required|string|max:255', // Validate custom
            'amount' => 'required|numeric|min:1',
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        $debt = new Debt();
        $debt->customer_id = $request->input('customer_id'); // Can be null
        $debt->customer_set = $validated['customer_set']; // Store the customer set
        $debt->amount = $request->input('amount');
        $debt->amount_paid = 0; // Default to 0
        $debt->due_date = $request->input('due_date');
        $debt->account_id = $this->getAccountId(); // Set the account ID
        $debt->save();


        return redirect()->route('debts.index')->with('success', 'Debt added successfully.');
    }

    // Edit a debt
    public function edit($uuid)
    {
        $debt = Debt::where('uuid', $uuid)
            ->whereHas('customer', function ($query) {
                $query->where('account_id', $this->getAccountId());
            })
            ->firstOrFail();

        // Fetch all customers for the logged-in user's account
        $customers = Customer::where('account_id', $this->getAccountId())->get();

        return view('debts.edit', compact('debt', 'customers'));
    }




    // Deletion of debts
    public function destroy($uuid)
    {
        $debt = Debt::where('uuid', $uuid)
            ->whereHas('customer', function ($query) {
                $query->where('account_id', $this->getAccountId());
            })
            ->firstOrFail();

        $debt->delete();

        return redirect()->route('debts.index')->with('success', 'Debt deleted successfully.');
    }

    // Display the debts status
    private function calculateStatus($debt)
    {
        if ($debt->paid_at) {
            return 'Paid';
        }

        $now = Carbon::now();
        if (Carbon::parse($debt->due_date)->isPast()) {
            return 'Overdue';
        }

        if ($now->diffInDays($debt->due_date) <= 14) {
            return 'Due Soon'; // Within 2 weeks
        }

        return 'Pending';
    }

    // Show payment history for a debt
    public function showPaymentHistory($uuid)
    {$debt = Debt::where('uuid', $uuid)
        ->whereHas('customer', function ($query) {
            $query->where('account_id', $this->getAccountId());
        })
        ->firstOrFail();

    $payments = Payment::where('debt_id', $debt->id)->get();
    $customerName = $debt->customer ? $debt->customer->name : 'Personal Debt';
    return view('debts.history', compact('debt', 'payments', 'customerName'));
    }

    // Handle payment for a debt```php
public function pay(Request $request)
{
    // Validate the request
    $validated = $request->validate([
        'debt_uuid' => 'required|exists:debts,uuid',
        'amount_paid' => 'required|numeric|min:0',
    ]);

    // Find the debt by uuid
    $debt = Debt::where('uuid', $validated['debt_uuid'])
        ->where(function ($query) {
            $query->where('account_id', $this->getAccountId())
                ->orWhereHas('customer', function ($query) {
                    $query->where('account_id', $this->getAccountId());
                });
        })
        ->firstOrFail();

    // Check if the debt is already fully paid
    if ($debt->amount_paid >= $debt->amount) {
        return redirect()->route('debts.index')->with('error', 'This debt has already been fully paid.');
    }

    // Ensure the payment does not exceed the remaining balance
    $remainingBalance = $debt->amount - $debt->amount_paid;
    if ($validated['amount_paid'] > $remainingBalance) {
        return redirect()->route('debts.index')->with('error', 'The payment amount exceeds the remaining balance.');
    }

    DB::beginTransaction();
    try {
        // Record the payment
        $payment = new Payment();
        $payment->debt_id = $debt->id;
        $payment->amount_paid = $validated['amount_paid'];
        $payment->paid_at = now();
        $payment->account_id = $this->getAccountId();
        $payment->save();

        // Update the amount paid in the debt
        $debt->amount_paid += $validated['amount_paid'];

        // If the debt is fully paid, mark it as paid and update the order
        if ($debt->amount_paid >= $debt->amount) {
            $debt->paid_at = now();

            // Update the associated order status
            $order = \app\Models\Order::find($debt->order_id);
            if ($order && $order->order_status !== \app\Enums\OrderStatus::COMPLETED->value) {
                $order->update([
                    'order_status' => \app\Enums\OrderStatus::COMPLETED->value,
                    'pay' => $order->total, // Set pay amount to total
                    'due' => 0, // Clear due amount
                ]);

                // Reduce stock if not already done
                foreach ($order->details as $detail) {
                    if ($detail->stock_reduced) {
                        continue;
                    }

                    if ($detail->shelf_product_id) {
                        ShelfProduct::where('account_id', $this->getAccountId())
                            ->where('id', $detail->shelf_product_id)
                            ->decrement('quantity', $detail->quantity);
                        $detail->update(['stock_reduced' => true]);
                        continue;
                    }

                    $product = Product::find($detail->product_id);
                    if ($product) {
                        $productLocation = app(StockService::class)->decrease($product, $detail->quantity, $this->getAccountId(), $detail->location_id);
                        $detail->update([
                            'location_id' => $productLocation->location_id,
                            'stock_reduced' => true,
                        ]);
                    }
                }
            }
        }

        $debt->save();
        DB::commit();

        return redirect()->route('debts.index')->with('success', 'Payment recorded successfully and order status updated!');

    } catch (\Exception $e) {
        DB::rollBack();
        \Illuminate\Support\Facades\Log::error('Error processing debt payment', [
            'debt_id' => $debt->id,
            'error' => $e->getMessage()
        ]);
        return redirect()->route('debts.index')->with('error', 'Error processing payment: ' . $e->getMessage());
    }
}}
