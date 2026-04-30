<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JumuiaContribution;
use App\Models\Member;
use App\Models\Jumuia;

class JumuiaContributionController extends Controller
{
    // 📊 LIST (PARISH REPORT VIEW)
    public function index()
    {
        $jumuia = Jumuia::withCount('members')->get();

        $contributions = JumuiaContribution::with(['member', 'jumuia'])
            ->latest()
            ->get();

        $totalAmount = $contributions->sum('amount');
        $totalMembers = Member::count();

        return view('admin.jumuia.contributions.index', compact(
            'jumuia',
            'contributions',
            'totalAmount',
            'totalMembers'
        ));
    }

    // ➕ CREATE FORM
    public function create()
    {
        $members = Member::all();
        $jumuia = Jumuia::all();

        return view('admin.jumuia.contributions.create', compact(
            'members',
            'jumuia'
        ));
    }

    // 💾 STORE CONTRIBUTION
    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'jumuia_id' => 'nullable|exists:jumuia,id',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'payment_method' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        JumuiaContribution::create([
            'member_id' => $request->member_id,
            'jumuia_id' => $request->jumuia_id,
            'amount' => $request->amount,
            'date' => $request->date,
            'payment_method' => $request->payment_method ?? 'cash',
            'description' => $request->description,
        ]);

        return redirect()->route('admin.contributions.index')
            ->with('success', '🙏 Contribution recorded successfully.');
    }

    // ✏️ EDIT
    public function edit($id)
    {
        $contribution = JumuiaContribution::findOrFail($id);
        $members = Member::all();
        $jumuia = Jumuia::all();

        return view('admin.jumuia.contributions.edit', compact(
            'contribution',
            'members',
            'jumuia'
        ));
    }

    // 🔄 UPDATE
    public function update(Request $request, $id)
    {
        $contribution = JumuiaContribution::findOrFail($id);

        $request->validate([
            'member_id' => 'required|exists:members,id',
            'jumuia_id' => 'nullable|exists:jumuia,id',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
        ]);

        $contribution->update([
            'member_id' => $request->member_id,
            'jumuia_id' => $request->jumuia_id,
            'amount' => $request->amount,
            'date' => $request->date,
            'payment_method' => $request->payment_method ?? 'cash',
            'description' => $request->description,
        ]);

        return redirect()->route('admin.contributions.index')
            ->with('success', '✝️ Contribution updated successfully.');
    }

    // ❌ DELETE
    public function destroy($id)
    {
        JumuiaContribution::findOrFail($id)->delete();

        return back()->with('success', '🗑️ Contribution removed successfully.');
    }

    // 📊 REPORT (FIXED - THIS WAS MISSING)
    public function report()
    {
        $contributions = JumuiaContribution::with(['member', 'jumuia'])
            ->latest()
            ->get();

        $totalAmount = $contributions->sum('amount');

        $byScc = $contributions->groupBy('jumuia_id');

        return view('admin.jumuia.contributions.report', compact(
            'contributions',
            'totalAmount',
            'byScc'
        ));
    }

    // 📄 PDF EXPORT (SAFE PLACEHOLDER)
    public function pdf()
    {
        $contributions = JumuiaContribution::with(['member', 'jumuia'])
            ->latest()
            ->get();

        $totalAmount = $contributions->sum('amount');

        return view('admin.jumuia.contributions.pdf', compact(
            'contributions',
            'totalAmount'
        ));
    }
}