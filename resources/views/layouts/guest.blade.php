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

<body
    class="flex min-h-screen items-center justify-center bg-zinc-100 p-6 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">
    <main class="w-full max-w-md">
        <div class="text-center">
            <h1 class="text-2xl font-bold">💸 Room Kharcha</h1>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                Room ke shared kharche track karo aur hisaab barabar karo.
            </p>
        </div>

        <div
            class="mt-6 rounded-2xl border border-zinc-200 bg-white p-6 shadow-xl dark:border-zinc-800 dark:bg-zinc-900">
            @yield('content')
        </div>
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
