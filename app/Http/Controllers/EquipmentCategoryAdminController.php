<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EquipmentCategory;

class EquipmentCategoryAdminController extends Controller
{
    public function index()
    {
        $categories = EquipmentCategory::latest()->get();
        return view('admin.equipment_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.equipment_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        EquipmentCategory::create($request->only('name', 'description'));

        return redirect()->route('admin.equipment_categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $category = EquipmentCategory::findOrFail($id);
        return view('admin.equipment_categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category = EquipmentCategory::findOrFail($id);
        $category->update($request->only('name', 'description'));

        return redirect()->route('admin.equipment_categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $category = EquipmentCategory::findOrFail($id);
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
