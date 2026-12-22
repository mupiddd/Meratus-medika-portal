<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Services\MediaStorage;
use App\Services\SlugService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());

        $programs = StudyProgram::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.programs.index', compact('programs', 'search'));
    }

    public function create(): View
    {
        return view('admin.programs.form', [
            'program' => new StudyProgram(['degree' => 'D3', 'accreditation' => 'Baik Sekali', 'is_active' => true, 'sort_order' => 1]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProgram($request);
        $data['slug'] = SlugService::unique(StudyProgram::class, $data['name']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image_path'] = MediaStorage::store($request->file('image'), 'programs');
        }
        unset($data['image']);

        StudyProgram::query()->create($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.programs.form', [
            'program' => $studyProgram,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $this->validateProgram($request);
        if ($studyProgram->name !== $data['name']) {
            $data['slug'] = SlugService::unique(StudyProgram::class, $data['name'], $studyProgram->id);
        }
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            MediaStorage::delete($studyProgram->image_path);
            $data['image_path'] = MediaStorage::store($request->file('image'), 'programs');
        }
        unset($data['image']);

        $studyProgram->update($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        MediaStorage::delete($studyProgram->image_path);
        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }

    private function validateProgram(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'degree' => ['required', Rule::in(['D3', 'D4'])],
            'accreditation' => ['required', 'string', 'max:60'],
            'short_description' => ['required', 'string', 'max:280'],
            'description' => ['required', 'string'],
            'career_prospects' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
