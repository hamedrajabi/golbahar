<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\ContactUs;
use App\Models\Product;
use App\Models\SiteUser;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'active_products' => Product::where('state', 1)->count(),
            'articles' => Article::count(),
            'pending_comments' => ArticleComment::where('active', 0)->where('deleted', 0)->count(),
            'unread_messages' => ContactUs::where('isread', 0)->count(),
            'site_users' => SiteUser::count(),
        ];

        $latestMessages = ContactUs::latest('id')->take(6)->get();

        $latestProducts = Product::latest('id')->take(6)->get();

        return view('manage.dashboard', compact('stats', 'latestMessages', 'latestProducts'));
    }
}
