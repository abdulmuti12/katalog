<?php

namespace App\Http\Controllers;

use App\Http\Requests\EquipmentRequest;
use App\Http\Resources\EquipmentResource;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(): View
    {
        return view('equipment.index');
    }

    public function data(): AnonymousResourceCollection
    {
        $equipment = Equipment::query()
            ->with('category')
            ->orderBy('code')
            ->get();

        return EquipmentResource::collection($equipment);
    }

    public function create(): View
    {
        return $this->form(new Equipment(['is_active' => true]));
    }

    public function store(EquipmentRequest $request): RedirectResponse
    {
        Equipment::create($request->validated());

        return $this->done('Peralatan berhasil ditambahkan.');
    }

    public function edit(Equipment $equipment): View
    {
        return $this->form($equipment);
    }

    public function update(EquipmentRequest $request, Equipment $equipment): RedirectResponse
    {
        $equipment->update($request->validated());

        return $this->done('Perubahan berhasil disimpan.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        $equipment->delete();

        return $this->done('Peralatan berhasil dihapus.');
    }

    private function form(Equipment $equipment): View
    {
        return view('equipment.form', [
            'equipment' => $equipment,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    private function done(string $message): RedirectResponse
    {
        return redirect()->route('equipment.index')->with('success', $message);
    }
}
