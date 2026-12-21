<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Room Kharcha' }}</title>

    <meta name="description" content="Roommates ke shared kharche aur settlement ka hisaab.">
    <meta name="theme-color" content="#059669">
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" href="/icons/icon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-zinc-100 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">
    <header class="border-b border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <div class="mx-auto flex w-full max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                <a href="{{ route('expenses.index') }}" class="text-base font-bold">💸 Room Kharcha</a>

                <nav class="flex flex-wrap items-center gap-1 text-sm">
                    @foreach ([['expenses.*', 'expenses.index', 'Kharche'], ['settlements.*', 'settlements.index', 'Settlement'], ['reports.*', 'reports.index', 'Report']] as [$pattern, $routeName, $label])
                        <a href="{{ route($routeName) }}"
                            class="rounded-lg px-3 py-1.5 font-medium transition {{ request()->routeIs($pattern) ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800' }}">
                            {{ $label }}
                        </a>
                    @endforeach

                    @if (auth()->user()->isSuperAdmin())
                        @foreach ([['admin.users.*', 'admin.users.index', 'Users'], ['admin.audit-logs.*', 'admin.audit-logs.index', 'Audit Log']] as [$pattern, $routeName, $label])
                            <a href="{{ route($routeName) }}"
                                class="rounded-lg px-3 py-1.5 font-medium transition {{ request()->routeIs($pattern) ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    @endif
                </nav>
            </div>

            <div class="flex items-center gap-3 text-sm">
                <div class="text-right leading-tight">
                    <p class="font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ auth()->user()->role->label() }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="cursor-pointer rounded-lg border border-zinc-300 px-3 py-1.5 text-xs font-semibold transition hover:bg-zinc-100 dark:border-zinc-700 dark:hover:bg-zinc-800">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-5xl px-4 py-8 sm:px-6">
        @if (session('status'))
            <div
                class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js');
            });
        }
    </script>
</body>

</html>
