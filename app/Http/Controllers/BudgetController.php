<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index()
    {
        $budgets = Budget::with('category')->get();
        return view('budgets.index', compact('budgets'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('budgets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'month' => 'required|string|max:50',
            'category_id' => 'required|exists:categories,id',
        ]);

        Budget::create($request->all());
        return redirect()->route('budgets.index')->with('success','Budget created successfully.');
    }

    public function edit(Budget $budget)
    {
        $categories = Category::all();
        return view('budgets.edit', compact('budget','categories'));
    }

    public function update(Request $request, Budget $budget)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'month' => 'required|string|max:50',
            'category_id' => 'required|exists:categories,id',
        ]);

        $budget->update($request->all());
        return redirect()->route('budgets.index')->with('success','Budget updated successfully.');
    }

    public function destroy(Budget $budget)
    {
        $budget->delete();
        return redirect()->route('budgets.index')->with('success','Budget deleted successfully.');
    }
}
