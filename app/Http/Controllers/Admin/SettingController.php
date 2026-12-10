<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $imageSettings = Setting::where('type', 'image')->get()->keyBy('key');
        $rules = [];

        foreach ($imageSettings as $key => $setting) {
            if ($request->hasFile("settings.{$key}")) {
                $rules["settings.{$key}"] = $key === 'favicon'
                    ? 'file|mimes:jpeg,png,jpg,webp,ico|max:2048'
                    : 'image|mimes:jpeg,png,jpg,webp|max:2048';
            }
        }

        if ($rules !== []) {
            $request->validate($rules, [
                'settings.*.image' => 'File harus berupa gambar yang valid.',
                'settings.*.mimes' => 'Format gambar tidak didukung. Gunakan JPG, PNG, WEBP, atau ICO (khusus favicon).',
                'settings.*.max' => 'Ukuran file gambar maksimal 2MB.',
            ]);
        }

        foreach ($request->input('settings', []) as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            if (! $setting) {
                continue;
            }

            if ($setting->type === 'boolean') {
                $value = filter_var($value, FILTER_VALIDATE_BOOLEAN) ? '1' : '0';
            } elseif ($setting->type === 'image') {
                // Non-file values for image settings should not overwrite existing file paths
                continue;
            }

            $setting->update(['value' => $value]);
            Cache::forget("setting_{$key}");
        }

        foreach ($imageSettings as $key => $setting) {
            if (! $request->hasFile("settings.{$key}")) {
                continue;
            }

            if ($setting->value) {
                Storage::disk('public')->delete($setting->value);
            }

            $path = $request->file("settings.{$key}")->store('settings', 'public');
            $setting->update(['value' => $path]);
            Cache::forget("setting_{$key}");
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil disimpan!');
    }
}
