<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use HasFactory;

    // Fillable fields for mass assignment
    protected $fillable = [
        'amount',
        'month',
        'category_id',
    ];

    // Relationships

    // Each budget belongs to a category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
