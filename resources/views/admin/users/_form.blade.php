@php
    $editing = isset($user);
@endphp

<form method="POST" action="{{ $action }}" class="space-y-4">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="name" class="text-sm font-medium">Naam</label>
        <input id="name" name="name" type="text" value="{{ old('name', $user->name ?? '') }}" required
            maxlength="255"
            class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-zinc-700 dark:bg-zinc-800">
        @error('name')
            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="text-sm font-medium">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $user->email ?? '') }}" required
            class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-zinc-700 dark:bg-zinc-800">
        @error('email')
            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="role" class="text-sm font-medium">Role</label>
        <select id="role" name="role" required
            class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-zinc-700 dark:bg-zinc-800">
            @foreach ($roles as $role)
                <option value="{{ $role->value }}" @selected(old('role', $user->role->value ?? 'user') === $role->value)>
                    {{ $role->label() }}
                </option>
            @endforeach
        </select>
        @error('role')
            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password" class="text-sm font-medium">
            Password {{ $editing ? '(optional)' : '' }}
        </label>
        <input id="password" name="password" type="password" @required(!$editing)
            class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-zinc-700 dark:bg-zinc-800">
        <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
            {{ $editing ? 'Blank chhodo toh password wahi rahega.' : 'Kam se kam 8 characters.' }}
        </p>
        @error('password')
            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password_confirmation" class="text-sm font-medium">Password dobara likho</label>
        <input id="password_confirmation" name="password_confirmation" type="password" @required(!$editing)
            class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-zinc-700 dark:bg-zinc-800">
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit"
            class="cursor-pointer rounded-lg bg-emerald-600 px-4 py-2 text-sm font-bold text-white shadow-lg shadow-emerald-600/30 transition hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 active:scale-[0.98] dark:focus:ring-offset-zinc-900">
            {{ $submitLabel }}
        </button>
        <a href="{{ route('admin.users.index') }}"
            class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-semibold transition hover:bg-zinc-100 dark:border-zinc-700 dark:hover:bg-zinc-800">
            Cancel
        </a>
    </div>
</form>
