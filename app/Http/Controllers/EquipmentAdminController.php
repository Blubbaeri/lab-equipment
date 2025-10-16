<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\Request;
use App\Models\EquipmentCategory;
use App\Models\EquipmentLocation;



class EquipmentAdminController extends Controller
{
   public function index()
{
    $equipments = Equipment::with(['category', 'location'])->latest()->get();
    return view('admin.equipment.index', compact('equipments'));
}

public function create()
{
    $categories = EquipmentCategory::all();
    $locations = EquipmentLocation::all();
    return view('admin.equipment.create', compact('categories', 'locations'));
}



public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:equipment_categories,id',
        'location_id' => 'required|exists:equipment_locations,id',
        'quantity_total' => 'required|integer|min:0',
        'quantity_available' => 'required|integer|min:0',
        'status' => 'required|in:active,maintenance,inactive',
        'description' => 'nullable|string',
        'image_url' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // Generate ID: EQ001, EQ002, dst.
    $last = Equipment::orderBy('id', 'desc')->first();
    $newNumber = $last ? ((int) substr($last->id, 2)) + 1 : 1;
    $newId = 'EQ' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

    $imagePath = null;
    if ($request->hasFile('image_url')) {
        $imagePath = $request->file('image_url')->store('equipments', 'public');
    }

    Equipment::create([
        'id' => $newId,
        'name' => $request->name,
        'category_id' => $request->category_id,
        'location_id' => $request->location_id,
        'quantity_total' => $request->quantity_total,
        'quantity_available' => $request->quantity_available,
        'status' => $request->status,
        'description' => $request->description,
        'image_url' => $imagePath,
    ]);

    return redirect()->route('admin.equipments.index')->with('success', 'Data alat berhasil ditambahkan.');
}


public function show($id)
{
    $equipment = Equipment::with(['category', 'location'])->findOrFail($id);
    return view('admin.equipment.show', compact('equipment'));
}

public function edit($id)
{
    $equipment = Equipment::findOrFail($id);
    $categories = \App\Models\EquipmentCategory::all();
    $locations = \App\Models\EquipmentLocation::all();
    return view('admin.equipment.edit', compact('equipment', 'categories', 'locations'));
}

public function update(Request $request, $id)
{
    $equipment = Equipment::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'category_id' => 'required|exists:equipment_categories,id',
        'location_id' => 'required|exists:equipment_locations,id',
        'quantity_total' => 'required|integer|min:0',
        'quantity_available' => 'required|integer|min:0|max:' . $request->quantity_total,
        'image_url' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status' => 'required|in:active,maintenance,inactive',
    ]);

    $data = $request->only([
        'name',
        'description',
        'category_id',
        'location_id',
        'quantity_total',
        'quantity_available',
        'status',
    ]);

    if ($request->hasFile('image_url')) {
        // Hapus gambar lama jika ada
        if ($equipment->image_url && \Storage::disk('public')->exists($equipment->image_url)) {
            \Storage::disk('public')->delete($equipment->image_url);
        }

        // Simpan gambar baru
        $data['image_url'] = $request->file('image_url')->store('equipments', 'public');
    }

    $equipment->update($data);

    return redirect()->route('admin.equipments.index')->with('success', 'Equipment berhasil diupdate.');
}


public function destroy($id)
{
    $equipment = Equipment::findOrFail($id);

    if ($equipment->image_url) {
        \Storage::disk('public')->delete($equipment->image_url);
    }

    $equipment->delete();

    return redirect()->route('admin.equipments.index')->with('success', 'Equipment berhasil dihapus.');
}

}