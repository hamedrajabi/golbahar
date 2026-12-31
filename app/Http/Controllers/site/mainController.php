<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use App\Models\Aboutme;
use App\Models\Article;
use App\Models\ContactUs;
use App\Models\Product;
use App\Models\SocialResponsibility;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;

class mainController extends Controller
{
    /**
     * Home page.
     */
    public function index()
    {
        $products = Product::where('state', 1)->orderBy('order_id')->latest('id')->get();

        return view('site/index', compact('products'));
    }

    /**
     * Golbahar store landing.
     */
    public function golbahar_store($title = null)
    {
        $products = Product::where('state', 1)->orderBy('order_id')->latest('id')->get();

        return view('site/golbahar_store', compact('products'));
    }

    /**
     * Kamrouz store landing.
     */
    public function kamrouz_store($title = null)
    {
        $products = Product::where('state', 1)->orderBy('order_id')->latest('id')->get();

        return view('site/golbahar_store', compact('products'));
    }

    /**
     * Product listing page.
     */
    public function products()
    {
        $products = Product::where('state', 1)->orderBy('order_id')->latest('id')->get();

        return view('site/products', compact('products'));
    }
    public function products2()
    {
        $products = Product::where('state', 1)->orderBy('order_id')->latest('id')->get();

        return view('site/products2', compact('products'));
    }

    /**
     * Single product page.
     */
    public function product($id)
    {
        $Product = Product::where('state', 1)->findOrFail($id);

        return view('site/product', compact('Product'));
    }

    /**
     * Articles listing.
     */
    public function articles()
    {
        $articles = Article::latest('id')->get();

        return view('site/articles', compact('articles'));
    }

    /**
     * Single article with its comments.
     */
    public function article(Request $request, $id)
    {
        $article = Article::findOrFail($id);
        $article->increment('seen');

        $comments = $article->comments()->get();

        return view('site/article', compact('article', 'comments'));
    }

    /**
     * Store a new article comment.
     */
    public function comment(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'body' => 'required|string|max:2000',
        ]);

        \App\Models\ArticleComment::create([
            'article_id' => (int) $id,
            'name' => $data['name'],
            'body' => $data['body'],
            'fa_date' => jdate()->format('Y/m/d'),
            'active' => 0,
            'deleted' => 0,
        ]);

        return back()->with('success', 'نظر شما ثبت شد و پس از تأیید نمایش داده می‌شود.');
    }

    /**
     * About page.
     */
    public function about()
    {
        $about = Aboutme::first();
        $social = SocialResponsibility::first();

        return view('site/about', compact('about', 'social'));
    }

    /**
     * Contact page.
     */
    public function contact()
    {
        return view('site/contact');
    }

    /**
     * Persist a contact message.
     */
    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:50',
            'title' => 'required|string|max:400',
            'body' => 'required|string|max:1400',
        ]);

        $data['fa_date'] = jdate()->format('Y/m/d');
        $data['isread'] = 0;

        ContactUs::create($data);

        return back()->with('success', 'پیام شما با موفقیت ارسال شد.');
    }

    /**
     * Social responsibility page.
     */
    public function social_responsibility()
    {
        $social = SocialResponsibility::first();

        return view('site/social_responsibility', compact('social'));
    }
}
