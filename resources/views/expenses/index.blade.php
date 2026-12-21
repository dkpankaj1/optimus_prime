@use('App\ExpenseCategory')
@extends('layouts.app', ['title' => 'Kharche — Room Kharcha'])

@section('content')
    <header class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">💸 Kharche</h1>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                Room ke shared kharche — jo bhi add karo, sab members ko dikhta hai.
            </p>
        </div>

        <nav class="flex items-center gap-2" aria-label="Month navigation">
            <a href="{{ route('expenses.index', ['month' => $month->copy()->subMonth()->format('Y-m')]) }}"
                class="rounded-lg border border-zinc-300 px-3 py-1.5 text-sm font-medium transition hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800"
                aria-label="Previous month">
                ←
            </a>
            <span class="min-w-32 text-center text-sm font-semibold">{{ $month->format('F Y') }}</span>
            <a href="{{ route('expenses.index', ['month' => $month->copy()->addMonth()->format('Y-m')]) }}"
                class="rounded-lg border border-zinc-300 px-3 py-1.5 text-sm font-medium transition hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800"
                aria-label="Next month">
                →
            </a>
        </nav>
    </header>

    {{-- Summary --}}
    <section class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
        <div class="rounded-2xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Is mahine ka total</p>
            <p class="mt-1 text-3xl font-bold tabular-nums">₹{{ number_format($total, 2) }}</p>
        </div>
        <div class="rounded-2xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Kitne kharche</p>
            <p class="mt-1 text-3xl font-bold tabular-nums">{{ $expenses->count() }}</p>
        </div>
        <div class="rounded-2xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Sabse zyada kahan</p>
            @if ($categoryTotals->isEmpty())
                <p class="mt-1 text-2xl font-bold text-zinc-400 dark:text-zinc-600">—</p>
            @else
                <p class="mt-1 truncate text-2xl font-bold">
                    {{ ExpenseCategory::from($categoryTotals->keys()->first())->label() }}
                </p>
            @endif
        </div>
    </section>

    {{-- Add expense --}}
    <section class="mt-6 rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
        <h2 class="text-sm font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Naya kharcha add
            karo</h2>

        <form method="POST" action="{{ route('expenses.store') }}" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
            @csrf
            <div class="sm:col-span-2">
                <label for="description" class="text-sm font-medium">Kharcha ka naam</label>
                <input id="description" name="description" type="text" value="{{ old('description') }}" required
                    maxlength="255" placeholder="jaise: Chai + samosa"
                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-zinc-700 dark:bg-zinc-800">
                @error('description')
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
                <label for="category" class="text-sm font-medium">Category</label>
                <select id="category" name="category" required
                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-zinc-700 dark:bg-zinc-800">
                    @foreach ($categories as $category)
                        <option value="{{ $category->value }}" @selected(old('category') === $category->value)>
                            {{ $category->label() }}
                        </option>
                    @endforeach
                </select>
                @error('category')
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="spent_on" class="text-sm font-medium">Kis din</label>
                <input id="spent_on" name="spent_on" type="date" value="{{ old('spent_on', now()->format('Y-m-d')) }}"
                    required
                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-zinc-700 dark:bg-zinc-800">
                @error('spent_on')
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="paid_by_id" class="text-sm font-medium">Kisne pay kiya</label>
                <select id="paid_by_id" name="paid_by_id" required
                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-zinc-700 dark:bg-zinc-800">
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}" @selected((int) old('paid_by_id', auth()->id()) === $member->id)>
                            {{ $member->name }}
                        </option>
                    @endforeach
                </select>
                @error('paid_by_id')
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <button type="submit"
                    class="w-full cursor-pointer rounded-lg bg-emerald-600 px-4 py-2 text-sm font-bold text-white shadow-lg shadow-emerald-600/30 transition hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 active:scale-[0.98] dark:focus:ring-offset-zinc-900">
                    Kharcha add karo
                </button>
            </div>
        </form>
    </section>

    {{-- Category breakdown --}}
    @if ($categoryTotals->isNotEmpty())
        <section class="mt-6 rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">
                Category ke hisaab se
            </h2>

            <ul class="mt-4 space-y-3">
                @foreach ($categoryTotals as $categoryValue => $categoryTotal)
                    @php
                        $share = $total > 0 ? (int) round(($categoryTotal / $total) * 100) : 0;
                    @endphp
                    <li>
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium">{{ ExpenseCategory::from($categoryValue)->label() }}</span>
                            <span class="text-zinc-500 dark:text-zinc-400">₹{{ number_format($categoryTotal, 2) }}
                                ·
                                {{ $share }}%</span>
                        </div>
                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-800">
                            <div class="h-full rounded-full bg-emerald-500 transition-all duration-500"
                                style="width: {{ $share }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- Expense list --}}
    <section class="mt-6 rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
        <h2 class="text-sm font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">
            {{ $month->format('F Y') }} ke kharche
        </h2>

        @if ($expenses->isEmpty())
            <p class="mt-3 text-sm text-zinc-500 dark:text-zinc-400">
                Is mahine koi kharcha nahi hai — upar se add karo.
            </p>
        @else
            <ul class="mt-3 divide-y divide-zinc-200 dark:divide-zinc-800">
                @foreach ($expenses as $expense)
                    <li class="flex items-center justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium">{{ $expense->description }}</p>
                            <p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">
                                {{ $expense->category->label() }} · {{ $expense->spent_on->format('d M Y') }}
                                @if ($expense->paidBy)
                                    · {{ $expense->paidBy->name }} ne pay kiya
                                @endif
                            </p>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            <span class="text-sm font-bold tabular-nums">
                                ₹{{ number_format((float) $expense->amount, 2) }}
                            </span>
                            @if (auth()->user()->isSuperAdmin() || auth()->id() === $expense->user_id)
                                <form method="POST" action="{{ route('expenses.destroy', $expense) }}">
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
