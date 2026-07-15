<?php
namespace app\Http\Controllers;

use app\Models\Expense;
use app\Models\ExpenseCategory;
use app\Models\Budget;
use app\Models\Order;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function __construct()
    {
        $this->middleware("auth");
    }

    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;

        // ── Base query ───────────────────────────────────────────────────────
        $query = Expense::with(["category", "budget.category"])
            ->where("account_id", $accountId)
            ->where("user_id", auth()->id());

        // ── Filters ──────────────────────────────────────────────────────────
        if ($request->filled("expense_category_id")) {
            $query->where("category_id", $request->expense_category_id);
        }
        if ($request->filled("budget_id")) {
            $query->where("budget_id", $request->budget_id);
        }
        if ($request->filled("date_from")) {
            $query->whereDate("expense_date", ">=", $request->date_from);
        }
        if ($request->filled("date_to")) {
            $query->whereDate("expense_date", "<=", $request->date_to);
        }

        $expenses = $query->orderBy("expense_date", "desc")->paginate(15);

        // ── Categories & budgets for modals ──────────────────────────────────
        $expenseCategories = ExpenseCategory::where(
            "account_id",
            $accountId,
        )->get();

        $budgets = Budget::with("category")
            ->where("account_id", $accountId)
            ->where("user_id", auth()->id())
            ->whereDate("end_date", ">=", now()) // only active/future budgets
            ->orderBy("end_date")
            ->get();

        // ── Category breakdown for doughnut chart ────────────────────────────
        $allExpenses = Expense::selectRaw("SUM(amount) as total, category_id")
            ->where("account_id", $accountId)
            ->groupBy("category_id")
            ->with("category")
            ->get();

        $expenseCategoryNames = $allExpenses->pluck("category.name");
        $expenseTotals = $allExpenses->pluck("total");

        // ── Trend data (last 30 days) ─────────────────────────────────────────
        $expenseTrendsData = Expense::selectRaw(
            "DATE(expense_date) as date, SUM(amount) as total",
        )
            ->where("account_id", $accountId)
            ->whereDate("expense_date", ">=", now()->subDays(30))
            ->groupBy("date")
            ->orderBy("date")
            ->get();

        // ── Monthly cash flow insight ─────────────────────────────────────────
        $monthlyRevenue = Order::where("account_id", $accountId)
            ->whereMonth("created_at", now()->month)
            ->whereYear("created_at", now()->year)
            ->sum("total");

        $thisMonthExpenses = Expense::where("account_id", $accountId)
            ->whereMonth("expense_date", now()->month)
            ->whereYear("expense_date", now()->year)
            ->sum("amount");

        $cashFlow = $monthlyRevenue - $thisMonthExpenses;

        return view(
            "expenses.index",
            compact(
                "expenses",
                "expenseCategories",
                "expenseCategoryNames",
                "expenseTotals",
                "expenseTrendsData",
                "accountId",
                "budgets",
                "monthlyRevenue",
                "thisMonthExpenses",
                "cashFlow",
            ),
        );
    }

    public function create()
    {
        $accountId = auth()->user()->account_id;
        $expenseCategories = ExpenseCategory::where(
            "account_id",
            $accountId,
        )->get();
        $budgets = Budget::with("category")
            ->where("account_id", $accountId)
            ->where("user_id", auth()->id())
            ->whereDate("end_date", ">=", now())
            ->get();

        return view(
            "expenses.create",
            compact("expenseCategories", "accountId", "budgets"),
        );
    }

    public function store(Request $request)
    {
        $accountId = auth()->user()->account_id;

        $request->validate([
            "expense_category_id" => "required|exists:expense_categories,id",
            "amount" => "required|numeric|min:0.01",
            "expense_date" => "required|date",
            "description" => "nullable|string|max:500",
            "attachment" => "nullable|file|mimes:jpg,jpeg,png,pdf|max:2048",
            "budget_id" => "nullable|exists:budgets,id",
        ]);

        $attachment = $request->file("attachment")
            ? $request->file("attachment")->store("attachments")
            : null;

        Expense::create([
            "account_id" => $accountId,
            "user_id" => auth()->id(),
            "category_id" => $request->expense_category_id,
            "budget_id" => $request->budget_id ?: null,
            "amount" => $request->amount,
            "expense_date" => $request->expense_date,
            "description" => $request->description,
            "attachment" => $attachment,
        ]);

        return redirect()
            ->route("expenses.index")
            ->with("success", "Expense added successfully.");
    }

    public function destroy($id)
    {
        $expense = Expense::where("id", $id)
            ->where("account_id", auth()->user()->account_id)
            ->firstOrFail();

        $expense->delete();

        return response()->json(
            ["message" => "Expense deleted successfully."],
            200,
        );
    }
}
