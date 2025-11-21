<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Budget>
 */
class BudgetFactory extends Factory
{
    protected $model = \App\Models\Budget::class;

    public function definition(): array
    {
        return [
            'amount' => $this->faker->randomFloat(2, 100, 2000),  // Budget between 100-2000
            'month' => $this->faker->monthName(),                 // Random month
            'category_id' => Category::factory(),                 // Associate with category
        ];
    }
}
