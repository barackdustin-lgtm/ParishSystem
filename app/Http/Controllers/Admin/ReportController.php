<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\Expense;
use App\Models\Jumuia;
use App\Models\Member;

class ReportController extends Controller
{
    /**
     * =========================
     * 📊 MAIN REPORT
     * =========================
     */
    public function index(Request $request)
    {
        $start = $request->start_date;
        $end = $request->end_date;

        /**
         * =========================
         * 💸 EXPENSES ONLY
         * =========================
         */
        $expenses = Expense::query()
            ->when($start, fn($q) => $q->whereDate('date', '>=', $start))
            ->when($end, fn($q) => $q->whereDate('date', '<=', $end))
            ->get();

        /**
         * =========================
         * 📊 TOTALS
         * =========================
         */
        $totalExpenses = $expenses->sum('amount');

        /**
         * =========================
         * ⛪ JUMUIA REPORT (NO MONEY)
         * =========================
         */
        $jumuiaReport = Jumuia::withCount('members')->get();

        return view('admin.reports.index', compact(
            'expenses',
            'totalExpenses',
            'start',
            'end',
            'jumuiaReport'
        ));
    }

    /**
     * =========================
     * 📄 PDF REPORT
     * =========================
     */
    public function pdf(Request $request)
    {
        $start = $request->start_date;
        $end = $request->end_date;

        $expenses = Expense::query()
            ->when($start, fn($q) => $q->whereDate('date', '>=', $start))
            ->when($end, fn($q) => $q->whereDate('date', '<=', $end))
            ->get();

        $totalExpenses = $expenses->sum('amount');

        $jumuiaReport = Jumuia::withCount('members')->get();

        $pdf = Pdf::loadView('admin.reports.pdf', compact(
            'expenses',
            'totalExpenses',
            'start',
            'end',
            'jumuiaReport'
        ));

        return $pdf->download('parish-report.pdf');
    }

    /**
     * =========================
     * ⛪ SIMPLE REPORT (NO MASS / NO CONTRIBUTIONS)
     * =========================
     */
    public function simple()
    {
        $jumuia = Jumuia::withCount('members')->get();

        return view('admin.reports.simple', compact('jumuia'));
    }
}