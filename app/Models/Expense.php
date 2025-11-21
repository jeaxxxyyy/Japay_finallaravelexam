<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    // Fillable fields for mass assignment
    protected $fillable = [
        'title',
        'amount',
        'expense_date',
        'category_id',
    ];

    // Relationships

    // Each expense belongs to a category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
