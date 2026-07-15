<?php
namespace app\Http\Controllers;

use app\Models\Budget;
use app\Models\BudgetCategory;
use app\Models\Expense;
use app\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BudgetController extends Controller
{
    public function index()
    {
        $accountId = auth()->user()->account_id;

        // ── Budgets with category eager-loaded ──────────────────────────────
        // The `spent` accessor on the Budget model computes spending automatically.
        $budgets = Budget::with("category")
            ->where("account_id", $accountId)
            ->where("user_id", auth()->id())
            ->orderBy("end_date")
            ->get();

        // ── Expenses (for the growth chart & summary) ───────────────────────
        $expenses = Expense::with("category")
            ->where("account_id", $accountId)
            ->where("user_id", auth()->id())
            ->get();

        // ── Budget categories scoped to this account ────────────────────────
        // BudgetCategory has no AccountScope so we filter manually here.
        $budgetCategories = BudgetCategory::where(function ($q) use (
            $accountId,
        ) {
            $q->where("account_id", $accountId)->orWhereNull("account_id");
        })->get();

        // ── Cash-flow / revenue for affordability insight ───────────────────
        $monthlyRevenue = Order::where("account_id", $accountId)
            ->whereMonth("created_at", now()->month)
            ->whereYear("created_at", now()->year)
            ->sum("total");

        $monthlyExpenses = Expense::where("account_id", $accountId)
            ->whereMonth("expense_date", now()->month)
            ->whereYear("expense_date", now()->year)
            ->sum("amount");

        $cashFlow = $monthlyRevenue - $monthlyExpenses;
        $growthData = $this->getGrowthData($accountId);

        return view(
            "budgets.index",
            compact(
                "budgets",
                "budgetCategories",
                "expenses",
                "growthData",
                "monthlyRevenue",
                "monthlyExpenses",
                "cashFlow",
            ),
        );
    }

    private function getGrowthData($accountId): array
    {
        $budgets = Budget::where("account_id", $accountId)
            ->where("user_id", auth()->id())
            ->orderBy("start_date")
            ->get(["start_date", "amount"]);

        $growthData = ["dates" => [], "values" => []];

        foreach ($budgets as $budget) {
            $growthData["dates"][] = Carbon::parse($budget->start_date)->format(
                "M d",
            );
            $growthData["values"][] = (float) $budget->amount;
        }

        return $growthData;
    }

    public function create()
    {
        $accountId = auth()->user()->account_id;
        $budgetCategories = BudgetCategory::where(function ($q) use (
            $accountId,
        ) {
            $q->where("account_id", $accountId)->orWhereNull("account_id");
        })->get();

        return view("budgets.create", compact("budgetCategories"));
    }

    public function store(Request $request)
    {
        $request->validate([
            "budget_category_id" => "required|exists:budget_categories,id",
            "amount" => "required|numeric|min:0.01",
            "start_date" => "required|date",
            "end_date" => "required|date|after:start_date",
        ]);

        try {
            Budget::create([
                "user_id" => auth()->id(),
                "account_id" => auth()->user()->account_id,
                "category_id" => $request->budget_category_id,
                "amount" => $request->amount,
                "start_date" => $request->start_date,
                "end_date" => $request->end_date,
            ]);

            return redirect()
                ->route("budgets.index")
                ->with("success", "Budget created successfully.");
        } catch (\Exception $e) {
            \Log::error("Error saving budget: " . $e->getMessage());
            return redirect()
                ->back()
                ->with("error", "Failed to create budget. Please try again.");
        }
    }

    public function destroy(Budget $budget)
    {
        // Ensure the budget belongs to this account
        if ($budget->account_id !== auth()->user()->account_id) {
            abort(403);
        }

        $budget->delete();

        return redirect()
            ->route("budgets.index")
            ->with("success", "Budget deleted successfully.");
    }
}
