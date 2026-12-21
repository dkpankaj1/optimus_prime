@extends('layouts.app', ['title' => 'Settlement — Room Kharcha'])

@section('content')
    <h1 class="text-2xl font-bold">🤝 Settlement</h1>
    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
        Saare kharche sab members mein barabar share hote hain — neeche dikhta hai kaun kitna owe karta hai aur kisko
        kitna milega.
    </p>

    {{-- Balances --}}
    <section class="mt-6 overflow-x-auto rounded-2xl border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <table class="w-full text-left text-sm">
            <thead
                class="border-b border-zinc-200 text-xs uppercase tracking-wide text-zinc-500 dark:border-zinc-800 dark:text-zinc-400">
                <tr>
                    <th class="px-4 py-3">Member</th>
                    <th class="px-4 py-3 text-right">Diya</th>
                    <th class="px-4 py-3 text-right">Barabar hissa</th>
                    <th class="px-4 py-3 text-right">Settlement (diya / mila)</th>
                    <th class="px-4 py-3 text-right">Bacha hua</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                @foreach ($balances as $row)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $row['user']->name }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">₹{{ number_format($row['paid'], 2) }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">₹{{ number_format($row['fair_share'], 2) }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums text-zinc-500 dark:text-zinc-400">
                            ₹{{ number_format($row['sent'], 2) }} / ₹{{ number_format($row['received'], 2) }}
                        </td>
                        <td
                            class="whitespace-nowrap px-4 py-3 text-right font-bold tabular-nums {{ $row['balance'] > 0 ? 'text-emerald-600 dark:text-emerald-400' : ($row['balance'] < 0 ? 'text-red-600 dark:text-red-400' : 'text-zinc-500 dark:text-zinc-400') }}">
                            @if ($row['balance'] > 0)
                                milega ₹{{ number_format($row['balance'], 2) }}
                            @elseif ($row['balance'] < 0)
                                dena hai ₹{{ number_format(abs($row['balance']), 2) }}
                            @else
                                barabar ✓
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    {{-- Record settlement --}}
    <section class="mt-6 rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
        <h2 class="text-sm font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">
            Settlement record karo
        </h2>

        <form method="POST" action="{{ route('settlements.store') }}" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
            @csrf

            <div>
                <label for="from_user_id" class="text-sm font-medium">Jisne paisa diya</label>
                <select id="from_user_id" name="from_user_id" required
                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-zinc-700 dark:bg-zinc-800">
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}" @selected((int) old('from_user_id') === $member->id)>
                            {{ $member->name }}
                        </option>
                    @endforeach
                </select>
                @error('from_user_id')
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="to_user_id" class="text-sm font-medium">Jise paisa mila</label>
                <select id="to_user_id" name="to_user_id" required
                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-zinc-700 dark:bg-zinc-800">
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}" @selected((int) old('to_user_id') === $member->id)>
                            {{ $member->name }}
                        </option>
                    @endforeach
                </select>
                @error('to_user_id')
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="amount" class="text-sm font-medium">Kitna (₹)</label>
                <input id="amount" name="amount" type="number" step="0.01" min="0.01"
                    value="{{ old('amount') }}" required
                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-zinc-700 dark:bg-zinc-800">
                @error('amount')
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="note" class="text-sm font-medium">Note (optional)</label>
                <input id="note" name="note" type="text" value="{{ old('note') }}" maxlength="255"
                    placeholder="jaise: UPI se diya"
                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-zinc-700 dark:bg-zinc-800">
                @error('note')
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <button type="submit"
                    class="w-full cursor-pointer rounded-lg bg-emerald-600 px-4 py-2 text-sm font-bold text-white shadow-lg shadow-emerald-600/30 transition hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 active:scale-[0.98] dark:focus:ring-offset-zinc-900">
                    Settlement save karo
                </button>
            </div>
        </form>
    </section>

    {{-- History --}}
    <section class="mt-6 rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
        <h2 class="text-sm font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Purane settlements</h2>

        @if ($settlements->isEmpty())
            <p class="mt-3 text-sm text-zinc-500 dark:text-zinc-400">
                Abhi tak koi settlement record nahi hua.
            </p>
        @else
            <ul class="mt-3 divide-y divide-zinc-200 dark:divide-zinc-800">
                @foreach ($settlements as $settlement)
                    <li class="flex items-center justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium">
                                {{ $settlement->fromUser->name ?? 'User delete ho gaya' }}
                                →
                                {{ $settlement->toUser->name ?? 'User delete ho gaya' }}
                            </p>
                            <p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">
                                {{ $settlement->created_at->format('d M Y, h:i A') }}
                                @if ($settlement->note)
                                    · {{ $settlement->note }}
                                @endif
                            </p>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            <span class="text-sm font-bold tabular-nums">
                                ₹{{ number_format((float) $settlement->amount, 2) }}
                            </span>
                            @if (auth()->user()->isSuperAdmin() || auth()->id() === $settlement->recorded_by_id)
                                <form method="POST" action="{{ route('settlements.destroy', $settlement) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="cursor-pointer rounded-md px-2 py-1 text-xs font-semibold text-red-600 transition hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10">
                                        Hatao
                                    </button>
                                </form>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
