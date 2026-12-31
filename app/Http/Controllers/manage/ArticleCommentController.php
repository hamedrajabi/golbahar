<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Models\ArticleComment;
use Illuminate\Http\Request;

class ArticleCommentController extends Controller
{
    public function index(Request $request)
    {
        $query = ArticleComment::where('deleted', 0)->with('article');

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        $comments = $query->latest('id')->paginate(15)->appends($request->query());

        return view('manage.article-comments.index', compact('comments'));
    }

    public function toggle(ArticleComment $comment)
    {
        $comment->update(['active' => ! $comment->active]);

        return back()->with('success', 'وضعیت نظر تغییر کرد.');
    }

    public function destroy(ArticleComment $comment)
    {
        $comment->update(['deleted' => 1]);

        return redirect()->route('article-comments.index')->with('success', 'نظر حذف شد.');
    }
}
