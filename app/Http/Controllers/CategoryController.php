<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();

        if ($request->filled('search')) {
            $query->where(
                'CategoryName',
                'like',
                '%' . $request->search . '%'
            );
        }

        $categories = $query
            ->orderBy('CategoryID', 'desc')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'CategoryName' => 'required|string|max:100|unique:Categories,CategoryName',
            'Description' => 'nullable|string'
        ]);

        Category::create([
            'CategoryName' => $request->CategoryName,
            'Description' => $request->Description,
            'CreatedAt' => now(),
            'IsActive' => true
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Category added successfully.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'CategoryName' => 'required|string|max:100|unique:Categories,CategoryName,' . $id . ',CategoryID',
            'Description' => 'nullable|string'
        ]);

        $category->update([
            'CategoryName' => $request->CategoryName,
            'Description' => $request->Description
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        $category->update([
            'IsActive' => false
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Category deactivated successfully.');
    }

    public function activate($id)
    {
        $category = Category::findOrFail($id);

        $category->update([
            'IsActive' => true
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Category activated successfully.');
    }
}