<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Offering;
use PDF; // we will use dompdf

class OfferingReportController extends Controller
{
    /**
     * 📊 REPORT PAGE (FILTER + VIEW)
     */
    public function index(Request $request)
    {
        $query = Offering::query();

        // Filter by type
        if ($request->type) {
            $query->where('type', $request->type);
        }

        // Filter by date range
        if ($request->from && $request->to) {
            $query->whereBetween('created_at', [$request->from, $request->to]);
        }

        $offerings = $query->latest()->get();

        $total = $offerings->sum('amount');

        return view('admin.offerings.reports.index', compact('offerings', 'total'));
    }

    /**
     * 🖨️ PRINT VIEW (CLEAN PAGE FOR ANY PRINTER)
     */
    public function print(Request $request)
    {
        $query = Offering::query();

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->from && $request->to) {
            $query->whereBetween('created_at', [$request->from, $request->to]);
        }

        $offerings = $query->latest()->get();
        $total = $offerings->sum('amount');

        return view('admin.offerings.reports.print', compact('offerings', 'total'));
    }

    /**
     * 📄 PDF EXPORT (DOMPDF)
     */
    public function pdf(Request $request)
    {
        $query = Offering::query();

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->from && $request->to) {
            $query->whereBetween('created_at', [$request->from, $request->to]);
        }

        $offerings = $query->latest()->get();
        $total = $offerings->sum('amount');

        $pdf = PDF::loadView('admin.offerings.reports.print', [
            'offerings' => $offerings,
            'total' => $total
        ]);

        return $pdf->download('offerings-report.pdf');
    }
}