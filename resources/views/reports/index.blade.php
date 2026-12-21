@use('App\ExpenseCategory')
@extends('layouts.app', ['title' => 'Report — Room Kharcha'])

@section('content')
    <header class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">📊 Mahine ka Report</h1>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Mahine ka poora hisaab ek jagah.</p>
        </div>

        <nav class="flex items-center gap-2" aria-label="Month navigation">
            <a href="{{ route('reports.index', ['month' => $month->copy()->subMonth()->format('Y-m')]) }}"
                class="rounded-lg border border-zinc-300 px-3 py-1.5 text-sm font-medium transition hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800"
                aria-label="Previous month">
                ←
            </a>
            <span class="min-w-32 text-center text-sm font-semibold">{{ $month->format('F Y') }}</span>
            <a href="{{ route('reports.index', ['month' => $month->copy()->addMonth()->format('Y-m')]) }}"
                class="rounded-lg border border-zinc-300 px-3 py-1.5 text-sm font-medium transition hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800"
                aria-label="Next month">
                →
            </a>
        </nav>
    </header>

    {{-- Summary --}}
    <section class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
        <div class="rounded-2xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Total kharcha</p>
            <p class="mt-1 text-3xl font-bold tabular-nums">₹{{ number_format($total, 2) }}</p>
            @if ($previousTotal > 0)
                @php
                    $delta = (($total - $previousTotal) / $previousTotal) * 100;
                @endphp
                <p
                    class="mt-1 text-xs font-medium {{ $delta > 0 ? 'text-red-600 dark:text-red-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                    {{ $delta > 0 ? '▲' : '▼' }} {{ number_format(abs($delta), 1) }}% vs
                    {{ $month->copy()->subMonth()->format('M Y') }}
                </p>
            @endif
        </div>

        <div class="rounded-2xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Kitne kharche</p>
            <p class="mt-1 text-3xl font-bold tabular-nums">{{ $count }}</p>
            <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                Average ₹{{ number_format($average, 2) }} har kharcha
            </p>
        </div>

        <div class="rounded-2xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-medium uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Sabse bada kharcha</p>
            @if ($topExpenses->isEmpty())
                <p class="mt-1 text-2xl font-bold text-zinc-400 dark:text-zinc-600">—</p>
            @else
                <p class="mt-1 text-2xl font-bold tabular-nums">
                    ₹{{ number_format((float) $topExpenses->first()->amount, 2) }}
                </p>
                <p class="mt-1 truncate text-xs text-zinc-500 dark:text-zinc-400">
                    {{ $topExpenses->first()->description }}
                </p>
            @endif
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- By category --}}
        <section class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Category ke
                hisaab se</h2>

            @if ($categoryTotals->isEmpty())
                <p class="mt-3 text-sm text-zinc-500 dark:text-zinc-400">Is mahine koi kharcha nahi hai.</p>
            @else
                <ul class="mt-4 space-y-3">
                    @foreach ($categoryTotals as $categoryValue => $categoryTotal)
                        @php
                            $share = $total > 0 ? (int) round(($categoryTotal / $total) * 100) : 0;
                        @endphp
                        <li>
                            <div class="flex items-center justify-between text-sm">
                                <span class="font-medium">{{ ExpenseCategory::from($categoryValue)->label() }}</span>
                                <span class="text-zinc-500 dark:text-zinc-400">
                                    ₹{{ number_format($categoryTotal, 2) }} · {{ $share }}%
                                </span>
                            </div>
                            <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-800">
                                <div class="h-full rounded-full bg-emerald-500 transition-all duration-500"
                                    style="width: {{ $share }}%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- By member --}}
        <section class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Kisne kitna
                pay kiya
            </h2>

            @if ($paidByMember->isEmpty())
                <p class="mt-3 text-sm text-zinc-500 dark:text-zinc-400">Koi data nahi.</p>
            @else
                <ul class="mt-4 space-y-3">
                    @foreach ($paidByMember as $memberName => $memberTotal)
                        @php
                            $share = $total > 0 ? (int) round(($memberTotal / $total) * 100) : 0;
                        @endphp
                        <li>
                            <div class="flex items-center justify-between text-sm">
                                <span class="font-medium">{{ $memberName }}</span>
                                <span class="text-zinc-500 dark:text-zinc-400">
                                    ₹{{ number_format($memberTotal, 2) }} · {{ $share }}%
                                </span>
                            </div>
                            <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-800">
                                <div class="h-full rounded-full bg-sky-500 transition-all duration-500"
                                    style="width: {{ $share }}%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    {{-- Top expenses --}}
    <section class="mt-6 rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
        <h2 class="text-sm font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-400">
            Top 5 kharche — {{ $month->format('F Y') }}
        </h2>

        @if ($topExpenses->isEmpty())
            <p class="mt-3 text-sm text-zinc-500 dark:text-zinc-400">Koi kharcha nahi.</p>
        @else
            <ul class="mt-3 divide-y divide-zinc-200 dark:divide-zinc-800">
                @foreach ($topExpenses as $expense)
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
                        <span class="shrink-0 text-sm font-bold tabular-nums">
                            ₹{{ number_format((float) $expense->amount, 2) }}
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
