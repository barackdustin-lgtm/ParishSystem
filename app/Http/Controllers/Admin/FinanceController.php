<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fund;
use App\Models\MpesaTransaction;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class FinanceController extends Controller
{
    /**
     * =========================
     * 📊 FINANCE DASHBOARD
     * =========================
     */
    public function index()
    {
        $now = Carbon::now();

        // 📊 Optimized monthly income (last 6 months)
        $monthlyIncome = MpesaTransaction::selectRaw('SUM(amount) as total, MONTH(created_at) as month, YEAR(created_at) as year')
            ->where('status', 'success')
            ->whereBetween('created_at', [
                $now->copy()->subMonths(5)->startOfMonth(),
                $now
            ])
            ->groupBy('year', 'month')
            ->get()
            ->keyBy(fn($row) => $row->year . '-' . $row->month);

        $months = [];
        $income = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = $now->copy()->subMonths($i);
            $key = $date->year . '-' . $date->month;

            $months[] = $date->format('M');
            $income[] = $monthlyIncome[$key]->total ?? 0;
        }

        return view('admin.finance.dashboard', [
            // ⛪ Funds
            'tithe' => Fund::where('name', 'Tithe')->value('balance') ?? 0,
            'offering' => Fund::where('name', 'Offering')->value('balance') ?? 0,
            'building' => Fund::where('name', 'Building')->value('balance') ?? 0,

            // 💰 Today M-Pesa
            'todayMpesa' => MpesaTransaction::whereDate('created_at', $now)
                ->where('status', 'success')
                ->sum('amount'),

            // 📊 Transactions
            'transactions' => MpesaTransaction::latest()->take(10)->get(),

            // 📈 Chart
            'chartMonths' => $months,
            'chartIncome' => $income,
        ]);
    }

    /**
     * =========================
     * 📄 EXPORT PDF REPORT
     * =========================
     */
    public function pdf()
    {
        $now = Carbon::now();

        $data = [
            'tithe' => Fund::where('name', 'Tithe')->value('balance') ?? 0,
            'offering' => Fund::where('name', 'Offering')->value('balance') ?? 0,
            'building' => Fund::where('name', 'Building')->value('balance') ?? 0,

            'transactions' => MpesaTransaction::latest()->get(),

            'date' => $now->format('d M Y')
        ];

        $pdf = Pdf::loadView('admin.finance.pdf', $data);

        return $pdf->download('church-finance-report.pdf');
    }
}