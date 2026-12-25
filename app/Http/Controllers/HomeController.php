<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the home page: how much the shop holds, and what was added last.
     * The page itself shows every account only the parts that it may open.
     * الصفحة الرئيسية: كم في المتجر، وما أُضيف أخيرًا. ويرى كل حساب الأجزاء المسموحة له فقط
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('home', [
            'products' => Product::count(),
            'categories' => Category::count(),
            'posts' => Post::count(),
            'users' => User::count(),
            'latestProducts' => Product::with('category')->latest('id')->take(5)->get(),
            'latestPosts' => Post::with('category')->latest('id')->take(4)->get(),
            'biggestCategories' => Category::withCount('products')->orderByDesc('products_count')->orderBy('title')->take(5)->get(),
        ]);
    }
}
