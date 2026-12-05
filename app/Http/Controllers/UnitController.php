<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $query = Unit::query();

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('UnitName', 'like', '%' . $search . '%')
                  ->orWhere('UnitSymbol', 'like', '%' . $search . '%');
            });
        }

        $units = $query
            ->orderBy('UnitID', 'desc')
            ->get();

        return view('units.index', compact('units'));
    }

    public function create()
    {
        return view('units.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'UnitName' => 'required|string|max:100|unique:Units,UnitName',
            'UnitSymbol' => 'required|string|max:20',
            'Description' => 'nullable|string'
        ]);

        Unit::create([
            'UnitName' => $request->UnitName,
            'UnitSymbol' => $request->UnitSymbol,
            'Description' => $request->Description,
            'IsActive' => true
        ]);

        return redirect()->route('units.index')
            ->with('success', 'Unit added successfully.');
    }

    public function edit($id)
    {
        $unit = Unit::findOrFail($id);

        return view('units.edit', compact('unit'));
    }

    public function update(Request $request, $id)
    {
        $unit = Unit::findOrFail($id);

        $request->validate([
            'UnitName' => [
                'required',
                'string',
                'max:100',
                Rule::unique('Units', 'UnitName')
                    ->ignore($unit->UnitID, 'UnitID')
            ],
            'UnitSymbol' => 'required|string|max:20',
            'Description' => 'nullable|string'
        ]);

        $unit->update([
            'UnitName' => $request->UnitName,
            'UnitSymbol' => $request->UnitSymbol,
            'Description' => $request->Description
        ]);

        return redirect()->route('units.index')
            ->with('success', 'Unit updated successfully.');
    }

    public function destroy($id)
    {
        $unit = Unit::findOrFail($id);

        $unit->update([
            'IsActive' => false
        ]);

        return redirect()->route('units.index')
            ->with('success', 'Unit deactivated successfully.');
    }

    public function activate($id)
    {
        $unit = Unit::findOrFail($id);

        $unit->update([
            'IsActive' => true
        ]);

        return redirect()->route('units.index')
            ->with('success', 'Unit activated successfully.');
    }
}