<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Settlement;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettlementController extends Controller
{
    public function index(): View
    {
        return view('settlements.index', [
            'balances' => $this->balances(),
            'settlements' => Settlement::query()
                ->with(['fromUser', 'toUser', 'recordedBy'])
                ->latest('id')
                ->get(),
            'members' => User::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'from_user_id' => ['required', 'integer', Rule::exists(User::class, 'id')],
            'to_user_id' => ['required', 'integer', Rule::exists(User::class, 'id'), 'different:from_user_id'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $settlement = Settlement::query()->create([
            ...$validated,
            'recorded_by_id' => $request->user()->id,
        ]);

        AuditLogger::log(
            'settlement.recorded',
            "Settlement record kiya: {$settlement->fromUser->name} → {$settlement->toUser->name} (₹{$settlement->amount})",
            $settlement,
            ['amount' => $settlement->amount, 'from_user_id' => $settlement->from_user_id, 'to_user_id' => $settlement->to_user_id],
        );

        return to_route('settlements.index')->with('status', 'Settlement save ho gaya.');
    }

    public function destroy(Settlement $settlement): RedirectResponse
    {
        $this->authorize('delete', $settlement);

        $settlement->load(['fromUser', 'toUser']);

        AuditLogger::log(
            'settlement.deleted',
            "Settlement delete kiya: {$settlement->fromUser->name} → {$settlement->toUser->name} (₹{$settlement->amount})",
            $settlement,
            ['amount' => $settlement->amount],
        );

        $settlement->delete();

        return to_route('settlements.index')->with('status', 'Settlement delete ho gaya.');
    }

    /**
     * Net balance per member: paid - fair share + settlements sent - settlements received.
     *
     * @return Collection<int, array{user: User, paid: float, fair_share: float, sent: float, received: float, balance: float}>
     */
    private function balances(): Collection
    {
        $users = User::query()->orderBy('name')->get();
        $memberCount = max($users->count(), 1);

        $fairShare = round((float) Expense::query()->sum('amount') / $memberCount, 2);

        $paidByUser = Expense::query()
            ->whereNotNull('paid_by_id')
            ->selectRaw('paid_by_id, SUM(amount) as total')
            ->groupBy('paid_by_id')
            ->pluck('total', 'paid_by_id');

        $settlementsSent = Settlement::query()
            ->selectRaw('from_user_id, SUM(amount) as total')
            ->groupBy('from_user_id')
            ->pluck('total', 'from_user_id');

        $settlementsReceived = Settlement::query()
            ->selectRaw('to_user_id, SUM(amount) as total')
            ->groupBy('to_user_id')
            ->pluck('total', 'to_user_id');

        return $users->map(function (User $user) use ($fairShare, $paidByUser, $settlementsSent, $settlementsReceived): array {
            $paid = (float) ($paidByUser[$user->id] ?? 0);
            $sent = (float) ($settlementsSent[$user->id] ?? 0);
            $received = (float) ($settlementsReceived[$user->id] ?? 0);

            return [
                'user' => $user,
                'paid' => $paid,
                'fair_share' => $fairShare,
                'sent' => $sent,
                'received' => $received,
                'balance' => round($paid - $fairShare + $sent - $received, 2),
            ];
        });
    }
}
