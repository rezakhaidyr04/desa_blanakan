<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $query = Announcement::query()->displayed();

        if ($request->filled('kind') && in_array($request->kind, ['pengumuman', 'agenda'], true)) {
            $query->where('kind', $request->kind);
        }

        $announcements = $query->paginate(12)->withQueryString();

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('admin.announcements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kind' => 'required|in:pengumuman,agenda',
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'event_at' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = $this->uniqueSlug($validated['title']);
        $validated['author'] = $validated['author'] ?? auth()->user()?->name ?? 'Admin Desa';
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_pinned'] = $request->boolean('is_pinned');
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('announcements', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        Announcement::create($validated);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman/agenda berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'kind' => 'required|in:pengumuman,agenda',
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'event_at' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = $this->uniqueSlug($validated['title'], $announcement->id);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_pinned'] = $request->boolean('is_pinned');
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($announcement->image && ! str_starts_with($announcement->image, 'http')) {
                $oldPath = ltrim(str_replace('/storage/', '', $announcement->image), '/');
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('image')->store('announcements', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        $announcement->update($validated);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman/agenda berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        if ($announcement->image && ! str_starts_with($announcement->image, 'http')) {
            $oldPath = ltrim(str_replace('/storage/', '', $announcement->image), '/');
            Storage::disk('public')->delete($oldPath);
        }

        $announcement->delete();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman/agenda berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'pengumuman';
        $slug = $base;
        $suffix = 2;

        while (
            Announcement::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
