<?php

use App\ExpenseCategory;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to login', function () {
    $this->get(route('reports.index'))->assertRedirect(route('login'));
});

test('the monthly report shows totals, categories and who paid', function () {
    $user = User::factory()->create(['name' => 'Reporter']);
    $priya = User::factory()->create(['name' => 'Priya']);

    Expense::factory()->create([
        'description' => 'Groceries',
        'amount' => 300,
        'category' => ExpenseCategory::Food,
        'spent_on' => '2026-12-05',
        'paid_by_id' => $priya->id,
    ]);
    Expense::factory()->create([
        'description' => 'Metro',
        'amount' => 100,
        'category' => ExpenseCategory::Transport,
        'spent_on' => '2026-12-06',
        'paid_by_id' => $priya->id,
    ]);
    Expense::factory()->create([
        'description' => 'Last month stuff',
        'amount' => 500,
        'category' => ExpenseCategory::Shopping,
        'spent_on' => '2026-11-20',
        'paid_by_id' => $priya->id,
    ]);

    $this->actingAs($user)
        ->get(route('reports.index', ['month' => '2026-12']))
        ->assertOk()
        ->assertSee('400.00')
        ->assertSee('200.00')
        ->assertSee('Groceries')
        ->assertSee('Priya')
        ->assertDontSee('Last month stuff');
});
