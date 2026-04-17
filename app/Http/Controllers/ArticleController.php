<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Repositories\Interfaces\ArticleRepositoryInterface;

class ArticleController extends Controller
{
    protected $articleRepository;

    public function __construct(ArticleRepositoryInterface $articleRepository)
    {
        $this->articleRepository = $articleRepository;
    }

    public function index()
    {
        $articles = $this->articleRepository->all();

        return response()->json($articles, 200);
    }

    public function show($id)
    {
        $article = Article::with(['user', 'categories'])->findOrFail($id);

        return response()->json($article, 200);
    }

    public function store(Request $request)
    {
        if (auth()->user()->status !== 'active') {
            return response()->json([
                'error' => 'Usuario inactivo'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id'
        ]);

        $slug = Str::slug($validated['title']);
        $count = Article::where('slug', 'LIKE', "{$slug}%")->count();
        $slug = $count ? "{$slug}-{$count}" : $slug;

        $article = Article::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'slug' => $slug,
            'status' => $validated['status'],
            'published_at' => $validated['published_at'] ?? null,
            'user_id' => auth()->id()
        ]);

        $article->categories()->sync($validated['categories']);

        return response()->json($article->load('categories'), 201);
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        if (auth()->user()->status !== 'active') {
            return response()->json([
                'error' => 'Usuario inactivo'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'status' => 'sometimes|required|in:draft,published',
            'published_at' => 'nullable|date',
            'categories' => 'sometimes|array',
            'categories.*' => 'exists:categories,id'
        ]);

        if (isset($validated['title'])) {
            $slug = Str::slug($validated['title']);
            $count = Article::where('slug', 'LIKE', "{$slug}%")
                ->where('id', '!=', $article->id)
                ->count();

            $validated['slug'] = $count ? "{$slug}-{$count}" : $slug;
        }

        $article->update($validated);

        if (isset($validated['categories'])) {
            $article->categories()->sync($validated['categories']);
        }

        return response()->json($article->load('categories'), 200);
    }

    public function destroy($id)
    {
        $article = Article::findOrFail($id);

        $article->delete();

        return response()->json([
            'message' => 'Artículo eliminado correctamente'
        ], 200);
    }
}
