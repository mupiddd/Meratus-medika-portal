<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        $setting = SiteSetting::query()->firstOrCreate(
            ['id' => 1],
            [
                'institution_name' => 'Akademi Keperawatan Meratus Medika',
                'tagline' => 'Excellence in Modern Healthcare & Clinical Mastery',
                'director_name' => 'Ns. dr. H. Rahmadani Pratama, M.Kep.',
                'director_title' => 'Direktur Akademi Keperawatan Meratus Medika',
                'director_message' => 'Selamat datang di Akademi Keperawatan Meratus Medika.',
                'vision' => 'Menjadi institusi pendidikan tinggi kesehatan yang unggul.',
                'mission' => 'Menyelenggarakan pendidikan tinggi kesehatan berkualitas.',
                'address' => 'Banjarmasin, Kalimantan Selatan',
                'phone' => '(0511) 327-8890',
                'email' => 'info@meratusmedika.ac.id',
            ]
        );

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $setting = SiteSetting::query()->firstOrFail();

        $data = $request->validate([
            'institution_name' => ['required', 'string', 'max:180'],
            'tagline' => ['required', 'string', 'max:200'],
            'director_name' => ['required', 'string', 'max:150'],
            'director_title' => ['required', 'string', 'max:150'],
            'director_message' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'history' => ['nullable', 'string'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:60'],
            'email' => ['required', 'email', 'max:120'],
            'operating_hours' => ['required', 'string', 'max:120'],
            'director_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('director_photo')) {
            MediaStorage::delete($setting->director_photo_path);
            $data['director_photo_path'] = MediaStorage::store($request->file('director_photo'), 'settings');
        }
        unset($data['director_photo']);

        $setting->update($data);

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Profil institusi, sambutan, dan visi-misi berhasil diperbarui.');
    }
}
