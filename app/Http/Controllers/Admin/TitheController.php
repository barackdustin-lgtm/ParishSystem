<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tithe;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;

class TitheController extends Controller
{
    // ================= LIST ALL TITHES =================
    public function index(Request $request)
    {
        $query = Tithe::with('member.jumuia');

        // 🔎 SEARCH
        if ($request->search) {
            $query->whereHas('member', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // ⛪ JUMUIA FILTER
        if ($request->jumuia_id) {
            $query->whereHas('member', function ($q) use ($request) {
                $q->where('jumuia_id', $request->jumuia_id);
            });
        }

        // 📅 DATE FILTER
        if ($request->from && $request->to) {
            $query->whereBetween('date', [$request->from, $request->to]);
        }

        $tithes = (clone $query)->latest()->get();

        // ================= FILTERED TOTALS =================
        $filteredTotal = (clone $query)->sum('amount');
        $filteredCash  = (clone $query)->sum('cash');
        $filteredBank  = (clone $query)->sum('bank');
        $filteredMpesa = (clone $query)->sum('mpesa');

        // jumuia list for filter dropdown
        $jumuiaList = \App\Models\Jumuia::all();

        return view('admin.tithes.index', compact(
            'tithes',
            'filteredTotal',
            'filteredCash',
            'filteredBank',
            'filteredMpesa',
            'jumuiaList'
        ));
    }

    // ================= CREATE FORM =================
    public function create()
    {
        $members = Member::with('jumuia')->get();
        return view('admin.tithes.create', compact('members'));
    }

    // ================= STORE TITHE =================
    public function store(Request $request)
    {
        $request->validate([
            'member_id'   => 'required|exists:members,id',
            'amount'      => 'required|numeric|min:1',
            'cash'        => 'nullable|numeric|min:0',
            'bank'        => 'nullable|numeric|min:0',
            'mpesa'       => 'nullable|numeric|min:0',
            'date'        => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        Tithe::create([
            'member_id'   => $request->member_id,
            'amount'      => $request->amount,
            'cash'        => $request->cash ?? 0,
            'bank'        => $request->bank ?? 0,
            'mpesa'       => $request->mpesa ?? 0,
            'date'        => $request->date,
            'description' => $request->description ?? null,
        ]);

        return redirect()->route('admin.tithes.index')
            ->with('success', 'Tithe recorded successfully');
    }

    // ================= EDIT FORM =================
    public function edit($id)
    {
        $tithe = Tithe::findOrFail($id);
        $members = Member::with('jumuia')->get();

        return view('admin.tithes.edit', compact('tithe', 'members'));
    }

    // ================= UPDATE TITHE =================
    public function update(Request $request, $id)
    {
        $request->validate([
            'member_id'   => 'required|exists:members,id',
            'amount'      => 'required|numeric|min:1',
            'cash'        => 'nullable|numeric|min:0',
            'bank'        => 'nullable|numeric|min:0',
            'mpesa'       => 'nullable|numeric|min:0',
            'date'        => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        $tithe = Tithe::findOrFail($id);

        $tithe->update([
            'member_id'   => $request->member_id,
            'amount'      => $request->amount,
            'cash'        => $request->cash ?? 0,
            'bank'        => $request->bank ?? 0,
            'mpesa'       => $request->mpesa ?? 0,
            'date'        => $request->date,
            'description' => $request->description ?? null,
        ]);

        return redirect()->route('admin.tithes.index')
            ->with('success', 'Tithe updated successfully');
    }

    // ================= DELETE TITHE =================
    public function destroy($id)
    {
        Tithe::findOrFail($id)->delete();
        return back()->with('success', 'Tithe deleted successfully');
    }

    // ================= QUERY BUILDER =================
    private function buildQuery(Request $request)
    {
        $query = Tithe::with('member.jumuia');

        if ($request->from && $request->to) {
            $query->whereBetween('date', [$request->from, $request->to]);
        }

        return $query;
    }

    public function collection()
    {
        $tithes = Tithe::with('member.jumuia')->latest()->get();
        $total = $tithes->sum('amount');
        $members = Member::with('jumuia')->get();

        return view('admin.tithes.collection', compact('tithes', 'total', 'members'));
    }

    public function report(Request $request)
    {
        $query = $this->buildQuery($request);

        $tithes = (clone $query)->latest()->get();
        $total = (clone $query)->sum('amount');

        return view('admin.tithes.report', compact('tithes', 'total'));
    }

    public function print(Request $request)
    {
        $query = $this->buildQuery($request);

        $tithes = (clone $query)->latest()->get();
        $total = (clone $query)->sum('amount');

        return view('admin.tithes.print', compact('tithes', 'total'));
    }

    public function pdf(Request $request)
    {
        $query = $this->buildQuery($request);

        $tithes = (clone $query)->latest()->get();
        $total = (clone $query)->sum('amount');

        $pdf = Pdf::loadView('admin.tithes.report', compact('tithes', 'total'));

        return $pdf->download('tithe-report.pdf');
    }
}