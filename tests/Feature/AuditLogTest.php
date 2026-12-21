<?php

use App\ExpenseCategory;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('creating an expense writes an audit log entry', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('expenses.store'), [
        'description' => 'Chai',
        'amount' => 20,
        'category' => ExpenseCategory::Food->value,
        'spent_on' => '2026-12-10',
        'paid_by_id' => $user->id,
    ]);

    $log = AuditLog::query()->where('action', 'expense.created')->first();

    expect($log)->not->toBeNull()
        ->and($log->user_id)->toBe($user->id)
        ->and($log->description)->toContain('Chai')
        ->and($log->ip_address)->not->toBeNull();
});

test('only super admins can view audit logs', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.audit-logs.index'))
        ->assertForbidden();

    $this->actingAs(User::factory()->superAdmin()->create())
        ->get(route('admin.audit-logs.index'))
        ->assertOk();
});

test('audit logs can be filtered by action', function () {
    AuditLog::factory()->create(['action' => 'auth.login', 'description' => 'Logged in']);
    AuditLog::factory()->create(['action' => 'expense.created', 'description' => 'Added expense']);

    $this->actingAs(User::factory()->superAdmin()->create())
        ->get(route('admin.audit-logs.index', ['action' => 'expense.created']))
        ->assertOk()
        ->assertSee('Added expense')
        ->assertDontSee('Logged in');
});
