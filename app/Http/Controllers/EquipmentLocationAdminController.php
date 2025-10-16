<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\EquipmentLocation;
use Illuminate\Http\Request;

class EquipmentLocationAdminController extends Controller
{
    // Index: Tampilkan semua data lokasi
    public function index()
    {
        $locations = EquipmentLocation::latest()->get();
        return view('admin.equipment_locations.index', compact('locations'));
    }

    // Create: Tampilkan form tambah
    public function create()
    {
        return view('admin.equipment_locations.create');
    }

    // Store: Simpan data baru
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000'
        ]);

        EquipmentLocation::create($validateData);

        return redirect()->route('admin.equipment_locations.index')->with('success', 'Lokasi berhasil ditambahkan.');
    }

    // Show: Tampilkan detail
    public function show($id)
    {
        $location = EquipmentLocation::findOrFail($id);
        return view('admin.equipment_locations.show', compact('location'));
    }

    // Edit: Tampilkan form edit
    public function edit($id)
    {
        $location = EquipmentLocation::findOrFail($id);
        return view('admin.equipment_locations.edit', compact('location'));
    }

    // Update: Simpan perubahan
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000'
        ]);

        $location = EquipmentLocation::findOrFail($id);
        $location->update([
            'name' => $request->name,
            'description' => $request->description
        ]);

        return redirect()->route('admin.equipment_locations.index')->with('success', 'Lokasi berhasil diperbarui.');
    }

    // Destroy: Hapus data
    public function destroy($id)
    {
        $location = EquipmentLocation::findOrFail($id);
        $location->delete();

        return redirect()->route('admin.equipment_locations.index')->with('success', 'Lokasi berhasil dihapus.');
    }
}