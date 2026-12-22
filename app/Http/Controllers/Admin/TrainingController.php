<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Models\Training;
use App\Services\MediaStorage;
use App\Services\SlugService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TrainingController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $status = $request->string('status')->toString();

        $trainings = Training::query()
            ->with('studyProgram')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('organizer', 'like', "%{$search}%")
                        ->orWhere('certification_type', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['open', 'ongoing', 'closed', 'completed'], true), fn ($q) => $q->where('status', $status))
            ->latest('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.trainings.index', compact('trainings', 'search', 'status'));
    }

    public function create(): View
    {
        $studyPrograms = StudyProgram::query()->orderBy('sort_order')->get();

        return view('admin.trainings.form', [
            'training' => new Training(['mode' => 'offline', 'status' => 'open', 'quota' => 30, 'fee' => 0]),
            'studyPrograms' => $studyPrograms,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTraining($request);
        $data['slug'] = SlugService::unique(Training::class, $data['title']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('poster')) {
            $data['poster_path'] = MediaStorage::store($request->file('poster'), 'trainings');
        }
        unset($data['poster']);

        Training::query()->create($data);

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Jadwal pelatihan & sertifikasi berhasil ditambahkan.');
    }

    public function edit(Training $training): View
    {
        $studyPrograms = StudyProgram::query()->orderBy('sort_order')->get();

        return view('admin.trainings.form', [
            'training' => $training,
            'studyPrograms' => $studyPrograms,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Training $training): RedirectResponse
    {
        $data = $this->validateTraining($request);
        if ($training->title !== $data['title']) {
            $data['slug'] = SlugService::unique(Training::class, $data['title'], $training->id);
        }
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('poster')) {
            MediaStorage::delete($training->poster_path);
            $data['poster_path'] = MediaStorage::store($request->file('poster'), 'trainings');
        }
        unset($data['poster']);

        $training->update($data);

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Jadwal pelatihan & sertifikasi berhasil diperbarui.');
    }

    public function destroy(Training $training): RedirectResponse
    {
        MediaStorage::delete($training->poster_path);
        $training->delete();

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Jadwal pelatihan & sertifikasi berhasil dihapus.');
    }

    private function validateTraining(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'certification_type' => ['required', 'string', 'max:80'],
            'study_program_id' => ['nullable', 'exists:study_programs,id'],
            'organizer' => ['required', 'string', 'max:120'],
            'instructor' => ['required', 'string', 'max:120'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'schedule_time' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:160'],
            'mode' => ['required', Rule::in(['offline', 'online', 'hybrid'])],
            'quota' => ['required', 'integer', 'min:1', 'max:5000'],
            'fee' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['open', 'ongoing', 'closed', 'completed'])],
            'registration_link' => ['nullable', 'url', 'max:255'],
            'description' => ['required', 'string'],
            'syllabus' => ['nullable', 'string'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
