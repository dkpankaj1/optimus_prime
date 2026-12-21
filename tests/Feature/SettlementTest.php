<?php

use App\Models\Expense;
use App\Models\Settlement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to login', function () {
    $this->get(route('settlements.index'))->assertRedirect(route('login'));
});

test('balances show who owes and who gets money', function () {
    $priya = User::factory()->create(['name' => 'Priya']);
    $rahul = User::factory()->create(['name' => 'Rahul']);

    Expense::factory()->create([
        'amount' => 100,
        'paid_by_id' => $priya->id,
        'user_id' => $priya->id,
        'spent_on' => '2026-12-10',
    ]);

    $this->actingAs($rahul)
        ->get(route('settlements.index'))
        ->assertOk()
        ->assertSee('milega ₹50.00')
        ->assertSee('dena hai ₹50.00');
});

test('recording a settlement balances everyone to zero', function () {
    $priya = User::factory()->create(['name' => 'Priya']);
    $rahul = User::factory()->create(['name' => 'Rahul']);

    Expense::factory()->create([
        'amount' => 100,
        'paid_by_id' => $priya->id,
        'user_id' => $priya->id,
        'spent_on' => '2026-12-10',
    ]);

    $response = $this->actingAs($rahul)->post(route('settlements.store'), [
        'from_user_id' => $rahul->id,
        'to_user_id' => $priya->id,
        'amount' => 50,
        'note' => 'UPI',
    ]);

    $response->assertRedirect(route('settlements.index'));

    $this->assertDatabaseHas('settlements', [
        'from_user_id' => $rahul->id,
        'to_user_id' => $priya->id,
        'amount' => 50,
        'recorded_by_id' => $rahul->id,
    ]);
    $this->assertDatabaseHas('audit_logs', ['action' => 'settlement.recorded']);

    $this->actingAs($rahul)
        ->get(route('settlements.index'))
        ->assertOk()
        ->assertDontSee('dena hai ₹')
        ->assertSee('barabar ✓');
});

test('a settlement requires two different users', function () {
    $priya = User::factory()->create();

    $this->actingAs($priya)
        ->post(route('settlements.store'), [
            'from_user_id' => $priya->id,
            'to_user_id' => $priya->id,
            'amount' => 10,
        ])
        ->assertSessionHasErrors('to_user_id');
});

test('the recorder can delete a settlement', function () {
    $recorder = User::factory()->create();
    $settlement = Settlement::factory()->create(['recorded_by_id' => $recorder->id]);

    $this->actingAs($recorder)
        ->delete(route('settlements.destroy', $settlement))
        ->assertRedirect(route('settlements.index'));

    $this->assertDatabaseMissing('settlements', ['id' => $settlement->id]);
});

test('other members cannot delete someone else\'s settlement', function () {
    $settlement = Settlement::factory()->create();

    $this->actingAs(User::factory()->create())
        ->delete(route('settlements.destroy', $settlement))
        ->assertForbidden();
});
