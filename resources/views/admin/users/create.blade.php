@extends('layouts.app', ['title' => 'Naya User — Room Kharcha'])

@section('content')
    <div class="mx-auto w-full max-w-xl">
        <h1 class="text-2xl font-bold">➕ Naya User</h1>
        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Naya member banao aur role assign karo.</p>

        <section class="mt-6 rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
            @include('admin.users._form', [
                'action' => route('admin.users.store'),
                'method' => 'POST',
                'submitLabel' => 'User banao',
            ])
        </section>
    </div>
@endsection
