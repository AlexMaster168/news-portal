<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredArticles = Article::published()
            ->featured()
            ->with(['category', 'user'])
            ->latest('published_at')
            ->take(3)
            ->get();

        $latestArticles = Article::published()
            ->with(['category', 'user'])
            ->latest('published_at')
            ->paginate(12);

        $categories = Category::withCount('articles')->get();

        return view('home', compact('featuredArticles', 'latestArticles', 'categories'));
    }
}