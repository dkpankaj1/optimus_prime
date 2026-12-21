@extends('layouts.app', ['title' => 'User Edit — Room Kharcha'])

@section('content')
    <div class="mx-auto w-full max-w-xl">
        <h1 class="text-2xl font-bold">✏️ User Edit</h1>
        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ $user->name }} ({{ $user->email }})</p>

        <section class="mt-6 rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
            @include('admin.users._form', [
                'action' => route('admin.users.update', $user),
                'method' => 'PUT',
                'submitLabel' => 'Save karo',
            ])
        </section>
    </div>
@endsection
