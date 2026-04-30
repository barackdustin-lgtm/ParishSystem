<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Jumuia;

class MemberController extends Controller
{
    /**
     * =========================
     * 📄 LIST MEMBERS
     * =========================
     */
    public function index()
    {
        $members = Member::with('jumuia')
            ->latest()
            ->paginate(10);

        return view('admin.members.index', compact('members'));
    }

    /**
     * =========================
     * ➕ CREATE FORM
     * =========================
     */
    public function create()
    {
        $jumuia = Jumuia::all(); // SCC / Jumuia list

        return view('admin.members.create', compact('jumuia'));
    }

    /**
     * =========================
     * 💾 STORE MEMBER
     * =========================
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'nullable|email|max:255',
            'phone'      => 'nullable|string|max:20',
            'gender'     => 'nullable|string|max:20',
            'dob'        => 'nullable|date',
            'address'    => 'nullable|string|max:255',
            'jumuia_id'  => 'nullable|exists:jumuia,id',
        ]);

        Member::create([
            'name'          => $request->name,
            'phone'         => $request->phone,
            'email'         => $request->email,
            'gender'        => $request->gender,
            'dob'           => $request->dob,
            'address'       => $request->address,
            'member_number' => 'MBR-' . rand(10000, 99999), // auto-generated member code
            'jumuia_id'     => $request->jumuia_id, // ONLY ID stored (FK)
        ]);

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Member added successfully');
    }

    /**
     * =========================
     * 👁 SHOW MEMBER
     * =========================
     */
    public function show($id)
    {
        $member = Member::with([
            'incomes.incomeType',
            'jumuia'
        ])->findOrFail($id);

        $totalContributions = $member->incomes->sum('amount') ?? 0;

        return view('admin.members.show', compact('member', 'totalContributions'));
    }

    /**
     * =========================
     * ✏️ EDIT FORM
     * =========================
     */
    public function edit($id)
    {
        $member = Member::findOrFail($id);
        $jumuia = Jumuia::all();

        return view('admin.members.edit', compact('member', 'jumuia'));
    }

    /**
     * =========================
     * 🔄 UPDATE MEMBER
     * =========================
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'nullable|email|max:255',
            'phone'      => 'nullable|string|max:20',
            'gender'     => 'nullable|string|max:20',
            'dob'        => 'nullable|date',
            'address'    => 'nullable|string|max:255',
            'jumuia_id'  => 'nullable|exists:jumuia,id',
        ]);

        $member = Member::findOrFail($id);

        $member->update([
            'name'      => $request->name,
            'phone'     => $request->phone,
            'email'     => $request->email,
            'gender'    => $request->gender,
            'dob'       => $request->dob,
            'address'   => $request->address,
            'jumuia_id' => $request->jumuia_id,
        ]);

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Member updated successfully');
    }

    /**
     * =========================
     * 🗑 DELETE MEMBER
     * =========================
     */
    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Member deleted successfully');
    }

    /**
     * =========================
     * ⬇ EXPORT MEMBERS (CSV)
     * =========================
     */
    public function export()
    {
        $members = Member::with('jumuia')->get();

        return response()->streamDownload(function () use ($members) {

            $csv = fopen('php://output', 'w');

            fputcsv($csv, ['Name', 'Phone', 'Email', 'Jumuia']);

            foreach ($members as $member) {
                fputcsv($csv, [
                    $member->name,
                    $member->phone,
                    $member->email,
                    $member->jumuia->name ?? 'N/A'
                ]);
            }

            fclose($csv);

        }, 'parish_members.csv');
    }
}