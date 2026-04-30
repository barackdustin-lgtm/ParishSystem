<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Barryvdh\DomPDF\Facade\Pdf;

class ExpenseController extends Controller
{
    /**
     * 📊 LIST EXPENSES
     */
    public function index()
    {
        $expenses = Expense::with('category')
            ->latest()
            ->get();

        return view('admin.expenses.index', compact('expenses'));
    }

    /**
     * ➕ CREATE FORM
     */
    public function create()
    {
        $categories = ExpenseCategory::all();

        return view('admin.expenses.create', compact('categories'));
    }

    /**
     * 💾 STORE EXPENSE
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:expense_categories,id',
            'sub_category' => 'nullable|string',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string',
            'payment_method' => 'required|string',
            'date' => 'required|date',
        ]);

        Expense::create([
            'category_id' => $request->category_id,
            'sub_category' => $request->sub_category,
            'amount' => $request->amount,
            'description' => $request->description,
            'payment_method' => $request->payment_method,
            'date' => $request->date,
        ]);

        return redirect()->route('admin.expenses.index')
            ->with('success', 'Parish expense recorded successfully');
    }

    /**
     * ✏️ EDIT FORM
     */
    public function edit($id)
    {
        $expense = Expense::findOrFail($id);
        $categories = ExpenseCategory::all();

        return view('admin.expenses.edit', compact('expense', 'categories'));
    }

    /**
     * 🔄 UPDATE EXPENSE
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|exists:expense_categories,id',
            'sub_category' => 'nullable|string',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string',
            'payment_method' => 'required|string',
            'date' => 'required|date',
        ]);

        $expense = Expense::findOrFail($id);

        $expense->update([
            'category_id' => $request->category_id,
            'sub_category' => $request->sub_category,
            'amount' => $request->amount,
            'description' => $request->description,
            'payment_method' => $request->payment_method,
            'date' => $request->date,
        ]);

        return redirect()->route('admin.expenses.index')
            ->with('success', 'Expense updated successfully');
    }

    /**
     * ❌ DELETE EXPENSE
     */
    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();

        return back()->with('success', 'Expense deleted successfully');
    }

    /**
     * 📄 PDF REPORT
     */
    public function pdf(Request $request)
    {
        $query = Expense::with('category');

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('date', [$request->from, $request->to]);
        }

        $expenses = $query->latest()->get();

        $total = $expenses->sum('amount');

        $grouped = $expenses->groupBy(function ($expense) {
            return $expense->category->name ?? 'Uncategorized';
        });

        $pdf = Pdf::loadView('admin.expenses.report.pdf', [
            'expenses' => $expenses,
            'grouped' => $grouped,
            'total' => $total,
            'from' => $request->from,
            'to' => $request->to,
        ]);

        return $pdf->download('parish-expense-report.pdf');
    }
}