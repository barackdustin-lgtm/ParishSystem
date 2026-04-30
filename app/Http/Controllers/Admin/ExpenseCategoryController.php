<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ExpenseCategory;

class ExpenseCategoryController extends Controller
{
    // ================= LIST =================
    public function index()
    {
        $categories = ExpenseCategory::latest()->get();

        return view('admin.expense_categories.index', compact('categories'));
    }

    // ================= CREATE FORM =================
    public function create()
    {
        return view('admin.expense_categories.create');
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:expense_categories,name'
        ]);

        ExpenseCategory::create([
            'name' => $request->name
        ]);

        return redirect()->route('admin.expense-categories.index')
            ->with('success', 'Expense category created successfully');
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $category = ExpenseCategory::findOrFail($id);

        return view('admin.expense_categories.edit', compact('category'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:expense_categories,name,' . $id
        ]);

        $category = ExpenseCategory::findOrFail($id);

        $category->update([
            'name' => $request->name
        ]);

        return redirect()->route('admin.expense-categories.index')
            ->with('success', 'Expense category updated successfully');
    }

    // ================= DELETE =================
    public function destroy($id)
    {
        $category = ExpenseCategory::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.expense-categories.index')
            ->with('success', 'Expense category deleted successfully');
    }
}