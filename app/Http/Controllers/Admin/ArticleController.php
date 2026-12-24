<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::with(['category', 'author'])->latest()->paginate(15);
        $categories = ArticleCategory::orderBy('name')->get();

        return view('admin.edukasi', compact('articles', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:article_categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'publish' => ['nullable', 'boolean'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('articles', 'public')
            : null;

        Article::create([
            'category_id' => $data['category_id'],
            'author_id' => $request->user()->id,
            'title' => $data['title'],
            'slug' => Str::slug($data['title']).'-'.Str::lower(Str::random(5)),
            'body' => $data['body'],
            'image' => $imagePath,
            'published_at' => $request->boolean('publish') ? now() : null,
        ]);

        return back()->with('success', 'Artikel edukasi berhasil dibuat.');
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:article_categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'publish' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            if ($article->image && Storage::disk('public')->exists($article->image)) {
                Storage::disk('public')->delete($article->image);
            }
            $article->image = $request->file('image')->store('articles', 'public');
        }

        $article->fill([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'body' => $data['body'],
            'published_at' => $request->boolean('publish') ? ($article->published_at ?? now()) : null,
        ])->save();

        return back()->with('success', 'Artikel edukasi berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        if ($article->image && Storage::disk('public')->exists($article->image)) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        return back()->with('success', 'Artikel edukasi berhasil dihapus.');
    }
}
