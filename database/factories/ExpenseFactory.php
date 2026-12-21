<?php

namespace Database\Factories;

use App\ExpenseCategory;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'description' => fake()->words(2, true),
            'amount' => fake()->randomFloat(2, 1, 500),
            'category' => fake()->randomElement(ExpenseCategory::cases()),
            'spent_on' => fake()->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
            'user_id' => User::factory(),
            'paid_by_id' => User::factory(),
        ];
    }
}
