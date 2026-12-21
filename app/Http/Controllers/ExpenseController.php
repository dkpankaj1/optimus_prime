<?php

namespace App\Http\Controllers;

use App\ExpenseCategory;
use App\Models\Expense;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $month = $this->resolveMonth($request->query('month'));

        $expenses = Expense::query()
            ->with(['paidBy', 'creator'])
            ->whereBetween('spent_on', [
                $month->copy()->startOfMonth(),
                $month->copy()->endOfMonth(),
            ])
            ->orderByDesc('spent_on')
            ->orderByDesc('id')
            ->get();

        $total = (float) $expenses->sum(fn (Expense $expense): float => (float) $expense->amount);

        $categoryTotals = $expenses
            ->groupBy(fn (Expense $expense): string => $expense->category->value)
            ->map(fn (Collection $group): float => (float) $group->sum(fn (Expense $expense): float => (float) $expense->amount))
            ->sortDesc();

        return view('expenses.index', [
            'month' => $month,
            'expenses' => $expenses,
            'total' => $total,
            'categoryTotals' => $categoryTotals,
            'categories' => ExpenseCategory::cases(),
            'members' => User::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
            'category' => ['required', Rule::enum(ExpenseCategory::class)],
            'spent_on' => ['required', 'date'],
            'paid_by_id' => ['required', 'integer', Rule::exists(User::class, 'id')],
        ]);

        $expense = Expense::query()->create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);

        AuditLogger::log(
            'expense.created',
            "Naya kharcha add kiya: '{$expense->description}' (₹{$expense->amount})",
            $expense,
            ['amount' => $expense->amount, 'category' => $expense->category->value, 'paid_by_id' => $expense->paid_by_id],
        );

        return to_route('expenses.index', [
            'month' => Carbon::parse($validated['spent_on'])->format('Y-m'),
        ])->with('status', 'Kharcha add ho gaya.');
    }

    public function destroy(Request $request, Expense $expense): RedirectResponse
    {
        $this->authorize('delete', $expense);

        $month = $expense->spent_on->format('Y-m');

        AuditLogger::log(
            'expense.deleted',
            "Kharcha delete kiya: '{$expense->description}' (₹{$expense->amount})",
            $expense,
            ['amount' => $expense->amount, 'category' => $expense->category->value],
        );

        $expense->delete();

        return to_route('expenses.index', ['month' => $month])
            ->with('status', 'Kharcha delete ho gaya.');
    }

    /**
     * Resolve the requested month, falling back to the current month.
     */
    private function resolveMonth(mixed $value): Carbon
    {
        if (is_string($value) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $value) === 1) {
            return Carbon::createFromFormat('!Y-m', $value)->startOfMonth();
        }

        return now()->startOfMonth();
    }
}
