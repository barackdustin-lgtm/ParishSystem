<?php

namespace App\Http\Controllers;

use App\Models\IncomeType;
use Illuminate\Http\Request;

class IncomeTypeController extends Controller
{
    /**
     * Display all income types
     */
    public function index()
    {
        $types = IncomeType::latest()->get();
        return view('income_types.index', compact('types'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('income_types.create');
    }

    /**
     * Store new income type
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        IncomeType::create($request->all());

        return redirect()->route('income-types.index')
            ->with('success', 'Income Type created successfully');
    }

    /**
     * Show edit form
     */
    public function edit(IncomeType $incomeType)
    {
        return view('income_types.edit', compact('incomeType'));
    }

    /**
     * Update income type
     */
    public function update(Request $request, IncomeType $incomeType)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $incomeType->update($request->all());

        return redirect()->route('income-types.index')
            ->with('success', 'Income Type updated successfully');
    }

    /**
     * Delete income type
     */
    public function destroy(IncomeType $incomeType)
    {
        $incomeType->delete();

        return redirect()->route('income-types.index')
            ->with('success', 'Income Type deleted successfully');
    }
}