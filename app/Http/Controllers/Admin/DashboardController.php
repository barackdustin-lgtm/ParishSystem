<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Expense;
use App\Models\JumuiaContribution;
use App\Models\Offering;
use App\Models\Tithe;

class DashboardController extends Controller
{
    /**
     * ⛪ Church Financial Dashboard (Clean Structure)
     */
    public function index()
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;

        // 💰 OFFERINGS
        $totalOfferings = Offering::whereYear('created_at', $currentYear)
            ->whereMonth('created_at', $currentMonth)
            ->sum('amount');

        // ✝️ TITHE
        $totalTithe = Tithe::whereYear('created_at', $currentYear)
            ->whereMonth('created_at', $currentMonth)
            ->sum('amount');

        // 🏘️ JUMUIA CONTRIBUTIONS
        $totalJumuiaContributions = JumuiaContribution::whereYear('created_at', $currentYear)
            ->whereMonth('created_at', $currentMonth)
            ->sum('amount');

        // 💸 EXPENSES
        $totalExpenses = Expense::whereYear('created_at', $currentYear)
            ->whereMonth('created_at', $currentMonth)
            ->sum('amount');

        // 📊 NET BALANCE
        $netBalance =
            ($totalOfferings + $totalTithe + $totalJumuiaContributions)
            - $totalExpenses;

        // 📊 CHART DATA
        $chartData = [
            'labels' => ['Offerings', 'Tithe', 'Jumuia', 'Expenses'],
            'values' => [
                $totalOfferings,
                $totalTithe,
                $totalJumuiaContributions,
                $totalExpenses
            ]
        ];

        // 📈 FINANCIAL HEALTH
        $financialHealth = $netBalance >= 0 ? 'SURPLUS' : 'DEFICIT';

        return view('admin.dashboard', compact(
            'totalOfferings',
            'totalTithe',
            'totalJumuiaContributions',
            'totalExpenses',
            'netBalance',
            'chartData',
            'financialHealth'
        ));
    }
}