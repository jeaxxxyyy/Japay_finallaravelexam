<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Fillable fields for mass assignment
    protected $fillable = [
        'name',
        'description',
    ];

    // Relationships

    // One category has many expenses
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    // One category has many budgets
    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }
}
