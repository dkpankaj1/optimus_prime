<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $month = $this->resolveMonth($request->query('month'));
        $previousMonth = $month->copy()->subMonth();

        $expenses = Expense::query()
            ->with('paidBy')
            ->whereBetween('spent_on', [
                $month->copy()->startOfMonth(),
                $month->copy()->endOfMonth(),
            ])
            ->orderByDesc('spent_on')
            ->orderByDesc('id')
            ->get();

        $total = (float) $expenses->sum(fn (Expense $expense): float => (float) $expense->amount);

        $previousTotal = (float) Expense::query()
            ->whereBetween('spent_on', [
                $previousMonth->copy()->startOfMonth(),
                $previousMonth->copy()->endOfMonth(),
            ])
            ->sum('amount');

        $categoryTotals = $expenses
            ->groupBy(fn (Expense $expense): string => $expense->category->value)
            ->map(fn (Collection $group): float => (float) $group->sum(fn (Expense $expense): float => (float) $expense->amount))
            ->sortDesc();

        $paidByMember = $expenses
            ->filter(fn (Expense $expense): bool => $expense->paidBy !== null)
            ->groupBy(fn (Expense $expense): string => $expense->paidBy->name)
            ->map(fn (Collection $group): float => (float) $group->sum(fn (Expense $expense): float => (float) $expense->amount))
            ->sortDesc();

        $topExpenses = $expenses
            ->sortByDesc(fn (Expense $expense): float => (float) $expense->amount)
            ->take(5);

        return view('reports.index', [
            'month' => $month,
            'total' => $total,
            'count' => $expenses->count(),
            'average' => $expenses->isEmpty() ? 0.0 : round($total / $expenses->count(), 2),
            'previousTotal' => $previousTotal,
            'categoryTotals' => $categoryTotals,
            'paidByMember' => $paidByMember,
            'topExpenses' => $topExpenses,
        ]);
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
