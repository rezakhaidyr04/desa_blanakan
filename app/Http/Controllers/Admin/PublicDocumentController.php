<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PublicDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicDocumentController extends Controller
{
    public function index()
    {
        $documents = PublicDocument::query()->ordered()->paginate(15);

        return view('admin.public-documents.index', compact('documents'));
    }

    public function create()
    {
        return view('admin.public-documents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:2000',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,zip|max:10240',
            'file_name' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $file = $request->file('file');
        $path = $file->store('public-documents', 'public');

        PublicDocument::create([
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title']),
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'file_name' => ($validated['file_name'] ?? null) ?: $file->getClientOriginalName(),
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.public-documents.index')
            ->with('success', 'Dokumen publik berhasil ditambahkan.');
    }

    public function edit(PublicDocument $publicDocument)
    {
        return view('admin.public-documents.edit', compact('publicDocument'));
    }

    public function update(Request $request, PublicDocument $publicDocument)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:2000',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,zip|max:10240',
            'file_name' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data = [
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title'], $publicDocument->id),
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'] ?? null,
            'file_name' => ($validated['file_name'] ?? null) ?: $publicDocument->file_name,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('file')) {
            if ($publicDocument->file_path) {
                Storage::disk('public')->delete($publicDocument->file_path);
            }
            $file = $request->file('file');
            $data['file_path'] = $file->store('public-documents', 'public');
            $data['file_name'] = ($validated['file_name'] ?? null) ?: $file->getClientOriginalName();
        }

        $publicDocument->update($data);

        return redirect()->route('admin.public-documents.index')
            ->with('success', 'Dokumen publik berhasil diperbarui.');
    }

    public function destroy(PublicDocument $publicDocument)
    {
        if ($publicDocument->file_path) {
            Storage::disk('public')->delete($publicDocument->file_path);
        }

        $publicDocument->delete();

        return redirect()->route('admin.public-documents.index')
            ->with('success', 'Dokumen publik berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'dokumen';
        $slug = $base;
        $suffix = 2;

        while (
            PublicDocument::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
