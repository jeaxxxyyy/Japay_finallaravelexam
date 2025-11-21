<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Budget;

class HomeController extends Controller
{
    public function index()
    {
        $totalExpenses = Expense::sum('amount');
        $totalBudget = Budget::sum('amount');
        $remainingBudget = $totalBudget - $totalExpenses;

        return view('home', compact('totalExpenses', 'totalBudget', 'remainingBudget'));
    }
}
