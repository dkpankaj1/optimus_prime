<?php

use App\ExpenseCategory;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to login', function () {
    $this->get(route('expenses.index'))->assertRedirect(route('login'));
});

test('the expense tracker lists expenses for the selected month with a total', function () {
    $user = User::factory()->create();

    Expense::factory()->create([
        'description' => 'Chai',
        'amount' => 250.50,
        'category' => ExpenseCategory::Food,
        'spent_on' => '2026-12-05',
    ]);
    Expense::factory()->create([
        'description' => 'Year end dinner',
        'amount' => 400,
        'category' => ExpenseCategory::Food,
        'spent_on' => '2026-12-31',
    ]);
    Expense::factory()->create([
        'description' => 'New Year party',
        'amount' => 1000,
        'category' => ExpenseCategory::Fun,
        'spent_on' => '2026-11-28',
    ]);

    $this->actingAs($user)
        ->get(route('expenses.index', ['month' => '2026-12']))
        ->assertOk()
        ->assertSee('Chai')
        ->assertSee('Year end dinner')
        ->assertSee('650.50')
        ->assertDontSee('New Year party');
});

test('an expense can be added', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('expenses.store'), [
        'description' => 'Metro card',
        'amount' => 199.99,
        'category' => 'transport',
        'spent_on' => '2026-12-10',
        'paid_by_id' => $user->id,
    ]);

    $response->assertRedirect(route('expenses.index', ['month' => '2026-12']));

    $this->assertDatabaseHas('expenses', [
        'description' => 'Metro card',
        'amount' => 199.99,
        'category' => 'transport',
        'spent_on' => '2026-12-10 00:00:00',
        'user_id' => $user->id,
        'paid_by_id' => $user->id,
    ]);
});

test('expense validation errors are returned', function (array $payload, string $field) {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('expenses.store'), [
        ...$payload,
        'paid_by_id' => $user->id,
    ])->assertSessionHasErrors($field);
})->with([
    'missing description' => [['description' => '', 'amount' => 10, 'category' => 'food', 'spent_on' => '2026-12-10'], 'description'],
    'negative amount' => [['description' => 'x', 'amount' => -5, 'category' => 'food', 'spent_on' => '2026-12-10'], 'amount'],
    'invalid category' => [['description' => 'x', 'amount' => 10, 'category' => 'yacht', 'spent_on' => '2026-12-10'], 'category'],
    'invalid date' => [['description' => 'x', 'amount' => 10, 'category' => 'food', 'spent_on' => 'not-a-date'], 'spent_on'],
]);

test('the creator can delete an expense', function () {
    $creator = User::factory()->create();
    $expense = Expense::factory()->create([
        'spent_on' => '2026-12-10',
        'user_id' => $creator->id,
    ]);

    $this->actingAs($creator)
        ->delete(route('expenses.destroy', $expense))
        ->assertRedirect(route('expenses.index', ['month' => '2026-12']));

    $this->assertDatabaseMissing('expenses', ['id' => $expense->id]);
});

test('other members cannot delete someone else\'s expense', function () {
    $expense = Expense::factory()->create(['spent_on' => '2026-12-10']);

    $this->actingAs(User::factory()->create())
        ->delete(route('expenses.destroy', $expense))
        ->assertForbidden();

    $this->assertDatabaseHas('expenses', ['id' => $expense->id]);
});

test('a super admin can delete any expense', function () {
    $expense = Expense::factory()->create(['spent_on' => '2026-12-10']);

    $this->actingAs(User::factory()->superAdmin()->create())
        ->delete(route('expenses.destroy', $expense))
        ->assertRedirect(route('expenses.index', ['month' => '2026-12']));

    $this->assertDatabaseMissing('expenses', ['id' => $expense->id]);
});

test('an invalid month query falls back to the current month', function () {
    $user = User::factory()->create();

    Expense::factory()->create([
        'description' => 'Today lunch',
        'amount' => 80,
        'spent_on' => now()->toDateString(),
    ]);

    $this->actingAs($user)
        ->get(route('expenses.index', ['month' => 'bogus']))
        ->assertOk()
        ->assertSee('Today lunch')
        ->assertSee(now()->format('F Y'));
});
