<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Expense>
 */
class ExpenseFactory extends Factory
{
    protected $model = \App\Models\Expense::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(2),                  // Random expense title
            'amount' => $this->faker->randomFloat(2, 10, 500),     // Amount between 10-500
            'expense_date' => $this->faker->date(),               // Random date
            'category_id' => Category::factory(),                 // Associate with category
        ];
    }
}
