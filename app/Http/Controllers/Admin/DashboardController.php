<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Facility;
use App\Models\StudyProgram;
use App\Models\Training;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $counts = [
            'trainings_total' => Training::query()->count(),
            'trainings_open' => Training::query()->whereIn('status', ['open', 'ongoing'])->count(),
            'articles' => Article::query()->count(),
            'programs' => StudyProgram::query()->count(),
            'facilities' => Facility::query()->count(),
            'users' => User::query()->count(),
        ];

        $upcomingTrainings = Training::query()
            ->with('studyProgram')
            ->orderBy('start_date')
            ->take(5)
            ->get();

        $recentArticles = Article::query()
            ->with('author')
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('counts', 'upcomingTrainings', 'recentArticles'));
    }
}
