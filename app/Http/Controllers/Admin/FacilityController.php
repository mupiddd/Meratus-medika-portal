<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Services\MediaStorage;
use App\Services\SlugService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());

        $facilities = Facility::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'search'));
    }

    public function create(): View
    {
        return view('admin.facilities.form', [
            'facility' => new Facility(['capacity' => 30, 'is_active' => true]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateFacility($request);
        $data['slug'] = SlugService::unique(Facility::class, $data['name']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image_path'] = MediaStorage::store($request->file('image'), 'facilities');
        }
        unset($data['image']);

        Facility::query()->create($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas laboratorium berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', [
            'facility' => $facility,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $data = $this->validateFacility($request);
        if ($facility->name !== $data['name']) {
            $data['slug'] = SlugService::unique(Facility::class, $data['name'], $facility->id);
        }
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            MediaStorage::delete($facility->image_path);
            $data['image_path'] = MediaStorage::store($request->file('image'), 'facilities');
        }
        unset($data['image']);

        $facility->update($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas laboratorium berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        MediaStorage::delete($facility->image_path);
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas laboratorium berhasil dihapus.');
    }

    private function validateFacility(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:120'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
