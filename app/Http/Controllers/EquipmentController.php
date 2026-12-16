<?php

namespace App\Http\Controllers;

use App\Http\Requests\EquipmentRequest;
use App\Http\Resources\EquipmentResource;
use App\Models\Category;
use App\Models\Equipment;

class EquipmentController extends Controller
{
    public function index()
    {
        return view('equipment.index');
    }

    public function data()
    {
        return EquipmentResource::collection(Equipment::with('category')->orderBy('code')->get());
    }

    public function create()
    {
        return $this->form(new Equipment(['is_active' => true]));
    }

    public function store(EquipmentRequest $request)
    {
        Equipment::create($request->validated());

        return $this->done('Peralatan berhasil ditambahkan.');
    }

    public function edit(Equipment $equipment)
    {
        return $this->form($equipment);
    }

    public function update(EquipmentRequest $request, Equipment $equipment)
    {
        $equipment->update($request->validated());

        return $this->done('Perubahan berhasil disimpan.');
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();

        return $this->done('Peralatan berhasil dihapus.');
    }

    private function form(Equipment $equipment)
    {
        return view('equipment.form', [
            'equipment' => $equipment,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    private function done(string $message)
    {
        return redirect()->route('equipment.index')->with('success', $message);
    }
}
