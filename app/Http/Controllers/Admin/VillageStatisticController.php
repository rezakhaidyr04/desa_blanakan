<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageStatistic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VillageStatisticController extends Controller
{
    public function index()
    {
        $statistics = VillageStatistic::query()->ordered()->paginate(20);

        return view('admin.village-statistics.index', compact('statistics'));
    }

    public function create()
    {
        return view('admin.village-statistics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:100', 'alpha_dash', 'unique:village_statistics,key'],
            'label' => ['required', 'string', 'max:255'],
            'value' => ['required', 'string', 'max:100'],
            'unit' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        VillageStatistic::create([
            'key' => $validated['key'],
            'label' => $validated['label'],
            'value' => $validated['value'],
            'unit' => $validated['unit'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.village-statistics.index')
            ->with('success', 'Statistik desa berhasil ditambahkan.');
    }

    public function edit(VillageStatistic $villageStatistic)
    {
        return view('admin.village-statistics.edit', compact('villageStatistic'));
    }

    public function update(Request $request, VillageStatistic $villageStatistic)
    {
        $validated = $request->validate([
            'key' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                Rule::unique('village_statistics', 'key')->ignore($villageStatistic->id),
            ],
            'label' => ['required', 'string', 'max:255'],
            'value' => ['required', 'string', 'max:100'],
            'unit' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $villageStatistic->update([
            'key' => $validated['key'],
            'label' => $validated['label'],
            'value' => $validated['value'],
            'unit' => $validated['unit'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.village-statistics.index')
            ->with('success', 'Statistik desa berhasil diperbarui.');
    }

    public function destroy(VillageStatistic $villageStatistic)
    {
        $villageStatistic->delete();

        return redirect()->route('admin.village-statistics.index')
            ->with('success', 'Statistik desa berhasil dihapus.');
    }
}
