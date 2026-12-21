<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::query()->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'roles' => UserRole::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
        ]);

        $user = User::query()->create($validated);

        AuditLogger::log('user.created', "Naya user banaya: {$user->email} ({$user->role->label()})", $user);

        return to_route('admin.users.index')->with('status', "User {$user->name} ban gaya.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user,
            'roles' => UserRole::cases(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::enum(UserRole::class)],
            'password' => ['nullable', 'string', Password::min(8), 'confirmed'],
        ]);

        if ($user->is($request->user()) && $validated['role'] !== $user->role->value) {
            throw ValidationException::withMessages([
                'role' => 'Aap apna role khud nahi badal sakte.',
            ]);
        }

        if (($validated['password'] ?? null) === null) {
            unset($validated['password']);
        }

        $user->update($validated);

        AuditLogger::log('user.updated', "User update kiya: {$user->email}", $user, ['role' => $user->role->value]);

        return to_route('admin.users.index')->with('status', "User {$user->name} update ho gaya.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            throw ValidationException::withMessages([
                'user' => 'Aap apna account khud delete nahi kar sakte.',
            ]);
        }

        $email = $user->email;

        $user->delete();

        AuditLogger::log('user.deleted', "User delete kiya: {$email}");

        return to_route('admin.users.index')->with('status', "User {$email} delete ho gaya.");
    }
}
