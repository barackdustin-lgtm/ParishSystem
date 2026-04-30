<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Offering;
use PDF;

class OfferingController extends Controller
{
    /**
     * 📊 INDEX (FILTERED + SAFE)
     */
    public function index(Request $request)
    {
        $baseQuery = Offering::query();

        if ($request->from && $request->to) {
            $baseQuery->whereBetween('date', [$request->from, $request->to]);
        }

        if ($request->type) {
            $baseQuery->where('type', $request->type);
        }

        if ($request->mass_session) {
            $baseQuery->where('mass_session', $request->mass_session);
        }

        if ($request->intention) {
            $baseQuery->where('intention', $request->intention);
        }

        $offerings = (clone $baseQuery)->latest()->get();

        $totalSunday = (clone $baseQuery)->where('type', 'sunday')->sum('amount');
        $totalSpecial = (clone $baseQuery)->where('type', 'special')->sum('amount');
        $grandTotal = (clone $baseQuery)->sum('amount');

        return view('admin.offerings.index', compact(
            'offerings',
            'totalSunday',
            'totalSpecial',
            'grandTotal'
        ));
    }

    /**
     * ➕ CREATE
     */
    public function create()
    {
        return view('admin.offerings.create');
    }

    /**
     * 💾 STORE
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'mass_session' => 'nullable|string',
            'intention' => 'nullable|string|max:255', // ✅ ADDED
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        Offering::create([
            'type' => $request->type,
            'mass_session' => $request->mass_session ?? '',
            'intention' => $request->intention, // ✅ FIX ADDED
            'amount' => $request->amount,
            'date' => $request->date,
            'description' => $request->description ?? '',
        ]);

        return redirect()->route('admin.offerings.index')
            ->with('success', 'Offering recorded successfully');
    }

    /**
     * ✏️ EDIT
     */
    public function edit($id)
    {
        $offering = Offering::findOrFail($id);

        return view('admin.offerings.edit', compact('offering'));
    }

    /**
     * 🔄 UPDATE
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'type' => 'required|string',
            'mass_session' => 'nullable|string',
            'intention' => 'nullable|string|max:255', // ✅ ADDED
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $offering = Offering::findOrFail($id);

        $offering->update([
            'type' => $request->type,
            'mass_session' => $request->mass_session ?? '',
            'intention' => $request->intention, // ✅ FIX ADDED
            'amount' => $request->amount,
            'date' => $request->date,
            'description' => $request->description ?? '',
        ]);

        return redirect()->route('admin.offerings.index')
            ->with('success', 'Offering updated successfully');
    }

    /**
     * ❌ DELETE
     */
    public function destroy($id)
    {
        Offering::findOrFail($id)->delete();

        return back()->with('success', 'Offering deleted successfully');
    }

    /**
     * ⛪ SUNDAY MASS PAGE
     */
    public function sunday()
    {
        $offerings = Offering::where('type', 'sunday')
            ->latest()
            ->get();

        return view('admin.offerings.index', compact('offerings'));
    }

    /**
     * ✨ SPECIAL MASS PAGE
     */
    public function special()
    {
        $offerings = Offering::where('type', 'special')
            ->latest()
            ->get();

        return view('admin.offerings.index', compact('offerings'));
    }

    /**
     * 🖨️ PRINT
     */
    public function print(Request $request)
    {
        $offerings = Offering::latest()->get();
        $total = $offerings->sum('amount');

        return view('admin.offerings.print', compact('offerings', 'total'));
    }

    /**
     * 📄 PDF
     */
    public function pdf()
    {
        $offerings = Offering::latest()->get();
        $total = $offerings->sum('amount');

        $pdf = PDF::loadView('admin.offerings.print', compact('offerings', 'total'));

        return $pdf->download('offerings-report.pdf');
    }

    /**
     * 📄 EXPORT PDF
     */
    public function exportPdf()
    {
        $offerings = Offering::latest()->get();
        $total = $offerings->sum('amount');

        $pdf = PDF::loadView('admin.offerings.print', compact('offerings', 'total'));

        return $pdf->download('sunday-offerings.pdf');
    }
}