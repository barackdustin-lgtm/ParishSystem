<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jumuia;
use App\Models\Member;
use App\Models\JumuiaContribution;
use Barryvdh\DomPDF\Facade\Pdf;

class JumuiaController extends Controller
{
    /**
     * =========================
     * 📊 INDEX
     * =========================
     */
    public function index()
    {
        $jumuia = Jumuia::withCount('members')
            ->with('leader')
            ->latest()
            ->get();

        return view('admin.jumuia.index', compact('jumuia'));
    }

    /**
     * =========================
     * ➕ CREATE
     * =========================
     */
    public function create()
    {
        $members = Member::all();
        return view('admin.jumuia.create', compact('members'));
    }

    /**
     * =========================
     * 💾 STORE
     * =========================
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'leader_id' => 'nullable|exists:members,id',
            'location' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        Jumuia::create([
            'name' => $request->name,
            'leader_id' => $request->leader_id,
            'location' => $request->location,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.jumuia.index')
            ->with('success', 'Jumuia created successfully');
    }

    /**
     * =========================
     * ✏️ EDIT
     * =========================
     */
    public function edit($id)
    {
        $jumuia = Jumuia::findOrFail($id);
        $members = Member::all();

        return view('admin.jumuia.edit', compact('jumuia', 'members'));
    }

    /**
     * =========================
     * 🔄 UPDATE
     * =========================
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'leader_id' => 'nullable|exists:members,id',
            'location' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $jumuia = Jumuia::findOrFail($id);

        $jumuia->update([
            'name' => $request->name,
            'leader_id' => $request->leader_id,
            'location' => $request->location,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.jumuia.index')
            ->with('success', 'Jumuia updated successfully');
    }

    /**
     * =========================
     * ❌ DELETE
     * =========================
     */
    public function destroy($id)
    {
        Jumuia::findOrFail($id)->delete();

        return back()->with('success', 'Jumuia deleted successfully');
    }

    /**
     * =========================
     * 💰 CONTRIBUTIONS
     * =========================
     */
    public function contributions()
    {
        $members = Member::with('jumuia')->get();

        $contributions = JumuiaContribution::with('member.jumuia')
            ->latest()
            ->get();

        $total = $contributions->sum('amount');

        return view('admin.jumuia.contributions', compact(
            'members',
            'contributions',
            'total'
        ));
    }

    /**
     * =========================
     * 💾 STORE CONTRIBUTION
     * =========================
     */
    public function storeContribution(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        JumuiaContribution::create([
            'member_id' => $request->member_id,
            'amount' => $request->amount,
            'date' => $request->date,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Contribution saved successfully');
    }

    /**
     * =========================
     * 📊 REPORTS
     * =========================
     */
    public function reports(Request $request)
    {
        $query = JumuiaContribution::with('member.jumuia');

        if ($request->from && $request->to) {
            $query->whereBetween('date', [$request->from, $request->to]);
        }

        $contributions = $query->latest()->get();
        $total = $contributions->sum('amount');

        return view('admin.jumuia.reports', compact('contributions', 'total'));
    }

    /**
     * =========================
     * 📄 PDF EXPORT
     * =========================
     */
    public function pdf(Request $request)
    {
        $query = JumuiaContribution::with('member.jumuia');

        if ($request->from && $request->to) {
            $query->whereBetween('date', [$request->from, $request->to]);
        }

        $contributions = $query->latest()->get();
        $total = $contributions->sum('amount');

        $pdf = Pdf::loadView('admin.jumuia.reports_pdf', compact(
            'contributions',
            'total'
        ));

        return $pdf->download('jumuia-report.pdf');
    }

    /**
     * =========================
     * 📊 DASHBOARD
     * =========================
     */
    public function dashboard()
    {
        $contributions = JumuiaContribution::with('member.jumuia')->latest()->get();

        $total = $contributions->sum('amount');

        $jumuiaStats = $contributions
            ->groupBy(fn($item) => $item->member->jumuia->name ?? 'Unknown SCC')
            ->map(function ($items, $key) {
                return [
                    'name' => $key,
                    'total' => $items->sum('amount'),
                    'count' => $items->count(),
                ];
            })
            ->sortByDesc('total');

        return view('admin.jumuia.dashboard', compact(
            'contributions',
            'total',
            'jumuiaStats'
        ));
    }
}