<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Expense;
use App\Models\Budget;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create 5 categories, each with 5 expenses and 1 budget
        Category::factory(5)->create()->each(function ($category) {
            Expense::factory(5)->create(['category_id' => $category->id]);
            Budget::factory(1)->create(['category_id' => $category->id]);
        });
    }
}
