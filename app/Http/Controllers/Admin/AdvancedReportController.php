<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Income;
use App\Models\Expense;
use App\Models\Fund;
use App\Models\ExpenseCategory;

class AdvancedReportController extends Controller
{
    // 📅 MONTHLY REPORT
    public function monthly(Request $request)
    {
        $month = $request->month ?? date('m');
        $year = $request->year ?? date('Y');

        $incomes = Income::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();

        $expenses = Expense::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();

        $incomeTotal = $incomes->sum('amount');
        $expenseTotal = $expenses->sum('amount');

        return view('admin.reports.monthly', compact(
            'incomes',
            'expenses',
            'incomeTotal',
            'expenseTotal',
            'month',
            'year'
        ));
    }

    // 📆 YEARLY REPORT
    public function yearly(Request $request)
    {
        $year = $request->year ?? date('Y');

        $incomes = Income::whereYear('date', $year)->get();
        $expenses = Expense::whereYear('date', $year)->get();

        return view('admin.reports.yearly', compact(
            'incomes',
            'expenses',
            'year'
        ));
    }

    // 🏦 FUND PERFORMANCE
    public function funds()
    {
        $funds = Fund::with(['incomes', 'expenses'])->get();

        return view('admin.reports.funds', compact('funds'));
    }

    // 💸 EXPENSE BREAKDOWN (FOR PIE CHART)
    public function expenses()
    {
        $data = ExpenseCategory::withSum('expenses', 'amount')->get();

        return view('admin.reports.expenses', compact('data'));
    }
}