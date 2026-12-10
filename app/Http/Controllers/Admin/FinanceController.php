<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Finance;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $years = Finance::distinct()->orderByDesc('year')->pluck('year');
        $finances = Finance::where('year', $year)->orderBy('type')->orderBy('order')->paginate(30);
        return view('admin.finances.index', compact('finances', 'year', 'years'));
    }

    public function create()
    {
        $years = range(date('Y'), 2020);
        return view('admin.finances.create', compact('years'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'year'        => 'required|digits:4|integer',
            'type'        => 'required|in:pendapatan,belanja,pembiayaan',
            'category'    => 'required|max:255',
            'item'        => 'required|max:255',
            'budget'      => 'required|integer|min:0',
            'realization' => 'nullable|integer|min:0',
            'notes'       => 'nullable|string|max:2000',
            'order'       => 'nullable|integer|min:0',
        ]);

        Finance::create([
            'year'         => $validated['year'],
            'type'         => $validated['type'],
            'category'     => $validated['category'],
            'item'         => $validated['item'],
            'budget'       => $validated['budget'],
            'realization'  => $validated['realization'] ?? null,
            'notes'        => $validated['notes'] ?? null,
            'order'        => $validated['order'] ?? 0,
            'is_active'    => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.finances.index', ['year' => $validated['year']])
                         ->with('success', 'Data keuangan berhasil ditambahkan.');
    }

    public function edit(Finance $finance)
    {
        $years = range(date('Y'), 2020);
        return view('admin.finances.edit', compact('finance', 'years'));
    }

    public function update(Request $request, Finance $finance)
    {
        $validated = $request->validate([
            'year'        => 'required|digits:4|integer',
            'type'        => 'required|in:pendapatan,belanja,pembiayaan',
            'category'    => 'required|max:255',
            'item'        => 'required|max:255',
            'budget'      => 'required|integer|min:0',
            'realization' => 'nullable|integer|min:0',
            'notes'       => 'nullable|string|max:2000',
            'order'       => 'nullable|integer|min:0',
        ]);

        $finance->update([
            'year'         => $validated['year'],
            'type'         => $validated['type'],
            'category'     => $validated['category'],
            'item'         => $validated['item'],
            'budget'       => $validated['budget'],
            'realization'  => $validated['realization'] ?? null,
            'notes'        => $validated['notes'] ?? null,
            'order'        => $validated['order'] ?? 0,
            'is_active'    => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.finances.index', ['year' => $finance->year])
                         ->with('success', 'Data keuangan berhasil diperbarui.');
    }

    public function destroy(Finance $finance)
    {
        $year = $finance->year;
        $finance->delete();
        return redirect()->route('admin.finances.index', ['year' => $year])
                         ->with('success', 'Data keuangan berhasil dihapus.');
    }
}
