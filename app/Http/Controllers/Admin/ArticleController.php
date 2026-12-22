<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\MediaStorage;
use App\Services\SlugService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $category = $request->string('category')->toString();

        $articles = Article::query()
            ->with('author')
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->when(in_array($category, ['berita', 'pengumuman'], true), fn ($q) => $q->where('category', $category))
            ->latest('published_at')
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.articles.index', compact('articles', 'search', 'category'));
    }

    public function create(): View
    {
        return view('admin.articles.form', [
            'article' => new Article(['category' => 'berita', 'is_published' => true, 'published_at' => now()]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateArticle($request);
        $data['slug'] = SlugService::unique(Article::class, $data['title']);
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['published_at'] ?? ($data['is_published'] ? now() : null);
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('image')) {
            $data['image_path'] = MediaStorage::store($request->file('image'), 'articles');
        }
        unset($data['image']);

        Article::query()->create($data);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Berita/Pengumuman berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', [
            'article' => $article,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $this->validateArticle($request);
        if ($article->title !== $data['title']) {
            $data['slug'] = SlugService::unique(Article::class, $data['title'], $article->id);
        }
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['published_at'] ?? ($data['is_published'] ? ($article->published_at ?? now()) : null);

        if ($request->hasFile('image')) {
            MediaStorage::delete($article->image_path);
            $data['image_path'] = MediaStorage::store($request->file('image'), 'articles');
        }
        unset($data['image']);

        $article->update($data);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Berita/Pengumuman berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        MediaStorage::delete($article->image_path);
        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Berita/Pengumuman berhasil dihapus.');
    }

    private function validateArticle(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', Rule::in(['berita', 'pengumuman'])],
            'excerpt' => ['required', 'string', 'max:320'],
            'body' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
