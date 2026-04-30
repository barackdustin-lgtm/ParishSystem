<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mass;

class MassController extends Controller
{
    /**
     * 📄 LIST ALL MASSES
     */
    public function index()
    {
        $masses = Mass::latest()->get();

        return view('admin.masses.index', compact('masses'));
    }

    /**
     * ➕ SHOW CREATE FORM
     */
    public function create()
    {
        return view('admin.masses.create');
    }

    /**
     * 💾 STORE MASS
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'time' => 'required',
            'description' => 'nullable|string',
        ]);

        Mass::create([
            'name' => $request->name,
            'time' => $request->time,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.masses.index')
            ->with('success', 'Mass created successfully');
    }

    /**
     * ✏️ EDIT FORM
     */
    public function edit(Mass $mass)
    {
        return view('admin.masses.edit', compact('mass'));
    }

    /**
     * 🔄 UPDATE MASS
     */
    public function update(Request $request, Mass $mass)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'time' => 'required',
            'description' => 'nullable|string',
        ]);

        $mass->update([
            'name' => $request->name,
            'time' => $request->time,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.masses.index')
            ->with('success', 'Mass updated successfully');
    }

    /**
     * 🗑️ DELETE MASS
     */
    public function destroy(Mass $mass)
    {
        $mass->delete();

        return redirect()->route('admin.masses.index')
            ->with('success', 'Mass deleted successfully');
    }
}