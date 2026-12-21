<?php

use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a super admin can see the user list', function () {
    $admin = User::factory()->superAdmin()->create();
    User::factory()->create(['name' => 'Priya']);

    $this->actingAs($admin)
        ->get(route('admin.users.index'))
        ->assertOk()
        ->assertSee($admin->name)
        ->assertSee('Priya');
});

test('a super admin can create a user', function () {
    $admin = User::factory()->superAdmin()->create();

    $response = $this->actingAs($admin)->post(route('admin.users.store'), [
        'name' => 'New Member',
        'email' => 'new@example.com',
        'role' => 'user',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('admin.users.index'));

    $this->assertDatabaseHas('users', [
        'email' => 'new@example.com',
        'role' => 'user',
    ]);
    $this->assertDatabaseHas('audit_logs', ['action' => 'user.created']);
});

test('a super admin can update a user role', function () {
    $admin = User::factory()->superAdmin()->create();
    $member = User::factory()->create(['role' => UserRole::User]);

    $this->actingAs($admin)
        ->put(route('admin.users.update', $member), [
            'name' => $member->name,
            'email' => $member->email,
            'role' => 'super_admin',
        ])
        ->assertRedirect(route('admin.users.index'));

    expect($member->fresh()->role)->toBe(UserRole::SuperAdmin);
    $this->assertDatabaseHas('audit_logs', ['action' => 'user.updated']);
});

test('a super admin cannot change their own role', function () {
    $admin = User::factory()->superAdmin()->create();

    $this->actingAs($admin)
        ->put(route('admin.users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'user',
        ])
        ->assertSessionHasErrors('role');

    expect($admin->fresh()->role)->toBe(UserRole::SuperAdmin);
});

test('a super admin cannot delete their own account', function () {
    $admin = User::factory()->superAdmin()->create();

    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $admin))
        ->assertSessionHasErrors('user');

    $this->assertDatabaseHas('users', ['id' => $admin->id]);
});

test('a super admin can delete another user', function () {
    $admin = User::factory()->superAdmin()->create();
    $member = User::factory()->create();

    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $member))
        ->assertRedirect(route('admin.users.index'));

    $this->assertDatabaseMissing('users', ['id' => $member->id]);
    $this->assertDatabaseHas('audit_logs', ['action' => 'user.deleted']);
});

test('guests cannot access the admin area', function () {
    $this->get(route('admin.users.index'))->assertRedirect(route('login'));
});
