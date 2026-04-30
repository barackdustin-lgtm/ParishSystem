<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Jumuia;
use App\Models\JumuiaPricing;

class JumuiaPricingController extends Controller
{
    /**
     * 📊 INDEX - SCC Contribution Targets
     */
    public function index()
    {
        $pricing = JumuiaPricing::with('jumuia')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.jumuia.pricing.index', compact('pricing'));
    }

    /**
     * ➕ CREATE FORM
     */
    public function create()
    {
        $jumuia = Jumuia::orderBy('name')->get();

        return view('admin.jumuia.pricing.create', compact('jumuia'));
    }

    /**
     * 💾 STORE TARGETS
     */
    public function store(Request $request)
    {
        $request->validate([
            'jumuia_id' => 'required|exists:jumuia,id', // ⚠ FIXED (your table is jumuia not jumuias)
            'monthly_target' => 'required|numeric|min:0',
            'annual_target' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:255',
        ]);

        // Prevent duplicates
        $exists = JumuiaPricing::where('jumuia_id', $request->jumuia_id)->first();

        if ($exists) {
            return back()->withInput()->with('error', 'This SCC already has a target set.');
        }

        $data = [
            'jumuia_id' => $request->jumuia_id,
            'monthly_target' => $request->monthly_target,
            'annual_target' => $request->annual_target ?? ($request->monthly_target * 12),
            'notes' => $request->notes,
        ];

        // only if column exists
        if (Schema::hasColumn('jumuia_pricings', 'created_by')) {
            $data['created_by'] = auth()->id();
        }

        JumuiaPricing::create($data);

        return redirect()
            ->route('admin.jumuia.pricing.index')
            ->with('success', 'SCC target saved successfully.');
    }

    /**
     * ✏️ EDIT
     */
    public function edit($id)
    {
        $pricing = JumuiaPricing::with('jumuia')->findOrFail($id);
        $jumuia = Jumuia::orderBy('name')->get();

        return view('admin.jumuia.pricing.edit', compact('pricing', 'jumuia'));
    }

    /**
     * 🔄 UPDATE
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'monthly_target' => 'required|numeric|min:0',
            'annual_target' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:255',
        ]);

        $pricing = JumuiaPricing::findOrFail($id);

        $pricing->update([
            'monthly_target' => $request->monthly_target,
            'annual_target' => $request->annual_target ?? ($request->monthly_target * 12),
            'notes' => $request->notes,
        ]);

        return redirect()
            ->route('admin.jumuia.pricing.index')
            ->with('success', 'SCC target updated successfully.');
    }

    /**
     * 🗑 DELETE
     */
    public function destroy($id)
    {
        $pricing = JumuiaPricing::findOrFail($id);
        $pricing->delete();

        return back()->with('success', 'Deleted successfully.');
    }
}