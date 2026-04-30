<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Offering;
use App\Models\Expense;
use App\Models\Member;
use App\Models\Jumuia;
use App\Models\Tithe;

class DashboardController extends Controller
{
    public function index()
    {
        /**
         * =========================
         * 💰 TOTAL FINANCIAL DATA
         * =========================
         */
        $totalIncome = Offering::sum('amount') ?? 0;
        $totalExpenses = Expense::sum('amount') ?? 0;
        $balance = $totalIncome - $totalExpenses;

        /**
         * =========================
         * 📊 MONTHLY OFFERINGS
         * =========================
         */
        $monthlyIncome = Offering::selectRaw('MONTH(date) as month, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        /**
         * =========================
         * 📊 MONTHLY EXPENSES
         * =========================
         */
        $monthlyExpenses = Expense::selectRaw('MONTH(date) as month, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        /**
         * =========================
         * 📈 CHART DATA
         * =========================
         */
        $incomeMonths = Offering::selectRaw('MONTH(date) as month, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $expenseMonths = Expense::selectRaw('MONTH(date) as month, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        /**
         * =========================
         * 👥 TOP MEMBERS (PLACEHOLDER)
         * =========================
         */
        $topMembers = [];

        /**
         * =========================
         * 💰 OFFERING BREAKDOWN
         * =========================
         */
        $incomeByType = Offering::selectRaw('type, SUM(amount) as total')
            ->groupBy('type')
            ->get();

        /**
         * =========================
         * ⛪ JUMUIA ANALYTICS
         * =========================
         */
        $jumuiaReport = Jumuia::with(['members.tithes'])
            ->get()
            ->map(function ($j) {

                $totalIncome = $j->members->sum(function ($member) {
                    return $member->tithes->sum('amount');
                });

                return [
                    'name'    => $j->name,
                    'members' => $j->members->count(),
                    'income'  => $totalIncome,
                ];
            });

        /**
         * =========================
         * ⛪ TITHE ANALYTICS
         * =========================
         */
        $tithes = Tithe::with('member')->get();

        $jumuiaTithes = $tithes->filter(function ($tithe) {
            return $tithe->member && $tithe->member->jumuia_id !== null;
        });

        $nonJumuiaTithes = $tithes->filter(function ($tithe) {
            return $tithe->member && $tithe->member->jumuia_id === null;
        });

        $jumuiaTotal = $jumuiaTithes->sum('amount');
        $nonJumuiaTotal = $nonJumuiaTithes->sum('amount');

        $highest = $jumuiaTotal > $nonJumuiaTotal
            ? 'Jumuia Members'
            : 'Non-Jumuia Members';

        /**
         * =========================
         * 🧠 RETURN VIEW
         * =========================
         */
        return view('admin.dashboard', [
            'totalIncome' => $totalIncome,
            'totalExpenses' => $totalExpenses,
            'balance' => $balance,

            'monthlyIncome' => $monthlyIncome,
            'monthlyExpenses' => $monthlyExpenses,

            'incomeMonths' => $incomeMonths,
            'expenseMonths' => $expenseMonths,

            'topMembers' => $topMembers,
            'incomeByType' => $incomeByType,

            'jumuiaReport' => $jumuiaReport,

            // TITHE ANALYTICS
            'jumuiaTotal' => $jumuiaTotal,
            'nonJumuiaTotal' => $nonJumuiaTotal,
            'highest' => $highest,
        ]);
    }
}