@extends('layouts.app', ['title' => 'Audit Log — Room Kharcha'])

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">🗂️ Audit Log</h1>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">App mein hone wale har kaam ka record.</p>
        </div>

        <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="flex items-center gap-2">
            <select name="action" onchange="this.form.submit()"
                class="rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-zinc-700 dark:bg-zinc-800">
                <option value="">Sab actions</option>
                @foreach ($actions as $actionOption)
                    <option value="{{ $actionOption }}" @selected($action === $actionOption)>{{ $actionOption }}
                    </option>
                @endforeach
            </select>
            <noscript>
                <button type="submit"
                    class="rounded-lg border border-zinc-300 px-3 py-2 text-sm font-semibold dark:border-zinc-700">
                    Filter
                </button>
            </noscript>
        </form>
    </div>

    <section class="mt-6 overflow-x-auto rounded-2xl border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <table class="w-full text-left text-sm">
            <thead
                class="border-b border-zinc-200 text-xs uppercase tracking-wide text-zinc-500 dark:border-zinc-800 dark:text-zinc-400">
                <tr>
                    <th class="px-4 py-3">Samay</th>
                    <th class="px-4 py-3">Kisne kiya</th>
                    <th class="px-4 py-3">Action</th>
                    <th class="px-4 py-3">Kya hua</th>
                    <th class="px-4 py-3">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                @forelse ($logs as $log)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            {{ $log->created_at->format('d M Y, h:i A') }}
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $log->user->name ?? 'System / Guest' }}</td>
                        <td class="px-4 py-3">
                            <span
                                class="rounded-full bg-zinc-100 px-2.5 py-0.5 font-mono text-xs text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $log->description }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            {{ $log->ip_address ?? '—' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-zinc-500 dark:text-zinc-400">
                            Koi audit log entry nahi mili.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <div class="mt-4">{{ $logs->links() }}</div>
@endsection
