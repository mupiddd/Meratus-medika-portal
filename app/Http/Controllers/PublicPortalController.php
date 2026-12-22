<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Facility;
use App\Models\StudyProgram;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    public function home(): View
    {
        $featuredTrainings = Training::query()
            ->with('studyProgram')
            ->whereIn('status', ['open', 'ongoing'])
            ->orderByDesc('is_featured')
            ->orderBy('start_date')
            ->take(3)
            ->get();

        $studyPrograms = StudyProgram::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $facilities = Facility::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $latestNews = Article::query()
            ->where('is_published', true)
            ->where('category', 'berita')
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $latestAnnouncements = Article::query()
            ->where('is_published', true)
            ->where('category', 'pengumuman')
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        $stats = [
            'programs' => StudyProgram::query()->where('is_active', true)->count(),
            'facilities' => Facility::query()->where('is_active', true)->count(),
            'open_trainings' => Training::query()->whereIn('status', ['open', 'ongoing'])->count(),
            'total_trainings' => Training::query()->count(),
        ];

        return view('public.home', compact(
            'featuredTrainings',
            'studyPrograms',
            'facilities',
            'latestNews',
            'latestAnnouncements',
            'stats'
        ));
    }

    public function profile(): View
    {
        $stats = [
            'programs' => StudyProgram::query()->where('is_active', true)->count(),
            'facilities' => Facility::query()->where('is_active', true)->count(),
            'trainings' => Training::query()->count(),
        ];

        return view('public.profile', compact('stats'));
    }

    public function programs(Request $request): View
    {
        $degree = $request->string('degree')->toString();

        $programs = StudyProgram::query()
            ->where('is_active', true)
            ->when(in_array($degree, ['D3', 'D4'], true), fn ($q) => $q->where('degree', $degree))
            ->withCount('trainings')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.programs.index', compact('programs', 'degree'));
    }

    public function programShow(string $slug): View
    {
        $program = StudyProgram::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedTrainings = Training::query()
            ->where('study_program_id', $program->id)
            ->orderBy('start_date')
            ->take(4)
            ->get();

        $otherPrograms = StudyProgram::query()
            ->where('is_active', true)
            ->where('id', '!=', $program->id)
            ->orderBy('sort_order')
            ->get();

        return view('public.programs.show', compact('program', 'relatedTrainings', 'otherPrograms'));
    }

    public function facilities(): View
    {
        $facilities = Facility::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        return view('public.facilities.index', compact('facilities'));
    }

    public function facilityShow(string $slug): View
    {
        $facility = Facility::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $otherFacilities = Facility::query()
            ->where('is_active', true)
            ->where('id', '!=', $facility->id)
            ->get();

        return view('public.facilities.show', compact('facility', 'otherFacilities'));
    }

    public function trainings(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $studyProgramId = $request->integer('study_program_id') ?: null;
        $mode = $request->string('mode')->toString();
        $status = $request->string('status')->toString();
        $certType = $request->string('certification_type')->toString();

        $trainings = Training::query()
            ->with('studyProgram')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('organizer', 'like', "%{$search}%")
                        ->orWhere('instructor', 'like', "%{$search}%")
                        ->orWhere('certification_type', 'like', "%{$search}%");
                });
            })
            ->when($studyProgramId, fn ($q) => $q->where('study_program_id', $studyProgramId))
            ->when(in_array($mode, ['offline', 'online', 'hybrid'], true), fn ($q) => $q->where('mode', $mode))
            ->when(in_array($status, ['open', 'ongoing', 'closed', 'completed'], true), fn ($q) => $q->where('status', $status))
            ->when($certType !== '', fn ($q) => $q->where('certification_type', $certType))
            ->orderByRaw("CASE status WHEN 'open' THEN 1 WHEN 'ongoing' THEN 2 WHEN 'closed' THEN 3 ELSE 4 END")
            ->orderBy('start_date')
            ->paginate(6)
            ->withQueryString();

        $studyPrograms = StudyProgram::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $certificationTypes = Training::query()
            ->select('certification_type')
            ->distinct()
            ->orderBy('certification_type')
            ->pluck('certification_type');

        $openCount = Training::query()->whereIn('status', ['open', 'ongoing'])->count();

        return view('public.trainings.index', compact(
            'trainings',
            'studyPrograms',
            'certificationTypes',
            'openCount',
            'search',
            'studyProgramId',
            'mode',
            'status',
            'certType'
        ));
    }

    public function trainingShow(string $slug): View
    {
        $training = Training::query()
            ->with('studyProgram')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedTrainings = Training::query()
            ->with('studyProgram')
            ->where('id', '!=', $training->id)
            ->whereIn('status', ['open', 'ongoing'])
            ->orderBy('start_date')
            ->take(3)
            ->get();

        return view('public.trainings.show', compact('training', 'relatedTrainings'));
    }

    public function articles(Request $request, ?string $forcedCategory = null): View
    {
        $category = $forcedCategory ?? $request->string('category')->toString();
        $search = trim($request->string('q')->toString());

        $articles = Article::query()
            ->with('author')
            ->where('is_published', true)
            ->when(in_array($category, ['berita', 'pengumuman'], true), fn ($q) => $q->where('category', $category))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate(6)
            ->withQueryString();

        return view('public.articles.index', compact('articles', 'category', 'search'));
    }

    public function articleShow(string $slug): View
    {
        $article = Article::query()
            ->with('author')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $relatedArticles = Article::query()
            ->where('is_published', true)
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('public.articles.show', compact('article', 'relatedArticles'));
    }
}
