<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Http\Controllers\manage\Concerns\UploadsImages;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    use UploadsImages;

    public function index(Request $request)
    {
        $query = Article::query();

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        $articles = $query->latest('id')->paginate(15)->appends($request->query());

        return view('manage.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('manage.articles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'body' => 'required|string',
            'key_word' => 'nullable|string|max:800',
            'category_id' => 'nullable|integer',
            'images' => 'nullable|array',
            'images.*' => 'nullable|string',
        ]);

        $images = $this->resolveImages((array) $request->input('images', []), 'article');

        if (empty($images)) {
            return back()->withInput()->withErrors(['images' => 'انتخاب تصویر الزامی است.']);
        }

        $data['image'] = $images[0];
        $data['fa_date'] = jdate()->format('Y/m/d');
        $data['category_id'] = $data['category_id'] ?? 0;
        $data['key_word'] = $data['key_word'] ?? '';

        unset($data['images']);

        Article::create($data);

        return redirect()->route('articles.index')->with('success', 'مقاله با موفقیت ایجاد شد.');
    }

    public function edit(Article $article)
    {
        $images = array_filter([$article->image]);

        return view('manage.articles.edit', compact('article', 'images'));
    }

    public function update(Request $request, Article $article)
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'body' => 'required|string',
            'key_word' => 'nullable|string|max:800',
            'category_id' => 'nullable|integer',
            'images' => 'nullable|array',
            'images.*' => 'nullable|string',
        ]);

        $images = $this->resolveImages((array) $request->input('images', []), 'article');

        if (! empty($images)) {
            if ($article->image && $article->image !== $images[0]) {
                $this->deleteImage('article', $article->image);
            }
            $data['image'] = $images[0];
        }

        $data['category_id'] = $data['category_id'] ?? 0;
        $data['key_word'] = $data['key_word'] ?? '';

        unset($data['images']);

        $article->update($data);

        return redirect()->route('articles.index')->with('success', 'مقاله با موفقیت ویرایش شد.');
    }

    public function destroy(Article $article)
    {
        $this->deleteImage('article', $article->image);

        $article->delete();

        return redirect()->route('articles.index')->with('success', 'مقاله حذف شد.');
    }
}
